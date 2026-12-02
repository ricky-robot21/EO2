<?php
get_header();
$sel    = function ( $k ) { return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; };
$wounds = eo2_meta_values( 'wound_type', 'eo2_case_study' );
?>
<main id="main-content">
	<div class="eo2-container">
		<h1>Case Studies</h1>
		<form class="eo2-filterform" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'eo2_case_study' ) ); ?>">
			<label>Search<input type="search" name="s_q" value="<?php echo esc_attr( $sel( 's_q' ) ); ?>"></label>
			<?php if ( $wounds ) : ?>
			<label>Wound type
				<select name="wound_type"><option value="">All wound types</option>
				<?php foreach ( $wounds as $w ) : ?><option value="<?php echo esc_attr( $w ); ?>" <?php selected( $sel( 'wound_type' ), $w ); ?>><?php echo esc_html( $w ); ?></option><?php endforeach; ?>
				</select></label>
			<?php endif; ?>
			<button type="submit" class="et_pb_button">Filter</button>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'eo2_case_study' ) ); ?>">Reset</a>
		</form>
		<?php echo wp_kses_post( eo2_results_count() ); ?>
		<?php if ( have_posts() ) : ?>
		<div class="eo2-table-wrap">
		<table class="eo2-table">
			<caption>Case studies</caption>
			<thead><tr><th scope="col">Case study</th><th scope="col">Clinician / Facility</th><th scope="col">Wound type</th><th scope="col">Links</th></tr></thead>
			<tbody>
			<?php while ( have_posts() ) : the_post(); ?>
				<tr>
					<td><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></td>
					<td><?php echo esc_html( eo2_field( 'clinician' ) ); ?></td>
					<td><?php echo esc_html( eo2_field( 'wound_type' ) ); ?></td>
					<td><?php echo wp_kses_post( eo2_file_link( eo2_field( 'pdf' ), 'PDF' ) ); ?></td>
				</tr>
			<?php endwhile; ?>
			</tbody>
		</table>
		</div>
		<?php else : ?><p>No case studies match those filters. <a href="<?php echo esc_url( get_post_type_archive_link( 'eo2_case_study' ) ); ?>">Reset the filters</a>.</p><?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
