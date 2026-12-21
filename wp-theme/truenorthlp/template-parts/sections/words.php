<?php
/**
 * Section: Words
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-background-cover" style="background-image: url(<?php dd_image( 'background_image' ); ?>); padding-bottom:calc(25% + 50px);">
	<div class="uk-container">

		<div class="uk-text-center uk-width-3-5@m uk-align-center">
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large w500" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 200"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-width-4-5@m uk-align-center" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 400"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
		</div>

	</div>
</div>
