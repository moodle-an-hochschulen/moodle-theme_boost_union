<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace theme_boost_union;

use advanced_testcase;

/**
 * Theme Boost Union - Tests for the separation of the smart menus cache by language.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Vadym Nersesov, lern.link GmbH
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class smartmenu_languagecache_test extends advanced_testcase {
    /**
     * Data provider for test_builds_are_separated_by_language().
     *
     * @return array
     */
    public static function user_provider(): array {
        return [
            'Not-logged-in user' => ['notloggedin'],
            'Guest user' => ['guest'],
            'Logged-in user' => ['user'],
        ];
    }

    /**
     * Test that the smart menus which are built in one browser session do not leak into another browser session
     * of the same user which uses another language.
     *
     * This especially matters for users who are not logged in and for guests: All of them share one and the same
     * user ID (and, thus, the same smart menu cache entries), while each of them can pick an own language.
     *
     * @covers \theme_boost_union\smartmenu::build_smartmenu
     * @covers \theme_boost_union\smartmenu::build
     * @covers \theme_boost_union\smartmenu_item::build
     * @covers \theme_boost_union\smartmenu_helper::get_cached_build
     * @covers \theme_boost_union\smartmenu_helper::set_cached_build
     * @dataProvider user_provider
     *
     * @param string $usertype The type of user to test with ('notloggedin', 'guest' or 'user').
     * @return void
     */
    public function test_builds_are_separated_by_language(string $usertype): void {
        global $CFG, $PAGE, $USER;

        require_once($CFG->dirroot . '/theme/boost_union/smartmenus/menulib.php');

        $this->resetAfterTest();

        // Enable the multi-language content filter for content and headings.
        filter_set_global_state('multilang', TEXTFILTER_ON);
        filter_set_applies_to_strings('multilang', true);

        // Create a smart menu which is restricted to English and a smart menu which is restricted to German.
        $generator = $this->getDataGenerator()->get_plugin_generator('theme_boost_union');
        $location = [smartmenu::LOCATION_MAIN];
        $menuen = $generator->create_smartmenu(['title' => 'English menu', 'location' => $location, 'languages' => ['en']]);
        $generator->create_smartmenu_item(['menu' => $menuen->id, 'title' => 'English item', 'url' => '/']);
        $menude = $generator->create_smartmenu(['title' => 'German menu', 'location' => $location, 'languages' => ['de']]);
        $generator->create_smartmenu_item(['menu' => $menude->id, 'title' => 'German item', 'url' => '/']);

        // Create an unrestricted smart menu with one menu item which is restricted to English
        // and one menu item which is restricted to German.
        $menuall = $generator->create_smartmenu(['title' => 'Menu for all languages', 'location' => $location]);
        $generator->create_smartmenu_item(['menu' => $menuall->id, 'title' => 'Item for English', 'url' => '/',
                'languages' => ['en']]);
        $generator->create_smartmenu_item(['menu' => $menuall->id, 'title' => 'Item for German', 'url' => '/',
                'languages' => ['de']]);

        // Create an unrestricted smart menu and an unrestricted menu item which are translated with multi-language tags.
        $multilang = function (string $en, string $de): string {
            return '<span lang="en" class="multilang">' . $en . '</span><span lang="de" class="multilang">' . $de . '</span>';
        };
        $menumultilang = $generator->create_smartmenu(['title' => $multilang('Multilang menu EN', 'Multilang menu DE'),
                'location' => $location]);
        $generator->create_smartmenu_item(['menu' => $menumultilang->id,
                'title' => $multilang('Multilang item EN', 'Multilang item DE'), 'url' => '/']);

        // Set the user.
        if ($usertype === 'notloggedin') {
            $this->setUser(null);
        } else if ($usertype === 'guest') {
            $this->setGuestUser();
        } else {
            $this->setUser($this->getDataGenerator()->create_user());
        }

        // Set up the page.
        $PAGE->set_url('/');
        $PAGE->set_context(\context_system::instance());
        $PAGE->set_course(get_site());

        // Prepare two browser sessions of this user, one with English and one with German as session language.
        $sessionen = (object) ['lang' => 'en'];
        $sessionde = (object) ['lang' => 'de'];

        // Define the menus and menu items which are expected to be visible for each language.
        $expecteden = [
            'English item',
            'English menu',
            'Item for English',
            'Menu for all languages',
            'Multilang item EN',
            'Multilang menu EN',
        ];
        $expectedde = [
            'German item',
            'German menu',
            'Item for German',
            'Menu for all languages',
            'Multilang item DE',
            'Multilang menu DE',
        ];

        // Build the smart menus in the English session, as it is done on every page load.
        // The second build is served from the cache.
        $this->assertEquals($expecteden, $this->build_smartmenu_titles($sessionen));
        $this->assertEquals($expecteden, $this->build_smartmenu_titles($sessionen));

        // Build the smart menus in the German session.
        $this->assertEquals($expectedde, $this->build_smartmenu_titles($sessionde));
        $this->assertEquals($expectedde, $this->build_smartmenu_titles($sessionde));

        // Build the smart menus in the English session again.
        // The German menus and menu items which were built and cached in the meantime must not show up here.
        $this->assertEquals($expecteden, $this->build_smartmenu_titles($sessionen));
        $this->assertEquals($expecteden, $this->build_smartmenu_titles($sessionen));

        // And build the smart menus in the German session again.
        // The English menus and menu items which were built and cached in the meantime must not show up here.
        $this->assertEquals($expectedde, $this->build_smartmenu_titles($sessionde));

        // Finally, verify that the cache entry of the unrestricted menu holds a separate build for each language.
        $builds = smartmenu_helper::get_menu_cache()->get("{$menuall->id}_u_{$USER->id}");
        $this->assertIsArray($builds);
        $this->assertEqualsCanonicalizing(['en', 'de'], array_keys($builds));
    }

    /**
     * Build the smart menus within the given browser session and return the titles of all menus and menu items
     * which are visible in this session.
     *
     * @param \stdClass $session The session object which will be used as the current browser session.
     * @return array The sorted list of menu and menu item titles.
     */
    protected function build_smartmenu_titles(\stdClass $session): array {
        global $SESSION;

        // Switch to the given browser session.
        $SESSION = $session;

        // Build the smart menus.
        $nodes = smartmenu::build_smartmenu();

        // Collect the titles of the menus and their menu items.
        $titles = [];
        foreach ($nodes ?: [] as $node) {
            $titles[] = trim(strip_tags($node->text));
            foreach ($node->children ?? [] as $child) {
                $titles[] = trim(strip_tags($child['text']));
            }
        }
        sort($titles);

        return $titles;
    }
}
