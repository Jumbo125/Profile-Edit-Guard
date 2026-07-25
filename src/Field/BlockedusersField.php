<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.profileeditguard
 *
 * @copyright   (C) 2026 Rottmann
 * @license     GNU Affero General Public License version 3 or later; see LICENSE
 */

namespace Rottmann\Plugin\System\Profileeditguard\Field;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Database\DatabaseInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Multi-select form field listing every Joomla user for the "users without
 * profile editing" plugin setting. Only user IDs are stored.
 *
 * @since  1.0.0
 */
final class BlockedusersField extends ListField
{
    /**
     * The form field type.
     *
     * @var  string
     */
    protected $type = 'Blockedusers';

    /**
     * Builds the option list from #__users, sorted by name then username and
     * including active as well as disabled (blocked) accounts.
     *
     * @return  array
     */
    protected function getOptions(): array
    {
        $options = parent::getOptions();

        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true);

        $query->select($db->quoteName(['id', 'name', 'username']))
            ->from($db->quoteName('#__users'))
            ->order($db->quoteName('name') . ' ASC')
            ->order($db->quoteName('username') . ' ASC');

        $db->setQuery($query);
        $users = $db->loadObjectList() ?: [];

        foreach ($users as $u) {
            // Example label: "Max Mustermann (max) [ID: 42]".
            $label = sprintf('%s (%s) [ID: %d]', $u->name, $u->username, (int) $u->id);

            $options[] = HTMLHelper::_('select.option', (string) (int) $u->id, $label);
        }

        return $options;
    }
}
