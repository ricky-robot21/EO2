<?php
get_header();
while ( have_posts() ) : the_post(); $gallery = eo2_field( 'gallery' ); ?>
<main id="main-content">
	<div class="eo2-container">
		<p><a href="<?php echo esc_url( get_post_type_archive_link( 'eo2_case_study' ) ); ?>">&larr; All case studies</a></p>
		<h1><?php the_title(); ?></h1>
		<p class="eo2-meta"><?php echo esc_html( implode( ' | ', array_filter( array( eo2_field( 'clinician' ), eo2_field( 'wound_type' ) ) ) ) ); ?></p>
		<?php if ( eo2_field( 'summary' ) ) : ?><p><?php echo nl2br( esc_html( eo2_field( 'summary' ) ) ); ?></p><?php endif; ?>
		<div><?php the_content(); ?></div>
		<?php if ( $gallery ) : ?><div class="eo2-grid"><?php foreach ( $gallery as $img ) : ?><img src="<?php echo esc_url( $img['sizes']['medium_large'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ); ?>"><?php endforeach; ?></div><?php endif; ?>
		<p><?php echo wp_kses_post( eo2_file_link( eo2_field( 'pdf' ), 'Download PDF' ) ); ?></p>
		<?php eo2_adjacent_nav( 'Case studies' ); ?>
	</div>
</main>
<?php endwhile; get_footer(); ?>
