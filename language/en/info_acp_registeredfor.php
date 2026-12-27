<?php
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'ACP_MIRTAYNA_RF_TITLE'				=> 'Membership timespan',
	'ACP_MIRTAYNA_RF_SETTINGS'			=> 'Membership timespan settings',
	'ACP_MIRTAYNA_RF_EXPLAIN'			=> 'Choose how the membership timespan is displayed in topic miniprofiles, private messages and user profiles.',
	'ACP_MIRTAYNA_RF_MODE'				=> 'Format',
	'ACP_MIRTAYNA_RF_MODE_EXPLAIN'		=> 'Human-readable — “4 years 2 months 3 days”. In days — a single day count since registration.',
	'ACP_MIRTAYNA_RF_MODE_DETAILED'		=> 'Years / months / days',
	'ACP_MIRTAYNA_RF_MODE_DAYS'			=> 'Days only',
	'ACP_MIRTAYNA_RF_MEMBERLIST'		=> 'Member list',
	'ACP_MIRTAYNA_RF_MEMBERLIST_EXPLAIN'=> 'Replace the registration date with the timespan in the member list table (memberlist.php) and its “Joined” column header too. Sorting still uses the registration date.',
	'ACP_MIRTAYNA_RF_MEMBERLIST_YES'	=> 'Show membership timespan in the member list',
	'ACP_MIRTAYNA_RF_SAVED'				=> 'Membership timespan settings saved.',
]);
