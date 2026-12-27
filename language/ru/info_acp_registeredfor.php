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
	'ACP_MIRTAYNA_RF_TITLE'				=> 'Стаж пользователя',
	'ACP_MIRTAYNA_RF_SETTINGS'			=> 'Настройки вывода стажа',
	'ACP_MIRTAYNA_RF_EXPLAIN'			=> 'Здесь выбирается, как показывать стаж пользователя в мини-профиле темы, личных сообщениях и профиле.',
	'ACP_MIRTAYNA_RF_MODE'				=> 'Формат стажа',
	'ACP_MIRTAYNA_RF_MODE_EXPLAIN'		=> '«По-человечески» — «4 года 2 месяца 3 дня». «В днях» — одно число дней с момента регистрации.',
	'ACP_MIRTAYNA_RF_MODE_DETAILED'		=> 'Лет / месяцев / дней',
	'ACP_MIRTAYNA_RF_MODE_DAYS'			=> 'Просто в днях',
	'ACP_MIRTAYNA_RF_MEMBERLIST'		=> 'Список участников',
	'ACP_MIRTAYNA_RF_MEMBERLIST_EXPLAIN'=> 'Заменять дату регистрации на стаж и в таблице участников (memberlist.php), и в её заголовке «Зарегистрирован». Сортировка по-прежнему идёт по дате регистрации.',
	'ACP_MIRTAYNA_RF_MEMBERLIST_YES'	=> 'Показывать стаж в списке участников',
	'ACP_MIRTAYNA_RF_SAVED'				=> 'Настройки стажа сохранены.',
]);
