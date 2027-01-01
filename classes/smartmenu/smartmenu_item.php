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
 * Item controller for managing menu items. Build the item as node to attach as submenu.
 *
 * @package    theme_boost_union
 * @copyright  2023 bdecent GmbH <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost_union\smartmenu;

use stdClass;
use cache;
use core\output\html_writer;
use context_course;

/**
 * The item controller handles actions related to managing items.
 *
 * This controller provides methods for listing available menus, creating new items,
 * updating existing items, deleting items, and sorting the order of items.
 *
 * @package    theme_boost_union
 * @copyright  2023 bdecent GmbH <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class smartmenu_item {
    /**
     * Representing a heading type for a menu item.
     * @var int
     */
    const TYPEHEADING = 0;

    /**
     * Represents the type of a static element.
     * @var int
     */
    const TYPESTATIC = 1;

    /**
     * Represents the type of a dynamic courses element.
     * @var int
     */
    const TYPEDYNAMIC = 2;

    /**
     * Represents the type of a docs element.
     * @var int
     */
    const TYPEDOCS = 3;

    /**
     * Represents the type of a divider element.
     * @var int
     */
    const TYPEDIVIDER = 4;

    /**
     * Represents the type of a mailto element.
     * @var int
     */
    const TYPEMAILTO = 5;

    /**
     * Represents the type of a static element with placeholders.
     * Unlike the regular static type, items of this type are not cached because their content is variable (user/course/page
     * context specific). Placeholders in the title and URL will be replaced with actual values at render time.
     * @var int
     */
    const TYPESTATICWITHPLACEHOLDERS = 6;

    /**
     * Represents the type of a heading element with placeholders.
     * Unlike the regular heading type, items of this type are not cached because their content is variable (user/course/page
     * context specific). Placeholders in the title will be replaced with actual values at render time.
     * @var int
     */
    const TYPEHEADINGWITHPLACEHOLDERS = 7;

    /**
     * Represents the type of a mailto element with placeholders.
     * Unlike the regular mailto type, items of this type are not cached because their content is variable (user/course/page
     * context specific). Placeholders in the title, the email subject and the email body will be replaced with actual values
     * at render time.
     * @var int
     */
    const TYPEMAILTOWITHPLACEHOLDERS = 8;

    /**
     * Represents the enrolment role option '<any>' of a dynamic courses item: a course matches if the user has any role in it.
     * Role IDs are always greater than 0, so 0 cannot clash with a real role.
     * @var int
     */
    const ENROLMENTROLE_ANY = 0;

    /**
     * Represents the completion status of an item where the status is 'enrolled'.
     * @var int
     */
    const COMPLETION_ENROLLED = 1;

    /**
     * Represents the completion status of an item where the status is 'inprogress'.
     * @var int
     */
    const COMPLETION_INPROGRESS = 2;

    /**
     * Represents the completion status of an item where the status is 'completed'.
     * @var int
     */
    const COMPLETION_COMPLETED = 3;

    /**
     * Represents the range of an items where the range is past.
     * @var int
     */
    const RANGE_PAST = 1;

    /**
     * Represents the range of an items where the range is preset.
     * @var int
     */
    const RANGE_PRESENT = 2;

    /**
     * Represents the range of an items where the range is future.
     * @var int
     */
    const RANGE_FUTURE = 3;

    /**
     * Show all courses in the dynamic menu item list.
     * @var int
     */
    const STARREDCOURSES_ALL = 0;

    /**
     * Show only starred courses in the dynamic menu item list (and use server-side cache invalidation).
     * @var int
     */
    const STARREDCOURSES_ONLY_SERVER = 1;

    /**
     * Show only starred courses in the dynamic menu item list (and use client-side cache invalidation).
     * @var int
     */
    const STARREDCOURSES_ONLY_CLIENT = 2;

    /**
     * Hide the item title an all viewport.
     * @var int
     */
    const DISPLAY_HIDETITLE = 0;

    /**
     * Hide the item title in mobile viewport.
     * @var int
     */
    const DISPLAY_HIDETITLEMOBILE = 1;

    /**
     * Display the title with icon.
     * @var int
     */
    const DISPLAY_SHOWTITLEICON = 2;

    /**
     * Open the item link in same tab.
     * @var int
     */
    const TARGET_SAME = 0;

    /**
     * Open the item link in new tab on browser.
     * @var int
     */
    const TARGET_NEW = 1;

    /**
     * Display the dynamic items as second level submenu of the menu.
     * @var int
     */
    const MODE_SUBMENU = 2;

    /**
     * Display the dynamic items as each item of the menu.
     * @var int
     */
    const MODE_INLINE = 1;

    /**
     * Display the course fullname as title in menu for dynamic menu item.
     * @var int
     */
    const FIELD_FULLNAME = 0;

    /**
     * Display the course shortname as title in menu for dynamic menu item.
     *
     * @var int
     */
    const FIELD_SHORTNAME = 1;

    /**
     * Display the course fullname with shortname in brackets as title in menu for dynamic menu item.
     * @var int
     */
    const FIELD_FULLNAME_SHORTNAME = 2;

    /**
     * Display the course shortname with fullname in brackets as title in menu for dynamic menu item.
     * @var int
     */
    const FIELD_SHORTNAME_FULLNAME = 3;

    /**
     * Display a custom course field as title in menu for dynamic menu item.
     * @var int
     */
    const FIELD_CUSTOMFIELD = 4;

    /**
     * Display the course full name with a custom course field value in brackets as title in menu for dynamic menu item.
     * @var int
     */
    const FIELD_FULLNAME_CUSTOMFIELD = 5;

    /**
     * Display the course short name with a custom course field value in brackets as title in menu for dynamic menu item.
     * @var int
     */
    const FIELD_SHORTNAME_CUSTOMFIELD = 6;

    /**
     * Do not display any title in menu for dynamic menu item.
     * @var int
     */
    const FIELD_NONE = -1;

    /**
     * Sort the course list alphabetically by fullname ascending for dynamic menu item.
     * @var int
     */
    const LISTSORT_FULLNAME_ASC = 0;

    /**
     * Sort the course list alphabetically by fullname descending for dynamic menu item.
     * @var int
     */
    const LISTSORT_FULLNAME_DESC = 1;

    /**
     * Sort the course list alphabetically by shortname ascending for dynamic menu item.
     * @var int
     */
    const LISTSORT_SHORTNAME_ASC = 2;

    /**
     * Sort the course list alphabetically by shortname descending for dynamic menu item.
     * @var int
     */
    const LISTSORT_SHORTNAME_DESC = 3;

    /**
     * Sort the course list numerically by course-id ascending for dynamic menu item.
     * @var int
     */
    const LISTSORT_COURSEID_ASC = 4;

    /**
     * Sort the course list numerically by course-id descending for dynamic menu item.
     * @var int
     */
    const LISTSORT_COURSEID_DESC = 5;

    /**
     * Sort the course list alphabetically by course idnumber ascending for dynamic menu item.
     * @var int
     */
    const LISTSORT_COURSEIDNUMBER_ASC = 6;

    /**
     * Sort the course list alphabetically by course idnumber descending for dynamic menu item.
     * @var int
     */
    const LISTSORT_COURSEIDNUMBER_DESC = 7;

    /**
     * Display all courses including hidden courses, in the dynamic menu item.
     *
     * @var int
     */
    const DISPLAY_ALLCOURSES = 0;

    /**
     * Display only the visible courses in the dynamic menu item.
     * @var int
     */
    const DISPLAY_VISIBLECOURSESONLY = 1;

    /**
     * Sort hidden and visible courses together, based on other sorting options for dynamic menu item.
     * @var int
     */
    const HIDDENCOURSESORT_TOGETHER = 0;

    /**
     * Sort the hidden courses at the end of the list for dynamic menu item.
     * @var int
     */
    const HIDDENCOURSESORT_END = 1;

    /**
     * The ID of the menu item.
     * @var int
     */
    public $id;

    /**
     * The record of the current item.
     * @var \stdclass
     */
    public $item;

    /**
     * The menu to which this menu item belongs.
     * @var \stdclass
     */
    public $menu;

    /**
     * The helper object for this menu item.
     * @var smartmenu_helper
     */
    public $helper;

    /**
     * The cache object for this menu item.
     * @var cache
     */
    public $cache;

    /**
     * The menu cache object for this menu item.
     * @var object
     */
    public $menucache;

    /**
     * Create a new instance of this class.
     *
     * @param int|stdclass $item The ID of the item to retrieve or record data of item.
     * @param stdclass|null $menu Data of the menu the item belongs to.
     * @return smartmenu_item A new instance of this class.
     */
    public static function instance($item, $menu = null) {
        return new self($item, $menu);
    }

    /**
     * Menu item constructor, Retrive the item data, Create smartmenu_helper for this item,
     * Creates the cache instance for item and its menu.
     *
     * @param int|stdclass $item Record or id of the menu.
     * @param stdclass|null $menu Menu data belongs to this item, it fetch the menus data if empty.
     */
    public function __construct($item, $menu = null) {

        if (is_scalar($item)) {
            $item = $this->get_item($item);
        }

        // Item ID.
        $this->id = $item->id;

        // Format the item values.
        $this->item = $this->update_item_valuesformat($item);

        // Verify the item data is object or array, otherwise throws an exeception.
        if (!is_array($item) && !is_object($item)) {
            throw new \moodle_exception('error:smartmenusmenuitemnotfound', 'theme_boost_union');
        }

        // Menu data, the current item belongs to.
        $this->menu = $menu ?: smartmenu::get_menu($this->item->menu);

        // Smartmenu helper to verify the access rules.
        $this->helper = new smartmenu_helper($this->item);

        // Cache instance for the items.
        $this->cache = cache::make('theme_boost_union', 'smartmenu_items');

        // Menus cache instance.
        // Purge the menu related to the item, when the item is updated, created and sorted.
        $this->menucache = cache::make('theme_boost_union', 'smartmenus');
    }

    /**
     * Deletes the cache for the current item and the cached data of the current item's menu.
     *
     * @return void
     */
    public function delete_cache() {
        // Remove cache of current item for all users.
        $this->cache->delete_menu($this->item->id);
        // Delete the cached data of current items menu.
        $this->menucache->delete_menu($this->item->menu);
        // Invalidate shared smartmenus cache keys.
        smartmenu::invalidate_shared_cache($this->menucache);
    }

    /**
     * Fetches a item record from the database by ID and returns it as an object with convert the json values to array.
     *
     * @param int $itemid Id of the item.
     * @return \stdclass Menu record if found or false.
     * @throws \moodle_exception When menu is not found.
     */
    public function get_item($itemid = null) {
        global $DB;

        // Verfiy and Fetch menu record from DB.
        if ($record = $DB->get_record('theme_boost_union_menuitems', ['id' => $itemid ?: $this->id ])) {
            // Decode the multiple option select elements values to array.
            return $this->update_item_valuesformat($record);
        } else {
            throw new \moodle_exception('error:smartmenusmenuitemnotfound', 'theme_boost_union');
        }

        return false;
    }

    /**
     * Updated the items values format, Some the values like category and other restriction options are stored as json.
     * Convert the json values to array.
     *
     * @param stdclass $itemdata
     * @return stdclass Items data in updated format.
     */
    public function update_item_valuesformat($itemdata) {
        // Decode the settings of the location and presentation providers.
        foreach (smartmenu::PROVIDERDATA_FIELDS as $datafield) {
            $itemdata->{$datafield} = smartmenu::decode_providerdata($itemdata->{$datafield} ?? null);
        }

        // Verify the format is already updated.
        if (!is_scalar($itemdata->category)) {
            return $itemdata;
        }
        $itemdata->category = json_decode($itemdata->category) ?: [];
        $itemdata->enrolmentrole = json_decode($itemdata->enrolmentrole) ?: [];
        $itemdata->completionstatus = json_decode($itemdata->completionstatus) ?: [];
        $itemdata->daterange = json_decode($itemdata->daterange) ?: [];

        // Restrict access rules.
        $itemdata->roles = json_decode($itemdata->roles) ?: [];
        $itemdata->cohorts = json_decode($itemdata->cohorts) ?: [];
        $itemdata->languages = json_decode($itemdata->languages) ?: [];

        // Seperate the customfields.
        $customfields = json_decode($itemdata->customfields) ?: [];
        foreach ($customfields as $field => $value) {
            $itemdata->{'customfield_' . $field} = $value;
        }

        return $itemdata;
    }

    /**
     * Delete the current item's menu from the database.
     *
     * @return bool True if the deletion is successful, false otherwise.
     */
    public function delete_menuitem() {
        global $DB;

        if ($DB->delete_records('theme_boost_union_menuitems', ['id' => $this->id])) {
            // Reorder the items.
            $this->reorder_items();
            // Delete the cache.
            $this->delete_cache();

            // Inform all providers (and not only the ones which are currently used by the menu, as the item may
            // still hold data of providers which have been used before).
            foreach (provider_registry::get_all_providers() as $provider) {
                $provider->item_deleted((int) $this->id);
            }

            return true;
        }
        return false;
    }

    /**
     * Move the menu items order to upwards.
     * Find the previous item and set the previous item order as order for current item.
     *
     * @return bool true if the item was moved successfully, false otherwise
     */
    public function move_upward() {
        global $DB;

        $currentposition = $this->item->sortorder;
        // Confirm is moving upward is possible.
        if ($currentposition > 1) {
            // Find the previous item.
            $sql = 'SELECT * FROM {theme_boost_union_menuitems} WHERE sortorder < :pos AND menu = :menu ORDER BY sortorder ASC';
            $previtems = $DB->get_records_sql($sql, [
                'pos' => $currentposition,
                'menu' => $this->item->menu,
            ]);

            if (empty($previtems)) {
                return false;
            }

            $previtem = end($previtems);

            // Update the menu position to upwards.
            $DB->set_field('theme_boost_union_menuitems', 'sortorder', $previtem->sortorder, [
                'id' => $this->id,
                'menu' => $this->item->menu,
            ]);
            // Set the prevmenu position to down.
            $DB->set_field('theme_boost_union_menuitems', 'sortorder', $currentposition, [
                'id' => $previtem->id,
                'menu' => $this->item->menu,
            ]);

            // Difference between two items is more than 1 then reorder the items.
            if (($currentposition - $previtem->sortorder) > 1) {
                $this->reorder_items();
            }
            // Delete the menu cache, recreate the menu with updated items order.
            $this->delete_cache();

            return true;
        }
        return false;
    }

    /**
     * Move the menu items order to downwards.
     * Find the next item and set the next item order as order for current item.
     *
     * @return bool true if the item was moved successfully, false otherwise
     */
    public function move_downward() {
        global $DB;
        $currentposition = $this->item->sortorder;
        // Find the previous item.
        $sql = 'SELECT * FROM {theme_boost_union_menuitems} WHERE sortorder > :pos AND menu = :menu ORDER BY sortorder ASC';
        $nextitems = $DB->get_records_sql($sql, [
            'pos' => $currentposition,
            'menu' => $this->item->menu,
        ]);

        if (empty($nextitems)) {
            return false;
        }

        $nextitem = current($nextitems); // First item in the list.
        // Update the menu position to down.
        $DB->set_field('theme_boost_union_menuitems', 'sortorder', $nextitem->sortorder, [
            'id' => $this->id,
            'menu' => $this->item->menu,
        ]);
        // Set the prevmenu position to up.
        $DB->set_field('theme_boost_union_menuitems', 'sortorder', $currentposition, [
            'id' => $nextitem->id,
            'menu' => $this->item->menu,
        ]);

        // Difference between two items is more than 1 then reorder the items.
        if (($nextitem->sortorder - $currentposition) > 1) {
            $this->reorder_items();
        }

        // Delete the menu cache, recreate the menu with updated items order.
        $this->delete_cache();

        return true;
    }

    /**
     * Reorder the items sort order, if the last menu order is not same as count of records.
     * We should update the order of items.
     *
     * @return void
     */
    public function reorder_items() {
        global $DB;

        $sql = 'SELECT * FROM {theme_boost_union_menuitems} WHERE menu=:menu ORDER BY sortorder ASC';
        $records = $DB->get_records_sql($sql, ['menu' => $this->item->menu]);

        if (empty($records)) {
            return false;
        }

        // The last item order is not same as count of records.
        if (end($records)->sortorder != count($records)) {
            // Update the sortorder from lower order.
            $i = 1;
            foreach ($records as $itemid => $item) {
                $DB->set_field('theme_boost_union_menuitems', 'sortorder', $i, ['id' => $item->id]);
                $i++;
            }
        }
    }

    /**
     * Get the last item from the current menu`s list of items.
     *
     * @param int $menuid
     * @return stdclass An object representing the last item, or an empty object if no menus exist.
     */
    public static function get_lastitem($menuid) {
        global $DB;

        $sql = 'SELECT * FROM {theme_boost_union_menuitems} WHERE menu=:menu ORDER BY sortorder DESC';
        $records = $DB->get_records_sql($sql, ['menu' => $menuid], 0, 1);
        return (object) (!empty($records) ? current($records) : []);
    }
    /**
     * Duplicate the current item, clone the current item object and remove the id from item then
     * send to manage_instance method to create as new item.
     *
     * @return void
     */
    public function duplicate() {
        $olditemid = $this->id;
        $record = $this->item;
        $record->id = 0;
        // Create instance.
        // The provider data of the item is copied as it is.
        if ($newitemid = self::manage_instance($record)) {
            // Inform the providers that the item has been duplicated.
            foreach (provider_registry::get_all_providers() as $provider) {
                $provider->item_duplicated((int) $olditemid, (int) $newitemid);
            }

            \core\notification::success(get_string('smartmenusmenuitemduplicatesuccess', 'theme_boost_union'));
        }
    }

    /**
     * Updates a field of the current item with the given key and value.
     *
     * @param string $key The key of the field to update.
     * @param mixed $value The new value of the field.
     * @return bool|int Returns true on success, or false on failure. it also deletes the current menu from cache.
     */
    public function update_field($key, $value) {
        global $DB;
        // Delete the cached current item and menu of this item.
        $this->delete_cache();

        return $DB->set_field('theme_boost_union_menuitems', $key, $value, ['id' => $this->id]);
    }

    /**
     * Get the course display name based on the configured display field.
     *
     * @param \stdClass $record The course record.
     * @return string The course name to display.
     */
    protected function get_course_displayname($record): string {
        // Get the text count for shortening the course name if configured.
        $textcount = (int) ($this->item->textcount ?? 0);

        // Determine the display name based on the configured display field.
        switch ($this->item->displayfield) {
            case self::FIELD_SHORTNAME:
                return $record->shortname;
            case self::FIELD_FULLNAME_SHORTNAME:
                $fullname = $textcount ? $this->shorten_words($record->fullname, $textcount) : $record->fullname;
                return $fullname . ' (' . $record->shortname . ')';
            case self::FIELD_SHORTNAME_FULLNAME:
                $fullname = $textcount ? $this->shorten_words($record->fullname, $textcount) : $record->fullname;
                return $record->shortname . ' (' . $fullname . ')';
            case self::FIELD_CUSTOMFIELD:
                return $this->get_course_customfield_value($record, (int) ($this->item->displayfieldcustomfield ?? 0));
            case self::FIELD_FULLNAME_CUSTOMFIELD:
                $customvalue = $this->get_course_customfield_value($record, (int) ($this->item->displayfieldcustomfield ?? 0));
                $fullname = $textcount ? $this->shorten_words($record->fullname, $textcount) : $record->fullname;
                return $customvalue !== '' ? $fullname . ' (' . $customvalue . ')' : $fullname;
            case self::FIELD_SHORTNAME_CUSTOMFIELD:
                $customvalue = $this->get_course_customfield_value($record, (int) ($this->item->displayfieldcustomfield ?? 0));
                return $customvalue !== '' ? $record->shortname . ' (' . $customvalue . ')' : $record->shortname;
            case self::FIELD_FULLNAME:
            default:
                return $textcount ? $this->shorten_words($record->fullname, $textcount) : $record->fullname;
        }
    }

    /**
     * Get the second line text for a course in the dynamic menu item.
     *
     * @param \stdClass $record The course record.
     * @return string The second line text, or empty string if not configured.
     */
    protected function get_course_displaynamesecond($record): string {
        // If the second display field is not configured, return an empty string.
        if (
            !isset($this->item->displayfieldsecond) || $this->item->displayfieldsecond === null
                || $this->item->displayfieldsecond == self::FIELD_NONE
        ) {
            return '';
        }

        // Get the text count for shortening the second line text if configured.
        $textcountsecond = (int) ($this->item->textcountsecond ?? 0);

        // Determine the second line text based on the configured second display field.
        switch ($this->item->displayfieldsecond) {
            case self::FIELD_FULLNAME:
                return $textcountsecond ? $this->shorten_words($record->fullname, $textcountsecond) : $record->fullname;
            case self::FIELD_SHORTNAME:
                return $record->shortname;
            case self::FIELD_CUSTOMFIELD:
                return $this->get_course_customfield_value($record, (int) ($this->item->displayfieldsecondcustomfield ?? 0));
            default:
                return '';
        }
    }

    /**
     * Get the custom field value for a course menu item.
     *
     * @param \stdClass $record The course record.
     * @param int $fieldid The ID of the custom field to retrieve.
     * @return string The custom field value, or empty string if not found.
     */
    protected function get_course_customfield_value($record, int $fieldid): string {
        // If the custom field ID is not configured, return an empty string.
        if (empty($fieldid)) {
            return '';
        }

        // Fetch the custom field value for the course.
        $handler = \core_customfield\handler::get_handler('core_course', 'course');
        $customfields = $handler->get_instance_data($record->id);
        foreach ($customfields as $data) {
            if ($data->get_field()->get('id') == $fieldid) {
                $value = $data->export_value();
                return $value !== null ? (string) $value : '';
            }
        }
        return '';
    }

    /**
     * Generate a node data for a heading item.
     *
     * @return array The node data.
     */
    protected function generate_heading() {

        return $this->generate_node_data(
            $this->item->title, // Title.
            '#', // URL.
            null, // Default key.
            $this->item->tooltip, // Tooltip.
            'heading'
        );
    }

    /**
     * Generate a heading item with placeholders replaced in the title.
     *
     * @return array The node data.
     */
    protected function generate_heading_with_placeholders(): array {
        return $this->generate_node_data(
            $this->replace_placeholders($this->item->title), // Title with placeholders replaced.
            '#', // URL.
            null, // Default key.
            $this->item->tooltip, // Tooltip.
            'heading'
        );
    }

    /**
     * Generate a node data for a divider item.
     *
     * @return array The node data.
     */
    protected function generate_divider() {
        return $this->generate_node_data(
            '', // Empty title (regardless of what's in the database).
            '#', // URL.
            null, // Default key.
            '', // Empty tooltip (regardless of what's in the database).
            'divider'
        );
    }

    /**
     * Generate the item as static menu item, Send the custom URL to core\url to make this work with relative URL.
     *
     * @return array The node data.
     */
    protected function generate_static_item() {

        $staticurl = new \core\url($this->item->url);

        return $this->generate_node_data(
            $this->item->title, // Title.
            $staticurl, // URL.
            null, // Default key.
            $this->item->tooltip,
            // Tooltip.
        );
    }

    /**
     * Generate a static item with placeholders replaced in title and URL.
     *
     * @return array The node data.
     */
    protected function generate_static_item_with_placeholders(): array {

        $staticurl = new \core\url($this->replace_placeholders($this->item->url));

        return $this->generate_node_data(
            $this->replace_placeholders($this->item->title), // Title with placeholders replaced.
            $staticurl, // URL with placeholders replaced.
            null, // Default key.
            $this->item->tooltip,
            // Tooltip.
        );
    }

    /**
     * Split a comma-separated list of email addresses (optional whitespace around commas).
     *
     * @param string|null $raw The raw comma-separated string of email addresses.
     * @return string[] An array of trimmed email addresses, or an empty array if the input is null or empty.
     */
    public static function parse_mailto_address_list(?string $raw): array {
        // If the input is null or empty, return an empty array.
        if ($raw === null || trim($raw) === '') {
            return [];
        }

        // Split the string by commas, allowing for optional whitespace around the commas.
        $parts = preg_split('/\s*,\s*/', $raw, -1, PREG_SPLIT_NO_EMPTY);

        // Trim each part and filter out any empty strings that may result from consecutive commas or leading/trailing commas.
        $addresses = [];
        foreach ($parts as $part) {
            $trimmed = trim($part);
            if ($trimmed !== '') {
                $addresses[] = $trimmed;
            }
        }

        // Return the array of email addresses.
        return $addresses;
    }

    /**
     * Check whether every address in the list is valid for Moodle.
     *
     * @param string[] $addresses The list of email addresses to validate.
     * @return bool True if all addresses are valid, false otherwise.
     */
    public static function validate_mailto_address_list(array $addresses): bool {
        // Validate each address using Moodle's validate_email function.
        foreach ($addresses as $addr) {
            // If any address is invalid, return false.
            if (!validate_email($addr)) {
                return false;
            }
        }

        // If we get here, all addresses are valid.
        return true;
    }

    /**
     * Build a mailto: URL (RFC 6068) with percent-encoded subject, body, cc, and bcc header fields.
     *
     * @param string $to Comma-separated To addresses
     * @param string|null $cc Comma-separated Cc addresses
     * @param string|null $bcc Comma-separated Bcc addresses
     * @param string|null $subject Plain subject (encoded when building the URL)
     * @param string|null $body Plain body (encoded when building the URL)
     * @return string
     */
    public static function build_mailto_href(
        string $to,
        ?string $cc = null,
        ?string $bcc = null,
        ?string $subject = null,
        ?string $body = null
    ): string {
        // Build the to part.
        $toaddrs = self::parse_mailto_address_list($to);
        $topart = implode(',', $toaddrs);

        // Build the query part with cc, bcc, subject and body.
        $queryparts = [];
        $ccaddrs = self::parse_mailto_address_list($cc);
        if (!empty($ccaddrs)) {
            $queryparts[] = 'cc=' . rawurlencode(implode(',', $ccaddrs));
        }
        $bccaddrs = self::parse_mailto_address_list($bcc);
        if (!empty($bccaddrs)) {
            $queryparts[] = 'bcc=' . rawurlencode(implode(',', $bccaddrs));
        }
        if ($subject !== null && $subject !== '') {
            $queryparts[] = 'subject=' . rawurlencode($subject);
        }
        if ($body !== null && $body !== '') {
            $queryparts[] = 'body=' . rawurlencode($body);
        }

        // Combine the to part and query part to build the mailto URL.
        $mailto = 'mailto:' . $topart;
        if (!empty($queryparts)) {
            $mailto .= '?' . implode('&', $queryparts);
        }

        // Return the built mailto URL.
        return $mailto;
    }

    /**
     * Generate the item as mailto menu item.
     *
     * @return string
     */
    protected function generate_mailto_item() {

        // Build the mailto link from the item data.
        $mailto = self::build_mailto_href(
            $this->item->email,
            $this->item->email_cc ?? null,
            $this->item->email_bcc ?? null,
            $this->item->email_subject ?? null,
            $this->item->email_body ?? null
        );

        return $this->generate_node_data(
            $this->item->title, // Title.
            $mailto, // Mailto link.
            null, // Default key.
            $this->item->tooltip,
            // Tooltip.
        );
    }

    /**
     * Generate a mailto item with placeholders replaced in title, email subject and email body.
     *
     * The placeholders are replaced before the mailto link is built so that the replaced values are properly
     * percent-encoded within the mailto URL. The recipient addresses do not support placeholders as they are
     * validated as email addresses when the item is saved.
     *
     * @return array The node data.
     */
    protected function generate_mailto_item_with_placeholders(): array {

        // Build the mailto link from the item data with placeholders replaced in subject and body.
        $mailto = self::build_mailto_href(
            $this->item->email,
            $this->item->email_cc ?? null,
            $this->item->email_bcc ?? null,
            isset($this->item->email_subject) ? $this->replace_placeholders($this->item->email_subject) : null,
            isset($this->item->email_body) ? $this->replace_placeholders($this->item->email_body) : null
        );

        return $this->generate_node_data(
            $this->replace_placeholders($this->item->title), // Title with placeholders replaced.
            $mailto, // Mailto link with placeholders replaced.
            null, // Default key.
            $this->item->tooltip,
            // Tooltip.
        );
    }

    /**
     * Generate the dynamic courses based on the conditions of categories, enrollmentrole,
     * daterange (Past, Present, Future), and customfields.
     *
     * Generate the fetched course records as each nodes.
     *
     * @return stdclass
     */
    protected function generate_dynamic_item() {
        global $DB;

        // If the item should be shown as submenu, but the presentation of the menu does not support items with
        // submenus, the item is not shown at all.
        if (
            $this->item->mode == self::MODE_SUBMENU &&
                !provider_registry::get_menu_presentation($this->menu)->item_supports_submenu_mode()
        ) {
            return [];
        }

        $query = (object) [
            'select' => ['c.*'],
            'join' => [],
            // Never list the site home course, as it is not a real course.
            'where' => ['c.id <> :siteid'],
            'params' => ['siteid' => SITEID],
        ];

        // Courses from categories.
        $this->get_categories_sql($query);

        // Enrolment role.
        $this->get_enrollmentrole_sql($query);

        // Completion status based condition query.
        $this->get_completionstatus_sql($query);

        // Daterange based courses filter.
        $this->get_daterange_sql($query);

        // Starred courses based courses filter.
        $this->get_starredcourses_sql($query);

        // Custom field based courses filter.
        $this->get_customfield_sql($query);

        // Visibility based courses filter.
        $this->get_visibility_sql($query);

        // Build the queries.
        $select = implode(',', array_filter($query->select));
        $join = implode('', array_filter($query->join));
        $where = implode(' AND ', array_filter($query->where));
        $params = array_merge($query->params);

        $sql = " SELECT $select FROM {course} c $join";
        $sql .= $where ? " WHERE $where " : '';

        // Sort the courses in ascending order by its ID.
        // The real list sorting is done later as we have to handle multilanguage strings
        // which is not possible in SQL.
        // Sorting by ID here is just to make cases where two courses have exactly identical names deterministic.
        $sql .= " ORDER BY c.id ASC ";

        // Fetch the course records based on the sql.
        $records = $DB->get_records_sql($sql, $params);

        if (empty($records)) {
            return [];
        }

        $records = array_filter($records, [$this, 'filter_courses_list'], ARRAY_FILTER_USE_BOTH);

        $items = [];
        // Build the items data into nodes.
        foreach ($records as $record) {
            $itemclasses = []; // Additional classes for the item.
            $tooltip = null; // Tooltip for the item.

            $url = new \core\url('/course/view.php', ['id' => $record->id]);
            $rkey = 'item-' . $this->item->id . '-dynamic-' . $record->id;
            // Generate the navigation node for this course and add the node to items list.
            $coursename = $this->get_course_displayname($record);
            $coursenamesecond = $this->get_course_displaynamesecond($record);
            // Store the string which should be used for sorting within the item.
            switch ($this->item->listsort) {
                case self::LISTSORT_FULLNAME_ASC:
                case self::LISTSORT_FULLNAME_DESC:
                default:
                    $sortstring = $record->fullname;
                    break;
                case self::LISTSORT_SHORTNAME_ASC:
                case self::LISTSORT_SHORTNAME_DESC:
                    $sortstring = $record->shortname;
                    break;
                case self::LISTSORT_COURSEID_ASC:
                case self::LISTSORT_COURSEID_DESC:
                    $sortstring = $record->id;
                    break;
                case self::LISTSORT_COURSEIDNUMBER_ASC:
                case self::LISTSORT_COURSEIDNUMBER_DESC:
                    $sortstring = $record->idnumber;
                    break;
            }

            $sortdata = [
                'string' => format_string($sortstring),
                'visibility' => $record->visible,
            ];

            if (!$record->visible) {
                $itemclasses[] = 'dimmed';
                $tooltip = get_string('hiddenfromstudents');
            }

            $items[] = $this->generate_node_data(
                $coursename,
                $url,
                $rkey,
                $tooltip,
                'link',
                false,
                [],
                $sortdata,
                $itemclasses,
                $coursenamesecond,
                $record
            );
        }

        // Sort the courses based on the configured setting.
        $listsort = $this->item->listsort;
        usort($items, function ($course1, $course2) use ($listsort) {
            switch ($listsort) {
                case self::LISTSORT_FULLNAME_ASC:
                case self::LISTSORT_SHORTNAME_ASC:
                case self::LISTSORT_COURSEID_ASC:
                case self::LISTSORT_COURSEIDNUMBER_ASC:
                default:
                    return strnatcasecmp($course1['sortdata']['string'], $course2['sortdata']['string']);
                case self::LISTSORT_FULLNAME_DESC:
                case self::LISTSORT_SHORTNAME_DESC:
                case self::LISTSORT_COURSEID_DESC:
                case self::LISTSORT_COURSEIDNUMBER_DESC:
                    return strnatcasecmp($course2['sortdata']['string'], $course1['sortdata']['string']);
            }
        });

        // Sort the course items by visibility.
        if (
            property_exists($this->item, 'hiddencoursesort') &&
                $this->item->hiddencoursesort == self::HIDDENCOURSESORT_END
        ) {
            usort($items, function ($course1, $course2) {
                return $course2['sortdata']['visibility'] <=> $course1['sortdata']['visibility'];
            });
        }

        // Submenu only contains the title as separate node.
        if ($this->item->mode == self::MODE_SUBMENU) {
            $haschildren = (count($items) > 0 ) ? true : false;
            $submenu[] = $this->generate_node_data(
                $this->item->title, // Title.
                '', // URL.
                null, // Default key.
                $this->item->tooltip, // Tooltip.
                'submenu', // Item type.
                $haschildren, // Has children.
                $items // Children.
            );
            return $submenu;
        }
        return $items;
    }

    /**
     * Generate the item object for a docs item. Use get_docs_url to get the link and generate the data.
     *
     * This logic function is copied and modified from page_doc_link() in /lib/classes/output/core_renderer.php
     *
     * @return array|null The node data or null if the docs are disabled or the user does not have moodle/site:doclinks capability.
     */
    protected function generate_docs_item() {
        global $PAGE;

        // Get the docs URL.
        $path = page_get_doc_link_path($PAGE);

        // If the path is empty, docs are either disabled or the user does not have the moodle/site:doclinks capability
        // in the given context.
        // In this case, return directly to avoid creating the node.
        if (empty($path)) {
            return null;
        }

        // Get the docs URL.
        $docurl = get_docs_url($path);

        // Generate and return the node.
        return $this->generate_node_data(
            $this->item->title,
            $docurl,
            null,
            $this->item->tooltip,
        );
    }

    /**
     * Replace all supported placeholders in the given string with their current context values.
     *
     * Supported placeholders:
     * - {courseid}        : The current course's internal ID.
     * - {coursefullname}  : The current course's full name.
     * - {courseshortname} : The current course's shortname.
     * - {courseurl}       : The current course's full URL.
     * - {editingtoggle}   : 'on' or 'off', the value needed to toggle editing mode.
     * - {userid}          : The logged-in user's internal ID.
     * - {userusername}    : The logged-in user's username.
     * - {userfullname}    : The logged-in user's full name.
     * - {pagecontextid}   : The current page's context ID.
     * - {pagepath}        : The current page's URL path.
     * - {pageurl}         : The current page's full URL.
     * - {sesskey}         : The current session key (for use in secured URLs).
     *
     * @param string $text The text containing placeholders.
     * @return string The text with all placeholders replaced by their current context values.
     */
    protected function replace_placeholders(string $text): string {
        global $CFG, $USER, $COURSE, $PAGE;

        // Define the supported placeholders and their corresponding replacement values.
        $placeholders = [
            'courseid'        => isset($COURSE->id) ? $COURSE->id : '',
            'coursefullname'  => isset($COURSE->fullname) ? format_string($COURSE->fullname) : '',
            'courseshortname' => isset($COURSE->shortname) ? $COURSE->shortname : '',
            'courseurl'       => isset($COURSE->id) ?
                    (new \core\url('/course/view.php', ['id' => $COURSE->id]))->out(false) : '',
            'editingtoggle'   => $PAGE->user_is_editing() ? 'off' : 'on',
            'userid'          => isset($USER->id) ? $USER->id : '',
            'userusername'    => isset($USER->username) ? $USER->username : '',
            'userfullname'    => isset($USER->id) ? fullname($USER) : '',
            'pagecontextid'   => is_object($PAGE->context) ? $PAGE->context->id : '',
            'pagepath'        => is_object($PAGE->url) ? $PAGE->url->out_as_local_url() : '',
            'pageurl'         => is_object($PAGE->url) ? $PAGE->url->out(false) : '',
            'sesskey'         => sesskey(),
        ];

        // For Behat tests, use some fixed values to ensure deterministic test results.
        if (defined('BEHAT_SITE_RUNNING')) {
            $placeholders['courseid'] = '42';
            $placeholders['courseurl'] = $CFG->wwwroot . '/course/view.php?id=42';
            $placeholders['userid'] = '3';
            $placeholders['pagecontextid'] = '99';
            $placeholders['sesskey'] = 'behat0000000000000000000000000000';
        }

        // Replace each placeholder in the text with its corresponding value.
        foreach ($placeholders as $search => $replace) {
            $text = str_replace('{' . $search . '}', $replace, $text);
        }

        // Return the text with placeholders replaced.
        return $text;
    }

    /**
     * Given some text and an ideal length, this function truncates the text based on words count.
     *
     * @param string $text text to be shortened
     * @param int $count Length of the words
     * @return string $text shortened string
     */
    protected function shorten_words($text, $count) {
        if (str_word_count($text, 0) > $count) {
            $words = str_word_count($text, 2); // Find the position of last word.
            $positions = array_keys($words);
            $text = trim(substr($text, 0, $positions[$count])) . '..';
        }
        return $text;
    }


    /**
     * Adds category filter to the SQL query.
     *
     * @param stdclass $query the database query to modify
     * @return bool true if categories filter was applied, false otherwise
     */
    protected function get_categories_sql(&$query) {
        global $DB;

        if (empty($this->item->category)) {
            return false;
        }

        [$insql, $inparams] = $DB->get_in_or_equal($this->item->category, SQL_PARAMS_NAMED, 'cg');

        // If subcategories should be included, we have to investigate the whole category sub-path.
        // Unfortunately, as there is no combination of IN and LIKE in SQL, we have to chain up a list of
        // LIKE-statements.
        if (property_exists($this->item, 'category_subcats') && $this->item->category_subcats == true) {
            // Join the course category table.
            $query->join[] = "JOIN {course_categories} cc ON c.category = cc.id";

            // Build a LIKE clause for each selected category.
            $likesqlparts = [];
            foreach ($this->item->category as $subcat) {
                $likesqlparts[] = $DB->sql_like('cc.path', ':pathcat' . $subcat);
                $likeparams['pathcat' . $subcat] = '%/' . $subcat . '/%';
            }
            $likesql = implode(' OR ', $likesqlparts);

            // Add the categories filter to the query.
            $query->where[] = "(c.category $insql OR $likesql)";
            $query->params += $inparams;
            $query->params += $likeparams;

            // Otherwise, the query is simpler.
        } else {
            // Add the categories filter to the query.
            $query->where[] = "c.category $insql";
            $query->params += $inparams;
        }
    }

    /**
     * Prepare the SQL query to get the enrolments based role.
     * Get user role assignments in the context, roleid should same as selected.
     *
     * @param stdclass $query the database query to modify
     * @return void
     */
    protected function get_enrollmentrole_sql(&$query) {
        global $DB, $USER;

        if (empty($this->item->enrolmentrole)) {
            return false;
        }

        // The '<any>' option matches the courses where the user has any role, so no role filter is needed.
        if (in_array(self::ENROLMENTROLE_ANY, $this->item->enrolmentrole)) {
            $query->where[] = "c.id IN (SELECT ctx.instanceid
                FROM {role_assignments} ra
                JOIN {context} ctx ON ctx.id = ra.contextid AND ctx.contextlevel = " . CONTEXT_COURSE . "
                WHERE ra.userid = :ruserid)";

            $query->params += ['ruserid' => $USER->id];
            return;
        }

        $roles = $this->item->enrolmentrole;
        [$rsql, $rparams] = $DB->get_in_or_equal($roles, SQL_PARAMS_NAMED, 'roles');

        $query->where[] = "c.id IN (SELECT ctx.instanceid
            FROM {role_assignments} ra
            JOIN {context} ctx ON ctx.id = ra.contextid AND ctx.contextlevel = " . CONTEXT_COURSE . "
            WHERE ra.userid = :ruserid AND ra.roleid $rsql)";

        $query->params += $rparams + ['ruserid' => $USER->id];
    }

    /**
     * Build condition query for course completion status,
     * It uses course_completion conditions, it has conditions Enrolled, Inprogress, Completed.
     *
     * Enrolled means user should have active enrollment, not completed any course completion enabled activity modules.
     * Inprogress means user should complete any of the activity enabled for course completion condition.
     * Completed Means user should completed the course.
     *
     * Query find the progress by calculate the completions of activity which enabled for course completions.
     *
     * @param [type] $query
     * @return void
     */
    protected function get_completionstatus_sql(&$query) {
        global $DB, $USER;

        if (empty($this->item->completionstatus)) {
            return false;
        }

        $status = $this->item->completionstatus;
        // Convert the selected completion status to insql.
        $list = [];
        foreach ($status as $condition) {
            switch ($condition) {
                case self::COMPLETION_INPROGRESS:
                    $list[] = 'inprogress';
                    break;
                case self::COMPLETION_COMPLETED:
                    $list[] = 'completed';
                    break;
                case self::COMPLETION_ENROLLED:
                    $list[] = 'enrolled';
                    break;
            }
        }

        [$insql, $inparam] = $DB->get_in_or_equal($list, SQL_PARAMS_NAMED, 'csts');

        $sql = "SELECT ue.courseid FROM (
            SELECT
                CASE WHEN cc.timecompleted > 0 THEN 'completed'
                    WHEN cc.timestarted > 0 THEN 'inprogress'
                    ELSE 'enrolled'
                    END AS status,
                    e.courseid AS courseid
            FROM {user_enrolments} ue
            LEFT JOIN {enrol} e ON ue.enrolid = e.id
            LEFT JOIN {course_completions} cc ON cc.course = e.courseid AND ue.userid = cc.userid
            WHERE ue.userid = :fueuserid AND ue.status <= 0
            AND (ue.timestart = 0 OR ue.timestart <= :timestart)
            AND (ue.timeend = 0 OR ue.timeend > :timeend)
        ) ue WHERE ue.status $insql";

        $query->where[] = " c.id IN ($sql) ";
        $query->params += ['fueuserid' => $USER->id, 'timestart' => time(), 'timeend' => time()] + $inparam;
    }

    /**
     * Generates the SQL statement for the date range condition. Range is based on the course startdate and enddate.
     *
     * @param stdclass $query The database query object.
     * @return bool Returns false if the item's date range is empty.
     */
    protected function get_daterange_sql(&$query) {
        global $DB;

        if (empty($this->item->daterange)) {
            return false;
        }

        $dates = $this->item->daterange;

        $sql = [];
        $params = [];
        foreach ($dates as $key => $date) {
            switch ($date) {
                case self::RANGE_PAST:
                    $sql[] = "c.enddate <> 0 AND c.enddate < :now_$key";
                    $params += ['now_' . $key => time()];
                    break;
                case self::RANGE_PRESENT:
                    $sql[] = "(c.startdate <= :startdate_$key AND ( c.enddate = 0 OR c.enddate > :enddate_$key) )";
                    $params += ['enddate_' . $key => time(), 'startdate_' . $key => time()];
                    break;
                case self::RANGE_FUTURE:
                    $sql[] = "c.startdate > :now_$key";
                    $params += ['now_' . $key => time()];
                    break;
            }
        }

        $query->where[] = $sql ? '(' . implode(' OR ', $sql) . ')' : '';
        $query->params += $params;
    }

    /**
     * Generates the SQL statement to only show user-starred courses.
     *
     * @param stdclass $query The database query object.
     * @return bool Returns false if the starred-courses filter is not enabled.
     */
    protected function get_starredcourses_sql(&$query) {
        global $USER;

        // Check if the filter for starred courses is enabled and valid.
        if (
            !property_exists($this->item, 'starredcourses') ||
            !in_array((int) $this->item->starredcourses, [
                self::STARREDCOURSES_ONLY_SERVER,
                self::STARREDCOURSES_ONLY_CLIENT,
            ])
        ) {
            return false;
        }

        // Add a condition to the query to fetch only those courses that the user has marked as favourite on the server side.
        $query->where[] = "EXISTS (
            SELECT 1
              FROM {favourite} f
              JOIN {context} favctx ON favctx.id = f.contextid
             WHERE f.userid = :favuserid
               AND f.component = :favcomponent
               AND f.itemtype = :favitemtype
               AND f.itemid = c.id
               AND favctx.contextlevel = :favcontextlevel
               AND favctx.instanceid = c.id
        )";
        $query->params += [
            'favuserid' => $USER->id,
            'favcomponent' => 'core_course',
            'favitemtype' => 'courses',
            'favcontextlevel' => CONTEXT_COURSE,
        ];
    }

    /**
     * Generates the SQL statement for the custom field condition.
     * It creates a condition query to fetch the course which has the same value mentioned in the item customfield conditions.
     *
     * @param stdclass $query The database query object.
     * @return bool Returns false if the item's date range is empty.
     */
    protected function get_customfield_sql(&$query) {
        global $DB;

        if (empty($this->item->customfields)) {
            return false;
        }

        $customfields = $this->item->customfields ? json_decode($this->item->customfields) : [];

        $i = 0; // Multiple fields unique id for values.
        $params = [];
        $sql = [];

        foreach ($customfields as $shortname => $value) {
            // Filter the null, autocomplete fields dont displayed the empty value, user cannot able to remove the null fields.
            // Therfore remove the 0 or empty values from condition values.
            if (is_array($value)) {
                $value = array_filter($value, function ($v) {
                    return $v != 0;
                });
            }

            if ($value == '' || $value === 0 || empty($value)) {
                continue;
            }

            // Select from multiple values for a custom field.
            if (is_array($value)) {
                [$insql, $inparams] = $DB->get_in_or_equal($value, SQL_PARAMS_NAMED, 'val_' . $i);
                $where = "cd.value $insql";
                $params += $inparams;
            } else {
                $where = "cd.value=:value_$i";
                $params += ["value_$i" => $value];
            }

            $i++;
            $sql[] = "
                c.id IN (
                    SELECT instanceid FROM {customfield_data} cd
                    JOIN {customfield_field} cf ON cd.fieldid = cf.id AND cf.shortname = :shortname_$i
                    WHERE $where
                )";
            $params += ["shortname_$i" => $shortname];
        }

        $query->where[] = $sql ? implode(' AND ', $sql) : '';
        $query->params += $params;
    }

    /**
     * Generates the SQL statement for the visibility condition.
     *
     * @param  stdclass $query The database query object.
     * @return void
     */
    protected function get_visibility_sql(&$query) {

        if (
            property_exists($this->item, 'displayhiddencourses') &&
                $this->item->displayhiddencourses == self::DISPLAY_VISIBLECOURSESONLY
        ) {
            // Add condition to fetch only visible courses.
            $query->where[] = 'c.visible = 1';
        }
    }

    /**
     * Filters the course list by the capability to view hidden courses.
     *
     * @param stdclass $record The course record.
     * @param int $courseid The ID of the course.
     * @return bool True if the course should be included, false otherwise.
     */
    protected function filter_courses_list($record, $courseid) {

        // Filter by course visibility.
        if (
            property_exists($this->item, 'displayhiddencourses') &&
                $this->item->displayhiddencourses == self::DISPLAY_VISIBLECOURSESONLY
        ) {
            return true;
        }

        // Filter by course visibility or user capability to view hidden courses.
        return $record->visible || has_capability('moodle/course:viewhiddencourses', context_course::instance($record->id));
    }

    /**
     * Defines a build method that generates the HTML markup for a menu item.
     *
     * First, it checks if the menu item is cached and returns it if found.
     * If not, it verifies if the user has access to the menu item and checks for any access restrictions.
     *
     * It then adds custom CSS classes and hides the menu item based on specific viewport sizes.
     *
     * Next, it checks the type of the menu item and generates the array markup based on the type:
     * If the type is static, it generates a static item using the generate_static_item method and returns it as an array.
     * If the type is dynamic, it generates a dynamic item using the generate_dynamic_item method and returns it as an array.
     * If the type is heading or not set, it generates a heading using the generate_heading method and returns it as an array.
     * It then sets the item's classes and saves the items cache.
     * Finally, it deletes the menu cache and returns the generated HTML markup as an array.
     *
     * @return false|array Returns false if the menu is not visible or a item array otherwise.
     */
    public function build() {
        global $USER;

        smartmenu_helper::purge_cache_date_reached($this->cache, $this->item, 'itemlastcheckdate');

        $cachekey = "{$this->item->id}_u_{$USER->id}";
        if ($result = $this->cache->get($cachekey)) {
            return $result;
        }

        // Verify the restriction rules.
        if (empty($this->item) || !$this->helper->verify_access_restrictions()) {
            return false;
        }

        // Add marker class to make clear that this is a Boost Union smart menu item.
        $class[] = 'boost-union-smartmenuitem';

        // Add custom CSS class.
        $class[] = $this->item->cssclass;

        // Add classes for hide items in specific viewport.
        $class[] = $this->item->desktop ? 'd-lg-none' : 'd-lg-inline-flex';
        $class[] = $this->item->tablet ? 'd-md-none' : 'd-md-inline-flex';
        $class[] = $this->item->mobile ? 'd-none' : 'd-inline-flex';

        // Add menu item class.
        $types = [
            self::TYPESTATIC => 'static',
            self::TYPESTATICWITHPLACEHOLDERS => 'static',
            self::TYPEDYNAMIC => 'dynamic',
            self::TYPEMAILTO => 'mailto',
            self::TYPEMAILTOWITHPLACEHOLDERS => 'mailto',
            self::TYPEHEADING => 'heading',
            self::TYPEHEADINGWITHPLACEHOLDERS => 'heading',
            self::TYPEDOCS => 'docs',
            self::TYPEDIVIDER => 'divider',
        ];

        $class[] = 'menu-item-' . ($types[$this->item->type] ?? '');

        // Add classes to item data.
        $this->item->classes = $class;

        // Load the location of menu, used to collect menus for locations in menu inline mode.
        $this->item->location = $this->menu->location;

        switch ($this->item->type) :
            case self::TYPESTATIC:
                $static = $this->generate_static_item();
                $result = [$static]; // Return the result as recursive array for merge with dynamic items.
                $cacheable = true;
                break;

            case self::TYPESTATICWITHPLACEHOLDERS:
                $static = $this->generate_static_item_with_placeholders();
                $result = [$static];
                // Must not be cached because title and URL contain user/course/page context dependent values.
                $cacheable = false;
                break;

            case self::TYPEMAILTO:
                $mailto = $this->generate_mailto_item();
                $result = [$mailto];
                $cacheable = true;
                break;

            case self::TYPEMAILTOWITHPLACEHOLDERS:
                $mailto = $this->generate_mailto_item_with_placeholders();
                $result = [$mailto];
                // Must not be cached because title, subject and body contain user/course/page context dependent values.
                $cacheable = false;
                break;

            case self::TYPEDOCS:
                $docs = $this->generate_docs_item();

                // If the returned node is null, return directly as we do not have a docs node to build.
                if ($docs === null) {
                    return false;
                }

                $result = [$docs]; // Return the result as recursive array useful to merge with dynamic items.

                // Make this node non cacheable as its link will change throughout the individual Moodle pages.
                $cacheable = false;

                break;

            case self::TYPEDYNAMIC:
                $result = $this->generate_dynamic_item();
                // If the starred courses server-side cache invalidation mode is enabled, disable the cache for dynamic items.
                // And keep the cache for all other modes.
                $cacheable = !(
                    isset($this->item->starredcourses) &&
                    (int) $this->item->starredcourses === self::STARREDCOURSES_ONLY_SERVER
                );
                break;

            case self::TYPEDIVIDER:
                $divider = $this->generate_divider();
                $result = [$divider]; // Return the result as recursive array useful to merge with dynamic items.
                $cacheable = true;
                break;

            case self::TYPEHEADINGWITHPLACEHOLDERS:
                $heading = $this->generate_heading_with_placeholders();
                $result = [$heading];
                // Must not be cached because title contains user/course/page context dependent values.
                $cacheable = false;
                break;

            case self::TYPEHEADING:
            default:
                $heading = $this->generate_heading();
                $result = [$heading]; // Return the result as recursive array useful to merge with dynamic items.
                $cacheable = true;
        endswitch;

        // If cachable save the items cache.
        if ($cacheable) {
            $this->cache->set($cachekey, $result);
        }

        return $result;
    }

    /**
     * Generate node data for dynamic menu item.
     *
     * Formats the title and adds an icon if it is specified in the menu item.
     * It then creates an array containing all the necessary data for the node such as
     * the item data, URL, key, text, title, whether or not it has children, item image, and item type.
     *
     * If the node has children, the function adds an array of child nodes to the data array.
     * If the menu item's target is set to open in a new window, the function adds an 'attributes' element
     * to the data array with the target set to '__blank'.
     *
     * Lastly, if the title is a series of '#' characters, the function adds a 'divider' element to the data array.
     *
     * @param string $title The title of the item.
     * @param string $url The URL of the item.
     * @param string|null $key The unique key of the item, defaults to 'item-' followed by the item ID.
     * @param string|null $tooltip The tooltip text of the item.
     * @param string $itemtype The type of the item, defaults to 'link'.
     * @param int $haschildren Whether the item has children or not, defaults to 0.
     * @param array $children An array of child nodes, defaults to an empty array.
     * @param array $sortdata The string to be used for sorting the items.
     * @param array $itemclasses List of additional css classes for the menu item node.
     * @param string|null $secondline The second line text for the item, used for dynamic course menu items.
     * @param \stdClass|null $course The course record if the node represents a course of a dynamic courses item.
     *
     * @return array An associative array of node data for the item.
     */
    public function generate_node_data(
        $title,
        $url,
        $key = null,
        $tooltip = null,
        $itemtype = 'link',
        $haschildren = 0,
        $children = [],
        $sortdata = [],
        $itemclasses = [],
        $secondline = null,
        $course = null
    ) {

        global $OUTPUT;

        // Remember the plain title (with the placeholders already replaced by the caller) for the icon's alt text
        // before it is wrapped into the HTML structure below.
        $plaintitle = $title;

        // Format the title string.
        $title = \html_writer::tag(
            'span',
            format_string($title),
            ['class' => 'boost-union-smartmenu-firstline']
        );

        // Append the second line to the title if configured.
        if (!empty($secondline)) {
            // The second line is dimmed with an opacity instead of a muted text color as the latter would set a fixed
            // color which would not invert together with the menu item's color when the item is hovered.
            $title .= \html_writer::tag(
                'span',
                format_string($secondline),
                ['class' => 'boost-union-smartmenu-secondline small opacity-75']
            );
        }

        // Wrap the title in a wrapper (to allow it to be positioned in one piece near the icon).
        $title = \html_writer::tag(
            'div',
            $title,
            ['class' => 'd-flex flex-column']
        );

        // Icon not shown in moodle 4.x, added the icon with text.
        if ($this->item->menuicon) {
            $icon = explode(':', $this->item->menuicon);
            $iconstr = isset($icon[1]) ? $icon[1] : 'moodle';
            $component = isset($icon[0]) ? $icon[0] : '';
            // Render the pix icon.
            // The alt text is built from the title which was passed to this function and not from the raw title
            // of the menu item, as placeholders would remain unreplaced in the icon's title and aria-label otherwise.
            // The HTML entities are decoded after formatting as the icon template escapes the alt text itself.
            // Otherwise, entities which are already contained in the title (e.g. from the {coursefullname} placeholder
            // which is replaced by an already formatted string) would be double-escaped.
            $icontitle = html_entity_decode(format_string($plaintitle), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $icon = $OUTPUT->pix_icon($iconstr, $icontitle, $component);

            switch ($this->item->display) {
                case self::DISPLAY_SHOWTITLEICON:
                    // Place the icon next to the (possibly multi-line) title on the same line.
                    // As the title is wrapped in a block-level element (to stack the first and second line),
                    // simply prepending the inline icon would push the title onto its own line.
                    $title = html_writer::tag('div', $icon . $title, ['class' => 'd-flex align-items-center']);
                    break;
                case self::DISPLAY_HIDETITLE:
                    $title = $icon;
                    break;
                case self::DISPLAY_HIDETITLEMOBILE:
                    $title = $icon . html_writer::tag('label', $title, ['class' => 'd-none d-sm-inline-block']);
                    break;
            }
        }

        // Include the additional item classes.
        $itemdata = clone($this->item);
        $itemdata->classes = array_merge($this->item->classes, $itemclasses);

        $data = [
            'itemdata' => $itemdata,
            'menuclasses' => $itemdata->classes, // If menu is inline, need to add the item custom class in dropdown.
            'location' => $this->menu->location,
            // Nodes without a URL (a dynamic courses item in submenu mode which only holds its children) get a
            // harmless '#' link like heading items. The templates and the React component render the actual
            // controls (carousel link, collapse toggle) for such nodes themselves.
            'url' => $url ?: '#',
            'key' => $key != null ? $key : 'item-' . $this->item->id,
            'text' => $title,
            // Do not set the title attribute as this would show a standard tooltip based on the Moodle core custom menu logic.
            'title' => '',
            'tooltip' => $tooltip ? format_string($tooltip) : '',
            'haschildren' => $haschildren,
            'itemtype' => 'link',
            'link' => 1,
            'sort' => uniqid(), // Support third level menu.
            'sortdata' => $sortdata,
            'desktop' => $this->item->desktop,
            'tablet' => $this->item->tablet,
            'mobile' => $this->item->mobile,
        ];

        if ($haschildren && !empty($children)) {
            $data['children'] = $children;
        }

        if ($this->item->target == self::TARGET_NEW && $url != '') {
            $data['attributes'] = [[
                'name' => 'target',
                'value' => '__blank',
            ], ];
        }

        // If the type is divider or if the title is a series of '#' characters, mark it as a divider.
        // The series of '#' characters is just a fallback support dividers as they were created before #453 although these should
        // not exist anymore after this patch.
        if ($itemtype == 'divider' || preg_match("/^#+$/", format_string($title))) {
            $data['divider'] = true;
        }

        // Let the presentation of the menu decorate the item node.
        $presentation = provider_registry::get_menu_presentation($this->menu);
        $presentation->decorate_item_node(
            $data,
            $this->item,
            $this->menu,
            $presentation->get_data($this->item),
            $presentation->get_data($this->menu),
            $course
        );

        return $data;
    }

    /**
     * Get count of available menus.
     *
     * @param int $menuid Count the items under the given menu.
     * @return int The number of items.
     */
    public static function get_itemscount($menuid) {
        global $DB;
        return $DB->count_records('theme_boost_union_menuitems', ['menu' => $menuid]);
    }

    /**
     * Load the course custom fields mform elements to create/edit menu item form.
     * It helps to setup the conditions based on custom field values when the menu item type is dynamic courses.
     *
     * @param \MoodleQuickForm $mform
     * @return void
     */
    public static function load_custom_field_config(&$mform) {
        global $PAGE;

        $coursehandler = \core_course\customfield\course_handler::create();
        foreach ($coursehandler->get_fields() as $field) {
            $shortname = $field->get('shortname');
            $fieldid = $field->get('id');
            $field = \core_customfield\field_controller::create($fieldid);
            $data = \core_customfield\api::get_instance_fields_data([$fieldid => $field], 0);
            // If this field is a textarea, adjust the shortname to include _editor.
            $istextarea = $field->get('type') == 'textarea';
            if ($istextarea) {
                $shortname .= "_editor";
            }
            if (isset($data[$fieldid])) {
                $data = $data[$fieldid];
                $data->instance_form_definition($mform);

                // Check if the element was actually added to the form.
                // When a custom field is not visible in course settings, it won't be added.
                // In this case, getElement() returns a PEAR_Error instead of a form element.
                // This happened before with the customfield_semester | visibleincoursesettings setting
                // of customfield_semester.
                // See https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/issues/1164 for details.
                if (!$mform->elementExists("customfield_" . $shortname)) {
                    continue;
                }

                $elem = $mform->getElement("customfield_" . $shortname);
                // If this field is a textarea, we'll remove the element and re-add
                // it in a group as textareas can't be conditionally hidden due to a limitation in Moodle core.
                if ($istextarea) {
                    $mform->removeElement("customfield_" . $shortname);
                    $mform->addGroup([$elem], "group_customfield_" . $shortname, $elem->getLabel());
                }
                // Remove the rules for custom fields.
                if (isset($mform->_rules["customfield_" . $shortname])) {
                    unset($mform->_rules["customfield_" . $shortname]);
                }
                // Remove the custom fields from required sections.
                if (($key = array_search("customfield_" . $shortname, $mform->_required)) !== false) {
                    unset($mform->_required[$key]);
                }
                // By default, ensure that no values are pre-set in the form as defaults.
                $default = (isset($mform->_types["customfield_" . $shortname])
                    && $mform->_types["customfield_" . $shortname]) == 'int' ? 0 : '';

                $mform->setDefault("customfield_" . $shortname, $default);
                // Change the password fields type to text, then admin can view the password field as text field.
                if ($elem->_type == 'password') {
                    $elem->_type = 'text';
                }

                // Make the select fields to select multiple.
                if ("select" == $field->get('type') || "semester" == $field->get('type')) {
                    $elem->setMultiple(true);
                    $mform->setDefault("customfield_" . $shortname, 0);
                }

                // Hide the field if needed (and distinguish between textareas and other fields here as explained above).
                if ($istextarea) {
                    $mform->hideif("group_customfield_" . $shortname, 'type', 'neq', self::TYPEDYNAMIC);
                } else {
                    $mform->hideif("customfield_" . $shortname, 'type', 'neq', self::TYPEDYNAMIC);
                }
            }
        }

        $PAGE->requires->js_amd_inline('require(["core/form-autocomplete", "core/str"], function(Auto, Str) {
            // List of custom fields.
            var dropdowns = document.querySelectorAll("div[data-fieldtype=select] [id^=id_customfield_]");
            // Fetch no-selection string.
            Str.get_string("noselection", "form").then((noSelection) => {
                dropdowns.forEach((elem) => {
                    elem.classList.add("form-select");
                    // Change the field type to autcomplete, it fix the suggestion box alignment.
                    elem.parentNode.setAttribute("data-fieldtype", "autocomplete");
                    Auto.enhance(elem, "", false, "", false, true, noSelection);
                });
            });
        })');
    }

    /**
     * Get an array of available types for the item.
     *
     * @param int|null $type Optional. The specific type to retrieve. Defaults to null.
     * @return array|string An array of types if $type is null, or a string with the name of the specific type.
     */
    public static function get_types(?int $type = null) {
        $types = [
                self::TYPESTATIC => get_string('smartmenusmenuitemtypestatic', 'theme_boost_union'),
                self::TYPESTATICWITHPLACEHOLDERS =>
                        get_string('smartmenusmenuitemtypestaticwithplaceholders', 'theme_boost_union'),
                self::TYPEMAILTO => get_string('smartmenusmenuitemtypemailto', 'theme_boost_union'),
                self::TYPEMAILTOWITHPLACEHOLDERS =>
                        get_string('smartmenusmenuitemtypemailtowithplaceholders', 'theme_boost_union'),
                self::TYPEHEADING => get_string('smartmenusmenuitemtypeheading', 'theme_boost_union'),
                self::TYPEHEADINGWITHPLACEHOLDERS =>
                        get_string('smartmenusmenuitemtypeheadingwithplaceholders', 'theme_boost_union'),
                self::TYPEDOCS => get_string('smartmenusmenuitemtypedocs', 'theme_boost_union'),
                self::TYPEDYNAMIC => get_string('smartmenusmenuitemtypedynamiccourses', 'theme_boost_union'),
                self::TYPEDIVIDER => get_string('smartmenusmenuitemtypedivider', 'theme_boost_union'),
        ];

        return ($type !== null && isset($types[$type])) ? $types[$type] : $types;
    }

    /**
     * Return the options for the display setting.
     *
     * @return array
     * @throws \coding_exception
     */
    public static function get_display_options() {
        return [
            self::DISPLAY_SHOWTITLEICON => get_string('smartmenusmenuitemdisplayoptionsshowtitleicon', 'theme_boost_union'),
            self::DISPLAY_HIDETITLE => get_string('smartmenusmenuitemdisplayoptionshidetitle', 'theme_boost_union'),
            self::DISPLAY_HIDETITLEMOBILE => get_string('smartmenusmenuitemdisplayoptionshidetitlemobile', 'theme_boost_union'),
        ];
    }

    /**
     * Return the options for the target setting.
     *
     * @return array
     * @throws \coding_exception
     */
    public static function get_target_options(): array {
        return [
            self::TARGET_SAME => get_string('smartmenusmenuitemlinktargetsamewindow', 'theme_boost_union'),
            self::TARGET_NEW => get_string('smartmenusmenuitemlinktargetnewtab', 'theme_boost_union'),
        ];
    }

    /**
     * Return the options for the completionstatus setting.
     *
     * @return array
     * @throws \coding_exception
     */
    public static function get_completionstatus_options(): array {
        return [
            self::COMPLETION_ENROLLED =>
                get_string('smartmenusdynamiccoursescompletionstatusenrolled', 'theme_boost_union'),
            self::COMPLETION_INPROGRESS =>
                get_string('smartmenusdynamiccoursescompletionstatusinprogress', 'theme_boost_union'),
            self::COMPLETION_COMPLETED =>
                get_string('smartmenusdynamiccoursescompletionstatuscompleted', 'theme_boost_union'),
        ];
    }

    /**
     * Return the options for the daterange setting.
     *
     * @return array
     * @throws \coding_exception
     */
    public static function get_daterange_options(): array {
        return [
            self::RANGE_PAST =>
                get_string('smartmenusdynamiccoursesdaterangepast', 'theme_boost_union'),
            self::RANGE_PRESENT =>
                get_string('smartmenusdynamiccoursesdaterangepresent', 'theme_boost_union'),
            self::RANGE_FUTURE =>
                get_string('smartmenusdynamiccoursesdaterangefuture', 'theme_boost_union'),
        ];
    }

    /**
     * Return the options for the starredcourses setting.
     *
     * @return array
     * @throws \coding_exception
     */
    public static function get_starredcourses_options(): array {
        return [
            self::STARREDCOURSES_ALL =>
                get_string('smartmenusdynamiccoursesstarredcoursesall', 'theme_boost_union'),
            self::STARREDCOURSES_ONLY_SERVER =>
                get_string('smartmenusdynamiccoursesstarredcoursesonly', 'theme_boost_union'),
            self::STARREDCOURSES_ONLY_CLIENT =>
                get_string('smartmenusdynamiccoursesstarredcoursesonlyclient', 'theme_boost_union'),
        ];
    }

    /**
     * Return the options for the listsort setting.
     *
     * @return array
     * @throws \coding_exception
     */
    public static function get_listsort_options(): array {
        return [
            self::LISTSORT_FULLNAME_ASC =>
                get_string('smartmenusmenuitemlistsortfullnameasc', 'theme_boost_union'),
            self::LISTSORT_FULLNAME_DESC =>
                get_string('smartmenusmenuitemlistsortfullnamedesc', 'theme_boost_union'),
            self::LISTSORT_SHORTNAME_ASC =>
                get_string('smartmenusmenuitemlistsortshortnameasc', 'theme_boost_union'),
            self::LISTSORT_SHORTNAME_DESC =>
                get_string('smartmenusmenuitemlistsortshortnamedesc', 'theme_boost_union'),
            self::LISTSORT_COURSEID_ASC =>
                get_string('smartmenusmenuitemlistsortcourseidasc', 'theme_boost_union'),
            self::LISTSORT_COURSEID_DESC =>
                get_string('smartmenusmenuitemlistsortcourseiddesc', 'theme_boost_union'),
            self::LISTSORT_COURSEIDNUMBER_ASC =>
                get_string('smartmenusmenuitemlistsortcourseidnumberasc', 'theme_boost_union'),
            self::LISTSORT_COURSEIDNUMBER_DESC =>
                get_string('smartmenusmenuitemlistsortcourseidnumberdesc', 'theme_boost_union'),
        ];
    }

    /**
     * Return the options for the displayfield setting.
     *
     * @return array
     * @throws \coding_exception
     */
    public static function get_displayfield_options(): array {
        return [
            self::FIELD_FULLNAME => get_string('smartmenusmenuitemdisplayfieldcoursefullname', 'theme_boost_union'),
            self::FIELD_SHORTNAME => get_string('smartmenusmenuitemdisplayfieldcourseshortname', 'theme_boost_union'),
            self::FIELD_CUSTOMFIELD => get_string('smartmenusmenuitemdisplayfieldcustomfield', 'theme_boost_union'),
            self::FIELD_FULLNAME_SHORTNAME => get_string('smartmenusmenuitemdisplayfieldfullnameshortname', 'theme_boost_union'),
            self::FIELD_SHORTNAME_FULLNAME => get_string('smartmenusmenuitemdisplayfieldshortnamefullname', 'theme_boost_union'),
            self::FIELD_FULLNAME_CUSTOMFIELD =>
                    get_string('smartmenusmenuitemdisplayfieldfullnamecustomfield', 'theme_boost_union'),
            self::FIELD_SHORTNAME_CUSTOMFIELD =>
                    get_string('smartmenusmenuitemdisplayfieldshortnamecustomfield', 'theme_boost_union'),
        ];
    }

    /**
     * Return the options for the second line setting.
     *
     * @return array
     * @throws \coding_exception
     */
    public static function get_displayfieldsecond_options(): array {
        return [
            self::FIELD_NONE => get_string('smartmenusmenuitemdisplayfieldsecondnone', 'theme_boost_union'),
            self::FIELD_FULLNAME => get_string('smartmenusmenuitemdisplayfieldcoursefullname', 'theme_boost_union'),
            self::FIELD_SHORTNAME => get_string('smartmenusmenuitemdisplayfieldcourseshortname', 'theme_boost_union'),
            self::FIELD_CUSTOMFIELD => get_string('smartmenusmenuitemdisplayfieldcustomfield', 'theme_boost_union'),
        ];
    }

    /**
     * Get the available course custom fields as options for the second line selector.
     *
     * @return array The options array with id => name.
     */
    public static function get_customfield_options(): array {
        $options = [0 => get_string('choosedots')];
        $handler = \core_customfield\handler::get_handler('core_course', 'course');
        foreach ($handler->get_fields() as $field) {
            $options[$field->get('id')] = $field->get('name');
        }
        return $options;
    }

    /**
     * Return the options for the mode setting.
     *
     * @return array
     * @throws \coding_exception
     */
    public static function get_mode_options(): array {
        return [
            self::MODE_INLINE => get_string('smartmenusmodeinline', 'theme_boost_union'),
            self::MODE_SUBMENU => get_string('smartmenusmodesubmenu', 'theme_boost_union'),
        ];
    }

    /**
     * Return the options for the hidden courses sorting setting.
     *
     * @return array
     */
    public static function get_hiddencoursesorting_options() {
        return [
            self::HIDDENCOURSESORT_TOGETHER => get_string('smartmenusmenuitemhiddencoursesortingtogether', 'theme_boost_union'),
            self::HIDDENCOURSESORT_END => get_string('smartmenusmenuitemhiddencoursesortingend', 'theme_boost_union'),
        ];
    }

    /**
     * Insert or update the menu instance to DB. Convert the multiple options select elements to json.
     * setup menu path after insert/update.
     *
     * Update the other items order when the current item order is updated.
     * Increase the sortorder to next for all items
     *
     *
     * @param stdclass $formdata
     * @param bool $processproviders Whether the data comes from the smart menu item edit form and the location and
     *                               presentation providers of the menu have to process their form elements.
     *                               Otherwise, the provider data is taken as it is from $formdata->locationdata and
     *                               $formdata->presentationdata (if given).
     * @return int The ID of the menu item.
     */
    public static function manage_instance($formdata, bool $processproviders = false) {
        global $DB;

        $record = $formdata;

        foreach (smartmenu::PROVIDERDATA_FIELDS as $datafield) {
            if (!property_exists($formdata, $datafield)) {
                continue;
            }

            // If the data does not come from the smart menu item edit form (e.g. when an item is duplicated), the provider
            // data is given directly as decoded array and is encoded here for storing it.
            // If it is not given at all, the provider data which is stored for an existing item is not touched.
            if (!$processproviders) {
                $record->{$datafield} = json_encode((object) smartmenu::decode_providerdata($formdata->{$datafield}));

                // Otherwise, the provider data is built from the form elements of the providers below.
                // The form does not submit the provider data fields themselves, but remove them to be sure that
                // they are never written unencoded.
            } else {
                unset($record->{$datafield});
            }
        }

        // Do not persist mailto-only fields for other menu item types.
        // While the values should be stored as null by default for other types as well,
        // this is a measure to ensure that no mailto values are stored for other types in any case..
        if ($record->type != self::TYPEMAILTO && $record->type != self::TYPEMAILTOWITHPLACEHOLDERS) {
            $record->email = null;
            $record->email_cc = null;
            $record->email_bcc = null;
            $record->email_subject = null;
            $record->email_body = null;
        }

        // Convert the multiple valueable item types to JSON.
        $record->category = json_encode($formdata->category);
        $record->enrolmentrole = json_encode($formdata->enrolmentrole);
        $record->completionstatus = json_encode($formdata->completionstatus);
        $record->daterange = json_encode($formdata->daterange);
        $record->starredcourses = ($formdata->starredcourses) ?? self::STARREDCOURSES_ALL;

        $coursehandler = \core_course\customfield\course_handler::create();
        $customfields = [];
        foreach ($coursehandler->get_fields() as $field) {
            $shortname = $field->get('shortname');
            $customfields[$shortname] = $record->{'customfield_' . $shortname} ?? '';
        }
        $record->customfields = json_encode($customfields);

        // Update the multiple values to JSON format.
        $record->roles = json_encode($formdata->roles);
        $record->cohorts = json_encode($formdata->cohorts);
        $record->languages = json_encode($formdata->languages);

        // Enable the responsive viewports.
        $record->desktop = ($record->desktop) ?? 0;
        $record->tablet = ($record->tablet) ?? 0;
        $record->mobile = ($record->mobile) ?? 0;

        $transaction = $DB->start_delegated_transaction();

        // Cache for menus.
        $menucache = cache::make('theme_boost_union', 'smartmenus');
        // Cache for menu items.
        $cache = cache::make('theme_boost_union', 'smartmenu_items');

        if (isset($formdata->id) && $oldrecord = $DB->get_record('theme_boost_union_menuitems', ['id' => $formdata->id])) {
            $itemid = $formdata->id;

            $DB->update_record('theme_boost_union_menuitems', $record);

            // Increase or decrease the order of items between previous and current order of this item.
            if ($oldrecord->sortorder != $record->sortorder) {
                $operation = ($oldrecord->sortorder < $record->sortorder)
                    ? 'SET sortorder=sortorder-1 WHERE (sortorder between :oldorder AND :neworder)'
                    : 'SET sortorder=sortorder+1 WHERE (sortorder between :neworder AND :oldorder)';

                $decrease = "UPDATE {theme_boost_union_menuitems} $operation AND id != :item AND menu=:menuid";
                // Used the execute method, couldn't found any defined function to update records using sql.
                $DB->execute($decrease, [
                    'oldorder' => $oldrecord->sortorder,
                    'neworder' => $record->sortorder,
                    'item' => $formdata->id,
                    'menuid' => $formdata->menu,
                ]);
            }

            // Reset the fontawesome mapping cache if an icon was newly set or changed.
            if (!empty($record->menuicon) && $oldrecord->menuicon != $record->menuicon) {
                \theme_boost_union\util\icons::reset_fontawesome_icon_map();
            }

            // Delete the cached data of its menu. Menu will recreate with this item.
            $menucache->delete_menu($formdata->menu);
            smartmenu::invalidate_shared_cache($menucache);
            // Purge the current item cache for all users.
            $cache->delete_menu($formdata->id);

            // Show the edited success notification.
            \core\notification::success(get_string('smartmenusmenuitemeditsuccess', 'theme_boost_union'));
        } else {
            $record->sortorder = $record->sortorder ?: 1;
            $itemid = $DB->insert_record('theme_boost_union_menuitems', $record);
            // Setup the order for item.
            $sql = "UPDATE {theme_boost_union_menuitems}
                SET sortorder = sortorder + 1
                WHERE sortorder >= :sortorder AND id != :item AND menu=:menuid";

            $DB->execute($sql, ['sortorder' => $record->sortorder, 'item' => $itemid, 'menuid' => $record->menu]);
            // Show the menu item inserted success notification.
            \core\notification::success(get_string('smartmenusmenuitemcreatesuccess', 'theme_boost_union'));

            // Reset the fontawesome mapping cache if an icon was set.
            if (!empty($record->menuicon)) {
                \theme_boost_union\util\icons::reset_fontawesome_icon_map();
            }

            // Delete the cached data of its menu. Menu will recreate with this item.
            $menucache->delete_menu($formdata->menu);
            smartmenu::invalidate_shared_cache($menucache);
        }

        // Let the providers which are used by the menu of the item process their form elements and store their settings.
        // The settings of providers which are not used by the menu (anymore) are kept.
        if ($processproviders) {
            // Get the menu of the item to know which providers are used.
            $menu = smartmenu::get_menu($formdata->menu);

            // Get the provider data which is currently stored for the item.
            $stored = $DB->get_record(
                'theme_boost_union_menuitems',
                ['id' => $itemid],
                'id, ' . implode(', ', smartmenu::PROVIDERDATA_FIELDS),
                MUST_EXIST
            );

            // Decode the stored provider data of both data fields.
            $providerdata = [];
            foreach (smartmenu::PROVIDERDATA_FIELDS as $datafield) {
                $providerdata[$datafield] = smartmenu::decode_providerdata($stored->{$datafield});
            }

            // Let each provider process its form elements and replace its part of the provider data with the result.
            foreach (provider_registry::get_menu_providers($menu) as $provider) {
                $providerdata[$provider->get_data_field()][$provider->get_key()] =
                    $provider->item_form_process_data($formdata, (int) $itemid, $menu);
            }

            // Encode the provider data of both data fields again.
            foreach (smartmenu::PROVIDERDATA_FIELDS as $datafield) {
                $stored->{$datafield} = json_encode((object) $providerdata[$datafield]);
            }

            // Store the provider data of the item.
            $DB->update_record('theme_boost_union_menuitems', $stored);
        }

        $transaction->allow_commit();

        return $itemid;
    }

    /**
     * Add the stored settings of the providers to a menu item record for editing it with the smart menu item edit form.
     *
     * The settings are stored per provider in the locationdata and presentationdata fields of the menu item
     * (e.g. {"card": {"imagealt": "..."}}), whereas the form expects one value per form element
     * (e.g. prescard_imagealt). This function converts the former to the latter.
     * It is the counterpart of the processing of the provider form elements in manage_instance().
     *
     * In contrast to smartmenu::add_provider_form_data(), only the settings of the providers which are used by the menu
     * of the item are added, as the presentation and the locations cannot be changed in the item form.
     *
     * @param \stdClass $menu The menu record of the item as returned by smartmenu::get_menu().
     * @param \stdClass|null $record The menu item record as returned by get_item() or null if a new item is created.
     * @return \stdClass The data for the form.
     */
    public static function add_provider_form_data(\stdClass $menu, ?\stdClass $record = null): \stdClass {
        // If a new item is created, start with an empty item record.
        // The providers are called nevertheless as they may have to prepare form elements of new items as well
        // (e.g. the draft area of a file manager).
        $record = $record ?? (object) ['id' => 0, 'menu' => $menu->id];

        // Iterate over the presentation provider and the location providers of the menu.
        foreach (provider_registry::get_menu_providers($menu) as $provider) {
            // Let the provider prepare its stored settings for the form.
            // It gets its own part of the provider data and returns the values keyed by its (prefixed) element names.
            $providerformdata = $provider->item_form_prepare_data($record, $menu, $provider->get_data($record));

            // Add the values to the record which is passed to the form.
            foreach ($providerformdata as $name => $value) {
                $record->{$name} = $value;
            }
        }

        return $record;
    }

    /**
     * Get a list of all icons which are currently set in the menu items.
     *
     * @return array An array of icon names.
     */
    public static function get_all_fa_icons() {
        global $DB;

        // Check if the menuitems table exists before trying to query it.
        // This prevents errors during upgrades from versions where this table does not exist yet.
        if (!smartmenu::tables_exist()) {
            // If table doesn't exist, return empty array.
            return [];
        }

        // Define the query to search for icons in the menu items table.
        $sql = "SELECT DISTINCT menuicon
                FROM {theme_boost_union_menuitems}
                WHERE menuicon IS NOT NULL AND menuicon != '0'";

        // Get the icons from the database.
        $icons = $DB->get_fieldset_sql($sql);

        // Drop non-FA icons.
        $icons = array_filter($icons, function ($icon) {
            // Check if the icon is a Font Awesome icon.
            return (strpos($icon, 'theme_boost_union:fa-') === 0);
        });

        // Return.
        return $icons;
    }
}
