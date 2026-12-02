<?php
$cats  = get_the_terms( get_the_ID(), 'eo2_product_category' );
$short = eo2_field( 'short_description' );
?>
<article class="eo2-card">
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="eo2-card__img" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a>
	<?php endif; ?>
	<div class="eo2-card__body">
		<?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
			<span class="eo2-card__cat"><?php echo esc_html( $cats[0]->name ); ?></span>
		<?php endif; ?>
		<h2 class="eo2-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<?php if ( $short ) : ?><p><?php echo esc_html( $short ); ?></p><?php endif; ?>
		<a class="eo2-card__more" href="<?php the_permalink(); ?>">View product</a>
	</div>
</article>
