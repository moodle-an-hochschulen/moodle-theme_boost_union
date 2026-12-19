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
 * Theme Boost Union - Tests for the deprecated flavours library functions.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class flavours_deprecated_test extends advanced_testcase {
    /**
     * Test that the deprecated functions in flavours/flavourslib.php still return the same results as the methods
     * of the flavours helper class which replaced them and that they trigger a debugging message.
     *
     * The test has to run in a separate process as flavours::get_flavour_which_applies() and
     * flavours::get_flavour_config_item_for_flavourid() remember their results in static variables.
     *
     * @covers ::theme_boost_union_flavour_exists_for_cohort
     * @covers ::theme_boost_union_flavours_cohorts_is_member
     * @covers ::theme_boost_union_flavours_get_filename
     * @covers ::theme_boost_union_get_flavour_config_item_for_flavourid
     * @covers ::theme_boost_union_get_flavour_which_applies
     * @runInSeparateProcess
     */
    public function test_deprecated_functions(): void {
        global $CFG, $PAGE;

        require_once($CFG->dirroot . '/cohort/lib.php');
        require_once($CFG->dirroot . '/theme/boost_union/flavours/flavourslib.php');

        $this->resetAfterTest();

        // Create a user and two cohorts and add the user to the first cohort.
        $user = $this->getDataGenerator()->create_user();
        $cohort1 = $this->getDataGenerator()->create_cohort(['idnumber' => 'cohort1']);
        $cohort2 = $this->getDataGenerator()->create_cohort(['idnumber' => 'cohort2']);
        cohort_add_member($cohort1->id, $user->id);

        // Create a flavour which applies to the first cohort.
        $generator = $this->getDataGenerator()->get_plugin_generator('theme_boost_union');
        $flavour = $generator->create_flavour([
            'title' => 'Flavour 1',
            'applytocohorts_ids' => 'cohort1',
            'look_brandcolor' => '#ff0000',
        ]);

        // Prepare the page as the flavour which applies is determined based on the current user and the current page.
        $this->setUser($user);
        $PAGE->set_url('/my/');
        $PAGE->set_course(get_site());

        // Check theme_boost_union_flavour_exists_for_cohort().
        foreach ([$cohort1->id => true, $cohort2->id => false] as $cohortid => $expected) {
            $this->assertSame($expected, theme_boost_union_flavour_exists_for_cohort($cohortid));
            $this->assertDebuggingCalled(
                'theme_boost_union_flavour_exists_for_cohort() is deprecated. ' .
                        'Use \theme_boost_union\flavours\flavours::flavour_exists_for_cohort() instead.',
                DEBUG_DEVELOPER
            );
            $this->assertSame($expected, flavours::flavour_exists_for_cohort($cohortid));
        }

        // Check theme_boost_union_flavours_cohorts_is_member().
        foreach ([$cohort1->id => true, $cohort2->id => false] as $cohortid => $expected) {
            $this->assertSame($expected, theme_boost_union_flavours_cohorts_is_member($user->id, [$cohortid]));
            $this->assertDebuggingCalled(
                'theme_boost_union_flavours_cohorts_is_member() is deprecated. ' .
                        'Use \theme_boost_union\flavours\flavours::cohorts_is_member() instead.',
                DEBUG_DEVELOPER
            );
            $this->assertSame($expected, flavours::cohorts_is_member($user->id, [$cohortid]));
        }

        // Check theme_boost_union_flavours_get_filename().
        // Add a logo to the flavour first.
        get_file_storage()->create_file_from_string([
            'contextid' => \context_system::instance()->id,
            'component' => 'theme_boost_union',
            'filearea' => 'flavours_look_logo',
            'itemid' => $flavour->id,
            'filepath' => '/',
            'filename' => 'logo.svg',
        ], '<svg xmlns="http://www.w3.org/2000/svg"/>');
        foreach (['look_logo' => 'logo.svg', 'look_favicon' => null] as $filearea => $expected) {
            $this->assertSame($expected, theme_boost_union_flavours_get_filename($filearea, $flavour->id));
            $this->assertDebuggingCalled(
                'theme_boost_union_flavours_get_filename() is deprecated. ' .
                        'Use \theme_boost_union\flavours\flavours::get_filename() instead.',
                DEBUG_DEVELOPER
            );
            $this->assertSame($expected, flavours::get_filename($filearea, $flavour->id));
        }

        // Check theme_boost_union_get_flavour_config_item_for_flavourid().
        foreach (['look_brandcolor' => '#ff0000', 'look_navbarcolor' => null] as $configkey => $expected) {
            $this->assertSame($expected, theme_boost_union_get_flavour_config_item_for_flavourid($flavour->id, $configkey));
            $this->assertDebuggingCalled(
                'theme_boost_union_get_flavour_config_item_for_flavourid() is deprecated. ' .
                        'Use \theme_boost_union\flavours\flavours::get_flavour_config_item_for_flavourid() instead.',
                DEBUG_DEVELOPER
            );
            $this->assertSame($expected, flavours::get_flavour_config_item_for_flavourid($flavour->id, $configkey));
        }

        // Check theme_boost_union_get_flavour_which_applies().
        $appliedflavour = theme_boost_union_get_flavour_which_applies();
        $this->assertDebuggingCalled(
            'theme_boost_union_get_flavour_which_applies() is deprecated. ' .
                    'Use \theme_boost_union\flavours\flavours::get_flavour_which_applies() instead.',
            DEBUG_DEVELOPER
        );
        $this->assertEquals($flavour->id, $appliedflavour->id);
        $this->assertEquals($appliedflavour, flavours::get_flavour_which_applies());
    }
}
