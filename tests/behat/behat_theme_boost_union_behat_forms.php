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
 * Behat forms-related step definition overrides for the Boost Union theme.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.
// For that reason, we can't even rely on $CFG->admin being available here.

require_once(__DIR__ . '/../../../../lib/tests/behat/behat_forms.php');

/**
 * Forms-related step definition overrides for the Boost Union theme.
 *
 * @package    theme_boost_union
 * @category   test
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_theme_boost_union_behat_forms extends behat_forms {
    /**
     * Select item from autocomplete list.
     *
     * Since MDL-84646, the suggestions list uses fixed positioning and the browser cannot reliably scroll a suggestion
     * into view when clicking on it. This is a workaround for MDL-91003 and can be removed as soon as this is fixed in
     * Moodle core.
     *
     * The step definition itself is inherited from the overridden method and must not be repeated here.
     *
     * @param string $item
     */
    public function i_click_on_item_in_the_autocomplete_list($item) {
        // Scroll the opened autocomplete field to the top of the viewport to have as much space as possible for the
        // suggestions below it. Then, wait until the browser has re-positioned the suggestions before clicking on them.
        $field = $this->find('css', '.form-autocomplete-input input[aria-expanded="true"]');
        $this->execute_js_on_node(
            $field,
            '{{ELEMENT}}.scrollIntoView({block: "start"});' .
                'requestAnimationFrame(() => requestAnimationFrame(arguments[arguments.length - 1]));',
            true
        );

        // Click on the suggestion.
        parent::i_click_on_item_in_the_autocomplete_list($item);
    }
}
