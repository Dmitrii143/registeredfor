<?php
namespace mirtayna\registeredfor\migrations;

class v1_0_0 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['mirtayna_registeredfor_mode']);
	}

	public static function depends_on()
	{
		return ['\phpbb\db\migration\data\v330\v330'];
	}

	public function update_data()
	{
		return [
			['config.add', ['mirtayna_registeredfor_mode', 0]],
			['module.add', [
				'acp',
				'ACP_CAT_DOT_MODS',
				'ACP_MIRTAYNA_RF_TITLE',
				[
					'module_basename'	=> '\mirtayna\registeredfor\acp\main_module',
					'modes'				=> ['settings'],
				],
			]],
		];
	}

	public function revert_data()
	{
		return [
			['config.remove', ['mirtayna_registeredfor_mode']],
			['module.remove', [
				'acp',
				'ACP_CAT_DOT_MODS',
				'ACP_MIRTAYNA_RF_TITLE',
			]],
		];
	}
}
