<?php
/**
 * Стаж пользователя — замена 'Зарегистрирован' на стаж на форуме.
 * Расширение для phpBB Forum Software package.
 *
 * @license GNU General Public License, version 2 (GPL-2.0)
 */

namespace mirtayna\registeredfor;

class ext extends \phpbb\extension\base
{
	/**
	 * Требуется phpBB 3.3.0+
	 *
	 * @return bool
	 */
	public function is_enableable()
	{
		return phpbb_version_compare(PHPBB_VERSION, '3.3.0', '>=');
	}
}
