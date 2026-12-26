Upgrading this plugin
=====================

This is an internal documentation for plugin developers with some notes what has to be considered when updating this plugin to a new Moodle major version.

General
-------

* Generally, this is a theme which adds a larger set of additional functionality and configurability to Boost from Moodle core.
* Due to the nature of themes and due to the amount of settings, the upgrading effort is high.


Upstream changes
----------------

* This theme is built on top of theme_boost from Moodle core. It inherits the codebase from theme_boost and overwrites and extends several behaviours and functions. Doing this, code duplication couldn't be avoided. If there are any upstream changes in theme_boost, you should check if they should be adopted to this theme as well.
* In addition to that, you should check any upstream changes which happen in /lib/templates, /lib/classes/output/core_renderer.php and /lib/classes/output/renderer_base.php as some of these templates and renderers are overwritten in this theme as well.
* In addition to that, you should check any occurences of 'copied and modified' in Boost Union as these comments might indicate additional places where you have to check upstream changes.
* In addition to that, you should check if any additions to \theme_boost_union\util\scss::get_scss_to_mark_external_links() should be made. This might be particularly necessary if any new links have been added to the footer questionmark icon in Moodle core (have a look at footer.mustache) or if any links have been added which have a hardcoded external-link icon (check for new occurrences of "i/externallink" in the Moodle codebase).
* In addition to that, you should check any upstream changes in /lib/js/esm/src/nav/Nav.tsx. The smart menus in the primary navigation and the menu bar are rendered by the theme_boost_union/nav/Nav React component in js/esm/src/nav/Nav.tsx which is a 'copied and modified' version of this core component. The unmodified core version is kept in js/esm/src/nav/Nav.tsx.upstream next to it to ease the comparison. After changing the component, rebuild it with 'npx grunt esm' from within the plugin directory and commit the files in js/esm/build as well. The React data export in classes/output/navigation/primary.php extends the export of /lib/classes/navigation/output/primary.php and should be checked against upstream changes there, too.
* In addition to that, you should check any upstream changes in /lib/amd/src/usermenu.js. The user menu is initialized by the theme_boost_union/usermenu AMD module in amd/src/usermenu.js which is a 'copied and modified' version of this core module to support the keyboard navigation through the submenus with more than one level which are added by the smart menus. The unmodified core version is kept in amd/src/usermenu.js.upstream next to it to ease the comparison. After changing the module, rebuild it with 'npx grunt amd' from within the plugin directory.
* In addition to that, you should check any upstream changes in the '.primary-navigation .navigation.primarynav-navbar' block in /theme/boost/scss/moodle/primarynavigation.scss. The block which styles the React mount point of the smart menu menu bar in scss/boost_union/post.scss (search for 'exact copy') is an exact copy of this core block with just the selector adapted and has to be kept in sync.
* In addition to that, you should check any upstream changes in the styling of the user menu submenus in /theme/boost/scss/moodle/navbar.scss ('.carousel-navigation-link', '.dropdown-item.carousel-navigation-link::after' and '.submenu .header'). The third level of the smart menus in the primary navigation and the menu bar is styled with a copy of these rules in scss/boost_union/post.scss (search for 'copied from Moodle core's styling of the submenus in the user menu') to make it look like the submenus in the user menu, and this copy has to be kept in sync.
* In addition to that, you should check any upstream changes in the positioning of the drawers and the drawer toggle buttons in /theme/boost/scss/moodle/drawer.scss and /theme/boost/scss/moodle/layout.scss. The 'Page layout with menu bar shown' section in scss/boost_union/post.scss mirrors these rules (including the $drawer-anchored-* variables) and adds the smart menu menu bar height to them. It has to be kept in sync.
* In addition to that, you should check if Moodle core has added, changed or removed any elements which are positioned or sized relative to the navbar. As the smart menu menu bar moves the navbar down, the 'Page layout with menu bar shown' section in scss/boost_union/post.scss adds the menu bar height to these elements. The Behat feature theme_boost_union_smartmenusettings_menus_uiimpact.feature verifies most of these positions. Check these places:
  * Usages of '$navbar-height' in /theme/boost/scss/moodle and of 'navbar-height' in the plugins' styles.
  * Sticky or fixed elements with a hardcoded top offset (like in /mod/book/styles.css).
  * JavaScript which reads the height of 'nav.navbar.fixed-top' (like /lib/amd/src/local/reactive/overlay.js), as it gets the menu bar instead of the navbar.
  * Media query for very small screens in /theme/boost/scss/moodle/core.scss (search for 'max-height: 320px'): The navbar is not fixed there, thus the menu bar height is reset with the same media query.
  * TinyMCE dialogs: They are shown above the navbar currently and need no offset.
  * Elements which Moodle core shows above the navbar by z-index (like the skip links in /theme/boost/scss/moodle/core.scss): They have to stay above the menu bar as well.
  * Layouts without menu bar (columns1, secure, embedded, maintenance, login): Check if they still do not show it.
  * Not covered by Behat, check manually: Heading row of the grader report, notification popover on screens up to 480px, file drop hint on a scrolled course section.
* In addition to that, you should keep in mind that the smart menu locations and presentation types are realized as providers (see docs/developer-guide-smartmenuproviders.md) and that other plugins build on this provider API. If you have to change the classes in classes/smartmenu/, the hook in classes/hook/smartmenu/, the helper functions for the location providers in classes/output/navigation/primary.php, the smart menu template slots or the contenthtml handling in js/esm/src/nav/Nav.tsx and in the templates in a way which is not compatible with these plugins, raise API_VERSION in \theme_boost_union\smartmenu\provider (please note that all providers of other plugins are ignored from then on until they have been adapted and declare the new API version), document the change in docs/developer-guide-smartmenuproviders.md and in CHANGES.md and check the known provider plugins. The provider specific SCSS of the built-in locations is located in scss/boost_union/smartmenus/ and is added after scss/boost_union/post.scss.
* In addition to that, you should check any upstream changes in the dark color mode of Boost core in /theme/boost/scss/moodle/dark.scss, in /theme/boost/scss/moodle/colour-mode.scss and in the activity icon section of /theme/boost/scss/moodle/icons.scss. To apply the dark mode colors which are configured in Boost Union, the 'Settings: Brand colors and Bootstrap colors (dark mode)' section, the sections of the particular settings which follow it ('Setting: Brand color (dark mode)', 'Setting: Link color (dark mode)', 'Setting: Bootstrap colors (dark mode)' and 'Setting: Button brand color (dark mode)') and the 'Setting: Activity icon colors (dark mode)' section in scss/boost_union/post.scss as well as \theme_boost_union\util\scss::get_scss_for_activity_icon_purpose() repeat the treatment which Boost core applies to the light mode colors there (the custom properties which are re-pointed, the dark-readable(), shade-color() and tint-color() calls and their percentages and thresholds). If Boost core derives another custom property from a brand color or a Bootstrap color or changes the treatment, this has to be adopted, otherwise this property will still be derived from the light mode color. The same applies to the --bs-*-bg-subtle and --bs-*-border-subtle custom properties which Bootstrap derives from the light mode colors in /lib/bundles/bootstrap/scss/_variables-dark.scss and which Boost Union re-points as well. Please note that Boost Union deliberately differs from Boost core in two points which have to be kept: The configured dark mode colors are not passed through dark-readable() for texts and links (but only for the link hover color, the focus ring and the primary interactive borders). And the fills (the --bs-<name> and --bs-<name>-rgb custom properties and the primary buttons) are not re-pointed to the configured dark mode colors at all, they keep the light mode colors just like in Boost core (apart from the dedicated dark mode color for primary buttons). As soon as MDL-91078 has landed in Moodle core, this copy of the treatment should be replaced by the solution from Moodle core and this item can be removed.
* In addition to that, you should check any upstream changes in the dark mode treatment of the calendar in /theme/boost/scss/moodle/calendar.scss. Boost Union does not provide dark mode variants for the calendar color settings, as Boost core uses the calendar event type colors as they are in dark mode and just keeps the text on them dark. The dark mode support notifications of the calendar color settings (see the 'calendareventcolormainsetting_darkmode', 'calendareventcolorbordersetting_darkmode' and 'calendariconscolorsetting_darkmode' strings) describe exactly this behaviour. If Boost core starts to adapt the calendar colors in dark mode (for example by darkening the event type colors or by changing the text color on them), these notifications have to be adapted and it should be reconsidered if dark mode variants for the calendar color settings are needed (see #1570).
* In addition to that, you should check if Bootstrap still ships the .navbar-dark class and the --bs-navbar-* custom properties. The navbar color setting relies on them (see the 'Setting: Navbar color' section in scss/boost_union/post.scss and layout/includes/navbar.php). Bootstrap has announced to remove the .navbar-dark class in Bootstrap 6. If this happens, Boost Union has to set the --bs-navbar-* custom properties for the light font color scheme itself.


Automated tests
---------------

* The theme has a good coverage with Behat tests which test most of the theme's user stories.


Manual tests
------------

* There aren't any manual tests needed to upgrade this plugin.
* However, if you look at the Behat feature file, you will see that there are some scenarios still commented out. If you have time, you should test them manually or write a Behat test for it.


Visual checks
-------------

* As this is a theme, you should have a close look at all functionalities of the theme and all major Moodle GUI pages to make sure that everything is displayed nicely and correctly.
* Within the SCSS snippets feature, several snippets are shipped as built-in snippets and are provided as well in the Boost Union SCSS repository. These snippets should be checked and updated if necessary and, in any case, the tested version should be raised in each snippet.
