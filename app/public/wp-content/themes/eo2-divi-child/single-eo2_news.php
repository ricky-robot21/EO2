<?php
get_header();
while ( have_posts() ) : the_post(); ?>
<main id="main-content">
	<div class="eo2-container">
		<p><a href="<?php echo esc_url( get_post_type_archive_link( 'eo2_news' ) ); ?>">&larr; Recent news</a></p>
		<h1><?php the_title(); ?></h1>
		<div><?php the_content(); ?></div>
		<?php if ( eo2_field( 'external_url' ) ) : ?><p><a href="<?php echo esc_url( eo2_field( 'external_url' ) ); ?>" target="_blank" rel="noopener">Read at source</a></p><?php endif; ?>
		<?php eo2_adjacent_nav( 'News' ); ?>
	</div>
</main>
<?php endwhile; get_footer(); ?>
