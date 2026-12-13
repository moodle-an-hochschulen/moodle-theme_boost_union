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
 * Theme Boost Union - Tests for the URLs of the flavour logos.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class flavours_logo_url_test extends advanced_testcase {
    /**
     * Data provider for test_flavour_logo_url_can_be_served().
     *
     * @return array
     */
    public static function flavour_logo_provider(): array {
        return [
            'Logo as pixel image' => ['look_logo', 'get_logo_url', 'flavourlogo.png', '0x200'],
            'Logo as SVG image' => ['look_logo', 'get_logo_url', 'flavourlogo.svg', '1'],
            'Compact logo as pixel image' => ['look_logocompact', 'get_compact_logo_url', 'flavourlogo.png', '300x300'],
            'Compact logo as SVG image' => ['look_logocompact', 'get_compact_logo_url', 'flavourlogo.svg', '1'],
        ];
    }

    /**
     * Test that the URL which is composed for a flavour logo has the structure which theme_boost_union_pluginfile()
     * expects to be able to serve the file.
     *
     * The (full) logo of a flavour is not shown on any page where a flavour applies yet. Thus, this can't be verified
     * with a Behat test and is verified by looking at the URL instead: theme_boost_union_pluginfile() reads the flavour
     * ID, the size, the theme revision and the filename from the path (in this order). If one of these path segments
     * was missing, the flavour ID would be mistaken as size and the file would be searched in the wrong item ID.
     *
     * The test has to run in a separate process as theme_boost_union_get_flavour_which_applies() and the logo URL
     * functions remember their results in static variables.
     *
     * @covers \theme_boost_union\output\core_renderer::get_logo_url
     * @covers \theme_boost_union\output\core_renderer::get_compact_logo_url
     * @dataProvider flavour_logo_provider
     * @runInSeparateProcess
     *
     * @param string $field The flavour field which holds the logo filename.
     * @param string $method The renderer method which composes the logo URL.
     * @param string $filename The filename of the logo fixture.
     * @param string $expectedsize The size path segment which is expected in the URL.
     * @return void
     */
    public function test_flavour_logo_url_can_be_served(
        string $field,
        string $method,
        string $filename,
        string $expectedsize
    ): void {
        global $CFG, $DB, $PAGE;

        require_once($CFG->dirroot . '/cohort/lib.php');
        require_once($CFG->dirroot . '/theme/boost_union/flavours/flavourslib.php');

        $this->resetAfterTest();

        // Create a user who is member of a cohort.
        $user = $this->getDataGenerator()->create_user();
        $cohort = $this->getDataGenerator()->create_cohort(['idnumber' => 'cohort1']);
        cohort_add_member($cohort->id, $user->id);

        // Create a flavour which applies to the cohort.
        // On Moodle 4.5, the Boost Union data generator does not provide a create_flavour() method yet,
        // so we insert the flavour into the database directly.
        $flavourid = $DB->insert_record('theme_boost_union_flavours', (object) [
            'title' => 'Flavour 1',
            'sort' => 1,
            'applytocohorts' => 1,
            'applytocohorts_ids' => json_encode([$cohort->id]),
        ]);
        $flavour = $DB->get_record('theme_boost_union_flavours', ['id' => $flavourid], '*', MUST_EXIST);

        // Upload the logo to the flavour.
        $systemcontext = \context_system::instance();
        $filearea = 'flavours_' . $field;
        $fs = get_file_storage();
        $fs->create_file_from_pathname(
            [
                'contextid' => $systemcontext->id,
                'component' => 'theme_boost_union',
                'filearea' => $filearea,
                'itemid' => $flavour->id,
                'filepath' => '/',
                'filename' => $filename,
            ],
            $CFG->dirroot . '/theme/boost_union/tests/fixtures/' . $filename
        );
        $DB->set_field('theme_boost_union_flavours', $field, $filename, ['id' => $flavour->id]);

        // Get the logo URL for the user, as it is done when a page is rendered.
        $this->setUser($user);
        $PAGE->set_url('/my/');
        $PAGE->set_course(get_site());
        $PAGE->force_theme('boost_union');
        $renderer = new \theme_boost_union\output\core_renderer($PAGE, RENDERER_TARGET_GENERAL);
        $url = $renderer->$method();

        // The URL must point to the flavour's filearea and must consist of the flavour ID, the size, the theme revision
        // and the filename.
        $this->assertInstanceOf(\core\url::class, $url);
        $expectedpath = '/pluginfile.php/' . $systemcontext->id . '/theme_boost_union/' . $filearea . '/' .
                $flavour->id . '/' . $expectedsize . '/' . theme_get_revision() . '/' . $filename;
        $this->assertStringEndsWith($expectedpath, $url->out(false));

        // Read the path segments from the URL in the same way as theme_boost_union_pluginfile() does
        // and verify that the file can be found with them.
        $args = explode('/', substr($url->out(false), strpos($url->out(false), $filearea . '/') + strlen($filearea . '/')));
        $servedfilename = clean_param(array_pop($args), PARAM_FILE);
        array_pop($args);
        array_pop($args);
        $serveditemid = clean_param(array_pop($args), PARAM_INT);
        $this->assertEquals($flavour->id, $serveditemid);
        $this->assertNotFalse(
            $fs->get_file($systemcontext->id, 'theme_boost_union', $filearea, $serveditemid, '/', $servedfilename)
        );
    }
}
