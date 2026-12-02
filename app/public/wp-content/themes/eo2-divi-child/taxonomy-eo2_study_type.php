<?php
/**
 * Publications library with filters.
 */
get_header(); ?>
<main id="main-content">
	<div class="eo2-container">
		<h1><?php echo is_tax() ? esc_html( single_term_title( '', false ) ) . ' publications' : 'Publications'; ?></h1>
		<?php get_template_part( 'template-parts/filter-form' ); ?>
		<?php get_template_part( 'template-parts/publications-table' ); ?>
	</div>
</main>
<?php get_footer(); ?>
