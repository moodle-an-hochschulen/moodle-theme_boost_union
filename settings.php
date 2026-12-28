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

/**
 * Theme Boost Union - Settings file
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

use theme_boost_union\admin_setting_configdatetime;
use theme_boost_union\admin_setting_configstoredfilealwayscallback;
use theme_boost_union\admin_setting_configtext_url;
use theme_boost_union\admin_settingspage_tabs_with_tertiary;
use theme_boost_union\admin_settingspage_tabs_with_external_and_tertiary;
use theme_boost_union\admin_externalpage_in_tab;
use theme_boost_union\coursesettings\coursesettings;
use theme_boost_union\recommendation\manager as recommendation_manager;
use theme_boost_union\snippets\snippets;
use theme_boost_union\util\accessibility;
use theme_boost_union\util\icons;
use theme_boost_union\util\login;
use theme_boost_union\util\settings;
use theme_boost_union\util\staticpages;
use core\di;
use core\hook\manager as hook_manager;

if ($hassiteconfig || has_capability('theme/boost_union:configure', context_system::instance())) {
    global $PAGE, $SITE;

    // How this file works:
    // This theme's settings are divided into multiple settings pages.
    // This is quite unusual as Boost themes would have a nice tabbed settings interface.
    // However, as we are using many hide_if constraints for our settings, we would run into the
    // stupid "Too much data passed as arguments to js_call_amd..." debugging message if we would
    // pack all settings onto just one settings page.
    // To achieve this goal, we create a custom admin settings category and fill it with several settings pages.

    // However, there is still the $settings variable which is expected by Moodle core to be filled with the theme
    // settings and which is automatically linked from the theme selector page.
    // To avoid that there appears a broken "Boost Union" settings page, we redirect the user to a settings
    // overview page if he opens this page.
    $mainsettingspageurl = new core\url('/admin/settings.php', ['section' => 'themesettingboost_union']);
    if ($ADMIN->fulltree && $PAGE->has_set_url() && $PAGE->url->compare($mainsettingspageurl)) {
        redirect(new core\url('/theme/boost_union/settings_overview.php'));
    }

    // Create custom admin settings category.
    $ADMIN->add('appearance', new admin_category(
        'theme_boost_union',
        get_string('pluginname', 'theme_boost_union', null, true)
    ));

    // Create empty settings page structure to make the site administration work on non-admin pages.
    if (!$ADMIN->fulltree) {
        // Create Overview page
        // (and allow users with the theme/boost_union:configure capability to access it).
        $overviewpage = new admin_externalpage(
            'theme_boost_union_overview',
            get_string('settingsoverview', 'theme_boost_union', null, true),
            new core\url('/theme/boost_union/settings_overview.php'),
            'theme/boost_union:configure'
        );
        $ADMIN->add('theme_boost_union', $overviewpage);

        // Create Look settings page
        // (and allow users with the theme/boost_union:configure capability to access it).
        $tab = new admin_settingpage(
            'theme_boost_union_look',
            get_string('configtitlelook', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );
        $ADMIN->add('theme_boost_union', $tab);

        // Create Feel settings page
        // (and allow users with the theme/boost_union:configure capability to access it).
        $tab = new admin_settingpage(
            'theme_boost_union_feel',
            get_string('configtitlefeel', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );
        $ADMIN->add('theme_boost_union', $tab);

        // Create Content settings page
        // (and allow users with the theme/boost_union:configure capability to access it).
        $tab = new admin_settingpage(
            'theme_boost_union_content',
            get_string('configtitlecontent', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );
        $ADMIN->add('theme_boost_union', $tab);

        // Create Functionality settings page
        // (and allow users with the theme/boost_union:configure capability to access it).
        $tab = new admin_settingpage(
            'theme_boost_union_functionality',
            get_string('configtitlefunctionality', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );
        $ADMIN->add('theme_boost_union', $tab);

        // Create Accessibility settings page
        // (and allow users with the theme/boost_union:configure capability to access it).
        $tab = new admin_settingpage(
            'theme_boost_union_accessibility',
            get_string('configtitleaccessibility', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );
        $ADMIN->add('theme_boost_union', $tab);

        // Create Flavours settings page as external page
        // (and allow users with the theme/boost_union:configure capability to access it).
        $flavourspage = new admin_externalpage(
            'theme_boost_union_flavours',
            get_string('configtitleflavours', 'theme_boost_union', null, true),
            new core\url('/theme/boost_union/flavours/overview.php'),
            'theme/boost_union:configure'
        );
        $ADMIN->add('theme_boost_union', $flavourspage);

        // Create SCSS snippets settings page as external page
        // (and allow users with the theme/boost_union:configure capability to access it).
        $snippetspage = new admin_externalpage(
            'theme_boost_union_snippets_overview',
            get_string('configtitlesnippets', 'theme_boost_union', null, true),
            new core\url('/theme/boost_union/snippets/overview.php'),
            'theme/boost_union:configure'
        );
        $ADMIN->add('theme_boost_union', $snippetspage);

        // Create Smart Menus settings page as external page.
        // (and allow users with the theme/boost_union:configure capability to access it).
        $smartmenuspage = new admin_externalpage(
            'theme_boost_union_smartmenus',
            get_string('smartmenus', 'theme_boost_union', null, true),
            new core\url('/theme/boost_union/smartmenus/menus.php'),
            'theme/boost_union:configure'
        );
        $ADMIN->add('theme_boost_union', $smartmenuspage);

        // Create Recommendations settings page as external page.
        // (and allow users with the theme/boost_union:configure capability to access it).
        $recommendationspage = new admin_externalpage(
            'theme_boost_union_recommendations',
            get_string('recommendations', 'theme_boost_union', null, true),
            new core\url('/theme/boost_union/recommendations/overview.php'),
            'theme/boost_union:configure'
        );
        $ADMIN->add('theme_boost_union', $recommendationspage);

        // Create full settings page structure.
    } else if ($ADMIN->fulltree) {
        // Require the necessary libraries.
        require_once($CFG->dirroot . '/theme/boost_union/lib.php');
        require_once($CFG->dirroot . '/course/lib.php');

        // Prepare options array for select settings.
        $yesnooption = settings::get_yesno_options();

        // Prepare regular expression for checking if the value is a percent number (from 0% to 100%) or a pixel number
        // (with 3 or 4 digits) or a viewport width number (from 0 to 100).
        $widthregex = '/^((\d{1,2}|100)%|(\d{1,2}|100)vw|\d{3,4}px)$/';

        // Prepare regular expression for checking if the value is a percent number (from 0% to 100%) or a pixel number
        // (with 2 or 3 digits) or a viewport width number (from 0 to 100). Additionally the field can be left blank.
        $smallwidthoremptyregex = '/^((\d{1,2}|100)%|(\d{1,2}|100)vw|\d{2,3}px|\s*)$/';

        // Prepare login instruction position options.
        $logininstructionpositionoptions = [
            THEME_BOOST_UNION_SETTING_LOGININSTRUCTIONPOSITION_BETWEEN =>
                    get_string('logininstructionposition_between', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_LOGININSTRUCTIONPOSITION_BELOW =>
                    get_string('logininstructionposition_below', 'theme_boost_union'),
        ];

        // Prepare Bootstrap spacing options (0–5).
        $bootstrap0to5options = [
            '0' => get_string('bootstrap0to5_0', 'theme_boost_union'),
            '1' => get_string('bootstrap0to5_1', 'theme_boost_union'),
            '2' => get_string('bootstrap0to5_2', 'theme_boost_union'),
            '3' => get_string('bootstrap0to5_3', 'theme_boost_union'),
            '4' => get_string('bootstrap0to5_4', 'theme_boost_union'),
            '5' => get_string('bootstrap0to5_5', 'theme_boost_union'),
        ];

        // Prepare horizontal alignment options.
        $horizontalalignmentoptions = [
            THEME_BOOST_UNION_SETTING_HORIZONTALALIGNMENT_LEFT => get_string('horizontalalignment_left', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_HORIZONTALALIGNMENT_CENTER => get_string('horizontalalignment_center', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_HORIZONTALALIGNMENT_RIGHT => get_string('horizontalalignment_right', 'theme_boost_union'),
        ];

        // Prepare custom course fields options.
        $coursehandler = \core_course\customfield\course_handler::create();
        $coursefields = $coursehandler->get_fields();
        $coursefieldsoptionsarray = [];
        $coursefieldsoptionsdefault = [];
        // If there are existing fields.
        if (count($coursefields) > 0) {
            // Get all field details.
            foreach ($coursefields as $field) {
                $fieldid = $field->get('id');
                $coursefieldsoptionsarray[$fieldid] = $field->get('name');
                $coursefieldsoptionsdefault[$fieldid] = 1; // By default, all fields are selected.
            }
        }

        // Prepare button color options.
        $buttoncoloroptions = [
            THEME_BOOST_UNION_SETTING_BUTTONCOLOR_PRIMARYFILLED =>
                    get_string('buttoncolorprimaryfilled', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_BUTTONCOLOR_SECONDARYFILLED =>
                    get_string('buttoncolorsecondaryfilled', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_BUTTONCOLOR_PRIMARYOUTLINE =>
                    get_string('buttoncolorprimaryoutline', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_BUTTONCOLOR_SECONDARYOUTLINE =>
                    get_string('buttoncolorsecondaryoutline', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_BUTTONCOLOR_MOODLELIGHTOUTLINE =>
                    get_string('buttoncolorlightmoodleoutline', 'theme_boost_union', null, true),
        ];

        // Prepare button size options.
        $buttonsizeoptions = [
            THEME_BOOST_UNION_SETTING_BUTTONSIZE_SMALL =>
                    get_string('buttonsizesmall', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_BUTTONSIZE_MEDIUM =>
                    get_string('buttonsizemedium', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_BUTTONSIZE_LARGE =>
                    get_string('buttonsizelarge', 'theme_boost_union', null, true),
        ];

        // Prepare login method divider type options.
        $logindivideroptions = [
            THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_NONE =>
                    get_string('logindividertypeoption_none', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_MARGIN =>
                get_string('logindividertypeoption_margin', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_LINE =>
                    get_string('logindividertypeoption_line', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_LINEWITHOR =>
                    get_string('logindividertypeoption_linewithor', 'theme_boost_union', null, true),
        ];

        // If we are on MWP (regardless if the extension is present).
        if (\theme_boost_union\local\mwp::core_present() == true) {
            // Create external pages again to make it show in the MWP settings tree as well as
            // MWP does not recognize the external page for some reason.
            $overviewpage = new admin_externalpage(
                'theme_boost_union_overview',
                get_string('settingsoverview', 'theme_boost_union', null, true),
                new core\url('/theme/boost_union/settings_overview.php'),
                'theme/boost_union:configure'
            );
            $ADMIN->add('theme_boost_union', $overviewpage);
        }

        // Create Look settings page with tabs and tertiary navigation
        // (and allow users with the theme/boost_union:configure capability to access it).
        $page = new admin_settingspage_tabs_with_tertiary(
            'theme_boost_union_look',
            get_string('configtitlelook', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );

        // Tab: General settings.
        $tab = new admin_settingpage(
            'theme_boost_union_look_general',
            get_string('generalsettings', 'theme_boost', null, true)
        );

        // Heading: Dark mode.
        $name = 'theme_boost_union/darkmodeheading';
        $darkmodeurl = new core\url('/admin/settings.php', ['section' => 'themesettingboost'], 'theme_boost_experimental');
        $title = get_string('darkmodeheading', 'theme_boost_union', null, true);
        // Compose the button and the status indicator which shows if the dark mode is currently enabled in Boost.
        $darkmodeenabled = \theme_boost\colour_mode::is_enabled();
        $description = get_string('darkmodeheading_desc', 'theme_boost_union', null, true) . '<br />' .
            settings::render_setting_inherited_status(
                $darkmodeurl,
                get_string('darkmodebutton', 'theme_boost_union'),
                'darkmodestatus',
                get_string($darkmodeenabled ? 'darkmodestatusenabled' : 'darkmodestatusdisabled', 'theme_boost_union'),
                $darkmodeenabled ? 'text-bg-success' : 'text-bg-info',
                'theme-boost-union-darkmodestatus'
            );
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // If we are not on MWP (regardless if the extension is present).
        // On MWP, the Boost presets are not supported at all.
        if (\theme_boost_union\local\mwp::core_present() != true) {
            // Heading: Theme presets.
            $name = 'theme_boost_union/presetheading';
            $preseturl = new core\url('/admin/settings.php', ['section' => 'themesettingboost'], 'theme_boost_general');
            $title = get_string('presetheading', 'theme_boost_union', null, true);
            // Compose the button and the status indicator which shows the preset which is currently set in Boost.
            // If there isn't any preset set, Boost uses its default preset.
            $currentpreset = get_config('theme_boost', 'preset') ?: 'default.scss';
            $description = get_string('presetheading_desc', 'theme_boost_union', null, true) . '<br />' .
                settings::render_setting_inherited_status(
                    $preseturl,
                    get_string('presetbutton', 'theme_boost_union', null, true),
                    'presetstatus',
                    $currentpreset,
                    'text-bg-secondary',
                    'theme-boost-union-presetstatus'
                );
            $setting = new admin_setting_heading($name, $title, $description);
            $tab->add($setting);
        }

        // Add tab to settings page.
        $page->add($tab);

        // Tab: SCSS.
        $tab = new admin_settingpage('theme_boost_union_look_scss', get_string('scsstab', 'theme_boost_union', null, true));

        // Heading: Raw SCSS.
        $name = 'theme_boost_union/scssheading';
        $title = get_string('scssheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Replicate the Raw initial SCSS setting from theme_boost.
        $name = 'theme_boost_union/scsspre';
        $title = get_string('rawscsspre', 'theme_boost', null, true);
        $description = get_string('rawscsspre_desc', 'theme_boost', null, true);
        $description .= settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, true);
        $default = '';
        $setting = new admin_setting_scsscode($name, $title, $description, $default, PARAM_RAW);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Replicate the Raw SCSS setting from theme_boost.
        $name = 'theme_boost_union/scss';
        $title = get_string('rawscss', 'theme_boost', null, true);
        $description = get_string('rawscss_desc', 'theme_boost', null, true);
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, true);
        $default = '';
        $setting = new admin_setting_scsscode($name, $title, $description, $default, PARAM_RAW);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: External SCSS.
        $name = 'theme_boost_union/extscssheading';
        $title = get_string('extscssheading', 'theme_boost_union', null, true);
        $taskurl = new core\url(
            '/admin/tool/task/scheduledtasks.php',
            ['action' => 'edit', 'task' => 'theme_boost_union\task\purge_cache']
        );
        $description = get_string('extscssheading_desc', 'theme_boost_union', null, true) . '<br /><br />' .
                get_string('extscssheading_instr', 'theme_boost_union', null, true) .
                '<ul><li>' . get_string('extscssheading_sources', 'theme_boost_union', null, true) . '</li>' .
                '<li>' . get_string('extscssheading_prepost', 'theme_boost_union', null, true) . '</li>' .
                '<li>' . get_string('extscssheading_structure', 'theme_boost_union', null, true) . '</li>' .
                '<li>' . get_string('extscssheading_drop', 'theme_boost_union', null, true) . '</li>' .
                '<li>' . get_string('extscssheading_task', 'theme_boost_union', $taskurl->out(), true) . '</li></ul>';
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // Setting: External SCSS source.
        $extscsssourceoptions = [
                THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_NONE =>
                        get_string('extscsssourcenone', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_DOWNLOAD =>
                        get_string('extscsssourcedownload', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_GITHUB =>
                        get_string('extscsssourcegithub', 'theme_boost_union'),
        ];
        $name = 'theme_boost_union/extscsssource';
        $title = get_string('extscsssource', 'theme_boost_union', null, true);
        $description = get_string('extscsssource_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_NONE,
            $extscsssourceoptions
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: External Pre SCSS download URL.
        $name = 'theme_boost_union/extscssurlpre';
        $title = get_string('extscssurlpre', 'theme_boost_union', null, true);
        $description = get_string('extscssurlpre_desc', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext_url($name, $title, $description, $default, PARAM_URL);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/extscssurlpre',
            'theme_boost_union/extscsssource',
            'neq',
            THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_DOWNLOAD
        );

        // Setting: External Post SCSS download URL.
        $name = 'theme_boost_union/extscssurlpost';
        $title = get_string('extscssurlpost', 'theme_boost_union', null, true);
        $description = get_string('extscssurlpost_desc', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext_url($name, $title, $description, $default, PARAM_URL);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/extscssurlpost',
            'theme_boost_union/extscsssource',
            'neq',
            THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_DOWNLOAD
        );

        // Setting: External SCSS Github API token.
        $name = 'theme_boost_union/extscssgithubtoken';
        $title = get_string('extscssgithubtoken', 'theme_boost_union', null, true);
        $description = get_string('extscssgithubtoken_desc', 'theme_boost_union', null, true) . '<br />' .
                get_string('extscssgithubtoken_docs', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_ALPHANUMEXT);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/extscssgithubtoken',
            'theme_boost_union/extscsssource',
            'neq',
            THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_GITHUB
        );

        // Setting: External SCSS Github API user.
        $name = 'theme_boost_union/extscssgithubuser';
        $title = get_string('extscssgithubuser', 'theme_boost_union', null, true);
        $description = get_string('extscssgithubuser_desc', 'theme_boost_union', null, true) . '<br />' .
                get_string('extscssgithubuser_example', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_ALPHANUMEXT);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/extscssgithubuser',
            'theme_boost_union/extscsssource',
            'neq',
            THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_GITHUB
        );

        // Setting: External SCSS Github API repository.
        $name = 'theme_boost_union/extscssgithubrepo';
        $title = get_string('extscssgithubrepo', 'theme_boost_union', null, true);
        $description = get_string('extscssgithubrepo_desc', 'theme_boost_union', null, true) . '<br />' .
                get_string('extscssgithubrepo_example', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_ALPHANUMEXT);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/extscssgithubrepo',
            'theme_boost_union/extscsssource',
            'neq',
            THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_GITHUB
        );

        // Setting: External Pre SCSS Github file path.
        $name = 'theme_boost_union/extscssgithubprefilepath';
        $title = get_string('extscssgithubprefilepath', 'theme_boost_union', null, true);
        $description = get_string('extscssgithubprefilepath_desc', 'theme_boost_union', null, true) . '<br />' .
                get_string('extscssgithubfilepath_example', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_PATH);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/extscssgithubprefilepath',
            'theme_boost_union/extscsssource',
            'neq',
            THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_GITHUB
        );

        // Setting: External Post SCSS Github file path.
        $name = 'theme_boost_union/extscssgithubpostfilepath';
        $title = get_string('extscssgithubpostfilepath', 'theme_boost_union', null, true);
        $description = get_string('extscssgithubpostfilepath_desc', 'theme_boost_union', null, true) . '<br />' .
                get_string('extscssgithubfilepath_example', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_PATH);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/extscssgithubpostfilepath',
            'theme_boost_union/extscsssource',
            'neq',
            THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_GITHUB
        );

        // Setting: External SCSS validation.
        $name = 'theme_boost_union/extscssvalidation';
        $title = get_string('extscssvalidationsetting', 'theme_boost_union', null, true);
        $description = get_string('extscssvalidationsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_YES, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/extscssvalidation',
            'theme_boost_union/extscsssource',
            'eq',
            THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_NONE
        );

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Page.
        $tab = new admin_settingpage('theme_boost_union_look_page', get_string('pagetab', 'theme_boost_union', null, true));

        // Heading: Page width.
        $name = 'theme_boost_union/pagewidthheading';
        $title = get_string('pagewidthheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Course content max width.
        $name = 'theme_boost_union/coursecontentmaxwidth';
        $title = get_string('coursecontentmaxwidthsetting', 'theme_boost_union', null, true);
        $description = get_string('coursecontentmaxwidthsetting_desc', 'theme_boost_union', null, true);
        $default = '830px';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $widthregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: Drawer width.
        $name = 'theme_boost_union/drawerwidthheading';
        $title = get_string('drawerwidthheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Course index drawer width.
        $name = 'theme_boost_union/courseindexdrawerwidth';
        $title = get_string('courseindexdrawerwidthsetting', 'theme_boost_union', null, true);
        $description = get_string('courseindexdrawerwidthsetting_desc', 'theme_boost_union', null, true);
        $default = '285px';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $widthregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Block drawer width.
        $name = 'theme_boost_union/blockdrawerwidth';
        $title = get_string('blockdrawerwidthsetting', 'theme_boost_union', null, true);
        $description = get_string('blockdrawerwidthsetting_desc', 'theme_boost_union', null, true);
        $default = '315px';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $widthregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Site branding.
        $tab = new admin_settingpage(
            'theme_boost_union_look_sitebranding',
            get_string('sitebrandingtab', 'theme_boost_union', null, true)
        );

        // Heading: Logos.
        $name = 'theme_boost_union/logosheading';
        $title = get_string('logosheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Replicate the logo setting from core_admin.
        $name = 'theme_boost_union/logo';
        $title = get_string('logosetting', 'theme_boost_union', null, true);
        $description = get_string('logosetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
            'logo'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, false);
        $description .= recommendation_manager::render_recommendation_notification('corelogo');
        $setting = new admin_setting_configstoredfile(
            $name,
            $title,
            $description,
            'logo',
            0,
            ['maxfiles' => 1, 'accepted_types' => 'web_image']
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Logo (dark mode).
        $name = 'theme_boost_union/logodarkmode';
        $title = settings::get_setting_darkmode_title('logosetting');
        $description = get_string('logosetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
            'logo'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $description .= recommendation_manager::render_recommendation_notification('corelogo');
        $setting = new admin_setting_configstoredfile(
            $name,
            $title,
            $description,
            'logodarkmode',
            0,
            ['maxfiles' => 1, 'accepted_types' => 'web_image']
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Replicate the compact logo setting from core_admin.
        $name = 'theme_boost_union/logocompact';
        $title = get_string('logocompactsetting', 'theme_boost_union', null, true);
        $description = get_string('logocompactsetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
            'logocompact'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, false);
        $description .= recommendation_manager::render_recommendation_notification('corecompactlogo');
        $setting = new admin_setting_configstoredfile(
            $name,
            $title,
            $description,
            'logocompact',
            0,
            ['maxfiles' => 1, 'accepted_types' => 'web_image']
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Compact logo (dark mode).
        $name = 'theme_boost_union/logocompactdarkmode';
        $title = settings::get_setting_darkmode_title('logocompactsetting');
        $description = get_string('logocompactsetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
            'logocompact'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $description .= recommendation_manager::render_recommendation_notification('corecompactlogo');
        $setting = new admin_setting_configstoredfile(
            $name,
            $title,
            $description,
            'logocompactdarkmode',
            0,
            ['maxfiles' => 1, 'accepted_types' => 'web_image']
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: Favicon.
        $name = 'theme_boost_union/faviconheading';
        $title = get_string('faviconheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Replicate the favicon setting from core_admin.
        $name = 'theme_boost_union/favicon';
        $title = get_string('faviconsetting', 'theme_boost_union', null, true);
        $description = get_string('faviconsetting_desc', 'theme_boost_union', null, true);
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, false);
        $description .= recommendation_manager::render_recommendation_notification('corefavicon');
        $setting = new admin_setting_configstoredfile(
            $name,
            $title,
            $description,
            'favicon',
            0,
            ['maxfiles' => 1, 'accepted_types' => 'image']
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: Background images.
        $name = 'theme_boost_union/backgroundimagesheading';
        $title = get_string('backgroundimagesheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Replicate the Background image setting from theme_boost.
        $name = 'theme_boost_union/backgroundimage';
        $title = get_string('backgroundimagesetting', 'theme_boost_union', null, true);
        $description = get_string('backgroundimagesetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
            'backgroundimage'
        );
        $description .= settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configstoredfile(
            $name,
            $title,
            $description,
            'backgroundimage',
            0,
            ['maxfiles' => 1, 'accepted_types' => 'web_image']
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Background image (dark mode).
        $name = 'theme_boost_union/backgroundimagedarkmode';
        $title = settings::get_setting_darkmode_title('backgroundimagesetting');
        $description = get_string('backgroundimagesetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
            'backgroundimage'
        );
        $description .= settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configstoredfile(
            $name,
            $title,
            $description,
            'backgroundimagedarkmode',
            0,
            ['maxfiles' => 1, 'accepted_types' => 'web_image']
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Background image position.
        $name = 'theme_boost_union/backgroundimageposition';
        $title = get_string('backgroundimagepositionsetting', 'theme_boost_union', null, true);
        $description = get_string('backgroundimagepositionsetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $backgroundimagepositionoptions = [
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_CENTER =>
                        get_string('imageposition_center_center', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_TOP =>
                        get_string('imageposition_center_top', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_BOTTOM =>
                        get_string('imageposition_center_bottom', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_TOP =>
                        get_string('imageposition_left_top', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_CENTER =>
                        get_string('imageposition_left_center', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_BOTTOM =>
                        get_string('imageposition_left_bottom', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_TOP =>
                        get_string('imageposition_right_top', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_CENTER =>
                        get_string('imageposition_right_center', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_BOTTOM =>
                        get_string('imageposition_right_bottom', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_TOP,
            $backgroundimagepositionoptions
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: Brand colors.
        $name = 'theme_boost_union/brandcolorsheading';
        $title = get_string('brandcolorsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Replicate the brand color setting from theme_boost.
        $name = 'theme_boost_union/brandcolor';
        $title = get_string('brandcolor', 'theme_boost_union', null, true);
        $description = get_string('brandcolor_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
            'brandcolor'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Primary brand color (dark mode).
        $name = 'theme_boost_union/brandcolordarkmode';
        $title = settings::get_setting_darkmode_title('brandcolor');
        $description = get_string('brandcolor_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
            'brandcolor'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Use branded gray tones.
        $name = 'theme_boost_union/brandedgraytones';
        $title = get_string('brandedgraytones', 'theme_boost_union', null, true);
        $description = get_string('brandedgraytones_desc', 'theme_boost_union', null, true);
        $description .=
                settings::render_setting_darkmode_notification(
                    THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_ADAPTS,
                    'brandedgraytones_darkmode'
                );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, false);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: Link colors.
        $name = 'theme_boost_union/linkcolorsheading';
        $title = get_string('linkcolorsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Link brand color.
        $name = 'theme_boost_union/linkcolor';
        $title = get_string('linkcolorsetting', 'theme_boost_union', null, true);
        $description = get_string('linkcolorsetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
            'linkcolor'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Link brand color (dark mode).
        $name = 'theme_boost_union/linkcolordarkmode';
        $title = settings::get_setting_darkmode_title('linkcolorsetting');
        $description = get_string('linkcolorsetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
            'linkcolor'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Button brand color.
        $name = 'theme_boost_union/buttonbrandcolor';
        $title = get_string('buttonbrandcolorsetting', 'theme_boost_union', null, true);
        $description = get_string('buttonbrandcolorsetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
            'buttonbrandcolor'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Button brand color (dark mode).
        $name = 'theme_boost_union/buttonbrandcolordarkmode';
        $title = settings::get_setting_darkmode_title('buttonbrandcolorsetting');
        $description = get_string('buttonbrandcolorsetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
            'buttonbrandcolor'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: Bootstrap colors.
        $name = 'theme_boost_union/bootstrapcolorsheading';
        $title = get_string('bootstrapcolorsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Bootstrap color for 'success'.
        $name = 'theme_boost_union/bootstrapcolorsuccess';
        $title = get_string('bootstrapcolorsuccesssetting', 'theme_boost_union', null, true);
        $description = get_string('bootstrapcolorsuccesssetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
            'bootstrapcolors'
        );
        $description .= settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Bootstrap color for 'success' (dark mode).
        $name = 'theme_boost_union/bootstrapcolorsuccessdarkmode';
        $title = settings::get_setting_darkmode_title('bootstrapcolorsuccesssetting');
        $description = get_string('bootstrapcolorsuccesssetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
            'bootstrapcolors'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Bootstrap color for 'info'.
        $name = 'theme_boost_union/bootstrapcolorinfo';
        $title = get_string('bootstrapcolorinfosetting', 'theme_boost_union', null, true);
        $description = get_string('bootstrapcolorinfosetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
            'bootstrapcolors'
        );
        $description .= settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Bootstrap color for 'info' (dark mode).
        $name = 'theme_boost_union/bootstrapcolorinfodarkmode';
        $title = settings::get_setting_darkmode_title('bootstrapcolorinfosetting');
        $description = get_string('bootstrapcolorinfosetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
            'bootstrapcolors'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Bootstrap color for 'warning'.
        $name = 'theme_boost_union/bootstrapcolorwarning';
        $title = get_string('bootstrapcolorwarningsetting', 'theme_boost_union', null, true);
        $description = get_string('bootstrapcolorwarningsetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
            'bootstrapcolors'
        );
        $description .= settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Bootstrap color for 'warning' (dark mode).
        $name = 'theme_boost_union/bootstrapcolorwarningdarkmode';
        $title = settings::get_setting_darkmode_title('bootstrapcolorwarningsetting');
        $description = get_string('bootstrapcolorwarningsetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
            'bootstrapcolors'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Bootstrap color for 'danger'.
        $name = 'theme_boost_union/bootstrapcolordanger';
        $title = get_string('bootstrapcolordangersetting', 'theme_boost_union', null, true);
        $description = get_string('bootstrapcolordangersetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
            'bootstrapcolors'
        );
        $description .= settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Bootstrap color for 'danger' (dark mode).
        $name = 'theme_boost_union/bootstrapcolordangerdarkmode';
        $title = settings::get_setting_darkmode_title('bootstrapcolordangersetting');
        $description = get_string('bootstrapcolordangersetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
            'bootstrapcolors'
        );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: Navbar.
        $name = 'theme_boost_union/navbarheading';
        $title = get_string('navbarheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Maximal width of logo in navbar.
        $name = 'theme_boost_union/maxlogowidth';
        $title = get_string('maxlogowidth', 'theme_boost_union', null, true);
        $description = get_string('maxlogowidth_desc', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $smallwidthoremptyregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Maximal width of sitename in navbar.
        $name = 'theme_boost_union/maxsitenamewidth';
        $title = get_string('maxsitenamewidth', 'theme_boost_union', null, true);
        $description = get_string('maxsitenamewidth_desc', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $smallwidthoremptyregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Navbar color.
        $name = 'theme_boost_union/navbarcolor';
        $title = get_string('navbarcolorsetting', 'theme_boost_union', null, true);
        $description = get_string('navbarcolorsetting_desc', 'theme_boost_union', null, true);
        $description .=
                settings::render_setting_darkmode_notification(
                    THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_ADAPTS,
                    'navbarcolorsetting_darkmode'
                );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, false);
        $navbarcoloroptions = [
                THEME_BOOST_UNION_SETTING_NAVBARCOLOR_LIGHT =>
                        get_string('navbarcolorsetting_light', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_NAVBARCOLOR_DARK =>
                        get_string('navbarcolorsetting_dark', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_NAVBARCOLOR_COLOREDLIGHT =>
                        get_string('navbarcolorsetting_coloredlight', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_NAVBARCOLOR_COLOREDDARK =>
                        get_string('navbarcolorsetting_coloreddark', 'theme_boost_union'), ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_NAVBARCOLOR_LIGHT,
            $navbarcoloroptions
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Navbar tint.
        $name = 'theme_boost_union/navbartint';
        $title = get_string('navbartintsetting', 'theme_boost_union', null, true);
        $description = get_string('navbartintsetting_desc', 'theme_boost_union', null, true);
        $description .=
                settings::render_setting_darkmode_notification(
                    THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_ADAPTS,
                    'navbarcolorsetting_darkmode'
                );
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, false);
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/navbartint',
            'theme_boost_union/navbarcolor',
            'in',
            THEME_BOOST_UNION_SETTING_NAVBARCOLOR_LIGHT . '|' .
            THEME_BOOST_UNION_SETTING_NAVBARCOLOR_DARK
        );

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Activity branding.
        $tab = new admin_settingpage(
            'theme_boost_union_look_activitybranding',
            get_string('activitybrandingtab', 'theme_boost_union', null, true)
        );

        // Heading: Activity icon colors.
        $name = 'theme_boost_union/activityiconcolorsheading';
        $title = get_string('activityiconcolorsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Define all activity icon purposes (without the 'other' purpose as this is not branded).
        $purposes = settings::get_activity_purposes(false);
        // Iterate over all purposes.
        foreach ($purposes as $purpose) {
            // Setting: Activity icon color.
            $name = 'theme_boost_union/activityiconcolor' . $purpose;
            $title = get_string('activityiconcolor' . $purpose . 'setting', 'theme_boost_union', null, true);
            $description = get_string('activityiconcolor' . $purpose . 'setting_desc', 'theme_boost_union', null, true);
            $description .= settings::render_setting_darkmode_notification(
                THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DIVERSIFIABLE,
                'activityiconcolors'
            );
            $description .=
                    settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
            $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
            $setting->set_updatedcallback('theme_reset_all_caches');
            $tab->add($setting);

            // Setting: Activity icon color (dark mode).
            $name = 'theme_boost_union/activityiconcolor' . $purpose . 'darkmode';
            $title = settings::get_setting_darkmode_title('activityiconcolor' . $purpose . 'setting');
            $description = get_string('activityiconcolor' . $purpose . 'setting_desc', 'theme_boost_union', null, true);
            $description .= settings::render_setting_darkmode_notification(
                THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_DARKVARIANT,
                'activityiconcolors'
            );
            $description .=
                    settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS, false);
            $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
            $setting->set_updatedcallback('theme_reset_all_caches');
            $tab->add($setting);
        }

        // Heading: Activity icons purpose.
        $name = 'theme_boost_union/activitypurposeheading';
        $title = get_string('activitypurposeheading', 'theme_boost_union', null, true);
        $description = get_string('activitypurposeheading_desc', 'theme_boost_union', null, true) . '<br /><br />' .
                get_string('activitypurposeheadingpleasenote', 'theme_boost_union', null, true) . '<br /><br />' .
                get_string(
                    'activitypurposeheadingtechnote',
                    'theme_boost_union',
                    get_string('githubissueslink', 'theme_boost_union', null, true),
                    true
                );
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // Prepare activity purposes (including the 'other' purpose).
        $purposes = settings::get_activity_purposes(true);
        $purposesoptions = [];
        foreach ($purposes as $purpose) {
            $purposesoptions[$purpose] = get_string('activitypurpose' . $purpose, 'theme_boost_union');
        }
        // Get installed activity modules.
        $installedactivities = get_module_types_names();
        // Iterate over all existing activities.
        foreach ($installedactivities as $modname => $modinfo) {
            // If this is the subsection activity type which must not be tinted itself.
            if ($modname == 'subsection') {
                // Skip it.
                continue;
            }

            // Get default purpose of activity module.
            $defaultpurpose = plugin_supports('mod', $modname, FEATURE_MOD_PURPOSE, MOD_PURPOSE_OTHER);
            // If the plugin does not have any default purpose.
            if (!$defaultpurpose) {
                // Fallback to "other" purpose.
                $defaultpurpose = MOD_PURPOSE_OTHER;
            }

            // Create the setting.
            $name = 'theme_boost_union/activitypurpose' . $modname;
            $title = get_string('modulename', $modname, null, true);
            $description = '';
            $setting = new admin_setting_configselect($name, $title, $description, $defaultpurpose, $purposesoptions);
            $setting->set_updatedcallback('theme_reset_all_caches');
            $tab->add($setting);
        }

        // Heading: Activity icons.
        $name = 'theme_boost_union/modicons';
        $title = get_string('modiconsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Enable custom icons for activities and resources.
        $name = 'theme_boost_union/modiconsenable';
        $title = get_string('modiconsenablesetting', 'theme_boost_union', null, true);
        $description = get_string('modiconsenablesetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback([icons::class, 'check_mod_icons_cleanup']);
        $tab->add($setting);

        // Setting: Custom icon files.
        $name = 'theme_boost_union/modiconsfiles';
        $title = get_string('modiconsfiles', 'theme_boost_union', null, true);
        $description = get_string('modiconsfiles_desc', 'theme_boost_union', null, true) . '<br /><br />' .
                get_string('modiconsfileshowto', 'theme_boost_union', null, true) . '<br /><br />' .
                get_string('modiconsfilestech', 'theme_boost_union', null, true);
        // Use our enhanced implementation of admin_setting_configstoredfile to circumvent MDL-59082.
        // MDL-59082 was closed in Moodle core without a fix, so this implementation has to stay.
        $setting = new admin_setting_configstoredfilealwayscallback(
            $name,
            $title,
            $description,
            'modicons',
            0,
            ['maxfiles' => -1, 'subdirs' => 1, 'accepted_types' => ['.png', '.svg']]
        );
        $setting->set_updatedcallback('theme_boost_union_place_mod_icons');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/modiconsfiles',
            'theme_boost_union/modiconsenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Information: Custom icons files list.
        // If there is at least one file uploaded and if custom icons are enabled (unfortunately, hide_if does not
        // work for admin_setting_description up to now, that's why we have to use this workaround).
        $modiconsenableconfig = get_config('theme_boost_union', 'modiconsenable');
        if (
            $modiconsenableconfig == THEME_BOOST_UNION_SETTING_SELECT_YES &&
                !empty(get_config('theme_boost_union', 'modiconsfiles'))
        ) {
            // Prepare the widget.
            $name = 'theme_boost_union/modiconlist';
            $title = get_string('modiconlistsetting', 'theme_boost_union', null, true);
            $description = get_string('modiconlistsetting_desc', 'theme_boost_union', null, true);

            // Append the file list to the description.
            $templatecontext = ['files' => icons::get_modicon_templatecontext()];
            $description .= $OUTPUT->render_from_template('theme_boost_union/settings-modicon-filelist', $templatecontext);

            // Finish the widget.
            $setting = new admin_setting_description($name, $title, $description);
            $tab->add($setting);
        }

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Calendar branding.
        $tab = new admin_settingpage(
            'theme_boost_union_look_calendarbranding',
            get_string('calendarbrandingtab', 'theme_boost_union', null, true)
        );

        // Define supported calendar event types.
        $calendareventtypes = ['category', 'course', 'group', 'user', 'site', 'other'];
        // Iterate over all event types.
        foreach ($calendareventtypes as $type) {
            // Heading: Calendar event type.
            $name = 'theme_boost_union/calendareventcolorsheading' . $type;
            $title = get_string(
                'calendareventcolorsheading',
                'theme_boost_union',
                get_string('calendareventtype' . $type, 'theme_boost_union', null, true),
                true
            );
            $setting = new admin_setting_heading($name, $title, null);
            $tab->add($setting);

            // Setting: Main color of the calendar event type.
            $name = 'theme_boost_union/calendareventcolormain' . $type;
            $title = get_string(
                'calendareventcolormainsetting',
                'theme_boost_union',
                get_string('calendareventtype' . $type, 'theme_boost_union', null, true),
                true
            );
            $description = get_string(
                'calendareventcolormainsetting_desc',
                'theme_boost_union',
                get_string('calendareventtype' . $type, 'theme_boost_union', null, true),
                true
            );
            $description .= settings::render_setting_darkmode_notification(
                THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_ADAPTS,
                'calendareventcolormainsetting_darkmode'
            );
            $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
            $setting->set_updatedcallback('theme_reset_all_caches');
            $tab->add($setting);

            // Setting: Border color of the calendar event type.
            $name = 'theme_boost_union/calendareventcolorborder' . $type;
            $title = get_string(
                'calendareventcolorbordersetting',
                'theme_boost_union',
                get_string('calendareventtype' . $type, 'theme_boost_union', null, true),
                true
            );
            $description = get_string(
                'calendareventcolorbordersetting_desc',
                'theme_boost_union',
                get_string('calendareventtype' . $type, 'theme_boost_union', null, true),
                true
            );
            $description .= settings::render_setting_darkmode_notification(
                THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_ADAPTS,
                'calendareventcolorbordersetting_darkmode'
            );
            $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
            $setting->set_updatedcallback('theme_reset_all_caches');
            $tab->add($setting);
        }

        // Heading: Calendar branding.
        $name = 'theme_boost_union/calendarbrandingheading';
        $title = get_string('calendarbrandingheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Calendar icon colors.
        $name = 'theme_boost_union/calendariconscolor';
        $title = get_string('calendariconscolorsetting', 'theme_boost_union', null, true);
        $description = get_string('calendariconscolorsetting_desc', 'theme_boost_union', null, true);
        $description .= settings::render_setting_darkmode_notification(
            THEME_BOOST_UNION_SETTING_DARKMODESUPPORT_ADAPTS,
            'calendariconscolorsetting_darkmode'
        );
        $setting = new admin_setting_configcolourpicker($name, $title, $description, '');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Login page.
        $tab = new admin_settingpage(
            'theme_boost_union_look_loginpage',
            get_string('loginpagetab', 'theme_boost_union', null, true)
        );

        // Heading: Login page arrangement.
        $name = 'theme_boost_union/loginarrangementheading';
        $title = get_string('loginarrangementheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Login page arrangement.
        $name = 'theme_boost_union/loginarrangement';
        $title = get_string('loginarrangementsetting', 'theme_boost_union', null, true);
        $description = get_string('loginarrangementsetting_desc', 'theme_boost_union', null, true);
        $loginformoptions = [
                THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_SIDEBYSIDE =>
                        get_string('loginarrangementsetting_sidebyside', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_LEGACY =>
                        get_string('loginarrangementsetting_legacy', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_SIDEBYSIDE,
            $loginformoptions
        );
        $tab->add($setting);

        // Setting: Login container position.
        $name = 'theme_boost_union/loginformposition';
        $title = get_string('loginformpositionsetting', 'theme_boost_union', null, true);
        $description = get_string('loginformpositionsetting_desc', 'theme_boost_union', null, true);
        $loginformoptions = [
                THEME_BOOST_UNION_SETTING_LOGINFORMPOS_CENTER => get_string('loginformpositionsetting_center', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_LOGINFORMPOS_LEFT => get_string('loginformpositionsetting_left', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_LOGINFORMPOS_RIGHT => get_string('loginformpositionsetting_right', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_LOGINFORMPOS_SEMILEFT =>
                        get_string('loginformpositionsetting_semileft', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_LOGINFORMPOS_SEMIRIGHT =>
                        get_string('loginformpositionsetting_semiright', 'theme_boost_union'),
        ];
        $loginformpositiondefault = THEME_BOOST_UNION_SETTING_LOGINFORMPOS_CENTER;

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Call the BU MWP class method only if the class and method exist.
            if (
                class_exists('\\local_boost_union_mwp\\local\\settings') &&
                    method_exists('\\local_boost_union_mwp\\local\\settings', 'postprocess_loginformpositiondefault')
            ) {
                // Post-process the default.
                $loginformpositiondefault = \local_boost_union_mwp\local\settings::postprocess_loginformpositiondefault(
                    $loginformpositiondefault
                );
            }
        }

        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            $loginformpositiondefault,
            $loginformoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginformposition',
            'theme_boost_union/loginarrangement',
            'eq',
            THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_SIDEBYSIDE
        );

        // Setting: Login container transparency.
        $name = 'theme_boost_union/loginformtransparency';
        $title = get_string('loginformtransparencysetting', 'theme_boost_union', null, true);
        $description = get_string('loginformtransparencysetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginformtransparency',
            'theme_boost_union/loginarrangement',
            'eq',
            THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_SIDEBYSIDE
        );

        // Setting: Login container width.
        $name = 'theme_boost_union/logincontainerwidth';
        $title = get_string('logincontainerwidthsetting', 'theme_boost_union', null, true);
        $description = get_string('logincontainerwidthsetting_desc', 'theme_boost_union', null, true) . '<br />' .
                 get_string('logincontainerwidthsetting_note', 'theme_boost_union', null, true);
        $default = '500px';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $widthregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/logincontainerwidth',
            'theme_boost_union/loginarrangement',
            'eq',
            THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_SIDEBYSIDE
        );

        // Heading: Login page background images.
        $name = 'theme_boost_union/loginbackgroundimagesheading';
        $title = get_string('loginbackgroundimagesheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Login page background image.
        $name = 'theme_boost_union/loginbackgroundimage';
        $title = get_string('loginbackgroundimage', 'theme_boost_union', null, true);
        $description = get_string('loginbackgroundimage_desc', 'theme_boost_union', null, true);
        $description .= ' ' . get_string('loginbackgroundimage_note', 'theme_boost_union', null, true);
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_MWP, false);
        $setting = new admin_setting_configstoredfilealwayscallback(
            $name,
            $title,
            $description,
            'loginbackgroundimage',
            0,
            ['maxfiles' => -1, 'accepted_types' => 'web_image']
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Login page background image position.
        $name = 'theme_boost_union/loginbackgroundimageposition';
        $title = get_string('loginbackgroundimagepositionsetting', 'theme_boost_union', null, true);
        $description = get_string('loginbackgroundimagepositionsetting_desc', 'theme_boost_union', null, true);
        $loginbackgroundimagepositionoptions = [
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_CENTER =>
                        get_string('imageposition_center_center', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_TOP =>
                        get_string('imageposition_center_top', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_BOTTOM =>
                        get_string('imageposition_center_bottom', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_TOP =>
                        get_string('imageposition_left_top', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_CENTER =>
                        get_string('imageposition_left_center', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_BOTTOM =>
                        get_string('imageposition_left_bottom', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_TOP =>
                        get_string('imageposition_right_top', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_CENTER =>
                        get_string('imageposition_right_center', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_BOTTOM =>
                        get_string('imageposition_right_bottom', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_TOP,
            $loginbackgroundimagepositionoptions
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Login page background image text.
        $name = 'theme_boost_union/loginbackgroundimagetext';
        $title = get_string('loginbackgroundimagetextsetting', 'theme_boost_union', null, true);
        $description = get_string('loginbackgroundimagetextsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configtextarea($name, $title, $description, '', PARAM_TEXT);
        $tab->add($setting);

        // Heading: Login page branding.
        $name = 'theme_boost_union/loginbrandingheading';
        $title = get_string('loginbrandingheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Login page brand.
        $name = 'theme_boost_union/loginpagebrand';
        $title = get_string('loginpagebranding', 'theme_boost_union', null, true);
        $description = get_string('loginpagebranding_desc', 'theme_boost_union', null, true);
        $loginpagebrandoptions = [
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_LOGOHEADINGTAGLINE =>
                get_string('loginpagebrand_logoheadingtagline', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_LOGOHEADING =>
                get_string('loginpagebrand_logoheading', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_LOGOTAGLINE =>
                get_string('loginpagebrand_logotagline', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADINGTAGLINE =>
                get_string('loginpagebrand_headingtagline', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADING =>
                get_string('loginpagebrand_heading', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_TAGLINE =>
                get_string('loginpagebrand_tagline', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_LOGOHEADINGTAGLINE,
            $loginpagebrandoptions
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Login page heading.
        $name = 'theme_boost_union/loginpageheading';
        $title = get_string('loginpageheadingsetting', 'theme_boost_union', null, true);
        $description = get_string('loginpageheadingsetting_desc', 'theme_boost_union', null, true);
        $description .= '<br />' . get_string('loginpageheadingsetting_options', 'theme_boost_union', null, true);
        $loginpagelabeloptions = [
            THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_LOGINTOFULLNAME =>
                get_string('loginto', 'core', format_string($SITE->fullname)),
            THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_LOGINTOSHORTNAME =>
                get_string('loginto', 'core', format_string($SITE->shortname)),
            THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_WELCOMETOFULLNAME =>
                get_string('loginpagelabel_welcometo', 'theme_boost_union', format_string($SITE->fullname)),
            THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_WELCOMETOSHORTNAME =>
                get_string('loginpagelabel_welcometo', 'theme_boost_union', format_string($SITE->shortname)),
            THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_FULLNAME =>
                format_string($SITE->fullname),
            THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_SHORTNAME =>
                format_string($SITE->shortname),
            THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_WELCOME =>
                get_string('loginpagelabel_welcome', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_WELCOMEBACK =>
                get_string('loginpagelabel_welcome', 'theme_boost_union') .
                        ' / ' . get_string('loginpagelabel_welcomeback', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_WELCOMEBACK,
            $loginpagelabeloptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginpageheading',
            'theme_boost_union/loginpagebrand',
            'in',
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_LOGOTAGLINE . '|' .
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_TAGLINE
        );

        // Setting: Login page tagline text.
        $name = 'theme_boost_union/loginpagetagline';
        $title = get_string('loginpagetaglinesetting', 'theme_boost_union', null, true);
        $description = get_string('loginpagetaglinesetting_desc', 'theme_boost_union', null, true);
        $description .= '<br />' . get_string('loginpageheadingsetting_options', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_LOGINTOFULLNAME,
            $loginpagelabeloptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginpagetagline',
            'theme_boost_union/loginpagebrand',
            'in',
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_LOGOHEADING . '|' .
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADING
        );

        // Setting: Login logo max width.
        $name = 'theme_boost_union/loginlogomaxwidth';
        $title = get_string('loginlogomaxwidthsetting', 'theme_boost_union', null, true);
        $description = get_string('loginlogomaxwidthsetting_desc', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $smallwidthoremptyregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlogomaxwidth',
            'theme_boost_union/loginpagebrand',
            'in',
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADINGTAGLINE . '|' .
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADING . '|' .
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_TAGLINE
        );

        // Setting: Login logo max height.
        $name = 'theme_boost_union/loginlogomaxheight';
        $title = get_string('loginlogomaxheightsetting', 'theme_boost_union', null, true);
        $description = get_string('loginlogomaxheightsetting_desc', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $smallwidthoremptyregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlogomaxheight',
            'theme_boost_union/loginpagebrand',
            'in',
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADINGTAGLINE . '|' .
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADING . '|' .
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_TAGLINE
        );

        // Setting: Login logo alignment.
        $name = 'theme_boost_union/loginlogoalignment';
        $title = get_string('loginlogoalignmentsetting', 'theme_boost_union', null, true);
        $description = get_string('loginlogoalignmentsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_HORIZONTALALIGNMENT_CENTER,
            $horizontalalignmentoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlogoalignment',
            'theme_boost_union/loginpagebrand',
            'in',
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADINGTAGLINE . '|' .
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADING . '|' .
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_TAGLINE
        );

        // Setting: Login logo margin bottom.
        $name = 'theme_boost_union/loginlogomarginbottom';
        $title = get_string('loginlogomarginbottomsetting', 'theme_boost_union', null, true);
        $description = get_string('loginlogomarginbottomsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, 3, $bootstrap0to5options);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlogomarginbottom',
            'theme_boost_union/loginpagebrand',
            'in',
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADINGTAGLINE . '|' .
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADING . '|' .
            THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_TAGLINE
        );

        // Heading: Login form layout.
        $name = 'theme_boost_union/loginlayoutheading';
        $title = get_string('loginlayoutheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Login form layout.
        $name = 'theme_boost_union/loginlayout';
        $title = get_string('loginlayoutsetting', 'theme_boost_union', null, true);
        $description = get_string('loginlayoutsetting_desc', 'theme_boost_union', null, true);
        $loginlayoutoptions = [
            THEME_BOOST_UNION_SETTING_LOGINLAYOUT_VERTICAL => get_string('loginlayoutvertical', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_LOGINLAYOUT_TABS => get_string('loginlayouttabs', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_LOGINLAYOUT_ACCORDION => get_string('loginlayoutaccordion', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect($name, $title, $description, 'vertical', $loginlayoutoptions);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Enhanced tabs layout behaviour.
        $name = 'theme_boost_union/loginenhancedtabslayout';
        $title = get_string('loginenhancedtabslayoutsetting', 'theme_boost_union', null, true);
        $description = get_string('loginenhancedtabslayoutsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginenhancedtabslayout',
            'theme_boost_union/loginlayout',
            'neq',
            THEME_BOOST_UNION_SETTING_LOGINLAYOUT_TABS
        );
        $page->hide_if(
            'theme_boost_union/loginenhancedtabslayout',
            'theme_boost_union/loginarrangement',
            'eq',
            THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_SIDEBYSIDE
        );

        // Heading: Login instructions.
        $name = 'theme_boost_union/logininstructionsheading';
        $title = get_string('logininstructionsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Instructions above login provider list.
        $name = 'theme_boost_union/logininstructionsabove';
        $title = get_string('logininstructionsabove', 'theme_boost_union', null, true);
        $description = get_string('logininstructionsabove_desc', 'theme_boost_union', null, true);
        $description .= recommendation_manager::render_recommendation_notification('coreauthinstructions');
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);

        // Setting: Instructions below login provider list.
        $name = 'theme_boost_union/logininstructionsbelow';
        $title = get_string('logininstructionsbelow', 'theme_boost_union', null, true);
        $description = get_string('logininstructionsbelow_desc', 'theme_boost_union', null, true);
        $description .= recommendation_manager::render_recommendation_notification('coreauthinstructions');
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);

        // Setting: Instructions in side panel (upper part).
        $name = 'theme_boost_union/logininstructionssideupper';
        $title = get_string('logininstructionssideupper', 'theme_boost_union', null, true);
        $description = get_string('logininstructionssideupper_desc', 'theme_boost_union', null, true);
        $description .= recommendation_manager::render_recommendation_notification('coreauthinstructions');
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/logininstructionssideupper',
            'theme_boost_union/loginarrangement',
            'neq',
            THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_SIDEBYSIDE
        );

        // Setting: Instructions in side panel (lower part).
        $name = 'theme_boost_union/logininstructionssidelower';
        $title = get_string('logininstructionssidelower', 'theme_boost_union', null, true);
        $description = get_string('logininstructionssidelower_desc', 'theme_boost_union', null, true);
        $description .= recommendation_manager::render_recommendation_notification('coreauthinstructions');
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/logininstructionssidelower',
            'theme_boost_union/loginarrangement',
            'neq',
            THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_SIDEBYSIDE
        );

        // Heading: Login order.
        $name = 'theme_boost_union/loginorderheading';
        $title = get_string('loginorderheading', 'theme_boost_union', null, true);
        $description = get_string('loginorderheading_desc', 'theme_boost_union', null, true) . '<br />';
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // Create the login order settings without code duplication.
        $loginmethods = login::get_loginpage_methods();
        $loginmethodsoptions = [];
        foreach ($loginmethods as $key => $lm) {
            $loginmethodsoptions[$key] = $key;
        }
        foreach ($loginmethods as $key => $lm) {
            $name = 'theme_boost_union/loginorder' . $lm;
            $title = get_string('loginorder' . $lm . 'setting', 'theme_boost_union', null, true);
            $setting = new admin_setting_configselect($name, $title, null, $key, $loginmethodsoptions);
            $setting->set_updatedcallback('theme_reset_all_caches');
            $tab->add($setting);
        }

        // Setting: Primary login method (for tabs and accordion layouts).
        $name = 'theme_boost_union/primarylogin';
        $title = get_string('primaryloginsetting', 'theme_boost_union', null, true);
        $description = get_string('primaryloginsetting_desc', 'theme_boost_union', null, true);
        $primaryloginoptions = ['none' => get_string('none')];
        foreach ($loginmethods as $key => $lm) {
            $primaryloginoptions[$lm] = get_string('loginorder' . $lm . 'setting', 'theme_boost_union', null, true);
        }
        $setting = new admin_setting_configselect($name, $title, $description, 'none', $primaryloginoptions);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/primarylogin',
            'theme_boost_union/loginlayout',
            'eq',
            'vertical'
        );

        // Heading: Login provider: Local.
        $name = 'theme_boost_union/loginproviderlocalheading';
        $title = get_string('loginproviderlocalheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Local login.
        $name = 'theme_boost_union/loginlocalloginenable';
        $title = get_string('loginlocalloginenablesetting', 'theme_boost_union', null, true);
        $description = get_string('loginlocalloginenablesetting_desc', 'theme_boost_union', null, true);
        $locallogincorenoteurl = new core\url('/admin/settings.php', ['section' => 'manageauths']);
        $locallogincorenotesettingname = get_string('showloginform', 'core_auth');
        $locallogincorenote = new \core\output\notification(get_string(
            'loginlocalloginenablesetting_core',
            'theme_boost_union',
            ['settingname' => $locallogincorenotesettingname, 'url' => $locallogincorenoteurl->out()],
            true
        ), \core\output\notification::NOTIFY_INFO, false);
        $description .= $OUTPUT->render($locallogincorenote);
        $localloginurl = new core\url('/theme/boost_union/locallogin.php');
        $localloginnotification = new \core\output\notification(get_string(
            'loginlocalloginenablesetting_note',
            'theme_boost_union',
            ['url' => $localloginurl],
            true
        ), \core\output\notification::NOTIFY_WARNING, false);
        $description .= $OUTPUT->render($localloginnotification);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_YES, $yesnooption);
        $tab->add($setting);

        // Setting: Local login intro.
        $name = 'theme_boost_union/loginlocalshowintro';
        $title = get_string('loginlocalshowintrosetting', 'theme_boost_union', null, true);
        $description = get_string(
            'loginlocalshowintrosetting_desc',
            'theme_boost_union',
            get_string('loginlocalintro', 'theme_boost_union'),
            true
        );
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlocalshowintro',
            'theme_boost_union/loginlocalloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Local login intro text.
        $name = 'theme_boost_union/loginlocalintrotext';
        $title = get_string('loginlocalintrotextsetting', 'theme_boost_union', null, true);
        $description = get_string(
            'loginlocalintrotextsetting_desc',
            'theme_boost_union',
            get_string('loginlocalintro', 'theme_boost_union'),
            true
        );
        $setting = new admin_setting_configtext($name, $title, $description, '', PARAM_TEXT);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlocalintrotext',
            'theme_boost_union/loginlocalloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginlocalintrotext',
            'theme_boost_union/loginlocalshowintro',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Local login label (visible when tab or accordion layout is enabled).
        $name = 'theme_boost_union/loginlocalloginlabel';
        $title = get_string('loginlocalloginlabelsetting', 'theme_boost_union', null, true);
        $description = get_string('loginlocalloginlabelsetting_desc', 'theme_boost_union', null, true);
        $default = get_string('loginlocalloginlabelsetting_default', 'theme_boost_union');
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlocalloginlabel',
            'theme_boost_union/loginlayout',
            'eq',
            'vertical'
        );
        $page->hide_if(
            'theme_boost_union/loginlocalloginlabel',
            'theme_boost_union/loginlocalloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Local login instruction.
        $name = 'theme_boost_union/loginlocalshowinstruction';
        $title = get_string('loginlocalshowinstruction', 'theme_boost_union', null, true);
        $description = get_string('loginlocalshowinstruction_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlocalshowinstruction',
            'theme_boost_union/loginlocalloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Local login instruction content.
        $name = 'theme_boost_union/loginlocalinstructioncontent';
        $title = get_string('loginlocalinstructioncontent', 'theme_boost_union', null, true);
        $description = get_string('loginlocalinstructioncontent_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlocalinstructioncontent',
            'theme_boost_union/loginlocalloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginlocalinstructioncontent',
            'theme_boost_union/loginlocalshowinstruction',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Local login instruction position.
        $name = 'theme_boost_union/loginlocalinstructionposition';
        $title = get_string('loginlocalinstructionposition', 'theme_boost_union', null, true);
        $description = get_string('loginlocalinstructionposition_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGININSTRUCTIONPOSITION_BETWEEN,
            $logininstructionpositionoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlocalinstructionposition',
            'theme_boost_union/loginlocalloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginlocalinstructionposition',
            'theme_boost_union/loginlocalshowinstruction',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Local login button color.
        $name = 'theme_boost_union/loginlocalbuttoncolor';
        $title = get_string('loginlocalbuttoncolorsetting', 'theme_boost_union', null, true);
        $description = get_string('loginlocalbuttoncolorsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_BUTTONCOLOR_PRIMARYFILLED,
            $buttoncoloroptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlocalbuttoncolor',
            'theme_boost_union/loginlocalloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Local login button size.
        $name = 'theme_boost_union/loginlocalbuttonsize';
        $title = get_string('loginlocalbuttonsizesetting', 'theme_boost_union', null, true);
        $description = get_string('loginlocalbuttonsizesetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_BUTTONSIZE_MEDIUM,
            $buttonsizeoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlocalbuttonsize',
            'theme_boost_union/loginlocalloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Local login divider type.
        $name = 'theme_boost_union/loginlocaldividertype';
        $title = get_string('loginlocaldividertypesetting', 'theme_boost_union', null, true);
        $description = get_string('loginlocaldividertypesetting_desc', 'theme_boost_union', null, true);
        $description .= '<br>' . get_string('logindividertypefirstmethodnote', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_LINEWITHOR,
            $logindivideroptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginlocaldividertype',
            'theme_boost_union/loginlocalloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginlocaldividertype',
            'theme_boost_union/loginlayout',
            'neq',
            'vertical'
        );

        // Heading: Login provider: IDP.
        $name = 'theme_boost_union/loginprovideridpheading';
        $title = get_string('loginprovideridpheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: IDP login.
        $name = 'theme_boost_union/loginidploginenable';
        $title = get_string('loginidploginenablesetting', 'theme_boost_union', null, true);
        $authurl = new core\url('/admin/settings.php', ['section' => 'manageauths']);
        $description = get_string('loginidploginenablesetting_desc', 'theme_boost_union', null, true);
        $idplogincorenoteurl = new core\url('/admin/settings.php', ['section' => 'manageauths']);
        $idplogincorenote = new \core\output\notification(get_string(
            'loginidploginenablesetting_core',
            'theme_boost_union',
            ['url' => $idplogincorenoteurl->out()],
            true
        ), \core\output\notification::NOTIFY_INFO, false);
        $description .= $OUTPUT->render($idplogincorenote);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_YES, $yesnooption);
        $tab->add($setting);

        // Setting: IDP login intro.
        $name = 'theme_boost_union/loginidpshowintro';
        $title = get_string('loginidpshowintrosetting', 'theme_boost_union', null, true);
        $description = get_string(
            'loginidpshowintrosetting_desc',
            'theme_boost_union',
            get_string('loginidpintro', 'theme_boost_union'),
            true
        );
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginidpshowintro',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: IDP login intro text.
        $name = 'theme_boost_union/loginidpintrotext';
        $title = get_string('loginidpintrotextsetting', 'theme_boost_union', null, true);
        $description = get_string(
            'loginidpintrotextsetting_desc',
            'theme_boost_union',
            get_string('loginidpintro', 'theme_boost_union'),
            true
        );
        $setting = new admin_setting_configtext($name, $title, $description, '', PARAM_TEXT);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginidpintrotext',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginidpintrotext',
            'theme_boost_union/loginidpshowintro',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: IDP login label (visible when tab or accordion layout is enabled).
        $name = 'theme_boost_union/loginidploginlabel';
        $title = get_string('loginidploginlabelsetting', 'theme_boost_union', null, true);
        $description = get_string('loginidploginlabelsetting_desc', 'theme_boost_union', null, true);
        $default = get_string('loginidploginlabelsetting_default', 'theme_boost_union');
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginidploginlabel',
            'theme_boost_union/loginlayout',
            'eq',
            'vertical'
        );
        $page->hide_if(
            'theme_boost_union/loginidploginlabel',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginidploginlabel',
            'theme_boost_union/loginidpsplit',
            'eq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: IDP login instruction.
        $name = 'theme_boost_union/loginidpshowinstruction';
        $title = get_string('loginidpshowinstruction', 'theme_boost_union', null, true);
        $description = get_string('loginidpshowinstruction_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginidpshowinstruction',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: IDP login instruction content.
        $name = 'theme_boost_union/loginidpinstructioncontent';
        $title = get_string('loginidpinstructioncontent', 'theme_boost_union', null, true);
        $description = get_string('loginidpinstructioncontent_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginidpinstructioncontent',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginidpinstructioncontent',
            'theme_boost_union/loginidpshowinstruction',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: IDP login instruction position.
        $name = 'theme_boost_union/loginidpinstructionposition';
        $title = get_string('loginidpinstructionposition', 'theme_boost_union', null, true);
        $description = get_string('loginidpinstructionposition_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGININSTRUCTIONPOSITION_BETWEEN,
            $logininstructionpositionoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginidpinstructionposition',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginidpinstructionposition',
            'theme_boost_union/loginidpshowinstruction',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: IDP login button color.
        $name = 'theme_boost_union/loginidpbuttoncolor';
        $title = get_string('loginidpbuttoncolorsetting', 'theme_boost_union', null, true);
        $description = get_string('loginidpbuttoncolorsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_BUTTONCOLOR_MOODLELIGHTOUTLINE,
            $buttoncoloroptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginidpbuttoncolor',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: IDP login button size.
        $name = 'theme_boost_union/loginidpbuttonsize';
        $title = get_string('loginidpbuttonsizesetting', 'theme_boost_union', null, true);
        $description = get_string('loginidpbuttonsizesetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_BUTTONSIZE_MEDIUM,
            $buttonsizeoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginidpbuttonsize',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: IDP login divider type.
        $name = 'theme_boost_union/loginidpdividertype';
        $title = get_string('loginidpdividertypesetting', 'theme_boost_union', null, true);
        $description = get_string('loginidpdividertypesetting_desc', 'theme_boost_union', null, true);
        $description .= '<br>' . get_string('logindividertypefirstmethodnote', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_LINEWITHOR,
            $logindivideroptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginidpdividertype',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginidpdividertype',
            'theme_boost_union/loginlayout',
            'neq',
            'vertical'
        );

        // Heading: Login provider: IDP (Expert settings).
        $name = 'theme_boost_union/loginprovideridpexpertheading';
        $title = get_string('loginprovideridpexpertheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Split per identity provider.
        $name = 'theme_boost_union/loginidpsplit';
        $title = get_string('loginidpsplitsetting', 'theme_boost_union', null, true);
        $description = get_string('loginidpsplitsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $yesnooption
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginidpsplit',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Use internal Shibboleth WAYF.
        $loginshibbolethinternaloptions = [
            THEME_BOOST_UNION_SETTING_SELECT_NO =>
                get_string('no'),
            THEME_BOOST_UNION_SETTING_SHIBBOLETH_CONFIG =>
                get_string('loginshibbolethinternalwayfsettingconfig', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_SHIBBOLETH_CODE =>
                get_string('loginshibbolethinternalwayfsettingcode', 'theme_boost_union'),
        ];
        $name = 'theme_boost_union/loginshibbolethinternalwayf';
        $title = get_string('loginshibbolethinternalwayfsetting', 'theme_boost_union', null, true);
        $shibloginurl = new core\url('/auth/shibboleth/login.php');
        $shibsettingsurl = new core\url('/admin/settings.php', ['section' => 'authsettingshibboleth']);
        $shibwayfurl = new core\url('/admin/search.php', ['query' => 'alt_login']);
        $description = get_string(
            'loginshibbolethinternalwayfsetting_desc',
            'theme_boost_union',
            ['settingsurl' => $shibsettingsurl->out(), 'loginurl' => $shibloginurl->out(), 'shibwayfurl' => $shibwayfurl->out()],
            true
        );
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $loginshibbolethinternaloptions
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginshibbolethinternalwayf',
            'theme_boost_union/loginidploginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Internal WAYF JavaScript code.
        $name = 'theme_boost_union/internalshibbolethwayfcode';
        $title = get_string('internalshibbolethwayfcodesetting', 'theme_boost_union', null, true);
        $description = get_string('internalshibbolethwayfcodesetting_desc', 'theme_boost_union', null, true);
        $description .= ' ' . get_string('internalshibbolethwayfcodesetting_providers', 'theme_boost_union', null, true);
        $setting = new admin_setting_configtextarea($name, $title, $description, '', PARAM_RAW);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/internalshibbolethwayfcode',
            'theme_boost_union/loginshibbolethinternalwayf',
            'neq',
            THEME_BOOST_UNION_SETTING_SHIBBOLETH_CODE
        );


        // Heading: Login provider: Self registration.
        $name = 'theme_boost_union/loginproviderselfregistrationheading';
        $title = get_string('loginproviderselfregistrationheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Self registration.
        $name = 'theme_boost_union/loginselfregistrationenable';
        $title = get_string('loginselfregistrationenablesetting', 'theme_boost_union', null, true);
        $registerauthurl = new core\url('/admin/settings.php', ['section' => 'manageauths']);
        $description = get_string(
            'loginselfregistrationenablesetting_desc',
            'theme_boost_union',
            ['url' => $registerauthurl->out()],
            true
        );
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_YES, $yesnooption);
        $tab->add($setting);

        // Setting: Self registration intro.
        $name = 'theme_boost_union/loginselfregistrationshowintro';
        $title = get_string('loginselfregistrationshowintrosetting', 'theme_boost_union', null, true);
        $description = get_string(
            'loginselfregistrationshowintrosetting_desc',
            'theme_boost_union',
            get_string('loginselfregistrationintro', 'theme_boost_union'),
            true
        );
        $selfregistrationlogincorenoteurl = new core\url('/admin/settings.php', ['section' => 'manageauths']);
        $selfregistrationlogincorenotesettingname = get_string('selfregistration', 'auth');
        $selfregistrationlogincorenote = new \core\output\notification(get_string(
            'loginselfregistrationenablesetting_core',
            'theme_boost_union',
            ['settingname' => $selfregistrationlogincorenotesettingname, 'url' => $selfregistrationlogincorenoteurl->out()],
            true
        ), \core\output\notification::NOTIFY_INFO, false);
        $description .= $OUTPUT->render($selfregistrationlogincorenote);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginselfregistrationshowintro',
            'theme_boost_union/loginselfregistrationenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Self registration intro text.
        $name = 'theme_boost_union/loginselfregistrationintrotext';
        $title = get_string('loginselfregistrationintrotextsetting', 'theme_boost_union', null, true);
        $description = get_string(
            'loginselfregistrationintrotextsetting_desc',
            'theme_boost_union',
            get_string('loginselfregistrationintro', 'theme_boost_union'),
            true
        );
        $setting = new admin_setting_configtext($name, $title, $description, '', PARAM_TEXT);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginselfregistrationintrotext',
            'theme_boost_union/loginselfregistrationenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginselfregistrationintrotext',
            'theme_boost_union/loginselfregistrationshowintro',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Self registration label (visible when tab or accordion layout is enabled).
        $name = 'theme_boost_union/loginselfregistrationloginlabel';
        $title = get_string('loginselfregistrationloginlabelsetting', 'theme_boost_union', null, true);
        $description = get_string('loginselfregistrationloginlabelsetting_desc', 'theme_boost_union', null, true);
        $default = get_string('loginselfregistrationloginlabelsetting_default', 'theme_boost_union');
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginselfregistrationloginlabel',
            'theme_boost_union/loginlayout',
            'eq',
            'vertical'
        );
        $page->hide_if(
            'theme_boost_union/loginselfregistrationloginlabel',
            'theme_boost_union/loginselfregistrationenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Self registration instruction.
        $name = 'theme_boost_union/loginselfregistrationshowinstruction';
        $title = get_string('loginselfregistrationshowinstruction', 'theme_boost_union', null, true);
        $description = get_string('loginselfregistrationshowinstruction_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginselfregistrationshowinstruction',
            'theme_boost_union/loginselfregistrationenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Self registration instruction content.
        $name = 'theme_boost_union/loginselfregistrationinstructioncontent';
        $title = get_string('loginselfregistrationinstructioncontent', 'theme_boost_union', null, true);
        $description = get_string('loginselfregistrationinstructioncontent_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginselfregistrationinstructioncontent',
            'theme_boost_union/loginselfregistrationenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginselfregistrationinstructioncontent',
            'theme_boost_union/loginselfregistrationshowinstruction',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Self registration instruction position.
        $name = 'theme_boost_union/loginselfregistrationinstructionposition';
        $title = get_string('loginselfregistrationinstructionposition', 'theme_boost_union', null, true);
        $description = get_string('loginselfregistrationinstructionposition_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGININSTRUCTIONPOSITION_BETWEEN,
            $logininstructionpositionoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginselfregistrationinstructionposition',
            'theme_boost_union/loginselfregistrationenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginselfregistrationinstructionposition',
            'theme_boost_union/loginselfregistrationshowinstruction',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Self registration button color.
        $name = 'theme_boost_union/loginselfregistrationbuttoncolor';
        $title = get_string('loginselfregistrationbuttoncolorsetting', 'theme_boost_union', null, true);
        $description = get_string('loginselfregistrationbuttoncolorsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_BUTTONCOLOR_SECONDARYOUTLINE,
            $buttoncoloroptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginselfregistrationbuttoncolor',
            'theme_boost_union/loginselfregistrationenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Self registration button size.
        $name = 'theme_boost_union/loginselfregistrationbuttonsize';
        $title = get_string('loginselfregistrationbuttonsizesetting', 'theme_boost_union', null, true);
        $description = get_string('loginselfregistrationbuttonsizesetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_BUTTONSIZE_MEDIUM,
            $buttonsizeoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginselfregistrationbuttonsize',
            'theme_boost_union/loginselfregistrationenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Self registration divider type.
        $name = 'theme_boost_union/loginfirsttimesignupdividertype';
        $title = get_string('loginfirsttimesignupdividertypesetting', 'theme_boost_union', null, true);
        $description = get_string('loginfirsttimesignupdividertypesetting_desc', 'theme_boost_union', null, true);
        $description .= '<br>' . get_string('logindividertypefirstmethodnote', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_LINEWITHOR,
            $logindivideroptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginfirsttimesignupdividertype',
            'theme_boost_union/loginselfregistrationenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginfirsttimesignupdividertype',
            'theme_boost_union/loginlayout',
            'neq',
            'vertical'
        );

        // Heading: Login provider: Guest.
        $name = 'theme_boost_union/loginproviderguestheading';
        $title = get_string('loginproviderguestheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Guest login.
        $name = 'theme_boost_union/loginguestloginenable';
        $title = get_string('loginguestloginenablesetting', 'theme_boost_union', null, true);
        $description = get_string('loginguestloginenablesetting_desc', 'theme_boost_union', null, true);
        $guestlogincorenoteurl = new core\url('/admin/settings.php', ['section' => 'manageauths']);
        $guestlogincorenotesettingname = get_string('guestloginbutton', 'auth');
        $guestlogincorenote = new \core\output\notification(get_string(
            'loginguestloginenablesetting_core',
            'theme_boost_union',
            ['settingname' => $guestlogincorenotesettingname, 'url' => $guestlogincorenoteurl->out()],
            true
        ), \core\output\notification::NOTIFY_INFO, false);
        $description .= $OUTPUT->render($guestlogincorenote);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_YES, $yesnooption);
        $tab->add($setting);

        // Setting: Guest login intro.
        $name = 'theme_boost_union/loginguestshowintro';
        $title = get_string('loginguestshowintrosetting', 'theme_boost_union', null, true);
        $description = get_string(
            'loginguestshowintrosetting_desc',
            'theme_boost_union',
            get_string('loginguestintro', 'theme_boost_union'),
            true
        );
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginguestshowintro',
            'theme_boost_union/loginguestloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Guest login intro text.
        $name = 'theme_boost_union/loginguestintrotext';
        $title = get_string('loginguestintrotextsetting', 'theme_boost_union', null, true);
        $description = get_string(
            'loginguestintrotextsetting_desc',
            'theme_boost_union',
            get_string('loginguestintro', 'theme_boost_union'),
            true
        );
        $setting = new admin_setting_configtext($name, $title, $description, '', PARAM_TEXT);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginguestintrotext',
            'theme_boost_union/loginguestloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginguestintrotext',
            'theme_boost_union/loginguestshowintro',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Guest login label (visible when tab or accordion layout is enabled).
        $name = 'theme_boost_union/loginguestloginlabel';
        $title = get_string('loginguestloginlabelsetting', 'theme_boost_union', null, true);
        $description = get_string('loginguestloginlabelsetting_desc', 'theme_boost_union', null, true);
        $default = get_string('loginguestloginlabelsetting_default', 'theme_boost_union');
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginguestloginlabel',
            'theme_boost_union/loginlayout',
            'eq',
            'vertical'
        );
        $page->hide_if(
            'theme_boost_union/loginguestloginlabel',
            'theme_boost_union/loginguestloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Guest login instruction.
        $name = 'theme_boost_union/loginguestshowinstruction';
        $title = get_string('loginguestshowinstruction', 'theme_boost_union', null, true);
        $description = get_string('loginguestshowinstruction_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginguestshowinstruction',
            'theme_boost_union/loginguestloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Guest login instruction content.
        $name = 'theme_boost_union/loginguestinstructioncontent';
        $title = get_string('loginguestinstructioncontent', 'theme_boost_union', null, true);
        $description = get_string('loginguestinstructioncontent_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginguestinstructioncontent',
            'theme_boost_union/loginguestloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginguestinstructioncontent',
            'theme_boost_union/loginguestshowinstruction',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Guest login instruction position.
        $name = 'theme_boost_union/loginguestinstructionposition';
        $title = get_string('loginguestinstructionposition', 'theme_boost_union', null, true);
        $description = get_string('loginguestinstructionposition_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGININSTRUCTIONPOSITION_BETWEEN,
            $logininstructionpositionoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginguestinstructionposition',
            'theme_boost_union/loginguestloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginguestinstructionposition',
            'theme_boost_union/loginguestshowinstruction',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Guest login button color.
        $name = 'theme_boost_union/loginguestbuttoncolor';
        $title = get_string('loginguestbuttoncolorsetting', 'theme_boost_union', null, true);
        $description = get_string('loginguestbuttoncolorsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_BUTTONCOLOR_SECONDARYOUTLINE,
            $buttoncoloroptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginguestbuttoncolor',
            'theme_boost_union/loginguestloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Guest login button size.
        $name = 'theme_boost_union/loginguestbuttonsize';
        $title = get_string('loginguestbuttonsizesetting', 'theme_boost_union', null, true);
        $description = get_string('loginguestbuttonsizesetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_BUTTONSIZE_MEDIUM,
            $buttonsizeoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginguestbuttonsize',
            'theme_boost_union/loginguestloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Guest login divider type.
        $name = 'theme_boost_union/loginguestdividertype';
        $title = get_string('loginguestdividertypesetting', 'theme_boost_union', null, true);
        $description = get_string('loginguestdividertypesetting_desc', 'theme_boost_union', null, true);
        $description .= '<br>' . get_string('logindividertypefirstmethodnote', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_LINEWITHOR,
            $logindivideroptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/loginguestdividertype',
            'theme_boost_union/loginguestloginenable',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/loginguestdividertype',
            'theme_boost_union/loginlayout',
            'neq',
            'vertical'
        );

        // Heading: Side entrance login.
        $name = 'theme_boost_union/sideentranceloginheading';
        $title = get_string('sideentranceloginheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Enable side entrance login.
        $name = 'theme_boost_union/sideentranceloginenable';
        $title = get_string('sideentranceloginenablesetting', 'theme_boost_union', null, true);
        $localloginurl = new core\url('/theme/boost_union/locallogin.php');
        $sideentranceoptions = [
                THEME_BOOST_UNION_SETTING_SELECT_AUTO => get_string('auto', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SELECT_ALWAYS => get_string('always', 'theme_boost_union'),
        ];
        $description = get_string('sideentranceloginenablesetting_desc', 'theme_boost_union', ['url' => $localloginurl], true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_AUTO,
            $sideentranceoptions
        );
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Dashboard / My courses.
        $tab = new admin_settingpage(
            'theme_boost_union_look_dashboard',
            get_string('dashboardtab', 'theme_boost_union', null, true)
        );

        // Heading: Course overview block.
        $name = 'theme_boost_union/courseoverviewheading';
        $title = get_string('courseoverviewheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Prepare show course images options.
        $showcourseimagesoptions = [
                THEME_BOOST_UNION_SETTING_COURSEOVERVIEW_SHOWCOURSEIMAGES_CARD => get_string('card', 'block_myoverview'),
                THEME_BOOST_UNION_SETTING_COURSEOVERVIEW_SHOWCOURSEIMAGES_LIST => get_string('list', 'block_myoverview'),
                THEME_BOOST_UNION_SETTING_COURSEOVERVIEW_SHOWCOURSEIMAGES_SUMMARY => get_string('summary', 'block_myoverview'),
        ];
        // Setting: Show course images.
        $name = 'theme_boost_union/courseoverviewshowcourseimages';
        $title = get_string('courseoverviewshowcourseimagessetting', 'theme_boost_union', null, true);
        $description = get_string('courseoverviewshowcourseimagessetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configmulticheckbox(
            $name,
            $title,
            $description,
            array_fill_keys(array_keys($showcourseimagesoptions), 1),
            $showcourseimagesoptions
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Show course progress.
        $name = 'theme_boost_union/courseoverviewshowcourseprogress';
        $title = get_string('courseoverviewshowprogresssetting', 'theme_boost_union', null, true);
        $description = get_string('courseoverviewshowprogresssetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_YES, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: Course overview images.
        $name = 'theme_boost_union/courseoverviewimageheading';
        $title = get_string('courseoverviewimageheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Course overview image source.
        $name = 'theme_boost_union/courseoverviewimagesource';
        $title = get_string('courseoverviewimagesourcesetting', 'theme_boost_union', null, true);
        $description = get_string('courseoverviewimagesourcesetting_desc', 'theme_boost_union', null, true);
        $courseoverviewimagesourceoptions = [
                THEME_BOOST_UNION_SETTING_COURSEOVERVIEWIMAGESOURCE_COURSEPLUSPATTERN =>
                        get_string('courseoverviewimagesource_coursepluspattern', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_COURSEOVERVIEWIMAGESOURCE_COURSEPLUSFALLBACK =>
                        get_string('courseoverviewimagesource_courseplusfallback', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COURSEOVERVIEWIMAGESOURCE_COURSEPLUSPATTERN,
            $courseoverviewimagesourceoptions
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Course overview fallback image.
        $name = 'theme_boost_union/courseoverviewimagefallback';
        $title = get_string('courseoverviewimagefallback', 'theme_boost_union', null, true);
        $description = get_string('courseoverviewimagefallback_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configstoredfile(
            $name,
            $title,
            $description,
            'courseoverviewimagefallback',
            0,
            ['maxfiles' => 1, 'accepted_types' => ['web_image']]
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseoverviewimagefallback',
            'theme_boost_union/courseoverviewimagesource',
            'neq',
            THEME_BOOST_UNION_SETTING_COURSEOVERVIEWIMAGESOURCE_COURSEPLUSFALLBACK
        );

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Category index / site home.
        $tab = new admin_settingpage(
            'theme_boost_union_look_categoryindex',
            get_string('categoryindextab', 'theme_boost_union', null, true)
        );

        // Heading: Course listing.
        $name = 'theme_boost_union/courselistingheading';
        $title = get_string('courselistingheading', 'theme_boost_union', null, true);
        $description = '';
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // Setting: Course listing presentation.
        $name = 'theme_boost_union/courselistingpresentation';
        $title = get_string('courselistingpresentation', 'theme_boost_union');
        $coursesperpageurl = new core\url('/admin/search.php', ['query' => 'coursesperpage']);
        $coursesummariesurl = new core\url('/admin/search.php', ['query' => 'courseswithsummarieslimit']);
        $description = get_string('courselistingpresentation_desc', 'theme_boost_union') . '<br />' .
                get_string(
                    'courselistingpresentation_note',
                    'theme_boost_union',
                    ['url1' => $coursesperpageurl, 'url2' => $coursesummariesurl]
                );
        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Check if the recommendation class exists.
            if (class_exists('\\local_boost_union_mwp\\recommendation\\check\\mwpcourselisting')) {
                // Amend the recommendation.
                $description .= recommendation_manager::render_recommendation_notification('mwpcourselisting');
            }
        }
        $courselistingpresentationoptions = [
                THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE =>
                        get_string('courselistingpresentation_nochange', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_COURSELISTPRES_CARDS =>
                        get_string('courselistingpresentation_cards', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_COURSELISTPRES_LIST =>
                        get_string('courselistingpresentation_list', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE,
            $courselistingpresentationoptions
        );
        $tab->add($setting);

        // Setting: Course cards column count.
        $name = 'theme_boost_union/coursecardscolumncount';
        $title = get_string('coursecardscolumncount', 'theme_boost_union');
        $description = get_string('coursecardscolumncount_desc', 'theme_boost_union');
        $coursecardscolumncountoptions = [1 => 1, 2 => 2, 3 => 3];
        $setting = new admin_setting_configselect($name, $title, $description, 3, $coursecardscolumncountoptions);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/coursecardscolumncount',
            'theme_boost_union/courselistingpresentation',
            'neq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_CARDS
        );

        // Setting: Show course image in the course listing.
        $name = 'theme_boost_union/courselistinghowimage';
        $title = get_string('courselistinghowimage', 'theme_boost_union');
        $description = get_string('courselistinghowimage_desc', 'theme_boost_union');
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_YES, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courselistinghowimage',
            'theme_boost_union/courselistingpresentation',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
        );

        // Setting: Show course contacts in the course listing.
        $name = 'theme_boost_union/courselistingshowcontacts';
        $title = get_string('courselistingshowcontacts', 'theme_boost_union');
        $description = get_string('courselistingshowcontacts_desc', 'theme_boost_union');
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courselistingshowcontacts',
            'theme_boost_union/courselistingpresentation',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
        );
        $page->hide_if(
            'theme_boost_union/courselistingshowcontacts',
            'theme_boost_union/courselistinghowimage',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Show course shortname in the course listing.
        $name = 'theme_boost_union/courselistinghowshortname';
        $title = get_string('courselistinghowshortname', 'theme_boost_union');
        $description = get_string('courselistinghowshortname_desc', 'theme_boost_union');
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courselistinghowshortname',
            'theme_boost_union/courselistingpresentation',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
        );

        // Setting: Show course category in the course listing.
        $name = 'theme_boost_union/courselistinghowcategory';
        $title = get_string('courselistinghowcategory', 'theme_boost_union');
        $description = get_string('courselistinghowcategory_desc', 'theme_boost_union');
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courselistinghowcategory',
            'theme_boost_union/courselistingpresentation',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
        );

        // Setting: Show course completion progress in the course listing.
        $name = 'theme_boost_union/courselistinghowprogress';
        $title = get_string('courselistinghowprogress', 'theme_boost_union');
        $description = get_string('courselistinghowprogress_desc', 'theme_boost_union');
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courselistinghowprogress',
            'theme_boost_union/courselistingpresentation',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
        );

        // Setting: Course completion progress style.
        $name = 'theme_boost_union/courselistingprogressstyle';
        $title = get_string('courseistingprogressstyle', 'theme_boost_union', null, true);
        $description = get_string('courseistingprogressstyle_desc', 'theme_boost_union', null, true);
        $courseprogressstyleoptions = [
                THEME_BOOST_UNION_SETTING_COURSEPROGRESSSTYLE_PERCENTAGE =>
                        get_string('courseistingprogressstyle_percentage', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_COURSEPROGRESSSTYLE_BAR =>
                        get_string('courseistingprogressstyle_bar', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COURSEPROGRESSSTYLE_PERCENTAGE,
            $courseprogressstyleoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courselistingprogressstyle',
            'theme_boost_union/courselistingpresentation',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
        );
        $page->hide_if(
            'theme_boost_union/courselistingprogressstyle',
            'theme_boost_union/courselistinghowprogress',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Show course enrolment icons in the course listing.
        $name = 'theme_boost_union/courselistinghowenrolicons';
        $title = get_string('courselistinghowenrolicons', 'theme_boost_union');
        $description = get_string('courselistinghowenrolicons_desc', 'theme_boost_union');
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_YES, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courselistinghowenrolicons',
            'theme_boost_union/courselistingpresentation',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
        );

        // Setting: Show course fields in the course listing.
        $name = 'theme_boost_union/courselistingshowfields';
        $title = get_string('courselistingshowfields', 'theme_boost_union');
        $description = get_string('courselistingshowfields_desc', 'theme_boost_union');
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courselistingshowfields',
            'theme_boost_union/courselistingpresentation',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
        );

        // Setting: Select course fields to be shown in the course listing.
        // If there are existing fields.
        if (count($coursefieldsoptionsarray) > 0) {
            // Build the setting.
            $name = 'theme_boost_union/courselistingselectfields';
            $title = get_string('courselistingselectfields', 'theme_boost_union', null, true);
            $description = get_string('courselistingselectfields_desc', 'theme_boost_union', null, true);
            $setting = new admin_setting_configmulticheckbox(
                $name,
                $title,
                $description,
                $coursefieldsoptionsdefault,
                $coursefieldsoptionsarray
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/courselistingselectfields',
                'theme_boost_union/courselistingpresentation',
                'eq',
                THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
            );
            $page->hide_if(
                'theme_boost_union/courselistingselectfields',
                'theme_boost_union/courselistingshowfields',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Otherwise.
        } else {
            // Build an empty setting.
            $customfieldurl = new \core\url('/course/customfield.php');
            $customfieldlink = ['url' => $customfieldurl->out(),
                    'linktitle' => get_string('course_customfield', 'admin', null, true),
            ];
            $name = 'theme_boost_union/courselistingselectfields';
            $title = get_string('courselistingselectfields', 'theme_boost_union', null, true);
            $description = get_string('courselistingselectfields_nofield', 'theme_boost_union', $customfieldlink, true);
            $setting = new admin_setting_configempty($name, $title, $description);
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/courselistingselectfields',
                'theme_boost_union/courselistingpresentation',
                'eq',
                THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
            );
            $page->hide_if(
                'theme_boost_union/courselistingselectfields',
                'theme_boost_union/courselistingshowfields',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
        }

        // Setting: Style course fields in the course listing.
        $name = 'theme_boost_union/courselistingstylefields';
        $title = get_string('courselistingstylefields', 'theme_boost_union');
        $description = get_string('courselistingstylefields_desc', 'theme_boost_union');
        $stylefieldsoptions = [
                THEME_BOOST_UNION_SETTING_SHOWAS_TEXT => get_string('showastext', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SHOWAS_BADGE => get_string('showasbadge', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SHOWAS_TEXT,
            $stylefieldsoptions
        );
        $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/courselistingstylefields',
                'theme_boost_union/courselistingpresentation',
                'eq',
                THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
            );
            $page->hide_if(
                'theme_boost_union/courselistingstylefields',
                'theme_boost_union/courselistingshowfields',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

        // Setting: Show goto button in the course listing.
        $name = 'theme_boost_union/courselistinghowgoto';
        $title = get_string('courselistinghowgoto', 'theme_boost_union');
        $description = get_string('courselistinghowgoto_desc', 'theme_boost_union');
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_YES, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courselistinghowgoto',
            'theme_boost_union/courselistingpresentation',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
        );

        // Setting: Show details popup in the course listing.
        $name = 'theme_boost_union/courselistinghowpopup';
        $title = get_string('courselistinghowpopup', 'theme_boost_union');
        $description = get_string('courselistinghowpopup_desc', 'theme_boost_union');
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_YES, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courselistinghowpopup',
            'theme_boost_union/courselistingpresentation',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE
        );

        // Heading: Category listing.
        $name = 'theme_boost_union/categorylistingheading';
        $title = get_string('categorylistingheading', 'theme_boost_union', null, true);
        $description = '';
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // Setting: Category listing presentation.
        $name = 'theme_boost_union/categorylistingpresentation';
        $title = get_string('categorylistingpresentation', 'theme_boost_union');
        $description = get_string('categorylistingpresentation_desc', 'theme_boost_union') . '<br />' .
                get_string('categorylistingpresentation_note', 'theme_boost_union');
        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Check if the recommendation class exists.
            if (class_exists('\\local_boost_union_mwp\\recommendation\\check\\mwpcategorylisting')) {
                // Amend the recommendation.
                $description .= recommendation_manager::render_recommendation_notification('mwpcategorylisting');
            }
        }
        $catlistingpresentationoptions = [
                THEME_BOOST_UNION_SETTING_CATLISTPRES_NOCHANGE =>
                        get_string('categorylistingpresentation_nochange', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_CATLISTPRES_BOXLIST =>
                        get_string('categorylistingpresentation_boxlist', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_CATLISTPRES_NOCHANGE,
            $catlistingpresentationoptions
        );
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Course.
        $tab = new admin_settingpage(
            'theme_boost_union_look_course',
            get_string('coursetab', 'theme_boost_union', null, true)
        );

        // Heading: Course header.
        $name = 'theme_boost_union/courseheaderheading';
        $title = get_string('courseheaderheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Show course specific overrides intro.
        $name = 'theme_boost_union/courseheaderoverride';
        $courseheaderoverride = new \core\output\notification(
            get_string(
                'courseoverride_desc',
                'theme_boost_union',
                ['capability' => 'theme/boost_union:overridecourseheaderincourse']
            ),
            \core\output\notification::NOTIFY_INFO,
            false
        );
        $courseheaderoverride->set_extra_classes(['alert-light']);
        $description = $OUTPUT->render($courseheaderoverride);
        $setting = new admin_setting_heading($name, '', $description);
        $tab->add($setting);

        // Setting: Display the course header.
        $name = 'theme_boost_union/courseheaderenabled';
        $title = get_string('courseheaderenabled', 'theme_boost_union', null, true);
        $description = get_string('courseheaderenabled_desc', 'theme_boost_union', null, true);
        $setting = new theme_boost_union\admin_setting_configselect_with_courseoverride(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $yesnooption,
            false
        );
        $setting->set_updatedcallback('theme_boost_union_purge_courseoverrides_cache');
        $tab->add($setting);

        // Setting: Course header layout.
        $name = 'theme_boost_union/courseheaderlayout';
        $title = get_string('courseheaderlayout', 'theme_boost_union', null, true);
        $description = get_string('courseheaderlayout_desc', 'theme_boost_union', null, true);
        $courseheaderlayoutoptions = coursesettings::get_courseheaderlayout_options();
        $setting = new theme_boost_union\admin_setting_configselect_with_courseoverride(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COURSEHEADERLAYOUT_HEADINGABOVE,
            $courseheaderlayoutoptions,
            false
        );
        $setting->set_updatedcallback('theme_boost_union_purge_courseoverrides_cache');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderlayout',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Course header image source.
        $name = 'theme_boost_union/courseheaderimagesource';
        $title = get_string('courseheaderimagesource', 'theme_boost_union', null, true);
        $description = get_string('courseheaderimagesource_desc', 'theme_boost_union', null, true) . '<br />' .
                get_string('nocourseoverride', 'theme_boost_union', null, true) . '<br /><br />' .
                get_string('courseheaderimagesource_explanation', 'theme_boost_union', null, true);
        $courseheaderimagesourceoptions = [
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_COURSEPLUSGLOBAL =>
                    get_string('courseheaderimagesource_courseplusglobal', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_COURSENOGLOBAL =>
                    get_string('courseheaderimagesource_coursenoglobal', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSGLOBAL =>
                    get_string('courseheaderimagesource_dedicatedplusfallback', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSCOURSEPLUSGLOBAL =>
                    get_string('courseheaderimagesource_dedicatedpluscourseplusfallback', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSCOURSENOGLOBAL =>
                    get_string('courseheaderimagesource_dedicatedpluscoursenofallback', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDNOGLOBAL =>
                    get_string('courseheaderimagesource_dedicatednofallback', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_GLOBAL =>
                    get_string('courseheaderimagesource_global', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_GLOBAL,
            $courseheaderimagesourceoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderimagesource',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Global course header image.
        $name = 'theme_boost_union/courseheaderimageglobal';
        $title = get_string('courseheaderimageglobal', 'theme_boost_union', null, true);
        $description = get_string('courseheaderimageglobal_desc', 'theme_boost_union', null, true) . '<br />' .
                get_string('nocourseoverride', 'theme_boost_union', null, true);
        $setting = new admin_setting_configstoredfile(
            $name,
            $title,
            $description,
            'courseheaderimageglobal',
            0,
            ['maxfiles' => 1, 'accepted_types' => 'web_image']
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderimageglobal',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/courseheaderimageglobal',
            'theme_boost_union/courseheaderimagesource',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_COURSENOGLOBAL
        );
        $page->hide_if(
            'theme_boost_union/courseheaderimageglobal',
            'theme_boost_union/courseheaderimagesource',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDNOGLOBAL
        );
        $page->hide_if(
            'theme_boost_union/courseheaderimageglobal',
            'theme_boost_union/courseheaderimagesource',
            'eq',
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSCOURSENOGLOBAL
        );

        // Setting: Course header image requirement.
        $name = 'theme_boost_union/courseheaderimagerequirement';
        $title = get_string('courseheaderimagerequirement', 'theme_boost_union', null, true);
        $description = get_string('courseheaderimagerequirement_desc', 'theme_boost_union', null, true);
        $courseheaderimagerequirementoptions = [
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGEREQUIREMENT_STANDARDONLY =>
                    get_string('courseheaderimagerequirement_standardonly', 'theme_boost_union'),
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGEREQUIREMENT_ENHANCEDWITHOUTIMAGE =>
                    get_string('courseheaderimagerequirement_enhancedwithoutimage', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGEREQUIREMENT_STANDARDONLY,
            $courseheaderimagerequirementoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderimagerequirement',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Adopt course image as course header image.
        $name = 'theme_boost_union/courseheaderimageadoptcourseimage';
        $title = get_string('courseheaderimageadoptcourseimage', 'theme_boost_union', null, true);
        $description = get_string('courseheaderimageadoptcourseimage_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $yesnooption
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderimageadoptcourseimage',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        // This setting only makes sense if the course header image source shows a dedicated course header image, which is the
        // case for all source options except those which do not offer a dedicated course header image field in the course.
        $page->hide_if(
            'theme_boost_union/courseheaderimageadoptcourseimage',
            'theme_boost_union/courseheaderimagesource',
            'in',
            implode('|', [
                THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_COURSEPLUSGLOBAL,
                THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_COURSENOGLOBAL,
                THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_GLOBAL,
            ])
        );

        // Setting: Course header height.
        $name = 'theme_boost_union/courseheaderheight';
        $title = get_string('courseheaderheight', 'theme_boost_union', null, true);
        $description = get_string('courseheaderheight_desc', 'theme_boost_union', null, true);
        $courseheaderheightoptions = coursesettings::get_courseheaderheight_options();
        $setting = new theme_boost_union\admin_setting_configselect_with_courseoverride(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_HEIGHT_150PX,
            $courseheaderheightoptions,
            false
        );
        $setting->set_updatedcallback('theme_boost_union_purge_courseoverrides_cache');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderheight',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Course header canvas border.
        $name = 'theme_boost_union/courseheadercanvasborder';
        $title = get_string('courseheadercanvasborder', 'theme_boost_union', null, true);
        $description = get_string('courseheadercanvasborder_desc', 'theme_boost_union', null, true);
        $courseheadercanvasborderoptions = coursesettings::get_courseheadercanvasborder_options();
        $setting = new theme_boost_union\admin_setting_configselect_with_courseoverride(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBORDER_NONE,
            $courseheadercanvasborderoptions,
            false
        );
        $setting->set_updatedcallback('theme_boost_union_purge_courseoverrides_cache');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheadercanvasborder',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Course header canvas background.
        $name = 'theme_boost_union/courseheadercanvasbackground';
        $title = get_string('courseheadercanvasbackground', 'theme_boost_union', null, true);
        $description = get_string('courseheadercanvasbackground_desc', 'theme_boost_union', null, true);
        $courseheadercanvasbackgroundoptions = coursesettings::get_courseheadercanvasbackground_options();
        $setting = new theme_boost_union\admin_setting_configselect_with_courseoverride(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_TRANSPARENT,
            $courseheadercanvasbackgroundoptions,
            false
        );
        $setting->set_updatedcallback('theme_boost_union_purge_courseoverrides_cache');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheadercanvasbackground',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Course header text on image style.
        $name = 'theme_boost_union/courseheadertextonimagestyle';
        $title = get_string('courseheadertextonimagestyle', 'theme_boost_union', null, true);
        $description = get_string('courseheadertextonimagestyle_desc', 'theme_boost_union', null, true);
        $courseheadertextonimagestyleoptions = coursesettings::get_courseheadertextonimagestyle_options();
        $setting = new theme_boost_union\admin_setting_configselect_with_courseoverride(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_LIGHT,
            $courseheadertextonimagestyleoptions,
            false
        );
        $setting->set_updatedcallback('theme_boost_union_purge_courseoverrides_cache');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheadertextonimagestyle',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Course header image position.
        $name = 'theme_boost_union/courseheaderimageposition';
        $title = get_string('courseheaderimageposition', 'theme_boost_union', null, true);
        $description = get_string('courseheaderimageposition_desc', 'theme_boost_union', null, true);
        $courseheaderimagepositionoptions = coursesettings::get_courseheaderimageposition_options();
        $setting = new theme_boost_union\admin_setting_configselect_with_courseoverride(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_CENTER,
            $courseheaderimagepositionoptions,
            false
        );
        $setting->set_updatedcallback('theme_boost_union_purge_courseoverrides_cache');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderimageposition',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Show course contacts in the course header.
        $name = 'theme_boost_union/courseheadershowcontacts';
        $title = get_string('courseheadershowcontacts', 'theme_boost_union', null, true);
        $description = get_string('courseheadershowcontacts_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheadershowcontacts',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Show course shortname in the course header.
        $name = 'theme_boost_union/courseheadershowshortname';
        $title = get_string('courseheadershowshortname', 'theme_boost_union', null, true);
        $description = get_string('courseheadershowshortname_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheadershowshortname',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Show course category in the course header.
        $name = 'theme_boost_union/courseheadershowcategory';
        $title = get_string('courseheadershowcategory', 'theme_boost_union', null, true);
        $description = get_string('courseheadershowcategory_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheadershowcategory',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Show course completion progress in the course header.
        $name = 'theme_boost_union/courseheadershowprogress';
        $title = get_string('courseheadershowprogress', 'theme_boost_union', null, true);
        $description = get_string('courseheadershowprogress_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheadershowprogress',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Course completion progress style.
        $name = 'theme_boost_union/courseheaderprogressstyle';
        $title = get_string('courseheaderprogressstyle', 'theme_boost_union', null, true);
        $description = get_string('courseheaderprogressstyle_desc', 'theme_boost_union', null, true);
        $courseprogressstyleoptions = [
                THEME_BOOST_UNION_SETTING_COURSEPROGRESSSTYLE_PERCENTAGE =>
                        get_string('courseistingprogressstyle_percentage', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_COURSEPROGRESSSTYLE_BAR =>
                        get_string('courseistingprogressstyle_bar', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COURSEPROGRESSSTYLE_PERCENTAGE,
            $courseprogressstyleoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderprogressstyle',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );
        $page->hide_if(
            'theme_boost_union/courseheaderprogressstyle',
            'theme_boost_union/courseheadershowprogress',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Show course fields in the course header.
        $name = 'theme_boost_union/courseheadershowfields';
        $title = get_string('courseheadershowfields', 'theme_boost_union', null, true);
        $description = get_string('courseheadershowfields_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheadershowfields',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Select course fields to be shown in the course header.
        // If there are existing fields.
        if (count($coursefieldsoptionsarray) > 0) {
            // Build the setting.
            $name = 'theme_boost_union/courseheaderselectfields';
            $title = get_string('courseheaderselectfields', 'theme_boost_union', null, true);
            $description = get_string('courseheaderselectfields_desc', 'theme_boost_union', null, true);
            $setting = new admin_setting_configmulticheckbox(
                $name,
                $title,
                $description,
                $coursefieldsoptionsdefault,
                $coursefieldsoptionsarray
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/courseheaderselectfields',
                'theme_boost_union/courseheaderenabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
            $page->hide_if(
                'theme_boost_union/courseheaderselectfields',
                'theme_boost_union/courseheadershowfields',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Otherwise.
        } else {
            // Build an empty setting.
            $customfieldurl = new \core\url('/course/customfield.php');
            $customfieldlink = ['url' => $customfieldurl->out(),
                    'linktitle' => get_string('course_customfield', 'admin', null, true),
            ];
            $name = 'theme_boost_union/courseheaderselectfields';
            $title = get_string('courseheaderselectfields', 'theme_boost_union', null, true);
            $description = get_string('courseheaderselectfields_nofield', 'theme_boost_union', $customfieldlink, true);
            $setting = new admin_setting_configempty($name, $title, $description);
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/courseheaderselectfields',
                'theme_boost_union/courseheaderenabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
            $page->hide_if(
                'theme_boost_union/courseheaderselectfields',
                'theme_boost_union/courseheadershowfields',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
        }

        // Setting: Style course fields in the course header.
        $name = 'theme_boost_union/courseheaderstylefields';
        $title = get_string('courseheaderstylefields', 'theme_boost_union');
        $description = get_string('courseheaderstylefields_desc', 'theme_boost_union');
        $stylefieldsoptions = [
                THEME_BOOST_UNION_SETTING_SHOWAS_TEXT => get_string('showastext', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SHOWAS_BADGE => get_string('showasbadge', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SHOWAS_TEXT,
            $stylefieldsoptions
        );
        $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/courseheaderstylefields',
                'theme_boost_union/courseheaderenabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
            $page->hide_if(
                'theme_boost_union/courseheaderstylefields',
                'theme_boost_union/courseheadershowfields',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

        // Setting: Show details popup in the course header.
        $name = 'theme_boost_union/courseheadershowpopup';
        $title = get_string('courseheadershowpopup', 'theme_boost_union', null, true);
        $description = get_string('courseheadershowpopup_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheadershowpopup',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Show edit icon in the course header.
        $name = 'theme_boost_union/courseheadershowediticon';
        $title = get_string('courseheadershowediticon', 'theme_boost_union', null, true);
        $description = get_string('courseheadershowediticon_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheadershowediticon',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Course header layouts exclusion list.
        $name = 'theme_boost_union/courseheaderlayoutexclusionlist';
        $title = get_string('courseheaderlayoutexclusionlist', 'theme_boost_union', null, true);
        $description = get_string('courseheaderlayoutexclusionlist_desc', 'theme_boost_union', null, true);
        $courseheaderlayoutoptions = coursesettings::get_courseheaderlayout_options();
        $setting = new admin_setting_configmulticheckbox($name, $title, $description, [], $courseheaderlayoutoptions);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderlayoutexclusionlist',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Prepare course format exclusion list options.
        $courseformatoptions = [];
        $formatplugins = core_plugin_manager::instance()->get_plugins_of_type('format');
        foreach ($formatplugins as $plugin) {
            if ($plugin->is_enabled()) {
                $courseformatoptions[$plugin->name] = get_string('pluginname', 'format_' . $plugin->name);
            }
        }

        // Setting: Course header format exclusion list.
        $name = 'theme_boost_union/courseheaderformatexclusionlist';
        $title = get_string('courseheaderformatexclusionlist', 'theme_boost_union', null, true);
        $description = get_string('courseheaderformatexclusionlist_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configmulticheckbox($name, $title, $description, [], $courseformatoptions);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderformatexclusionlist',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Transfer course header settings during course import.
        $name = 'theme_boost_union/courseheaderimporttransfer';
        $title = get_string('courseheaderimporttransfer', 'theme_boost_union', null, true);
        $description = get_string('courseheaderimporttransfer_desc', 'theme_boost_union', null, true);
        $importtransferoptions = [
                THEME_BOOST_UNION_SETTING_SELECT_NEVER => get_string('never', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SELECT_ALWAYS => get_string('always', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SELECT_BYCAPABILITY => get_string('bycapability', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NEVER,
            $importtransferoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseheaderimporttransfer',
            'theme_boost_union/courseheaderenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Heading: Breadcrumbs.
        $name = 'theme_boost_union/breadcrumbsheading';
        $title = get_string('breadcrumbsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Display the category breadcrumb in the course header.
        $categorybreadcrumbsoptions = [
            // Don't use string lazy loading (= false) because the string will be directly used and would produce a
            // PHP warning otherwise.
            THEME_BOOST_UNION_SETTING_SELECT_YES => get_string('yes'),
            THEME_BOOST_UNION_SETTING_SELECT_NO => get_string('no'),
        ];
        $name = 'theme_boost_union/categorybreadcrumbs';
        $title = get_string('categorybreadcrumbs', 'theme_boost_union', null, true);
        $description = get_string('categorybreadcrumbs_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $categorybreadcrumbsoptions
        );
        $tab->add($setting);

        // Heading: Course index.
        $name = 'theme_boost_union/courseindexheading';
        $title = get_string('courseindexheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Display activity type icons in course index.
        $name = 'theme_boost_union/courseindexmodiconenabled';
        $title = get_string('courseindexmodiconenabled', 'theme_boost_union', null, true);
        $description = get_string('courseindexmodiconenabled_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Setting:  Position of activity completion indication.
        $name = 'theme_boost_union/courseindexcompletioninfoposition';
        $title = get_string('courseindexcompletioninfoposition', 'theme_boost_union', null, true);
        $description = get_string('courseindexcompletioninfoposition_desc', 'theme_boost_union', null, true);
        $courseindexcompletioninfopositionoptions = [
                THEME_BOOST_UNION_SETTING_COMPLETIONINFOPOSITION_ENDOFLINE =>
                        get_string('courseindexcompletioninfopositionendofline', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_COMPLETIONINFOPOSITION_STARTOFLINE =>
                        get_string('courseindexcompletioninfopositionstartofline', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_COMPLETIONINFOPOSITION_ICONCOLOR =>
                        get_string('courseindexcompletioninfopositioniconcolor', 'theme_boost_union'), ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_COMPLETIONINFOPOSITION_ENDOFLINE,
            $courseindexcompletioninfopositionoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/courseindexcompletioninfoposition',
            'theme_boost_union/courseindexmodiconenabled',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Add tab to settings page.
        $page->add($tab);


        // Tab: E-Mail branding.
        $tab = new admin_settingpage(
            'theme_boost_union_look_emailbranding',
            get_string('emailbrandingtab', 'theme_boost_union', null, true)
        );

        // Heading: E-Mail branding introduction.
        $name = 'theme_boost_union/emailbrandingintroheading';
        $title = get_string('emailbrandingintroheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Create E-Mail branding introduction note.
        $name = 'theme_boost_union/emailbrandingintronote';
        $title = '';
        $description = '<div class="alert alert-info" role="alert">' .
                get_string('emailbrandingintronote', 'theme_boost_union', null, true) . '</div>';
        $setting = new admin_setting_description($name, $title, $description);
        $tab->add($setting);

        // Create E-Mail branding instruction.
        $name = 'theme_boost_union/emailbrandinginstruction';
        $title = '';
        $description = '<h4>' . get_string('emailbrandinginstruction', 'theme_boost_union', null, true) . '</h4>';
        $description .= '<p>' . get_string('emailbrandinginstruction0', 'theme_boost_union', null, true) . '</p>';
        $emailbrandinginstructionli1url = new core\url('/admin/tool/customlang/index.php', ['lng' => $CFG->lang]);
        $description .= '<ul><li>' . get_string(
            'emailbrandinginstructionli1',
            'theme_boost_union',
            ['url' => $emailbrandinginstructionli1url->out(), 'lang' => $CFG->lang],
            true
        ) . '</li>';
        $description .= '<li>' . get_string('emailbrandinginstructionli2', 'theme_boost_union', null, true) . '</li>';
        $description .= '<ul><li>' . get_string('emailbrandinginstructionli2li1', 'theme_boost_union', null, true) . '</li>';
        $description .= '<li>' . get_string('emailbrandinginstructionli2li2', 'theme_boost_union', null, true) . '</li>';
        $description .= '<li>' . get_string('emailbrandinginstructionli2li3', 'theme_boost_union', null, true) . '</li>';
        $description .= '<li>' . get_string('emailbrandinginstructionli2li4', 'theme_boost_union', null, true) . '</li></ul>';
        $description .= '<li>' . get_string('emailbrandinginstructionli3', 'theme_boost_union', null, true) . '</li>';
        $description .= '<li>' . get_string('emailbrandinginstructionli4', 'theme_boost_union', null, true) . '</li></ul>';
        $description .= '<h4>' . get_string('emailbrandingpitfalls', 'theme_boost_union', null, true) . '</h4>';
        $description .= '<p>' . get_string('emailbrandingpitfalls0', 'theme_boost_union', null, true) . '</p>';
        $description .= '<ul><li>' . get_string('emailbrandingpitfallsli1', 'theme_boost_union', null, true) . '</li>';
        $description .= '<li>' . get_string('emailbrandingpitfallsli2', 'theme_boost_union', null, true) . '</li>';
        $description .= '<li>' . get_string('emailbrandingpitfallsli3', 'theme_boost_union', null, true) . '</li>';
        $description .= '<li>' . get_string('emailbrandingpitfallsli4', 'theme_boost_union', null, true) . '</li>';
        $description .= '<li>' . get_string('emailbrandingpitfallsli5', 'theme_boost_union', null, true) . '</li>';
        $description .= '<li>' . get_string('emailbrandingpitfallsli6', 'theme_boost_union', null, true) . '</li></ul>';
        $setting = new admin_setting_description($name, $title, $description);
        $tab->add($setting);

        // Heading: HTML E-Mails.
        $name = 'theme_boost_union/emailbrandinghtmlheading';
        $title = get_string('emailbrandinghtmlheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Get HTML E-Mail preview.
        $htmlpreview = settings::get_emailbrandinghtmlpreview();

        // If the HTML E-Mails are customized.
        if ($htmlpreview != null) {
            // Create HTML E-Mail intro.
            $name = 'theme_boost_union/emailbrandinghtmlintro';
            $title = '';
            $description = '<div class="alert alert-info" role="alert">' .
                    get_string('emailbrandinghtmlintro', 'theme_boost_union', null, true) . '</div>';
            $setting = new admin_setting_description($name, $title, $description);
            $tab->add($setting);

            // Create HTML E-Mail preview.
            $name = 'theme_boost_union/emailbrandinghtmlpreview';
            $title = '';
            $description = $htmlpreview;
            $setting = new admin_setting_description($name, $title, $description);
            $tab->add($setting);

            // Otherwise.
        } else {
            // Create HTML E-Mail intro.
            $name = 'theme_boost_union/emailbrandinghtmlnopreview';
            $title = '';
            $description = '<div class="alert alert-info" role="alert">' .
                    get_string('emailbrandinghtmlnopreview', 'theme_boost_union', null, true) . '</div>';
            $setting = new admin_setting_description($name, $title, $description);
            $tab->add($setting);
        }

        // Heading: Plaintext E-Mails.
        $name = 'theme_boost_union/emailbrandingtextheading';
        $title = get_string('emailbrandingtextheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Get Plaintext E-Mail preview.
        $textpreview = settings::get_emailbrandingtextpreview();

        // If the Plaintext E-Mails are customized.
        if ($textpreview != null) {
            // Create Plaintext E-Mail intro.
            $name = 'theme_boost_union/emailbrandingtextintro';
            $title = '';
            $description = '<div class="alert alert-info" role="alert">' .
                    get_string('emailbrandingtextintro', 'theme_boost_union', null, true) . '</div>';
            $setting = new admin_setting_description($name, $title, $description);
            $tab->add($setting);

            // Create Plaintext E-Mail preview.
            $name = 'theme_boost_union/emailbrandingtextpreview';
            $title = '';
            $description = $textpreview;
            $setting = new admin_setting_description($name, $title, $description);
            $tab->add($setting);

            // Otherwise.
        } else {
            // Create Plaintext E-Mail intro.
            $name = 'theme_boost_union/emailbrandingtextnopreview';
            $title = '';
            $description = '<div class="alert alert-info" role="alert">' .
                    get_string('emailbrandingtextnopreview', 'theme_boost_union', null, true) . '</div>';
            $setting = new admin_setting_description($name, $title, $description);
            $tab->add($setting);
        }

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Resources.
        $tab = new admin_settingpage(
            'theme_boost_union_look_resources',
            get_string('resourcestab', 'theme_boost_union', null, true)
        );

        // Heading: Additional resources.
        $name = 'theme_boost_union/additionalresourcesheading';
        $title = get_string('additionalresourcesheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Additional resources.
        $name = 'theme_boost_union/additionalresources';
        $title = get_string('additionalresourcessetting', 'theme_boost_union', null, true);
        $description = get_string('additionalresourcessetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configstoredfile(
            $name,
            $title,
            $description,
            'additionalresources',
            0,
            ['maxfiles' => -1]
        );
        $tab->add($setting);

        // Information: Additional resources list.
        // If there is at least one file uploaded.
        if (!empty(get_config('theme_boost_union', 'additionalresources'))) {
            // Prepare the widget.
            $name = 'theme_boost_union/additionalresourceslist';
            $title = get_string('additionalresourceslistsetting', 'theme_boost_union', null, true);
            $description = get_string('additionalresourceslistsetting_desc', 'theme_boost_union', null, true) . '<br /><br />' .
                    get_string('resourcescachecontrolnote', 'theme_boost_union', null, true);

            // Append the file list to the description.
            $templatecontext = ['files' => settings::get_additionalresources_templatecontext()];
            $description .= $OUTPUT->render_from_template(
                'theme_boost_union/settings-additionalresources-filelist',
                $templatecontext
            );

            // Finish the widget.
            $setting = new admin_setting_description($name, $title, $description);
            $tab->add($setting);
        }

        // Heading: Custom fonts.
        $name = 'theme_boost_union/customfontsheading';
        $title = get_string('customfontsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Register the webfonts file types for filtering the uploads in the subsequent admin settings.
        // This function call may return false. In this case, the filetypes were not registered and we
        // can't restrict the filetypes in the subsequent admin settings unfortunately.
        $registerfontsresult = settings::register_webfonts_filetypes();

        // Setting: Custom fonts.
        $name = 'theme_boost_union/customfonts';
        $title = get_string('customfontssetting', 'theme_boost_union', null, true);
        $description = get_string('customfontssetting_desc', 'theme_boost_union', null, true);
        if ($registerfontsresult == true) {
            $setting = new admin_setting_configstoredfile(
                $name,
                $title,
                $description,
                'customfonts',
                0,
                ['maxfiles' => -1, 'accepted_types' => settings::get_webfonts_extensions()]
            );
        } else {
            $setting = new admin_setting_configstoredfile(
                $name,
                $title,
                $description,
                'customfonts',
                0,
                ['maxfiles' => -1]
            );
        }
        $tab->add($setting);

        // Information: Custom fonts list.
        // If there is at least one file uploaded.
        if (!empty(get_config('theme_boost_union', 'customfonts'))) {
            // Prepare the widget.
            $name = 'theme_boost_union/customfontslist';
            $title = get_string('customfontslistsetting', 'theme_boost_union', null, true);
            $description = get_string('customfontslistsetting_desc', 'theme_boost_union', null, true);

            // Append the file list to the description.
            $templatecontext = ['files' => settings::get_customfonts_templatecontext()];
            $description .= $OUTPUT->render_from_template('theme_boost_union/settings-customfonts-filelist', $templatecontext);

            // Finish the widget.
            $setting = new admin_setting_description($name, $title, $description);
            $tab->add($setting);
        }

        // Add tab to settings page.
        $page->add($tab);


        // Tab: H5P.
        $tab = new admin_settingpage(
            'theme_boost_union_look_h5p',
            get_string('h5ptab', 'theme_boost_union', null, true)
        );

        // Heading: Raw CSS for H5P.
        $name = 'theme_boost_union/cssh5pheading';
        $title = get_string('cssh5pheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Raw CSS for H5P.
        $name = 'theme_boost_union/cssh5p';
        $title = get_string('cssh5psetting', 'theme_boost_union', null, true);
        $description = get_string('cssh5psetting_desc', 'theme_boost_union', null, true);
        $default = '';
        $setting = new admin_setting_scsscode($name, $title, $description, $default, PARAM_RAW);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: Content bank width.
        $name = 'theme_boost_union/contentwidthheading';
        $title = get_string('contentwidthheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: H5P content bank max width.
        $name = 'theme_boost_union/h5pcontentmaxwidth';
        $title = get_string('h5pcontentmaxwidthsetting', 'theme_boost_union', null, true);
        $description = get_string('h5pcontentmaxwidthsetting_desc', 'theme_boost_union', null, true);
        $default = '960px';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $widthregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Mobile.
        $tab = new admin_settingpage(
            'theme_boost_union_look_mobile',
            get_string('mobiletab', 'theme_boost_union', null, true)
        );

        // Heading: Mobile app.
        $name = 'theme_boost_union/mobileappheading';
        $title = get_string('mobileappheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Additional CSS for Mobile app.
        $name = 'theme_boost_union/mobilescss';
        $title = get_string('mobilecss', 'theme_boost_union', null, true);
        $description = get_string('mobilecss_desc', 'theme_boost_union', null, true);
        $mobilecssurl = new core\url('/admin/settings.php', ['section' => 'mobileappearance']);
        // If another Mobile App CSS URL is set already (in the $CFG->mobilecssurl setting), we add a warning to the description.
        if (
            isset($CFG->mobilecssurl) && !empty($CFG->mobilecssurl) &&
                strpos($CFG->mobilecssurl, '/boost_union/mobile/styles.php') == false
        ) {
            $mobilescssnotification = new \core\output\notification(
                get_string(
                    'mobilecss_overwrite',
                    'theme_boost_union',
                    ['url' => $mobilecssurl->out(), 'value' => $CFG->mobilecssurl]
                ) . ' ' .
                    get_string('mobilecss_donotchange', 'theme_boost_union'),
                \core\output\notification::NOTIFY_WARNING,
                false
            );
            $description .= $OUTPUT->render($mobilescssnotification);

            // Otherwise, we just add a note to the description.
        } else {
            $mobilescssnotification = new \core\output\notification(
                get_string(
                    'mobilecss_set',
                    'theme_boost_union',
                    ['url' => $mobilecssurl->out()]
                ) . ' ' .
                    get_string('mobilecss_donotchange', 'theme_boost_union'),
                \core\output\notification::NOTIFY_INFO,
                false
            );
            $description .= $OUTPUT->render($mobilescssnotification);
        }
        // Using admin_setting_scsscode is not 100% right here as this setting does not support SCSS.
        // However, is shouldn't harm if the CSS code is parsed by the setting.
        $setting = new admin_setting_scsscode($name, $title, $description, '', PARAM_RAW);
        $setting->set_updatedcallback([settings::class, 'set_mobilecss_url']);
        $tab->add($setting);

        // Heading: Mobile appearance.
        $name = 'theme_boost_union/mobileappearanceheading';
        $title = get_string('mobileappearanceheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Touch icon files for iOS.
        $name = 'theme_boost_union/touchiconfilesios';
        $title = get_string('touchiconfilesios', 'theme_boost_union', null, true);
        $touchiconsios = icons::get_touchicons_for_ios();
        $description = get_string('touchiconfilesios_desc', 'theme_boost_union', null, true) . '<br />';
        $description .= get_string('touchiconfilesios_recommended', 'theme_boost_union', null, true) . ' ';
        $description .= $touchiconsios['filenameprefix'] .
            '[' .
            implode(' | ', $touchiconsios['sizes']['recommended']) .
            ']-.[' .
            implode(' | ', $touchiconsios['filenamesuffixes']) .
            ']';
        $description .= '<br />';
        $description .= get_string('touchiconfilesios_optional', 'theme_boost_union', null, true) . ' ';
        $description .= $touchiconsios['filenameprefix'] .
            '[' .
            implode(' | ', $touchiconsios['sizes']['optional']) .
            ']-.[' .
            implode(' | ', $touchiconsios['filenamesuffixes']) .
            ']';
        $description .= '<br />';
        $description .= get_string('touchiconfilesios_example', 'theme_boost_union', null, true);
        $description .= '<br />';
        $description .= get_string('touchiconfilesios_note', 'theme_boost_union', null, true);
        // Use our enhanced implementation of admin_setting_configstoredfile to circumvent MDL-59082.
        // MDL-59082 was closed in Moodle core without a fix, so this implementation has to stay.
        $setting = new admin_setting_configstoredfilealwayscallback(
            $name,
            $title,
            $description,
            'touchiconsios',
            0,
            ['maxfiles' => -1, 'subdirs' => 0, 'accepted_types' => ['.jpg', '.png']]
        );
        $setting->set_updatedcallback('theme_boost_union_touchicons_for_ios_checkin');
        $tab->add($setting);

        // Information: Touch icon files for iOS list.
        // If there is at least one file uploaded.
        if (!empty(get_config('theme_boost_union', 'touchiconfilesios'))) {
            // Prepare the widget.
            $name = 'theme_boost_union/touchiconfilesioslist';
            $title = get_string('touchiconfilesioslist', 'theme_boost_union', null, true);
            $description = get_string('touchiconfilesioslist_desc', 'theme_boost_union', null, true);

            // Append the icon list to the description.
            $templatecontext = ['files' => icons::get_touchicons_for_ios_templatecontext()];
            $description .= $OUTPUT->render_from_template('theme_boost_union/settings-touchiconsios-filelist', $templatecontext);

            // Finish the widget.
            $setting = new admin_setting_description($name, $title, $description);
            $tab->add($setting);
        }

        // Add tab to settings page.
        $page->add($tab);

        // Add settings page to the admin settings category.
        $ADMIN->add('theme_boost_union', $page);


        // Create Feel settings page with tabs and tertiary navigation
        // (and allow users with the theme/boost_union:configure capability to access it).
        $page = new admin_settingspage_tabs_with_tertiary(
            'theme_boost_union_feel',
            get_string('configtitlefeel', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );


        // Tab: Navigation.
        $tab = new admin_settingpage(
            'theme_boost_union_feel_navigation',
            get_string('navigationtab', 'theme_boost_union', null, true)
        );

        // Heading: Primary navigation.
        $name = 'theme_boost_union/primarynavigationheading';
        $title = get_string('primarynavigationheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Prepare hide nodes options.
        $hidenodesoptions = [
            THEME_BOOST_UNION_SETTING_HIDENODESPRIMARYNAVIGATION_HOME => get_string('home'),
            THEME_BOOST_UNION_SETTING_HIDENODESPRIMARYNAVIGATION_MYHOME => get_string('myhome'),
            THEME_BOOST_UNION_SETTING_HIDENODESPRIMARYNAVIGATION_MYCOURSES => get_string('mycourses'),
            THEME_BOOST_UNION_SETTING_HIDENODESPRIMARYNAVIGATION_SITEADMIN => get_string('administrationsite'),
            THEME_BOOST_UNION_SETTING_HIDENODESPRIMARYNAVIGATION_CALENDAR => get_string('calendar', 'calendar') .
                    ' (' . get_string('hidenodesprimarynavigationonlyguest', 'theme_boost_union') . ')',
        ];

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Call the BU MWP class method only if the class and method exist.
            if (
                class_exists('\\local_boost_union_mwp\\local\\settings') &&
                    method_exists('\\local_boost_union_mwp\\local\\settings', 'postprocess_hidenodesoptions')
            ) {
                // Post-process the options.
                $hidenodesoptions = \local_boost_union_mwp\local\settings::postprocess_hidenodesoptions(
                    $hidenodesoptions
                );
            }
        }

        // Setting: Hide nodes in primary navigation.
        $name = 'theme_boost_union/hidenodesprimarynavigation';
        $title = get_string('hidenodesprimarynavigationsetting', 'theme_boost_union', null, true);
        $smartmenuurl = new core\url('/theme/boost_union/smartmenus/menus.php');
        $description = get_string(
            'hidenodesprimarynavigationsetting_desc',
            'theme_boost_union',
            ['url' => $smartmenuurl],
            true
        );
        $setting = new admin_setting_configmulticheckbox($name, $title, $description, [], $hidenodesoptions);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Alternative logo link URL.
        $name = 'theme_boost_union/alternativelogolinkurl';
        $title = get_string('alternativelogolinkurlsetting', 'theme_boost_union', null, true);
        $description = get_string('alternativelogolinkurlsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configtext($name, $title, $description, '', PARAM_URL);
        $tab->add($setting);

        // Heading: User menu.
        $name = 'theme_boost_union/usermenuheading';
        $title = get_string('usermenuheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Show full name in the user menu.
        $name = 'theme_boost_union/showfullnameinusermenu';
        $title = get_string('showfullnameinusermenussetting', 'theme_boost_union', null, true);
        $description = get_string('showfullnameinusermenussetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Setting: Add preferred language link to language menu.
        $name = 'theme_boost_union/addpreferredlang';
        $title = get_string('addpreferredlangsetting', 'theme_boost_union', null, true);
        $langmenuurl = new core\url('/admin/search.php', ['query' => 'langmenu']);
        $langtoolurl = new core\url('/admin/tool/langimport/index.php');
        $langlisturl = new core\url('/admin/search.php', ['query' => 'langlist']);
        $description = get_string(
            'addpreferredlangsetting_desc',
            'theme_boost_union',
            ['url1' => $langmenuurl, 'url2' => $langtoolurl, 'url3' => $langlisturl],
            true
        );
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Heading: Navbar.
        $name = 'theme_boost_union/navbarheading';
        $title = get_string('navbarheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Display login link as button.
        $name = 'theme_boost_union/loginlinkbuttonenabled';
        $title = get_string('loginlinkbuttonenabled', 'theme_boost_union', null, true);
        $description = get_string('loginlinkbuttonenabled_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Setting: Show starred courses popover in the navbar.
        $name = 'theme_boost_union/shownavbarstarredcourses';
        $title = get_string('shownavbarstarredcoursessetting', 'theme_boost_union', null, true);
        $description = get_string('shownavbarstarredcoursessetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Starred courses popover cog icon link target.
        $name = 'theme_boost_union/starredcourseslinktarget';
        $title = get_string('starredcourseslinktargetsetting', 'theme_boost_union', null, true);
        $description = get_string('starredcourseslinktargetsetting_desc', 'theme_boost_union', null, true);
        $starredcourseslinktargetoptions = [
                THEME_BOOST_UNION_SETTING_STARREDCOURSES_LINKTARGET_MYCOURSES => get_string('mycourses', 'core', null, false),
                THEME_BOOST_UNION_SETTING_STARREDCOURSES_LINKTARGET_DASHBOARD => get_string('myhome', 'core', null, false),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_STARREDCOURSES_LINKTARGET_MYCOURSES,
            $starredcourseslinktargetoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/starredcourseslinktarget',
            'theme_boost_union/shownavbarstarredcourses',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Heading: Navigation.
        $name = 'theme_boost_union/navigationheading';
        $title = get_string('navigationheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: back to top button.
        $name = 'theme_boost_union/backtotopbutton';
        $title = get_string('backtotopbuttonsetting', 'theme_boost_union', null, true);
        $description = get_string('backtotopbuttonsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: scroll-spy.
        $name = 'theme_boost_union/scrollspy';
        $title = get_string('scrollspysetting', 'theme_boost_union', null, true);
        $description = get_string('scrollspysetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Blocks.
        $tab = new admin_settingpage('theme_boost_union_feel_blocks', get_string('blockstab', 'theme_boost_union', null, true));

        // Heading: Blocks general.
        $name = 'theme_boost_union/blocksgeneralheading';
        $title = get_string('blocksgeneralheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Replicate the Unaddable blocks setting from theme_boost.
        $name = 'theme_boost_union/unaddableblocks';
        $title = get_string('unaddableblocks', 'theme_boost', null, true);
        $description = get_string('unaddableblocks_desc', 'theme_boost', null, true);
        $default = 'navigation,settings,course_list';
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
        $tab->add($setting);

        // Heading: Block regions.
        $name = 'theme_boost_union/blockregionsheading';
        $title = get_string('blockregionsheading', 'theme_boost_union', null, true);
        $description = '';
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // Show block regions intro.
        $name = 'theme_boost_union/blockregionsintro';
        $blockregionsintro = new \core\output\notification(
            get_string('blockregionsheading_desc', 'theme_boost_union'),
            \core\output\notification::NOTIFY_INFO,
            false
        );
        $blockregionsintro->set_extra_classes(['alert-light']);
        $description = $OUTPUT->render($blockregionsintro);
        $setting = new admin_setting_heading($name, '', $description);
        $tab->add($setting);

        // Add guest role warning (If the guestroleupgradedfrompre500 setting is set to true).
        if (get_config('theme_boost_union', 'guestroleupgradedfrompre500') == 1) {
            $name = 'theme_boost_union/blockregionsheadingguestrole';
            $guestrolefixurl = new core\url(
                '/theme/boost_union/settings_update_guestrole.php',
                ['sesskey' => sesskey(), 'fix' => 1]
            );
            $guestrolekeepurl = new core\url(
                '/theme/boost_union/settings_update_guestrole.php',
                ['sesskey' => sesskey(), 'fix' => 0]
            );
            $guestrolenote = \core\output\html_writer::tag(
                'p',
                get_string('blockregionsheading_guestrole', 'theme_boost_union', null, true)
            );
            $guestrolenote .= \core\output\html_writer::link(
                $guestrolefixurl,
                get_string('blockregionsheading_guestrole_fix', 'theme_boost_union', null, true),
                ['class' => 'btn btn-secondary mt-1 me-3', 'role' => 'button']
            );
            $guestrolenote .= \core\output\html_writer::link(
                $guestrolekeepurl,
                get_string('blockregionsheading_guestrole_keep', 'theme_boost_union', null, true),
                ['class' => 'btn btn-secondary mt-1', 'role' => 'button']
            );
            $notification = new \core\output\notification($guestrolenote, \core\output\notification::NOTIFY_ERROR, false);
            $description = $OUTPUT->render($notification);
            $setting = new admin_setting_heading($name, '', $description);
            $tab->add($setting);
        }

        // Settings: Additional block regions for 'x' layout.
        // List of region strings.
        $regionstr = (array) get_strings([
            'region-outside-top',
            'region-outside-left',
            'region-outside-right',
            'region-outside-bottom',
            'region-content-upper',
            'region-content-lower',
            'region-header',
            'region-footer-left',
            'region-footer-right',
            'region-footer-center',
            'region-offcanvas-left',
            'region-offcanvas-right',
            'region-offcanvas-center',
        ], 'theme_boost_union');
        // List of all available regions.
        $allavailableregions = [
            'outside-top' => $regionstr['region-outside-top'],
            'outside-left' => $regionstr['region-outside-left'],
            'outside-right' => $regionstr['region-outside-right'],
            'outside-bottom' => $regionstr['region-outside-bottom'],
            'footer-left' => $regionstr['region-footer-left'],
            'footer-right' => $regionstr['region-footer-right'],
            'footer-center' => $regionstr['region-footer-center'],
            'offcanvas-left' => $regionstr['region-offcanvas-left'],
            'offcanvas-right' => $regionstr['region-offcanvas-right'],
            'offcanvas-center' => $regionstr['region-offcanvas-center'],
            'content-upper' => $regionstr['region-content-upper'],
            'content-lower' => $regionstr['region-content-lower'],
            'header' => $regionstr['region-header'],
        ];
        // Partial list of regions (used on some layouts).
        $partialregions = [
            'outside-top' => $regionstr['region-outside-top'],
            'outside-bottom' => $regionstr['region-outside-bottom'],
            'footer-left' => $regionstr['region-footer-left'],
            'footer-right' => $regionstr['region-footer-right'],
            'footer-center' => $regionstr['region-footer-center'],
            'offcanvas-left' => $regionstr['region-offcanvas-left'],
            'offcanvas-right' => $regionstr['region-offcanvas-right'],
            'offcanvas-center' => $regionstr['region-offcanvas-center'],
        ];
        // Prepare list of layouts which only support sticky blocks.
        $stickyonlylayouts = [];
        // Build list of page layouts and map the regions to each page layout.
        $pagelayouts = [
            'standard' => $partialregions,
            'admin' => $partialregions,
            'coursecategory' => $allavailableregions,
            'incourse' => $allavailableregions,
            'mypublic' => $partialregions,
            'report' => $partialregions,
            'course' => $allavailableregions,
            'frontpage' => $allavailableregions,
        ];
        // For the mydashboard layout, remove the content-* layouts as there are already block regions.
        $pagelayouts['mydashboard'] = array_filter($allavailableregions, function ($key) {
            return ($key != 'content-upper' && $key != 'content-lower') ? true : false;
        }, ARRAY_FILTER_USE_KEY);
        // For the mycourses layout, use all available regions as well,
        // but add it to the list of layouts which only support sticky blocks as well.
        $pagelayouts['mycourses'] = $allavailableregions;
        $stickyonlylayouts[] = 'mycourses';
        // Create admin setting for each page layout.
        foreach ($pagelayouts as $layout => $regions) {
            $name = 'theme_boost_union/blockregionsfor' . $layout;
            $layoutname = get_string('pagelayout_' . $layout, 'theme_boost_union', null, true);
            $title = get_string('blockregionsforlayout', 'theme_boost_union', $layoutname, true);
            $description = get_string('blockregionsforlayout_desc', 'theme_boost_union', $layoutname, true);
            // If this layout only supports sticky blocks, add a notification to the description.
            if (in_array($layout, $stickyonlylayouts)) {
                $notificationurl = 'https://docs.moodle.org/en/Block_settings#Making_a_block_sticky_throughout_the_whole_site';
                $notification = new \core\output\notification(
                    get_string('blockregionsstickyonly', 'theme_boost_union', $notificationurl),
                    \core\output\notification::NOTIFY_INFO,
                    false
                );
                $description .= '<br />' . $OUTPUT->render($notification);
            }
            $setting = new admin_setting_configmulticheckbox($name, $title, $description, [], $regions);
            $tab->add($setting);
        }

        // Heading: Block Manager.
        $name = 'theme_boost_union/blockmanagerheading';
        $title = get_string('blockmanagerheading', 'theme_boost_union', null, true);
        $description = get_string('blockmanagerheading_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // Setting: Harden block regions.
        $name = 'theme_boost_union/hardenblockregions';
        $title = get_string('hardenblockregions', 'theme_boost_union', null, true);
        $description = get_string('hardenblockregions_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Heading: Outside regions.
        $name = 'theme_boost_union/outsideregionsheading';
        $title = get_string('outsideregionsheading', 'theme_boost_union', null, true);
        $description = get_string('outsideregionsheading_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // Setting: Block region width for Outside (left) region.
        $name = 'theme_boost_union/blockregionoutsideleftwidth';
        $title = get_string('blockregionoutsideleftwidth', 'theme_boost_union', null, true);
        $description = get_string('blockregionoutsideleftwidth_desc', 'theme_boost_union', null, true);
        $default = '300px';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $widthregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Block region width for Outside (right) region.
        $name = 'theme_boost_union/blockregionoutsiderightwidth';
        $title = get_string('blockregionoutsiderightwidth', 'theme_boost_union', null, true);
        $description = get_string('blockregionoutsiderightwidth_desc', 'theme_boost_union', null, true);
        $default = '300px';
        $setting = new admin_setting_configtext($name, $title, $description, $default, $widthregex, 6);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Block region width for Outside (top) region.
        $outsideregionswidthoptions = [
            // Don't use string lazy loading (= false) because the string will be directly used and would produce a
            // PHP warning otherwise.
                THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWITH_FULLWIDTH =>
                        get_string('outsideregionswidthfullwidth', 'theme_boost_union', null, false),
                THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWITH_COURSECONTENTWIDTH =>
                        get_string('outsideregionswidthcoursecontentwidth', 'theme_boost_union', null, false),
                THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWITH_HEROWIDTH =>
                        get_string('outsideregionswidthherowidth', 'theme_boost_union', null, false), ];
        $name = 'theme_boost_union/blockregionoutsidetopwidth';
        $title = get_string('blockregionoutsidetopwidth', 'theme_boost_union', null, true);
        $description = get_string('blockregionoutsidetopwidth_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWITH_FULLWIDTH,
            $outsideregionswidthoptions
        );
        $tab->add($setting);

        // Setting: Block region width for Outside (bottom) region.
        $name = 'theme_boost_union/blockregionoutsidebottomwidth';
        $title = get_string('blockregionoutsidebottomwidth', 'theme_boost_union', null, true);
        $description = get_string('blockregionoutsidebottomwidth_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWITH_FULLWIDTH,
            $outsideregionswidthoptions
        );
        $tab->add($setting);

        // Setting: Outside regions horizontal placement.
        $outsideregionsplacementoptions = [
            // Don't use string lazy loading (= false) because the string will be directly used and would produce a
            // PHP warning otherwise.
                THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSPLACEMENT_NEXTMAINCONTENT =>
                        get_string('outsideregionsplacementnextmaincontent', 'theme_boost_union', null, false),
                THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSPLACEMENT_NEARWINDOW =>
                        get_string('outsideregionsplacementnearwindowedges', 'theme_boost_union', null, false), ];
        $name = 'theme_boost_union/outsideregionsplacement';
        $title = get_string('outsideregionsplacement', 'theme_boost_union', null, true);
        $description = get_string('outsideregionsplacement_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSPLACEMENT_NEXTMAINCONTENT,
            $outsideregionsplacementoptions
        );
        $tab->add($setting);

        // Setting: Outside regions vertical alignment.
        $outsideregionsalignmentoptions = [
                THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSVERTICALALIGN_DEFAULT =>
                        get_string('outsideregionsverticalaligndefault', 'theme_boost_union', null, false),
                THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSVERTICALALIGN_PAGECONTENT =>
                        get_string('outsideregionsverticalalignpagecontent', 'theme_boost_union', null, false), ];
        $name = 'theme_boost_union/outsideregionsverticalalignment';
        $title = get_string('outsideregionsverticalalignment', 'theme_boost_union', null, true);
        $description = get_string('outsideregionsverticalalignment_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSVERTICALALIGN_DEFAULT,
            $outsideregionsalignmentoptions
        );
        $tab->add($setting);

        // Setting: Outside regions wrapping.
        $name = 'theme_boost_union/outsideregionswrap';
        $outsideregionswrappingoptions = [
                THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWRAPPING_ABOVEBELOW =>
                        get_string('outsideregionswrap_abovebelow', 'theme_boost_union', null, false),
                THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWRAPPING_BOTHBELOW =>
                        get_string('outsideregionswrap_bothbelow', 'theme_boost_union', null, false), ];
        $title = get_string('outsideregionswrap', 'theme_boost_union', null, true);
        $description = get_string('outsideregionswrap_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWRAPPING_ABOVEBELOW,
            $outsideregionswrappingoptions
        );
        $tab->add($setting);

        // Heading: Footer regions.
        $name = 'theme_boost_union/footerregionsheading';
        $title = get_string('footerregionsheading', 'theme_boost_union', null, true);
        $description = get_string('footerregionsheading_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // Setting: Block region width for Footer region.
        $name = 'theme_boost_union/blockregionfooterwidth';
        $title = get_string('blockregionfooterwidth', 'theme_boost_union', null, true);
        $description = get_string('blockregionfooterwidth_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWITH_FULLWIDTH,
            $outsideregionswidthoptions
        );
        $tab->add($setting);

        // Heading: Site home right-hand blocks drawer behaviour.
        $name = 'theme_boost_union/sitehomerighthandblockdrawerbehaviour';
        $title = get_string('sitehomerighthandblockdrawerbehaviour', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Show right-hand block drawer of site home on visit.
        $name = 'theme_boost_union/showsitehomerighthandblockdraweronvisit';
        $title = get_string('showsitehomerighthandblockdraweronvisitsetting', 'theme_boost_union', null, true);
        $description = get_string('showsitehomerighthandblockdraweronvisitsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Setting: Show right-hand block drawer of site home on first login.
        $name = 'theme_boost_union/showsitehomerighthandblockdraweronfirstlogin';
        $title = get_string('showsitehomerighthandblockdraweronfirstloginsetting', 'theme_boost_union', null, true);
        $description = get_string('showsitehomerighthandblockdraweronfirstloginsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Setting: Show right-hand block drawer of site home on guest login.
        $name = 'theme_boost_union/showsitehomerighthandblockdraweronguestlogin';
        $title = get_string('showsitehomerighthandblockdraweronguestloginsetting', 'theme_boost_union', null, true);
        $description = get_string('showsitehomerighthandblockdraweronguestloginsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Course.
        $tab = new admin_settingpage(
            'theme_boost_union_feel_course',
            get_string('coursetab', 'theme_boost_union', null, true)
        );

        // Heading: Sections.
        $name = 'theme_boost_union/sectionsheading';
        $title = get_string('sectionsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Show course specific overrides intro.
        $name = 'theme_boost_union/sectionsoverride';
        $sectionsoverride = new \core\output\notification(
            get_string(
                'courseoverride_desc',
                'theme_boost_union',
                ['capability' => 'theme/boost_union:overridesectionincourse']
            ),
            \core\output\notification::NOTIFY_INFO,
            false
        );
        $sectionsoverride->set_extra_classes(['alert-light']);
        $description = $OUTPUT->render($sectionsoverride);
        $setting = new admin_setting_heading($name, '', $description);
        $tab->add($setting);

        // Setting: Appearance of section 0.
        $name = 'theme_boost_union/sectionzeroappearance';
        $title = get_string('sectionzeroappearance', 'theme_boost_union', null, true);
        $description = get_string('sectionzeroappearance_desc', 'theme_boost_union') . '<br /><br />' .
            get_string(
                'sectionappearance_descnote',
                'theme_boost_union',
                get_string('sectionzeroappearance_deschiddennote', 'theme_boost_union'),
                true
            );
        $sectionzeroappearanceoptions = coursesettings::get_sectionzeroappearance_options();
        $setting = new theme_boost_union\admin_setting_configselect_with_courseoverride(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_COLLAPSIBLEEXPANDED,
            $sectionzeroappearanceoptions,
            false
        );
        $setting->set_updatedcallback('theme_boost_union_purge_courseoverrides_cache');
        $tab->add($setting);

        // Setting: Appearance of section 0 exclusion list.
        $name = 'theme_boost_union/sectionzeroappearanceexclusionlist';
        $title = get_string('sectionzeroappearanceexclusionlist', 'theme_boost_union', null, true);
        $description = get_string('sectionzeroappearanceexclusionlist_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configmulticheckbox($name, $title, $description, [], $sectionzeroappearanceoptions);
        $setting->set_updatedcallback('theme_boost_union_purge_courseoverrides_cache');
        $tab->add($setting);

        // Setting: Appearance of sections ≥ 1.
        $name = 'theme_boost_union/sectiononeplusappearance';
        $title = get_string('sectiononeplusappearance', 'theme_boost_union', null, true);
        $description = get_string('sectiononeplusappearance_desc', 'theme_boost_union') . '<br /><br />' .
            get_string('sectionappearance_descnote', 'theme_boost_union', '', true);
        $sectiononeplusappearanceoptions = coursesettings::get_sectiononeplusappearance_options();
        $setting = new theme_boost_union\admin_setting_configselect_with_courseoverride(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_COLLAPSIBLEEXPANDED,
            $sectiononeplusappearanceoptions,
            false
        );
        $setting->set_updatedcallback('theme_boost_union_purge_courseoverrides_cache');
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Page layouts.
        $tab = new admin_settingpage(
            'theme_boost_union_feel_pagelayouts',
            get_string('pagelayoutstab', 'theme_boost_union', null, true)
        );

        // Heading: Tool policy.
        $name = 'theme_boost_union/policyheading';
        $title = get_string('policyheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Navigation on policy overview page.
        $name = 'theme_boost_union/policyoverviewnavigation';
        $title = get_string('policyoverviewnavigationsetting', 'theme_boost_union', null, true);
        $policyoverviewurl = new core\url('/admin/tool/policy/viewall.php');
        $description = get_string('policyoverviewnavigationsetting_desc', 'theme_boost_union', ['url' => $policyoverviewurl], true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Links.
        $tab = new admin_settingpage('theme_boost_union_feel_links', get_string('linkstab', 'theme_boost_union', null, true));

        // Heading: Special Links Markup.
        $name = 'theme_boost_union/speciallinksmarkupheading';
        $title = get_string('speciallinksmarkupheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Mark external links.
        $name = 'theme_boost_union/markexternallinks';
        $title = get_string('markexternallinkssetting', 'theme_boost_union', null, true);
        $description = get_string('markexternallinkssetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Mark external links scope.
        $markexternallinksscopeoptions = [
                // Don't use string lazy loading (= false) because the string will be directly used and would produce a
                // PHP warning otherwise.
                THEME_BOOST_UNION_SETTING_MARKLINKS_WHOLEPAGE =>
                        get_string('marklinksscopesetting_wholepage', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_MARKLINKS_COURSEMAIN =>
                        get_string('marklinksscopesetting_coursemain', 'theme_boost_union'),
        ];
        $name = 'theme_boost_union/markexternallinksscope';
        $title = get_string('markexternallinksscopesetting', 'theme_boost_union', null, true);
        $description = get_string('markexternallinksscopesetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_MARKLINKS_WHOLEPAGE,
            $markexternallinksscopeoptions
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/markexternallinksscope',
            'theme_boost_union/markexternallinks',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Mark mailto links.
        $name = 'theme_boost_union/markmailtolinks';
        $title = get_string('markmailtolinkssetting', 'theme_boost_union', null, true);
        $description = get_string('markmailtolinkssetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Mark mailto links scope.
        $markmailtolinksscopeoptions = [
                // Don't use string lazy loading (= false) because the string will be directly used and would produce a
                // PHP warning otherwise.
                THEME_BOOST_UNION_SETTING_MARKLINKS_WHOLEPAGE =>
                        get_string('marklinksscopesetting_wholepage', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_MARKLINKS_COURSEMAIN =>
                        get_string('marklinksscopesetting_coursemain', 'theme_boost_union'),
        ];
        $name = 'theme_boost_union/markmailtolinksscope';
        $title = get_string('markmailtolinksscopesetting', 'theme_boost_union', null, true);
        $description = get_string('markmailtolinksscopesetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_MARKLINKS_WHOLEPAGE,
            $markmailtolinksscopeoptions
        );
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/markmailtolinksscope',
            'theme_boost_union/markmailtolinks',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Mark broken links.
        $name = 'theme_boost_union/markbrokenlinks';
        $title = get_string('markbrokenlinkssetting', 'theme_boost_union', null, true);
        $description = get_string('markbrokenlinkssetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Misc.
        $tab = new admin_settingpage('theme_boost_union_feel_misc', get_string('misctab', 'theme_boost_union', null, true));

        // Heading: JavaScript.
        $name = 'theme_boost_union/javascriptheading';
        $title = get_string('javascriptheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: JavaScript disabled hint.
        $name = 'theme_boost_union/javascriptdisabledhint';
        $title = get_string('javascriptdisabledhint', 'theme_boost_union', null, true);
        $description = get_string('javascriptdisabledhint_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Heading: Additional HTML.
        $name = 'theme_boost_union/additionalhtmlheading';
        $title = get_string('additionalhtmlheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Process additional HTML footer with filters.
        $name = 'theme_boost_union/additionalhtmlfooterfilters';
        $title = get_string('additionalhtmlfooterfilterssetting', 'theme_boost_union', null, true);
        $additionalhtmlurl = new \core\url('/admin/settings.php', ['section' => 'additionalhtml']);
        $footerurl = new \core\url(
            '/admin/settings.php',
            ['section' => 'theme_boost_union_content'],
            'theme_boost_union_content_footer'
        );
        $description = get_string(
            'additionalhtmlfooterfilterssetting_desc',
            'theme_boost_union',
            ['additionalhtmlurl' => $additionalhtmlurl, 'footerurl' => $footerurl],
            true
        );
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);

        // Add settings page to the admin settings category.
        $ADMIN->add('theme_boost_union', $page);


        // Create Content settings page with tabs and tertiary navigation
        // (and allow users with the theme/boost_union:configure capability to access it).
        $page = new admin_settingspage_tabs_with_tertiary(
            'theme_boost_union_content',
            get_string('configtitlecontent', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );

        // Tab: Footer.
        $tab = new admin_settingpage('theme_boost_union_content_footer', get_string('footertab', 'theme_boost_union', null, true));

        // Heading: Footnote.
        $name = 'theme_boost_union/footnoteheading';
        $title = get_string('footnoteheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Footnote.
        $name = 'theme_boost_union/footnote';
        $title = get_string('footnotesetting', 'theme_boost_union', null, true);
        $description = get_string('footnotesetting_desc', 'theme_boost_union', null, true);
        $description .=
                settings::render_setting_override_notification(THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP, false);
        $description .= recommendation_manager::render_recommendation_notification('footnoteloginpagesidebyside');
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);

        // Setting: Page layouts for footnote.
        // The list contains all page layouts defined in the theme that include footnote.php
        // (i.e. all layouts using drawers.php or login.php).
        $footnotelayoutsoptions = [
            'base' => get_string('pagelayout_base', 'theme_boost_union', null, true),
            'standard' => get_string('pagelayout_standard', 'theme_boost_union', null, true),
            'course' => get_string('pagelayout_course', 'theme_boost_union', null, true),
            'coursecategory' => get_string('pagelayout_coursecategory', 'theme_boost_union', null, true),
            'incourse' => get_string('pagelayout_incourse', 'theme_boost_union', null, true),
            'frontpage' => get_string('pagelayout_frontpage', 'theme_boost_union', null, true),
            'admin' => get_string('pagelayout_admin', 'theme_boost_union', null, true),
            'mycourses' => get_string('pagelayout_mycourses', 'theme_boost_union', null, true),
            'mydashboard' => get_string('pagelayout_mydashboard', 'theme_boost_union', null, true),
            'mypublic' => get_string('pagelayout_mypublic', 'theme_boost_union', null, true),
            'login' => get_string('pagelayout_login', 'theme_boost_union', null, true),
            'report' => get_string('pagelayout_report', 'theme_boost_union', null, true),
        ];
        $name = 'theme_boost_union/footnotelayouts';
        $title = get_string('footnotelayouts', 'theme_boost_union', null, true);
        $description = get_string('footnotelayouts_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configmulticheckbox(
            $name,
            $title,
            $description,
            array_fill_keys(array_keys($footnotelayoutsoptions), 1),
            $footnotelayoutsoptions
        );
        $tab->add($setting);

        // Setting: Hide footnote when printing.
        $name = 'theme_boost_union/footnotehideonprint';
        $title = get_string('footnotehideonprint', 'theme_boost_union', null, true);
        $description = get_string('footnotehideonprint_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Heading: Footer.
        $name = 'theme_boost_union/footerheading';
        $title = get_string('footerheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Enable footer.
        $enablefooterbuttonoptions = [
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_ALL =>
                    get_string('enablefooterbuttonboth', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_DESKTOP =>
                    get_string('enablefooterbuttondesktop', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_MOBILE =>
                    get_string('enablefooterbuttonmobile', 'theme_boost_union', null, true),
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE =>
                    get_string('enablefooterbuttonhidden', 'theme_boost_union', null, true),
        ];
        $name = 'theme_boost_union/enablefooterbutton';
        $title = get_string('enablefooterbutton', 'theme_boost_union', null, true);
        $url = new core\url('/admin/search.php', ['query' => 'additionalhtmlfooter']);
        $description = get_string('enablefooterbutton_desc', 'theme_boost_union', null, true) . '<br>' .
                get_string('enablefooterbutton_note', 'theme_boost_union', ['url' => $url], true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_DESKTOP,
            $enablefooterbuttonoptions
        );
        $tab->add($setting);

        // Setting: Suppress icons in front of the footer links.
        $name = 'theme_boost_union/footersuppressicons';
        $title = get_string('footersuppressiconssetting', 'theme_boost_union', null, true);
        $description = get_string('footersuppressiconssetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Setting: Suppress 'Chat to course participants' link.
        $name = 'theme_boost_union/footersuppresschat';
        $title = get_string('footersuppresschatsetting', 'theme_boost_union', null, true);
        $description = get_string('footersuppresschatsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footersuppresschat',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Setting: Suppress 'Documentation for this page' link.
        $name = 'theme_boost_union/footersuppresshelp';
        $title = get_string('footersuppresshelpsetting', 'theme_boost_union', null, true);
        $url = new core\url('/admin/settings.php', ['section' => 'documentation']);
        $description = get_string('footersuppresshelpsetting_desc', 'theme_boost_union', ['url' => $url], true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footersuppresshelp',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Setting: Suppress 'Services and support' link.
        $name = 'theme_boost_union/footersuppressservices';
        $title = get_string('footersuppressservicessetting', 'theme_boost_union', null, true);
        $url = new core\url('/admin/settings.php', ['section' => 'supportcontact']);
        $description = get_string('footersuppressservicessetting_desc', 'theme_boost_union', ['url' => $url], true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footersuppressservices',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Setting: Suppress 'Contact site support' link.
        $name = 'theme_boost_union/footersuppresscontact';
        $title = get_string('footersuppresscontactsetting', 'theme_boost_union', null, true);
        $url = new core\url('/admin/settings.php', ['section' => 'supportcontact']);
        $description = get_string('footersuppresscontactsetting_desc', 'theme_boost_union', ['url' => $url], true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footersuppresscontact',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Setting: Suppress Login info.
        $name = 'theme_boost_union/footersuppresslogininfo';
        $title = get_string('footersuppresslogininfosetting', 'theme_boost_union', null, true);
        $description = get_string('footersuppresslogininfosetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footersuppresslogininfo',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Setting: Suppress 'Reset user tour on this page' link.
        $name = 'theme_boost_union/footersuppressusertour';
        $title = get_string('footersuppressusertoursetting', 'theme_boost_union', null, true);
        $description = get_string('footersuppressusertoursetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footersuppressusertour',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Setting: Suppress telemetry trace ID link.
        $name = 'theme_boost_union/footersuppresstelemetrytraceid';
        $title = get_string('footersuppresstelemetrytraceidsetting', 'theme_boost_union', null, true);
        $description = get_string('footersuppresstelemetrytraceidsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footersuppresstelemetrytraceid',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Setting: Suppress theme switcher links.
        $name = 'theme_boost_union/footersuppressthemeswitch';
        $title = get_string('footersuppressthemeswitchsetting', 'theme_boost_union', null, true);
        $description = get_string('footersuppressthemeswitchsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footersuppressthemeswitch',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Setting: Suppress 'Powered by Moodle' link.
        $name = 'theme_boost_union/footersuppresspowered';
        $title = get_string('footersuppresspoweredsetting', 'theme_boost_union', null, true);
        $description = get_string('footersuppresspoweredsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footersuppresspowered',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Settings: Suppress footer output by plugins (for updated plugins with the hook).
        // Get the array of plugins with the before_standard_footer_html_generation hook which can be suppressed by Boost Union.
        $pluginswithcallback =
                di::get(hook_manager::class)->get_callbacks_for_hook('core\\hook\\output\\before_standard_footer_html_generation');
        // Iterate over all plugins.
        foreach ($pluginswithcallback as $callback) {
            // Extract the pluginname.
            $pluginname = settings::get_pluginname_from_callbackname($callback);

            // Check if this callback is already disabled via $CFG->hooks_callback_overrides.
            if (settings::is_callback_disabled_in_config($callback['callback'])) {
                // If yes, show a static information setting instead of a configurable select.
                $name = 'theme_boost_union/footersuppressstandardfooter_' . $pluginname;
                if ($callback['component'] == 'core') {
                    $hooklabeltitle = get_string('footersuppressstandardfootercore', 'theme_boost_union', $pluginname, true);
                } else {
                    $hooklabeltitle = get_string('footersuppressstandardfooter', 'theme_boost_union', $pluginname, true);
                }
                $infodesc = get_string('footersuppressstandardfooter_configoverride_desc', 'theme_boost_union', $pluginname, true);
                $setting = new admin_setting_configempty(
                    $name,
                    $hooklabeltitle,
                    $infodesc
                );
                $tab->add($setting);
                $page->hide_if(
                    'theme_boost_union/footersuppressstandardfooter_' . $pluginname,
                    'theme_boost_union/enablefooterbutton',
                    'eq',
                    THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
                );

                // Otherwise, show the normal configselect setting.
            } else {
                // Compose the label.
                if ($callback['component'] == 'core') {
                    $hooklabeltitle = get_string('footersuppressstandardfootercore', 'theme_boost_union', $pluginname, true);
                    $hooklabeldesc = get_string('footersuppressstandardfootercore_desc', 'theme_boost_union', $pluginname, true);
                } else {
                    $hooklabeltitle = get_string('footersuppressstandardfooter', 'theme_boost_union', $pluginname, true);
                    $hooklabeldesc = get_string('footersuppressstandardfooter_desc', 'theme_boost_union', $pluginname, true);
                }
                // Create the setting.
                $name = 'theme_boost_union/footersuppressstandardfooter_' . $pluginname;
                $setting = new admin_setting_configselect(
                    $name,
                    $hooklabeltitle,
                    $hooklabeldesc,
                    THEME_BOOST_UNION_SETTING_SELECT_NO,
                    $yesnooption
                );
                $setting->set_updatedcallback([settings::class, 'reset_hooksuppress_cache']);
                $tab->add($setting);
                $page->hide_if(
                    'theme_boost_union/footersuppressstandardfooter_' . $pluginname,
                    'theme_boost_union/enablefooterbutton',
                    'eq',
                    THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
                );
            }
        }

        // Settings: Suppress footer output by plugins (for legacy plugins).
        // Get the array of plugins with the standard_footer_html() function which can be suppressed by Boost Union.
        $pluginswithfunction = get_plugins_with_function('standard_footer_html', 'lib.php');
        // Iterate over all plugins.
        foreach ($pluginswithfunction as $plugintype => $plugins) {
            foreach ($plugins as $pluginname => $function) {
                // Create the setting.
                $name = 'theme_boost_union/footersuppressstandardfooter_' . $plugintype . '_' . $pluginname;
                $title = get_string(
                    'footersuppressstandardfooter',
                    'theme_boost_union',
                    get_string('pluginname', $plugintype . '_' . $pluginname, null, true),
                    true
                );
                $description = get_string(
                    'footersuppressstandardfooter_desc',
                    'theme_boost_union',
                    get_string('pluginname', $plugintype . '_' . $pluginname, null, true),
                    true
                );
                $setting = new admin_setting_configselect(
                    $name,
                    $title,
                    $description,
                    THEME_BOOST_UNION_SETTING_SELECT_NO,
                    $yesnooption
                );
                $setting->set_updatedcallback([settings::class, 'reset_hooksuppress_cache']);
                $tab->add($setting);
                $page->hide_if(
                    'theme_boost_union/footersuppressstandardfooter_' . $plugintype . '_' . $pluginname,
                    'theme_boost_union/enablefooterbutton',
                    'eq',
                    THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
                );
            }
        }

        // Setting: Additional content at the beginning of the footer popover.
        $name = 'theme_boost_union/footerpopovercontentstart';
        $title = get_string('footerpopovercontentstartsetting', 'theme_boost_union', null, true);
        $description = get_string(
            'footerpopovercontentsetting_desc',
            'theme_boost_union',
            get_string('footerpopovercontentsetting_above', 'theme_boost_union', null, true),
            true
        );
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footerpopovercontentstart',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Setting: Additional content at the end of the footer popover.
        $name = 'theme_boost_union/footerpopovercontentend';
        $title = get_string('footerpopovercontentendsetting', 'theme_boost_union', null, true);
        $description = get_string(
            'footerpopovercontentsetting_desc',
            'theme_boost_union',
            get_string('footerpopovercontentsetting_below', 'theme_boost_union', null, true),
            true
        );
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/footerpopovercontentend',
            'theme_boost_union/enablefooterbutton',
            'eq',
            THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE
        );

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Static pages.
        $tab = new admin_settingpage(
            'theme_boost_union_content_staticpages',
            get_string('staticpagestab', 'theme_boost_union', null, true)
        );

        // The static pages to be supported.
        $staticpages = ['aboutus', 'offers', 'imprint', 'contact', 'help', 'maintenance', 'page1', 'page2', 'page3'];

        // Iterate over the pages.
        foreach ($staticpages as $staticpage) {
            // Heading: Page.
            $name = 'theme_boost_union/' . $staticpage . 'heading';
            $title = get_string($staticpage . 'heading', 'theme_boost_union', null, true);
            $setting = new admin_setting_heading($name, $title, null);
            $tab->add($setting);

            // Setting: Enable page.
            $name = 'theme_boost_union/enable' . $staticpage;
            $title = get_string('enable' . $staticpage . 'setting', 'theme_boost_union', null, true);
            $description = '';
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_SELECT_NO,
                $yesnooption
            );
            $tab->add($setting);

            // Setting: Page content.
            $name = 'theme_boost_union/' . $staticpage . 'content';
            $title = get_string($staticpage . 'contentsetting', 'theme_boost_union', null, true);
            $description = get_string($staticpage . 'contentsetting_desc', 'theme_boost_union', null, true);
            $setting = new admin_setting_confightmleditor($name, $title, $description, '');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/' . $staticpage . 'content',
                'theme_boost_union/enable' . $staticpage,
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Page title.
            $name = 'theme_boost_union/' . $staticpage . 'pagetitle';
            $title = get_string($staticpage . 'pagetitlesetting', 'theme_boost_union', null, true);
            $description = get_string($staticpage . 'pagetitlesetting_desc', 'theme_boost_union', null, true);
            $default = get_string($staticpage . 'pagetitledefault', 'theme_boost_union', null, true);
            $setting = new admin_setting_configtext($name, $title, $description, $default);
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/' . $staticpage . 'pagetitle',
                'theme_boost_union/enable' . $staticpage,
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Page link position.
            $name = 'theme_boost_union/' . $staticpage . 'linkposition';
            $title = get_string($staticpage . 'linkpositionsetting', 'theme_boost_union', null, true);
            $staticpageurl = staticpages::get_staticpage_link($staticpage);
            $description = get_string(
                $staticpage . 'linkpositionsetting_desc',
                'theme_boost_union',
                ['url' => $staticpageurl],
                true
            );
            $linkpositionoption =
                    // Don't use string lazy loading (= false) because the string will be directly used and would produce a
                    // PHP warning otherwise.
                    [THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_NONE =>
                            get_string($staticpage . 'linkpositionnone', 'theme_boost_union', null, false),
                            THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_FOOTNOTE =>
                                    get_string($staticpage . 'linkpositionfootnote', 'theme_boost_union', null, false),
                            THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_FOOTER =>
                                    get_string($staticpage . 'linkpositionfooter', 'theme_boost_union', null, false),
                            THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_BOTH =>
                                    get_string($staticpage . 'linkpositionboth', 'theme_boost_union', null, false), ];
            $default = 'none';
            $setting = new admin_setting_configselect($name, $title, $description, $default, $linkpositionoption);
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/' . $staticpage . 'linkposition',
                'theme_boost_union/enable' . $staticpage,
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
        }

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Info banner.
        $tab = new admin_settingpage(
            'theme_boost_union_infobanners_infobanner',
            get_string('infobannertab', 'theme_boost_union', null, true)
        );

        // Prepare options for the pages settings.
        $infobannerpages = [
            // Don't use string lazy loading (= false) because the string will be directly used and would produce a
            // PHP warning otherwise.
                THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_MY => get_string('myhome', 'core', null, false),
                THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_MYCOURSES => get_string('mycourses', 'core', null, false),
                THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_SITEHOME => get_string('sitehome', 'core', null, false),
                THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_COURSE => get_string('course', 'core', null, false),
                THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_LOGIN =>
                        get_string('infobannerpageloginpage', 'theme_boost_union', null, false),
        ];

        // Prepare options for the bootstrap class settings.
        $infobannerbsclasses = [
            // Don't use string lazy loading (= false) because the string will be directly used and would produce a
            // PHP warning otherwise.
                'primary' => get_string('bootstrapprimarycolor', 'theme_boost_union', null, false),
                'secondary' => get_string('bootstrapsecondarycolor', 'theme_boost_union', null, false),
                'success' => get_string('bootstrapsuccesscolor', 'theme_boost_union', null, false),
                'danger' => get_string('bootstrapdangercolor', 'theme_boost_union', null, false),
                'warning' => get_string('bootstrapwarningcolor', 'theme_boost_union', null, false),
                'info' => get_string('bootstrapinfocolor', 'theme_boost_union', null, false),
                'light' => get_string('bootstraplightcolor', 'theme_boost_union', null, false),
                'dark' => get_string('bootstrapdarkcolor', 'theme_boost_union', null, false),
                'none' => get_string('bootstrapnone', 'theme_boost_union', null, false),
        ];

        // Prepare options for the order settings.
        $infobannerorders = [];
        for ($i = 1; $i <= THEME_BOOST_UNION_SETTING_INFOBANNER_COUNT; $i++) {
            $infobannerorders[$i] = $i;
        }

        // Prepare options for the mode settings.
        $infobannermodes = [
            // Don't use string lazy loading (= false) because the string will be directly used and would produce a
            // PHP warning otherwise.
                THEME_BOOST_UNION_SETTING_INFOBANNERMODE_PERPETUAL =>
                        get_string('infobannermodeperpetual', 'theme_boost_union', null, false),
                THEME_BOOST_UNION_SETTING_INFOBANNERMODE_TIMEBASED =>
                        get_string('infobannermodetimebased', 'theme_boost_union', null, false),
        ];

        // Prepare options for the position settings.
        $infobannerpositions = [
            // Don't use string lazy loading (= false) because the string will be directly used and would produce a
            // PHP warning otherwise.
                THEME_BOOST_UNION_SETTING_INFOBANNERPOSITION_ABOVE =>
                        get_string('infobannerpositionabove', 'theme_boost_union', null, false),
                THEME_BOOST_UNION_SETTING_INFOBANNERPOSITION_BELOW =>
                        get_string('infobannerpositionbelow', 'theme_boost_union', null, false),
        ];

        // Create the hardcoded amount of information banners without code duplication.
        for ($i = 1; $i <= THEME_BOOST_UNION_SETTING_INFOBANNER_COUNT; $i++) {
            // Heading: Infobanner.
            $name = 'theme_boost_union/infobanner' . $i . 'heading';
            $title = get_string('infobannerheading', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_heading($name, $title, null);
            $tab->add($setting);

            // Setting: Infobanner enabled.
            $name = 'theme_boost_union/infobanner' . $i . 'enabled';
            $title = get_string('infobannerenabledsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('infobannerenabledsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_SELECT_NO,
                $yesnooption
            );
            $tab->add($setting);

            // Setting: Infobanner content.
            $name = 'theme_boost_union/infobanner' . $i . 'content';
            $title = get_string('infobannercontentsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('infobannercontentsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_confightmleditor($name, $title, $description, '');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'content',
                'theme_boost_union/infobanner' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Infobanner pages.
            $name = 'theme_boost_union/infobanner' . $i . 'pages';
            $title = get_string('infobannerpagessetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('infobannerpagessetting_desc', 'theme_boost_union', ['no' => $i], true);
            $description .= recommendation_manager::render_recommendation_notification('infobannerloginpagesidebyside/' . $i);
            $setting = new admin_setting_configmultiselect(
                $name,
                $title,
                $description,
                [$infobannerpages[THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_MY]],
                $infobannerpages
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'pages',
                'theme_boost_union/infobanner' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Infobanner bootstrap class.
            $name = 'theme_boost_union/infobanner' . $i . 'bsclass';
            $title = get_string('infobannerbsclasssetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string(
                'infobannerbsclasssetting_desc',
                'theme_boost_union',
                ['no' => $i, 'bootstrapnone' => get_string('bootstrapnone', 'theme_boost_union')],
                true
            );
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                'primary',
                $infobannerbsclasses
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'bsclass',
                'theme_boost_union/infobanner' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Infobanner order.
            $name = 'theme_boost_union/infobanner' . $i . 'order';
            $title = get_string('infobannerordersetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('infobannerordersetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                $i,
                $infobannerorders
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'order',
                'theme_boost_union/infobanner' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Infobanner position in relation to page header.
            $name = 'theme_boost_union/infobanner' . $i . 'position';
            $title = get_string('infobannerpositionsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('infobannerpositionsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_INFOBANNERPOSITION_ABOVE,
                $infobannerpositions
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'position',
                'theme_boost_union/infobanner' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Infobanner mode.
            $name = 'theme_boost_union/infobanner' . $i . 'mode';
            $title = get_string('infobannermodesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('infobannermodesetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_INFOBANNERMODE_PERPETUAL,
                $infobannermodes
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'mode',
                'theme_boost_union/infobanner' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Infobanner start time.
            $name = 'theme_boost_union/infobanner' . $i . 'start';
            $title = get_string('infobannerstartsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('infobannerstartsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configdatetime($name, $title, $description, 0);
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'start',
                'theme_boost_union/infobanner' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'start',
                'theme_boost_union/infobanner' . $i . 'mode',
                'neq',
                THEME_BOOST_UNION_SETTING_INFOBANNERMODE_TIMEBASED
            );

            // Setting: Infobanner end time.
            $name = 'theme_boost_union/infobanner' . $i . 'end';
            $title = get_string('infobannerendsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('infobannerendsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configdatetime($name, $title, $description, 0);
            $setting->set_not_before(
                'infobanner' . $i . 'start',
                get_string('infobannerendsetting_beforestart', 'theme_boost_union', ['no' => $i], true),
                [
                    'infobanner' . $i . 'enabled' => THEME_BOOST_UNION_SETTING_SELECT_YES,
                    'infobanner' . $i . 'mode' => THEME_BOOST_UNION_SETTING_INFOBANNERMODE_TIMEBASED,
                ]
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'end',
                'theme_boost_union/infobanner' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'end',
                'theme_boost_union/infobanner' . $i . 'mode',
                'neq',
                THEME_BOOST_UNION_SETTING_INFOBANNERMODE_TIMEBASED
            );

            // Setting: Infobanner dismissible.
            $name = 'theme_boost_union/infobanner' . $i . 'dismissible';
            $title = get_string('infobannerdismissiblesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('infobannerdismissiblesetting_desc', 'theme_boost_union', ['no' => $i], true);
            // Add Reset button if the info banner is already configured to be dismissible.
            if (get_config('theme_boost_union', 'infobanner' . $i . 'dismissible') == true) {
                $reseturl = new core\url(
                    '/theme/boost_union/settings_infobanner_resetdismissed.php',
                    ['sesskey' => sesskey(), 'no' => $i]
                );
                $description .= \core\output\html_writer::empty_tag('br');
                $description .= \core\output\html_writer::link(
                    $reseturl,
                    get_string('infobannerdismissresetbutton', 'theme_boost_union', ['no' => $i], true),
                    ['class' => 'btn btn-secondary mt-3', 'role' => 'button']
                );
            }
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_SELECT_NO,
                $yesnooption
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'dismissible',
                'theme_boost_union/infobanner' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
            $page->hide_if(
                'theme_boost_union/infobanner' . $i . 'dismissible',
                'theme_boost_union/infobanner' . $i . 'mode',
                'neq',
                THEME_BOOST_UNION_SETTING_INFOBANNERMODE_PERPETUAL
            );
        }

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Advertisement tiles.
        $tab = new admin_settingpage(
            'theme_boost_union_tiles',
            get_string('tilestab', 'theme_boost_union', null, true)
        );

        // Heading: Advertisement tiles general.
        $name = 'theme_boost_union/tilesgeneralheading';
        $title = get_string('tilesgeneralheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Position of the advertisement tiles on the frontpage.
        $tilefrontpagepositionoptions = [
                THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_FRONTPAGEPOSITION_BEFORE =>
                        get_string('tilefrontpagepositionsetting_before', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_FRONTPAGEPOSITION_AFTER =>
                        get_string('tilefrontpagepositionsetting_after', 'theme_boost_union'), ];
        $name = 'theme_boost_union/tilefrontpageposition';
        $title = get_string('tilefrontpagepositionsetting', 'theme_boost_union', null, true);
        $url = new core\url('/admin/settings.php', ['section' => 'frontpagesettings']);
        $description = get_string('tilefrontpagepositionsetting_desc', 'theme_boost_union', ['url' => $url], true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_FRONTPAGEPOSITION_BEFORE,
            $tilefrontpagepositionoptions
        );
        $tab->add($setting);

        // Setting: Number of advertisement tile columns per row.
        $tilecolumnsoptions = [];
        for ($i = 1; $i <= THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_COLUMN_COUNT; $i++) {
            $tilecolumnsoptions[$i] = $i;
        }
        $name = 'theme_boost_union/tilecolumns';
        $title = get_string('tilecolumnssetting', 'theme_boost_union', null, true);
        $description = get_string('tilecolumnssetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, 2, $tilecolumnsoptions);
        $tab->add($setting);

        // Setting: Advertisement tiles height.
        $name = 'theme_boost_union/tileheight';
        $title = get_string('tileheightsetting', 'theme_boost_union', null, true);
        $description = get_string('tileheightsetting_desc', 'theme_boost_union', null, true);
        $tileheightoptions = [
                THEME_BOOST_UNION_SETTING_HEIGHT_100PX => THEME_BOOST_UNION_SETTING_HEIGHT_100PX,
                THEME_BOOST_UNION_SETTING_HEIGHT_150PX => THEME_BOOST_UNION_SETTING_HEIGHT_150PX,
                THEME_BOOST_UNION_SETTING_HEIGHT_200PX => THEME_BOOST_UNION_SETTING_HEIGHT_200PX,
                THEME_BOOST_UNION_SETTING_HEIGHT_250PX => THEME_BOOST_UNION_SETTING_HEIGHT_250PX, ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_HEIGHT_150PX,
            $tileheightoptions
        );
        $tab->add($setting);

        // Prepare options for the order settings.
        $tilesorders = [];
        for ($i = 1; $i <= THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_COUNT; $i++) {
            $tilesorders[$i] = $i;
        }

        // Create the hardcoded amount of advertisement tiles without code duplication.
        for ($i = 1; $i <= THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_COUNT; $i++) {
            // Heading: Advertisement tile.
            $name = 'theme_boost_union/tile' . $i . 'heading';
            $title = get_string('tileheading', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_heading($name, $title, null);
            $tab->add($setting);

            // Setting: Advertisement tile enabled.
            $name = 'theme_boost_union/tile' . $i . 'enabled';
            $title = get_string('tileenabledsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tileenabledsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_SELECT_NO,
                $yesnooption
            );
            $tab->add($setting);

            // Setting: Advertisement tile title.
            $name = 'theme_boost_union/tile' . $i . 'title';
            $title = get_string('tiletitlesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tiletitlesetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configtext($name, $title, $description, '');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/tile' . $i . 'title',
                'theme_boost_union/tile' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Advertisement tile content.
            $name = 'theme_boost_union/tile' . $i . 'content';
            $title = get_string('tilecontentsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tilecontentsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_confightmleditor($name, $title, $description, '');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/tile' . $i . 'content',
                'theme_boost_union/tile' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Advertisement tile background image.
            $name = 'theme_boost_union/tile' . $i . 'backgroundimage';
            $title = get_string('tilebackgroundimagesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tilebackgroundimagesetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configstoredfile(
                $name,
                $title,
                $description,
                'tile' . $i . 'backgroundimage',
                0,
                ['maxfiles' => 1, 'accepted_types' => 'web_image']
            );
            $setting->set_updatedcallback('theme_reset_all_caches');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/tile' . $i . 'backgroundimage',
                'theme_boost_union/tile' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Advertisement tile background image position.
            $name = 'theme_boost_union/tile' . $i . 'backgroundimageposition';
            $title = get_string('tilebackgroundimagepositionsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tilebackgroundimagepositionsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $tilebackgroundimagepositionoptions = [
                    THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_CENTER =>
                            get_string('imageposition_center_center', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_TOP =>
                            get_string('imageposition_center_top', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_BOTTOM =>
                            get_string('imageposition_center_bottom', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_TOP =>
                            get_string('imageposition_left_top', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_CENTER =>
                            get_string('imageposition_left_center', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_BOTTOM =>
                            get_string('imageposition_left_bottom', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_TOP =>
                            get_string('imageposition_right_top', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_CENTER =>
                            get_string('imageposition_right_center', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_BOTTOM =>
                            get_string('imageposition_right_bottom', 'theme_boost_union'),
            ];
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_CENTER,
                $tilebackgroundimagepositionoptions
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/tile' . $i . 'backgroundimageposition',
                'theme_boost_union/tile' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Advertisement tile background image size.
            $name = 'theme_boost_union/tile' . $i . 'backgroundimagesize';
            $title = get_string('tilebackgroundimagesizesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tilebackgroundimagesizesetting_desc', 'theme_boost_union', ['no' => $i], true);
            $tilebackgroundimagesizeoptions = [
                    THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_AUTO =>
                            get_string('tilebackgroundimagesizesetting_auto', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_COVER =>
                            get_string('tilebackgroundimagesizesetting_cover', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_CONTAIN =>
                            get_string('tilebackgroundimagesizesetting_contain', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_90PERCENT =>
                        get_string('tilebackgroundimagesizesetting_90percent', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_75PERCENT =>
                        get_string('tilebackgroundimagesizesetting_75percent', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_50PERCENT =>
                        get_string('tilebackgroundimagesizesetting_50percent', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_25PERCENT =>
                        get_string('tilebackgroundimagesizesetting_25percent', 'theme_boost_union'),
            ];
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_AUTO,
                $tilebackgroundimagesizeoptions
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/tile' . $i . 'backgroundimagesize',
                'theme_boost_union/tile' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Advertisement tile content style.
            $name = 'theme_boost_union/tile' . $i . 'contentstyle';
            $title = get_string('tilecontentstylesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tilecontentstylesetting_desc', 'theme_boost_union', ['no' => $i], true);
            $tilecontentstyleoptions = [
                    THEME_BOOST_UNION_SETTING_CONTENTSTYLE_NOCHANGE =>
                            get_string('tilecontentstylesetting_nochange', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_CONTENTSTYLE_LIGHT =>
                            get_string('tilecontentstylesetting_light', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_CONTENTSTYLE_LIGHTSHADOW =>
                            get_string('tilecontentstylesetting_lightshadow', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_CONTENTSTYLE_DARK =>
                            get_string('tilecontentstylesetting_dark', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_CONTENTSTYLE_DARKSHADOW =>
                            get_string('tilecontentstylesetting_darkshadow', 'theme_boost_union'),
            ];
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_CONTENTSTYLE_NOCHANGE,
                $tilecontentstyleoptions
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/tile' . $i . 'contentstyle',
                'theme_boost_union/tile' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Advertisement tile link URL.
            $name = 'theme_boost_union/tile' . $i . 'link';
            $title = get_string('tilelinksetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tilelinksetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configtext($name, $title, $description, '', PARAM_URL);
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/tile' . $i . 'link',
                'theme_boost_union/tile' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Advertisement tile link title.
            $name = 'theme_boost_union/tile' . $i . 'linktitle';
            $title = get_string('tilelinktitlesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tilelinktitlesetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configtext($name, $title, $description, '');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/tile' . $i . 'linktitle',
                'theme_boost_union/tile' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Advertisement tile link target.
            $name = 'theme_boost_union/tile' . $i . 'linktarget';
            $title = get_string('tilelinktargetsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tilelinktargetsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $tilelinktargetnoptions = [
                    THEME_BOOST_UNION_SETTING_LINKTARGET_SAMEWINDOW =>
                            get_string('tilelinktargetsetting_samewindow', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_LINKTARGET_NEWTAB =>
                            get_string('tilelinktargetsetting_newtab', 'theme_boost_union'), ];
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_LINKTARGET_SAMEWINDOW,
                $tilelinktargetnoptions
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/tile' . $i . 'linktarget',
                'theme_boost_union/tile' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Advertisement tile order position.
            $name = 'theme_boost_union/tile' . $i . 'order';
            $title = get_string('tileordersetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('tileordersetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configselect($name, $title, $description, $i, $tilesorders);
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/tile' . $i . 'order',
                'theme_boost_union/tile' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
        }

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Slider.
        $tab = new admin_settingpage(
            'theme_boost_union_slider',
            get_string('slidertab', 'theme_boost_union', null, true)
        );

        // Heading: Slider general.
        $name = 'theme_boost_union/slidergeneralheading';
        $title = get_string('slidergeneralheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Position of the slider on the frontpage.
        $sliderfrontpagepositionoptions = [
                THEME_BOOST_UNION_SETTING_SLIDER_FRONTPAGEPOSITION_BEFOREBEFORE =>
                        get_string('sliderfrontpagepositionsetting_beforebefore', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SLIDER_FRONTPAGEPOSITION_BEFOREAFTER =>
                        get_string('sliderfrontpagepositionsetting_beforeafter', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SLIDER_FRONTPAGEPOSITION_AFTERBEFORE =>
                        get_string('sliderfrontpagepositionsetting_afterbefore', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SLIDER_FRONTPAGEPOSITION_AFTERAFTER =>
                        get_string('sliderfrontpagepositionsetting_afterafter', 'theme_boost_union'),
        ];
        $name = 'theme_boost_union/sliderfrontpageposition';
        $title = get_string('sliderfrontpagepositionsetting', 'theme_boost_union', null, true);
        $url = new core\url('/admin/settings.php', ['section' => 'frontpagesettings']);
        $description = get_string('sliderfrontpagepositionsetting_desc', 'theme_boost_union', ['url' => $url], true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SLIDER_FRONTPAGEPOSITION_BEFOREBEFORE,
            $sliderfrontpagepositionoptions
        );
        $tab->add($setting);

        // Setting: Enable arrow navigation.
        $name = 'theme_boost_union/sliderarrownav';
        $title = get_string('sliderarrownavsetting', 'theme_boost_union', null, true);
        $description = get_string('sliderarrownavsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $yesnooption
        );
        $tab->add($setting);

        // Setting: Enable slider indicator navigation.
        $name = 'theme_boost_union/sliderindicatornav';
        $title = get_string('sliderindicatornavsetting', 'theme_boost_union', null, true);
        $description = get_string('sliderindicatornavsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $yesnooption
        );
        $tab->add($setting);

        // Setting: Slider animation type.
        $slideranimationoptions = [
                THEME_BOOST_UNION_SETTING_SLIDER_ANIMATIONTYPE_FADE =>
                        get_string('slideranimationsetting_fade', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SLIDER_ANIMATIONTYPE_SLIDE =>
                        get_string('slideranimationsetting_slide', 'theme_boost_union'),
        ];
        $name = 'theme_boost_union/slideranimation';
        $title = get_string('slideranimationsetting', 'theme_boost_union', null, true);
        $description = get_string('slideranimationsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SLIDER_ANIMATIONTYPE_SLIDE,
            $slideranimationoptions
        );
        $tab->add($setting);

        // Setting: Slider variant.
        $name = 'theme_boost_union/slidervariant';
        $title = get_string('slidervariantsetting', 'theme_boost_union', null, true);
        $description = get_string('slidervariantsetting_desc', 'theme_boost_union', null, true);
        $slidervariantoptions = [
                THEME_BOOST_UNION_SETTING_SLIDER_VARIANT_LIGHT =>
                        get_string('slidervariantsetting_light', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SLIDER_VARIANT_DARK =>
                        get_string('slidervariantsetting_dark', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SLIDER_VARIANT_LIGHT,
            $slidervariantoptions
        );
        $tab->add($setting);

        // Setting: Slider interval speed.
        $name = 'theme_boost_union/sliderinterval';
        $title = get_string('sliderintervalsetting', 'theme_boost_union', null, true);
        $description = get_string('sliderintervalsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configtext($name, $title, $description, 5000, PARAM_INT, 6);
        $tab->add($setting);

        // Setting: Allow slider keyboard interaction.
        $name = 'theme_boost_union/sliderkeyboard';
        $title = get_string('sliderkeyboardsetting', 'theme_boost_union', null, true);
        $description = get_string('sliderkeyboardsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_YES,
            $yesnooption
        );
        $tab->add($setting);

        // Setting: Pause slider on mouseover.
        $name = 'theme_boost_union/sliderpause';
        $title = get_string('sliderpausesetting', 'theme_boost_union', null, true);
        $description = get_string('sliderpausesetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_YES,
            $yesnooption
        );
        $tab->add($setting);

        // Setting: Cycle through slides.
        $sliderrideoptions = [
                THEME_BOOST_UNION_SETTING_SLIDER_RIDE_ONPAGELOAD =>
                        get_string('sliderridesetting_onpageload', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SLIDER_RIDE_AFTERINTERACTION =>
                        get_string('sliderridesetting_afterinteraction', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SLIDER_RIDE_NEVER =>
                        get_string('sliderridesetting_never', 'theme_boost_union'),
        ];
        $name = 'theme_boost_union/sliderride';
        $title = get_string('sliderridesetting', 'theme_boost_union', null, true);
        $description = get_string('sliderridesetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SLIDER_RIDE_ONPAGELOAD,
            $sliderrideoptions
        );
        $tab->add($setting);

        // Setting: Continuously cycle through slides.
        $name = 'theme_boost_union/sliderwrap';
        $title = get_string('sliderwrapsetting', 'theme_boost_union', null, true);
        $description = get_string('sliderwrapsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_YES,
            $yesnooption
        );
        $tab->add($setting);

        // Prepare options for the order settings.
        $slidesorders = [];
        for ($i = 1; $i <= THEME_BOOST_UNION_SETTING_SLIDES_COUNT; $i++) {
            $slidesorders[$i] = $i;
        }

        // Create a hardcoded amount of slides without code duplication.
        for ($i = 1; $i <= THEME_BOOST_UNION_SETTING_SLIDES_COUNT; $i++) {
            // Heading: Slide.
            $name = 'theme_boost_union/slide' . $i . 'heading';
            $title = get_string('slideheading', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_heading($name, $title, null);
            $tab->add($setting);

            // Setting: Slide enabled.
            $name = 'theme_boost_union/slide' . $i . 'enabled';
            $title = get_string('slideenabledsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slideenabledsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_SELECT_NO,
                $yesnooption
            );
            $tab->add($setting);

            // Setting: Slide background image.
            $name = 'theme_boost_union/slide' . $i . 'backgroundimage';
            $title = get_string('slidebackgroundimagesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slidebackgroundimagesetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configstoredfile(
                $name,
                $title,
                $description,
                'slide' . $i . 'backgroundimage',
                0,
                ['maxfiles' => 1, 'accepted_types' => 'web_image']
            );
            $setting->set_updatedcallback('theme_reset_all_caches');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'backgroundimage',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Slide background image alt attribute.
            $name = 'theme_boost_union/slide' . $i . 'backgroundimagealt';
            $title = get_string('slidebackgroundimagealtsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slidebackgroundimagealtsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configtext($name, $title, $description, '');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'backgroundimagealt',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Slide caption.
            $name = 'theme_boost_union/slide' . $i . 'caption';
            $title = get_string('slidecaptionsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slidecaptionsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configtext($name, $title, $description, '');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'caption',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Slide content.
            $name = 'theme_boost_union/slide' . $i . 'content';
            $title = get_string('slidecontentsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slidecontentsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_confightmleditor($name, $title, $description, '');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'content',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Slide content style.
            $name = 'theme_boost_union/slide' . $i . 'contentstyle';
            $title = get_string('slidecontentstylesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slidecontentstylesetting_desc', 'theme_boost_union', ['no' => $i], true);
            $slidecontentstyleoptions = [
                    THEME_BOOST_UNION_SETTING_CONTENTSTYLE_NOCHANGE =>
                            get_string('slidecontentstylesetting_nochange', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_CONTENTSTYLE_LIGHT =>
                            get_string('slidecontentstylesetting_light', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_CONTENTSTYLE_LIGHTSHADOW =>
                            get_string('slidecontentstylesetting_lightshadow', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_CONTENTSTYLE_DARK =>
                            get_string('slidecontentstylesetting_dark', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_CONTENTSTYLE_DARKSHADOW =>
                            get_string('slidecontentstylesetting_darkshadow', 'theme_boost_union'),
            ];
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_CONTENTSTYLE_NOCHANGE,
                $slidecontentstyleoptions
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'contentstyle',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Slide link URL.
            $name = 'theme_boost_union/slide' . $i . 'link';
            $title = get_string('slidelinksetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slidelinksetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configtext($name, $title, $description, '', PARAM_URL);
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'link',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Slide link title.
            $name = 'theme_boost_union/slide' . $i . 'linktitle';
            $title = get_string('slidelinktitlesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slidelinktitlesetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configtext($name, $title, $description, '');
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'linktitle',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Slide link source.
            $name = 'theme_boost_union/slide' . $i . 'linksource';
            $title = get_string('slidelinksourcesetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slidelinksourcesetting_desc', 'theme_boost_union', ['no' => $i], true);
            $slidelinksourceoptions = [
                    THEME_BOOST_UNION_SETTING_SLIDER_LINKSOURCE_BOTH =>
                            get_string('slidelinksourcesetting_both', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_SLIDER_LINKSOURCE_IMAGE =>
                            get_string('slidelinksourcesetting_image', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_SLIDER_LINKSOURCE_TEXT =>
                            get_string('slidelinksourcesetting_text', 'theme_boost_union'),
            ];
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_SLIDER_LINKSOURCE_BOTH,
                $slidelinksourceoptions
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'linksource',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Slide link target.
            $name = 'theme_boost_union/slide' . $i . 'linktarget';
            $title = get_string('slidelinktargetsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slidelinktargetsetting_desc', 'theme_boost_union', ['no' => $i], true);
            $slidelinktargetnoptions = [
                    THEME_BOOST_UNION_SETTING_LINKTARGET_SAMEWINDOW =>
                            get_string('slidelinktargetsetting_samewindow', 'theme_boost_union'),
                    THEME_BOOST_UNION_SETTING_LINKTARGET_NEWTAB =>
                            get_string('slidelinktargetsetting_newtab', 'theme_boost_union'), ];
            $setting = new admin_setting_configselect(
                $name,
                $title,
                $description,
                THEME_BOOST_UNION_SETTING_LINKTARGET_SAMEWINDOW,
                $slidelinktargetnoptions
            );
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'linktarget',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Slide order position.
            $name = 'theme_boost_union/slide' . $i . 'order';
            $title = get_string('slideordersetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slideordersetting_desc', 'theme_boost_union', ['no' => $i], true);
            $setting = new admin_setting_configselect($name, $title, $description, $i, $slidesorders);
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'order',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );

            // Setting: Slide interval.
            $name = 'theme_boost_union/slide' . $i . 'interval';
            $title = get_string('slideintervalsetting', 'theme_boost_union', ['no' => $i], true);
            $description = get_string('slideintervalsetting_desc', 'theme_boost_union', ['no' => $i], true);
            // Here, we us a regex instead of PARAM_INT to allow an empty value (which means using the default interval) as well.
            $setting = new admin_setting_configtext($name, $title, $description, '', '/^\d*$/', 6);
            $tab->add($setting);
            $page->hide_if(
                'theme_boost_union/slide' . $i . 'interval',
                'theme_boost_union/slide' . $i . 'enabled',
                'neq',
                THEME_BOOST_UNION_SETTING_SELECT_YES
            );
        }

        // Add tab to settings page.
        $page->add($tab);

        // Add settings page to the admin settings category.
        $ADMIN->add('theme_boost_union', $page);


        // Create Functionality settings page with tabs and tertiary navigation
        // (and allow users with the theme/boost_union:configure capability to access it).
        $page = new admin_settingspage_tabs_with_tertiary(
            'theme_boost_union_functionality',
            get_string('configtitlefunctionality', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );

        // Tab: Courses.
        $tab = new admin_settingpage(
            'theme_boost_union_functionality_courses',
            get_string('coursestab', 'theme_boost_union', null, true)
        );

        // Heading: Course related hints for teachers.
        $name = 'theme_boost_union/courserelatedhintsforteachersheading';
        $title = get_string('courserelatedhintsforteachersheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Show hint for switched role.
        $name = 'theme_boost_union/showswitchedroleincourse';
        $title = get_string('showswitchedroleincoursesetting', 'theme_boost_union', null, true);
        $description = get_string('showswitchedroleincoursesetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Show hint in hidden courses.
        $name = 'theme_boost_union/showhintcoursehidden';
        $title = get_string('showhintcoursehiddensetting', 'theme_boost_union', null, true);
        $description = get_string('showhintcoursehiddensetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Setting: Show hint for forum notifications in hidden courses.
        $name = 'theme_boost_union/showhintforumnotifications';
        $title = get_string('showhintforumnotificationssetting', 'theme_boost_union', null, true);
        $description = get_string('showhintforumnotificationssetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/showhintforumnotifications',
            'theme_boost_union/showhintcoursehidden',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Show hint for self enrolment without enrolment key.
        $name = 'theme_boost_union/showhintcourseselfenrol';
        $title = get_string('showhintcourseselfenrolsetting', 'theme_boost_union', null, true);
        $description = get_string('showhintcourseselfenrolsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Setting: Show hint for guest enrolment.
        $name = 'theme_boost_union/showhintcourseguestenrol';
        $title = get_string('showhintcourseguestenrolsetting', 'theme_boost_union', null, true);
        $description = get_string('showhintcourseguestenrolsetting_desc', 'theme_boost_union', null, true) . '<br />' .
                get_string('showhintcourseguestenrolsetting_note', 'theme_boost_union', null, true);
        $guestaccessoptions = [
                THEME_BOOST_UNION_SETTING_SELECT_NO =>
                        get_string('no'),
                THEME_BOOST_UNION_SETTING_GUESTACCESSHINT_WITHOUTPASSWORD =>
                        get_string('showhintcourseguestenrolsetting_withoutpassword', 'theme_boost_union', null, true),
                THEME_BOOST_UNION_SETTING_GUESTACCESSHINT_ALWAYS =>
                        get_string('showhintcourseguestenrolsetting_always', 'theme_boost_union', null, true),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $guestaccessoptions
        );
        $tab->add($setting);

        // Heading: Course related hints for students.
        $name = 'theme_boost_union/courserelatedhintsforstudentsheading';
        $title = get_string('courserelatedhintsforstudentsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Show hint guest for access.
        $name = 'theme_boost_union/showhintcourseguestaccess';
        $title = get_string('showhintcoursguestaccesssetting', 'theme_boost_union', null, true);
        $description = get_string('showhintcourseguestaccesssetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);


        // Tab: Administration.
        $tab = new admin_settingpage(
            'theme_boost_union_functionality_administration',
            get_string('administrationtab', 'theme_boost_union', null, true)
        );

        // Heading: Course management.
        $name = 'theme_boost_union/coursemanagementheading';
        $title = get_string('coursemanagementheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Prepare course management page URL.
        $coursemgnturl = new core\url('/course/management.php');

        // Setting: Show view course icon in course management.
        $name = 'theme_boost_union/showviewcourseiconincoursemgnt';
        $title = get_string('showviewcourseiconincoursemgntsetting', 'theme_boost_union', null, true);
        $description = get_string(
            'showviewcourseiconincoursemgntsesetting_desc',
            'theme_boost_union',
            $coursemgnturl->out(),
            true
        );
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $tab->add($setting);

        // Add tab to settings page.
        $page->add($tab);

        // Add settings page to the admin settings category.
        $ADMIN->add('theme_boost_union', $page);


        // Create Accessibility settings page with tabs and tertiary navigation
        // (and allow users with the theme/boost_union:configure capability to access it).
        $page = new admin_settingspage_tabs_with_tertiary(
            'theme_boost_union_accessibility',
            get_string('configtitleaccessibility', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );

        // Tab: Declaration.
        $tab = new admin_settingpage(
            'theme_boost_union_content_accessibilitydeclaration',
            get_string('accessibilitydeclarationtab', 'theme_boost_union', null, true)
        );

        // Heading: Declaration of accessibility page.
        $name = 'theme_boost_union/accessibilityheading';
        $title = get_string('accessibilitydeclarationheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Enable Declaration of accessibility page.
        $name = 'theme_boost_union/enableaccessibilitydeclaration';
        $title = get_string('enableaccessibilitydeclarationsetting', 'theme_boost_union', null, true);
        $staticpagesurl = new \core\url(
            '/admin/settings.php',
            ['section' => 'theme_boost_union_content'],
            'theme_boost_union_content_staticpages'
        );
        $description = get_string(
            'enableaccessibilitydeclarationsetting_desc',
            'theme_boost_union',
            ['url' => $staticpagesurl],
            true
        );
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $yesnooption
        );
        $tab->add($setting);

        // Setting: Declaration of accessibility page content.
        $name = 'theme_boost_union/accessibilitydeclarationcontent';
        $title = get_string('accessibilitydeclarationcontentsetting', 'theme_boost_union', null, true);
        $description = get_string('accessibilitydeclarationcontentsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_confightmleditor($name, $title, $description, '');
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/accessibilitydeclarationcontent',
            'theme_boost_union/enableaccessibilitydeclaration',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Declaration of accessibility page title.
        $name = 'theme_boost_union/accessibilitydeclarationpagetitle';
        $title = get_string('accessibilitydeclarationpagetitlesetting', 'theme_boost_union', null, true);
        $description = get_string('accessibilitydeclarationpagetitlesetting_desc', 'theme_boost_union', null, true);
        $default = get_string('accessibilitydeclarationpagetitledefault', 'theme_boost_union', null, true);
        $setting = new admin_setting_configtext($name, $title, $description, $default);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/accessibilitydeclarationpagetitle',
            'theme_boost_union/enableaccessibilitydeclaration',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Declaration of accessibility page link position.
        $name = 'theme_boost_union/accessibilitydeclarationlinkposition';
        $title = get_string('accessibilitydeclarationlinkpositionsetting', 'theme_boost_union', null, true);
        $pageurl = accessibility::get_accessibility_link('declaration');
        $description = get_string(
            'accessibilitydeclarationlinkpositionsetting_desc',
            'theme_boost_union',
            ['url' => $pageurl],
            true
        );
        $linkpositionoption =
                // Don't use string lazy loading (= false) because the string will be directly used and would produce a
                // PHP warning otherwise.
                [THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_NONE =>
                        get_string('accessibilitydeclarationlinkpositionnone', 'theme_boost_union', null, false),
                        THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_FOOTNOTE =>
                                get_string('accessibilitydeclarationlinkpositionfootnote', 'theme_boost_union', null, false),
                        THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_FOOTER =>
                                get_string('accessibilitydeclarationlinkpositionfooter', 'theme_boost_union', null, false),
                        THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_BOTH =>
                                get_string('accessibilitydeclarationlinkpositionboth', 'theme_boost_union', null, false), ];
        $default = 'none';
        $setting = new admin_setting_configselect($name, $title, $description, $default, $linkpositionoption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/accessibilitydeclarationlinkposition',
            'theme_boost_union/enableaccessibilitydeclaration',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Add tab to settings page.
        $page->add($tab);

        // Tab: Support.
        $tab = new admin_settingpage(
            'theme_boost_union_content_accessibilitysupport',
            get_string('accessibilitysupporttab', 'theme_boost_union', null, true)
        );

        // Heading: Accessibility support page.
        $name = 'theme_boost_union/accessibilitysupportheading';
        $title = get_string('accessibilitysupportheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Enable accessibility support page.
        $name = 'theme_boost_union/enableaccessibilitysupport';
        $title = get_string('enableaccessibilitysupportsetting', 'theme_boost_union', null, true);
        $sitesupporturl = new \core\url('/user/contactsitesupport.php');
        $description = get_string(
            'enableaccessibilitysupportsetting_desc',
            'theme_boost_union',
            ['url' => $sitesupporturl],
            true
        );
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $yesnooption
        );
        $tab->add($setting);

        // Setting: Accessibility support page content.
        $name = 'theme_boost_union/accessibilitysupportcontent';
        $title = get_string('accessibilitysupportcontentsetting', 'theme_boost_union', null, true);
        $description = get_string('accessibilitysupportcontentsetting_desc', 'theme_boost_union', null, true);
        $default = get_string('accessibilitysupportcontentdefault', 'theme_boost_union', null, true);
        $setting = new admin_setting_confightmleditor($name, $title, $description, $default);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/accessibilitysupportcontent',
            'theme_boost_union/enableaccessibilitysupport',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Accessibility support page title.
        $name = 'theme_boost_union/accessibilitysupportpagetitle';
        $title = get_string('accessibilitysupportpagetitlesetting', 'theme_boost_union', null, true);
        $description = get_string('accessibilitysupportpagetitlesetting_desc', 'theme_boost_union', null, true);
        $default = get_string('accessibilitysupportpagetitledefault', 'theme_boost_union', null, true);
        $setting = new admin_setting_configtext($name, $title, $description, $default);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/accessibilitysupportpagetitle',
            'theme_boost_union/enableaccessibilitysupport',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Accessibility support page link position.
        $name = 'theme_boost_union/accessibilitysupportlinkposition';
        $title = get_string('accessibilitysupportlinkpositionsetting', 'theme_boost_union', null, true);
        $pageurl = accessibility::get_accessibility_link('support');
        $description = get_string(
            'accessibilitysupportlinkpositionsetting_desc',
            'theme_boost_union',
            ['url' => $pageurl],
            true
        );
        $linkpositionoption =
                // Don't use string lazy loading (= false) because the string will be directly used and would produce a
                // PHP warning otherwise.
                [THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_NONE =>
                        get_string('accessibilitysupportlinkpositionnone', 'theme_boost_union', null, false),
                        THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_FOOTNOTE =>
                                get_string('accessibilitysupportlinkpositionfootnote', 'theme_boost_union', null, false),
                        THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_FOOTER =>
                                get_string('accessibilitysupportlinkpositionfooter', 'theme_boost_union', null, false),
                        THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_BOTH =>
                                get_string('accessibilitysupportlinkpositionboth', 'theme_boost_union', null, false), ];
        $default = 'none';
        $setting = new admin_setting_configselect($name, $title, $description, $default, $linkpositionoption);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/accessibilitysupportlinkposition',
            'theme_boost_union/enableaccessibilitysupport',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Allow accessibility support page without login.
        $name = 'theme_boost_union/allowaccessibilitysupportwithoutlogin';
        $title = get_string('allowaccessibilitysupportwithoutlogin', 'theme_boost_union', null, true);
        $description = get_string('allowaccessibilitysupportwithoutlogin_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $yesnooption
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/allowaccessibilitysupportwithoutlogin',
            'theme_boost_union/enableaccessibilitysupport',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Enable accessibility button.
        $name = 'theme_boost_union/enableaccessibilitysupportfooterbutton';
        $title = get_string('enableaccessibilitysupportfooterbuttonsetting', 'theme_boost_union', null, true);
        $description = get_string('enableaccessibilitysupportfooterbuttonsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $yesnooption
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/enableaccessibilitysupportfooterbutton',
            'theme_boost_union/enableaccessibilitysupport',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Allow anonymous support page submissions.
        $name = 'theme_boost_union/allowanonymoussubmits';
        $title = get_string('allowanonymoussubmitssetting', 'theme_boost_union', null, true);
        $description = get_string('allowanonymoussubmitssetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NO,
            $yesnooption
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/allowanonymoussubmits',
            'theme_boost_union/enableaccessibilitysupport',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Allow sending technical information along.
        $name = 'theme_boost_union/allowsendtechinfoalong';
        $title = get_string('allowsendtechinfoalongsetting', 'theme_boost_union', null, true);
        $description = get_string('allowsendtechinfoalongsetting_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_YES,
            $yesnooption
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/allowsendtechinfoalong',
            'theme_boost_union/enableaccessibilitysupport',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Accessibility support user email.
        $name = 'theme_boost_union/accessibilitysupportusermail';
        $title = get_string('accessibilitysupportusermail', 'theme_boost_union', null, true);
        $sitesupportsettingsurl = new \core\url('/admin/settings.php', ['section' => 'supportcontact']);
        $description = get_string(
            'accessibilitysupportusermail_desc',
            'theme_boost_union',
            ['url' => $sitesupportsettingsurl],
            true
        );
        $setting = new admin_setting_configtext($name, $title, $description, '', PARAM_EMAIL);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/accessibilitysupportusermail',
            'theme_boost_union/enableaccessibilitysupport',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Accessibility support page screenreader title.
        $name = 'theme_boost_union/accessibilitysupportpagesrlinktitle';
        $title = get_string('accessibilitysupportpagesrlinktitlesetting', 'theme_boost_union', null, true);
        $description = get_string('accessibilitysupportpagesrlinktitlesetting_desc', 'theme_boost_union', null, true);
        $default = get_string('accessibilitysupportpagesrlinktitledefault', 'theme_boost_union', null, true);
        $setting = new admin_setting_configtext($name, $title, $description, $default);
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/accessibilitysupportpagesrlinktitle',
            'theme_boost_union/enableaccessibilitysupport',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Setting: Add re-captcha to accessibility support page.
        $name = 'theme_boost_union/accessibilitysupportrecaptcha';
        $title = get_string('accessibilitysupportrecaptcha', 'theme_boost_union', null, true);
        $authsettingsurl = new \core\url('/admin/settings.php', ['section' => 'manageauths']);
        $supportformsurl = new \core\url('/user/contactsitesupport.php');
        $description = get_string(
            'accessibilitysupportrecaptcha_desc',
            'theme_boost_union',
            ['settings' => $authsettingsurl, 'support' => $supportformsurl],
            true
        );
        $accessibilitysupportrecaptchaoptions = [
                THEME_BOOST_UNION_SETTING_SELECT_NEVER =>
                        get_string('never', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SELECT_ALWAYS =>
                        get_string('always', 'theme_boost_union'),
                THEME_BOOST_UNION_SETTING_SELECT_ONLYGUESTSANDNONLOGGEDIN =>
                        get_string('forguestsonly', 'theme_boost_union'),
        ];
        $setting = new admin_setting_configselect(
            $name,
            $title,
            $description,
            THEME_BOOST_UNION_SETTING_SELECT_NEVER,
            $accessibilitysupportrecaptchaoptions
        );
        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/accessibilitysupportrecaptcha',
            'theme_boost_union/enableaccessibilitysupport',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Add tab to settings page.
        $page->add($tab);

        // Add settings page to the admin settings category.
        $ADMIN->add('theme_boost_union', $page);

        // If we are on MWP (regardless if the extension is present).
        if (\theme_boost_union\local\mwp::core_present() == true) {
            // Create external pages again to make it show in the MWP settings tree as well as
            // MWP does not recognize the external page for some reason.
            $flavourspage = new admin_externalpage(
                'theme_boost_union_flavours',
                get_string('configtitleflavours', 'theme_boost_union', null, true),
                new core\url('/theme/boost_union/flavours/overview.php'),
                'theme/boost_union:configure'
            );
            $ADMIN->add('theme_boost_union', $flavourspage);
        }

        // Create SCSS snippets settings page with tabs (and external pages).
        // (and allow users with the theme/boost_union:configure capability to access it).
        $page = new admin_settingspage_tabs_with_external_and_tertiary(
            'theme_boost_union_snippets',
            get_string('configtitlesnippets', 'theme_boost_union', null, true),
            'theme/boost_union:configure'
        );

        // Create SCSS snippets overview tab
        // (and allow users with the theme/boost_union:configure capability to access it).
        $tab = new admin_externalpage_in_tab(
            'theme_boost_union_snippets_overview',
            get_string('snippetsoverview', 'theme_boost_union', null, true),
            new core\url('/theme/boost_union/snippets/overview.php'),
            'theme/boost_union:configure'
        );

        // Add tab to settings page.
        $page->add($tab);

        // Tab: SCSS snippets settings.
        $tab = new admin_settingpage(
            'theme_boost_union_snippets_settings',
            get_string('snippetssettings', 'theme_boost_union', null, true)
        );

        // Heading: Built-in snippets.
        $name = 'theme_boost_union/builtinsnippetsheading';
        $title = get_string('snippetsbuiltinsnippetsheading', 'theme_boost_union', null, true);
        $setting = new admin_setting_heading($name, $title, null);
        $tab->add($setting);

        // Setting: Enable built-in snippets.
        $name = 'theme_boost_union/enablebuiltinsnippets';
        $title = get_string('enablebuiltinsnippets', 'theme_boost_union', null, true);
        $description = get_string('enablebuiltinsnippets_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Heading: Uploaded snippets.
        $name = 'theme_boost_union/uploadedsnippetsheading';
        $title = get_string('snippetsuploadedsnippetsheading', 'theme_boost_union', null, true);
        $notificationurl = 'https://github.com/moodle-an-hochschulen/moodle-theme_boost_union_snippets';
        $notification = new \core\output\notification(
            get_string('snippetsuploadedsnippetsheading_desc', 'theme_boost_union', $notificationurl),
            \core\output\notification::NOTIFY_INFO,
            false
        );
        $description = $OUTPUT->render($notification);
        $setting = new admin_setting_heading($name, $title, $description);
        $tab->add($setting);

        // Setting: Enable uploaded snippets.
        $name = 'theme_boost_union/enableuploadedsnippets';
        $title = get_string('enableuploadedsnippets', 'theme_boost_union', null, true);
        $description = get_string('enableuploadedsnippets_desc', 'theme_boost_union', null, true);
        $setting = new admin_setting_configselect($name, $title, $description, THEME_BOOST_UNION_SETTING_SELECT_NO, $yesnooption);
        $setting->set_updatedcallback('theme_reset_all_caches');
        $tab->add($setting);

        // Setting: Uploaded snippets.
        $name = 'theme_boost_union/uploadedsnippets';
        $title = get_string('uploadedsnippets', 'theme_boost_union', null, true);
        $snippetrepourl = 'https://github.com/moodle-an-hochschulen/moodle-theme_boost_union_snippets';
        $description = get_string('uploadedsnippets_desc', 'theme_boost_union', ['url' => $snippetrepourl], true);
        $uploadedsnippetsextensions = array_map(function ($item) {
            return '.' . $item;
        }, snippets::ALLOWED_PREVIEW_FILE_EXTENSIONS);
        ;
        $uploadedsnippetsextensions[] = '.scss';
        $uploadedsnippetsextensions[] = '.zip';
        $setting = new admin_setting_configstoredfilealwayscallback(
            $name,
            $title,
            $description,
            'uploadedsnippets',
            0,
            ['maxfiles' => -1, 'subdirs' => 0, 'accepted_types' => $uploadedsnippetsextensions]
        );
        $setting->set_updatedcallback('theme_boost_union_parse_uploaded_sippets');

        $tab->add($setting);
        $page->hide_if(
            'theme_boost_union/uploadedsnippets',
            'theme_boost_union/enableuploadedsnippets',
            'neq',
            THEME_BOOST_UNION_SETTING_SELECT_YES
        );

        // Add tab to settings page.
        $page->add($tab);

        // Add settings page to the admin settings category.
        $ADMIN->add('theme_boost_union', $page);

        // If we are on MWP (regardless if the extension is present).
        if (\theme_boost_union\local\mwp::core_present() == true) {
            // Create external pages again to make it show in the MWP settings tree as well as
            // MWP does not recognize the external page for some reason.
            $smartmenuspage = new admin_externalpage(
                'theme_boost_union_smartmenus',
                get_string('smartmenus', 'theme_boost_union', null, true),
                new core\url('/theme/boost_union/smartmenus/menus.php'),
                'theme/boost_union:configure'
            );
            $ADMIN->add('theme_boost_union', $smartmenuspage);

            $recommendationspage = new admin_externalpage(
                'theme_boost_union_recommendations',
                get_string('recommendations', 'theme_boost_union', null, true),
                new core\url('/theme/boost_union/recommendations/overview.php'),
                'theme/boost_union:configure'
            );
            $ADMIN->add('theme_boost_union', $recommendationspage);
        }
    }

    // Add JS to remember the active admin tab to the page.
    $PAGE->requires->js_call_amd('theme_boost_union/admintabs', 'init');

    // Add JS to merge each light mode setting and its dark mode counterpart into one row with dark mode tabs.
    $PAGE->requires->js_call_amd('theme_boost_union/darkmodetabs', 'init');
}
