moodle-theme_boost_union
========================

[![Moodle Support](https://img.shields.io/badge/dynamic/regex?url=https%3A%2F%2Fraw.githubusercontent.com%2Fmoodle-an-hochschulen%2Fmoodle-theme_boost_union%2FMOODLE_503_STABLE%2Fversion.php&search=supported%5Cs%2A%3D%5Cs%2A%28%3F%3A%5C%5B%7Carray%5Cs%2A%5C%28%29%5Cs%2A%28%5Cd%290%3F%28%5Cd%2B%29&replace=%241.%242&label=Moodle&color=orange)](#requirements)
[![Moodle Plugin CI](https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/actions/workflows/moodle-plugin-ci.yml/badge.svg?branch=MOODLE_503_STABLE)](https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/actions?query=workflow%3A%22Moodle+Plugin+CI%22+branch%3AMOODLE_503_STABLE)
[![Moodle Marketplace](https://img.shields.io/badge/dynamic/regex?url=https%3A%2F%2Fmarketplace.moodle.com%2Fplugins%2Ftheme_boost_union&search=Installations%3A%5Cs%2A%28%5Cd%2B%29&replace=%241%20sites&label=Moodle%20Marketplace&color=orange)](https://marketplace.moodle.com/plugins/theme_boost_union)
[![CAMP](https://camp-registry.org/badge/theme_boost_union.svg)](https://camp-registry.org/plugin/theme_boost_union.html)
[![License GPL-3.0](https://img.shields.io/github/license/moodle-an-hochschulen/moodle-theme_boost_union?color=lightgrey)](https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/blob/main/COPYING.txt)
[![GitHub contributors](https://img.shields.io/github/contributors/moodle-an-hochschulen/moodle-theme_boost_union)](https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/graphs/contributors)

Theme Boost Union is an enhanced child theme of Boost which is intended, on the one hand, to make Boost simply more configurable and, on the other hand, to provide helpful additional features for the daily Moodle operation of admins, teachers and students.


Requirements
------------

This theme requires Moodle 5.3+


Motivation for this theme
-------------------------

The Boost theme in Moodle core is not really configurable, many things are hardcoded and can only be changed with tricks or with core hacks. This theme intends to provider simple settings for admins to let them configure important settings easily without thinking about the inner workings of the theme.

On the other hand, many Moodle installations share the same basic functional needs like the possibility to add an imprint page or a footnote. This theme intends to provide these basic features without needing to fiddle with other plugins.

One highlight is the main design principle of Boost Union: As soon as it is activated on a Moodle site, it does not change anything yet and simply behaves as Boost from Moodle core does. The admin can enable and configure only the theme features he needs and does not need to care about side effects from other, disabled theme features.

As a side note, it is quite easy to create a grandchild theme of Boost Union. See the 'Grandchild theme support' section below for details.


Installation
------------

Install the theme like any other theme to folder
/theme/boost_union

See http://docs.moodle.org/en/Installing_plugins for details on installing Moodle plugins


Usage & Settings
----------------

After installing the theme, it does not do anything to Moodle yet.

To configure the theme and its behaviour, please visit:
Site administration -> Appearance -> Boost Union.

There, you find multiple setting pages:

### Settings page "Look"

#### Tab "General settings"

In this tab there are the following settings:

##### Dark mode

Moodle core can show the site in a light and in a dark color mode and lets the users switch between them. Boost Union does not re-implement the dark mode setting. If you want to offer the dark mode to your users, please enable it directly in Boost. The current status of the dark mode is shown on this tab. Boost Union will inherit and support the dark mode and offers several dark mode settings on top to adapt the dark mode to your brand.

##### Theme presets

Theme presets can be used to dramatically alter the appearance of the theme. Boost Union does not re-implement the theme preset setting. If you want to use theme presets, please set them directly in Boost. Boost Union will inherit and use the configured preset.

#### Tab "SCSS"

In this tab there are the following settings:

##### Raw SCSS

###### Raw initial SCSS

This setting is already available in the Moodle core theme Boost. For more information how to use it, please have a look at the official Moodle documentation: http://docs.moodle.org/en/Boost_theme

###### Raw SCSS

This setting is already available in the Moodle core theme Boost. For more information how to use it, please have a look at the official Moodle documentation: http://docs.moodle.org/en/Boost_theme

##### External SCSS

In addition to the raw SCSS settings above, Boost Union can load SCSS from an external source. It is included before the SCSS code which is defined above which means that you can manage a centralized external SCSS codebase and can still amend it with local SCSS additions.

#### Tab "Page"

In this tab there are the following settings:

##### Page width

###### Course content max width

With this setting, you can override Moodle's course content width without manual SCSS modifications.

##### Drawer width

###### Course index drawer width

With this setting, you can override Moodle's course index drawer width without manual SCSS modifications.

###### Block drawer width

With this setting, you can override Moodle's block drawer width without manual SCSS modifications.

#### Tab "Site Branding"

In this tab there are the following settings:

##### Logos

###### Logo

Here, you can upload a full logo to be used as decoration. This image is especially used on the login page. This image can be quite high resolution because it will be scaled down for use.

###### Compact logo

Here, you can upload a compact version of the same logo as above, such as an emblem, shield or icon. This image is especially used in the navigation bar at the top of each Moodle page. The image should be clear even at small sizes.

##### Favicon

###### Favicon

Here, you can upload a custom image that the browser will show as the favicon of your Moodle website. If no custom favicon is uploaded, a standard Moodle favicon will be used.

##### General background images

###### Background image

This setting is already available in the Moodle core theme Boost. For more information how to use it, please have a look at the official Moodle documentation: http://docs.moodle.org/en/Boost_theme
Please note: This will not interfere with the setting "theme_boost_union | loginbackgroundimage" which means that the pictures uploaded here will be shown on all pages except the login page.

###### Background image position

With this setting, you control the positioning of the background image within the browser window. The first value is the horizontal position, the second value is the vertical position.

##### Brand colors

###### Primary brand color

This color is used for accent and highlighting purposes across the site and is also used as basis for calculating gradated brand colors. Furthermore, it is used for links and buttons unless you set distinct colors for links and buttons.

###### Use branded gray tones

With this setting, the Bootstrap gray tones used throughout the theme are derived from the primary brand color instead of neutral grays. This creates a subtle color harmony across all gray elements on the page.

##### Link colors

###### Link brand color

With this setting, you can set a dedicated brand color for links. If this setting is empty, Boost Union's primary brand color is used.

###### Button brand color

With this setting, you can define a dedicated brand color for primary buttons. If this setting is empty, Boost Union's primary brand color is used.

##### Bootstrap colors

With these settings, you can overwrite the Bootstrap colors which are used within the Moodle GUI.

##### Navbar

###### Maximal width of logo in navbar

If the logo for the navbar on the top left is too wide or has a special aspect ratio, you can limit the logo's maximum width. Use css definition to limit the max-width.

###### Maximal width of sitename in navbar

If you have a very long sitename and want to prevent it from breaking the navbar layout (especially the edit button widget) on medium-width screens, you can set the maximal width of the sitename in the navbar here. If the sitename exceeds this width, it will be truncated with an ellipsis (...). Use css definition to limit the max-width.

###### Navbar color

With this setting, you can change the navbar color from the default light navbar to a dark one or a colored one.

###### Navbar tint

With this setting, you can define the color of the colored navbar. This setting is only effective if the navbar color is set to one of the 'Colored navbar' options above.

#### Tab "Activity Branding"

In this tab there are the following settings:

##### Activity icon colors

With these settings, you can overwrite the activity icon colors which are used within courses.

##### Activity icon purposes

With these settings, you can override the activity icon background color which is defined by the activity's purpose (and which is a hardcoded plugin feature in each activity).

##### Activity icons

###### Custom icons for activities and resources

With this setting, you can modify the icons for activities and resources which are used by Moodle on the course pages and in the activity chooser. You can upload custom icons for all or only some activity modules installed in this Moodle instance.

#### Tab "Calendar Branding"

##### Calendar event types

With these settings, you can override the main colors and border colors of individual calendar entry types.

##### General calendar branding

With these settings, you can set additional colors for the calendar views.

#### Tab "Login page"

##### Login page arrangement

With these settings, you can control the way how the login container is presented and positioned within the login page.

##### Login page background images

With these settings, you can set a background image like you can already in the Moodle core theme Boost.
But in addition to that, you can set an arbitrary number of files as a background image for the login page. One of these images will be picked randomly and shown when the user visits the login page.
Furthermore, you can set the login page background image position and a text which is displayed alongside the login background images.

##### Login page branding

With these settings, you can influence the visual branding of the login page.

##### Login form layout

With these settings, you can choose how the login providers are displayed in the login form.

##### Login order

With these settings, you control the order of the login providers in the login form. The presented order will be defined from lowest to highest ordinal number, skipping all login providers and login form elements which are disabled in Boost Union.

##### Login providers

In these section, you control if and how particilar login providers are presented on the login page.

##### Side entrance login

With this setting, you can enable a side entrance local login page. It is enabled automatically if you disable the local login form (see above), but you can also enable is constantly to allow local users to bypass the main login page and login process which is particularly helpful in SSO setups. On the side entrance local login page, all of Moodle's login security measures apply as well, of course.

#### Tab "Dashboard / My courses"

##### Course overview block

###### Show course images

With this setting, you can control whether the course image is visible inside the course overview block or not. It is possible to choose a different setting for Card view, Summary view, and List view.

###### Show course completion progress

With this setting, you can control whether the course completion progress is visible inside the course overview block or not.

##### Course overview images

###### Course overview image source

With this setting, you control the source of the image which is shown in the course overview block, on the category index pages and on the course list on site home. The main source for this image is the course image which is uploaded in the particular course's settings. If this image is not available, you can choose if you want to show a generated geometric pattern or a fallback course overview image.

#### Tab "Category index / Site home"

##### Course listing

In this section, you can modify the look & feel of the course listing on the category index pages and on site home. As an alternative to the way how Moodle core presents them, you can present the course listing as course cards (similar to the course cards on the 'My courses' page) or course list  (similar to the course list on the 'My courses' page). And, of course, you can configure the look of the course cards or rows with multiple dependent settings.

##### Category listing

With this setting, you can modify the look & feel of the category listing on the category index pages and on site home. As an alternative to the way how Moodle core presents them, you can present the category listing as a refreshed list of boxes.

#### Tab "Course"

##### Course Header

###### Enable enhanced course header

When enabled, the course header (which is just the course title in Moodle core) is enhanced by additional elements like the course image (which can be uploaded in a course's course settings) and other course metadata, depending how you configure the course header in detail.

##### Breadcrumbs

###### Display the category breadcrumbs in the course header

By default, the course category breadcrumbs are not shown on course pages in the course header. With this setting, you can show the course category breadcrumbs in the course header above the course name.

##### Course index

###### Display activity icon in course index

When enabled, the corresponding activity type icon is displayed in front of the index row with the title of the activity. As soon as the icon is displayed at the start of the line, you will get a second setting to decide where to show the activity completion indication instead.

###### Position of activity completion indication.

Choose the position where the completion indication is displayed.

#### Tab "E-Mail branding"

In this tab, you find a feature which you can use to apply branding to all E-Mails which Moodle is sending out.

Please note: This is an advanced functionality which uses some workarounds to provide E-Mail branding options. Please follow the instructions closely.

#### Tab "Resources"

##### Additional resources

With this setting you can upload additional resources to the theme. The advantage of uploading files to this file area is that those files can be delivered without a check if the user is logged in. This is also why you should only add files that are uncritical and everyone should be allowed to access and don't need be protected with a valid login. As soon as you have uploaded at least one file to this filearea and have stored the settings, a list will appear underneath which will give you the URL which you can use to reference a particular file.

##### Custom fonts

With this setting you can upload custom fonts to the theme. The advantage of uploading fonts to this file area is that those fonts can be delivered without a check if the user is logged in and can be used as locally installed fonts everywhere on the site. As soon as you have uploaded at least one font to this filearea and have stored the settings, a list will appear underneath which will give you CSS code snippets which you can use as a boilerplate to reference particular fonts in your custom SCSS.

#### Tab "H5P"

##### Raw CSS for H5P

###### Raw CSS for H5P

Use this field to provide CSS code which will be applied to the presentation of H5P content by mod_h5p and mod_hvp. Please inspect the H5P content types to find the necessary CSS selectors.

##### Content width

###### H5P content bank max width

With this setting, you can override Moodle's H5P content bank width without manual SCSS modifications.

#### Tab "Mobile"

##### Mobile app

###### Additional CSS for Mobile app

With this setting, you can write custom CSS code to customise your mobile app interface. The CSS code will be only added to the Mobile app depiction of this Moodle instance and will not be shown in the webbrowser version.

##### Mobile appearance

###### Touch Icon Files for iOS

Within this setting, you can upload files which are used as homescreen icon as soon as the Moodle site is added to the iOS homescreen as bookmark.

### Settings page "Feel"

#### Tab "Navigation"

In this tab there are the following settings:

##### Primary navigation

###### Hide nodes in primary navigation

With this setting, you can hide one or multiple nodes from the primary navigation.

###### Alternative logo link URL

With this setting, you can set an alternative link URL which will be used as link on the logo in the navigation bar. You can use this setting to, for example, link to your organization's website instead of the Moodle frontpage to maintain a homogeneous navigation bar throughout all of your organization's systems.

##### User menu

###### Show full name in the user menu

With this setting, you can show the logged-in user's full name at the top of the user menu. This can be especially helpful for exam situations where teachers have to confirm that the user is logged in with his own account, but it might also be helpful for the user himself. In contrast to the Classic theme which shows the user's full name in the navbar near the avatar, this approach here does not claim any additional rare space in the navbar.

###### Add preferred language link to language menu

With this setting, you can add a 'Set preferred language' setting to the language menu within the user menu. Understandably, this setting is only processed if the language menu is enabled at all.

##### Navbar

###### Display "Log in" link as button

With this setting, you can have the "Log in" link in the top of the page shown as button. This can help your users to recognize the fact they they are not logged in already.

###### Show starred courses popover in the navbar

With this setting, you can show a popover menu with links to starred courses next to the messages and notifications menus.

###### Starred courses popover cog icon link target

With this setting, you can set the link target of the cog icon in the starred courses popover. By default, the cog icon links to the 'My courses' page. However, you can also link to the 'Dashboard' page, especially if you have disabled the 'My courses' page in the primary navigation.

##### Navigation

###### Back to top button

With this setting a back to top button will appear in the bottom right corner of the page as soon as the user scrolls down the page. A button like this existed already on Boost in Moodle Core until Moodle 3.11, but was removed in 4.0. With Boost Union, you can bring it back.

###### Scroll-spy

With this setting, upon toggling edit mode on and off, the scroll position at where the user was when performing the toggle is preserved.

###### Show navigation on policy overview page

By default, the policy overview page (provided by tool_policy) does not show a navigation menu or footer. With this setting, you can show the primary navigation and footer on that page.

#### Tab "Blocks"

In this tab there are the following settings:

##### General blocks

###### Unneeded blocks

This setting is already available in the Moodle core theme Boost. For more information how to use it, please have a look at the official Moodle documentation: http://docs.moodle.org/en/Boost_theme

##### Additional block regions

Boost Union provides a large number of additional block regions which can be used to add and show blocks over the whole Moodle page:

* The Outside block regions are placed on all four sides of the Moodle page. They can be used to show blocks which accompany the shown Moodle page but do not directly belong to the main content.
* The Header block region is placed between the Outside (top) area and the main content area. It can be used to show a block as course header information.
* The Content block regions are placed directly over and under the main content in the main content area. They can be used to add blocks to the course content flow.
* The Footer block regions are placed at the bottom of the page between the Outside (bottom) area and the footnote. You have three footer regions available to build columns if necessary.
* The Off-canvas block region is somehow special as it hovers over the whole Moodle page as a drawer. The drawer is opened by the 9-dots icon at the very right side of the navigation bar. You have three off-canvas regions available to build columns if necessary.

Please note:

* By default, all additional block regions are disabled. Please enable the particular block regions on the particular page layouts according to your needs. Try to be as focused as possible – too many block regions could overwhelm end users.
* As soon as an additional block region is enabled, it is visible for all authenticated users as well as guest users and editable by teachers and managers (depending on the fact if the particular user is allowed to edit the particular Moodle page, of course). But there are also theme/boost_union:viewregion* and theme/boost_union:editregion* capabilities which allow you to fine-tune the usage of each block region according to your needs.
* The Outside (left), Outside (right), Content (upper), Content (lower) and Header block regions are not available for all page layouts.
* On larger screens, Moodle core shows the course index drawer and the block drawer as floating panels next to the main content area. As soon as the Outside (left), Outside (right), Outside (top) or Header block region is shown on a page, Boost Union shows these drawers flush with the window edges and with full height instead (like Moodle 5.2 and before did) to prevent that the drawers cover these block regions.

##### Outside regions

Outside regions can not only be enabled with the layout settings above, their appearance can also be customized.

##### Site home right-hand block drawer

With these settings, the right-hand block drawer of site home will be displayed in its expanded state by default.

#### Tab "Course"

In this tab there are the following settings:

##### Sections

Here, you control the appearance of section 0 (the general section) as well as the appearance of all other sections on the course main page. You can control the collapsing behaviour of these sections. Please note that there are some technical limitations which are explained in the settings' descriptions.

#### Tab "Links"

In this tab there are the following settings:

##### Special links markup

###### Mark external links

Adds an "external link" icon after external links (which lead the user to a target outside Moodle).

###### Mark external links scope

With this setting, you control the scope where Boost Union should mark external links. By default, Boost Union marks external links on the whole Moodle page and does its best to cover some edge-cases where adding the external link icon does not make much sense. However, you can also limit the scope to better avoid edge-cases.

###### Mark mailto links

Adds an "envelope" icon in front of mailto links.

###### Mark mailto links scope

With this setting, you control the scope where Boost Union should mark mailto links. By default, Boost Union marks mailto links on the whole Moodle page. However, you can also limit the scope to avoid edge-cases.

###### Mark broken links

Adds a "broken chain" icon in front of broken links (which lead to uploaded draft files which have not been properly processed) and marks the link in the bootstrap color for "danger".

#### Tab "Miscellaneous"

In this tab there are the following settings:

##### JavaScript

###### JavaScript disabled hint

With this setting, a hint will appear at the top of the Moodle page if JavaScript is not enabled. This is particularly helpful as several Moodle features do not work without JavaScript.

##### Additional HTML

###### Process additional HTML footer with filters

With this setting, you can enable that the content of the Moodle core setting 'Before BODY is closed' on the Additional HTML settings page is processed by the Moodle text filters before it is added to the page. This is useful if you use that setting to show visible content, like a short text or a list of links, at the end of the footer popover and want to use, for example, the multi-language content filter there. But before you enable this setting, please consider that there is a much better way to show visible content in the footer popover: The 'Additional content at the beginning of the footer popover' and 'Additional content at the end of the footer popover' settings in the Content -> Footer tab are made exactly for this purpose. Their content is shown in separate sections of the footer popover and is processed with the Moodle text filters anyway. If you still want to enable this setting, please note that Moodle core processed this content with the text filters temporarily in some Moodle versions, but removed this processing again due to problems: All enabled text filters will process the whole content and might break raw HTML and JavaScript code, like analytics or tracking code. Thus, please enable this setting only if you really need it and test your additional HTML footer content thoroughly afterwards.

### Settings page "Content"

#### Tab "Footer"

In this tab there are the following settings:

##### Footnote

###### Footnote

Whatever you add to this textarea will be displayed at the end of a page, in the footer. Refer to the setting description on the settings page for further instructions.

###### Page layouts for footnote

With this setting, you can control on which page layouts the footnote is shown. If no layout is selected, the footnote will not be shown on any layout.

###### Hide footnote when printing

With this setting, you can hide the footnote when a page is printed. The footnote will still be shown on screen as usual.

##### Footer

###### Enable footer

With this setting, you can control whether to show or to suppress the footer button at the bottom of the page.

###### Suppress icons in front of the footer links

With this setting, you can entirely suppress the icons in front of the footer links.

###### Suppress ... link

With these settings, you can entirely suppress particular links in the footer.

###### Suppress footer output by plugin ...

With this setting, you can entirely suppress the footer output by particular plugins.

###### Additional content at the beginning of the footer popover

Whatever you add to this textarea will be displayed in a separate section at the beginning of the footer popover, i.e. above all other links and information in the footer popover.

###### Additional content at the end of the footer popover

Whatever you add to this textarea will be displayed in a separate section at the end of the footer popover, i.e. below all other links and information in the footer popover.

#### Tab "Static pages"

In this tab there are the following settings:

##### About us

With these settings, you can add rich text content which will be shown on an about us page.

##### Offers

With these settings, you can add rich text content which will be shown on an offers page.

##### Imprint

With these settings, you can add rich text content which will be shown on the imprint page.

##### Contact

With these settings, you can add rich text content which will be shown on a contact page (which is not the same as the built-in Moodle 'Contact site support' page).

##### Help

With these settings, you can add rich text content which will be shown on a help page.

##### Maintenance

With these settings, you can add rich text content which will be shown on a maintenance information page (which is not the same as the built-in Moodle maintenance page).

##### Generic page 1

With these settings, you can add rich text content which will be shown on a generic page 1.

##### Generic page 2

With these settings, you can add rich text content which will be shown on a generic page 2.

##### Generic page 3

With these settings, you can add rich text content which will be shown on a generic page 3.

#### Tab "Accessibility"

In this tab there are the following settings:

#### Declaration of accessibility

With these settings, you can add rich text content which will be shown on a declaration of accessibility page.

#### Accessibility support page

With these settings, you can enable the accessibility support page which provides a contact form for accessibility issues.

#### Tab "Information banners"

In this tab, you can enable and configure multiple information banners to be shown on selected pages.

#### Tab "Advertisement tiles"

In this tab, you can enable and configure multiple advertisement tiles to be shown on site home.

#### Tab "Slider"

In this tab, you can enable and configure multiple slides to be shown on site home.

### Settings page "Functionality"

#### Tab "Courses"

In this tab there are the following settings:

##### Course related hints for teachers

###### Show hint for switched role

With this setting a hint will appear in the course header if the user has switched the role in the course.

###### Show hint for forum notifications in hidden courses

With this setting a hint will not only appear in the course header but also in forums as long as the visibility of the course is hidden.

###### Show hint in hidden courses

With this setting a hint will appear in the course header as long as the visibility of the course is hidden.

###### Show hint for self enrolment without enrolment key

With this setting a hint will appear in the course header if the course is visible and an enrolment without enrolment key is currently possible.

###### Show hint for guest enrolment

With this setting a hint will appear in the course header if the course is visible and guest enrolment is currently possible.

##### Course related hints for students

###### Show hint for guest access

With this setting a hint will appear in the course header when a user is accessing it with the guest access feature.

#### Tab "Administration"

In this tab there are the following settings:

##### Course management

###### Show view course icon

By default, on the course management page, Moodle requires you to either open the course details or to pass through the course settings before you can click an additional UI element to view the course. By enabling this setting, you can add a 'View course' icon directly to the category listing on the course management page.

### Settings page "Flavours"

Boost Union's flavours offer a possibility to override particular Moodle look & feel settings in particular contexts. On this page, you can create and manage flavours.

### Settings page "CSS Snippets"

Boost Union's CSS snippets offer a possibility to add small (or slightly larger) amounts of CSS to the Moodle site. This can be particularly handy for fixing small visual glitches in Moodle core or for adding eye candy to your Moodle site.

### Settings page "Smart menus"

Smart menus allow site administrators to create customizable menus that can be placed in different locations on the site, such as the site main menu, the menu bar and the user menu. The menus can be configured to display different types of content, including links to other pages or resources, category links, or user profile links. On this page, you can create and manage smart menus.

Boost Union itself ships the locations main navigation, menu bar and user menu and the presentation type list. Additional plugins can add further locations and presentation types to the smart menus, see the section "Companion plugins for smart menus" below.

### Settings page "Recommendations"

Boost Union performs just as well as the entire Moodle instance is configured. On this page, you find recommendations and checks for the optimal Boost Union operation. If you think a particular recommendation does not apply to your instance, you can mute it.


Capabilities
------------

This plugin also introduces these additional capabilities:

### theme/boost_union:configure

This capability is used to control who is able to configure the theme as non-admin. By default, it is assigned to no role at all.

### theme/boost_union:viewhintcourseselfenrol

This capability is used to control who is able to see a hint for unrestricted self enrolment in a visible course (if this feature was enabled in the theme settings). By default, it is assigned to teachers, non-editing teachers and managers.

### theme/boost_union:viewhintcourseguestenrol

This capability is used to control who is able to see a hint for guest access in a visible course (if this feature was enabled in the theme settings). By default, it is assigned to teachers, non-editing teachers and managers.

### theme/boost_union:viewhintinhiddencourse

This capability is used to control who is able to see a hint in a hidden course (if this feature was enabled in the theme settings). By default, it is assigned to teachers, non-editing teachers and managers.

### theme/boost_union:viewregion*

These capabilities are used to control who is allowed to see a particular block region. By default, they are assigned to all authenticated users, teachers, non-editing teachers and managers

### theme/boost_union:editregion*

These capabilities are used to control who is allowed to edit a particular block region. By default, they are assigned to teachers, non-editing teachers and managers.

### theme/boost_union:overridecourseheaderincourse

This capability is used to control who is able to override the course header settings in a course (if this feature was enabled in the theme settings). It is also required in the target course to restore the course header settings and the course header image from a course backup. By default, it is assigned to teachers and managers.

### theme/boost_union:overridesectionincourse

This capability is used to control who is able to override the section settings (appearance of section 0 and appearance of sections ≥ 1) in a course (if this feature was enabled in the theme settings). It is also required in the target course to restore the section settings from a course backup. By default, it is assigned to teachers and managers.

### theme/boost_union:transfercourseheaderduringimport

This capability is used to control who will trigger the transfer of a course header during course import. Controlling this by a capability is an option due to technical limitations, please see the "Backup & Restore" section in this file for details. By default, it is assigned to managers.


Scheduled Tasks
---------------

This plugin also introduces these additional scheduled tasks:

### \theme_boost_union\task\purge_cache

This scheduled task can be used to purge the theme cache periodically, for example every night. It is especially there to fetch external SCSS code which might have been updated since the last purging of the theme cache.\
By default, the task is disabled.


Message providers
-----------------

This plugin does not add any additional message providers.


Checks API
----------

This plugin also introduces these additional checks to the System status page:

### \theme_boost_union\check\recommendations

This check fails as soon as at least one recommendations on Boost Union's recommendation page has a status different from OK, MUTED or N/A.


CLI tools
---------

This plugin provides the following CLI tools:

### cli/repopulate_scss_snippets.php

Normally, the built-in SCSS snippets are re-populated if the Boost Union version is raised. This is triggered in db/upgrade.php.
This is perfectly fine as long as admins to not want to fiddle with the list of buit-in snippets manually.

To ease such admin tasks as well as the crafting of SCSS Snippet PRs,
this CLI script can be run and will re-populate the list of built-in SCSS snippets based on the list of snippets
which exist on disk in the theme/boost_union/snippets/builtin directory.

### cli/validate_scss.php

This script compiles the SCSS of the Boost Union theme exactly as it would happen during a theme cache purge, but without writing any CSS to disk or storing it in any cache.

This is useful for catching SCSS syntax errors in custom SCSS settings, external SCSS files or enabled SCSS snippets before purging the cache on a production system. Any compilation error is reported with its exact error message (including line number) and the script exits with a non-zero exit code. On success, the size of the generated CSS output is reported.

The script replicates the full SCSS stack as it is built during a real cache purge, including pre-SCSS variables and settings, the main SCSS content, external SCSS files and all enabled SCSS snippets.


Expert settings for config.php
------------------------------

There are expert settings without GUI setting which can be defined in config.php to customize Boost Union in expert scenarios.

* `$CFG->theme_boost_union_githubapiurl`:\
  With this setting, you can override the default GitHub API URL which is used to fetch external SCSS code from private GitHub repositories.
  This is necessary if you want to use a GitHub Enterprise server instead of the public GitHub server.
  The setting must contain the base URL of the GitHub API without a trailing slash, for example 'https://github.example.com/api/v3'.
  If this setting is not set, Boost Union will use the default GitHub API URL 'https://api.github.com'.

Please note that these expert settings might not be covered by Boost Union's automated tests and upstrade tests.
If you encounter any problem with one of these expert settings, please raise an issue on https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/issues.


How this theme works
--------------------

This Boost child theme is implemented with minimal code duplication in mind. It inherits / requires as much code as possible from theme_boost and only implements the extended or modified functionalities.


Exceptions to our main design principle
---------------------------------------

As you have read in the introduction, the main design principle of Boost Union is not to change anything in the GUI until Boost Union is set as active theme and a particular feature is enabled in the theme settings. However, due to the way how Moodle core and Boost in Moodle core is built, this main design principle sometimes could not be fully satisfied:

* Logo:
  Boost Union has its own logo upload and does not use the logo from Moodle core\'s logo setting.
  Boost Union especially allows you to upload more image formats that Moodle core allows and allows you to override the uploaded logos within its flavours.
  Against this background, if you switch from Boost to Boost Union and had a logo shown in Boost before, this logo won't be shown until you upload it again in Boost Union directly.
* Favicon:
  Boost Union has its own favison upload and does not use the favicon from Moodle core\'s logo setting.
  Boost Union especially allows you to override the uploaded favicon within its flavours.
  Against this background, if you switch from Boost to Boost Union and had a favicon shown in Boost before, this favicon won't be shown until you upload it again in Boost Union directly.
* Login page authentication instructions:
  Boost Union does not output the Moodle core setting `auth_instructions` (authentication method instructions) on the login page.
  In Moodle core, this setting is shown in the left hand layout on the login page (on larger screens) and below the login form (on smaller screens).
  Additionally, if the Moodle core setting `auth_instructions` is empty, Moodle core shows some advertisement text at this place instead.
  However, in Boost Union with its login page arrangements (side-by-side, legacy) and its enhanced login page layouts (tabs, accordion), these implicit behavious would have been problematic.
  To improve the admin experience and provide a cleaner solution, Boost Union offers dedicated login instructions settings for each login method as well as generic instructions.
  Against this background, if you switch from Boost to Boost Union and had a text configured in the Moodle core `auth_instructions` setting, this text won't be shown until you copy it to Boost Union's own login instructions.
* Login page texts:
  Boost Union has extensive options to control the look of the login page. When implementing the settings to individually configure the login page elements, we sometimes added strings to Boost Union itself instead of using the login page strings from Moodle core. This was done to improve future-proofness of the login page settings. Against this background, you should be aware that several strings on the login page coming from Boost Union might be the same as the strings in Moodle core, but might require separate translation into your language.
* Login page widgets:
  In addition to the previous item, to implement the various login page options, we sometimes had to diverge from the Moodle Core login page behaviour as it would have been too complicated to keep up exactly the same look as Moodle core for all Boost Union setting permutations. Against this background, you should be aware that the out-of-the box configuration of Boost Union might not 100% match the login page look of Moodle core and you might even not be able to always replicate 100% the same login page look as you would get with Moodle Core. On the other hand, with the Boost Union login page settings you are much more flexible.
* Footer popover:
  As soon as you click the footer button (questionmark icon) in the bottom right corner of the screen, a popover with several links appears. However, the content of this link list is far from being well-structured and looks more like a garage sale. When implementing the settings to individually suppress each of these popover links, we had to make some code re-arrangements which result in the fact that the popover links are slightly more well-structured even if you do not enable any setting in Boost Union.
* Clickable header and transition time in the user's menu third level:
  Due to the way how the smart menu was integrated into the user menu, as soon as at least one smart menu exists on the page, the header of the language menu in the user menu is now fully clickable - compared to Boost core where only the 'back' arrow in the language menu is clickable - and the transition time to open the language menu is shortened. This should be a neglectible difference to Boost core.


Grandchild theme support
------------------------

It is quite easy to create a grandchild theme of Boost Union. That way, you can benefit from all the / only the Boost Union features you need, but you can also add additional local features or settings to your local grandchild theme at the same time.

If you plan to build a grandchild theme of Boost Union, we have prepared a 'Boost Union Child' boilerplate for you which can help you to do the first steps.

Boost Union Child can be found on Github:
https://github.com/moodle-an-hochschulen/moodle-theme_boost_union_child

While Boost Union Child will surely help you to realize all your local Boost Union dreams, please do yourself and the whole community a favour and verify that your planned features are indeed not interesting as a pull request or feature request for the whole Boost Union community and could be contributed to Boost Union directly instead.


SCSS stack order
----------------

Within Boost Union, you have multiple possibilities to add your own SCSS code to the Moodle page. And many of the Boost Union settings add SCSS code as well to realize the particular setting's goal. However, as you know, in SCSS the order of the instructions is key.

The following list should give you an insight in which order all the SCSS code is added to the CSS stack which is shipped to the browser in the end.
To fully understand this list, you have to be aware of two terms in Moodle theming:

* _Pre SCSS_ or _Raw Initial SCSS_:\
  This SCSS code is used only to initialize SCSS variables and not to write real SCSS code directly.
* _Post SCSS_ or _Raw SCSS_:\
  This SCSS code is the real SCSS code which is compiled to CSS for the browser and which might consume the SCSS variables which have been set in the Pre SCSS.

Having said that, here's the order how all the SCSS code is added to the SCSS stack:

1. All plugins' `styles.css` files:\
   Each Moodle plugin can ship with a `styles.css` file which contains CSS code (not SCSS code!) for the plugin. These files are added at the very beginning in the order of the plugin names and types.

2. `theme_boost` > `get_pre_scss()`:
   * Adds the Boost Union Pre SCSS from the theme settings\
     (which is set on `/admin/settings.php?section=theme_boost_union_look#theme_boost_union_look_scss`).\
     Note: In fact, this function adds the _active theme's_ Pre SCSS which becomes important if you use a Boost Union Child theme.

3. `theme_boost_union` > `get_pre_scss()`:
   * Adds the Boost Union Pre SCSS from disk\
     (which is located on `/theme/boost_union/scss/boost_union/pre.scss` and which is empty currently)
   * If we are on Moodle Workplace™:\
     * Adds the Boost Union MWP Pre SCSS from disk\
       (which is located on `/local/boost_union_mwp/scss/pre.scss`)
   * Adds the Pre SCSS of the smart menu location and presentation providers\
     (which is empty for the built-in providers, but which may be added by additional plugins)
   * Sets several SCSS variables based on Boost Union or Boost Union flavour settings
   * Adds the Boost Union external Pre SCSS\
     (which is set on `/admin/settings.php?section=theme_boost_union_look#theme_boost_union_look_scss`)
   * Adds the Boost Union flavour Pre SCSS\
     (which is set within the active flavour on `/theme/boost_union/flavours/overview.php`)

4. `theme_boost_union` > `get_main_scss()`:
   * If we are on Moodle LMS:
     * Calls the `theme_boost` > `get_main_scss()` function
       * Adds the Boost Core Preset\
         (which is set on `/admin/settings.php?section=themesettingboost` and defaults to the `/theme/boost/scss/preset/default.scss` file).
         With this preset, the FontAwesome library, the Bootstrap library and all the Moodle core stylings are added which means that this preset is the place where all the Moodle core style is added.
   * If we are on Moodle Workplace™:\
     * Calls the `theme_workplace` > `get_main_scss()` function
       From this parent theme, the FontAwesome library, the Bootstrap library and all the Moodle core and MWP stylings are added which means that this preset is the place where all the Moodle core style is added.
   * Adds the Boost Union Post SCSS from disk\
     (which is located on `/theme/boost_union/scss/boost_union/post.scss`)
     This file holds all the Boost Union specific SCSS code which can be added to the stack without being dependent on specific configurations like configured colors or sizes.
   * If we are on Moodle Workplace™:\
     * Adds the Boost Union MWP Post SCSS from disk\
       (which is located on `/local/boost_union_mwp/scss/post.scss`)
   * Adds the Post SCSS of the smart menu location and presentation providers\
     (which is located on `/theme/boost_union/scss/boost_union/smartmenus/` for the built-in providers and which may be added by additional plugins)
   * Adds the Boost Union external SCSS\
     (which is set on `/admin/settings.php?section=theme_boost_union_look#theme_boost_union_look_scss`)
   * Adds the Boost Union SCSS snippets\
     (which are enabled on `/theme/boost_union/snippets/overview.php`)

5. `theme_boost` > `get_extra_scss()`:
   * Adds the Boost Union Post SCSS from the theme settings\
     (which is set on `/admin/settings.php?section=theme_boost_union_look#theme_boost_union_look_scss`).\
     Note: In fact, this function adds the _active theme's_ Post SCSS which becomes important if you use a Boost Union Child theme.
   * Adds the page background image and login page background image

6. `theme_boost_union` > `get_extra_scss()`:
   * Overrides / enhances the background images which have been set before
   * If we are on Moodle Workplace™:\
     * Adds the MWP tenant branding Custom SCSS\
       (which is set within the active tenant on `/admin/tool/tenant/index.php`)
   * Adds the Boost Union flavour Post SCSS\
     (which is set within the active flavour on `/theme/boost_union/flavours/overview.php`)
   * Adds the Boost Union features' SCSS.
     This is the Boost Union specific SCSS code which has to be added to the stack based on specific configurations, for example for changing the activity icon purposes or for changing the login form order.


Goodies for designers
---------------------

In addition to our mission to provide admin settings for each and every feature of this theme, designers may want to use features of this theme within (S)CSS code directly. As designer, you should know these possibilities:

* Mark external and mailto links (manually):
  As an alternative to the markexternallinks and markmailtolinks settings which automatically mark these kind of links, you can also add the .externallink and .mailtolink class to a ```<a>``` HTML tag to manually mark any link as an external / as a mailto link.
* Themerev as SCSS variable:
  During a custom SCSS design project, you might come into the situation that you have to link to an uploaded image or other asset which is served by Moodle's pluginfile.php script. Unfortunately, these URLs contain a theme revision parameter. To be able to use these URLs properly in custom SCSS and to avoid breaking Moodle's caching features, Boost Union provides the $themerev SCSS variable to be used in your custom SCSS.


Backup & Restore
----------------

This plugin has the following support for backup & restore:

### Course-specific settings

The course-specific settings which can be set within a particular course's settings page, for example for the course header feature, are included in course backups.

However, it has to be noted that this fully works only for these backup & restore cases:
* Creating a course backup file and restoring it onto the same site. In this case, course-specific settings are always added to the course backup. And during restore, the teacher can decide if he wants to restore course-specific settings or not.
* Copying / duplicating the course on the same site. In this case, course-specific settings are always duplicated together with the rest of the course.

For these backup & restore strategies, functional limitations apply:
* Importing course content from one course into another course on the same site. In this case, course-specific settings can be transferred from the source course to the target course, but Boost Union can't let the teacher decide the question within the course import wizard during a particular import. This is due to functional limitations in Moodle core. Instead, the administrator has to configure the desired global behaviour for Boost Union as a whole.
* Creating a course backup file and restoring it onto another site. In this case, depending on the Boost Union version and configuration on the target site, the course-specific settings might have no effect or get lost during the restore.


Plugin repositories
-------------------

This plugin is published and regularly updated in the Moodle plugins repository:
https://marketplace.moodle.com/plugins/theme_boost_union

The latest development version can be found on Github:
https://github.com/moodle-an-hochschulen/moodle-theme_boost_union


Deployment recommendations
--------------------------

Please use only the tagged releases of this plugin on your productive Moodle sites. In the Git repository, each official release has a corresponding tag.

The branches of the Git repository, namely main and the MOODLE_xxx_STABLE branches, contain the ongoing development of this plugin. We do our best to keep them in a working and production-ready state, but a commit on these branches may not have passed all automated tests yet or a backported change may contain glitches which have not been spotted yet and which need further fixing. In very rare cases, the history of a branch may even be rewritten by a force-push, which may break your deployment if you simply pull a branch.

If you deploy a tagged release instead, you can be sure that all automated tests have passed and that you deploy exactly the releases which we consider stable.


Bug and problem reports / Support requests
------------------------------------------

This plugin is carefully developed and thoroughly tested, but bugs and problems can always appear.

Please report bugs and problems on Github:
https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/issues

Support thread:
https://s.gwdg.de/7Wf2A7

We kindly invite you to use this support thread in case of any questions you might have. We are a team of many (sometimes power) users of Boost Union and will try to answer or collectively according to our measures. If any other users know answers or are quicker, don't hesitate to answer.

We will do our best to solve your problems, but please note that due to limited resources we can't always provide per-case support.


Security issues
---------------

Security issues are handled in a separate process and must not be reported as public issues. Please see the file SECURITY.md of this plugin for details.


Feature proposals
-----------------

Due to limited resources, the functionality of this plugin is primarily implemented for our own local needs and published as-is to the community. We are aware that members of the community will have other needs and would love to see them solved by this plugin.

Please issue feature proposals on Github:
https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/issues

Please create pull requests on Github:
https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/pulls

We are always interested to read about your feature proposals or even get a pull request from you, but please accept that we can handle your issues only as feature _proposals_ and not as feature _requests_.


Moodle release support
----------------------

Due to limited resources, this plugin is only maintained for the most recent major release of Moodle as well as the most recent LTS release of Moodle. Bugfixes are backported to the LTS release. However, new features and improvements are not necessarily backported to the LTS release.

Apart from these maintained releases, previous versions of this plugin which work in legacy major releases of Moodle are still available as-is without any further updates. The only exception are security fixes, which are backported to more Moodle releases. Please see the file SECURITY.md of this plugin for details.

There may be several weeks after a new major release of Moodle has been published until we can do a compatibility check and fix problems if necessary. If you encounter problems with a new major release of Moodle - or can confirm that this plugin still works with a new major release - please let us know on Github.

If you are running a legacy version of Moodle, but want or need to run the latest version of this plugin, you can get the latest version of the plugin, remove the line starting with $plugin->requires from version.php and use this latest plugin version then on your legacy Moodle. However, please note that you will run this setup completely at your own risk. We can't support this approach in any way and there is an undeniable risk for erratic behavior.


PHP support
-----------

This plugin is developed and primarily tested on the latest PHP version which is supported by the underlying Moodle core release.
In addition, it is automatically tested by Moodle Plugin CI on the older PHP versions which are supported by this Moodle core release.

If you are interested in the details, please have a look at the PHP versions which are tested for each Moodle core release:
https://github.com/moodle-an-hochschulen/moodle-workflows/blob/main/.github/workflows/moodle-plugin-ci.matrix/matrix.json


Upgrading from previous versions
--------------------------------

This plugin should be updatable in a straightforward way, updating from one arbitrary release to another subsequent arbitrary release.

We try to avoid breaking changes as possible. But if they cannot be avoided, they are mentioned in the CHANGES.md files. Thus, please read that file thoroughly when updating the plugin.


Translating this theme
----------------------

This Moodle plugin is shipped with an english language pack only. All translations into other languages must be managed through AMOS (https://lang.moodle.org) by what they will become part of Moodle's official language pack.

As the plugin creator, we manage the translation into german for our own local needs on AMOS. Please contribute your translation into all other languages in AMOS where they will be reviewed by the official language pack maintainers for Moodle.


Browser support
---------------

This plugin is mainly developed and tested on Firefox and automatically tested on Chrome.
However, it is expected to work with all browsers which are supported by Moodle core.

If spot any glitch in a particular browser, please raise a ticket on Github with screenshots and steps to reproduce.


Dark mode support
-----------------

This theme is primarily developed on Moodle Core's light mode.
However, we do regular checks in dark mode as well and are constantly evolving the Boost Union UI with dark mode alternatives to make sure that the Boost Union user experience in dark mode is equal to the user experience in light mode.

If spot any glitch in dark mode, please raise a ticket on Github with screenshots and steps to reproduce.

### Enabling dark mode

Please see the "Dark mode" section of the "General settings" tab on the "Look" settings page above for details on how to enable the dark mode and where to see its current status.

### Dark mode settings

On top of the dark mode from Moodle core, Boost Union offers a dark mode variant for several settings on the "Look" settings page. On the settings page, the light mode setting and its dark mode variant are shown together in two tabs "Light" and "Dark".

Settings which have a dark mode variant on the settings page have a dark mode variant in flavours as well.

Please note these rules for the dark mode settings:

#### General rules

* The dark mode settings are only effective if the dark mode is enabled in Boost.
* The dark mode colors are not meant to give your site a completely different brand color in dark mode. They are meant to fine-tune how your existing colors appear on dark backgrounds, for example with a lighter or less saturated variant of the same color.
* A dark mode setting is only effective if the corresponding light mode setting is set on the same level as well. This means that a dark mode setting in the theme settings needs the light mode setting in the theme settings, and a dark mode setting in a flavour needs the light mode setting in the same flavour.
* If a flavour sets the light mode setting but not its dark mode variant, the dark mode setting from the theme settings is not used as a fallback. The light mode setting of the flavour is used in dark mode then, just as if there was not any dark mode setting at all.

#### Logos

* If you upload a dark mode logo or a dark mode compact logo, it is shown instead of the logo or compact logo from the light mode setting as soon as the page is shown in dark mode.
* If you do not upload a dark mode logo, the logo from the light mode setting remains visible in dark mode.
* Emails and LTI registrations always use the compact logo from the light mode setting, regardless of the color mode.

#### Background images

* If you upload a dark mode background image, it is shown instead of the background image from the light mode setting as soon as the page is shown in dark mode.
* If you do not upload a dark mode background image, the background image from the light mode setting remains visible in dark mode.
* The dark mode background image is shown with the same background image position as the background image from the light mode setting.

#### Brand colors and Bootstrap colors: Texts and links

* The dark mode brand color is used for texts, links, borders and the focus ring as soon as the page is shown in dark mode.
* The dark mode link color is used for links as soon as the page is shown in dark mode.
* The dark mode Bootstrap colors are used for colored texts as soon as the page is shown in dark mode.
* If you do not set a dark mode color for a brand color or Bootstrap color, Moodle core automatically lightens the color of the light mode setting until it is readable on dark backgrounds.
* If you set a dark mode color for a brand color or Bootstrap color, it is used exactly as you set it and is not lightened automatically. Please make sure yourself that the color has enough contrast on dark backgrounds. There are only two exceptions where the dark mode color which you set is still lightened if necessary to remain visible: The dark mode brand color is lightened for the hover color of links, the focus ring and the borders of focused elements. And the dark mode link color is lightened for the hover color of links.

#### Brand colors and Bootstrap colors: Colored areas

* There are two kinds of colored areas which behave differently: Tinted areas (like alerts) and solidly colored areas (like primary buttons, badges, checked checkboxes or active navigation items).
* Tinted areas use the dark mode color: If you set a dark mode color for a brand color or Bootstrap color, their background and border colors are automatically derived from it. Please note that these are darker shades of the color in dark mode, whereas they are lighter tints of the color in light mode.
* Solidly colored areas do not use the dark mode color: They keep the color of the light mode setting in dark mode, just like in Moodle core, even if you set a dark mode color for a brand color or Bootstrap color. The reason is that Moodle core compiles the color of most of these areas into the CSS in a way which a theme cannot change for dark mode only. Changing just the few areas which can be reached would result in a mix of the light mode color and the dark mode color.
* The primary buttons are solidly colored areas as well, so they do not follow the dark mode brand color. But they have their own setting: If you set the dark mode variant of the primary button color, the primary buttons use this color in dark mode. If you do not set it, the primary buttons keep their light mode color in dark mode without any automatic adjustment.

#### Activity icon colors

* If you set a dark mode color for an activity icon color, it is used exactly as you set it as soon as the page is shown in dark mode.
* If you do not set a dark mode color for an activity icon color, Moodle core automatically uses a lighter tint of the color of the light mode setting in dark mode.
* If you changed the purpose of an activity, its icon is colored with the dark mode color of the new purpose in dark mode.

#### Navbar

* The navbar is always shown dark in dark mode, regardless of the navbar color setting and the navbar tint setting.


Companion plugins
-----------------

### local_navbarplus

With the footersuppressusertour setting, you can disable the possibility to reset a user tour in the footer popover. If you have enabled this setting, you might want to have a look at our plugin local_navbarplus as a companion plugin which allows you, among other things, to add a "Reset user tour" link to the navigation bar instead. local_navbarplus is published on https://marketplace.moodle.com/plugins/local_navbarplus and on https://github.com/moodle-an-hochschulen/moodle-local_navbarplus.

### tool_imagepicker

Boost Union offers the course header image feature where an image can be uploaded in a course. By default, this field is realized with the plain Moodle core file manager element which does not offer any possibility to adjust the uploaded image.

If you want to give your users the possibility to crop the uploaded image directly in Moodle before they are used, you might want to have a look at our plugin tool_imagepicker as a companion plugin. tool_imagepicker provides an enhanced image picker form element which adds an image cropper to the Moodle core file manager. Boost Union uses this element automatically for the mentioned field as soon as tool_imagepicker is installed. tool_imagepicker is only a soft dependency, if it is not installed, Boost Union simply falls back to the plain Moodle core file manager. tool_imagepicker is published on https://marketplace.moodle.com/plugins/tool_imagepicker and https://github.com/moodle-an-hochschulen/moodle-tool_imagepicker.

### Companion plugins for smart menus

The locations where a smart menu can be shown and the presentation types of a smart menu are realized as providers. As Moodle themes cannot have subplugins, Boost Union offers a hook with which other plugins can add further locations and presentation types to the smart menus, including settings of their own which are shown in the smart menu and smart menu item settings. If you want to build such a plugin, please see docs/developer-guide-smartmenuproviders.md.

If a smart menu uses a location or a presentation type of a plugin which is not installed (anymore), the menu is not shown at this location or is shown as list instead. The menu is flagged in the list of smart menus and keeps the settings of the missing location or presentation type, so that they are in effect again as soon as the plugin is installed again.

### Support for other companion plugins

This theme ships with some additions for companion plugins:

* block_dash / local_dash:
  * Style improvements for Dash dashboards in combination with Boost Union block regions
* local_och5p / local_och5pcore:
  * Renderer additions to add necessary additional CSS and JS files.


Right-to-left support
---------------------

This plugin has not been tested with Moodle's support for right-to-left (RTL) languages.
If you want to use this plugin with a RTL language and it doesn't work as-is, you are free to send us a pull request on Github with modifications.


Moodle Workplace™ support
-------------------------

This theme is installable on [Moodle Workplace™](https://moodle.com/products/workplace), but will lack essential Moodle Workplace™ widgets and won't have any support for tenants.

But don't worry, there is the Boost Union MWP edition which provides full Moodle Workplace™ support and which is maintained by Boost Union co-maintainer bdecent. If you want to use Boost Union on Moodle Workplace™, you can find all details on the [bdecent product presentation page](https://bdecent.de/union).

Technical note: The Boost Union MWP edition comes as an additional plugin which is included in / called from all relevant places in this theme's code. Thus, if you like, you can generally evaluate this theme on Moodle Workplace™ directly and order the Boost Union MWP edition as soon as you are ready to.


Maintainers
-----------

The plugin is maintained by\
Moodle an Hochschulen e.V.

in cooperation with\
ssystems GmbH

together with\
bdecent GmbH

and\
lern.link GmbH


Copyright
---------

The copyright of this plugin is held by\
Moodle an Hochschulen e.V.

Individual copyrights of individual developers are tracked in PHPDoc comments and Git commits.


Credits
-------

This theme is a successor of and heavily inspired by the former theme theme_boost_campus by Kathrin Osswald and Alexander Bias from Ulm University which was maintained until Moodle 3.11 on https://github.com/moodle-an-hochschulen/moodle-theme_boost_campus.


Contributors
------------

This theme is a collaboration result of numerous organisations and individuals.

Moodle an Hochschulen e.V. would like to thank these contributors for their contributions to the codebase:

#### Institutional contributors (in alphabetical order)

* Academic Moodle Cooperation (AMC): Ideating, Code
* Adapta, Daniel Neis Araujo: Code
* Baden-Württemberg Cooperative State University (DHBW), Katja Neubehler: Code
* bdecent GmbH, Stefan Scholz: Code, Ideating, Funding
* Bern University of Applied Sciences (BFH), Luca Bösch: Code, Peer Review, Ideating
* Carinthia University of Applied Sciences, Mario Wehr: Code
* Catalyst IT Australia, Brendan Heywood: Code
* Catalyst IT Australia, Misha Golenkov: Code
* Catalyst IT Canada, Karl Michael Reyes: Code
* Catalyst IT Europe, Mark Johnson: Code
* Catalyst IT Europe, Simon Thornett: Code
* ELAN e.V., Farbod Zamani: Code
* ETH Zürich, nexterday: Code
* FernUniversität in Hagen, Daniel Poggenpohl: Code, Ideating
* Friedrich Schiller University Jena: Funding, Ideating
* Hochschule Hannover - University of Applied Sciences and Arts: Code, Funding, Ideating
* Hochschule München - University of Applied Sciences: Funding
* Käferfreie Software, Nina Herrmann: Code
* lern.link GmbH, Alexander Bias: Code, Peer Review, Ideating, Funding
* lern.link GmbH, Beata Waloszczyk: Code
* lern.link GmbH, Danou Nauck: Code
* lern.link GmbH, Lukas MuLu Müller: Code
* Lutheran University of Applied Sciences Nuremberg: Funding
* Moodle.NRW / Ruhr University Bochum, Annika Lambert: Code
* Moodle.NRW / Ruhr University Bochum, Matthias Buttgereit: Code, Ideating
* Moodle.NRW / Ruhr University Bochum, Tim Trappen: Code, Ideating
* moodleSCHULE e.V., Ralf Krause: German translation and curation, Ideating
* Open Source Development Network Lower Saxony: Funding, Ideating
* Plakos GmbH, Waldemar Erdmann: Funding, Ideating
* Ruhr University Bochum, Thorsten Bartel: Code
* Ruhr University Bochum, Melanie Treitinger: Code, Ideating
* RWTH Aachen, Amrita Deb Dutta: Code
* RWTH Aachen, Josha Bartsch: Code
* RWTH Aachen, Tim Schröder: Code
* Solent University, Mark Sharp: Code
* ssystems GmbH, Alexander Bias: Code, Peer Review, Ideating, Funding
* ssystems GmbH, Sangyul Cha: Code
* ssystems GmbH, berthob98: Code
* Technische Universität Berlin, Lars Bonczek: Code
* University of Bayreuth, Nikolai Jahreis: Code
* University of California, San Francisco, Stefan Topfstedt: Code
* University of Graz, André Menrath: Code
* University of Lübeck, Christian Wolters: Code, Peer Review, Ideating
* Zurich University of Applied Sciences (ZHAW): Code, Funding, Ideating

#### Individual contributors (in alphabetical order)

* Alberto Lara Hernández: Code
* Krishna Sai Rohith Vadla: Code
* Sai Asish Yamani: Code

#### Furthermore

Additionally, we thank all the countless contributors who

* contributed ideas, feedback and code snippets within the Github issues and pull requests,
* participated in the Boost Union discussions in the moodle.org forums,
* contributed additional translations in AMOS, the Moodle translation tool.


Use of AI coding tools
----------------------

We would like to state that AI coding tools are used in the development and maintenance of this plugin. Their work is not necessarily marked as such, neither in the code nor in the Git commit messages or in the authorship of the Git commits.

However, all code changes, including code which was created or modified by AI coding tools, are reviewed by a human plugin maintainer.


License
-------

This plugin is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.

This plugin is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

The full text of the license is shipped with this plugin in the file COPYING.txt and is also available on https://www.gnu.org/licenses/gpl-3.0.html.
