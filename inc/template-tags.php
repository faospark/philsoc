<?php

/**
 * Custom template tags for this theme.
 * Eventually, some of the functionality here could be replaced by core features.
 * @package psm
 */
if (!function_exists('philsoc_posted_on')) :
	/**
	 * Prints HTML with meta information for the current post-date/time and author.
	 *
	 * This function now also handles the output for archive contexts (merged with philsoc_archive_posted_on).
	 * The old philsoc_archive_posted_on() is now a wrapper for this function for backward compatibility.
	 */
	function philsoc_posted_on($context = '') {
		// $context can be 'archive' or ''
		if ($context === 'archive') {
			$time_string = '<time class="entry-date published cnbl" itemprop="dateCreated" datetime="%1$s">%2$s</time><time class="entry-date published updated hide-me" itemprop="dateModified" datetime="%3$s">%4$s</time>';
			$byline = ' <span class="author vcard fn n sr-only cnbl" ><svg class="icon icon-person icon-text font-1"  aria-hidden="true"><use xlink:href="#icon-person"></use></svg> ' . esc_html(get_the_author()) . '</span>';
			echo '<span class="posted-on tar-post-date cnbl"><svg class="icon icon-clock icon-text font-1"  aria-hidden="true"> <use xlink:href="#icon-clock"></use></svg> ' .  sprintf(
				$time_string,
				esc_attr(get_the_date(DATE_W3C)),
				esc_html(get_the_date()),
				esc_attr(get_the_modified_date(DATE_W3C)),
				esc_html(get_the_modified_date())
			) . '</span><span class="byline bypostauthor tar-post-user cnbl">' . $byline . '</span>';
		} else {
			if (is_page()) {
				$time_string = '<time class="entry-date cnbl updated hide-me" itemprop="dateModified" datetime="%3$s">%4$s</time><time class="entry-date cnbl published updated" itemprop="datePublished" datetime="%1$s">%2$s</time>';
			} elseif (is_single()) {
				$time_string = '<time class="entry-date cnbl published" itemprop="datePublished" datetime="%1$s">%2$s</time><time class="entry-date cnbl published updated hide-me" itemprop="dateModified" datetime="%3$s">%4$s</time>';
			} else {
				// fallback for other contexts
				$time_string = '<time class="entry-date cnbl published" itemprop="datePublished" datetime="%1$s">%2$s</time>';
			}
			$time_string = sprintf(
				$time_string,
				esc_attr(get_the_date(DATE_W3C)),
				esc_html(get_the_date()),
				esc_attr(get_the_modified_date(DATE_W3C)),
				esc_html(get_the_modified_date())
			);
			$byline = esc_html(get_the_author());
			echo '<span class="posted-on tar-post-date cnbl"><svg class="icon icon-clock icon-text font-1"  aria-hidden="true"> <use xlink:href="#icon-clock"></use></svg> ' . '<a class="" href="' . esc_url(get_permalink()) . '" rel="bookmark" itemprop="url">' . $time_string . '</a></span>' .
				'<span class="byline bypostauthor tar-post-user author vcard cnbl" itemprop="author" itemscope itemtype="https://schema.org/Person" ><svg class="icon icon-person icon-text font-1"  aria-hidden="true"><use xlink:href="#icon-person"></use></svg> <span itemprop="name">' . $byline . '</span></span>';
		}
	}
endif;
if (!function_exists('philsoc_entry_footer')) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 *
	 * This function now also handles the output for archive contexts (merged with philsoc_archive_entry_footer).
	 * The old philsoc_archive_entry_footer() is now a wrapper for this function for backward compatibility.
	 */
	function philsoc_entry_footer($context = '') {
		// $context can be 'archive' or ''
		if ($context === 'archive') {
			// Archive context: only show cats/tags, no comments/edit link
			if ('post' === get_post_type()) {
				$categories_list = get_the_category_list(' , ', esc_html(' , '));
				if ($categories_list && philsoc_categorized_blog()) {
					printf('<span class="cat-links tar-post-cats cnbl"><svg class="icon icon-folder icon-text font-1"  aria-hidden="true"><use xlink:href="#icon-folder"></use></svg> %1$s</span>', $categories_list);
				}
				$tags_list = get_the_tag_list(' , ', esc_html(' , '));
				if ($tags_list) {
					printf('<span class="tags-links tar-post-tags cnbl"><svg class="icon icon-tag icon-text font-1"  aria-hidden="true"><use xlink:href="#icon-tag"></use></svg> %1$s</span>', $tags_list);
				}
			}
		} else {
			// Default context: cats/tags/comments/edit link
			if ('post' === get_post_type()) {
				$categories_list = get_the_category_list(' , ', esc_html(' , '));
				if ($categories_list && philsoc_categorized_blog()) {
					// add classes to category links
					$categories_list = str_replace('<a ', '<a class="cnbl ml-1" ', $categories_list);
					printf('<span class="cat-links tar-post-cats cnbl" itemprop="articleSection"><svg class="icon icon-folder icon-text font-1"  aria-hidden="true"><use xlink:href="#icon-folder"></use></svg> %1$s</span>', $categories_list);
				}
				$tags_list = get_the_tag_list(' , ', esc_html(', '));
				if ($tags_list) {
					// add classes to tag links
					$tags_list = str_replace('<a ', '<a class="cnbl ml-1" ', $tags_list);
					printf('<span class="tags-links tar-post-tags cnbl"><svg class="icon icon-tag icon-text font-1"  aria-hidden="true"><use xlink:href="#icon-tag"></use></svg> %1$s</span>', $tags_list);
				}
			}
			if (!is_single() && !post_password_required() && (comments_open() || get_comments_number())) {
				echo '<span class="comments-link">';
				comments_popup_link(esc_html__('Leave a comment', 'philsoc'), esc_html('1 Comment'), esc_html('% Comments'));
				echo '</span>';
			}
			edit_post_link(
				sprintf(
					/* translators: %s: Name of current post */
					esc_html__('Edit %s', 'philsoc'),
					the_title('<span class="screen-reader-text">"', '"</span>', false)
				),
				'<span class="edit-link tar-post-edit byline cnbl"><svg class="icon icon-create icon-text font-1"  aria-hidden="true"><use xlink:href="#icon-create"></use></svg >',
				'</span>',
				null,
				'edit cnbl ml-1'
			);
		}
	}
endif;
/**
 * Returns true if a blog has more than 1 category.
 *
 * @return bool
 */
function philsoc_categorized_blog() {
	if (false === ($all_the_cool_cats = get_transient('philsoc_categories'))) {
		// Create an array of all the categories that are attached to posts.
		$all_the_cool_cats = get_categories(array(
			'fields'     => 'ids',
			'hide_empty' => 1,
			// We only need to know if there is more than one category.
			'number'     => 2,
		));
		// Count the number of categories that are attached to the posts.
		$all_the_cool_cats = count($all_the_cool_cats);
		set_transient('philsoc_categories', $all_the_cool_cats);
	}

	return $all_the_cool_cats > 1 ? true : false;
}

function philsoc_publisher_name() {
	$site_pubname = esc_html(get_bloginfo('name'));
	echo '<div itemprop="publisher" itemscope itemtype="http://schema.org/Organization" class="hide-me screen-reader-text" >
    <span itemprop="name">' . $site_pubname . '</span>
    <img alt="logo" itemprop="image" src="' . esc_url(get_site_icon_url('150')) . '" ></div>';
}

/**
 * Flush out the transients used in philsoc_categorized_blog.
 */
function philsoc_category_transient_flusher() {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	// Like, beat it. Dig?
	delete_transient('philsoc_categories');
}

add_action('edit_category', 'philsoc_category_transient_flusher');
add_action('save_post', 'philsoc_category_transient_flusher');

/**
 * Flush out the transients used in Page slider.
 */
add_action('publish_post', 'philsoc_slider_transient_flusher');
function philsoc_slider_transient_flusher() {
	delete_transient('latest_featured_home_posts');
}

//add_action( 'wp_update_nav_menu', 'philsoc_mainmenu_transient_flusher' );
//function philsoc_mainmenu_transient_flusher() {
//	delete_transient( 'primary_menu' );
//}