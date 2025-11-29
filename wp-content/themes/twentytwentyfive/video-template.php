<?php
/**
 * Template Name: Video Detail Page
 */

get_header();
global $wpdb;

// Get slug from URL
$slug = get_query_var('video_slug');

$table_name = 'wp_desikahani_videos';
$video = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE slug = %s", $slug));

if (!$video) {
    echo '<p>Video not found.</p>';
} else {
    echo '<div class="video-detail" style="max-width:800px;margin:40px auto;text-align:center;">';
    echo '<h1>' . esc_html($video->title) . '</h1>';

    $link = esc_url($video->link);

    if (strpos($link, 'xhamster') !== false) {
        $embed_url = str_replace('/videos/', '/embed/', $link);
        echo '<iframe width="100%" height="450" src="' . $embed_url . '" frameborder="0" allowfullscreen></iframe>';
    }
    elseif (strpos($link, 'youtube.com') !== false || strpos($link, 'youtu.be') !== false) {
        echo '<iframe width="100%" height="450" src="' . $link . '" frameborder="0" allowfullscreen></iframe>';
    }
    elseif (strpos($link, 'vimeo.com') !== false) {
        echo '<iframe width="100%" height="450" src="' . $link . '" frameborder="0" allowfullscreen></iframe>';
    } else {
        echo '<video width="100%" height="450" controls poster="' . esc_url($video->thumbnail) . '">';
        echo '<source src="' . $link . '" type="video/mp4">';
        echo 'Your browser does not support the video tag.';
        echo '</video>';
    }

    echo '<div style="margin-top:20px;">';
    echo '<img src="' . esc_url($video->thumbnail) . '" alt="' . esc_html($video->title) . '" style="max-width:100%;height:auto;border-radius:10px;">';
    echo '</div>';

    echo '</div>';
}

get_footer();
