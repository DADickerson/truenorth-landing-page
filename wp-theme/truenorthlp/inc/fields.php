<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero' => array( 'label' => 'Hero', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
				dd_f( 'text', 'text', 'Text', 'WELCOME TO TRUENORTH' ),
				dd_f( 'text', 'heading', 'Heading', 'The next step of our journey begins, together.' ),
			) ),
		) ),
		'words' => array( 'label' => 'Words', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'textarea', 'text', 'Text', 'Vowels Stovern began with a mission to create fin…' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'And now, our new name is a true reflection of tha…' ),
		) ),
		'words_2' => array( 'label' => 'Words 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Introducing' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'content' => array( 'label' => 'Content', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Your TrueNorth Team' ),
			dd_f( 'text', 'text', 'Text', 'Troy Stovern, CFP' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Founding Partner and COO' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'textarea', 'text', 'Text', 'Cari Ray Director of Operations' ),
			) ),
			dd_f( 'text', 'text_3', 'Text 3', 'Bryan Vowels, CFP' ),
			dd_f( 'text', 'text_4', 'Text 4', ', CFA' ),
			dd_f( 'text', 'text_5', 'Text 5', 'Founding Partner and CEO' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Do you know where you want to go?' ),
			dd_f( 'link', 'link', 'Link', 'Do You Know How to Get There?' ),
			dd_f( 'wysiwyg', 'text_6', 'Text 6' ),
		) ),
		'split_section' => array( 'label' => 'Split Section', 'fields' => array(
			dd_f( 'text', 'embed_url', 'Embed Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Contact Us' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'link', 'link', 'Link', 'Client Portal' ),
		dd_f( 'link', 'link_2', 'Link 2', 'Contact' ),
		dd_f( 'text', 'heading', 'Heading', 'Contact Us' ),
		dd_f( 'wysiwyg', 'text', 'Text' ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'textarea', 'text', 'Text', 'Disclosures' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'View Form CRS' ),
		) ),
		dd_f( 'text', 'text_2', 'Text 2', 'BACK TO TOP' ),
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image_2', 'Image 2' ),
	);
}
