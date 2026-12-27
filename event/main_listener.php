<?php
/**
 * Стаж пользователя — замена 'Зарегистрирован' на стаж на форуме.
 * Производное от rxu/registeredfor (GPL-2.0), доработано для mirtayna.ru.
 *
 * @license GNU General Public License, version 2 (GPL-2.0)
 */

namespace mirtayna\registeredfor\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class main_listener implements EventSubscriberInterface
{
	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\language\language */
	protected $language;

	/** @var \phpbb\request\request_interface */
	protected $request;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var bool */
	protected $lang_loaded = false;

	public function __construct(
		\phpbb\config\config $config,
		\phpbb\language\language $language,
		\phpbb\request\request_interface $request,
		\phpbb\template\template $template,
		\phpbb\user $user
	)
	{
		$this->config	= $config;
		$this->language	= $language;
		$this->request	= $request;
		$this->template	= $template;
		$this->user		= $user;
	}

	public static function getSubscribedEvents()
	{
		return [
			'core.viewtopic_cache_user_data'			=> 'add_registered_for_info_viewtopic',
			'core.viewtopic_modify_post_row'			=> 'add_registered_for_info_viewtopic',
			'core.memberlist_prepare_profile_data'		=> 'add_registered_for_info_profile',
			'core.ucp_pm_view_message'					=> [['add_registered_for_info_pm'], ['replace_joined_lang_entry']],
			'core.viewtopic_modify_page_title'			=> 'replace_joined_lang_entry',
			'core.memberlist_view_profile'				=> 'replace_joined_lang_entry',
			'core.memberlist_modify_memberrow'			=> 'add_registered_for_info_memberrow',
			'core.memberlist_modify_template_vars'		=> 'replace_joined_lang_memberlist',
		];
	}

	/**
	 * Мини-профиль в теме: кладём user_regdate в кэш и подменяем POSTER_JOINED
	 */
	public function add_registered_for_info_viewtopic($event, $eventname)
	{
		if ((int) $event['poster_id'] == ANONYMOUS)
		{
			return;
		}

		if ($eventname == 'core.viewtopic_cache_user_data')
		{
			$user_cache_data = $event['user_cache_data'];
			$user_cache_data['user_regdate'] = $event['row']['user_regdate'];
			$event['user_cache_data'] = $user_cache_data;

			return;
		}

		// core.viewtopic_modify_post_row
		$this->load_lang();

		$post_row = $event['post_row'];
		$post_row['POSTER_JOINED'] = $this->get_joined_string((int) $event['user_poster_data']['user_regdate']);
		$event['post_row'] = $post_row;
	}

	/**
	 * Профиль участника (memberlist.php?mode=viewprofile)
	 */
	public function add_registered_for_info_profile($event)
	{
		if ($this->request->variable('mode', '') !== 'viewprofile' || (int) $event['data']['user_id'] == ANONYMOUS)
		{
			return;
		}

		$this->load_lang();

		$template_data = $event['template_data'];
		$template_data['JOINED'] = $this->get_joined_string((int) $event['data']['user_regdate']);
		$event['template_data'] = $template_data;
	}

	/**
	 * Мини-профиль в личном сообщении
	 */
	public function add_registered_for_info_pm($event)
	{
		if ((int) $event['message_row']['author_id'] == ANONYMOUS)
		{
			return;
		}

		$this->load_lang();

		$msg_data = $event['msg_data'];
		$msg_data['AUTHOR_JOINED'] = $this->get_joined_string((int) $event['user_info']['user_regdate']);
		$event['msg_data'] = $msg_data;
	}

	/**
	 * Список участников (memberlist.php): подменяем дату в колонке стажа
	 * Событие есть только в phpBB 3.3.16+; на более старых просто не вызовется
	 */
	public function add_registered_for_info_memberrow($event)
	{
		if (empty($this->config['mirtayna_registeredfor_memberlist']) || (int) $event['user_id'] == ANONYMOUS)
		{
			return;
		}

		$this->load_lang();

		$memberrow = $event['memberrow'];
		$memberrow['JOINED'] = $this->get_joined_string((int) $event['row']['user_regdate']);
		$event['memberrow'] = $memberrow;
	}

	/**
	 * Подменяет языковую строку JOINED на «Стаж» в теме, профиле и ЛС
	 */
	public function replace_joined_lang_entry($event)
	{
		$user_id = $event['topic_data']['topic_poster'] ?? $event['member']['user_id'] ?? $event['message_row']['author_id'] ?? ANONYMOUS;

		if ((int) $user_id == ANONYMOUS)
		{
			return;
		}

		$this->load_lang();
		$this->template->assign_var('L_JOINED', $this->language->lang('REGISTEREDFOR'));
	}

	/**
	 * Заголовок колонки «Зарегистрирован» в списке участников
	 */
	public function replace_joined_lang_memberlist($event)
	{
		if (empty($this->config['mirtayna_registeredfor_memberlist']))
		{
			return;
		}

		$template_vars = $event['template_vars'];
		$template_vars['L_JOINED'] = $this->language->lang('REGISTEREDFOR');
		$event['template_vars'] = $template_vars;
	}

	/**
	 * Языковой файл грузим один раз и в каждом обработчике, а не «кто первый успел»
	 */
	protected function load_lang()
	{
		if (!$this->lang_loaded)
		{
			$this->language->add_lang('registeredfor', 'mirtayna/registeredfor');
			$this->lang_loaded = true;
		}
	}

	/**
	 * Готовая строка стажа: span с подсказкой-датой
	 *
	 * @param int $regdate Unix-время регистрации
	 * @return string
	 */
	protected function get_joined_string($regdate)
	{
		return '<span title="' . $this->language->lang('JOINED') . ': ' . $this->user->format_date($regdate) . '">' .
			$this->parse_date_interval(time(), $regdate) . '</span>';
	}

	/**
	 * Разница дат в человекочитаемом виде
	 *
	 * @param int $new_time Unix-время
	 * @param int $old_time Unix-время
	 * @return string
	 */
	protected function parse_date_interval($new_time, $old_time)
	{
		$seconds_delta = max(0, (int) $new_time - (int) $old_time);

		// Режим «просто в днях»: «1542 дня» вместо «4 года 2 месяца»
		if (!empty($this->config['mirtayna_registeredfor_mode']))
		{
			$days = (int) floor($seconds_delta / 86400);

			return ($days > 0) ? $this->language->lang('D_MDAY', $days) : $this->language->lang('RF_JUST_NOW');
		}

		$datetime_old = date_create('@' . (string) $old_time);
		$datetime_new = date_create('@' . (string) $new_time);
		$interval = date_diff($datetime_old, $datetime_new);

		$parts = [];

		if ($interval->y)
		{
			$parts[] = $this->language->lang('D_YEAR', $interval->y);
		}
		if ($interval->m)
		{
			$parts[] = $this->language->lang('D_MON', $interval->m);
		}
		if ($interval->d)
		{
			$parts[] = $this->language->lang('D_MDAY', $interval->d);
		}
		if ($interval->h && $seconds_delta >= 3600 && $seconds_delta < 86400)
		{
			$parts[] = $this->language->lang('D_HOURS', $interval->h);
		}
		if ($interval->i && $seconds_delta >= 60 && $seconds_delta < 86400)
		{
			$parts[] = $this->language->lang('D_MINUTES', $interval->i);
		}
		if ($interval->s && $seconds_delta < 60)
		{
			$parts[] = $this->language->lang('D_SECONDS', $interval->s);
		}

		return empty($parts) ? $this->language->lang('RF_JUST_NOW') : implode(' ', $parts);
	}
}
