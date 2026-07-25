<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.profileeditguard
 *
 * @copyright   (C) 2026 Rottmann
 * @license     GNU Affero General Public License version 3 or later; see LICENSE
 */

namespace Rottmann\Plugin\System\Profileeditguard\Extension;

use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\SubscriberInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * System plugin that prevents selected users from editing their own
 * front end user profile while leaving everything else untouched.
 *
 * @since  1.0.0
 */
final class Profileeditguard extends CMSPlugin implements SubscriberInterface
{
    /**
     * Load the plugin language files automatically.
     *
     * @var  boolean
     */
    protected $autoloadLanguage = true;

    /**
     * The com_users tasks that perform or open a profile edit / save.
     *
     * @var  string[]
     */
    private const BLOCKED_TASKS = ['profile.edit', 'profile.save', 'profile.apply'];

    /**
     * Returns the events this subscriber listens to.
     *
     * @return  array<string, string>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterRoute' => 'onAfterRoute',
        ];
    }

    /**
     * Blocks profile editing for the configured users after the request
     * has been routed (so SEF URLs are already resolved into option/view).
     *
     * @return  void
     */
    public function onAfterRoute(): void
    {
        $app = $this->getApplication();

        // Only act on a real application and only in the front end (site).
        if (!$app instanceof CMSApplicationInterface || !$app->isClient('site')) {
            return;
        }

        $user = $app->getIdentity();

        // Never block guests or a missing identity.
        if ($user === null || $user->guest || empty($user->id)) {
            return;
        }

        // Read and defensively normalise the configured user IDs.
        $blocked = array_filter(array_map('intval', (array) $this->params->get('blockedusers', [])));

        // No configured users => never block anybody.
        if ($blocked === []) {
            return;
        }

        // Only the currently logged in user is checked.
        if (!\in_array((int) $user->id, $blocked, true)) {
            return;
        }

        if (!$this->isProfileEditRequest($app)) {
            return;
        }

        $this->blockAndRedirect($app);
    }

    /**
     * Detects whether the current request opens or submits the front end
     * profile edit of com_users.
     *
     * @param   CMSApplicationInterface  $app  The active application.
     *
     * @return  boolean
     */
    private function isProfileEditRequest(CMSApplicationInterface $app): bool
    {
        $input = $app->getInput();

        if ($input->getCmd('option') !== 'com_users') {
            return false;
        }

        // Blocked tasks: profile.edit / profile.save / profile.apply.
        if (\in_array($input->getCmd('task'), self::BLOCKED_TASKS, true)) {
            return true;
        }

        // Blocked view/layout combination: view=profile & layout=edit.
        return $input->getCmd('view') === 'profile' && $input->getCmd('layout') === 'edit';
    }

    /**
     * Stops the edit, shows a translatable warning and redirects the user to
     * the normal profile view, falling back to the home page to avoid loops.
     *
     * @param   CMSApplicationInterface  $app  The active application.
     *
     * @return  void
     */
    private function blockAndRedirect(CMSApplicationInterface $app): void
    {
        $target  = Route::_('index.php?option=com_users&view=profile', false);
        $current = Uri::getInstance()->toString(['path', 'query']);

        // If the redirect target equals the current request, break the loop
        // by sending the user to the site root instead.
        if ($this->normalise($target) === $this->normalise($current)) {
            $target = Uri::root();
        }

        $app->enqueueMessage(Text::_('PLG_SYSTEM_PROFILEEDITGUARD_MESSAGE_BLOCKED'), 'warning');

        // Uses Joomla's redirect API (no echo / die / exit).
        $app->redirect($target);
    }

    /**
     * Normalises a URL string for a robust loop comparison.
     *
     * @param   string  $url  The URL to normalise.
     *
     * @return  string
     */
    private function normalise(string $url): string
    {
        return rtrim(rawurldecode($url), '/');
    }
}
