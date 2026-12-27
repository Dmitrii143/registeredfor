<?php
/**
 * Стаж пользователя — английские строки.
 *
 * @license GNU General Public License, version 2 (GPL-2.0)
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [

	'D_SECONDS'	=> [
		1	=> '%d second',
		2	=> '%d seconds',
	],
	'D_MINUTES'	=> [
		1	=> '%d minute',
		2	=> '%d minutes',
	],
	'D_HOURS'	=> [
		1	=> '%d hour',
		2	=> '%d hours',
	],
	'D_MDAY'	=> [
		1	=> '%d day',
		2	=> '%d days',
	],
	'D_MON'		=> [
		1	=> '%d month',
		2	=> '%d months',
	],
	'D_YEAR'	=> [
		1	=> '%d year',
		2	=> '%d years',
	],

	'REGISTEREDFOR'	=> 'Registered for',
	'RF_JUST_NOW'	=> 'just now',
]);
