<?php
/**
 * صحيفة الحاكم الواحد — GeneratePress child theme.
 * Runs on GeneratePress (free) alone: no GP Premium, no GenerateBlocks.
 * Each feature lives in its own file under inc/.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HK_VERSION', '2.4.1' );
define( 'HK_DIR', get_stylesheet_directory() );
define( 'HK_URI', get_stylesheet_directory_uri() );

foreach ( array(
	'sections',   // the seven sections and their categories
	'setup',      // assets, fonts, GP settings, one-time site setup
	'header',     // masthead, search, date, section bar, off-canvas menu
	'ticker',     // front-page news ticker
	'meta',       // extra post fields: asker, topic, event date and place
	'cards',      // post cards and post picks shared by every listing
	'heroes',     // page / archive / search heroes
	'single',     // single post pieces: meta, post nav
	'links',      // footer link row: our other websites and accounts
	'footer',     // site footer
	'forms',      // comment form wording, contact form shortcode
	'ask',        // Ask the President dialog, reader questions in WP admin
	'customizer', // account URL fields, front-page hero copy
	'perf',       // LiteSpeed Cache exclusions
	'icons',      // favicon and home-screen icons
	'login',      // login page: site emblem and name, brand colours
	'hardening',  // no login names in public, XML-RPC off
	'seo',        // Rank Math defaults for this site, applied once
) as $hk_part ) {
	require HK_DIR . '/inc/' . $hk_part . '.php';
}
