<?php
/*
Template Name: Videos Page
Template Post Type: page
*/
get_header();

global $wpdb;
$results = $wpdb->get_results("SELECT * FROM wp_videos");

echo '<div class="video-grid">';
foreach ($results as $video) {
    echo '<div class="video-item">';
    echo '<a href="' . site_url('/video-details/?id=' . $video->id) . '">';
    echo '<img src="https://img.youtube.com/vi/' . basename($video->video_url) . '/0.jpg" />';
    echo '<h3>' . esc_html($video->video_name) . '</h3>';
    echo '</a>';
    echo '</div>';
}
echo '</div>';

get_footer();