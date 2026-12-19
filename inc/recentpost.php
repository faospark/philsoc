<?php
/**
 * Extend Recent Posts Widget
 *
 * Adds different formatting to the default WordPress Recent Posts Widget
 */

Class My_Recent_Posts_Widget extends WP_Widget_Recent_Posts {

	function widget($args, $instance) {

		extract( $args );

		$title = apply_filters('widget_title', empty($instance['title']) ? __('Recent Posts' , 'philsoc') : $instance['title'], $instance, $this->id_base);

		// Default to 3 and enforce a maximum of 3 posts
		if ( empty( $instance['number'] ) || ! $number = absint( $instance['number'] ) ) {
			$number = 3;
		} else {
			$number = min( $number, 3 );
		}

		$r = new WP_Query( apply_filters( 'widget_posts_args', array( 'posts_per_page' => $number, 'no_found_rows' => true, 'post_status' => 'publish', 'ignore_sticky_posts' => true ) ) );
		if( $r->have_posts() ) :

			echo $before_widget;
			if( $title ) echo $before_title . $title . $after_title; ?>
			<ul class="philsoc-recent">
				<?php while( $r->have_posts() ) : $r->the_post(); ?>
					<?php get_template_part('template-parts/content', 'archive'); ?>
				<?php endwhile; ?>
			</ul>

			<?php
			echo $after_widget;

			wp_reset_postdata();

		endif;
	}
}
function philsoc_recent_widget_registration() {
	unregister_widget('WP_Widget_Recent_Posts');
	register_widget('My_Recent_Posts_Widget');
	
}
add_action('widgets_init', 'philsoc_recent_widget_registration');