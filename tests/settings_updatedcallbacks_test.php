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
 * Theme Boost Union - Tests for the updated callbacks of the admin settings.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class settings_updatedcallbacks_test extends advanced_testcase {
    /**
     * Test that all updated callbacks which are set in settings.php can really be called by Moodle core.
     *
     * This is not self-evident: The file upload settings only call their updated callback if it is the name of an
     * existing function. A static class method would be skipped silently there, while it is accepted by all other settings.
     *
     * @covers \theme_boost_union\admin_setting_configstoredfilealwayscallback::post_write_settings
     * @covers ::theme_boost_union_place_mod_icons
     * @covers ::theme_boost_union_touchicons_for_ios_checkin
     * @covers ::theme_boost_union_parse_uploaded_sippets
     */
    public function test_updatedcallbacks_can_be_called(): void {
        global $CFG;

        require_once($CFG->libdir . '/adminlib.php');

        $this->resetAfterTest();
        $this->setAdminUser();

        // Build the full admin settings tree.
        $adminroot = admin_get_root(true, true);

        // Iterate over all Boost Union settings pages and their tabs and collect the settings with an updated callback.
        $callbacks = [];
        $fileuploadcallbacks = [];
        foreach (['look', 'feel', 'content', 'functionality', 'accessibility', 'snippets'] as $section) {
            $page = $adminroot->locate('theme_boost_union_' . $section);
            $this->assertInstanceOf(\theme_boost_admin_settingspage_tabs::class, $page);
            foreach ($page->get_tabs() as $tab) {
                // Skip tabs which do not hold settings (i.e. the external pages).
                if (empty($tab->settings)) {
                    continue;
                }
                foreach ($tab->settings as $setting) {
                    if (empty($setting->updatedcallback)) {
                        continue;
                    }
                    if ($setting instanceof \admin_setting_configstoredfile) {
                        $fileuploadcallbacks[$setting->name] = $setting->updatedcallback;
                    } else {
                        $callbacks[$setting->name] = $setting->updatedcallback;
                    }
                }
            }
        }

        // The updated callbacks of the file upload settings must be names of existing functions.
        foreach ($fileuploadcallbacks as $settingname => $callback) {
            $this->assertIsString($callback, 'The updated callback of the setting ' . $settingname . ' is not a function name.');
            $this->assertTrue(
                function_exists($callback),
                'The updated callback of the setting ' . $settingname . ' is not an existing function.'
            );
        }

        // The updated callbacks of all other settings must be callable.
        foreach ($callbacks as $settingname => $callback) {
            $this->assertIsCallable($callback, 'The updated callback of the setting ' . $settingname . ' is not callable.');
        }

        // Make sure that the settings with the callbacks which are implemented by Boost Union itself have been checked.
        $this->assertSame('theme_boost_union_place_mod_icons', $fileuploadcallbacks['modiconsfiles']);
        $this->assertSame('theme_boost_union_touchicons_for_ios_checkin', $fileuploadcallbacks['touchiconfilesios']);
        $this->assertSame('theme_boost_union_parse_uploaded_sippets', $fileuploadcallbacks['uploadedsnippets']);
        $this->assertSame([\theme_boost_union\util\icons::class, 'check_mod_icons_cleanup'], $callbacks['modiconsenable']);
        $this->assertSame([\theme_boost_union\util\settings::class, 'set_mobilecss_url'], $callbacks['mobilescss']);

        // And make sure that the settings for suppressing the footer output of other plugins have been checked as well.
        $hooksuppresscallbacks = array_filter(
            $callbacks,
            fn($settingname) => str_starts_with($settingname, 'footersuppressstandardfooter_'),
            ARRAY_FILTER_USE_KEY
        );
        $this->assertNotEmpty($hooksuppresscallbacks);
        foreach ($hooksuppresscallbacks as $callback) {
            $this->assertSame([\theme_boost_union\util\settings::class, 'reset_hooksuppress_cache'], $callback);
        }
    }
}
