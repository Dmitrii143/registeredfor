<?php
namespace mirtayna\registeredfor\acp;

class main_module
{
	public $u_action;
	public $tpl_name;
	public $page_title;

	public function main($id, $mode)
	{
		global $phpbb_container;

		/** @var \phpbb\config\config $config */
		$config = $phpbb_container->get('config');
		/** @var \phpbb\request\request_interface $request */
		$request = $phpbb_container->get('request');
		/** @var \phpbb\template\template $template */
		$template = $phpbb_container->get('template');
		/** @var \phpbb\language\language $language */
		$language = $phpbb_container->get('language');

		$language->add_lang('info_acp_registeredfor', 'mirtayna/registeredfor');

		$this->tpl_name = 'acp_registeredfor';
		$this->page_title = $language->lang('ACP_MIRTAYNA_RF_TITLE');

		if ($request->is_set_post('submit'))
		{
			if (!check_form_key('mirtayna_registeredfor'))
			{
				trigger_error('FORM_INVALID');
			}

			$config->set('mirtayna_registeredfor_mode', $request->variable('mode', 0) ? 1 : 0);
			$config->set('mirtayna_registeredfor_memberlist', $request->variable('memberlist', 0) ? 1 : 0);

			trigger_error($language->lang('ACP_MIRTAYNA_RF_SAVED') . adm_back_link($this->u_action));
		}

		add_form_key('mirtayna_registeredfor');

		$template->assign_vars([
			'U_ACTION'		=> $this->u_action,
			'RF_MODE'		=> (int) $config['mirtayna_registeredfor_mode'],
			'RF_MEMBERLIST'	=> (int) $config['mirtayna_registeredfor_memberlist'],
		]);
	}
}
