<?php
/**
 * Plugin Name: LSSK Frontend Performance
 * Description: Keep editor assets off public pages and defer the homepage video until visible.
 * Version: 1.2.2
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
    wp_dequeue_script( 'lcg-gutenberg-js' );
    if ( is_front_page() ) {
        wp_enqueue_script( 'lssk-lazy-video', plugins_url( 'lssk-lazy-video.js', __FILE__ ), array(), '1.1.2', true );
    }
}, 100 );

add_filter( 'the_content', function ( $content ) {
    $original = home_url( '/wp-content/uploads/2026/08/Video-Project-2.mp4' );
    if ( ! is_front_page() || ! str_contains( $content, $original ) ) {
        return $content;
    }
    $uploads = wp_get_upload_dir();
    $media = $uploads['baseurl'] . '/2026/11/';
    $html = new WP_HTML_Tag_Processor( $content );
    $target_video = false;
    while ( $html->next_tag() ) {
        if ( $html->get_tag() === 'VIDEO' ) {
            $target_video = $html->get_attribute( 'data-id' ) === 'f868e2e';
        }
        if ( $target_video && $html->get_tag() === 'VIDEO' ) {
            $html->set_attribute( 'data-lssk-lazy-video', '1' );
            $html->set_attribute( 'poster', $media . 'lssk-range-poster-20261128.jpg' );
        }
        if ( $target_video && $html->get_tag() === 'SOURCE' && $html->get_attribute( 'src' ) === $original . '#t=0' ) {
            $html->set_attribute( 'data-lssk-video-src', $media . 'lssk-range-web-20261128.mp4#t=0' );
            $html->set_attribute( 'type', 'video/mp4' );
            $html->remove_attribute( 'src' );
            break;
        }
    }
    return $html->get_updated_html();
}, 100 );
