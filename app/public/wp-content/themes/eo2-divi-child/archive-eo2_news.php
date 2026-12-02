<?php
get_header(); ?>
<main id="main-content">
	<div class="eo2-container">
		<h1>Recent News</h1>
		<?php echo wp_kses_post( eo2_results_count() ); ?>
		<?php if ( have_posts() ) : ?>
		<ul class="eo2-list">
			<?php while ( have_posts() ) : the_post();
				$url  = eo2_field( 'external_url' );
				$date = eo2_field( 'news_date' );
				$href = $url ? $url : get_permalink(); ?>
				<li>
					<h2 class="eo2-card__title"><a href="<?php echo esc_url( $href ); ?>"<?php echo $url ? ' target="_blank" rel="noopener"' : ''; ?>><?php the_title(); ?></a></h2>
					<p class="eo2-meta"><?php echo esc_html( implode( ' | ', array_filter( array( $date ? date_i18n( get_option( 'date_format' ), strtotime( $date ) ) : '', eo2_field( 'source' ) ) ) ) ); ?></p>
					<?php the_excerpt(); ?>
				</li>
			<?php endwhile; ?>
		</ul>
		<?php eo2_pager(); ?>
		<?php else : ?><p>No news yet.</p><?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
