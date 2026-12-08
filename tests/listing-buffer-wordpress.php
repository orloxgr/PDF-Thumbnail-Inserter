<?php
require_once __DIR__ . '/component-access.php';
/** Real core enhancement/legacy template lifecycle and exception cleanup on a disposable site. */
if ( 'true' !== getenv( 'PTI_TEST_DISPOSABLE' ) || empty( $argv[1] ) ) exit( 'Disposable site required.' );
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
if ( 'local' !== wp_get_environment_type() || ! DISABLE_WP_CRON ) throw new RuntimeException( 'Local site required.' );
$plugin = PDF_Thumbnail_Inserter::instance();
$listing = pti_test_target( $plugin, 'wrap_legacy_listing_template' );
$original_settings = get_option( PDF_Thumbnail_Inserter::OPTION_NAME, false );
$original_query = $GLOBALS['wp_query'];
$original_post = $GLOBALS['post'] ?? null;
$initial_level = ob_get_level();
$ids = array(); $paths = array(); $assertions = array();
function buffer_assert( $ok, $message ) {
    if ( ! $ok ) throw new RuntimeException( $message );
    $GLOBALS['assertions'][] = $message;
}
try {
    $uploads = wp_upload_dir();
    $pdf_path = $uploads['path'] . '/pti-buffer-' . bin2hex( random_bytes( 6 ) ) . '.pdf';
    copy( __DIR__ . '/fixtures/one-page.pdf', $pdf_path ); $paths[] = $pdf_path;
    $pdf_id = wp_insert_attachment( array( 'post_title' => 'Buffer PDF', 'post_mime_type' => 'application/pdf', 'post_status' => 'inherit' ), $pdf_path ); $ids[] = $pdf_id;
    $second_pdf_path = $pdf_path . '.second.pdf'; $paths[] = $second_pdf_path;
    copy( __DIR__ . '/fixtures/one-page.pdf', $second_pdf_path );
    $second_pdf_id = wp_insert_attachment( array( 'post_title' => 'Second buffer PDF', 'post_mime_type' => 'application/pdf', 'post_status' => 'inherit' ), $second_pdf_path ); $ids[] = $second_pdf_id;
    $post_id = wp_insert_post( array( 'post_title' => 'Buffer post', 'post_status' => 'publish', 'post_content' => '[pdf_thumbnail id="' . $pdf_id . '"]' ) ); $ids[] = $post_id;
    $GLOBALS['wp_query'] = new WP_Query(); $GLOBALS['wp_query']->is_category = true;
    $GLOBALS['post'] = get_post( $post_id );
    $settings = is_array( $original_settings ) ? $original_settings : array();
    $settings['use_first_pdf_preview_as_featured_image'] = 1;
    $settings['use_default_document_cover'] = 0;
    update_option( PDF_Thumbnail_Inserter::OPTION_NAME, $settings, false );
    $html = '<!DOCTYPE html><html><head><title>Listing</title></head><body><div class="blog-post format-no_featured"><div class="blog-post_wrapper"><div class="blog-post_content"><h3 class="blog-post_title"><a href="' . esc_url( get_permalink( $post_id ) ) . '">Title</a></h3></div></div></div></body></html>';
    $plugin->start_listing_output_buffer();
    buffer_assert( $initial_level === ob_get_level(), 'Registering listing enhancement never opens a plugin response buffer' );
    $modern = function_exists( 'wp_start_template_enhancement_output_buffer' ) && false !== has_filter( 'wp_template_enhancement_output_buffer', array( $plugin, 'filter_listing_output' ) );
    if ( $modern ) {
        buffer_assert( false !== has_filter( 'wp_template_enhancement_output_buffer', array( $plugin, 'filter_listing_output' ) ), 'Modern core uses its standard template enhancement filter' );
        buffer_assert( false === has_filter( 'template_include', array( $listing, 'wrap_legacy_listing_template' ) ), 'Modern core does not install a competing template adapter' );
        ob_start();
        buffer_assert( wp_start_template_enhancement_output_buffer(), 'Real WordPress starts its own enhancement buffer' );
        echo $html;
        ob_end_flush();
        $rendered = ob_get_clean();
        buffer_assert( 1 === substr_count( $rendered, 'pti-listing-pdf-preview' ) && 1 === substr_count( $rendered, '<canvas' ), 'Real core buffer inserts one browser-fallback listing preview without nested-buffer fatals' );
        buffer_assert( $initial_level === ob_get_level(), 'Finalizing the real core buffer restores the pre-existing stack' );
        add_filter( 'wp_should_output_buffer_template_for_enhancement', '__return_false', PHP_INT_MAX );
        $plugin->start_listing_output_buffer();
        buffer_assert( ! wp_start_template_enhancement_output_buffer() && $initial_level === ob_get_level(), 'Core opt-out is preserved and registering the scoped adapter opens no response buffer' );
        buffer_assert( false !== has_filter( 'template_include', array( $listing, 'wrap_legacy_listing_template' ) ), 'The optional listing fallback remains available through the scoped adapter when core opts out' );
        remove_filter( 'wp_should_output_buffer_template_for_enhancement', '__return_false', PHP_INT_MAX );
        remove_filter( 'wp_template_enhancement_output_buffer', array( $plugin, 'filter_listing_output' ) );
    } else {
        buffer_assert( false !== has_filter( 'template_include', array( $listing, 'wrap_legacy_listing_template' ) ), 'Legacy core or actual integration opt-out selects the scoped template adapter' );
        buffer_assert( false === has_filter( 'wp_template_enhancement_output_buffer', array( $plugin, 'filter_listing_output' ) ), 'The scoped adapter does not install a second core enhancement transformation' );
    }
    // Exercise the same legacy adapter on both cores, including nested buffers and exceptions.
    foreach ( array( 'normal', 'nested', 'exception' ) as $mode ) {
        $template = WP_CONTENT_DIR . '/pti-buffer-' . bin2hex( random_bytes( 6 ) ) . '.php'; $paths[] = $template;
        $source = '<?php ' . ( 'nested' === $mode ? 'ob_start(); ' : '' ) . 'echo ' . var_export( $html, true ) . ';';
        if ( 'exception' === $mode ) $source .= ' ob_start(); echo "nested"; throw new RuntimeException("synthetic template exception");';
        file_put_contents( $template, $source );
        $wrapper = $listing->wrap_legacy_listing_template( $template );
        buffer_assert( $wrapper !== $template && is_file( $wrapper ), 'Legacy adapter selects a real plugin wrapper for ' . $mode );
        ob_start(); $outer_level = ob_get_level(); $thrown = false;
        try { load_template( $wrapper, false ); }
        catch ( RuntimeException $error ) { $thrown = 'synthetic template exception' === $error->getMessage(); }
        buffer_assert( $outer_level === ob_get_level(), 'Legacy ' . $mode . ' preserves pre-existing buffers and closes every render-local buffer' );
        $rendered = ob_get_clean();
        buffer_assert( 'exception' === $mode ? '' === $rendered : 1 === substr_count( $rendered, 'pti-listing-pdf-preview' ), 'Legacy ' . $mode . ' transforms completed output once and discards incomplete output' );
        buffer_assert( ( 'exception' === $mode ) === $thrown, 'Legacy ' . $mode . ' preserves exception propagation' );
    }
    buffer_assert( '' === $listing->wrap_legacy_listing_template( '' ), 'An empty original template is not replaced' );
    buffer_assert( '/missing/pti-template.php' === $listing->wrap_legacy_listing_template( '/missing/pti-template.php' ), 'An unreadable template is not replaced' );
    // A hook throwing inside nested grid/card rendering must not leak either local buffer.
    $settings['use_first_pdf_preview_as_featured_image'] = 0;
    update_option( PDF_Thumbnail_Inserter::OPTION_NAME, $settings, false );
    $throw_kses = static function () { throw new RuntimeException( 'synthetic rendering exception' ); };
    add_filter( 'pre_kses', $throw_kses );
    $thrown = false;
    try { $plugin->render_shortcode( array( 'ids' => $pdf_id . ',' . $second_pdf_id ) ); }
    catch ( RuntimeException $error ) { $thrown = 'synthetic rendering exception' === $error->getMessage(); }
    finally { remove_filter( 'pre_kses', $throw_kses ); }
    buffer_assert( $thrown && $initial_level === ob_get_level(), 'A real KSES hook exception closes nested card/grid buffers without leaking partial output' );
    $throw_gettext = static function ( $translated, $text ) {
        if ( 'Download PDF' === $text ) throw new RuntimeException( 'synthetic translation exception' );
        return $translated;
    };
    add_filter( 'gettext', $throw_gettext, 10, 2 ); $thrown = false;
    try { pti_test_target( $plugin, 'render_document_cover_svg' )->render_document_cover_svg( 'Title' ); }
    catch ( RuntimeException $error ) { $thrown = 'synthetic translation exception' === $error->getMessage(); }
    finally { remove_filter( 'gettext', $throw_gettext, 10 ); }
    buffer_assert( $thrown && $initial_level === ob_get_level(), 'A real translation hook exception closes the local SVG buffer' );
    remove_filter( 'template_include', array( $listing, 'wrap_legacy_listing_template' ), PHP_INT_MAX );
    $settings['use_first_pdf_preview_as_featured_image'] = 0;
    update_option( PDF_Thumbnail_Inserter::OPTION_NAME, $settings, false );
    $plugin->start_listing_output_buffer();
    buffer_assert( $initial_level === ob_get_level() && false === has_filter( 'template_include', array( $listing, 'wrap_legacy_listing_template' ) ) && false === has_filter( 'wp_template_enhancement_output_buffer', array( $plugin, 'filter_listing_output' ) ), 'Disabled setting installs no response enhancement or template adapter' );
} finally {
    remove_filter( 'wp_should_output_buffer_template_for_enhancement', '__return_false', PHP_INT_MAX );
    remove_filter( 'wp_template_enhancement_output_buffer', array( $plugin, 'filter_listing_output' ) );
    remove_filter( 'template_include', array( $listing, 'wrap_legacy_listing_template' ), PHP_INT_MAX );
    remove_action( 'pdf_thumbnail_inserter_render_legacy_listing', array( $listing, 'render_legacy_listing_template' ) );
    foreach ( array_reverse( $ids ) as $id ) {
        if ( 'attachment' === get_post_type( $id ) ) wp_delete_attachment( $id, true ); else wp_delete_post( $id, true );
    }
    foreach ( $paths as $path ) if ( is_file( $path ) ) wp_delete_file( $path );
    if ( false === $original_settings ) delete_option( PDF_Thumbnail_Inserter::OPTION_NAME ); else update_option( PDF_Thumbnail_Inserter::OPTION_NAME, $original_settings, false );
    $GLOBALS['wp_query'] = $original_query; $GLOBALS['post'] = $original_post;
    while ( ob_get_level() > $initial_level ) ob_end_clean();
}
echo wp_json_encode( array( 'status' => 'PASS', 'wordpress' => get_bloginfo( 'version' ), 'php' => PHP_VERSION, 'assertions' => $assertions ), JSON_PRETTY_PRINT ) . "\n";
