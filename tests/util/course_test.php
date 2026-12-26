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
 * Theme Boost Union - Tests for the course utility class.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Nexterday
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class course_test extends advanced_testcase {
    /**
     * Test that the names of the course contacts and the course name can't add any markup to the course listing and
     * to the content of the course details popup.
     *
     * @dataProvider course_listing_escapes_names_provider
     * @covers \theme_boost_union\util\course::get_course_contacts
     * @covers \theme_boost_union\util\course::escape_for_popup_attribute
     * @covers \theme_boost_union\output\core\course_renderer::coursecat_coursebox_content
     *
     * @param string $presentation The course listing presentation.
     * @param string $name The name which is used as first name of the teacher and as course name.
     * @param string $expected The name as it should be seen by the user.
     */
    public function test_course_listing_escapes_names(string $presentation, string $name, string $expected): void {
        global $CFG, $PAGE;

        // Require the theme's library for the constants.
        require_once($CFG->dirroot . '/theme/boost_union/lib.php');

        $this->resetAfterTest();

        // Show the course contacts and the course details popup in the course listing.
        set_config('courselistingpresentation', $presentation, 'theme_boost_union');
        set_config('courselistingshowcontacts', THEME_BOOST_UNION_SETTING_SELECT_YES, 'theme_boost_union');
        set_config('courselistinghowpopup', THEME_BOOST_UNION_SETTING_SELECT_YES, 'theme_boost_union');

        // Create a course with a teacher.
        $course = $this->getDataGenerator()->create_course(['fullname' => $name]);
        $teacher = $this->getDataGenerator()->create_user(['firstname' => $name, 'lastname' => 'Doe']);
        $this->getDataGenerator()->enrol_user($teacher->id, $course->id, 'editingteacher');

        // Render the course listing.
        $this->setAdminUser();
        $PAGE->set_course(get_site());
        $PAGE->set_url('/course/index.php');
        $PAGE->force_theme('boost_union');
        $listing = $this->load_html($PAGE->get_renderer('core', 'course')->courses_list([$course]));

        // Check the picture of the course contact.
        $pictures = $listing->query('//*[contains(@class, "coursecontacts")]//img');
        $this->assertCount(1, $pictures);
        $this->assertSame($expected . ' Doe', $pictures->item(0)->getAttribute('alt'));
        $this->assertSame($expected . ' Doe', $pictures->item(0)->getAttribute('title'));
        $this->assertCount(0, $listing->query('//*[@onmouseover]'));

        // Check the content which is added to the course details popup as HTML.
        $buttons = $listing->query('//*[@data-coursecontacts]');
        $this->assertCount(1, $buttons);
        $contacts = $this->load_html($buttons->item(0)->getAttribute('data-coursecontacts'));
        $this->assertCount(0, $contacts->query('//*[@onmouseover]'));
        $this->assertCount(1, $contacts->query('//img'));
        $this->assertSame($expected . ' Doe', $contacts->query('//img')->item(0)->getAttribute('alt'));
        $this->assertSame($expected . ' Doe', $contacts->query('//strong')->item(0)->textContent);
        $title = $this->load_html($buttons->item(0)->getAttribute('data-title'));
        $this->assertCount(0, $title->query('//img'));
        $this->assertSame($expected, $title->query('//body')->item(0)->textContent);
    }

    /**
     * Data provider for test_course_listing_escapes_names().
     *
     * @return array
     */
    public static function course_listing_escapes_names_provider(): array {
        $names = [
            'plain name' => ['Jane', 'Jane'],
            'quotation marks' => ['Jane" onmouseover="alert(1)', 'Jane" onmouseover="alert(1)'],
            'encoded quotation marks' => ['Jane&#34; onmouseover=&#34;alert(1)', 'Jane" onmouseover="alert(1)'],
            'encoded tag' => ['Jane&#60;img src=x&#62;', 'Jane<img src=x>'],
        ];

        $cases = [];
        foreach (['cards', 'list'] as $presentation) {
            foreach ($names as $description => $name) {
                $cases[$presentation . ', ' . $description] = [$presentation, ...$name];
            }
        }
        return $cases;
    }

    /**
     * Helper function to parse a piece of HTML in the same way as the browser does.
     *
     * @param string $html The HTML.
     * @return \DOMXPath
     */
    private function load_html(string $html): \DOMXPath {
        $document = new \DOMDocument();
        $document->loadHTML('<?xml encoding="utf-8"?><html><body>' . $html . '</body></html>', LIBXML_NOERROR);
        return new \DOMXPath($document);
    }
}
