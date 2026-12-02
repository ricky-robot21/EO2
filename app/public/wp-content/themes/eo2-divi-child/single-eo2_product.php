<?php
/**
 * Product detail.
 */
get_header();
while ( have_posts() ) : the_post();
	$formerly = eo2_field( 'formerly_known_as' );
	$size     = eo2_field( 'size' );
	$adhesive = get_field_object( 'adhesive_option' );
	$ifu      = eo2_field( 'ifu_spec_pdf' );
	$reimb    = eo2_field( 'reimbursement_note' );
	$gallery  = eo2_field( 'gallery' );
	$cats     = get_the_terms( get_the_ID(), 'eo2_product_category' );
	$adh_val  = $adhesive ? $adhesive['value'] : '';
	$adh_lbl  = ( $adhesive && $adh_val && 'na' !== $adh_val ) ? $adhesive['choices'][ $adh_val ] : '';
	?>
<main id="main-content">
	<div class="eo2-container">
		<p><a href="<?php echo esc_url( get_post_type_archive_link( 'eo2_product' ) ); ?>">&larr; All products</a></p>
		<div class="eo2-product">
			<div class="eo2-product__gallery">
				<?php if ( $gallery ) : foreach ( $gallery as $img ) : ?>
					<img src="<?php echo esc_url( $img['sizes']['large'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ); ?>">
				<?php endforeach; elseif ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); endif; ?>
			</div>
			<div class="eo2-product__info">
				<?php if ( $cats && ! is_wp_error( $cats ) ) : ?><span class="eo2-card__cat"><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( $formerly ) : ?>
					<p class="eo2-product__notice">Formerly <?php echo esc_html( $formerly ); ?>.</p>
				<?php endif; ?>
				<div class="eo2-product__content"><?php the_content(); ?></div>

				<?php if ( $size || $adh_lbl || $reimb ) : ?>
				<table class="eo2-specs">
					<?php if ( $size ) : ?><tr><th>Size</th><td><?php echo esc_html( $size ); ?></td></tr><?php endif; ?>
					<?php if ( $adh_lbl ) : ?><tr><th>Adhesive</th><td><?php echo esc_html( $adh_lbl ); ?></td></tr><?php endif; ?>
					<?php if ( $reimb ) : ?><tr><th>Reimbursement</th><td><?php echo nl2br( esc_html( $reimb ) ); ?></td></tr><?php endif; ?>
				</table>
				<?php endif; ?>

				<?php if ( $ifu ) : ?>
					<p><a class="et_pb_button" href="<?php echo esc_url( $ifu['url'] ); ?>" target="_blank" rel="noopener">Download IFU / specs (PDF)</a></p>
				<?php endif; ?>
				<p><a class="et_pb_button" href="<?php echo esc_url( home_url( '/request-information/' ) ); ?>">Request information</a></p>
			</div>
		</div>
	</div>
</main>
<?php endwhile; get_footer(); ?>
