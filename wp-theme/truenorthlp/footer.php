<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<div class="uk-section uk-section-xsmall uk-section-primary footer uk-text-left@m uk-text-center">
	<div class="uk-container-alt">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-auto@m">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="80" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
			</div>
			<div class="uk-width-auto@m">
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-margin-remove"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<ul class="uk-list uk-column-1-2@m uk-margin-remove">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" target="outside"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</div>
			<div class="uk-width-expand@m uk-text-right@m">
				<strong><?php dd_text( 'text_2' ); ?> &nbsp; &nbsp;<a href="<?php dd_url( 'link_url' ); ?>" uk-scroll><?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" width="30" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?></a></strong>
			</div>
		</div>

	</div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
