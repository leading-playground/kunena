<?php
/**
 * Run Kunena's own setup once while preparing a disposable Forum Lab site.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\Database\DatabaseInterface;
use Kunena\Forum\Libraries\Install\KunenaModelInstall;
use Kunena\Forum\Libraries\Install\KunenaSampleData;
use Kunena\Forum\Libraries\Menu\KunenaMenuHelper;

final class Files_ForumLabInstallerScript
{
    public function install(): bool
    {
        $app = Factory::getApplication();
        $container = Factory::getContainer();
        $db = $container->get(DatabaseInterface::class);

        // Only prepare a new, single-user demo during the CLI build.
        if (!$app->isClient('cli')
            || (int) $db->setQuery('SELECT COUNT(*) FROM #__users')->loadResult() !== 1
            || (int) $db->setQuery('SELECT COUNT(*) FROM #__kunena_categories')->loadResult() !== 0
            || (int) $db->setQuery('SELECT COUNT(*) FROM #__kunena_messages')->loadResult() !== 0
            || (int) $db->setQuery('SELECT COUNT(*) FROM #__kunena_topics')->loadResult() !== 0) {
            throw new RuntimeException('Forum Lab requires a fresh CLI installation of Kunena.');
        }

        // Kunena attributes the welcome topic to the current Joomla user.
        $id = (int) $db->setQuery('SELECT id FROM #__users WHERE block = 0')->loadResult();
        $author = $container->get(UserFactoryInterface::class)->loadUserById($id);
        if (!$author->authorise('core.admin')) {
            throw new RuntimeException('Forum Lab requires an active site administrator.');
        }

        $previous = $app->getIdentity();
        $app->loadIdentity($author);
        try {
            KunenaSampleData::installSampleData();
            $this->completeCategories($db);
            if (!KunenaMenuHelper::KunenaMenusExists()) {
                (new KunenaModelInstall())->createMenu();
            }
        } finally {
            $app->loadIdentity($previous);
        }

        return true;
    }

    private function completeCategories(DatabaseInterface $db): void
    {
        // In Kunena 7.1.2 each category insert checks if the whole table is
        // empty. The section is created, but its two children are skipped.
        $categories = $db->setQuery('SELECT * FROM #__kunena_categories')->loadObjectList('id');
        $aliases = $db->setQuery("SELECT item, alias FROM #__kunena_aliases WHERE type = 'catid'")->loadAssocList('item', 'alias');
        $post = $db->setQuery('SELECT id, thread, catid, time FROM #__kunena_messages WHERE parent = 0')->loadObject();
        if (!isset($categories[1], $aliases[2], $aliases[3]) || !$post || (int) $post->catid !== 2) {
            throw new RuntimeException('The expected Kunena sample section, aliases or welcome post are missing.');
        }

        foreach ([2 => 1, 3 => 2] as $id => $number) {
            if (isset($categories[$id])) {
                continue;
            }
            $key = 'COM_KUNENA_SAMPLEDATA_CATEGORY' . $number;
            $category = clone $categories[1];
            $category->id = $id;
            $category->parentid = 1;
            $category->ordering = $number;
            $category->alias = $aliases[$id];
            $category->name = Text::_($key . '_TITLE');
            $category->description = Text::_($key . '_DESC');
            $category->headerdesc = Text::_($key . '_HEADER');
            $category->allowPolls = (int) ($number === 2);
            if ((int) $post->catid === $id) {
                $category->numTopics = $category->numPosts = 1;
                $category->last_topic_id = $post->thread;
                $category->last_post_id = $post->id;
                $category->last_post_time = $post->time;
            }
            $db->insertObject('#__kunena_categories', $category);
        }
    }
}
