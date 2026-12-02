<?php
get_header(); ?>
<main id="main-content">
	<div class="eo2-container">
		<h1>Case Studies</h1>
		<form class="eo2-filterform" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'eo2_case_study' ) ); ?>">
			<label>Search<input type="search" name="s_q" value="<?php echo esc_attr( isset( $_GET['s_q'] ) ? sanitize_text_field( wp_unslash( $_GET['s_q'] ) ) : '' ); ?>"></label>
			<button type="submit" class="et_pb_button">Search</button>
		</form>
		<?php if ( have_posts() ) : ?>
		<div class="eo2-table-wrap">
		<table class="eo2-table">
			<thead><tr><th>Case study</th><th>Clinician / Facility</th><th>Wound type</th><th>Links</th></tr></thead>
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
		<?php else : ?><p>No case studies found.</p><?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
