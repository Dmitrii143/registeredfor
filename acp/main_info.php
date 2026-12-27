<?php
namespace mirtayna\registeredfor\acp;

class main_info
{
	public function module()
	{
		return [
			'filename'	=> '\mirtayna\registeredfor\acp\main_module',
			'title'		=> 'ACP_MIRTAYNA_RF_TITLE',
			'modes'		=> [
				'settings'	=> [
					'title'	=> 'ACP_MIRTAYNA_RF_SETTINGS',
					'auth'	=> 'ext_mirtayna/registeredfor && acl_a_board',
					'cat'	=> ['ACP_MIRTAYNA_RF_TITLE'],
				],
			],
		];
	}
}
