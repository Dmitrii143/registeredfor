<?php
/**
 * Стаж пользователя — русские строки.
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
		1	=> '%d секунду',
		2	=> '%d секунды',
		3	=> '%d секунд',
	],
	'D_MINUTES'	=> [
		1	=> '%d минуту',
		2	=> '%d минуты',
		3	=> '%d минут',
	],
	'D_HOURS'	=> [
		1	=> '%d час',
		2	=> '%d часа',
		3	=> '%d часов',
	],
	'D_MDAY'	=> [
		1	=> '%d день',
		2	=> '%d дня',
		3	=> '%d дней',
	],
	'D_MON'		=> [
		1	=> '%d месяц',
		2	=> '%d месяца',
		3	=> '%d месяцев',
	],
	'D_YEAR'	=> [
		1	=> '%d год',
		2	=> '%d года',
		3	=> '%d лет',
	],

	'REGISTEREDFOR'	=> 'Стаж',
	'RF_JUST_NOW'	=> 'только что',
]);
