<?php
namespace mirtayna\registeredfor\migrations;

class v1_0_1 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['mirtayna_registeredfor_memberlist']);
	}

	public static function depends_on()
	{
		return ['\mirtayna\registeredfor\migrations\v1_0_0'];
	}

	public function update_data()
	{
		return [
			['config.add', ['mirtayna_registeredfor_memberlist', 0]],
		];
	}

	public function revert_data()
	{
		return [
			['config.remove', ['mirtayna_registeredfor_memberlist']],
		];
	}
}
