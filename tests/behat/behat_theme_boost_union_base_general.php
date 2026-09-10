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
 * Theme Boost Union - General custom Behat rules
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../lib/behat/behat_base.php');

use Behat\Mink\Exception\ExpectationException;
use Behat\Mink\Exception\DriverException;
use Behat\Mink\Exception\ElementNotFoundException;
use Moodle\BehatExtension\Exception\SkippedException;

/**
 * Class behat_theme_boost_union_base_general
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_theme_boost_union_base_general extends behat_base {
    /** @var bool Whether the current scenario has simulated the companion plugin tool_imagepicker to be not installed. */
    protected bool $toolimagepickersimulated = false;

    /**
     * Checks if the given DOM element has the given computed style.
     *
     * @copyright 2023 Alexander Bias <bias@alexanderbias.de>
     * @Then DOM element :arg1 should have computed style :arg2 :arg3
     * @param string $selector
     * @param string $style
     * @param string $value
     * @throws ExpectationException
     */
    public function dom_element_should_have_computed_style($selector, $style, $value) {
        $stylejs = "
            return (
                window.getComputedStyle(document.querySelector('$selector')).getPropertyValue('$style')
            )
        ";
        $computedstyle = $this->evaluate_script($stylejs);
        if ($computedstyle != $value) {
            throw new ExpectationException(
                'The \'' . $selector . '\' DOM element does not have the computed style \'' .
                    $style . '\'=\'' . $value . '\', it has the computed style \'' . $computedstyle . '\' instead.',
                $this->getSession()
            );
        }
    }

    /**
     * Checks if the given DOM element does not have the given computed style.
     *
     * @copyright 2024 Alexander Bias <bias@alexanderbias.de>
     * @Then DOM element :arg1 should not have computed style :arg2 :arg3
     * @param string $selector
     * @param string $style
     * @param string $value
     * @throws ExpectationException
     */
    public function dom_element_should_not_have_computed_style($selector, $style, $value) {
        $stylejs = "
            return (
                window.getComputedStyle(document.querySelector('$selector')).getPropertyValue('$style')
            )
        ";
        $computedstyle = $this->evaluate_script($stylejs);
        if ($computedstyle == $value) {
            throw new ExpectationException('The \'' . $selector . '\' DOM element does have the computed style \'' .
                $style . '\'=\'' . $computedstyle . '\', but it should not have it.', $this->getSession());
        }
    }

    /**
     * Checks if the given DOM element has a background image with the given file name.
     *
     * @copyright 2024 Alexander Bias <bias@alexanderbias.de>
     * @Then DOM element :arg1 should have background image with file name :arg2
     * @param string $selector
     * @param string $filename
     * @throws ExpectationException
     */
    public function dom_element_should_have_background_image($selector, $filename) {
        $stylejs = "
            return (
                window.getComputedStyle(document.querySelector('$selector')).getPropertyValue('background-image')
            )
        ";
        $computedstyle = $this->evaluate_script($stylejs);
        $urlmatches = [];
        preg_match('/url\(["\']?(.*?)["\']?\)/', $computedstyle, $urlmatches);
        $urlfromjs = $urlmatches[1];
        // Strip the query string (like the 'rev' parameter which is added for cache busting) from the URL
        // before the file name is picked.
        $basenamefromjs = basename(parse_url($urlfromjs, PHP_URL_PATH));
        if ($basenamefromjs != $filename) {
            throw new ExpectationException(
                'The \'' . $selector . '\' DOM element does not have a background image with the file ' .
                    'name \'' . $filename . '\', it has the file name \'' . $basenamefromjs . '\' instead.',
                $this->getSession()
            );
        }
    }

    /**
     * Checks if the background image of the given DOM element has been loaded successfully by the browser.
     *
     * In contrast to a real image element, a CSS background image does not offer any DOM property which would tell us
     * if the browser was able to load the referenced file. That's why we pick the URL from the computed style and let
     * the browser load it once again into a detached image object where we can observe the result.
     *
     * @copyright 2026 Alexander Bias <bias@alexanderbias.de>
     * @Then DOM element :arg1 should have a successfully loaded background image
     * @param string $selector
     * @throws ExpectationException
     */
    public function dom_element_should_have_a_successfully_loaded_background_image($selector) {
        // Start loading the background image. As this happens asynchronously, we just store the outcome in a global
        // variable which we poll afterwards.
        $startjs = "
            (function() {
                window.M_theme_boost_union_bgimage = 'pending';
                var element = document.querySelector('$selector');
                if (element === null) {
                    window.M_theme_boost_union_bgimage = 'notfound';
                    return;
                }
                var style = window.getComputedStyle(element).getPropertyValue('background-image');
                var matches = style.match(/url\([\"']?(.*?)[\"']?\)/);
                if (matches === null) {
                    window.M_theme_boost_union_bgimage = 'nobackgroundimage';
                    return;
                }
                var image = new Image();
                image.onload = function() {
                    window.M_theme_boost_union_bgimage = 'loaded';
                };
                image.onerror = function() {
                    window.M_theme_boost_union_bgimage = 'broken|' + matches[1];
                };
                image.src = matches[1];
            })();
        ";
        $this->execute_script($startjs);

        // Wait until the browser has finished loading the image.
        $result = $this->spin(function ($context) {
            $status = $context->evaluate_script("return window.M_theme_boost_union_bgimage;");
            return ($status !== 'pending') ? $status : false;
        });

        if ($result !== 'loaded') {
            switch ($result) {
                case 'notfound':
                    $message = 'The \'' . $selector . '\' DOM element does not exist.';
                    break;
                case 'nobackgroundimage':
                    $message = 'The \'' . $selector . '\' DOM element does not have a background image at all.';
                    break;
                default:
                    $message = 'The \'' . $selector . '\' DOM element has a broken background image, the referenced ' .
                        'file was not served properly. The background image URL is \'' . substr($result, 7) . '\'.';
                    break;
            }
            throw new ExpectationException($message, $this->getSession());
        }
    }

    /**
     * Checks if the given DOM element is an image which has been loaded successfully by the browser.
     *
     * This is especially useful to verify that an image file is not only referenced with a correct URL in the HTML
     * source, but that the referenced file is really served by the webserver as well.
     *
     * @copyright 2026 Alexander Bias <bias@alexanderbias.de>
     * @Then DOM element :arg1 should be a successfully loaded image
     * @param string $selector
     * @throws ExpectationException
     */
    public function dom_element_should_be_a_successfully_loaded_image($selector) {
        // The script is wrapped into an immediately invoked function as Mink only accepts a single expression
        // and would break on a script which is composed of multiple statements.
        $imagejs = "
            return (function() {
                var element = document.querySelector('$selector');
                if (element === null) {
                    return 'notfound';
                }
                if (element.complete !== true) {
                    return 'incomplete';
                }
                if (element.naturalWidth === 0) {
                    return 'broken|' + element.currentSrc;
                }
                return 'loaded';
            })();
        ";
        $result = $this->evaluate_script($imagejs);
        if ($result !== 'loaded') {
            switch ($result) {
                case 'notfound':
                    $message = 'The \'' . $selector . '\' DOM element does not exist.';
                    break;
                case 'incomplete':
                    $message = 'The \'' . $selector . '\' DOM element has not finished loading.';
                    break;
                default:
                    if (is_string($result) && str_starts_with($result, 'broken|')) {
                        $message = 'The \'' . $selector . '\' DOM element is a broken image, the referenced file ' .
                            'was not served properly. The image source URL is \'' . substr($result, 7) . '\'.';
                    } else {
                        $message = 'The \'' . $selector . '\' DOM element could not be checked, the browser did not ' .
                            'return a valid result.';
                    }
                    break;
            }
            throw new ExpectationException($message, $this->getSession());
        }
    }

    /**
     * Checks if the given DOM element has a CSS filter which is close enough to the given hex color.
     *
     * @copyright 2025 Alexander Bias <abias@ssystems.de>
     * @Then DOM element :arg1 should have a CSS filter close enough to hex color :arg2
     * @param string $selector
     * @param string $color
     * @throws ExpectationException
     */
    public function dom_element_should_have_css_filter_close_to_hex($selector, $color) {
        $stylejs = "
            return (
                window.getComputedStyle(document.querySelector('$selector')).getPropertyValue('filter')
            )
        ";
        $computedfilter = $this->evaluate_script($stylejs);

        // Assess the filter.
        $closeenough = $this->assess_icon_tinting_filter_against_hex($computedfilter, $color);

        if ($closeenough != true) {
            throw new ExpectationException('The \'' . $selector . '\' DOM element with the CSS filter \'' .
                $computedfilter . '\', is not close enough to the color \'' . $color . '\'.', $this->getSession());
        }
    }

    /**
     * Checks if the given DOM element does not have a CSS filter which is close to the given hex color.
     *
     * @copyright 2025 Alexander Bias <abias@ssystems.de>
     * @Then DOM element :arg1 should not have a CSS filter close to hex color :arg2
     * @param string $selector
     * @param string $color
     * @throws ExpectationException
     */
    public function dom_element_should_not_have_css_filter_close_to_hex($selector, $color) {
        $stylejs = "
            return (
                window.getComputedStyle(document.querySelector('$selector')).getPropertyValue('filter')
            )
        ";
        $computedfilter = $this->evaluate_script($stylejs);

        // Assess the filter.
        $closeenough = $this->assess_icon_tinting_filter_against_hex($computedfilter, $color);

        if ($closeenough == true) {
            throw new ExpectationException('The \'' . $selector . '\' DOM element with the CSS filter \'' .
                $computedfilter . '\', is too close to the color \'' . $color . '\'.', $this->getSession());
        }
    }

    /**
     * Assesses if the given CSS filter is close to the given hex color or not.
     *
     * @copyright 2025 Alexander Bias <abias@ssystems.de>
     * @param string $filter
     * @param string $color
     * @return bool
     * @throws ExpectationException
     */
    private function assess_icon_tinting_filter_against_hex($filter, $color) {
        // Extract the matrix values from the filter (and unescape the quotes in the filter before doing that).
        $valuesmatches = [];
        if (!preg_match('/values="([\d\.\s]+)"/', stripslashes($filter), $valuesmatches)) {
            throw new ExpectationException('The given CSS filter does not have feColorMatrix values.', $this->getSession());
        }
        $matrixvaluesstring = $valuesmatches[1];
        $matrixvalues = array_map('floatval', preg_split('/\s+/', trim($matrixvaluesstring)));

        // The color components are at positions 4, 9, and 14 (zero-indexed).
        $ractual = isset($matrixvalues[4]) ? $matrixvalues[4] : 0;
        $gactual = isset($matrixvalues[9]) ? $matrixvalues[9] : 0;
        $bactual = isset($matrixvalues[14]) ? $matrixvalues[14] : 0;

        // Convert the hex color to RGB values.
        $hex = ltrim($color, '#');
        $rexpected = hexdec(substr($hex, 0, 2)) / 255;
        $gexpected = hexdec(substr($hex, 2, 2)) / 255;
        $bexpected = hexdec(substr($hex, 4, 2)) / 255;

        // Compare with some tolerance (1%).
        $tolerance = 0.01;
        $closeenough =
            abs($ractual - $rexpected) <= $tolerance &&
            abs($gactual - $gexpected) <= $tolerance &&
            abs($bactual - $bexpected) <= $tolerance;

        // Return.
        return $closeenough;
    }

    /**
     * Scroll the page to a given coordinate.
     *
     * @copyright 2016 Shweta Sharma on https://stackoverflow.com/a/39613869.
     * @Then /^I scroll page to x "(?P<posx_number>\d+)" y "(?P<posy_number>\d+)"$/
     * @param string $posx The x coordinate to scroll to.
     * @param string $posy The y coordinate to scroll to.
     * @return void
     * @throws Exception
     */
    public function i_scroll_page_to_x_y_coordinates_of_page($posx, $posy) {
        try {
            $this->getSession()->executeScript("(function(){window.scrollTo($posx, $posy);})();");
        } catch (Exception $e) {
            throw new \Exception("Scrolling the page to given coordinates failed");
        }
    }

    /**
     * Scroll the page to the DOM element with the given ID.
     *
     * @copyright 2023 Alexander Bias <bias@alexanderbias.de>
     * @Then I scroll page to DOM element with ID :arg1
     * @param string $selector
     * @return void
     * @throws Exception
     */
    public function i_scroll_page_to_dom_element_with_id($selector) {
        $scrolljs = "(function(){
                let element = document.getElementById('$selector');
                let y = element.offsetTop;
                window.scrollTo(0, y);
        })();";
        try {
            $this->getSession()->executeScript($scrolljs);
        } catch (Exception $e) {
            throw new \Exception('Scrolling the page to the \'' . $selector . '\' DOM element failed');
        }
    }

    /**
     * Make the navbar fixed.
     *
     * This is not really a real Behat step, but it is necessary for the test of the scrollspy feature in the
     * 'Setting: Scrollspy - Enable "Scrollspy"' scenario.
     *
     * The problem is there:
     * 1. The 'I scroll page to DOM element with ID' step scrolls the page down as it is needed for the scenario.
     * 2. The 'I turn editing mode on' scrolls the page up again to click the edit button as the navbar is not fixed
     *    in Behat runs.
     *
     * Because of this, the scrollspy would save the wrong viewport-y value and the scenario would fail.
     * Against this background, we have to make the navbar fixed just before turning editing on.
     * And that's what this step is here for.
     *
     * @copyright 2023 Alexander Bias <bias@alexanderbias.de>
     * @Then I make the navbar fixed
     * @return void
     * @throws Exception
     */
    public function i_make_the_navbar_fixed() {
        $fixedjs = "(function(){
                document.querySelector('nav.navbar').style.position = 'fixed';
        })();";
        try {
            $this->getSession()->executeScript($fixedjs);
        } catch (Exception $e) {
            throw new \Exception('Making the navbar fixed failed');
        }
    }

    /**
     * Checks if the top of the page is at the top of the viewport.
     *
     * @copyright 2023 Alexander Bias <bias@alexanderbias.de>
     * @Then page top is at the top of the viewport
     * @throws ExpectationException
     */
    public function page_top_is_at_top_of_viewport() {
        $posviewportjs = "
            return (
                window.scrollY
            )
        ";
        $positionviewport = $this->evaluate_script($posviewportjs);
        if ($positionviewport != 0) {
            throw new ExpectationException('The page top is not at the top of the viewport', $this->getSession());
        }
    }

    /**
     * Checks if the top of the page is not at the top of the viewport.
     *
     * @copyright 2023 Alexander Bias <bias@alexanderbias.de>
     * @Then page top is not at the top of the viewport
     * @throws ExpectationException
     */
    public function page_top_is_not_at_top_of_viewport() {
        $posviewportjs = "
            return (
                window.scrollY
            )
        ";
        $positionviewport = $this->evaluate_script($posviewportjs);
        if ($positionviewport == 0) {
            throw new ExpectationException('The page top is at the top of the viewport', $this->getSession());
        }
    }

    /**
     * Checks if the given DOM element is at the top of the viewport.
     *
     * @copyright 2023 Alexander Bias <bias@alexanderbias.de>
     * @Then DOM element :arg1 is at the top of the viewport
     * @param string $selector
     * @throws ExpectationException
     */
    public function dom_element_is_at_top_of_viewport($selector) {
        $poselementjs = "
            return (
                document.getElementById('$selector').offsetTop
            )
        ";
        $positionelement = $this->evaluate_script($poselementjs);
        $posviewportjs = "
            return (
                window.scrollY
            )
        ";
        $positionviewport = $this->evaluate_script($posviewportjs);
        // Allow some deviation of 50px of the scrolling position.
        if (
            $positionelement > $positionviewport + 50 ||
                $positionelement < $positionviewport - 50
        ) {
            throw new ExpectationException(
                'The DOM element \'' . $selector . '\' is not a the top of the page',
                $this->getSession()
            );
        }
    }

    /**
     * Checks if a property of a pseudo-class of an element matches a certain value.
     *
     * @Then /^element "(?P<s>.*?)" pseudo-class "(?P<ps>.*?)" should match "(?P<pr>.*?)": "(?P<v>.*?)"$/
     * @param string $s selector
     * @param string $ps pseudo
     * @param string $pr property
     * @param string $v value
     * @throws ExpectationException
     * @throws DriverException
     */
    public function pseudoclass_content_matches($s, $ps, $pr, $v) {
        if (!$this->running_javascript()) {
            throw new DriverException("Pseudo-classes can only be evaluated with Javascript enabled.");
        }

        $getvalueofpseudoelementjs = "return (
            window.getComputedStyle(document.querySelector(\"" . $s . "\"), ':" . $ps . "').getPropertyValue(\"" . $pr . "\")
        )";

        $result = Normalizer::normalize($this->evaluate_script($getvalueofpseudoelementjs), Normalizer::FORM_C);
        $eq = Normalizer::normalize('"' . $v . '"', Normalizer::FORM_C);

        if (!($result == $eq)) {
            throw new ExpectationException(
                "Didn't find a match for '" . $v . "' with " . $s . ":" . $ps . ".",
                $this->getSession()
            );
        }
    }

    /**
     * Checks if a property of a pseudo-class of an element contains a certain value.
     *
     * @Then /^element "(?P<s>.*?)" pseudo-class "(?P<ps>.*?)" should contain "(?P<pr>.*?)": "(?P<v>.*?)"$/
     * @param string $s selector
     * @param string $ps pseudo
     * @param string $pr property
     * @param string $v value
     * @throws ExpectationException
     * @throws DriverException
     */
    public function pseudoclass_content_contains($s, $ps, $pr, $v) {
        if (!$this->running_javascript()) {
            throw new DriverException("Pseudo-classes can only be evaluated with Javascript enabled.");
        }

        $getvalueofpseudoelementjs = "return (
            window.getComputedStyle(document.querySelector(\"" . $s . "\"), ':" . $ps . "').getPropertyValue(\"" . $pr . "\")
        )";

        $result = Normalizer::normalize($this->evaluate_script($getvalueofpseudoelementjs), Normalizer::FORM_C);
        $needle = Normalizer::normalize($v, Normalizer::FORM_C);
        if (strpos($result, $needle) === false) {
            throw new ExpectationException("Didn't find '" . $v . "' in " . $s . ":" . $ps . ".", $this->getSession());
        }
    }

    /**
     * Checks if a property of a pseudo-class of an element matches 'none'.
     *
     * @Then /^element "(?P<s>(?:[^"]|\\")*)" pseudo-class "(?P<ps>(?:[^"]|\\")*)" should match "(?P<pr>(?:[^"]|\\")*)": none$/
     * @param string $s selector
     * @param string $ps pseudo
     * @param string $pr property
     * @throws ExpectationException
     * @throws DriverException
     */
    public function pseudoclass_content_none($s, $ps, $pr) {
        if (!$this->running_javascript()) {
            throw new DriverException("Pseudo-classes can only be evaluated with Javascript enabled.");
        }

        $pseudoelementcontent = "return (
            window.getComputedStyle(document.querySelector(\"" . $s . "\"), ':" . $ps . "').getPropertyValue(\"" . $pr . "\")
        )";

        $result = $this->evaluate_script($pseudoelementcontent);

        if ($result != "none") {
            throw new ExpectationException($s . ":" . $ps . ".content is: " . $result, $this->getSession());
        }
    }

    /**
     * Purges theme cache and reloads the theme
     *
     * @Given /^the theme cache is purged and the theme is reloaded$/
     */
    public function purge_theme_cache_and_reload_theme() {
        theme_reset_all_caches();
    }

    /**
     * Purges all Boost Union MUC caches
     *
     * @Given /^all Boost Union MUC caches are purged$/
     */
    public function purge_all_boost_union_muc_caches() {
        // Purge the flavours cache.
        \core_cache\helper::purge_by_definition('theme_boost_union', 'flavours');

        // Purge the touch icons iOS cache.
        \core_cache\helper::purge_by_definition('theme_boost_union', 'touchiconsios');

        // Purge the smart menus cache.
        \core_cache\helper::purge_by_definition('theme_boost_union', 'smartmenus');

        // Purge the smart menu items cache.
        \core_cache\helper::purge_by_definition('theme_boost_union', 'smartmenu_items');

        // Purge the hook suppressions cache.
        \core_cache\helper::purge_by_definition('theme_boost_union', 'hooksuppress');

        // Purge the FontAwesome icons cache.
        \core_cache\helper::purge_by_definition('theme_boost_union', 'fontawesomeicons');
    }

    /**
     * Purges all caches
     *
     * @Given /^all caches are purged$/
     */
    public function purge_all_caches() {
        purge_caches();
    }

    /**
     * Disables debugging in Behat.
     *
     * We might need to deactivate debugging for a while when Behat steps fail due debugging message which can't be avoided.
     *
     * @Given /^Behat debugging is disabled$/
     */
    public function disable_behat_debugging() {
        set_config('debug', 0);
        set_config('debugdisplay', 0);
    }

    /**
     * Re-enables debugging in Behat.
     *
     * @Given /^Behat debugging is enabled$/
     */
    public function enable_behat_debugging() {
        set_config('debug', 32767);
        set_config('debugdisplay', 1);
    }

    /**
     * Unsets a Boost Union setting.
     *
     * This removes the setting from the database completely which makes Moodle treat it as a new setting
     * which has to be confirmed by the admin on the "New settings" page (as it would happen after a plugin upgrade).
     *
     * @Given the Boost Union setting :name is unset
     * @param string $name The name of the setting (without the theme_boost_union/ prefix).
     */
    public function boost_union_setting_is_unset($name) {
        unset_config($name, 'theme_boost_union');
    }

    /**
     * Open the login page.
     *
     * @Given /^I am on login page$/
     */
    public function i_am_on_login_page() {
        $this->execute('behat_general::i_visit', ['/login/index.php']);
    }

    /**
     * Check if the given elements are vertically aligned.
     *
     * This function verifies that multiple DOM elements have the same vertical position
     * (same top coordinate) in the browser viewport. It's particularly useful for testing
     * that block regions or other layout elements are properly aligned after JavaScript
     * calculations have been applied.
     *
     * @Then /^DOM elements "(?P<s>(?:[^"]|\\")*)" should be vertically aligned$/
     *
     * @param string $elements List of CSS selectors separated by commas (e.g., "#element1,#element2,.class3")
     * @throws ExpectationException If elements don't exist or are not vertically aligned
     */
    public function dom_elements_are_vertically_aligned($elements) {
        // Split the comma-separated list of selectors into an array.
        $elements = explode(',', $elements);

        // Store the reference top position from the first element.
        $top = null;

        // Iterate through each selector to check alignment.
        foreach ($elements as $selector) {
            // First, verify that the element actually exists in the DOM.
            $elementexists = "return document.querySelector('$selector')";
            $elementexists = $this->evaluate_script($elementexists);
            if ($elementexists === null) {
                throw new ExpectationException('The element \'' . $selector . '\' does not exist', $this->getSession());
            }

            // Get the top position of the current element relative to the viewport.
            $js = "return document.querySelector('$selector').getBoundingClientRect().top";
            $newtop = $this->evaluate_script($js);

            // Set the reference position from the first element.
            if ($top === null) {
                $top = $newtop;
            } else {
                // Compare subsequent elements' top positions with the reference.
                // All elements must have exactly the same top position to be considered aligned.
                if ($newtop !== $top) {
                    throw new ExpectationException('The elements are not vertically aligned', $this->getSession());
                }

                // Update reference for next comparison (though it should be the same).
                $top = $newtop;
            }
        }
    }

    /**
     * Checks the visual order of elements before or after.
     *
     * @Then the visual order of :arg1 :arg2 should be :arg3 :arg4 :arg5
     *
     * @param string $selector1 The first element selector.
     * @param string $type1 The type of the first element selector.
     * @param string $order The expected order (before or after).
     * @param string $selector2 The second element selector.
     * @param string $type2 The type of the second element selector.
     */
    public function element_should_display_order($selector1, $type1, $order, $selector2, $type2) {
        $element1 = $this->find($type1, $selector1);
        $element2 = $this->find($type2, $selector2);

        if (!$element1) {
            throw new ElementNotFoundException($this->getSession(), 'element', $type1, $selector1);
        }

        if (!$element2) {
            throw new ElementNotFoundException($this->getSession(), 'element', $type2, $selector2);
        }

        $script = "
            return (function() {
                const el1 = document.querySelector('$selector1');
                const el2 = document.querySelector('$selector2');
                const order1 = parseInt(window.getComputedStyle(el1).order);
                const order2 = parseInt(window.getComputedStyle(el2).order);
                return order1 < order2 ? true : false;
            })();";

        $result = $this->evaluate_script($script);

        if (($order === 'before' && $result == false) || ($order === 'after' && $result == true)) {
            throw new Exception(sprintf(
                'The element "%s" (%s) is not displayed %s the element "%s" (%s).',
                $selector1,
                $type1,
                $order,
                $selector2,
                $type2
            ));
        }
    }

    /**
     * Checks if two DOM elements have the same position value.
     *
     * @Then DOM elements :arg1 and :arg2 should have the same :arg3 position value
     * @param string $selector1
     * @param string $selector2
     * @param string $position
     * @throws ExpectationException
     */
    public function dom_elements_should_have_same_position_value($selector1, $selector2, $position) {

        $positions = ['top', 'right', 'bottom', 'left'];

        if (!in_array($position, $positions)) {
            throw new ExpectationException('The position \'' . $position . '\' is not valid.
                Valid positions are: ' . implode(', ', $positions), $this->getSession());
        }

        $positionjs1 = "return document.querySelector('$selector1').getBoundingClientRect().$position";
        $positionjs2 = "return document.querySelector('$selector2').getBoundingClientRect().$position";

        $positionvalue1 = $this->evaluate_script($positionjs1);
        $positionvalue2 = $this->evaluate_script($positionjs2);

        if ($positionvalue1 != $positionvalue2) {
            throw new ExpectationException(
                'The \'' . $selector1 . '\' and \'' . $selector2 . '\'
                DOM elements does not have the same \'' . $position . '\' position value.
                \'' . $selector1 . '\' has \'' . $positionvalue1 . '\' and \'' . $selector2 . '\' has \'' . $positionvalue2 . '\'.',
                $this->getSession()
            );
        }
    }

    /**
     * Simulate that the companion plugin tool_imagepicker is installed or not installed.
     *
     * Boost Union has only a soft dependency to tool_imagepicker and behaves differently depending on the fact if the
     * companion plugin is there or not. As a Behat run cannot install or uninstall a plugin on the fly, this step overrides
     * what theme_boost_union_is_imagepicker_available() reports. That way, a scenario can cover the behaviour without
     * tool_imagepicker regardless of the fact if tool_imagepicker is really present in the Behat installation or not.
     *
     * The opposite is not possible: The image picker element cannot be faked without the plugin. The 'installed' state
     * therefore just verifies that the plugin is really installed and skips the scenario otherwise.
     *
     * @Given /^tool_imagepicker is simulated to be "(?P<state_string>installed|not installed)"$/
     * @param string $state Either 'installed' or 'not installed'.
     */
    public function tool_imagepicker_is_simulated_to_be(string $state): void {
        global $CFG;

        // Require the theme library (for the image picker helper function).
        require_once($CFG->dirroot . '/theme/boost_union/lib.php');

        switch ($state) {
            case 'installed':
                // Make sure that a previous step within the same scenario has not simulated the opposite.
                unset_config('theme_boost_union_toolimagepickernotinstalled');
                // The plugin has to be really there for this state.
                if (!theme_boost_union_is_imagepicker_available()) {
                    throw new SkippedException('The companion plugin tool_imagepicker is not installed, ' .
                            'but this scenario requires it.');
                }
                break;
            case 'not installed':
                // Set the switch which Boost Union evaluates.
                set_config('theme_boost_union_toolimagepickernotinstalled', 1);
                // Remember that this scenario has to be cleaned up afterwards.
                $this->toolimagepickersimulated = true;
                break;
            default:
                throw new \coding_exception('The state "' . $state . '" is unknown, ' .
                        'it has to be either "installed" or "not installed".');
        }
    }

    /**
     * Checks if the given DOM element is placed flush with the given edge of the viewport.
     *
     * @Then DOM element :arg1 should be placed at the :arg2 edge of the viewport
     * @param string $selector
     * @param string $edge
     * @throws ExpectationException
     */
    public function dom_element_should_be_placed_at_viewport_edge($selector, $edge) {
        $edges = ['left', 'right'];
        if (!in_array($edge, $edges)) {
            throw new ExpectationException('The edge \'' . $edge . '\' is not valid.
                Valid edges are: ' . implode(', ', $edges), $this->getSession());
        }

        $script = "
            return (function() {
                const el = document.querySelector('$selector');
                if (!el) {
                    return null;
                }
                const rect = el.getBoundingClientRect();
                return '$edge' === 'left' ? rect.left : document.documentElement.clientWidth - rect.right;
            })();";
        $distance = $this->evaluate_script($script);

        if ($distance === null) {
            throw new ExpectationException('The DOM element \'' . $selector . '\' was not found.', $this->getSession());
        }
        // Allow a deviation of 1px for rounding differences.
        if (abs($distance) > 1) {
            throw new ExpectationException(
                'The DOM element \'' . $selector . '\' is not placed at the ' . $edge . ' edge of the viewport,
                its distance to the edge is ' . $distance . 'px.',
                $this->getSession()
            );
        }
    }

    /**
     * Checks if the given DOM element does not overlap with any of the DOM elements matching the given selector list.
     * The DOM element and at least one of the other DOM elements have to be visible, otherwise the check would pass
     * without any meaning.
     *
     * @Then DOM element :arg1 should not overlap with any of the DOM elements :arg2
     * @param string $selector
     * @param string $otherselectors A CSS selector list, e.g. '#region-a, #region-b'.
     * @throws ExpectationException
     */
    public function dom_element_should_not_overlap_with_dom_elements($selector, $otherselectors) {
        $script = "
            return (function() {
                const isVisible = (el) => {
                    const rect = el.getBoundingClientRect();
                    const style = window.getComputedStyle(el);
                    return rect.width > 0 && rect.height > 0 && style.visibility !== 'hidden' && style.display !== 'none' &&
                        rect.right > 0 && rect.left < document.documentElement.clientWidth;
                };
                const el = document.querySelector('$selector');
                if (!el || !isVisible(el)) {
                    return 'The DOM element \'$selector\' was not found or is not visible.';
                }
                const others = Array.from(document.querySelectorAll('$otherselectors')).filter(isVisible);
                if (others.length === 0) {
                    return 'None of the DOM elements \'$otherselectors\' was found or is visible.';
                }
                const rect = el.getBoundingClientRect();
                const overlapping = others.filter((other) => {
                    const otherrect = other.getBoundingClientRect();
                    // Allow a deviation of 1px for rounding differences.
                    return rect.left < otherrect.right - 1 && otherrect.left < rect.right - 1 &&
                        rect.top < otherrect.bottom - 1 && otherrect.top < rect.bottom - 1;
                });
                if (overlapping.length > 0) {
                    return 'The DOM element \'$selector\' overlaps with the DOM element(s) ' +
                        overlapping.map((other) => '#' + other.id + '.' + other.className).join(', ') + '.';
                }
                return '';
            })();";
        $result = $this->evaluate_script($script);

        if ($result !== '') {
            throw new ExpectationException($result, $this->getSession());
        }
    }

    /**
     * Checks if the given DOM element is not placed flush with the given edge of the viewport.
     *
     * @Then DOM element :arg1 should not be placed at the :arg2 edge of the viewport
     * @param string $selector
     * @param string $edge
     * @throws ExpectationException
     */
    public function dom_element_should_not_be_placed_at_viewport_edge($selector, $edge) {
        try {
            $this->dom_element_should_be_placed_at_viewport_edge($selector, $edge);
        } catch (ExpectationException $e) {
            // The element is not placed at the edge, this is what we expect.
            return;
        }
        throw new ExpectationException(
            'The DOM element \'' . $selector . '\' is placed at the ' . $edge . ' edge of the viewport.',
            $this->getSession()
        );
    }

    /**
     * Checks if two DOM elements are placed next to each other with the given horizontal gap between them.
     * The gap is measured from the right edge of the first DOM element to the left edge of the second DOM element.
     *
     * @Then DOM elements :arg1 and :arg2 should have a horizontal gap of :arg3 pixels
     * @param string $selector1
     * @param string $selector2
     * @param string $gap
     * @throws ExpectationException
     */
    public function dom_elements_should_have_horizontal_gap($selector1, $selector2, $gap) {
        $script = "
            return (function() {
                const el1 = document.querySelector('$selector1');
                const el2 = document.querySelector('$selector2');
                if (!el1 || !el2) {
                    return null;
                }
                return el2.getBoundingClientRect().left - el1.getBoundingClientRect().right;
            })();";
        $actualgap = $this->evaluate_script($script);

        if ($actualgap === null) {
            throw new ExpectationException(
                'The DOM element \'' . $selector1 . '\' or \'' . $selector2 . '\' was not found.',
                $this->getSession()
            );
        }
        // Allow a deviation of 1px for rounding differences.
        if (abs($actualgap - (float) $gap) > 1) {
            throw new ExpectationException(
                'The DOM elements \'' . $selector1 . '\' and \'' . $selector2 . '\' do not have a horizontal gap of ' .
                    $gap . 'px, the gap is ' . $actualgap . 'px.',
                $this->getSession()
            );
        }
    }

    /**
     * Checks if the top edge of the given DOM element has the given distance to the top edge of the viewport.
     * The DOM element has to be visible. As elements like the drawers are moved into place with a transition,
     * the check is repeated for a short time until it passes.
     *
     * @Then DOM element :arg1 should be placed :arg2 pixels below the top edge of the viewport
     * @param string $selector
     * @param string $distance
     * @throws ExpectationException
     */
    public function dom_element_should_be_placed_below_viewport_top($selector, $distance) {
        $script = "
            return (function() {
                const el = document.querySelector('$selector');
                if (!el) {
                    return null;
                }
                const rect = el.getBoundingClientRect();
                const style = window.getComputedStyle(el);
                if (rect.width === 0 || rect.height === 0 || style.visibility === 'hidden' || style.display === 'none') {
                    return null;
                }
                return rect.top;
            })();";

        // Repeat the check for up to 3 seconds.
        $actualdistance = null;
        for ($i = 0; $i < 15; $i++) {
            $actualdistance = $this->evaluate_script($script);
            // Allow a deviation of 1px for rounding differences.
            if ($actualdistance !== null && abs($actualdistance - (float) $distance) <= 1) {
                return;
            }
            usleep(200000);
        }

        if ($actualdistance === null) {
            throw new ExpectationException(
                'The DOM element \'' . $selector . '\' was not found or is not visible.',
                $this->getSession()
            );
        }
        throw new ExpectationException(
            'The DOM element \'' . $selector . '\' is not placed ' . $distance . 'px below the top edge of the viewport,
            it is placed ' . $actualdistance . 'px below it.',
            $this->getSession()
        );
    }

    /**
     * Checks if the given DOM element ends within the viewport, i.e. if its bottom edge is not placed below the
     * bottom edge of the viewport. The DOM element has to be visible. As elements like the drawers are moved into
     * place with a transition, the check is repeated for a short time until it passes.
     *
     * @Then DOM element :arg1 should not exceed the bottom edge of the viewport
     * @param string $selector
     * @throws ExpectationException
     */
    public function dom_element_should_not_exceed_viewport_bottom($selector) {
        $script = "
            return (function() {
                const el = document.querySelector('$selector');
                if (!el) {
                    return null;
                }
                const rect = el.getBoundingClientRect();
                const style = window.getComputedStyle(el);
                if (rect.width === 0 || rect.height === 0 || style.visibility === 'hidden' || style.display === 'none') {
                    return null;
                }
                return rect.bottom - window.innerHeight;
            })();";

        // Repeat the check for up to 3 seconds.
        $excess = null;
        for ($i = 0; $i < 15; $i++) {
            $excess = $this->evaluate_script($script);
            // Allow a deviation of 1px for rounding differences.
            if ($excess !== null && $excess <= 1) {
                return;
            }
            usleep(200000);
        }

        if ($excess === null) {
            throw new ExpectationException(
                'The DOM element \'' . $selector . '\' was not found or is not visible.',
                $this->getSession()
            );
        }
        throw new ExpectationException(
            'The DOM element \'' . $selector . '\' exceeds the bottom edge of the viewport by ' . $excess . 'px.',
            $this->getSession()
        );
    }

    /**
     * Checks if a PHP debugging message which is placed directly at the top of the body has the given distance to the
     * top edge of the viewport.
     *
     * A real debugging message cannot be used here as Behat lets every step fail as soon as a debugging message is
     * found on the page. Thus, this step adds a debugging message element (with the markup which debugging() outputs
     * before the page itself) to the page, measures its position and removes it again.
     *
     * @Then a debugging message at the top of the page should be placed :arg1 pixels below the top edge of the viewport
     * @param string $distance
     * @throws ExpectationException
     */
    public function debugging_message_should_be_placed_below_viewport_top($distance) {
        $script = "
            return (function() {
                const el = document.createElement('div');
                el.className = 'notifytiny debuggingmessage';
                el.textContent = 'Debugging message';
                document.body.insertBefore(el, document.body.firstChild);
                const top = el.getBoundingClientRect().top + window.scrollY;
                el.remove();
                return top;
            })();";
        $actualdistance = $this->evaluate_script($script);

        // Allow a deviation of 1px for rounding differences.
        if (abs($actualdistance - (float) $distance) > 1) {
            throw new ExpectationException(
                'A debugging message at the top of the page is not placed ' . $distance . 'px below the top edge of the
                viewport, it is placed ' . $actualdistance . 'px below it.',
                $this->getSession()
            );
        }
    }

    /**
     * Remove the tool_imagepicker simulation after a scenario which has used it.
     *
     * The simulation switch is stored in the site configuration, i.e. it outlives the scenario which has set it.
     * Behat resets the database between the scenarios, but that reset writes to the database directly and does not
     * invalidate the configuration cache, so the switch would keep its effect for the rest of the Behat run and would
     * make all following scenarios (and even the following feature files) believe in the simulated state. Removing the
     * switch with unset_config() drops it from the database and from the cache and thus really ends the simulation.
     *
     * @AfterScenario @theme_boost_union
     */
    public function remove_the_tool_imagepicker_simulation(): void {
        // There is nothing to clean up if the scenario has not simulated anything.
        if ($this->toolimagepickersimulated != true) {
            return;
        }

        // Remove the simulation switch.
        unset_config('theme_boost_union_toolimagepickernotinstalled');

        $this->toolimagepickersimulated = false;
    }
}
