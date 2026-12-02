<?php
get_header();
while ( have_posts() ) : the_post();
	$types  = get_the_terms( get_the_ID(), 'eo2_study_type' );
	$topics = get_the_terms( get_the_ID(), 'eo2_pub_topic' );
	?>
<main id="main-content">
	<div class="eo2-container">
		<p><a href="<?php echo esc_url( get_post_type_archive_link( 'eo2_publication' ) ); ?>">&larr; All publications</a></p>
		<h1><?php the_title(); ?></h1>
		<p class="eo2-meta">
			<?php echo esc_html( implode( ' | ', array_filter( array( eo2_field( 'authors' ), eo2_field( 'journal' ), eo2_field( 'pub_year' ) ) ) ) ); ?>
		</p>
		<?php if ( $types && ! is_wp_error( $types ) ) : ?><p class="eo2-meta">Study type: <?php echo esc_html( implode( ', ', wp_list_pluck( $types, 'name' ) ) ); ?></p><?php endif; ?>
		<?php if ( $topics && ! is_wp_error( $topics ) ) : ?><p class="eo2-meta">Topic: <?php echo esc_html( implode( ', ', wp_list_pluck( $topics, 'name' ) ) ); ?></p><?php endif; ?>
		<div><?php the_content(); ?></div>
		<?php if ( eo2_field( 'citation' ) ) : ?><p class="eo2-meta"><?php echo nl2br( esc_html( eo2_field( 'citation' ) ) ); ?></p><?php endif; ?>
		<p>
			<?php
			echo wp_kses_post( implode( ' ', array_filter( array(
				eo2_file_link( eo2_field( 'pdf' ), 'Download full paper' ),
				eo2_file_link( eo2_field( 'summary_pdf' ), 'Download summary' ),
			) ) ) );
			if ( eo2_field( 'external_url' ) ) : ?>
				<a href="<?php echo esc_url( eo2_field( 'external_url' ) ); ?>" target="_blank" rel="noopener">View at source</a>
			<?php endif; ?>
		</p>
		<?php eo2_adjacent_nav( 'Publications' ); ?>
	</div>
</main>
<?php endwhile; get_footer(); ?>
