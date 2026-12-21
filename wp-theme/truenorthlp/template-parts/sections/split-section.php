<?php
/**
 * Section: Split Section
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large" id="contact">
	<div class="uk-container-alt">

		<div class="uk-child-width-expand@s uk-text-center uk-grid-collapse" uk-grid>
			<div>
				<iframe src="<?php dd_url( 'embed_url' ); ?>" width="100%" height="550" style="border:0; position:relative; z-index:1;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
			<div>
				<div class="uk-text-contrast uk-flex uk-flex-middle uk-flex-center uk-position-relative contact-box" style="background-color:#627580; max-width:700px; height:550px; z-index:0">
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="position:absolute; top:0; left:0; height:100%;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
					<div class="uk-container uk-container-alt">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
						<?php the_sub_field( 'text' ); ?>
					</div>
				</div>
			</div>
		</div>
		
	</div>
</div>
