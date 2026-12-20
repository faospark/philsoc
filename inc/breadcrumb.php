<?php

/**
 * WordPress Breadcrumbs
 */
function philsoc_breadcrumbs() {

    $separator = '/';
    $breadcrumbs_id = 'philsoc_breadcrumbs';
    $breadcrumbs_class = 'philsoc_breadcrumbs';
    $home_title = esc_html__('Home', 'philsoc');

    // Hide from front page
    if (! is_front_page()) {

        echo '<ul id="' . $breadcrumbs_id . '" class="' . $breadcrumbs_class . ' pads-o">';

        // Home
        echo '<li class="inline-me item-home"><a class="bread-link bread-home cnbl" href="' . esc_url(get_home_url()) . '" title="' . esc_attr($home_title) . '">' . esc_html($home_title) . '</a></li>';

        if (is_category() || is_single()) {
            $post_type = get_post_type();

            if ($post_type !== 'post') {
                $post_type_object = get_post_type_object($post_type);
                $post_type_archive = get_post_type_archive_link($post_type);
                if ($post_type_object && $post_type_archive) {
                    echo '<li class="inline-me item-cat item-custom-post-type-' . esc_attr($post_type) . '"><a class="bread-cat bread-custom-post-type-' . esc_attr($post_type) . '" href="' . esc_url($post_type_archive) . '" title="' . esc_attr($post_type_object->labels->name) . '">' . esc_html($post_type_object->labels->name) . '</a></li>';
                    echo '<li class="inline-me separator"> ' . $separator . ' </li>';
                }
            }

            if (is_category()) {
                echo '<li class="inline-me item-current item-cat"><strong class="bread-current bread-cat">' . esc_html(single_cat_title('', false)) . '</strong></li>';
            } else if (is_single()) {
                $current_title = get_the_title();
                $category = get_the_category();
                if (! empty($category)) {
                    $last_category = $category[count($category) - 1];
                    $get_cat_parents = rtrim(get_category_parents($last_category->term_id, true, ','), ',');
                    $cat_parents = explode(',', $get_cat_parents);
                    $cat_display = '';
                    foreach ($cat_parents as $parents) {
                        $cat_display .= '<li class="inline-me item-cat">' . $parents . '</li>';
                        $cat_display .= '<li class="inline-me separator separator-' . esc_attr($last_category->term_id) . '"> ' . $separator . ' </li>';
                    }
                    echo $cat_display;
                    echo '<li class="inline-me item-current item-' . esc_attr(get_the_ID()) . '"><strong class="bread-current bread-' . esc_attr(get_the_ID()) . '" title="' . esc_attr($current_title) . '">' . esc_html($current_title) . '</strong></li>';
                } else {
                    echo '<li class="inline-me item-current item-' . esc_attr(get_the_ID()) . '"><strong class="bread-current bread-' . esc_attr(get_the_ID()) . '" title="' . esc_attr($current_title) . '">' . esc_html($current_title) . '</strong></li>';
                }
            }
        } else if (is_page()) {
            $post_id = get_the_ID();
            $ancestors = get_post_ancestors($post_id);

            if (! empty($ancestors)) {
                // Ensure ancestors are in top-down order
                $ancestors = array_reverse($ancestors);

                // Add separator after Home only if there are parent pages
                echo '<li class="inline-me separator separator-home"> ' . $separator . ' </li>';

                $printed_ancestors = 0;
                $last_index = count($ancestors) - 1;
                foreach ($ancestors as $i => $ancestor_id) {
                    $ancestor = get_post($ancestor_id);
                    // Skip invalid or non-published ancestors
                    if (! $ancestor || 'publish' !== get_post_status($ancestor)) {
                        continue;
                    }
                    $title = get_the_title($ancestor_id);
                    $permalink = get_permalink($ancestor_id);
                    if (empty($title) || empty($permalink)) {
                        continue;
                    }

                    echo '<li class="inline-me item-page item-page-' . $ancestor_id . '"><a class="bread-page bread-page-' . $ancestor_id . '" href="' . esc_url($permalink) . '" title="' . esc_attr($title) . '">' . esc_html($title) . '</a></li>';
                    $printed_ancestors++;

                    // Only add separator if not the last parent (before current page)
                    if ($i !== $last_index) {
                        echo '<li class="inline-me separator separator-' . $ancestor_id . '"> ' . $separator . ' </li>';
                    }
                }

                // Add separator before current page only if at least one valid ancestor printed
                if ($printed_ancestors > 0) {
                    echo '<li class="inline-me separator separator-current"> ' . $separator . ' </li>';
                }
            } else {
                // No parent pages, add separator after Home
                echo '<li class="inline-me separator separator-home"> ' . $separator . ' </li>';
            }

            $current_title = get_the_title($post_id);
            echo '<li class="inline-me item-current item-' . $post_id . '"><strong class="bread-current bread-' . $post_id . '" title="' . esc_attr($current_title) . '">' . esc_html($current_title) . '</strong></li>';
        } else {
            $current_title = get_the_title();
            echo '<li class="inline-me item-current item-' . esc_attr(get_the_ID()) . '"><strong class="bread-current bread-' . esc_attr(get_the_ID()) . '" title="' . esc_attr($current_title) . '">' . esc_html($current_title) . '</strong></li>';
        }

        echo '</ul>';
    }
}