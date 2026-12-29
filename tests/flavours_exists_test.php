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
use theme_boost_union\flavours\flavours;

/**
 * Theme Boost Union - Tests for the check if a flavour exists.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Nexterday {@link https://github.com/nexterday}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class flavours_exists_test extends advanced_testcase {
    /**
     * Test that only the IDs of existing flavours are accepted.
     *
     * @covers \theme_boost_union\flavours\flavours::flavour_exists
     * @return void
     */
    public function test_flavour_exists(): void {
        global $DB;

        $this->resetAfterTest();

        // Create a flavour.
        $generator = $this->getDataGenerator()->get_plugin_generator('theme_boost_union');
        $flavour = $generator->create_flavour(['title' => 'Flavour 1']);
        $flavourid = (int) $flavour->id;

        // The flavour must be found, but no other ID.
        $this->assertTrue(flavours::flavour_exists($flavourid));
        $this->assertFalse(flavours::flavour_exists($flavourid + 1));
        $this->assertFalse(flavours::flavour_exists(0));
        $this->assertFalse(flavours::flavour_exists(-1));

        // As soon as the flavour is deleted, it must not be found anymore.
        $DB->delete_records('theme_boost_union_flavours', ['id' => $flavourid]);
        $this->assertFalse(flavours::flavour_exists($flavourid));
    }
}
