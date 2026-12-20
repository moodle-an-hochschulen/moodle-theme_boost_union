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
 * Theme Boost Union - Library
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Constants which are use throughout this theme.
define('THEME_BOOST_UNION_SETTING_SELECT_YES', 'yes');
define('THEME_BOOST_UNION_SETTING_SELECT_NO', 'no');

define('THEME_BOOST_UNION_SETTING_SELECT_NOCHANGE', 'nochange');

define('THEME_BOOST_UNION_SETTING_USEGLOBAL', 'useglobal');

define('THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_NONE', 'none');
define('THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_FOOTNOTE', 'footnote');
define('THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_FOOTER', 'footer');
define('THEME_BOOST_UNION_SETTING_STATICPAGELINKPOSITION_BOTH', 'both');

define('THEME_BOOST_UNION_SETTING_HIDENODESPRIMARYNAVIGATION_HOME', 'home');
define('THEME_BOOST_UNION_SETTING_HIDENODESPRIMARYNAVIGATION_MYHOME', 'myhome');
define('THEME_BOOST_UNION_SETTING_HIDENODESPRIMARYNAVIGATION_MYCOURSES', 'courses');
define('THEME_BOOST_UNION_SETTING_HIDENODESPRIMARYNAVIGATION_SITEADMIN', 'siteadminnode');
define('THEME_BOOST_UNION_SETTING_HIDENODESPRIMARYNAVIGATION_CALENDAR', 'calendar');

define('THEME_BOOST_UNION_SETTING_INFOBANNER_COUNT', 5);
define('THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_MY', 'mydashboard');
define('THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_MYCOURSES', 'mycourses');
define('THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_SITEHOME', 'frontpage');
define('THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_COURSE', 'course');
define('THEME_BOOST_UNION_SETTING_INFOBANNERPAGES_LOGIN', 'login');
define('THEME_BOOST_UNION_SETTING_INFOBANNERMODE_PERPETUAL', 'perp');
define('THEME_BOOST_UNION_SETTING_INFOBANNERMODE_TIMEBASED', 'time');
define('THEME_BOOST_UNION_SETTING_INFOBANNERPOSITION_ABOVE', 'above');
define('THEME_BOOST_UNION_SETTING_INFOBANNERPOSITION_BELOW', 'below');

define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_COUNT', 12);
define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_COLUMN_COUNT', 4);
define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_FRONTPAGEPOSITION_BEFORE', 1);
define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_FRONTPAGEPOSITION_AFTER', 2);
define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_AUTO', 'auto');
define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_CONTAIN', 'contain');
define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_COVER', 'cover');
define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_90PERCENT', '90%');
define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_75PERCENT', '75%');
define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_50PERCENT', '50%');
define('THEME_BOOST_UNION_SETTING_ADVERTISEMENTTILES_BACKGROUNDSIZE_25PERCENT', '25%');

define('THEME_BOOST_UNION_SETTING_SLIDES_COUNT', 6);
define('THEME_BOOST_UNION_SETTING_SLIDER_ANIMATIONTYPE_SLIDE', 1);
define('THEME_BOOST_UNION_SETTING_SLIDER_ANIMATIONTYPE_FADE', 2);
define('THEME_BOOST_UNION_SETTING_SLIDER_FRONTPAGEPOSITION_BEFOREBEFORE', 1);
define('THEME_BOOST_UNION_SETTING_SLIDER_FRONTPAGEPOSITION_BEFOREAFTER', 2);
define('THEME_BOOST_UNION_SETTING_SLIDER_FRONTPAGEPOSITION_AFTERBEFORE', 3);
define('THEME_BOOST_UNION_SETTING_SLIDER_FRONTPAGEPOSITION_AFTERAFTER', 4);
define('THEME_BOOST_UNION_SETTING_SLIDER_RIDE_ONPAGELOAD', 0);
define('THEME_BOOST_UNION_SETTING_SLIDER_RIDE_AFTERINTERACTION', 1);
define('THEME_BOOST_UNION_SETTING_SLIDER_RIDE_NEVER', 2);
define('THEME_BOOST_UNION_SETTING_SLIDER_LINKSOURCE_BOTH', 0);
define('THEME_BOOST_UNION_SETTING_SLIDER_LINKSOURCE_IMAGE', 1);
define('THEME_BOOST_UNION_SETTING_SLIDER_LINKSOURCE_TEXT', 2);
define('THEME_BOOST_UNION_SETTING_SLIDER_VARIANT_LIGHT', 'light');
define('THEME_BOOST_UNION_SETTING_SLIDER_VARIANT_DARK', 'dark');

define('THEME_BOOST_UNION_SETTING_HEIGHT_100PX', '100px');
define('THEME_BOOST_UNION_SETTING_HEIGHT_150PX', '150px');
define('THEME_BOOST_UNION_SETTING_HEIGHT_200PX', '200px');
define('THEME_BOOST_UNION_SETTING_HEIGHT_250PX', '250px');

define('THEME_BOOST_UNION_SETTING_COURSEOVERVIEWIMAGESOURCE_COURSEPLUSPATTERN', 'coursepluspattern');
define('THEME_BOOST_UNION_SETTING_COURSEOVERVIEWIMAGESOURCE_COURSEPLUSFALLBACK', 'courseplusfallback');

define('THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_CENTER', 'center center');
define('THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_TOP', 'center top');
define('THEME_BOOST_UNION_SETTING_IMAGEPOSITION_CENTER_BOTTOM', 'center bottom');
define('THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_TOP', 'left top');
define('THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_CENTER', 'left center');
define('THEME_BOOST_UNION_SETTING_IMAGEPOSITION_LEFT_BOTTOM', 'left bottom');
define('THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_TOP', 'right top');
define('THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_CENTER', 'right center');
define('THEME_BOOST_UNION_SETTING_IMAGEPOSITION_RIGHT_BOTTOM', 'right bottom');

define('THEME_BOOST_UNION_SETTING_COURSEHEADERLAYOUT_STACKED', 'stacked');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERLAYOUT_HEADINGABOVE', 'headingabove');

define('THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_COURSEPLUSGLOBAL', 'courseplusglobal');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_COURSENOGLOBAL', 'coursenoglobal');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSGLOBAL', 'dedicatedplusglobal');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDNOGLOBAL', 'dedicatednoglobal');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSCOURSEPLUSGLOBAL', 'dedicatedpluscourseplusfallback');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_DEDICATEDPLUSCOURSENOGLOBAL', 'dedicatedpluscoursenofallback');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGESOURCE_GLOBAL', 'global');

define('THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGEREQUIREMENT_STANDARDONLY', 'standardonly');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERIMAGEREQUIREMENT_ENHANCEDWITHOUTIMAGE', 'enhancedwithoutimage');

define('THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBORDER_NONE', 'none');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBORDER_GREY', 'grey');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBORDER_BRANDCOLOR', 'brandcolor');

define('THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_TRANSPARENT', 'transparent');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_WHITE', 'white');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_LIGHTGREY', 'lightgrey');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_LIGHTBRANDCOLOR', 'lightbrandcolor');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_BRANDCOLORGRADIENTLIGHT', 'brandcolorgradientlight');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERCANVASBACKGROUND_BRANDCOLORGRADIENTFULL', 'brandcolorgradientfull');

define('THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_LIGHT', 'light');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_LIGHTSHADOW', 'lightshadow');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_LIGHTBG', 'lightbg');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_DARK', 'dark');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_DARKSHADOW', 'darkshadow');
define('THEME_BOOST_UNION_SETTING_COURSEHEADERTEXTONIMAGESTYLE_DARKBG', 'darkbg');

define('THEME_BOOST_UNION_SETTING_COMPLETIONINFOPOSITION_STARTOFLINE', 'startofline');
define('THEME_BOOST_UNION_SETTING_COMPLETIONINFOPOSITION_ENDOFLINE', 'endofline');
define('THEME_BOOST_UNION_SETTING_COMPLETIONINFOPOSITION_ICONCOLOR', 'iconcolor');

define('THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_COLLAPSIBLEEXPANDED', 'collapsibleexpanded');
define('THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_COLLAPSIBLECOLLAPSED', 'collapsiblecollapsed');
define('THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_NOTCOLLAPSIBLE', 'notcollapsible');
define('THEME_BOOST_UNION_SETTING_SECTIONAPPEARANCE_HIDDEN', 'hidden');

define('THEME_BOOST_UNION_SETTING_CONTENTSTYLE_NOCHANGE', 'nochange');
define('THEME_BOOST_UNION_SETTING_CONTENTSTYLE_LIGHT', 'light');
define('THEME_BOOST_UNION_SETTING_CONTENTSTYLE_LIGHTSHADOW', 'lightshadow');
define('THEME_BOOST_UNION_SETTING_CONTENTSTYLE_DARK', 'dark');
define('THEME_BOOST_UNION_SETTING_CONTENTSTYLE_DARKSHADOW', 'darkshadow');

define('THEME_BOOST_UNION_SETTING_LINKTARGET_SAMEWINDOW', 'same');
define('THEME_BOOST_UNION_SETTING_LINKTARGET_NEWTAB', 'new');

define('THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_SIDEBYSIDE', 'sidebyside');
define('THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_LEGACY', 'legacy');

define('THEME_BOOST_UNION_SETTING_LOGINFORMPOS_CENTER', 'center');
define('THEME_BOOST_UNION_SETTING_LOGINFORMPOS_LEFT', 'left');
define('THEME_BOOST_UNION_SETTING_LOGINFORMPOS_RIGHT', 'right');
define('THEME_BOOST_UNION_SETTING_LOGINFORMPOS_SEMILEFT', 'semileft');
define('THEME_BOOST_UNION_SETTING_LOGINFORMPOS_SEMIRIGHT', 'semiright');

define('THEME_BOOST_UNION_SETTING_LOGINLAYOUT_VERTICAL', 'vertical');
define('THEME_BOOST_UNION_SETTING_LOGINLAYOUT_TABS', 'tabs');
define('THEME_BOOST_UNION_SETTING_LOGINLAYOUT_ACCORDION', 'accordion');

define('THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_NONE', 'none');
define('THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_MARGIN', 'margin');
define('THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_LINE', 'line');
define('THEME_BOOST_UNION_SETTING_LOGINDIVIDERTYPE_LINEWITHOR', 'linewithor');

define('THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_LOGOHEADINGTAGLINE', 'logoheadingtagline');
define('THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_LOGOHEADING', 'logoheading');
define('THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_LOGOTAGLINE', 'logotagline');
define('THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADINGTAGLINE', 'headingtagline');
define('THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_HEADING', 'heading');
define('THEME_BOOST_UNION_SETTING_LOGINPAGEBRAND_TAGLINE', 'tagline');

define('THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_LOGINTOFULLNAME', 'logintofullname');
define('THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_LOGINTOSHORTNAME', 'logintoshortname');
define('THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_WELCOMETOFULLNAME', 'welcometofullname');
define('THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_WELCOMETOSHORTNAME', 'welcometoshortname');
define('THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_FULLNAME', 'fullname');
define('THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_SHORTNAME', 'shortname');
define('THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_WELCOME', 'welcome');
define('THEME_BOOST_UNION_SETTING_LOGINPAGELABEL_WELCOMEBACK', 'welcomeback');

define('THEME_BOOST_UNION_SETTING_SHIBBOLETH_CONFIG', 'config');
define('THEME_BOOST_UNION_SETTING_SHIBBOLETH_CODE', 'code');

define('THEME_BOOST_UNION_SETTING_LOGININSTRUCTIONPOSITION_BETWEEN', 'between');
define('THEME_BOOST_UNION_SETTING_LOGININSTRUCTIONPOSITION_BELOW', 'below');

define('THEME_BOOST_UNION_SETTING_NAVBARCOLOR_LIGHT', 'light');
define('THEME_BOOST_UNION_SETTING_NAVBARCOLOR_DARK', 'dark');
define('THEME_BOOST_UNION_SETTING_NAVBARCOLOR_COLOREDLIGHT', 'coloredlight');
define('THEME_BOOST_UNION_SETTING_NAVBARCOLOR_COLOREDDARK', 'coloreddark');

define('THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSPLACEMENT_NEXTMAINCONTENT', 'nextmaincontent');
define('THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSPLACEMENT_NEARWINDOW', 'nearwindowedges');
define('THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWITH_FULLWIDTH', 'fullwidth');
define('THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWITH_COURSECONTENTWIDTH', 'coursecontentwidth');
define('THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWITH_HEROWIDTH', 'herowidth');
define('THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSVERTICALALIGN_DEFAULT', 0);
define('THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSVERTICALALIGN_PAGECONTENT', 1);
define('THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWRAPPING_ABOVEBELOW', 0);
define('THEME_BOOST_UNION_SETTING_OUTSIDEREGIONSWRAPPING_BOTHBELOW', 1);

define('THEME_BOOST_UNION_SETTING_ENABLEFOOTER_ALL', 'enablefooterbuttonall');
define('THEME_BOOST_UNION_SETTING_ENABLEFOOTER_DESKTOP', 'enablefooterbuttondesktop');
define('THEME_BOOST_UNION_SETTING_ENABLEFOOTER_MOBILE', 'enablefooterbuttonmobile');
define('THEME_BOOST_UNION_SETTING_ENABLEFOOTER_NONE', 'enablefooterbuttonnone');

define('THEME_BOOST_UNION_SETTING_COURSEOVERVIEW_SHOWCOURSEIMAGES_CARD', 'card');
define('THEME_BOOST_UNION_SETTING_COURSEOVERVIEW_SHOWCOURSEIMAGES_LIST', 'list');
define('THEME_BOOST_UNION_SETTING_COURSEOVERVIEW_SHOWCOURSEIMAGES_SUMMARY', 'summary');

define('THEME_BOOST_UNION_SETTING_MARKLINKS_WHOLEPAGE', 'wholepage');
define('THEME_BOOST_UNION_SETTING_MARKLINKS_COURSEMAIN', 'coursemain');

define('THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_NONE', 0);
define('THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_DOWNLOAD', 1);
define('THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_GITHUB', 2);

define('THEME_BOOST_UNION_SETTING_SELECT_NEVER', 'never');
define('THEME_BOOST_UNION_SETTING_SELECT_ALWAYS', 'always');
define('THEME_BOOST_UNION_SETTING_SELECT_BYCAPABILITY', 'bycapability');
define('THEME_BOOST_UNION_SETTING_SELECT_AUTO', 'auto');
define('THEME_BOOST_UNION_SETTING_SELECT_ONLYGUESTSANDNONLOGGEDIN', 'guestandnonloggedin');

define('THEME_BOOST_UNION_SETTING_COURSELISTPRES_NOCHANGE', 'nochange');
define('THEME_BOOST_UNION_SETTING_COURSELISTPRES_CARDS', 'cards');
define('THEME_BOOST_UNION_SETTING_COURSELISTPRES_LIST', 'list');
define('THEME_BOOST_UNION_SETTING_CATLISTPRES_NOCHANGE', 'nochange');
define('THEME_BOOST_UNION_SETTING_CATLISTPRES_BOXLIST', 'boxlist');

define('THEME_BOOST_UNION_SETTING_STARREDCOURSES_LINKTARGET_MYCOURSES', 'mycourses');
define('THEME_BOOST_UNION_SETTING_STARREDCOURSES_LINKTARGET_DASHBOARD', 'dashboard');

define('THEME_BOOST_UNION_SETTING_GUESTACCESSHINT_WITHOUTPASSWORD', 'withoutpassword');
define('THEME_BOOST_UNION_SETTING_GUESTACCESSHINT_ALWAYS', 'always');

define('THEME_BOOST_UNION_SETTING_COURSEPROGRESSSTYLE_PERCENTAGE', 'percentage');
define('THEME_BOOST_UNION_SETTING_COURSEPROGRESSSTYLE_BAR', 'bar');

define('THEME_BOOST_UNION_SETTING_SHOWAS_BADGE', 'badge');
define('THEME_BOOST_UNION_SETTING_SHOWAS_TEXT', 'text');

define('THEME_BOOST_UNION_SETTING_BUTTONCOLOR_PRIMARYFILLED', 'primary');
define('THEME_BOOST_UNION_SETTING_BUTTONCOLOR_SECONDARYFILLED', 'secondary');
define('THEME_BOOST_UNION_SETTING_BUTTONCOLOR_PRIMARYOUTLINE', 'outline-primary');
define('THEME_BOOST_UNION_SETTING_BUTTONCOLOR_SECONDARYOUTLINE', 'outline-secondary');
define('THEME_BOOST_UNION_SETTING_BUTTONCOLOR_MOODLELIGHTOUTLINE', 'outline-lightmoodle');

define('THEME_BOOST_UNION_SETTING_BUTTONSIZE_SMALL', 'sm');
define('THEME_BOOST_UNION_SETTING_BUTTONSIZE_MEDIUM', 'md');
define('THEME_BOOST_UNION_SETTING_BUTTONSIZE_LARGE', 'lg');

define('THEME_BOOST_UNION_SETTING_HORIZONTALALIGNMENT_LEFT', 'left');
define('THEME_BOOST_UNION_SETTING_HORIZONTALALIGNMENT_CENTER', 'center');
define('THEME_BOOST_UNION_SETTING_HORIZONTALALIGNMENT_RIGHT', 'right');

define('THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMS', 0);
define('THEME_BOOST_UNION_SETTING_TARGETPLATFORM_LMSMWP', 1);
define('THEME_BOOST_UNION_SETTING_TARGETPLATFORM_MWP', 2);

use theme_boost_union\flavours\flavours;
use theme_boost_union\snippets\snippets;

/**
 * Helper function to check if Boost Union or a child theme of Boost Union is active.
 * This is needed at multiple locations to avoid that callbacks in Boost Union affect other active themes.
 *
 * @return bool
 */
function theme_boost_union_is_active_theme(): bool {
    global $CFG, $PAGE;

    // During PHPUnit tests or when $PAGE theme is not yet initialised,
    // fall back to check $CFG->theme to avoid triggering theme initialisation.
    // This will not recognize Boost Union child themes as active, but this is acceptable in this case.
    if ((defined('PHPUNIT_TEST') && PHPUNIT_TEST) || !$PAGE->has_set_url()) {
        return ($CFG->theme === 'boost_union');
    }

    if ($PAGE->theme->name == 'boost_union' || in_array('boost_union', $PAGE->theme->parents)) {
        return true;
    }

    return false;
}

/**
 * Helper function to check if Boost Union or a child theme of Boost Union is the site theme.
 * In contrast to theme_boost_union_is_active_theme(), this does not rely on $PAGE, as it is also needed on the CLI
 * (e.g. when the Checks API is used by monitoring systems) where $PAGE is not set up and child themes would not be recognized.
 *
 * @return bool
 */
function theme_boost_union_is_site_theme(): bool {
    global $CFG;

    // If Boost Union is the site theme, we are done.
    if ($CFG->theme === 'boost_union') {
        return true;
    }

    // Otherwise, check if the site theme is a child theme of Boost Union.
    $themeconfig = \core\output\theme_config::load($CFG->theme);
    return in_array('boost_union', $themeconfig->parents);
}

/**
 * Helper function to check if a child theme of Boost Union (and _not_ Boost Union itself) is active.
 * This is needed at multiple locations to improve child theme support in Boost Union already.
 *
 * @return bool
 */
function theme_boost_union_is_active_childtheme(): bool {
    global $PAGE;

    if ($PAGE->theme->name != 'boost_union') {
        return true;
    } else {
        return false;
    }
}

/**
 * Helper function to check if the companion plugin tool_imagepicker is available on this site.
 *
 * Boost Union uses the enhanced image picker form element provided by tool_imagepicker for its end user facing image upload
 * fields (for now: the course header image in the course settings) if that plugin is installed. If it is not installed,
 * Boost Union falls back to the plain core file manager element. This is therefore only a soft dependency.
 *
 * The plugin has to be properly installed (and not just be present on disk) as the image picker element relies on the web
 * services and the file serving of tool_imagepicker which are only registered during the installation of the plugin.
 * At the same time, the plugin code has to be present on disk (and the plugin not just be installed in the database) as
 * the image picker element class would not exist otherwise.
 *
 * When automated tests are running, the result of this function can be overridden with the
 * $CFG->theme_boost_union_toolimagepickernotinstalled switch. This allows the tests to cover the behaviour of Boost Union
 * without tool_imagepicker regardless of the fact if tool_imagepicker is really installed in the test installation or not.
 * Please note that this switch only controls what this function reports, it does not remove the companion plugin.
 * There is deliberately no switch for the opposite case as the image picker element cannot be faked without the plugin.
 *
 * @return bool True if tool_imagepicker is available, false otherwise.
 */
function theme_boost_union_is_imagepicker_available(): bool {
    global $CFG;

    // If automated tests are running and the plugin is simulated to be not installed, report that.
    // This switch is evaluated on every call (and not remembered) as a test run may set it at any time.
    if ((defined('PHPUNIT_TEST') && PHPUNIT_TEST) || (defined('BEHAT_SITE_RUNNING') && BEHAT_SITE_RUNNING)) {
        if (!empty($CFG->theme_boost_union_toolimagepickernotinstalled)) {
            return false;
        }
    }

    // Use a static variable to remember the result as this function may be called multiple times during a request.
    static $available = null;

    // If the check has not been done yet.
    if ($available === null) {
        // Check if the plugin code is present on disk.
        // This has to be checked explicitly as the plugin manager also reports plugins which are still installed in the
        // database but whose code has been removed from disk without uninstalling them.
        // The plugin directory is resolved by core as the admin directory might have been renamed.
        $dir = core_component::get_component_directory('tool_imagepicker');
        if ($dir !== null && file_exists($dir . '/version.php')) {
            // Ask the plugin manager about the plugin.
            // The versiondb property remains empty if the plugin is present on disk but has not been installed (yet).
            $plugininfo = core_plugin_manager::instance()->get_plugin_info('tool_imagepicker');
            $available = ($plugininfo !== null && !empty($plugininfo->versiondb));

            // Otherwise.
        } else {
            // The plugin is not available.
            $available = false;
        }
    }

    return $available;
}

/**
 * Helper function to get the form element type to use for image picker fields and to register the element if needed.
 *
 * If the tool_imagepicker plugin is available, its enhanced image picker element is registered with QuickForm and its
 * element type is returned. Otherwise, the plain core file manager element type is returned as a fallback. This lets
 * consuming code simply do
 *     $mform->createElement(theme_boost_union_get_imagepicker_element_type(), ...);
 * at multiple places without repeating the availability check and the registration.
 *
 * @return string The QuickForm element type to use ('toolimagepicker' or 'filemanager').
 */
function theme_boost_union_get_imagepicker_element_type(): string {
    // If the tool_imagepicker plugin is available, register its element and use it.
    if (theme_boost_union_is_imagepicker_available()) {
        \tool_imagepicker\element::register();
        return \tool_imagepicker\element::TYPE;
    }

    // Otherwise, fall back to the plain core file manager element.
    return 'filemanager';
}

/**
 * Returns the main SCSS content.
 *
 * @param \core\output\theme_config $theme The theme config object.
 * @return string
 */
function theme_boost_union_get_main_scss_content($theme) {
    // The main SCSS content is composed in the SCSS utility class.
    // This function is the callback which is called by Moodle core and by Boost Union child themes.
    return \theme_boost_union\util\scss::get_main_scss_content($theme);
}

/**
 * Get SCSS to prepend.
 *
 * @param \core\output\theme_config $theme The theme config object.
 * @return string
 */
function theme_boost_union_get_pre_scss($theme) {
    // The pre SCSS is composed in the SCSS utility class.
    // This function is the callback which is called by Moodle core and by Boost Union child themes.
    return \theme_boost_union\util\scss::get_pre_scss($theme);
}

/**
 * Inject additional SCSS.
 *
 * @param \core\output\theme_config $theme The theme config object.
 * @return string
 */
function theme_boost_union_get_extra_scss($theme) {
    // The extra SCSS is composed in the SCSS utility class.
    // This function is the callback which is called by Moodle core and by Boost Union child themes.
    return \theme_boost_union\util\scss::get_extra_scss($theme);
}

/**
 * Serves any files associated with the theme settings.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool
 */
function theme_boost_union_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    global $CFG;

    // Serve the (general) logo files or favicon file from the theme settings.
    // This code is copied and modified from core_admin_pluginfile() in admin/lib.php.
    if (in_array($filearea, ['logo', 'logocompact', 'favicon'])) {
        $size = array_shift($args); // The path hides the size.
        $itemid = clean_param(array_shift($args), PARAM_INT);
        $filename = clean_param(array_shift($args), PARAM_FILE);
        $themerev = theme_get_revision();
        if ($themerev <= 0) {
            // Normalise to 0 as -1 doesn't place well with paths.
            $themerev = 0;
        }

        // Extract the requested width and height.
        $maxwidth = 0;
        $maxheight = 0;
        if (preg_match('/^\d+x\d+$/', $size)) {
            [$maxwidth, $maxheight] = explode('x', $size);
            $maxwidth = clean_param($maxwidth, PARAM_INT);
            $maxheight = clean_param($maxheight, PARAM_INT);
        }

        $lifetime = 0;
        if ($itemid > 0 && $themerev == $itemid) {
            // The itemid is $CFG->themerev, when 0 or less no caching. Also no caching when they don't match.
            $lifetime = DAYSECS * 60;
        }

        // Anyone, including guests and non-logged in users, can view the logos.
        $options = ['cacheability' => 'public'];

        // Check if we've got a cached file to return. When lifetime is 0 then we don't want to cached one.
        $candidate = $CFG->localcachedir . "/theme_boost_union/$themerev/$filearea/{$maxwidth}x{$maxheight}/$filename";
        if (file_exists($candidate) && $lifetime > 0) {
            send_file($candidate, $filename, $lifetime, 0, false, false, '', false, $options);
        }

        // Unlock session during file serving (and before the image is possibly resized).
        \core\session\manager::write_close();

        // Find the original file.
        $fs = get_file_storage();
        $filepath = "/{$context->id}/theme_boost_union/{$filearea}/0/{$filename}";
        if (!$file = $fs->get_file_by_hash(sha1($filepath))) {
            send_file_not_found();
        }

        // Check whether width/height are specified, and we can resize the image (some types such as ICO cannot be resized).
        if (
            ($maxwidth === 0 && $maxheight === 0) ||
                !$filedata = $file->resize_image($maxwidth, $maxheight)
        ) {
            if ($lifetime) {
                file_safe_save_content($file->get_content(), $candidate);
            }
            send_stored_file($file, $lifetime, 0, false, $options);
        }

        // If we don't want to cached the file, serve now and quit.
        if (!$lifetime) {
            send_content_uncached($filedata, $filename);
        }

        // Save, serve and quit.
        file_safe_save_content($filedata, $candidate);
        send_file($candidate, $filename, $lifetime, 0, false, false, '', false, $options);

        // Serve all other (general) image and resource files from the theme settings.
        // This code is copied and modified from theme_boost_pluginfile() in theme/boost/lib.php.
    } else if (
        $context->contextlevel == CONTEXT_SYSTEM && ($filearea === 'backgroundimage' ||
        $filearea === 'loginbackgroundimage' || $filearea === 'additionalresources' ||
                $filearea === 'customfonts' || $filearea === 'courseheaderimageglobal' ||
                $filearea === 'courseoverviewimagefallback' ||
                $filearea === 'touchiconsios' || $filearea === 'uploadedsnippets' ||
                preg_match('/^tile\d+backgroundimage$/', $filearea) ||
                preg_match('/^slide\d+backgroundimage$/', $filearea))
    ) {
        // Unlock session during file serving.
        \core\session\manager::write_close();

        $theme = \core\output\theme_config::load('boost_union');
        // By default, theme files must be cache-able by both browsers and proxies.
        if (!array_key_exists('cacheability', $options)) {
            $options['cacheability'] = 'public';
        }
        return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);

        // Serve course header image files from course context.
    } else if ($context->contextlevel == CONTEXT_COURSE && $filearea === 'courseheaderimage') {
        // Check if the user is allowed to access the course.
        // The course header is only shown on course pages which require access to the course anyway,
        // thus the course header image must not be served to anybody else (regardless of the forcelogin setting).
        // Do not set the wantsurl session variable for this file request.
        // Otherwise, if require_login() decided to redirect the user (to the login page, for example), the user would
        // be redirected to this image file afterwards instead of the page which he wanted to visit initially.
        require_login($course, setwantsurltome: false);

        // Unlock session during file serving.
        \core\session\manager::write_close();

        // Get file storage.
        $fs = get_file_storage();

        // Get the file from the filestorage.
        $filename = clean_param(array_pop($args), PARAM_FILE);
        $itemid = clean_param(array_pop($args), PARAM_INT);

        if (
            (!$file = $fs->get_file($context->id, 'theme_boost_union', $filearea, $itemid, '/', $filename)) ||
                $file->is_directory()
        ) {
            send_file_not_found();
        }

        // Send the file.
        send_stored_file($file, null, 0, $forcedownload, $options);

        // Serve the background files from the theme flavours.
        // This code is copied and modified from the best practices in lib/filelib.php.
    } else if ($filearea === 'flavours_look_backgroundimage') {
        // Check if the user is allowed to request the file and get the file serving options.
        $serveoptions = theme_boost_union_flavours_require_login_for_file();

        // Get file storage.
        $fs = get_file_storage();

        // Get the file from the filestorage.
        $filename = clean_param(array_pop($args), PARAM_FILE);
        array_pop($args); // This is the themerev number in the $args array which is used for browser caching, here we ignore it.
        $itemid = clean_param(array_pop($args), PARAM_INT);
        if (
            (!$file = $fs->get_file($context->id, 'theme_boost_union', $filearea, $itemid, '/', $filename)) ||
                $file->is_directory()
        ) {
            send_file_not_found();
        }

        // Unlock session during file serving.
        \core\session\manager::write_close();

        // Send stored file (and cache it for 90 days, similar to other static assets within Moodle).
        send_stored_file($file, DAYSECS * 90, 0, $forcedownload, $serveoptions);

        // Serve the favicon and logo files from the theme flavours.
        // This code is copied and modified from core_admin_pluginfile() in admin/lib.php.
    } else if (
        $filearea === 'flavours_look_favicon' ||
            $filearea === 'flavours_look_logocompact' || $filearea === 'flavours_look_logo'
    ) {
        // Check if the user is allowed to request the file and get the file serving options.
        $serveoptions = theme_boost_union_flavours_require_login_for_file();

        // Get the parameters from the request.
        $filename = clean_param(array_pop($args), PARAM_FILE);
        $themerev = array_pop($args);
        $size = array_pop($args);
        $itemid = clean_param(array_pop($args), PARAM_INT);

        // Get the current theme rev.
        $themerevnow = theme_get_revision();

        // If the theme designer mode is on (= current theme rev is -1).
        if ($themerevnow <= 0) {
            // Normalize it to 0 as -1 doesn't play well with paths.
            $themerevnow = 0;
        }

        // Extract the requested width and height.
        $maxwidth = 0;
        $maxheight = 0;
        if (preg_match('/^\d+x\d+$/', $size)) {
            [$maxwidth, $maxheight] = explode('x', $size);
            $maxwidth = clean_param($maxwidth, PARAM_INT);
            $maxheight = clean_param($maxheight, PARAM_INT);
        }

        // Initalize lifetime as 0 = not cached.
        $lifetime = 0;
        // If a cached file is requested and if the requested revision matches the current revision.
        if ($themerev > 0 && $themerevnow == $themerev) {
            // Set lifetime with 60 days.
            $lifetime = DAYSECS * 60;
        }

        // Check if we've got a cached file to return. When lifetime is 0 then we don't want the cached one.
        $candidate = $CFG->localcachedir . "/theme_boost_union/$themerev/$filearea/$itemid/{$maxwidth}x{$maxheight}/$filename";
        if (file_exists($candidate) && $lifetime > 0) {
            send_file($candidate, $filename, $lifetime, 0, false, false, '', false, $serveoptions);
        }

        // Unlock session during file serving (and before the image is possibly resized).
        \core\session\manager::write_close();

        // Find the original file.
        $fs = get_file_storage();
        $filepath = "/{$context->id}/theme_boost_union/{$filearea}/{$itemid}/{$filename}";
        if (!$file = $fs->get_file_by_hash(sha1($filepath))) {
            send_file_not_found();
        }

        // Check whether width/height are specified, and we can resize the image (some types such as ICO cannot be resized).
        if (
            ($maxwidth === 0 && $maxheight === 0) ||
                !$filedata = $file->resize_image($maxwidth, $maxheight)
        ) {
            if ($lifetime) {
                file_safe_save_content($file->get_content(), $candidate);
            }
            send_stored_file($file, $lifetime, 0, false, $serveoptions);
        }

        // If we don't want to cache the file, serve now and quit.
        if (!$lifetime) {
            send_content_uncached($filedata, $filename);
        }

        // Save, serve and quit.
        file_safe_save_content($filedata, $candidate);
        send_file($candidate, $filename, $lifetime, 0, false, false, '', false, $serveoptions);
    } else {
        send_file_not_found();
    }
}

/**
 * Helper function to check if the user is allowed to request a flavour file and to compose the file serving options.
 *
 * Please note: This function may redirect the user (and thus end the request) if he is not logged in yet.
 *
 * @return array The options which should be used to serve the flavour file.
 */
function theme_boost_union_flavours_require_login_for_file(): array {
    global $CFG;

    // Flavour files should not be top secret.
    // Even if they apply to particular contexts or cohorts, we do not do any hard checks if a user should be
    // allowed to request a file.
    // We just make sure that the forcelogin setting is respected. This is ok as there isn't any possibility
    // to apply a flavour to the login page / for non-logged-in users at the moment.
    if ($CFG->forcelogin) {
        // Do not enforce the site policy for this file request.
        // Otherwise, a user who has not accepted the site policy yet would not be able to see the flavour images
        // on the site policy page itself.
        if (!defined('NO_SITEPOLICY_CHECK')) {
            define('NO_SITEPOLICY_CHECK', true);
        }

        // Do not set the wantsurl session variable for this file request.
        // Otherwise, if require_login() decided to redirect the user (to the login page, for example), the user would
        // be redirected to this image file afterwards instead of the page which he wanted to visit initially.
        require_login(setwantsurltome: false);

        return ['cacheability' => 'private'];
    }

    return ['cacheability' => 'public'];
}

/**
 * Define preferences which may be set via the core_user_set_user_preferences external function.
 *
 * @uses \core\user::is_current_user
 *
 * @return array[]
 */
function theme_boost_union_user_preferences(): array {
    // Build preferences array.
    $preferences = [];
    for ($i = 1; $i <= THEME_BOOST_UNION_SETTING_INFOBANNER_COUNT; $i++) {
        $preferences['theme_boost_union_infobanner' . $i . '_dismissed'] = [
            'type' => PARAM_INT,
            'null' => NULL_NOT_ALLOWED,
            'default' => 0,
            'choices' => [0, 1],
            'permissioncallback' => [\core\user::class, 'is_current_user'],
        ];
    }
    return $preferences;
}

/**
 * Returns the html for the starred courses popover menu.
 *
 * @return string
 */
function theme_boost_union_render_navbar_output() {
    global $CFG;

    // Require local library.
    require_once($CFG->dirroot . '/theme/boost_union/locallib.php');

    // Initialize the navbar content.
    $content = '';

    // Setting: Show starred courses popover in the navbar.
    $content .= theme_boost_union_get_navbar_starredcoursespopover();

    // Return.
    return $content;
}

/**
 * Callback function which allows themes to alter the CSS URLs.
 * We use this function to change the CSS URL to the flavour CSS URL if a flavour applies to the current page.
 *
 * @copyright 2023 Mario Wehr
 *            based on example code by Bas Brands from https://github.com/bmbrands/theme_picture/blob/change_css_urls/lib.php.
 *
 * @param mixed $urls The CSS URLs (passed as reference).
 * @param bool $skipmwpcheck Whether to skip the check if we are on MWP.
 *                           This is needed as this function is also called from local_boost_union_mwp and we want to avoid a loop.
 */
function theme_boost_union_alter_css_urls(&$urls, $skipmwpcheck = false) {
    global $CFG;

    // During the initial installation, do not care about flavours yet.
    if (during_initial_install()) {
        return;
    }

    // If we are on MWP (and the MWP check is not skipped).
    if (!$skipmwpcheck && \theme_boost_union\local\mwp::extension_present() == true) {
        // Call the BU MWP class method only if the class and method exist.
        if (
            class_exists('\\local_boost_union_mwp\\local\\mwp') &&
                method_exists('\\local_boost_union_mwp\\local\\mwp', 'lib_alter_css_urls')
        ) {
            // Handover the processing to local_boost_union_mwp.
            \local_boost_union_mwp\local\mwp::lib_alter_css_urls($urls);

            // And return directly as everything is handled by the MWP function.
            return;
        }
    }

    // In the original code, Bas commented: "No CSS switch during behat runs, or it will take ages to run a scenario."
    // While there is a reason for this in Bas' context, We do not have to care about this as we do only change the URL
    // if a flavour applies and in these cases, the CSS must be switched in any case.

    // If any flavour applies to this page.
    $flavour = flavours::get_flavour_which_applies();
    if ($flavour != null) {
        // If theme designer mode is on.
        if (!empty($CFG->themedesignermode)) {
            // Then styles_debug.php is used.
            $stylesfilename = 'styles_debug.php';

            // Currently, slasharguments are not supported in theme designer mode as the file styles_debug.php does not support
            // slasharguments. We must respect that.
            $noslashargumentsallowed = true;

            // Otherwise, in normal mode.
        } else {
            // Then styles.php is used.
            $stylesfilename = 'styles.php';

            // Only slasharguments are supported in normal mode as this is Moodle core standard and as we do not want to maintain
            // fallback code for non-slasharguments.
            // A warning is shown on the flavour edit page if slasharguments is off.
            $noslashargumentsallowed = false;
        }

        // Iterate over the CSS URLs.
        foreach (array_keys($urls) as $i) {
            // If we have a moodle_url object.
            if ($urls[$i] instanceof \core\url) {
                // Take the flavour CSS URL and escape it to be used in a regular expression.
                $pathstyles = preg_quote($CFG->wwwroot . '/theme/' . $stylesfilename, '|');
                // Replace the CSS URL with the flavour CSS URL.
                // As a result, the file /theme/boost_union/flavours/<stylesfilename>.php is called instead of
                // /theme/<stylesfilename>.php and the flavour ID is injected into the URL parameters.
                if (preg_match("|^$pathstyles(/_s)?(.*)$|", $urls[$i]->out(false), $matches)) {
                    // If slasharguments are not allowed (i.e. in theme designer mode), use query parameters.
                    if ($noslashargumentsallowed == true) {
                        $params = $urls[$i]->params();
                        $params['flavourid'] = $flavour->id;
                        $urls[$i] = new moodle_url('/theme/boost_union/flavours/' . $stylesfilename);
                        $urls[$i]->params($params);

                        // Otherwise, if slasharguments are allowed, use them.
                    } else if ($noslashargumentsallowed == false && !empty($CFG->slasharguments)) {
                        $parts = explode('/', $matches[2]);
                        $parts[3] = $flavour->id . '/' . $parts[3];
                        $urls[$i] = new moodle_url('/theme/boost_union/flavours/' . $stylesfilename);
                        $urls[$i]->set_slashargument($matches[1] . join('/', $parts));
                    }

                    // The case that slasharguments are not allowed but the current URL has slasharguments is not handled
                    // as this should not happen in normal operation.
                    // In this case, we accept that the flavour CSS will not work.
                }
            }
        }
    }
}

/**
 * Callback to refresh uploaded SCSS snippets when the theme_boost_union/uploadedsnippets config setting changes.
 *
 * @return void
 */
function theme_boost_union_parse_uploaded_sippets() {
    snippets::parse_uploaded_snippets();
    snippets::cleanup_snippets();
    theme_reset_all_caches();
}

/**
 * Callback which is called from settings.php if the custom activity icons files setting has changed.
 *
 * @return void
 */
function theme_boost_union_place_mod_icons() {
    // The icons are placed by the icons utility class.
    // This function is the callback which is called by the admin setting, as file upload settings only accept functions.
    \theme_boost_union\util\icons::place_mod_icons();
}

/**
 * Callback which is called from settings.php if the touch icon files for iOS setting has changed.
 *
 * @return void
 */
function theme_boost_union_touchicons_for_ios_checkin() {
    // The icons are checked in by the icons utility class.
    // This function is the callback which is called by the admin setting, as file upload settings only accept functions.
    \theme_boost_union\util\icons::touchicons_for_ios_checkin();
}

/**
 * Map icons for font-awesome themes.
 * This function is only processed when the Moodle cache is cleared and not on every page load.
 * That's why we created the theme_boost_union_reset_fontawesome_icon_map function and call it everytime a smart menu item
 * is saved with an icon.
 */
function theme_boost_union_get_fontawesome_icon_map() {
    // Init icon mapping with icons which are included in any case.
    $iconmapping = [
        'theme_boost_union:info' => 'fa-info-circle',
        'theme_boost_union:viewall' => 'fa-list-check',
        'theme_boost_union:autofix' => 'fa-wand-magic-sparkles',
        'theme_boost_union:muted' => 'fa-bell-slash',
        'theme_boost_union:unmuted' => 'fa-bell',
        'theme_boost_union:flavours' => 'fa-pepper-hot',
        'theme_boost_union:tenants' => 'fa-shapes',
        // DEVELOPER NOTE:
        // If you add any new icons to this mapping,
        // do not forget to add a SVG fallback as well to avoid that the
        // test_get_fontawesome_icon_map unit test in Moodle core breaks.
    ];

    // Get the FontAwesome icons which are used by smart menus currently.
    $faicons = \theme_boost_union\smartmenu\smartmenu_item::get_all_fa_icons();

    // Get the list of all Font Awesome icons.
    $allicons = \theme_boost_union\util\icons::build_fa_icon_map();

    // Process the icons one by one.
    foreach ($faicons as $i) {
        // Determine the fa class.
        $faclass = str_replace('theme_boost_union:', '', $i);

        // Append known icon source.
        if ($allicons[$i]['source'] == 'fasolid') {
            $faclass .= ' fas';
        } else if ($allicons[$i]['source'] == 'fabrand') {
            $faclass .= ' fab';
        }

        // Add the icon to the mapping.
        $iconmapping[$i] = $faclass;
    }

    // Return.
    return $iconmapping;
}

/**
 * Helper function to reset the icon system used as callback function when saving a smart menu item with an icon.
 */
function theme_boost_union_reset_fontawesome_icon_map() {
    // Reset the icon system cache.
    // There is the function \core\output\icon_system::reset_caches() which does seem to be only usable in unit tests.
    // Thus, we clear the icon system cache brutally.
    $instance = \core\output\icon_system::instance(\core\output\icon_system::FONTAWESOME);
    $cache = \cache::make('core', 'fontawesomeiconmapping');
    $mapkey = 'mapping_' . preg_replace('/[^a-zA-Z0-9_]/', '_', get_class($instance));
    $cache->delete($mapkey);
    // And rebuild it brutally.
    $instance->get_icon_name_map();
}

/**
 * Helper function to purge the course overrides cache.
 * This function is used as callback when a global course header setting is changed.
 *
 * Please note: This function purges the whole cache, not only the cache entry for a single setting.
 * Moodle passes the setting name on to the callback function, but we do not use it here as
 * the course overrides cache is not separated by setting names.
 * We would have to parse the whole cache and remove only the entries for the changed setting or we would have to bloat the
 * cache keys with setting names.
 * Purging the whole cache is simpler and not too performance critical as changing global course header settings
 * is not a frequent operation.
 */
function theme_boost_union_purge_courseoverrides_cache() {
    // Purge the course overrides cache.
    $cache = \cache::make('theme_boost_union', 'courseoverrides');
    $cache->purge();
}

/**
 * Callback function that is called when a course is deleted.
 * This function is used to clean up any course-specific settings that were set in Boost Union.
 *
 * @param stdClass $course The course being deleted
 */
function theme_boost_union_pre_course_delete($course) {
    global $DB;

    // Delete the course-specific settings for this course.
    $DB->delete_records('theme_boost_union_course', ['courseid' => $course->id]);
}

/**
 * Add Boost Union status checks to Moodle Checks API.
 *
 * @return \core\check\check[]
 */
function theme_boost_union_status_checks(): array {
    return [
        new \theme_boost_union\check\recommendations(),
    ];
}

/**
 * Callback for MWP tenant get css config.
 * {@see \tool_tenant\manager::get_css_config()}
 *
 * @param array $info
 * @param int $tenantid
 * @param array $filemanageroptions
 */
function theme_boost_union_tenant_get_css_config(array &$info, int $tenantid, array $filemanageroptions): void {
    // If a theme other than Boost Union or a child theme of it is active, return directly.
    // This is necessary as the callback is called regardless of the active theme.
    // Additionally, if we are not on MWP, return directly as well.
    if (theme_boost_union_is_active_theme() != true || \theme_boost_union\local\mwp::extension_present() == false) {
        return;
    }
}

/**
 * Callback to add extra element to MWP tenant branding settings.
 * {@see \tool_tenant\form\edit_css_form::definition()}
 *
 * @param tool_tenant\form\edit_css_form $form
 * @param MoodleQuickForm $mform
 * @param array $ajaxformdata
 */
function theme_boost_union_extend_tenant_edit_css_form(
    tool_tenant\form\edit_css_form $form,
    MoodleQuickForm $mform,
    array $ajaxformdata
): void {
    global $CFG;

    // If a theme other than Boost Union or a child theme of it is active, return directly.
    // This is necessary as the callback is called regardless of the active theme.
    // Additionally, if we are not on MWP, return directly as well.
    if (theme_boost_union_is_active_theme() != true || \theme_boost_union\local\mwp::extension_present() == false) {
        return;
    }

    // Call the BU MWP class method only if the class and method exist.
    if (
        class_exists('\\local_boost_union_mwp\\local\\settings') &&
            method_exists('\\local_boost_union_mwp\\local\\settings', 'extend_tenant_edit_css_form')
    ) {
        \local_boost_union_mwp\local\settings::extend_tenant_edit_css_form($form, $mform, $ajaxformdata);
    }
}

/**
 * Callback for MWP tenant CSS form submission.
 * {@see \tool_tenant\form\edit_css_form::process_dynamic_submission()}
 *
 * @param stdClass $data
 */
function theme_boost_union_process_tenant_edit_css_requests(stdClass $data): void {
    // If a theme other than Boost Union or a child theme of it is active, return directly.
    // This is necessary as the callback is called regardless of the active theme.
    // Additionally, if we are not on MWP, return directly as well.
    if (theme_boost_union_is_active_theme() != true || \theme_boost_union\local\mwp::extension_present() == false) {
        return;
    }
}
