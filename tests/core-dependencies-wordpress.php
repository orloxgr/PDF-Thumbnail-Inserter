<?php
require_once __DIR__ . '/component-access.php';
/** Execute as a frontend PHP request on a disposable site containing only this active plugin. */
if ( 'true' !== getenv( 'PTI_TEST_DISPOSABLE' ) || empty( $argv[1] ) ) exit( 'Disposable site required.' );
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
if ( 'local' !== wp_get_environment_type() || ! DISABLE_WP_CRON || is_admin() ) throw new RuntimeException( 'Local frontend context required.' );
$assertions = array(); $paths = array(); $ids = array();
function dependency_assert( $ok, $message ) {
    if ( ! $ok ) throw new RuntimeException( $message );
    $GLOBALS['assertions'][] = $message;
}
function dependency_admin_loaded( $file ) {
    return in_array( wp_normalize_path( ABSPATH . 'wp-admin/includes/' . $file ), array_map( 'wp_normalize_path', get_included_files() ), true );
}
try {
    dependency_assert( function_exists( 'wp_get_image_editor' ), 'Normal core bootstrap already provides wp_get_image_editor' );
    dependency_assert( ! function_exists( 'wp_generate_attachment_metadata' ), 'The frontend starts without the admin image metadata API' );
    dependency_assert( ! dependency_admin_loaded( 'file.php' ) && ! dependency_admin_loaded( 'media.php' ), 'Plugin bootstrap does not load unused admin file/media libraries' );
    $plugin = PDF_Thumbnail_Inserter::instance();
    $uploads = wp_upload_dir();
    $pdf_path = $uploads['path'] . '/pti-dependency-' . bin2hex( random_bytes( 6 ) ) . '.pdf'; $paths[] = $pdf_path;
    copy( __DIR__ . '/fixtures/one-page.pdf', $pdf_path );
    $pdf_id = wp_insert_attachment( array( 'post_title' => 'Dependency PDF', 'post_status' => 'inherit', 'post_mime_type' => 'application/pdf' ), $pdf_path ); $ids[] = $pdf_id;
    $status = pti_test_target( $plugin, 'get_pdf_preview_generation_status' )->get_pdf_preview_generation_status( $pdf_id );
    dependency_assert( is_array( $status ) && isset( $status['available'] ), 'The environment/editor check works through the core-loaded image-editor API' );
    dependency_assert( ! function_exists( 'wp_generate_attachment_metadata' ) && ! dependency_admin_loaded( 'image.php' ), 'Testing server availability does not load the unused admin image library' );
    $image_path = $uploads['path'] . '/pti-dependency-' . bin2hex( random_bytes( 6 ) ) . '.png'; $paths[] = $image_path;
    copy( PDF_THUMBNAIL_INSERTER_PATH . 'assets/images/pdf-placeholder.png', $image_path );
    $result = pti_test_target( $plugin, 'create_pdf_preview_attachment' )->create_pdf_preview_attachment( $pdf_id, $image_path, 'image/png', 'Dependency preview' );
    dependency_assert( ! is_wp_error( $result ) && $result['generated'], 'A real frontend/programmatic preview publishes successfully without preloaded admin image APIs' );
    $ids[] = $result['preview_id'];
    dependency_assert( function_exists( 'wp_generate_attachment_metadata' ) && dependency_admin_loaded( 'image.php' ), 'The metadata operation conditionally loads and uses its required image API' );
    dependency_assert( ! dependency_admin_loaded( 'file.php' ) && ! dependency_admin_loaded( 'media.php' ), 'Preview publication never loads the unrelated admin file/media libraries' );
    $metadata = wp_get_attachment_metadata( $result['preview_id'] );
    dependency_assert( ! empty( $metadata['width'] ) && ! empty( $metadata['height'] ), 'Real image dimensions are persisted after the conditional dependency is loaded' );
} finally {
    foreach ( $ids as $id ) if ( get_post( $id ) ) wp_delete_attachment( $id, true );
    foreach ( $paths as $path ) {
        if ( is_file( $path ) ) wp_delete_file( $path );
        if ( is_file( $path . '.pti-preview.lock' ) ) wp_delete_file( $path . '.pti-preview.lock' );
    }
}
echo wp_json_encode( array( 'status' => 'PASS', 'wordpress' => get_bloginfo( 'version' ), 'php' => PHP_VERSION, 'assertions' => $assertions ), JSON_PRETTY_PRINT ) . "\n";
