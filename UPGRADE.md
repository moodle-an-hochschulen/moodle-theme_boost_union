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
* In addition to that, you should check if any additions to theme_boost_union_get_scss_to_mark_external_links() should be made. This might be particularly necessary if any new links have been added to the footer questionmark icon in Moodle core (have a look at footer.mustache) or if any links have been added which have a hardcoded external-link icon (check for new occurrences of "i/externallink" in the Moodle codebase).
* In addition to that, you should check if Moodle core has added, changed or removed any elements which are positioned or sized relative to the navbar. As the smart menu menu bar moves the navbar down, the 'Page layout with menu bar and bottom bar shown' section in scss/boost_union/post.scss adds the menu bar height to these elements (and keeps the drawers above the smart menu bottom bar on small screens). The Behat feature theme_boost_union_smartmenusettings_menus_uiimpact.feature verifies most of these positions. Check these places:
  * Usages of '$navbar-height' in /theme/boost/scss/moodle and of 'navbar-height' in the plugins' styles.
  * Positioning of the drawers and the drawer toggle buttons in /theme/boost/scss/moodle/drawer.scss and /theme/boost/scss/moodle/layout.scss.
  * Sticky or fixed elements with a hardcoded top offset (like in /mod/book/styles.css).
  * JavaScript which reads the height of 'nav.navbar.fixed-top' (like /lib/amd/src/local/reactive/overlay.js), as it gets the menu bar instead of the navbar.
  * Media query for very small screens in /theme/boost/scss/moodle/core.scss (search for 'max-height: 320px'): The navbar is not fixed there, thus the menu bar height is reset with the same media query.
  * TinyMCE dialogs: They are shown above the navbar currently and need no offset.
  * Elements which Moodle core shows above the navbar by z-index (like the skip links in /theme/boost/scss/moodle/core.scss and the fullscreen layout in /theme/boost/scss/moodle/layout.scss): They have to stay above the menu bar as well, also on small screens where the bottom bar raises the z-index of the navbar and the menu bar.
  * Elements which are fixed to the bottom of the viewport (like the sticky footer in /theme/boost/scss/moodle/sticky-footer.scss): They have to be shown above the bottom bar.
  * Layouts without menu bar (columns1, secure, embedded, maintenance, login): Check if they still do not show it.
  * Not covered by Behat, check manually: Heading row of the grader report, notification popover on screens up to 480px, file drop hint on a scrolled course section, sticky footer above the bottom bar on small screens (Moodle core does not enable the sticky footer in Behat runs).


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
