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

namespace theme_boost_union\smartmenu;

use advanced_testcase;

/**
 * Theme Boost Union - Tests that the enrolment role help text escapes the '<any>' option.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Moodle
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class enrolmentrole_help_test extends advanced_testcase {
    /**
     * The help text must not contain a raw '<any>' tag, because the browser would strip it.
     *
     * @return void
     */
    public function test_help_text_escapes_any_option(): void {
        $this->resetAfterTest();

        $help = get_string('smartmenusdynamiccoursesenrolmentrole_help', 'theme_boost_union');

        $this->assertStringNotContainsString('<any>', $help);
        $this->assertStringContainsString('&lt;any&gt;', $help);
    }
}
