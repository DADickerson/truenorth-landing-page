<?php
/**
 * Section: Words 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-primary uk-position-relative" style="clip-path: polygon(0 25%, 100% 0, 100% 100%, 0% 100%); padding-top:150px; margin-top:-25%;">
	<div class="uk-container uk-container-small">
		<div class="uk-text-center uk-position-relative" style="margin-bottom:15%;">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-center uk-text-contrast" uk-scrollspy="cls: uk-animation-fade; delay: 500"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			<a href="<?php dd_url( 'link_url' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-width-1-2@m" uk-scrollspy="cls: uk-animation-fade; delay: 800"><?php endif; ?></a>
		</div>
	</div>
</div>
