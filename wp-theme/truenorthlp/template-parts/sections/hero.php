<?php
/**
 * Section: Hero
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero uk-position-relative" uk-slideshow="min-height:450; ratio:1200:550">
   
	<ul id="top" class="uk-slideshow-items">
		<?php while ( have_rows( 'items' ) ) : the_row(); ?><li>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
			<div class="uk-position-cover" style="background-color:rgba(0,0,0,0.3);"></div>			
			<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" class="uk-position-center-left hero-star" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?>

			<div class="uk-position-center uk-text-contrast uk-width-1-1">
				<div class="uk-flex-middle">
					<div class="uk-margin-large-top uk-text-center">
						<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-text-uppercase s4 uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php dd_text( 'text' ); ?></p><?php endif; ?>
						<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-small-top" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					</div>
				</div>
			</div>
		</li><?php endwhile; ?>
	</ul>

</div>
