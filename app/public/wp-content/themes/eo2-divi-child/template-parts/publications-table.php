<?php
/**
 * Publications results table. Used by the archive and the topic / study type archives.
 */
echo wp_kses_post( eo2_results_count() );
if ( have_posts() ) : ?>
<div class="eo2-table-wrap">
<table class="eo2-table">
	<caption>Publications</caption>
	<thead><tr><th scope="col">Year</th><th scope="col">Title</th><th scope="col">Source</th><th scope="col">Type</th><th scope="col">Links</th></tr></thead>
	<tbody>
	<?php while ( have_posts() ) : the_post();
		$types = get_the_terms( get_the_ID(), 'eo2_study_type' );
		$ext   = eo2_field( 'external_url' );
		$links = array_filter( array(
			eo2_file_link( eo2_field( 'pdf' ), 'Full paper' ),
			eo2_file_link( eo2_field( 'summary_pdf' ), 'Summary' ),
			$ext ? '<a href="' . esc_url( $ext ) . '" target="_blank" rel="noopener">Journal</a>' : '',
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
	<p>No publications match those filters. <a href="<?php echo esc_url( get_post_type_archive_link( 'eo2_publication' ) ); ?>">Reset the filters</a>.</p>
<?php endif;
