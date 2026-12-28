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
 * Theme Boost Union - Tests for the levels (global settings and flavours) on which the dark mode settings take effect.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class darkmode_level_test extends advanced_testcase {
    /**
     * Data provider for the tests in this class.
     *
     * Each case defines if the light mode and the dark mode setting are set globally and in the flavour
     * and the level whose dark mode setting is expected to take effect.
     *
     * @return array
     */
    public static function level_provider(): array {
        return [
            // Global light, global dark, flavour light, flavour dark, expected level.
            'Nothing set' => [false, false, false, false, null],
            'Global: Light only' => [true, false, false, false, null],
            'Global: Dark only' => [false, true, false, false, null],
            'Global: Both' => [true, true, false, false, 'global'],
            'Flavour: Light only' => [false, false, true, false, null],
            'Flavour: Dark only' => [false, false, false, true, null],
            'Flavour: Both' => [false, false, true, true, 'flavour'],
            'Global: Both, Flavour: Light only' => [true, true, true, false, null],
            'Global: Both, Flavour: Dark only' => [true, true, false, true, 'global'],
            'Global: Both, Flavour: Both' => [true, true, true, true, 'flavour'],
            'Global: Light only, Flavour: Dark only' => [true, false, false, true, null],
            'Global: Dark only, Flavour: Light only' => [false, true, true, false, null],
            'Global: Light only, Flavour: Light only' => [true, false, true, false, null],
            'Global: Light only, Flavour: Both' => [true, false, true, true, 'flavour'],
            'Global: Dark only, Flavour: Dark only' => [false, true, false, true, null],
            'Global: Dark only, Flavour: Both' => [false, true, true, true, 'flavour'],
        ];
    }

    /**
     * Test that a dark mode color only takes effect if there is a light mode color on the same level.
     *
     * The test has to run in a separate process as the flavour record is remembered in a static variable.
     *
     * @covers \theme_boost_union\util\scss::get_pre_scss
     * @covers \theme_boost_union\util\scss::get_effective_darkmode_color
     * @dataProvider level_provider
     * @runInSeparateProcess
     *
     * @param bool $globallight Whether the light mode setting is set globally.
     * @param bool $globaldark Whether the dark mode setting is set globally.
     * @param bool $flavourlight Whether the light mode setting is set in the flavour.
     * @param bool $flavourdark Whether the dark mode setting is set in the flavour.
     * @param string|null $expectedlevel The level whose dark mode setting is expected to take effect.
     * @return void
     */
    public function test_color_level(
        bool $globallight,
        bool $globaldark,
        bool $flavourlight,
        bool $flavourdark,
        ?string $expectedlevel
    ): void {
        global $themeboostunionappliedflavour;

        $this->resetAfterTest();

        // The colors to be tested: Config key => [flavour field, SCSS variable, key within the SCSS map].
        // The brand color and the button color are emitted as individual SCSS variables (and are not emitted at all if
        // there isn't any dark mode color in effect). The Bootstrap colors and the activity icon colors are emitted as
        // SCSS maps which are always emitted and which only hold the dark mode colors which are in effect.
        $colors = [
            'brandcolor' => ['look_brandcolor', 'bu-brandcolor-darkmode', null],
            'buttonbrandcolor' => ['look_buttonbrandcolor', 'bu-button-brand-color-darkmode', null],
            'bootstrapcolorsuccess' => ['look_bootstrapcolorsuccess', 'bu-bootstrapcolors-darkmode', 'success'],
            'activityiconcolorassessment' => ['look_aicolassessment', 'bu-activity-icon-colors-darkmode', 'assessment'],
        ];

        // Set the colors.
        $flavourdata = ['title' => 'Flavour 1'];
        foreach ($colors as $configkey => [$flavourfield, $variable, $mapkey]) {
            set_config($configkey, $globallight ? '#111111' : '', 'theme_boost_union');
            set_config($configkey . 'darkmode', $globaldark ? '#222222' : '', 'theme_boost_union');
            $flavourdata[$flavourfield] = $flavourlight ? '#333333' : null;
            $flavourdata[$flavourfield . 'darkmode'] = $flavourdark ? '#444444' : null;
        }
        $generator = $this->getDataGenerator()->get_plugin_generator('theme_boost_union');
        $flavour = $generator->create_flavour($flavourdata);

        // Get the pre SCSS for the flavour.
        $themeboostunionappliedflavour = $flavour->id;
        $scss = \theme_boost_union\util\scss::get_pre_scss(\core\output\theme_config::load('boost_union'));

        // Verify the dark mode colors.
        $expectedcolors = ['global' => '#222222', 'flavour' => '#444444'];
        foreach ($colors as [$flavourfield, $variable, $mapkey]) {
            // If the color is emitted as individual SCSS variable.
            if ($mapkey === null) {
                if ($expectedlevel === null) {
                    $this->assertStringNotContainsString('$' . $variable . ':', $scss);
                } else {
                    $this->assertStringContainsString('$' . $variable . ': ' . $expectedcolors[$expectedlevel] . ';', $scss);
                }

                // Otherwise, if the color is emitted within a SCSS map.
            } else {
                if ($expectedlevel === null) {
                    $this->assertStringContainsString('$' . $variable . ': ();', $scss);
                } else {
                    $this->assertStringContainsString(
                        '$' . $variable . ': ("' . $mapkey . '": ' . $expectedcolors[$expectedlevel] . ');',
                        $scss
                    );
                }
            }
        }
    }

    /**
     * Test that a dark mode logo only takes effect if there is a light mode logo on the same level.
     *
     * The test has to run in a separate process as \theme_boost_union\flavours\flavours::get_flavour_which_applies() and the logo
     * URL functions remember their results in static variables.
     *
     * @covers \theme_boost_union\output\core_renderer::get_logo_url
     * @covers \theme_boost_union\output\core_renderer::get_compact_logo_url
     * @dataProvider level_provider
     * @runInSeparateProcess
     *
     * @param bool $globallight Whether the light mode setting is set globally.
     * @param bool $globaldark Whether the dark mode setting is set globally.
     * @param bool $flavourlight Whether the light mode setting is set in the flavour.
     * @param bool $flavourdark Whether the dark mode setting is set in the flavour.
     * @param string|null $expectedlevel The level whose dark mode setting is expected to take effect.
     * @return void
     */
    public function test_logo_level(
        bool $globallight,
        bool $globaldark,
        bool $flavourlight,
        bool $flavourdark,
        ?string $expectedlevel
    ): void {
        global $CFG, $DB, $PAGE;

        require_once($CFG->dirroot . '/cohort/lib.php');

        $this->resetAfterTest();

        // Enable the color modes in Boost.
        set_config('enablecolourmodes', 1, 'theme_boost');

        // Create a user who is member of a cohort and a flavour which applies to the cohort.
        $user = $this->getDataGenerator()->create_user();
        $cohort = $this->getDataGenerator()->create_cohort(['idnumber' => 'cohort1']);
        cohort_add_member($cohort->id, $user->id);
        $generator = $this->getDataGenerator()->get_plugin_generator('theme_boost_union');
        $flavour = $generator->create_flavour(['title' => 'Flavour 1', 'applytocohorts_ids' => 'cohort1']);

        // Set the logos (the files themselves are not needed to compose the URLs).
        foreach (['logo', 'logocompact'] as $logo) {
            set_config($logo, $globallight ? '/light.png' : '', 'theme_boost_union');
            set_config($logo . 'darkmode', $globaldark ? '/dark.png' : '', 'theme_boost_union');
            $DB->set_field(
                'theme_boost_union_flavours',
                'look_' . $logo,
                $flavourlight ? 'light.png' : null,
                ['id' => $flavour->id]
            );
            $DB->set_field(
                'theme_boost_union_flavours',
                'look_' . $logo . 'darkmode',
                $flavourdark ? 'dark.png' : null,
                ['id' => $flavour->id]
            );
        }

        // Get the renderer for the user.
        $this->setUser($user);
        $PAGE->set_url('/my/');
        $PAGE->set_course(get_site());
        $PAGE->force_theme('boost_union');
        $renderer = new \theme_boost_union\output\core_renderer($PAGE, RENDERER_TARGET_GENERAL);

        // Verify the dark mode logos.
        // Each URL is fetched twice as the result of the first call is remembered in static variables.
        $methods = ['logo' => 'get_logo_url_darkmode', 'logocompact' => 'get_compact_logo_url_darkmode'];
        foreach ($methods as $logo => $method) {
            $fileareas = ['global' => $logo . 'darkmode', 'flavour' => 'flavours_look_' . $logo . 'darkmode'];
            for ($i = 0; $i < 2; $i++) {
                $url = $renderer->$method();
                if ($expectedlevel === null) {
                    $this->assertFalse($url);
                } else {
                    $this->assertStringContainsString(
                        '/theme_boost_union/' . $fileareas[$expectedlevel] . '/',
                        $url->out(false)
                    );
                }
            }
        }

        // Verify that the logos which are fetched without asking for a color mode are never the dark mode logos.
        // This is what consumers outside of the page templates do, like the e-mails of the e-mail factor of the
        // multi-factor authentication and the LTI tool registration (which both fetch the compact logo).
        $lightmethods = ['logo' => 'get_logo_url', 'logocompact' => 'get_compact_logo_url'];
        foreach ($lightmethods as $logo => $method) {
            $url = $renderer->$method(100, 100);
            if ($flavourlight == true) {
                $this->assertStringContainsString('/theme_boost_union/flavours_look_' . $logo . '/', $url->out(false));
            } else if ($globallight == true) {
                $this->assertStringContainsString('/theme_boost_union/' . $logo . '/', $url->out(false));
            }
            if ($url !== false) {
                $this->assertStringNotContainsString('darkmode', $url->out(false));
            }
        }
    }

    /**
     * Test that a dark mode background image only takes effect if there is a background image on the same level.
     *
     * The test has to run in a separate process as the flavour record is remembered in a static variable.
     *
     * @covers \theme_boost_union\util\scss::get_extra_scss
     * @dataProvider level_provider
     * @runInSeparateProcess
     *
     * @param bool $globallight Whether the light mode setting is set globally.
     * @param bool $globaldark Whether the dark mode setting is set globally.
     * @param bool $flavourlight Whether the light mode setting is set in the flavour.
     * @param bool $flavourdark Whether the dark mode setting is set in the flavour.
     * @param string|null $expectedlevel The level whose dark mode setting is expected to take effect.
     * @return void
     */
    public function test_backgroundimage_level(
        bool $globallight,
        bool $globaldark,
        bool $flavourlight,
        bool $flavourdark,
        ?string $expectedlevel
    ): void {
        global $DB, $themeboostunionappliedflavour;

        $this->resetAfterTest();

        // Set the background images (the files themselves are not needed to compose the URLs).
        set_config('backgroundimage', $globallight ? '/light.png' : '', 'theme_boost_union');
        set_config('backgroundimagedarkmode', $globaldark ? '/dark.png' : '', 'theme_boost_union');
        $generator = $this->getDataGenerator()->get_plugin_generator('theme_boost_union');
        $flavour = $generator->create_flavour(['title' => 'Flavour 1']);
        $DB->set_field(
            'theme_boost_union_flavours',
            'look_backgroundimage',
            $flavourlight ? 'light.png' : null,
            ['id' => $flavour->id]
        );
        $DB->set_field(
            'theme_boost_union_flavours',
            'look_backgroundimagedarkmode',
            $flavourdark ? 'dark.png' : null,
            ['id' => $flavour->id]
        );

        // Get the extra SCSS for the flavour.
        $themeboostunionappliedflavour = $flavour->id;
        $scss = \theme_boost_union\util\scss::get_extra_scss(\core\output\theme_config::load('boost_union'));

        // Verify the dark mode background image.
        $fileareas = [
            'global' => '/theme_boost_union/backgroundimagedarkmode/',
            'flavour' => '/theme_boost_union/flavours_look_backgroundimagedarkmode/',
        ];
        foreach ($fileareas as $level => $filearea) {
            if ($level === $expectedlevel) {
                $this->assertStringContainsString($filearea, $scss);
            } else {
                $this->assertStringNotContainsString($filearea, $scss);
            }
        }
        if ($expectedlevel === null) {
            $this->assertStringNotContainsString('@include dark-mode { background-image: url(', $scss);
        } else {
            $this->assertStringContainsString('@include dark-mode { background-image: url(', $scss);
        }
    }
}
