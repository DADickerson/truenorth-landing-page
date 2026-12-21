<?php
/**
 * Page head and site header. Edit the header under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
if ( ! dd_hide( 'header' ) ) :
	ob_start();
	while ( have_rows( 'header', 'option' ) ) :
		the_row();
		?>
<div class="header uk-position-absolute" style="width:100%; background: rgba(39, 39, 39, 0); margin-bottom:-10%; z-index:2" id="top">
	<div class="uk-container-alt">

		<div class="uk-flex-center uk-position-relative" uk-grid>
			<div class="uk-width-1-4@m">
				<a href="<?php dd_url( 'link_url' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="logo" style="margin-top:5%;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
			</div>
			<div class="uk-position-bottom-right uk-position-absolute header-btn">
				<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="button" target="outside"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
			</div>
			<div class="uk-position-bottom-right uk-position-absolute bottom">
				<?php if ( get_sub_field( 'link_2' ) ) : ?><a class="btn" href="<?php dd_link_url( 'link_2' ); ?>" uk-toggle><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?>
				
				<div id="modal-center" class="uk-flex-top" uk-modal>
					<div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical uk-text-contrast" style="background-color:#173A31;">
						<button class="uk-modal-close-default" type="button" uk-close></button>
						<div class="uk-text-center">
							<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
							<?php the_sub_field( 'text' ); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div></div>


		<?php
	endwhile;
	echo dd_mark_current( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
endif;
?>
