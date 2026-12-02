<?php
/**
 * Publications table with filters.
 */
get_header(); ?>
<main id="main-content">
	<div class="eo2-container">
		<h1>Publications</h1>
		<?php get_template_part( 'template-parts/filter-form' ); ?>
		<?php if ( have_posts() ) : ?>
		<div class="eo2-table-wrap">
		<table class="eo2-table">
			<thead><tr><th>Year</th><th>Title</th><th>Source</th><th>Type</th><th>Links</th></tr></thead>
			<tbody>
			<?php while ( have_posts() ) : the_post();
				$types = get_the_terms( get_the_ID(), 'eo2_study_type' );
				$links = array_filter( array(
					eo2_file_link( eo2_field( 'pdf' ), 'Full paper' ),
					eo2_file_link( eo2_field( 'summary_pdf' ), 'Summary' ),
					eo2_field( 'external_url' ) ? '<a href="' . esc_url( eo2_field( 'external_url' ) ) . '" target="_blank" rel="noopener">Journal</a>' : '',
				) );
			?>
				<tr>
					<td class="eo2-year"><?php echo esc_html( eo2_field( 'pub_year' ) ); ?></td>
					<td><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><?php if ( eo2_field( 'authors' ) ) : ?><div class="eo2-meta"><?php echo esc_html( eo2_field( 'authors' ) ); ?></div><?php endif; ?></td>
					<td><?php echo esc_html( eo2_field( 'journal' ) ); ?></td>
					<td><?php echo ( $types && ! is_wp_error( $types ) ) ? esc_html( implode( ', ', wp_list_pluck( $types, 'name' ) ) ) : ''; ?></td>
					<td><?php echo wp_kses_post( implode( ' &middot; ', $links ) ); ?></td>
				</tr>
			<?php endwhile; ?>
			</tbody>
		</table>
		</div>
		<?php else : ?>
			<p>No publications match those filters.</p>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
