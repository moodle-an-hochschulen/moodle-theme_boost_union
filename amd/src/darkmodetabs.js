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
 * Theme Boost Union - JS code to merge a light mode setting and its dark mode counterpart into dark mode tabs.
 *
 * A dark mode setting is detected by the suffix of its name (<name>darkmode). If there is a setting <name> on the
 * same page as well, both settings are merged into the row of the light mode setting and are shown in two tabs there.
 * The settings are moved (and not cloned) into the tab panes, so the form fields keep their names, IDs and event
 * listeners and are submitted as before.
 *
 * This works on the admin settings pages as well as in Moodle forms (like the flavour edit form).
 *
 * @module     theme_boost_union/darkmodetabs
 * @copyright  2026 Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';
import Pending from 'core/pending';
import {Tab} from 'bootstrap';
import Templates from 'core/templates';
import {getStrings} from 'core/str';

/**
 * The suffix which identifies the name of a dark mode setting.
 *
 * @type {string}
 */
const SUFFIX = 'darkmode';

/**
 * The types of forms which are supported.
 *
 * Each form type defines:
 * - rowClass: The CSS class of a setting row. This is the element which is hidden by the hide_if mechanism of Moodle
 *   core as well, that's why the items within the tab panes get this class too.
 * - rowPrefix: The prefix of the ID of a setting row.
 * - setting: The selector of the element within a row which holds the setting.
 * - contentClass: The CSS classes which the setting element needs to lay out its content.
 * - error: The selector of a validation error within a setting.
 * - mergeLabels: The function which merges the labels of both rows (optional). Without it, only the label of the light
 *   mode setting is shown, regardless of the active tab.
 * - mergeFollowers: The function which merges the rows which directly follow and belong to both rows (optional).
 *
 * @type {object[]}
 */
const FORMTYPES = [
    // The admin settings pages.
    {
        rowClass: 'form-item',
        rowPrefix: 'admin-',
        setting: ':scope > .form-setting',
        contentClass: '',
        error: '.error',
        mergeLabels: (rows) => {
            // Show the short name of the dark mode setting below the short name of the light mode setting.
            const lightShortname = rows.light.querySelector(SELECTORS.SHORTNAME);
            const darkShortname = rows.dark.querySelector(SELECTORS.SHORTNAME);
            if (lightShortname && darkShortname) {
                lightShortname.after(darkShortname);
            }

            // The label of a setting might hold alerts (which tell that the setting is forced in config.php, for
            // example). Show them below the short name of the setting which they belong to. Otherwise, the alerts of
            // the dark mode setting would be hidden together with its row and the alerts of the light mode setting
            // could not be told apart from them.
            const shortnames = {light: lightShortname, dark: darkShortname};
            Object.keys(rows).forEach((mode) => {
                if (!shortnames[mode]) {
                    return;
                }
                const alerts = rows[mode].querySelectorAll(SELECTORS.ADMINLABELALERT);
                alerts.forEach((alert) => alert.classList.add('mt-1'));
                shortnames[mode].after(...alerts);
            });
        },
    },
    // The Moodle forms.
    {
        rowClass: 'fitem',
        rowPrefix: 'fitem_',
        setting: ':scope > .felement',
        contentClass: 'd-flex flex-wrap align-items-start',
        error: '.is-invalid',
        mergeFollowers: (rows, items) => {
            // In a Moodle form, a setting might be directly followed by a static element without a label (which holds
            // a recommendation notification, for example). Move its content below the setting within the tab pane.
            Object.keys(rows).forEach((mode) => {
                const follower = rows[mode].nextElementSibling;
                if (!follower || !follower.matches(SELECTORS.FORMFOLLOWER)) {
                    return;
                }
                const content = follower.querySelector(SELECTORS.FORMSTATIC);
                if (!content || Object.values(rows).includes(follower)) {
                    return;
                }
                items[mode].append(content);
                follower.classList.add('d-none');
            });
        },
    },
];

const SELECTORS = {
    SHORTNAME: '.form-shortname',
    ADMINLABELALERT: ':scope > .form-label .alert',
    FORMFOLLOWER: '.fitem.femptylabel',
    FORMSTATIC: '[data-fieldtype="static"] > .form-control-static',
    ITEM: '[data-region="darkmodeitem"]',
    CONTENT: '[data-region="darkmodecontent"]',
    SETINDICATOR: '[data-region="darkmodeset"]',
    SETINDICATORICON: '[data-region="darkmodeset-icon"]',
    SETINDICATORCOLOR: '[data-region="darkmodeset-color"]',
    SETINDICATORINVALID: '[data-region="darkmodeset-invalid"]',
    COLOURPICKER: '.admin_colourpicker',
    TEXTFIELDS: 'input[type="text"], textarea',
    FILEMANAGER: '.filemanager',
    FILEMANAGERWITHFILES: '.filemanager.fm-loaded:not(.fm-noitems)',
    FILEMANAGERUPDATING: '.filemanager.fm-updating',
};

/**
 * Check if the setting within the given item has a value.
 *
 * @param {HTMLElement} item The item which holds the setting.
 * @returns {boolean}
 */
const hasValue = (item) => {
    // Check the text fields (which covers the color pickers as well).
    const hasText = Array.from(item.querySelectorAll(SELECTORS.TEXTFIELDS)).some((field) => field.value.trim() !== '');

    // Check the file managers. They fetch their files asynchronously and flag themselves as soon as they are loaded.
    const hasFiles = item.querySelector(SELECTORS.FILEMANAGERWITHFILES) !== null;

    return hasText || hasFiles;
};

/**
 * Get the color which is set in the setting within the given item.
 *
 * @param {HTMLElement} item The item which holds the setting.
 * @returns {string|boolean|null} The color, false if the setting holds a value which is not a valid color
 *                                or null if the setting is not a color picker or does not hold a value at all.
 */
const getColor = (item) => {
    // If the setting is not a color picker, there is no color.
    if (item.querySelector(SELECTORS.COLOURPICKER) === null) {
        return null;
    }

    // Get the value of the text field of the color picker.
    const field = item.querySelector(SELECTORS.TEXTFIELDS);
    const value = field ? field.value.trim() : '';
    if (value === '') {
        return null;
    }

    // Only return the value if the browser is able to show it as color.
    return CSS.supports('color', value) ? value : false;
};

/**
 * Check if the given item has been hidden (by the hide_if mechanism of Moodle core).
 *
 * @param {HTMLElement} item The item which holds the setting.
 * @returns {boolean}
 */
const isHidden = (item) => item.style.display === 'none';

/**
 * Merge a light mode setting and its dark mode counterpart into dark mode tabs.
 *
 * @param {object} formType The type of the form which the rows are part of.
 * @param {HTMLElement} lightRow The row of the light mode setting.
 * @param {HTMLElement} darkRow The row of the dark mode setting.
 * @param {object} labels The labels of the tabs, indexed by mode, and the titles of the indicators which flag that a setting
 *                        has a value or an invalid value (in the 'set' and 'invalid' properties, indexed by mode as well).
 * @param {string} targetHash The anchor of the URL which the page was loaded with.
 * @returns {Promise}
 */
const mergeRows = async(formType, lightRow, darkRow, labels, targetHash) => {
    const rows = {light: lightRow, dark: darkRow};
    const settings = {
        light: lightRow.querySelector(formType.setting),
        dark: darkRow.querySelector(formType.setting),
    };
    if (!settings.light || !settings.dark) {
        return;
    }
    const modes = Object.keys(settings);
    const id = lightRow.id + '-darkmodetabs';

    // Render the tabs and the empty tab panes.
    const {html, js} = await Templates.renderForPromise('theme_boost_union/settingdarkmodetabs', {
        id: id,
        itemclass: formType.rowClass,
        contentclass: formType.contentClass,
        modes: modes.map((mode) => ({
            mode: mode,
            label: labels[mode],
            settitle: labels.set[mode],
            invalidtitle: labels.invalid[mode],
            active: mode === 'light',
        })),
    });

    // Take the content out of both settings, add the tabs to the light mode row and move the content into the tab panes.
    // The content is moved and not cloned, so that the form fields are submitted as before.
    const contents = {};
    modes.forEach((mode) => {
        contents[mode] = document.createDocumentFragment();
        contents[mode].append(...settings[mode].childNodes);
    });
    Templates.appendNodeContents(settings.light, html, js);
    const tabs = {};
    const items = {};
    modes.forEach((mode) => {
        tabs[mode] = document.getElementById(id + '-' + mode + '-tab');
        items[mode] = document.getElementById(id + '-' + mode).querySelector(SELECTORS.ITEM);
        const content = items[mode].querySelector(SELECTORS.CONTENT);
        // The setting might have got inline styles for laying out its content (like the color picker in Moodle forms).
        content.style.cssText = settings[mode].style.cssText;
        content.append(contents[mode]);
    });

    // Merge the labels of both rows and the rows which follow and belong to them.
    if (formType.mergeLabels) {
        formType.mergeLabels(rows);
    }
    if (formType.mergeFollowers) {
        formType.mergeFollowers(rows, items);
    }

    // The hide_if mechanism of Moodle core hides the closest row of a setting. If it has hidden one of the rows
    // before the rows were merged, hand this state over to the item of the setting. From now on, the mechanism will
    // find the item as closest row itself.
    modes.forEach((mode) => {
        if (isHidden(rows[mode])) {
            items[mode].style.display = 'none';
            rows[mode].style.display = '';
        }
    });

    // Hide the (now empty) dark mode row. It is kept in the DOM as anchors might refer to it.
    darkRow.classList.add('d-none');

    // Flag each tab if its setting has a value, as this is not visible at first sight for the tab which is not active.
    // A setting with a color picker is flagged with the color itself (or with another icon if its value is not a valid
    // color), all other settings are flagged with an icon.
    const updateSetIndicator = (mode) => {
        // A file manager which is just refreshing its files does not tell if it has files. Wait until it is done.
        if (items[mode].querySelector(SELECTORS.FILEMANAGERUPDATING) !== null) {
            return;
        }
        const indicator = tabs[mode].querySelector(SELECTORS.SETINDICATOR);
        const color = getColor(items[mode]);
        const hasColor = (typeof color === 'string');
        indicator.classList.toggle('d-none', !hasValue(items[mode]));
        indicator.querySelector(SELECTORS.SETINDICATORICON).classList.toggle('d-none', color !== null);
        indicator.querySelector(SELECTORS.SETINDICATORCOLOR).classList.toggle('d-none', !hasColor);
        indicator.querySelector(SELECTORS.SETINDICATORCOLOR).style.backgroundColor = hasColor ? color : '';
        indicator.querySelector(SELECTORS.SETINDICATORINVALID).classList.toggle('d-none', color !== false);
    };
    modes.forEach((mode) => {
        // Follow the changes which the admin makes on the page.
        items[mode].addEventListener('input', () => updateSetIndicator(mode));
        items[mode].addEventListener('change', () => updateSetIndicator(mode));
        // A file manager does not fire any event when a file is added or removed, but it changes its CSS classes.
        items[mode].querySelectorAll(SELECTORS.FILEMANAGER).forEach((filemanager) => {
            new MutationObserver(() => updateSetIndicator(mode))
                .observe(filemanager, {attributes: true, attributeFilter: ['class']});
        });
        // A color picker does not fire any event when a color is picked with the mouse, but it changes the background
        // color of its box which shows the current color. This box is added by JavaScript as well, thus the whole
        // color picker is observed.
        items[mode].querySelectorAll(SELECTORS.COLOURPICKER).forEach((colourpicker) => {
            new MutationObserver(() => updateSetIndicator(mode))
                .observe(colourpicker, {attributes: true, attributeFilter: ['style'], childList: true, subtree: true});
        });
        updateSetIndicator(mode);
    });

    // Follow the hide_if mechanism of Moodle core: Hide the tab of a hidden setting, switch to the other tab if
    // necessary and hide the whole row if both settings are hidden.
    const updateVisibility = () => {
        const visibleModes = modes.filter((mode) => !isHidden(items[mode]));
        modes.forEach((mode) => {
            tabs[mode].parentNode.classList.toggle('d-none', !visibleModes.includes(mode));
            // Disable the hidden tab as well as the keyboard navigation of Bootstrap just skips disabled tabs,
            // but not hidden ones.
            tabs[mode].disabled = !visibleModes.includes(mode);
        });
        lightRow.classList.toggle('d-none', visibleModes.length === 0);
        const activeMode = modes.find((mode) => tabs[mode].classList.contains('active'));
        if (visibleModes.length > 0 && !visibleModes.includes(activeMode)) {
            Tab.getOrCreateInstance(tabs[visibleModes[0]]).show();
        }
    };
    modes.forEach((mode) => {
        new MutationObserver(updateVisibility).observe(items[mode], {attributes: true, attributeFilter: ['style']});
    });
    updateVisibility();

    // Show the dark mode tab right away if the admin has to look at it: If just the dark mode setting has a validation
    // error or if the URL points to the dark mode setting.
    const darkHasError = items.dark.querySelector(formType.error) !== null && items.light.querySelector(formType.error) === null;
    const darkIsTargeted = targetHash === '#' + darkRow.id;
    if ((darkHasError || darkIsTargeted) && !isHidden(items.dark)) {
        Tab.getOrCreateInstance(tabs.dark).show();
    }
    if (darkIsTargeted) {
        lightRow.scrollIntoView();
    }
};

/**
 * Initialise the dark mode tabs.
 */
export const init = async() => {
    // Remember the anchor of the URL right away. On the admin settings pages, it is replaced by the anchor of the active
    // admin tab as soon as the admin tabs are initialised, which might happen while the dark mode tabs are still built.
    const targetHash = window.location.hash;

    // Find all pairs of a dark mode setting and its light mode counterpart.
    const pairs = [];
    FORMTYPES.forEach((formType) => {
        const darkRows = '.' + formType.rowClass + '[id^="' + formType.rowPrefix + '"][id$="' + SUFFIX + '"]';
        document.querySelectorAll(darkRows).forEach((darkRow) => {
            // Skip the dark mode settings which have been merged already. This function might be called multiple times
            // on a page (for example on the admin search page where the admin settings tree is built more than once)
            // and merging a pair twice would nest the tabs into each other.
            if (darkRow.dataset.darkmodetabsmerged) {
                return;
            }
            const lightRow = document.getElementById(darkRow.id.slice(0, -SUFFIX.length));
            if (lightRow && lightRow.classList.contains(formType.rowClass)) {
                darkRow.dataset.darkmodetabsmerged = 'true';
                pairs.push([formType, lightRow, darkRow]);
            }
        });
    });
    if (pairs.length === 0) {
        return;
    }

    const pendingPromise = new Pending('theme_boost_union/darkmodetabs:init');
    try {
        const [light, dark, setLight, setDark, invalidLight, invalidDark] = await getStrings([
            {key: 'settingdarkmodetabslight', component: 'theme_boost_union'},
            {key: 'settingdarkmodetabsdark', component: 'theme_boost_union'},
            {key: 'settingdarkmodetabssetlight', component: 'theme_boost_union'},
            {key: 'settingdarkmodetabssetdark', component: 'theme_boost_union'},
            {key: 'settingdarkmodetabsinvalidlight', component: 'theme_boost_union'},
            {key: 'settingdarkmodetabsinvaliddark', component: 'theme_boost_union'},
        ]);
        const labels = {
            light,
            dark,
            set: {light: setLight, dark: setDark},
            invalid: {light: invalidLight, dark: invalidDark},
        };
        await Promise.all(pairs.map(([formType, lightRow, darkRow]) => mergeRows(formType, lightRow, darkRow, labels, targetHash)));
    } catch (error) {
        Notification.exception(error);
    }
    pendingPromise.resolve();
};
