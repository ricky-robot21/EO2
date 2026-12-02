<?php
/**
 * Publications filter form. GET based, so results are linkable.
 */
$sel   = function ( $param ) { return isset( $_GET[ $param ] ) ? sanitize_text_field( wp_unslash( $_GET[ $param ] ) ) : ''; };
$years = eo2_publication_years();
$topics = get_terms( array( 'taxonomy' => 'eo2_pub_topic', 'hide_empty' => true ) );
$types  = get_terms( array( 'taxonomy' => 'eo2_study_type', 'hide_empty' => true ) );
?>
<form class="eo2-filterform" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'eo2_publication' ) ); ?>">
	<label>Search<input type="search" name="s_q" value="<?php echo esc_attr( $sel( 's_q' ) ); ?>"></label>
	<label>Year
		<select name="pub_year"><option value="">All years</option>
		<?php foreach ( $years as $y ) : ?><option value="<?php echo esc_attr( $y ); ?>" <?php selected( $sel( 'pub_year' ), $y ); ?>><?php echo esc_html( $y ); ?></option><?php endforeach; ?>
		</select></label>
	<?php if ( $topics && ! is_wp_error( $topics ) ) : ?>
	<label>Topic
		<select name="pub_topic"><option value="">All topics</option>
		<?php foreach ( $topics as $t ) : ?><option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( $sel( 'pub_topic' ), $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option><?php endforeach; ?>
		</select></label>
	<?php endif; ?>
	<?php if ( $types && ! is_wp_error( $types ) ) : ?>
	<label>Study type
		<select name="pub_study_type"><option value="">All types</option>
		<?php foreach ( $types as $t ) : ?><option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( $sel( 'pub_study_type' ), $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option><?php endforeach; ?>
		</select></label>
	<?php endif; ?>
	<button type="submit" class="et_pb_button">Filter</button>
	<a href="<?php echo esc_url( get_post_type_archive_link( 'eo2_publication' ) ); ?>">Reset</a>
</form>
