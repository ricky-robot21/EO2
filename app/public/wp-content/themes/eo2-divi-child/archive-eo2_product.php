<?php
/**
 * Product list. Used for /products/ and product category archives.
 */
get_header();
$current = get_queried_object();
$terms   = get_terms( array( 'taxonomy' => 'eo2_product_category', 'hide_empty' => true ) );
?>
<main id="main-content">
	<div class="eo2-container">
		<h1><?php post_type_archive_title(); ?></h1>

		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
			<ul class="eo2-filter">
				<li class="<?php echo is_post_type_archive( 'eo2_product' ) ? 'is-active' : ''; ?>"><a href="<?php echo esc_url( get_post_type_archive_link( 'eo2_product' ) ); ?>">All</a></li>
				<?php foreach ( $terms as $term ) : ?>
					<li class="<?php echo ( $current instanceof WP_Term && $current->term_id === $term->term_id ) ? 'is-active' : ''; ?>"><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="eo2-grid">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/product-card' ); endwhile; ?>
			</div>
		<?php else : ?>
			<p>No products found.</p>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
