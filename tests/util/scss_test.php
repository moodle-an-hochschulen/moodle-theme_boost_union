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

namespace theme_boost_union\util;

use advanced_testcase;

/**
 * Theme Boost Union - Tests for the SCSS utility class.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class scss_test extends advanced_testcase {
    /**
     * Test that the SCSS callback functions in lib.php, which are called by Moodle core and by Boost Union child themes,
     * return the SCSS which is composed by the SCSS utility class.
     *
     * @covers \theme_boost_union\util\scss::get_main_scss_content
     * @covers \theme_boost_union\util\scss::get_pre_scss
     * @covers \theme_boost_union\util\scss::get_extra_scss
     * @covers ::theme_boost_union_get_main_scss_content
     * @covers ::theme_boost_union_get_pre_scss
     * @covers ::theme_boost_union_get_extra_scss
     */
    public function test_callbacks_return_scss_of_utility_class(): void {
        $this->resetAfterTest();

        // Configure some settings which have an impact on the pre SCSS and the extra SCSS.
        set_config('brandcolor', '#aa3355', 'theme_boost_union');
        set_config('navbarcolor', THEME_BOOST_UNION_SETTING_NAVBARCOLOR_COLOREDDARK, 'theme_boost_union');
        set_config('markmailtolinks', THEME_BOOST_UNION_SETTING_SELECT_YES, 'theme_boost_union');

        // Load the theme config.
        // This also loads lib.php with the callback functions.
        $theme = \core\output\theme_config::load('boost_union');

        // Check the main SCSS content.
        $mainscss = scss::get_main_scss_content($theme);
        $this->assertNotEmpty($mainscss);
        $this->assertSame($mainscss, theme_boost_union_get_main_scss_content($theme));

        // Check the pre SCSS.
        $prescss = scss::get_pre_scss($theme);
        $this->assertStringContainsString('$boostunionsettingyes: ' . THEME_BOOST_UNION_SETTING_SELECT_YES . ';', $prescss);
        $this->assertStringContainsString('$primary: #aa3355;', $prescss);
        $this->assertSame($prescss, theme_boost_union_get_pre_scss($theme));

        // Check the extra SCSS.
        $extrascss = scss::get_extra_scss($theme);
        $this->assertNotEmpty(scss::get_scss_navbar($theme));
        $this->assertStringContainsString(scss::get_scss_navbar($theme), $extrascss);
        $this->assertNotEmpty(scss::get_scss_to_mark_mailto_links($theme));
        $this->assertStringContainsString(scss::get_scss_to_mark_mailto_links($theme), $extrascss);
        $this->assertSame($extrascss, theme_boost_union_get_extra_scss($theme));
    }
}
