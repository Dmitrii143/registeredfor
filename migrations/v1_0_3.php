<?php
namespace mirtayna\registeredfor\migrations;

class v1_0_3 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return false;
	}

	public static function depends_on()
	{
		return ['\mirtayna\registeredfor\migrations\v1_0_1'];
	}

	public function update_data()
	{
		return [
			['module.remove', ['acp', 'ACP_CAT_DOT_MODS', 'ACP_MIRTAYNA_RF_TITLE']],
			['module.add', ['acp', 'ACP_CAT_DOT_MODS', 'ACP_MIRTAYNA_RF_TITLE']],
			['module.add', ['acp', 'ACP_MIRTAYNA_RF_TITLE', [
				'module_basename'	=> '\mirtayna\registeredfor\acp\main_module',
				'modes'				=> ['settings'],
			]]],
		];
	}

	public function revert_data()
	{
		return [
			['module.remove', ['acp', 'ACP_CAT_DOT_MODS', 'ACP_MIRTAYNA_RF_TITLE']],
		];
	}
}