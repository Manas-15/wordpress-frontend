<?php
/* Template Name: Video Details */
get_header();

global $wpdb;
$id = intval($_GET['id']);
$video = $wpdb->get_row("SELECT * FROM wp_videos WHERE id = $id");

if ($video) {
    echo '<h2>' . esc_html($video->video_name) . '</h2>';
    echo '<div class="video-player">';
    echo '<iframe width="560" height="315" src="' . esc_url($video->video_url) . '" frameborder="0" allowfullscreen></iframe>';
    echo '</div>';
}

// Related videos (same category logic if you add categories later)
$related = $wpdb->get_results("SELECT * FROM wp_videos WHERE id != $id LIMIT 4");
echo '<h3>Related Videos</h3><div class="related-grid">';
foreach ($related as $rel) {
    echo '<div class="related-item">';
    echo '<a href="' . site_url('/video-details/?id=' . $rel->id) . '">' . esc_html($rel->video_name) . '</a>';
    echo '</div>';
}
echo '</div>';

get_footer();