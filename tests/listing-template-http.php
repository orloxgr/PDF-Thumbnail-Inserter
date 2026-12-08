<?php
/** Actual WGL category template response through the scoped adapter on a loopback-only lab. */
if ( 'true' !== getenv( 'PTI_TEST_DISPOSABLE' ) || empty( $argv[1] ) ) exit( 'Disposable site required.' );
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
if ( 'local' !== wp_get_environment_type() || ! DISABLE_WP_CRON || '127.0.0.1' !== wp_parse_url( home_url(), PHP_URL_HOST ) || 'thegov' !== get_template() ) throw new RuntimeException( 'Owned loopback WGL lab required.' );
$original = get_option( PDF_Thumbnail_Inserter::OPTION_NAME, false );
$ids = array(); $paths = array(); $term_id = 0; $assertions = array(); $diagnostics = array();
function template_http_assert( $ok, $message ) {
    if ( ! $ok ) throw new RuntimeException( $message );
    $GLOBALS['assertions'][] = $message;
}
try {
    $token = bin2hex( random_bytes( 6 ) );
    $term = wp_insert_term( 'PTI listing ' . $token, 'category' );
    template_http_assert( ! is_wp_error( $term ), 'A separate disposable archive category is created' ); $term_id = $term['term_id'];
    $uploads = wp_upload_dir(); $path = $uploads['path'] . '/pti-template-' . $token . '.pdf'; $paths[] = $path;
    copy( __DIR__ . '/fixtures/one-page.pdf', $path );
    $pdf_id = wp_insert_attachment( array( 'post_title' => 'Template PDF', 'post_status' => 'inherit', 'post_mime_type' => 'application/pdf' ), $path ); $ids[] = $pdf_id;
    $post_id = wp_insert_post( array( 'post_title' => 'PTI real template ' . $token, 'post_status' => 'publish', 'post_category' => array( $term_id ), 'post_content' => '[pdf_thumbnail id="' . $pdf_id . '"]' ) ); $ids[] = $post_id;
    $settings = is_array( $original ) ? $original : array();
    $settings['use_default_document_cover'] = 0;
    $before_metadata = get_post_meta( $pdf_id );
    $digest = hash_file( 'sha256', $path );
    foreach ( array( 0, 1 ) as $enabled ) {
        $settings['use_first_pdf_preview_as_featured_image'] = $enabled;
        update_option( PDF_Thumbnail_Inserter::OPTION_NAME, $settings, false );
        $debug_path = WP_CONTENT_DIR . '/debug.log';
        clearstatcache( true, $debug_path );
        $debug_offset = is_file( $debug_path ) ? filesize( $debug_path ) : 0;
        $response = wp_remote_get( add_query_arg( array( 'cat' => $term_id, 'pti_template_probe' => $token . $enabled ), home_url( '/' ) ), array( 'timeout' => 45, 'redirection' => 0 ) );
        clearstatcache( true, $debug_path );
        $debug = is_file( $debug_path ) ? (string) file_get_contents( $debug_path, false, null, min( $debug_offset, filesize( $debug_path ) ) ) : '';
        $diagnostics[ $enabled ] = array_values( array_filter( explode( "\n", trim( $debug ) ) ) );
        template_http_assert( false === strpos( wp_normalize_path( $debug ), wp_normalize_path( PDF_THUMBNAIL_INSERTER_PATH ) ), 'The real response logs no PDF plugin runtime diagnostics with feature ' . $enabled );
        template_http_assert( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ), 'Actual TheGov category request returns HTTP 200 with feature ' . $enabled );
        $body = wp_remote_retrieve_body( $response );
        template_http_assert( false !== strpos( $body, 'PTI real template ' . $token ) && false !== strpos( $body, 'blog-post_wrapper' ), 'Actual theme template renders the synthetic post with feature ' . $enabled );
        template_http_assert( $enabled === substr_count( $body, 'pti-listing-pdf-preview' ), 'Actual WGL media enhancement follows the feature setting ' . $enabled );
        if ( $enabled ) {
            template_http_assert( 1 === substr_count( $body, 'data-pdf-url=' ) && false !== strpos( $body, '<canvas' ), 'Actual WGL response contains one browser-only PDF preview' );
            template_http_assert( false !== strpos( $body, 'pdf-thumbnail-preview.js' ) && false !== strpos( $body, 'pdf-thumbnail.css' ), 'The real head/footer contain the assets required by the enhanced template' );
        }
        wp_cache_delete( $pdf_id, 'post_meta' );
        template_http_assert( $before_metadata === get_post_meta( $pdf_id ) && $digest === hash_file( 'sha256', $path ), 'Frontend theme rendering does not modify PDF metadata or bytes with feature ' . $enabled );
    }
} finally {
    foreach ( array_reverse( $ids ) as $id ) {
        if ( 'attachment' === get_post_type( $id ) ) wp_delete_attachment( $id, true ); else wp_delete_post( $id, true );
    }
    if ( $term_id ) wp_delete_term( $term_id, 'category' );
    foreach ( $paths as $path ) if ( is_file( $path ) ) wp_delete_file( $path );
    if ( false === $original ) delete_option( PDF_Thumbnail_Inserter::OPTION_NAME ); else update_option( PDF_Thumbnail_Inserter::OPTION_NAME, $original, false );
}
echo wp_json_encode( array( 'status' => 'PASS', 'plugin_version' => PDF_Thumbnail_Inserter::VERSION, 'wordpress' => get_bloginfo( 'version' ), 'php' => PHP_VERSION, 'theme' => wp_get_theme()->get( 'Version' ), 'assertions' => $assertions, 'diagnostics' => $diagnostics ), JSON_PRETTY_PRINT ) . "\n";
