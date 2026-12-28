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

use theme_boost_union\flavours\flavours;
use theme_boost_union\snippets\snippets;

/**
 * Theme Boost Union - SCSS utility class
 *
 * This class composes the SCSS code which Boost Union adds to the SCSS stack of the theme.
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class scss {
    /**
     * Returns the main SCSS content.
     *
     * @param \core\output\theme_config $theme The theme config object.
     * @return string
     */
    public static function get_main_scss_content($theme) {
        global $CFG;

        // Require Boost Core library.
        require_once($CFG->dirroot . '/theme/boost/lib.php');

        // Initialize SCSS code.
        $scss = '';

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Call the MWP function only if the function exists.
            if (function_exists('theme_workplace_get_main_scss_content')) {
                // Get and include the main SCSS from Theme Workplace.
                $scss .= theme_workplace_get_main_scss_content(\core\output\theme_config::load('workplace'));
            }

            // Otherwise.
        } else {
            // Get and include the main SCSS from Boost Core.
            // This particularly covers the theme preset which is set in Boost Core and not Boost Union.
            $scss .= theme_boost_get_main_scss_content(\core\output\theme_config::load('boost'));
        }

        // Include post.scss from Boost Union.
        $scss .= file_get_contents($CFG->dirroot . '/theme/boost_union/scss/boost_union/post.scss');

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Call the BU MWP class method only if the class and method exist.
            if (
                class_exists('\\local_boost_union_mwp\\local\\branding') &&
                    method_exists('\\local_boost_union_mwp\\local\\branding', 'get_post_scss')
            ) {
                // Get and include the post SCSS from BU MWP.
                $scss .= \local_boost_union_mwp\local\branding::get_post_scss();
            }
        }

        // Get and include the post SCSS of the smart menu location and presentation providers.
        foreach (\theme_boost_union\smartmenu\provider_registry::get_all_providers() as $smartmenuprovider) {
            $scss .= "\n" . $smartmenuprovider->get_post_scss();
        }

        // Get and include the external Post SCSS.
        // This should actually be in theme_boost_union_get_extra_scss().
        // But as the *_get_extra_scss() functions work in practice, this is not possible as the external Raw SCSS code
        // would end of _after_ the code from theme_boost_get_extra_scss() and not _before_.
        // Thus, we sadly have to get and include the external Post SCSS here already.
        $scss .= self::get_external_scss('post');

        // Get and include the SCSS of the enabled SCSS snippets.
        // But include the snippets only if the snippets table exists in the database.
        // It's ok to query the database here as this function is only called during a theme cache refresh
        // and not during each page load.
        if (snippets::table_exists()) {
            $scss .= snippets::get_enabled_snippet_scss();
        }

        return $scss;
    }

    /**
     * Get SCSS to prepend.
     *
     * @param \core\output\theme_config $theme The theme config object.
     * @return string
     */
    public static function get_pre_scss($theme) {
        global $CFG;

        // During the initial installation, we can't access the config table yet, so we return an empty string.
        if (during_initial_install()) {
            return '';
        }

        // Pick the active flavour from the global scope.
        // This global variable is set in /theme/boost_union/flavour/styles.php.
        // It is only set by that file and only needed in this and another single function in this file.
        // This approach feels a bit hacky but it is the most efficient way to get the flavour ID into this function.
        global $themeboostunionappliedflavour;
        if (isset($themeboostunionappliedflavour)) {
            $flavourid = $themeboostunionappliedflavour;
        } else {
            $flavourid = null;
        }

        // Initialize SCSS code.
        $scss = '';

        // You might think that this pre SCSS function is only called for the activated theme.
        // However, due to the way how the theme_*_get_pre_scss callback functions are searched and called within Boost child theme
        // hierarchy Boost Union not only gets the pre SCSS from this function here but only from theme_boost_get_pre_scss as well.
        //
        // There, the custom Pre SCSS from $theme->settings->scsspre (which hits the SCSS settings from theme_boost_union even
        // though the code is within theme_boost) is already added to the SCSS codebase.
        //
        // We have to accept this fact here and must not copy the code from theme_boost_get_pre_scss into this function.
        // Instead, we must only add additionally CSS code which is based on any Boost Union-only functionality.

        // But, well, there is one exception: Boost Union Child themes.
        // Due to the described call chain, Boost Union Child won't get all the necessary pre SCSS.
        // Thus, we fetch Boost's pre SCSS if the current theme is not Union itself (i.e. a Boost Union Child theme is active).
        if (theme_boost_union_is_active_childtheme() == true) {
            $scss .= theme_boost_get_pre_scss(\core\output\theme_config::load('boost_union'));
        }

        // Include pre.scss from Boost Union.
        $scss .= file_get_contents($CFG->dirroot . '/theme/boost_union/scss/boost_union/pre.scss');

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Call the BU MWP class method only if the class and method exist.
            if (
                class_exists('\\local_boost_union_mwp\\local\\branding') &&
                    method_exists('\\local_boost_union_mwp\\local\\branding', 'get_pre_scss')
            ) {
                // Get and include the pre SCSS from BU MWP.
                $scss .= \local_boost_union_mwp\local\branding::get_pre_scss();
            }
        }

        // Get and include the pre SCSS of the smart menu location and presentation providers.
        foreach (\theme_boost_union\smartmenu\provider_registry::get_all_providers() as $smartmenuprovider) {
            $scss .= "\n" . $smartmenuprovider->get_pre_scss();
        }

        // Add SCSS constants for evaluating select setting values in SCSS code.
        $scss .= '$boostunionsettingyes: ' . THEME_BOOST_UNION_SETTING_SELECT_YES . ";\n";
        $scss .= '$boostunionsettingno: ' . THEME_BOOST_UNION_SETTING_SELECT_NO . ";\n";

        $configurable = [
            // Config key => [variableName, ...].
            'brandcolor' => ['primary'],
            'linkcolor' => ['link-color'],
            'bootstrapcolorsuccess' => ['success'],
            'bootstrapcolorinfo' => ['info'],
            'bootstrapcolorwarning' => ['warning'],
            'bootstrapcolordanger' => ['danger'],
            'calendareventcolormaincategory' => ['calendarEventCategoryColor'],
            'calendareventcolorbordercategory' => ['calendarEventCategoryBorderColor'],
            'calendareventcolormaincourse' => ['calendarEventCourseColor'],
            'calendareventcolorbordercourse' => ['calendarEventCourseBorderColor'],
            'calendareventcolormaingroup' => ['calendarEventGroupColor'],
            'calendareventcolorbordergroup' => ['calendarEventGroupBorderColor'],
            'calendareventcolormainsite' => ['calendarEventGlobalColor'],
            'calendareventcolorbordersite' => ['calendarEventGlobalBorderColor'],
            'calendareventcolormainuser' => ['calendarEventUserColor'],
            'calendareventcolorborderuser' => ['calendarEventUserBorderColor'],
            'calendareventcolormainother' => ['calendarEventOtherColor'],
            'calendareventcolorborderother' => ['calendarEventOtherBorderColor'],
            'calendariconscolor' => ['calendarEventColor'],
        ];

        // Define the configurables which can be overridden by flavours.
        // The key is the configurable and the value is the field name in mdl_theme_boost_union_flavours.
        $flavourconfigurable = [
            'brandcolor' => 'look_brandcolor',
            'linkcolor' => 'look_linkcolor',
            'bootstrapcolorsuccess' => 'look_bootstrapcolorsuccess',
            'bootstrapcolorinfo' => 'look_bootstrapcolorinfo',
            'bootstrapcolorwarning' => 'look_bootstrapcolorwarning',
            'bootstrapcolordanger' => 'look_bootstrapcolordanger',
        ];

        // Prepend variables first.
        foreach ($configurable as $configkey => $targets) {
            // Get the global config value for the given config key.
            $value = get_config('theme_boost_union', $configkey);

            // If we are on MWP.
            if (\theme_boost_union\local\mwp::extension_present() == true) {
                // Call the BU MWP class method only if the class and method exist.
                if (
                    class_exists('\\local_boost_union_mwp\\local\\branding') &&
                        method_exists('\\local_boost_union_mwp\\local\\branding', 'get_pre_scss_configurable_value')
                ) {
                    // Get the potentially branding-overridden value for this configurable.
                    $value = \local_boost_union_mwp\local\branding::get_pre_scss_configurable_value($configkey, $value);
                }
            }

            // If any flavour applies to this page and if the configurable can be overridden by flavours.
            if ($flavourid != null && array_key_exists($configkey, $flavourconfigurable)) {
                // Get the flavour config value for the given flavour id.
                $flavourvalue = flavours::get_flavour_config_item_for_flavourid(
                    $flavourid,
                    $flavourconfigurable[$configkey]
                );
                // If a flavour value is set.
                if ($flavourvalue != null && !empty($flavourvalue)) {
                    // Override the global config value with the flavour value.
                    $value = $flavourvalue;
                }
            }

            // If the value is not set, continue.
            if (!($value)) {
                continue;
            }

            // Otherwise, set the SCSS variable.
            array_map(function ($target) use (&$scss, $value) {
                $scss .= '$' . $target . ': ' . $value . ";\n";
            }, (array) $targets);

            // If this is the link color, flag that a dedicated light mode link color is in effect.
            // scss/boost_union/post.scss needs to know this to decide if the links follow the dark mode brand color
            // (as $link-color itself is always set, it falls back to the brand color in Boost core).
            if ($configkey == 'linkcolor') {
                $scss .= '$bu-linkcolor-configured: true;' . "\n";
            }
        }

        // Overwrite Boost core SCSS variables which need units and thus couldn't be added to $configurable above.
        // Set variables which are influenced by the coursecontentmaxwidth setting.
        if (get_config('theme_boost_union', 'coursecontentmaxwidth')) {
            $scss .= '$course-content-maxwidth: ' . get_config('theme_boost_union', 'coursecontentmaxwidth') . ";\n";
        }
        // Set variables which are influenced by the h5pcontentmaxwidth setting.
        if (get_config('theme_boost_union', 'h5pcontentmaxwidth')) {
            $scss .= '$h5p-content-maxwidth: ' . get_config('theme_boost_union', 'h5pcontentmaxwidth') . ";\n";
        }
        // Set variables which are influenced by the courseindexdrawerwidth setting.
        if (get_config('theme_boost_union', 'courseindexdrawerwidth')) {
            $scss .= '$drawer-width: ' . get_config('theme_boost_union', 'courseindexdrawerwidth') . ";\n";
            $scss .= '$drawer-left-width: ' . get_config('theme_boost_union', 'courseindexdrawerwidth') . ";\n";
        }
        // Set variables which are influenced by the blockdrawerwidth setting.
        if (get_config('theme_boost_union', 'blockdrawerwidth')) {
            $scss .= '$drawer-right-width: ' . get_config('theme_boost_union', 'blockdrawerwidth') . ";\n";
        }

        // Set variables which are influenced by the activityiconcolor* settings (without the 'other' purpose as this is not
        // branded).
        $purposes = settings::get_activity_purposes(false);
        // Initialize the list of the dark mode colors of the purposes.
        // The list is filled within the loop below (keyed by the purpose) and is emitted as a SCSS map after the loop.
        $darkmodeactivityiconcolors = [];
        // Iterate over all purposes.
        foreach ($purposes as $purpose) {
            // Get color setting from global settings.
            $activityiconcolor = get_config('theme_boost_union', 'activityiconcolor' . $purpose);

            // If any flavour applies to this page.
            if ($flavourid != null) {
                // Get color setting from flavour.
                $activityiconcolorflavour = flavours::get_flavour_config_item_for_flavourid(
                    $flavourid,
                    'look_aicol' . $purpose
                );

                // If a flavour color is set.
                if (!empty($activityiconcolorflavour)) {
                    // Override the global color setting with the flavour color setting.
                    $activityiconcolor = $activityiconcolorflavour;
                }
            }

            // If a color is set.
            if (!empty($activityiconcolor)) {
                // Set the activity-icon-*-bg variable which will be replaced with the CSS filters by Moodle core.
                $scss .= '$activity-icon-' . $purpose . '-bg: ' . $activityiconcolor . ";\n";
            }

            // Get the dark mode color which belongs to the light mode color which is in effect.
            $activityiconcolordarkmode = self::get_effective_darkmode_color(
                'activityiconcolor' . $purpose,
                'look_aicol' . $purpose,
                $flavourid
            );

            // If a dark mode color is set, add it to the list of the dark mode colors.
            if (!empty($activityiconcolordarkmode)) {
                $darkmodeactivityiconcolors[$purpose] = $activityiconcolordarkmode;
            }
        }

        // Emit the list of the dark mode colors as custom Boost Union SCSS map, for example:
        // $bu-activity-icon-colors-darkmode: ("assessment": #ff0000, "content": #00ff00);
        // This map is consumed at two places to recolor the activity icons in the dark color mode:
        // scss/boost_union/post.scss iterates over it and self::get_scss_for_activity_icon_purpose() looks up the purposes
        // in it. The map is always emitted (even if it is empty) so that it can be iterated and looked up safely.
        $scss .= '$bu-activity-icon-colors-darkmode: ' . self::get_scss_map($darkmodeactivityiconcolors) . ";\n";

        // Set custom Boost Union SCSS variable: Primary button color.
        // If no dedicated button color is configured, the variable is not added to the stack.
        // In this case, the default color from Boost (i.e. the primary color) will be applied to the buttons.
        $buttonbrandcolor = get_config('theme_boost_union', 'buttonbrandcolor');

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Call the BU MWP class method only if the class and method exist.
            if (
                class_exists('\\local_boost_union_mwp\\local\\branding') &&
                    method_exists('\\local_boost_union_mwp\\local\\branding', 'get_overridden_buttonbrandcolor')
            ) {
                // Get the potentially branding-overridden value for buttonbrandcolor.
                $buttonbrandcolor = \local_boost_union_mwp\local\branding::get_overridden_buttonbrandcolor(
                    $buttonbrandcolor
                );
            }
        }

        // If any flavour applies to this page.
        if ($flavourid != null) {
            $buttonbrandcolorflavour = flavours::get_flavour_config_item_for_flavourid($flavourid, 'look_buttonbrandcolor');
            if (!empty($buttonbrandcolorflavour)) {
                $buttonbrandcolor = $buttonbrandcolorflavour;
            }
        }

        // If a button brand color is set now.
        if (!empty($buttonbrandcolor)) {
            $scss .= '$bu-button-brand-color: ' . $buttonbrandcolor . ";\n";
        }

        // Set the dark mode brand, link and button colors.
        // In contrast to the light mode colors above, these must not overwrite Boost core's compile-time SCSS variables
        // (like $primary) as these drive both color modes. Instead, they are emitted as custom Boost Union SCSS variables
        // which scss/boost_union/post.scss consumes to re-point the dark color mode custom properties (which Boost core
        // derives from the light brand colors in scss/moodle/dark.scss) to these dedicated dark mode colors.
        // The key is the config key of the light mode color, the value is the SCSS variable name.
        $darkmodeconfigurable = [
            'brandcolor' => 'bu-brandcolor-darkmode',
            'linkcolor' => 'bu-linkcolor-darkmode',
            'buttonbrandcolor' => 'bu-button-brand-color-darkmode',
        ];
        foreach ($darkmodeconfigurable as $configkey => $targetvariable) {
            // Get the dark mode color which belongs to the light mode color which is in effect.
            $value = self::get_effective_darkmode_color(
                $configkey,
                'look_' . $configkey,
                $flavourid
            );

            // If a value is set, emit the SCSS variable.
            if (!empty($value)) {
                $scss .= '$' . $targetvariable . ': ' . $value . ";\n";
            }
        }

        // Set the dark mode Bootstrap colors.
        // These are all treated the same way in scss/boost_union/post.scss. Thus, they are not emitted as individual
        // SCSS variables, but as one custom Boost Union SCSS map which is keyed by the name of the Bootstrap color.
        // The map is always emitted (even if it is empty) so that it can be iterated safely.
        $darkmodebootstrapcolors = [];
        foreach (['success', 'info', 'warning', 'danger'] as $bootstrapcolor) {
            // Get the dark mode color which belongs to the light mode color which is in effect.
            $value = self::get_effective_darkmode_color(
                'bootstrapcolor' . $bootstrapcolor,
                'look_bootstrapcolor' . $bootstrapcolor,
                $flavourid
            );

            // If a value is set, remember it.
            if (!empty($value)) {
                $darkmodebootstrapcolors[$bootstrapcolor] = $value;
            }
        }
        $scss .= '$bu-bootstrapcolors-darkmode: ' . self::get_scss_map($darkmodebootstrapcolors) . ";\n";

        // Set custom Boost Union SCSS variables: Branded gray tones.
        // When enabled, Bootstrap's $gray-100 to $gray-900 are derived from the primary brand color
        // instead of neutral grays, creating a subtle brand-color harmony across gray elements.
        $brandedgraytones = get_config('theme_boost_union', 'brandedgraytones');

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Call the BU MWP class method only if the class and method exist.
            if (
                class_exists('\\local_boost_union_mwp\\local\\branding') &&
                    method_exists('\\local_boost_union_mwp\\local\\branding', 'get_overridden_brandedgraytones')
            ) {
                // Get the potentially branding-overridden value for brandedgraytones.
                $brandedgraytones = \local_boost_union_mwp\local\branding::get_overridden_brandedgraytones(
                    $brandedgraytones
                );
            }
        }

        // If any flavour applies to this page.
        if ($flavourid != null) {
            $brandedgraytonesflavour = flavours::get_flavour_config_item_for_flavourid($flavourid, 'look_brandedgraytones');
            if (!empty($brandedgraytonesflavour) && $brandedgraytonesflavour !== THEME_BOOST_UNION_SETTING_SELECT_NOCHANGE) {
                $brandedgraytones = $brandedgraytonesflavour;
            }
        }

        // If branded gray tones are enabled now.
        if ($brandedgraytones == THEME_BOOST_UNION_SETTING_SELECT_YES) {
            // Get the brand color setting.
            $effectivebrandcolor = get_config('theme_boost_union', 'brandcolor');

            // If we are on MWP.
            if (\theme_boost_union\local\mwp::extension_present() == true) {
                // Check if a brand color is set in the MWP tenant.
                if (
                    class_exists('\\local_boost_union_mwp\\local\\branding') &&
                        method_exists('\\local_boost_union_mwp\\local\\branding', 'get_pre_scss_configurable_value')
                ) {
                    $effectivebrandcolor = \local_boost_union_mwp\local\branding::get_pre_scss_configurable_value(
                        'brandcolor',
                        $effectivebrandcolor
                    );
                }
            }

            // If any flavour applies to this page.
            if ($flavourid != null) {
                // Check if a brand color is set in the flavour.
                $flavourbrandcolor = flavours::get_flavour_config_item_for_flavourid($flavourid, 'look_brandcolor');
                if (!empty($flavourbrandcolor)) {
                    $effectivebrandcolor = $flavourbrandcolor;
                }
            }
            // Only add the branded gray tones SCSS if a brand color is actually configured,
            // because the SCSS functions below require $primary to be defined in the pre-SCSS stack.
            if (!empty($effectivebrandcolor)) {
                $scss .= <<<'SCSS'
    // Extract the hue from the primary brand color and use it to tint all
    // Bootstrap gray steps, giving them a subtle brand-color harmony.
    $bu-brand-hue: hue($primary);

    @function bu-brand-gray($lightness) {
        @return hsl($bu-brand-hue, 10%, $lightness);
    }

    $gray-100: bu-brand-gray(92%);
    $gray-200: bu-brand-gray(86%);
    $gray-300: bu-brand-gray(80%);
    $gray-400: bu-brand-gray(74%);
    $gray-500: bu-brand-gray(64%);
    $gray-600: bu-brand-gray(42%);
    $gray-700: bu-brand-gray(31%);
    $gray-800: bu-brand-gray(23%);
    $gray-900: bu-brand-gray(15%);
    SCSS;
            }
        }

        // Set custom Boost Union SCSS variable: The login container width.
        $logincontainerwidth = get_config('theme_boost_union', 'logincontainerwidth');
        // If the setting is not set.
        if (!$logincontainerwidth) {
            // Set the variable to the default setting to make sure that the SCSS variable does not remain uninitialized.
            $logincontainerwidth = '500px';
        }
        $scss .= '$bu-logincontainer-width: ' . $logincontainerwidth . ";\n";

        // Set custom Boost Union SCSS variable: The block region outside left width.
        $blockregionoutsideleftwidth = get_config('theme_boost_union', 'blockregionoutsideleftwidth');
        // If the setting is not set.
        if (!$blockregionoutsideleftwidth) {
            // Set the variable to the default setting to make sure that the SCSS variable does not remain uninitialized.
            $blockregionoutsideleftwidth = '300px';
        }
        $scss .= '$bu-blockregionoutsideleftwidth: ' . $blockregionoutsideleftwidth . ";\n";

        // Set custom Boost Union SCSS variable: The block region outside right width.
        $blockregionoutsiderightwidth = get_config('theme_boost_union', 'blockregionoutsiderightwidth');
        // If the setting is not set.
        if (!$blockregionoutsiderightwidth) {
            // Set the variable to the default setting to make sure that the SCSS variable does not remain uninitialized.
            $blockregionoutsiderightwidth = '300px';
        }
        $scss .= '$bu-blockregionoutsiderightwidth: ' . $blockregionoutsiderightwidth . ";\n";

        // Add custom Boost Union SCSS variable as goody for designers: $themerev.
        $scss .= '$themerev: ' . $CFG->themerev . ";\n";

        // Get and include the external Pre SCSS.
        $scss .= self::get_external_scss('pre');

        // If any flavour applies to this page.
        if ($flavourid != null) {
            // If there is any raw Pre SCSS in the flavour.
            $flavourrawscsspre = flavours::get_flavour_config_item_for_flavourid($flavourid, 'look_rawscsspre');
            // Append it to the SCSS stack.
            if ($flavourrawscsspre != null && !empty($flavourrawscsspre)) {
                $scss .= $flavourrawscsspre;
            }
        }

        return $scss;
    }

    /**
     * Helper function to compose a SCSS map from a PHP array.
     *
     * @param array $items The items of the map (key => value). The keys are quoted, the values are used as they are.
     * @return string The SCSS map, e.g. ("success": #00ff00, "danger": #ff0000), or () if there aren't any items.
     */
    private static function get_scss_map(array $items): string {
        $pairs = [];
        foreach ($items as $key => $value) {
            $pairs[] = '"' . $key . '": ' . $value;
        }
        return '(' . implode(', ', $pairs) . ')';
    }

    /**
     * Helper function to get the dark mode color which belongs to the light mode color which is in effect.
     *
     * A dark mode color only takes effect if there is a light mode color on the same level. And if the light mode color is
     * overridden on a higher level (flavour over MWP tenant branding over global settings), only the dark mode color of this
     * level is used. This way, a dark mode color is never combined with a light mode color from another level.
     * If there isn't any dark mode color in effect, Boost core derives the dark mode color from the light mode color.
     *
     * This function should only be used during the SCSS generation process (where the generated SCSS will be cached afterwards).
     *
     * @param string $configkey The config key of the light mode color.
     * @param string $flavourfield The flavour field of the light mode color.
     * @param string|int|null $flavourid The ID of the flavour which applies or null if there isn't any.
     * @return string|null The dark mode color or null if there isn't any in effect.
     */
    public static function get_effective_darkmode_color(
        string $configkey,
        string $flavourfield,
        $flavourid
    ): ?string {
        // If any flavour applies and if the flavour has a light mode color, the dark mode color of the flavour
        // (or none at all) is in effect.
        if ($flavourid != null && !empty(flavours::get_flavour_config_item_for_flavourid($flavourid, $flavourfield))) {
            return flavours::get_flavour_config_item_for_flavourid($flavourid, $flavourfield . 'darkmode') ?: null;
        }

        // Get the light mode color from the global settings.
        $globalvalue = get_config('theme_boost_union', $configkey);

        // If the MWP tenant branding has a dark mode color, this one is in effect.
        $tenantdarkmodevalue = self::get_mwp_branding_color($configkey . 'darkmode', null);
        if (!empty($tenantdarkmodevalue)) {
            return $tenantdarkmodevalue;
        }

        // If the MWP tenant branding has a light mode color only, there isn't a dark mode color in effect.
        if (self::get_mwp_branding_color($configkey, $globalvalue) != $globalvalue) {
            return null;
        }

        // If there isn't a light mode color in the global settings, the dark mode color there is not in effect.
        if (empty($globalvalue)) {
            return null;
        }

        // Return the dark mode color from the global settings.
        return get_config('theme_boost_union', $configkey . 'darkmode') ?: null;
    }

    /**
     * Helper function to get the color which the MWP tenant branding provides for a given color setting.
     *
     * @param string $configkey The config key of the color (in light mode or in dark mode).
     * @param string|null|false $value The value which is in effect without the MWP tenant branding.
     * @return string|null|false The potentially branding-overridden value.
     */
    private static function get_mwp_branding_color(string $configkey, $value) {
        // If we are not on MWP, return the value as it is.
        if (\theme_boost_union\local\mwp::extension_present() != true) {
            return $value;
        }

        // The light mode button brand color has a dedicated method, all other colors share a common one.
        if ($configkey == 'buttonbrandcolor') {
            $method = 'get_overridden_buttonbrandcolor';
            $arguments = [$value];
        } else {
            $method = 'get_pre_scss_configurable_value';
            $arguments = [$configkey, $value];
        }

        // Call the BU MWP class method only if the class and method exist.
        if (
            class_exists('\\local_boost_union_mwp\\local\\branding') &&
                method_exists('\\local_boost_union_mwp\\local\\branding', $method)
        ) {
            // Get the potentially branding-overridden value.
            $value = \local_boost_union_mwp\local\branding::$method(...$arguments);
        }

        return $value;
    }

    /**
     * Inject additional SCSS.
     *
     * @param \core\output\theme_config $theme The theme config object.
     * @return string
     */
    public static function get_extra_scss($theme) {
        global $CFG;

        // During the initial installation, we can't access the config table yet, so we return an empty string.
        if (during_initial_install()) {
            return '';
        }

        // Require the necessary libraries.
        require_once($CFG->dirroot . '/course/lib.php');

        // Pick the active flavour from the global scope.
        // This global variable is set in /theme/boost_union/flavour/styles.php.
        // It is only set by that file and only needed in this and another single function in this file.
        // This approach feels a bit hacky but it is the most efficient way to get the flavour ID into this function.
        global $themeboostunionappliedflavour;
        if (isset($themeboostunionappliedflavour)) {
            $flavourid = $themeboostunionappliedflavour;
        } else {
            $flavourid = null;
        }

        // Initialize extra SCSS.
        $content = '';

        // You might think that this extra SCSS function is only called for the activated theme.
        // However, due to the way how the theme_*_get_extra_scss callback functions are searched and called within Boost child
        // theme hierarchy Boost Union not only gets the extra SCSS from this function here but only from theme_boost_get_extra_scss
        // as well.
        //
        // There, the SCSS snippets for the background image and the login background images are added already to the SCSS codebase.
        // Additionally, the custom SCSS from $theme->settings->scss (which hits the SCSS settings from theme_boost_union even
        // though the code is within theme_boost) is already added to the SCSS codebase as well.
        //
        // We have to accept this fact here and must not copy the code from theme_boost_get_extra_scss into this function.
        // Instead, we must only add additionally CSS code which is based on any Boost Union-only functionality.

        // But, well, there is one exception: Boost Union Child themes.
        // Due to the described call chain, Boost Union Child won't get all the necessary extra SCSS.
        // Thus, we fetch Boost's extra SCSS if the current theme is not Union itself (i.e. a Boost Union Child theme is active).
        if (theme_boost_union_is_active_childtheme() == true) {
            $content .= theme_boost_get_extra_scss(\core\output\theme_config::load('boost_union'));
        }

        // Now, in contrast to Boost core, Boost Union should add the login page background to the body element as well.
        // Thus, check if a login background image is set.
        $loginbackgroundimagepresent = get_config('theme_boost_union', 'loginbackgroundimage');
        $loginarrangement = get_config('theme_boost_union', 'loginarrangement');

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Call the BU MWP class method only if the class and method exist.
            if (
                class_exists('\\local_boost_union_mwp\\local\\branding') &&
                    method_exists('\\local_boost_union_mwp\\local\\branding', 'get_overridden_loginbackground_present')
            ) {
                // Check as well if a login background image is set in the MWP branding settings.
                [$loginbackgroundimagepresent, $brandingloginbackgroundimagepresent] =
                        \local_boost_union_mwp\local\branding::get_overridden_loginbackground_present($loginbackgroundimagepresent);
            }
        }

        if (!empty($loginbackgroundimagepresent)) {
            if ($loginarrangement == THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_LEGACY) {
                // Legacy arrangement: same behaviour as before Moodle 5.2.
                // We first have to revert the background which is set to #page on the login page by Boost core already.
                // Doing this, we also have to make the background of the #page element transparent on the login page.
                $content .= 'body.pagelayout-login #page { ';
                $content .= "background-image: none !important;";
                $content .= "background-color: transparent !important;";
                $content .= '}';

                // Afterwards, we set the background-size attribute for the body element again.
                $content .= 'body.pagelayout-login { ';
                $content .= "background-size: cover;";
                $content .= '}';
            } else {
                // Side-by-side arrangement: the background image must appear on the left (decorative) panel only.
                // Boost core generates 'body.pagelayout-login #page .login-layout-left { background-image: ...; }' with
                // specificity (1,2,1). We suppress it here with specificity (1,3,1) so that only Boost Union's
                // class-based image selection (loginbackgroundimageN) takes effect.
                $content .= 'body.pagelayout-login.loginbackgroundimage #page .login-layout-left { ';
                $content .= "background-image: none;";
                $content .= "background-size: cover;";
                $content .= '}';
            }

            // Finally, get all possible background image urls which will be picked based on the (random) loginpageimage class.
            $loginbackgroundimagescss = self::get_loginbackgroundimage_scss();

            // If we are on MWP.
            if (\theme_boost_union\local\mwp::extension_present() == true) {
                // Call the BU MWP class method only if the class and method exist.
                if (
                    class_exists('\\local_boost_union_mwp\\local\\branding') &&
                        method_exists('\\local_boost_union_mwp\\local\\branding', 'get_overridden_loginbackground_scss')
                ) {
                    // Get the login background image SCSS from the MWP branding as well, and add it to the SCSS code.
                    $content .= \local_boost_union_mwp\local\branding::get_overridden_loginbackground_scss(
                        $loginbackgroundimagescss
                    );
                }

                // Otherwise.
            } else {
                // Add the login background image urls to the SCSS code.
                $content .= $loginbackgroundimagescss;
            }
        }

        // Boost core has the behaviour that the normal background image is not shown on the login page, only the login background
        // image is shown on the login page.
        // This is fine, but it is done improperly as the normal background image is still there on the login page and just overlaid
        // with a grey color in the #page element. This can result in flickering during the page load.
        // We try to avoid this by removing the background image from the body tag if no login background image is set.
        if (empty($loginbackgroundimagepresent)) {
            $content .= 'body.pagelayout-login { ';
            $content .= "background-image: none !important;";
            $content .= '}';
        }

        // If a login background image is present, we set its background image position.
        if (!empty($loginbackgroundimagepresent)) {
            $loginbackgroundimageposition = get_config('theme_boost_union', 'loginbackgroundimageposition');
            // Differentiate between side-by-side and legacy layout.
            switch ($loginarrangement) {
                case THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_LEGACY:
                    // Legacy arrangement:
                    // Apply background-position to the body element.
                    $content .= 'body.pagelayout-login { ';
                    $content .= "background-position: " . $loginbackgroundimageposition . ";";
                    $content .= '}';
                    break;

                default:
                    // Side-by-side arrangement:
                    // Apply background-position to the left panel only.
                    // Use .loginbackgroundimage and #page in the selector to reach specificity (1,3,1),
                    // which beats Boost core's 'body.pagelayout-login #page .login-layout-left' at (1,2,1).
                    $content .= 'body.pagelayout-login.loginbackgroundimage #page .login-layout-left { ';
                    $content .= "background-position: " . $loginbackgroundimageposition . ";";
                    $content .= '}';
                    break;
            }
        }
        // And we set the normal background image position in any case.
        $content .= 'body { ';
        $content .= "background-position: " . get_config('theme_boost_union', 'backgroundimageposition') . ";";

        // Lastly, we make sure that the (normal and login) background image is fixed and not repeated. Just to be sure.
        $content .= "background-repeat: no-repeat;";
        $content .= "background-attachment: fixed;";
        $content .= '}';

        // One more thing: Boost Union is also capable of overriding the background image and background image position in its
        // flavours.
        // So, if any flavour applies to this page, get the flavour's background image.
        if ($flavourid != null) {
            $backgroundimage = flavours::get_flavour_config_item_for_flavourid($flavourid, 'look_backgroundimage');
        } else {
            $backgroundimage = null;
        }

        // Before we handle the flavour's background image, we add the dark mode background image from the theme settings.
        // Just like the logos, the dark mode background image is only effective if the background image is set on the same
        // level as well. And if the flavour overrides the background image, the flavour's background image should remain
        // visible in dark mode instead of being replaced with the dark mode background image from the theme settings.
        // Thus, we only add the dark mode background image from the theme settings if the background image is set in
        // the theme settings as well and if the flavour does not override the background image.
        if (
            empty($backgroundimage) && !empty(get_config('theme_boost_union', 'backgroundimage')) &&
                !empty(get_config('theme_boost_union', 'backgroundimagedarkmode'))
        ) {
            // Compose the URL to the dark mode background image.
            // The URL is composed with the Boost Union theme config, even if a Boost Union Child theme is active, as the file
            // is stored in Boost Union's filearea. This is the same way as the background image is handled in the
            // extra SCSS of Boost core for Boost Union Child themes (see above).
            $backgroundimagedarkmodeurl = \core\output\theme_config::load('boost_union')->setting_file_url(
                'backgroundimagedarkmode',
                'backgroundimagedarkmode'
            );

            // And add it to the SCSS code.
            // The dark mode background image is wrapped into the same media query as the background image which is added
            // by theme_boost_get_extra_scss() in /theme/boost/lib.php. There, the background image is only added on screens
            // which are at least 768px wide. Thus, the dark mode background image just replaces the background image
            // on these screens and does not appear on smaller screens where the background image is not shown either.
            // Apart from that, we use the dark-mode mixin from Moodle core to scope the rule to the dark color mode and we
            // adhere the fact that we must not overwrite the login page background image.
            $content .= '@media (min-width: 768px) {';
            $content .= 'body:not(.pagelayout-login) { ';
            $content .= '@include dark-mode { ';
            $content .= 'background-image: url("' . $backgroundimagedarkmodeurl . '");';
            $content .= '} } }';
        }

        // Now, if any flavour applies to this page.
        if ($flavourid != null) {
            // And if the flavour has a background image.
            if ($backgroundimage != null && !empty($backgroundimage)) {
                // Compose the URL to the flavour's background image.
                $backgroundimageurl = \moodle_url::make_pluginfile_url(
                    \context_system::instance()->id,
                    'theme_boost_union',
                    'flavours_look_backgroundimage',
                    $flavourid,
                    '/' . theme_get_revision(),
                    '/' . $backgroundimage
                );

                // And add it to the SCSS code, adhering the fact that we must not overwrite the login page background image again.
                // Boost core shows the global background image only on screens which are at least 768px wide
                // (see theme_boost_get_extra_scss()). As the flavour background image overrides the global background image,
                // it has to be limited to the same screen sizes.
                $content .= '@media (min-width: 768px) {';
                $content .= 'body:not(.pagelayout-login) { ';
                $content .= 'background-image: url("' . $backgroundimageurl . '");';
                $content .= "background-size: cover;";
                $content .= '} }';

                // And if the flavour has a dark mode background image as well.
                // The dark mode background image of the flavour is only effective if the flavour has a background image
                // as well, that's why it is handled within this condition.
                $backgroundimagedarkmode = flavours::get_flavour_config_item_for_flavourid(
                    $flavourid,
                    'look_backgroundimagedarkmode'
                );
                if ($backgroundimagedarkmode != null && !empty($backgroundimagedarkmode)) {
                    // Compose the URL to the flavour's dark mode background image.
                    $backgroundimagedarkmodeurl = \moodle_url::make_pluginfile_url(
                        \context_system::instance()->id,
                        'theme_boost_union',
                        'flavours_look_backgroundimagedarkmode',
                        $flavourid,
                        '/' . theme_get_revision(),
                        '/' . $backgroundimagedarkmode
                    );

                    // And add it to the SCSS code, scoped to the dark color mode with the dark-mode mixin from Moodle core
                    // and adhering the fact that we must not overwrite the login page background image again.
                    // Just like the flavour background image, the flavour dark mode background image is limited to the
                    // screen sizes where Boost core shows the global background image.
                    $content .= '@media (min-width: 768px) {';
                    $content .= 'body:not(.pagelayout-login) { ';
                    $content .= '@include dark-mode { ';
                    $content .= 'background-image: url("' . $backgroundimagedarkmodeurl . '");';
                    $content .= '} } }';
                }
            }
            // And if a background image position is set in the flavour.
            $backgroundimageposition = flavours::get_flavour_config_item_for_flavourid(
                $flavourid,
                'look_backgroundimagepos'
            );
            if ($backgroundimageposition != null && $backgroundimageposition != THEME_BOOST_UNION_SETTING_SELECT_NOCHANGE) {
                // Set the background position in the SCSS code, adhering the fact that we must not overwrite the login page
                // background image position again.
                $content .= 'body:not(.pagelayout-login) { ';
                $content .= "background-position: " . $backgroundimageposition . ";";
                $content .= '}';
            }
        }

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Call the BU MWP class method only if the class and method exist.
            if (
                class_exists('\\local_boost_union_mwp\\local\\branding') &&
                    method_exists('\\local_boost_union_mwp\\local\\branding', 'get_extra_scss_custom_scss')
            ) {
                // Get the custom SCSS from the tenant branding and add it to the SCSS code.
                $content .= \local_boost_union_mwp\local\branding::get_extra_scss_custom_scss();
            }
        }

        // Now we want to add the custom SCSS from the flavour.
        // If any flavour applies to this page.
        if ($flavourid != null) {
            // If there is any raw SCSS in the flavour.
            $flavourrawscss = flavours::get_flavour_config_item_for_flavourid($flavourid, 'look_rawscss');
            // Append it to the SCSS stack.
            if ($flavourrawscss != null && !empty($flavourrawscss)) {
                $content .= $flavourrawscss;
            }
        }

        // For the rest of this function, we add SCSS snippets to the SCSS stack based on enabled admin settings.
        // This is done here as it is quite easy to do. As an alternative, it could also been done in post.scss by using
        // SCSS variables with @if conditions and SCSS variables. However, we preferred to do it here in a single place.

        // Setting: Activity icon purpose.
        $content .= self::get_scss_for_activity_icon_purpose($theme);

        // Setting: Navbar styles.
        $content .= self::get_scss_navbar($theme, $flavourid);

        // Setting: Login page.
        $content .= self::get_scss_loginpage();

        // Setting: Mark external links.
        $content .= self::get_scss_to_mark_external_links($theme);

        // Setting: Mark mailto links.
        $content .= self::get_scss_to_mark_mailto_links($theme);

        // Setting: Mark broken links.
        $content .= self::get_scss_to_mark_broken_links($theme);

        // Setting: Course overview block.
        $content .= self::get_scss_courseoverview_block($theme);

        return $content;
    }

    /**
     * Add background images from setting 'loginbackgroundimage' to SCSS.
     *
     * @return string
     */
    public static function get_loginbackgroundimage_scss() {
        // Initialize variables.
        $count = 0;
        $scss = '';

        // Get all files from filearea.
        $files = login::get_loginbackgroundimage_files();

        // Get the login page arrangement setting to generate only the necessary CSS.
        $loginarrangement = get_config('theme_boost_union', 'loginarrangement');

        // Add URL of uploaded images to equivalent class.
        foreach ($files as $file) {
            $count++;
            // Get url from file.
            $url = \core\url::make_pluginfile_url(
                $file->get_contextid(),
                $file->get_component(),
                $file->get_filearea(),
                $file->get_itemid(),
                $file->get_filepath(),
                $file->get_filename()
            );
            // Differentiate between side-by-side and legacy layout.
            switch ($loginarrangement) {
                case THEME_BOOST_UNION_SETTING_LOGINARRANGEMENT_LEGACY:
                    // Legacy arrangement:
                    // Set the background image on the body element.
                    $scss .= 'body.pagelayout-login.loginbackgroundimage' . $count . ' {';
                    $scss .= 'background-image: url("' . $url . '");';
                    $scss .= '}';
                    break;

                default:
                    // Side-by-side arrangement:
                    // Set the background image on the left (decorative) panel.
                    $scss .= 'body.pagelayout-login.loginbackgroundimage' . $count . ' #page .login-layout-left {';
                    $scss .= 'background-image: url("' . $url . '");';
                    $scss .= '}';
                    break;
            }
        }

        return $scss;
    }

    /**
     * Returns the SCSS code to modify the activity icon purpose.
     *
     * @param \core\output\theme_config $theme The theme config object.
     * @return string
     */
    public static function get_scss_for_activity_icon_purpose($theme) {
        // Initialize SCSS snippet.
        $scss = '';

        // Get installed activity modules.
        $installedactivities = get_module_types_names();

        // Get the activity purposes which are supported by Boost Union (including the 'other' purpose as an activity can be
        // configured to be not branded at all).
        $supportedpurposes = settings::get_activity_purposes(true);

        // Iterate over all existing activities.
        foreach ($installedactivities as $modname => $modinfo) {
            // Get default purpose of activity module.
            $defaultpurpose = plugin_supports('mod', $modname, FEATURE_MOD_PURPOSE, MOD_PURPOSE_OTHER);

            // If the plugin does not have any default purpose.
            if (!$defaultpurpose) {
                // Fallback to "other" purpose.
                $defaultpurpose = MOD_PURPOSE_OTHER;
            }

            // If the activity purpose setting is set and differs from the activity's default purpose.
            $activitypurpose = get_config('theme_boost_union', 'activitypurpose' . $modname);
            if ($activitypurpose && $activitypurpose != $defaultpurpose) {
                // If the configured purpose is not supported (anymore) by Boost Union, we must not compose any SCSS code for it.
                // Otherwise, the $activity-icon-colors SCSS map would not hold a color for this purpose and the
                // recolor-icon-important mixin would be called with a null color which would break the whole SCSS compilation.
                if (!in_array($activitypurpose, $supportedpurposes)) {
                    // Skip this activity.
                    continue;
                }

                // Add CSS to modify the activity purpose color in the activity chooser and the activity icon.
                $scss .= '.activity.modtype_' . $modname . ' .activityiconcontainer.courseicon img,';
                // If the activity is mod_lti, we have to check the whole class name for the activity chooser as Moodle
                // uses a class like modtype_mod_lti_type_1 there.
                if ($modname == 'lti') {
                    $scss .= '.modchoosercontainer [class*="modicon_' . $modname . '"].activityiconcontainer img,';
                } else {
                    $scss .= '.modchoosercontainer .modicon_' . $modname . '.activityiconcontainer img,';
                }
                $scss .= '#page-header .modicon_' . $modname . '.activityiconcontainer img,';
                $scss .= '#page-course-overview #' . $modname . '_overview_title .activityiconcontainer img';
                $scss .= '{';
                // If the purpose is now different than 'other', change the filter to the new color (and force it with important).
                if ($activitypurpose != MOD_PURPOSE_OTHER) {
                    $scss .= '@include recolor-icon-important(map-get($activity-icon-colors, "' . $activitypurpose . '"), 1);';

                    // In the dark color mode, the activity icons are colored differently: Either with the dedicated
                    // dark mode color of the purpose (which the pre SCSS provides in the $bu-activity-icon-colors-darkmode map)
                    // or, just like Boost core does it in /theme/boost/scss/moodle/icons.scss, with a lighter tint of the
                    // light mode color. Change the filter to the dark mode color of the new purpose as well.
                    $scss .= '@include dark-mode {';
                    $scss .= '@if map-has-key($bu-activity-icon-colors-darkmode, "' . $activitypurpose . '") {';
                    $scss .= '@include recolor-icon-important(map-get($bu-activity-icon-colors-darkmode, "' .
                            $activitypurpose . '"), 1);';
                    $scss .= '} @else {';
                    $scss .= '@include recolor-icon-important(tint-color(map-get($activity-icon-colors, "' .
                            $activitypurpose . '"), 30%), 1);';
                    $scss .= '}';
                    $scss .= '}';

                    // Otherwise, the filter is removed.
                } else {
                    $scss .= 'filter: none !important;';
                }
                $scss .= '}';
            }
        }
        return $scss;
    }

    /**
     * Returns the SCSS code to add an external link icon after external links to mark them visually.
     *
     * @param \core\output\theme_config $theme The theme config object.
     * @return string
     */
    public static function get_scss_to_mark_external_links($theme) {
        global $CFG;

        // Initialize SCSS snippet.
        $scss = '';

        // If the corresponding setting is set to 'yes'.
        $markexternallinksconfig = get_config('theme_boost_union', 'markexternallinks');
        if (isset($markexternallinksconfig) && $markexternallinksconfig == THEME_BOOST_UNION_SETTING_SELECT_YES) {
            // Get the scope setting.
            $scope = get_config('theme_boost_union', 'markexternallinksscope');

            // Prepare the CSS selectors depending on the configured scope.
            switch ($scope) {
                case THEME_BOOST_UNION_SETTING_MARKLINKS_COURSEMAIN:
                    $topltrselector = 'body.dir-ltr.path-course-view #region-main';
                    $toprtlselector = 'body.dir-rtl.path-course-view #region-main';
                    break;
                case THEME_BOOST_UNION_SETTING_MARKLINKS_WHOLEPAGE:
                default:
                    $topltrselector = 'body.dir-ltr';
                    $toprtlselector = 'body.dir-rtl';
                    break;
            }

            // SCSS to add external link icon after the link and respect LTR and RTL while doing this.
            $scss = $topltrselector . ' a:not([href^="' . $CFG->wwwroot . '"])[href^="http://"]::after,' .
                    $topltrselector . ' a:not([href^="' . $CFG->wwwroot . '"])[href^="https://"]::after {
                @include externallink(ltr);
            }';
            $scss .= $toprtlselector . ' a:not([href^="' . $CFG->wwwroot . '"])[href^="http://"]::before,' .
                    $toprtlselector . ' a:not([href^="' . $CFG->wwwroot . '"])[href^="https://"]::before {
                @include externallink(rtl);
            }';

            // Revert some things depending on the configured scope.
            if ($scope == THEME_BOOST_UNION_SETTING_MARKLINKS_WHOLEPAGE) {
                // While adding the external link icon to text links is perfectly fine and intended, the SCSS code also
                // matches on image links. And this should be avoided for optical reasons.
                // Unfortunately, we can't select _all_ images which are surrounded by links with pure CSS.
                // But we can at least revert the external link icon in images and other assets which we know that should not
                // get it:
                // * Everything inside the frontpage slider.
                $scss .= '#themeboostunionslider a::before, #themeboostunionslider a::after {
                    display: none;
                }';

                // Moodle adds a hardcoded external-link icon to several links:
                // * The "services and support" link in the questionmark menu (which should point to moodle.com/help, but may also
                // point to the URL in the $CFG->servicespage setting).
                // * The "contact site support" link in the questionmark menu (as soon as the URL in the $CFG->supportpage setting
                // is set).
                // * The links to the Moodle docs (which are created with the get_docs_url() helper function).
                // * The "Chat to course participants" link in the questionmark menu (as soon as the communication setting is set
                // within a course).
                // * The "Give feedback about this software" link in the questionmark menu (if the $CFG->enableuserfeedback setting
                // is enabled).
                // * The "EXIF remover" link on /admin/settings.php?section=exifremover.
                // * Anything else which is shown in the call-to-action notification banners on the Dashboard
                // (Currently just the "Give feedback about this software" link as well).
                // These icons become obsolete now. We remove them with the sledgehammer.
                $scss .= '.footer-support-link a[href^="https://moodle.com/help/"] .fa-arrow-up-right-from-square,
                        .footer-support-link a[target="_blank"] .fa-arrow-up-right-from-square';
                if (!empty($CFG->servicespage)) {
                    $scss .= ', .footer-support-link a[href="' . $CFG->servicespage . '"] .fa-arrow-up-right-from-square';
                }
                if (!empty($CFG->supportpage)) {
                    $scss .= ', a[href="' . $CFG->supportpage . '"] .fa-arrow-up-right-from-square';
                }
                if (!empty($CFG->enableuserfeedback)) {
                    $scss .= ', a[href^="https://feedback.moodle.org"] .fa-arrow-up-right-from-square,
                    a[href^="https://feedback.moodle.org"] .ms-1';
                }
                $scss .= ', a[href^="' . get_docs_url() . '"] .fa-arrow-up-right-from-square,
                        a[href^="https://exiftool.sourceforge.net"] .fa-arrow-up-right-from-square,
                        div.cta a .fa-arrow-up-right-from-square {
                    display: none;
                }';
            }
        }
        return $scss;
    }

    /**
     * Returns the SCSS to add a broken-chain symbol in front of broken links and make the font red to mark them visually.
     *
     * @param \core\output\theme_config $theme The theme config object.
     * @return string
     */
    public static function get_scss_to_mark_broken_links($theme) {
        // Initialize SCSS snippet.
        $scss = '';

        // If the corresponding setting is set to 'yes'.
        $markbrokenlinksconfig = get_config('theme_boost_union', 'markbrokenlinks');
        if (isset($markbrokenlinksconfig) && $markbrokenlinksconfig == THEME_BOOST_UNION_SETTING_SELECT_YES) {
            // Set font color to the 'danger' color.
            // In the dark color mode, the 'danger' color is lightened (like Moodle core does it for the .text-danger utility)
            // so that it remains readable on the dark background.
            $scss .= 'a[href*="/brokenfile.php"] {
                color: $danger;
                @include dark-mode {
                    color: dark-readable($danger);
                }
            }';

            // SCSS to add broken-chain icon in front of the link and respect LTR and RTL while doing this.
            $scss .= 'body.dir-ltr a[href*="/brokenfile.php"]::before {
                font-family: "#{$fa-style-family}";
                content: "\f127" !important;
                font-weight: 900;
                padding-right: 0.25rem;
            }';
            $scss .= 'body.dir-rtl a[href*="/brokenfile.php"]::after {
                font-family: "#{$fa-style-family}";
                content: "\f127" !important;
                font-weight: 900;
                padding-left: 0.25rem;
            }';
        }

        return $scss;
    }

    /**
     * Returns the SCSS to add an envelope symbol in front of mailto links to mark them visually.
     *
     * @param \core\output\theme_config $theme The theme config object.
     * @return string
     */
    public static function get_scss_to_mark_mailto_links($theme) {
        // Initialize SCSS snippet.
        $scss = '';

        // If the corresponding setting is set to 'yes'.
        $markmailtolinksconfig = get_config('theme_boost_union', 'markmailtolinks');
        if (isset($markmailtolinksconfig) && $markmailtolinksconfig == THEME_BOOST_UNION_SETTING_SELECT_YES) {
            // Get the scope setting.
            $scope = get_config('theme_boost_union', 'markmailtolinksscope');

            // Prepare the CSS selectors depending on the configured scope.
            switch ($scope) {
                case THEME_BOOST_UNION_SETTING_MARKLINKS_COURSEMAIN:
                    $topltrselector = 'body.dir-ltr.path-course-view #region-main';
                    $toprtlselector = 'body.dir-rtl.path-course-view #region-main';
                    break;
                case THEME_BOOST_UNION_SETTING_MARKLINKS_WHOLEPAGE:
                default:
                    $topltrselector = 'body.dir-ltr';
                    $toprtlselector = 'body.dir-rtl';
                    break;
            }

            // SCSS to add envelope icon in front of the link and respect LTR and RTL while doing this.
            $scss .= $topltrselector . ' a[href^="mailto"]::before {
                @include mailtolink(ltr);
            }';
            $scss .= $toprtlselector . ' a[href^="mailto"]::after {
                @include mailtolink(rtl);
            }';
        }

        return $scss;
    }

    /**
     * Returns the SCSS code to hide the course image and/or the course progress in the course overview block, depending
     * on the theme settings courseoverviewshowcourseimages and courseoverviewshowcourseprogress respectively.
     *
     * @param \core\output\theme_config $theme The theme config object.
     * @return string
     */
    public static function get_scss_courseoverview_block($theme) {
        // Initialize SCSS snippet.
        $scss = '';

        // Selector for the course overview block.
        $blockselector = '.block_myoverview.block div[data-region="courses-view"]';

        // Get the course image setting, defaults to true if the setting does not exist.
        $courseoverviewshowcourseimagesconfig = get_config('theme_boost_union', 'courseoverviewshowcourseimages');
        if (!isset($courseoverviewshowcourseimagesconfig)) {
            $showcourseimagescard = true;
            $showcourseimageslist = true;
            $showimagessummary = true;
        } else {
            $showcourseimages = explode(',', $courseoverviewshowcourseimagesconfig);
            $showcourseimagescard = in_array(THEME_BOOST_UNION_SETTING_COURSEOVERVIEW_SHOWCOURSEIMAGES_CARD, $showcourseimages);
            $showcourseimageslist = in_array(THEME_BOOST_UNION_SETTING_COURSEOVERVIEW_SHOWCOURSEIMAGES_LIST, $showcourseimages);
            $showimagessummary = in_array(THEME_BOOST_UNION_SETTING_COURSEOVERVIEW_SHOWCOURSEIMAGES_SUMMARY, $showcourseimages);
        }

        // If the corresponding settings are set to false.
        if (!$showimagessummary) {
            $listitemselector = $blockselector . ' .course-summaryitem > .row ';
            $scss .= $listitemselector . '> .col-md-2 { display: none !important; }' . PHP_EOL;
            $scss .= $listitemselector . '> .col-md-9 { @extend .col-md-11; }' . PHP_EOL;
        }
        if (!$showcourseimageslist) {
            $listitemselector = $blockselector . ' .course-listitem:not(.course-summaryitem) > .row ';
            $scss .= $listitemselector . '> .col-md-2 { display: none !important; }' . PHP_EOL;
            $scss .= $listitemselector . '> .col-md-9 { @extend .col-md-11; }' . PHP_EOL;
        }
        if (!$showcourseimagescard) {
            $scss .= $blockselector . ' .card-img-top { display: none !important; }' . PHP_EOL;
        }

        // Get the course progress setting, defaults to true if the setting does not exist.
        $courseoverviewshowcourseprogressconfig = get_config('theme_boost_union', 'courseoverviewshowcourseprogress');
        if (
            !isset($courseoverviewshowcourseprogressconfig) ||
                $courseoverviewshowcourseprogressconfig == THEME_BOOST_UNION_SETTING_SELECT_YES
        ) {
            $showcourseprogress = true;
        } else {
            $showcourseprogress = false;
        }

        // If the corresponding setting is set to false.
        if (!$showcourseprogress) {
            $scss .= $blockselector . ' .progress-text { display: none !important; }' . PHP_EOL;
        }

        return $scss;
    }

    /**
     * Returns the SCSS code to be used in the navbar.
     *
     * @param theme_config $theme The theme config object.
     * @param int|null $flavourid The ID of the flavour to apply, or null for global settings.
     * @return string
     */
    public static function get_scss_navbar($theme, $flavourid = null) {
        // Initialize SCSS snippet.
        $scss = '';

        // Set styles bases on the maxlogowidth setting.
        if (!empty(get_config('theme_boost_union', 'maxlogowidth'))) {
            $scss .= '.navbar-brand, .navbar-brand .logo {
                    max-width: ' . get_config('theme_boost_union', 'maxlogowidth') . ';
                    height: auto;
            }' . PHP_EOL;
        }

        // Set styles based on the maxsitenamewidth setting.
        // Apply only to medium-size screens where the layout issue occurs.
        if (!empty(get_config('theme_boost_union', 'maxsitenamewidth'))) {
            $scss .= '@include media-breakpoint-only(md) {
                .navbar-brand .sitename {
                    @extend .text-truncate;
                    max-width: ' . get_config('theme_boost_union', 'maxsitenamewidth') . ';
                }
            }' . PHP_EOL;
        }

        // Set styles based on the navbartint setting (only effective for colored navbar variants).
        $navbarcolorsetting = get_config('theme_boost_union', 'navbarcolor');

        // If we are on MWP.
        if (\theme_boost_union\local\mwp::extension_present() == true) {
            // Call the BU MWP class method only if the class and method exist.
            if (
                class_exists('\\local_boost_union_mwp\\local\\branding') &&
                    method_exists('\\local_boost_union_mwp\\local\\branding', 'get_overridden_navbarcolor')
            ) {
                // Get the potentially branding-overridden value for navbarcolor.
                $navbarcolorsetting = \local_boost_union_mwp\local\branding::get_overridden_navbarcolor($navbarcolorsetting);
            }
        }

        // If a flavour applies.
        if ($flavourid != null) {
            $navbarcolorflavour = flavours::get_flavour_config_item_for_flavourid($flavourid, 'look_navbarcolor');
            if (!empty($navbarcolorflavour) && $navbarcolorflavour != THEME_BOOST_UNION_SETTING_SELECT_NOCHANGE) {
                $navbarcolorsetting = $navbarcolorflavour;
            }
        }
        if (
            $navbarcolorsetting == THEME_BOOST_UNION_SETTING_NAVBARCOLOR_COLOREDLIGHT ||
            $navbarcolorsetting == THEME_BOOST_UNION_SETTING_NAVBARCOLOR_COLOREDDARK
        ) {
            // Resolve the effective tint: flavour overrides global setting.
            $navbartintsetting = get_config('theme_boost_union', 'navbartint');

            // If we are on MWP.
            if (\theme_boost_union\local\mwp::extension_present() == true) {
                // Call the BU MWP class method only if the class and method exist.
                if (
                    class_exists('\\local_boost_union_mwp\\local\\branding') &&
                        method_exists('\\local_boost_union_mwp\\local\\branding', 'get_overridden_navbartint')
                ) {
                    // Get the potentially branding-overridden value for navbartint.
                    $navbartintsetting = \local_boost_union_mwp\local\branding::get_overridden_navbartint($navbartintsetting);
                }
            }

            // If a flavour applies.
            if ($flavourid != null) {
                $navbartintflavour = flavours::get_flavour_config_item_for_flavourid($flavourid, 'look_navbartint');
                if (!empty($navbartintflavour)) {
                    $navbartintsetting = $navbartintflavour;
                }
            }
            // Fall back to the primary brand color if no tint is set.
            if (empty($navbartintsetting)) {
                $navbartintsetting = get_config('theme_boost_union', 'brandcolor');
            }
            // If a color is now available (either tint or brand color), override the navbar background.
            // The color is set into the --bu-navbar-bg custom property which scss/boost_union/post.scss overrides with a
            // more specific selector in the dark color mode so that the navbar is always dark there.
            if (!empty($navbartintsetting)) {
                $scss .= '.navbar.bg-primary {
                    --bu-navbar-bg: ' . $navbartintsetting . ';
                    background-color: var(--bu-navbar-bg) !important;
                }' . PHP_EOL;
            }
        }

        return $scss;
    }

    /**
     * Returns the SCSS code to be used on the login page.
     *
     * @return string
     */
    public static function get_scss_loginpage() {
        // Initialize SCSS snippet.
        $scss = '';

        // Get the login branding settings.
        $loginlogomaxwidth = get_config('theme_boost_union', 'loginlogomaxwidth');
        $loginlogomaxheight = get_config('theme_boost_union', 'loginlogomaxheight');

        // If at least one of the width and height settings is set.
        if (!empty($loginlogomaxwidth) || !empty($loginlogomaxheight)) {
            // Set styles for the login logo to limit the max width and height and keep the aspect ratio.
            // This covers the dark mode login logo as well which is rendered as separate image.
            $scss .= '#page-login-index #logoimage, #page-login-index #logoimagedarkmode {' . PHP_EOL;
            if (!empty($loginlogomaxwidth)) {
                $scss .= '    max-width: ' . $loginlogomaxwidth . ';' . PHP_EOL;
            }
            if (!empty($loginlogomaxheight)) {
                $scss .= '    max-height: ' . $loginlogomaxheight . ';' . PHP_EOL;
            }
            $scss .= 'width: auto;
                height: auto;
            }' . PHP_EOL;
        }

        return $scss;
    }

    /**
     * Gets and returns the external SCSS based on the theme configuration.
     *
     * @param string $type The type of SCSS which is requested (pre or post).
     * @return string
     */
    public static function get_external_scss($type) {
        global $CFG;

        // Require file library.
        require_once($CFG->libdir . '/filelib.php');

        // If an invalid type was requested, return directly.
        if ($type != 'pre' && $type != 'post') {
            return '';
        }

        // Get the SCSS source.
        $scsssource = get_config('theme_boost_union', 'extscsssource');

        // If fetching external SCSS is disabled, return directly.
        if ($scsssource == THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_NONE) {
            return '';
        }

        // If the admin wanted to use download URLs.
        if ($scsssource == THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_DOWNLOAD) {
            // Get the URL config.
            switch ($type) {
                case 'post':
                    $url = get_config('theme_boost_union', 'extscssurlpost');
                    break;
                case 'pre':
                    $url = get_config('theme_boost_union', 'extscssurlpre');
                    break;
            }

            // If the URL is empty, return directly.
            if (empty($url)) {
                return '';
            }

            // If the URL is invalid, return directly.
            // This should not happen as the URL has already validated when the setting was stored,
            // but better be safe than sorry.
            if (filter_var($url, FILTER_VALIDATE_URL) === false) {
                return '';
            }

            // Otherwise, if the admin wanted to use a private Github repository.
        } else if ($scsssource == THEME_BOOST_UNION_SETTING_EXTSCSSSOURCE_GITHUB) {
            // Get the file path.
            switch ($type) {
                case 'post':
                    $ghfilepath = get_config('theme_boost_union', 'extscssgithubpostfilepath');
                    break;
                case 'pre':
                    $ghfilepath = get_config('theme_boost_union', 'extscssgithubprefilepath');
                    break;
            }

            // Compose the request URL for the Github API.
            $ghuser = get_config('theme_boost_union', 'extscssgithubuser');
            $ghrepo = get_config('theme_boost_union', 'extscssgithubrepo');
            // If a custom Github API URL is set in config.php, use it. Otherwise, use the default Github API URL.
            if (isset($CFG->theme_boost_union_githubapiurl) && !empty($CFG->theme_boost_union_githubapiurl)) {
                $ghapiurl = $CFG->theme_boost_union_githubapiurl;
            } else {
                $ghapiurl = 'https://api.github.com';
            }
            $ghurl = $ghapiurl . '/repos/' . $ghuser . '/' . $ghrepo . '/contents/' . $ghfilepath;

            // Get the download URL from the Github API.
            $curl2 = new \curl();
            $curl2header = [
                'Accept: application/vnd.github+json',
                'Authorization: Bearer ' . get_config('theme_boost_union', 'extscssgithubtoken'),
                'X-GitHub-Api-Version: 2022-11-28',
            ];
            $curl2->setHeader($curl2header);
            $curl2ret = $curl2->get($ghurl);

            // If cURL had an error, return directly (as we cannot do anything about it).
            $curl2errno = $curl2->get_errno();
            if (!empty($curl2errno)) {
                return '';
            }

            // If cURL did get anything different than HTTP 200, return directly
            // (as we have to assume that something is broken).
            $curl2info = $curl2->get_info();
            if ($curl2info['http_code'] != 200) {
                return '';
            }

            // Decode the JSON from the Github API JSON data.
            $curl2data = json_decode($curl2ret);

            // If the JSON data does not contain a download URL, return directly.
            if (is_object($curl2data) !== true || property_exists($curl2data, 'download_url') !== true) {
                return '';
            }

            // Extract the download URL from the JSON data.
            $url = $curl2data->download_url;

            // If the URL is empty, return directly.
            if (empty($url)) {
                return '';
            }

            // If the URL is invalid, return directly.
            // This should not happen as the URL came directly from Github,
            // but better be safe than sorry.
            if (filter_var($url, FILTER_VALIDATE_URL) === false) {
                return '';
            }
        }

        // Initialize cURL.
        $curl = new \curl();

        // If the URL is blocked, return directly.
        // Again, this should not happen as the URL has already checked when the setting was stored,
        // but the setting may have changed in the meantime.
        if ($curl->get_security()->url_is_blocked($url)) {
            return '';
        }
        // Get the external SCSS.
        $extscss = $curl->get($url);

        // If cURL had an error, return directly (as we cannot do anything about it).
        $curlerrno = $curl->get_errno();
        if (!empty($curlerrno)) {
            return '';
        }

        // If cURL did get anything different than HTTP 200, return directly
        // (as we have to assume that something is broken).
        $curlinfo = $curl->get_info();
        if ($curlinfo['http_code'] != 200) {
            return '';
        }

        // If external SCSS validation is enabled.
        if (get_config('theme_boost_union', 'extscssvalidation') == THEME_BOOST_UNION_SETTING_SELECT_YES) {
            // If the fetched SCSS code cannot be compiled, return directly
            // (as we must not include broken SCSS code).
            $compiler = new \core_scss();
            try {
                $compiler->compile($extscss);
            } catch (\Exception $e) {
                return '';
            }
        }

        // Now return the (hopefully valid and working) SCSS code.
        return $extscss;
    }
}
