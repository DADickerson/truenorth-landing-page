<?php
/**
 * Section: Content
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-xsmall uk-position-relative uk-text-center">
	<div class="uk-container pull">
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-align-center"><?php endif; ?>
		
		
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		
		<div class="uk-child-width-1-2 uk-child-width-auto@m uk-flex uk-flex-middle uk-flex-center uk-grid-large team-names" uk-scrollspy="target: > div; cls: uk-animation-fade; delay: 500" uk-grid>
			<div>				
				<strong><?php dd_text( 'text' ); ?><sup>®</sup></strong><br />
				<?php dd_text( 'text_2' ); ?>
			</div>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<?php dd_text( 'text' ); ?>
			</div>
			<?php endwhile; ?>
			<div>
				<strong><?php dd_text( 'text_3' ); ?><sup>®</sup><?php dd_text( 'text_4' ); ?><sup>®</sup></strong><br />
				<?php dd_text( 'text_5' ); ?>
			</div>
		</div>
		
		<br /><hr class="uk-width-1-4 uk-align-center" />
		
		<?php if ( get_sub_field( 'heading_2' ) ) : ?><h1 uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php dd_text( 'heading_2' ); ?></h1><?php endif; ?>
		<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="button uk-text-uppercase s4 font12" uk-scrollspy="cls: uk-animation-fade; delay: 800" uk-scroll><?php dd_link_title( 'link' ); ?></a><?php endif; ?>

		<br  />

		<div class="uk-width-3-4@m uk-align-center lh8" uk-scrollspy="cls: uk-animation-fade; delay:1000">
			<?php the_sub_field( 'text_6' ); ?>
		</div>
	</div>
</div>
