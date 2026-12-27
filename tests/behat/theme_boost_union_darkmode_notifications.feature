@theme @theme_boost_union @theme_boost_union_darkmode @theme_boost_union_darkmode_notifications
Feature: Supporting the dark mode of Moodle core in the theme_boost_union plugin, covering the dark mode support notifications of the settings
  In order to use the features
  As admin
  I need to be informed about the dark mode support of the settings

  @javascript
  Scenario Outline: Show and use the dark mode support notification if the colour modes are disabled
    Given the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 0     | theme_boost |
    And I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "<tab>" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then I should see "Possible Dark mode support" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    And I should see "<message>" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    And I should not see "<othermessage>" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    And I should not see "<enabledmessage>" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    And ".action-info" "css_element" should not exist in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    And ".action-darkmode" "css_element" should exist in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    When I click on ".action-darkmode" "css_element" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    Then "body#page-admin-search" "css_element" should exist
    And I should see "Set dark mode in Boost" in the "#region-main" "css_element"
    And I should see "Dark mode is currently Disabled" in the ".theme-boost-union-darkmodestatus" "css_element"

    # A setting which just adapts its behaviour in dark mode shows another message than a setting which can be diversified for dark mode.
    Examples:
      | setting                      | tab               | message                                                                | othermessage                                                           | enabledmessage                                                                                                          |
      | navbarcolor                  | Site branding     | This setting adapts its behaviour as soon as the dark mode is enabled. | This setting can be diversified as soon as the dark mode is enabled.   | In the dark color mode of Moodle core, the navbar is always shown dark, regardless of this setting.                     |
      | brandedgraytones             | Site branding     | This setting adapts its behaviour as soon as the dark mode is enabled. | This setting can be diversified as soon as the dark mode is enabled.   | In the dark color mode of Moodle core, the gray tones are branded as well if this setting is enabled.                   |
      | brandcolor                   | Site branding     | This setting can be diversified as soon as the dark mode is enabled.   | This setting adapts its behaviour as soon as the dark mode is enabled. | This setting has a dark mode variant which lets you set a different value for dark mode.                                |
      | calendareventcolormaincourse | Calendar branding | This setting adapts its behaviour as soon as the dark mode is enabled. | This setting can be diversified as soon as the dark mode is enabled.   | In the dark color mode of Moodle core, this color is used as it is and the text on it is kept dark.                     |
      | calendareventcolorborderuser | Calendar branding | This setting adapts its behaviour as soon as the dark mode is enabled. | This setting can be diversified as soon as the dark mode is enabled.   | Thus, please choose a color which is visible on a light as well as on a dark page background.                           |
      | calendariconscolor           | Calendar branding | This setting adapts its behaviour as soon as the dark mode is enabled. | This setting can be diversified as soon as the dark mode is enabled.   | As these icons are shown on the main colors of the calendar event types which are used as they are in dark mode as well |

  @javascript
  Scenario Outline: Show and use the dark mode support notification if the colour modes are enabled
    Given the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
    And I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "<tab>" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then I should see "Dark mode support" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    And I should not see "Possible Dark mode support" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    And I should see "<message>" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    And I should not see "<disabledmessage>" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    And ".action-info" "css_element" <infoshould> exist in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    And ".action-darkmode" "css_element" should exist in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    When I click on ".action-darkmode" "css_element" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    Then "body#page-admin-search" "css_element" should exist
    And I should see "Set dark mode in Boost" in the "#region-main" "css_element"
    And I should see "Dark mode is currently Enabled" in the ".theme-boost-union-darkmodestatus" "css_element"

    # A setting which just adapts its behaviour in dark mode shows another message than a setting which can be diversified for dark mode.
    Examples:
      | setting                      | tab               | message                                                                                                                 | disabledmessage                                                        | infoshould |
      | navbarcolor                  | Site branding     | In the dark color mode of Moodle core, the navbar is always shown dark, regardless of this setting.                     | This setting adapts its behaviour as soon as the dark mode is enabled. | should not |
      | brandedgraytones             | Site branding     | In the dark color mode of Moodle core, the gray tones are branded as well if this setting is enabled.                   | This setting adapts its behaviour as soon as the dark mode is enabled. | should not |
      | brandcolor                   | Site branding     | This setting has a dark mode variant which lets you set a different value for dark mode.                                | This setting can be diversified as soon as the dark mode is enabled.   | should     |
      | calendareventcolormaincourse | Calendar branding | In the dark color mode of Moodle core, this color is used as it is and the text on it is kept dark.                     | This setting adapts its behaviour as soon as the dark mode is enabled. | should not |
      | calendareventcolorborderuser | Calendar branding | Thus, please choose a color which is visible on a light as well as on a dark page background.                           | This setting adapts its behaviour as soon as the dark mode is enabled. | should not |
      | calendariconscolor           | Calendar branding | As these icons are shown on the main colors of the calendar event types which are used as they are in dark mode as well | This setting adapts its behaviour as soon as the dark mode is enabled. | should not |

  Scenario Outline: Show the dark mode support notification above the setting override notification
    Given I log in as "admin"
    # Without JavaScript, the content of all tabs is part of the page, so the tab does not need to be opened.
    When I navigate to "Appearance > Boost Union > Look" in site administration
    Then ".theme-boost-union-settingdarkmodenotification" "css_element" should appear before ".theme-boost-union-settingoverridenotification" "css_element" in the "#admin-<setting>" "css_element"

    Examples:
      | setting          |
      | navbarcolor      |
      | brandedgraytones |
      | brandcolor       |

  @javascript
  Scenario Outline: Show different messages in the dark mode support notifications of a light mode setting and its dark mode variant
    Given the following config values are set as admin:
      | config            | value   | plugin      |
      | enablecolourmodes | <value> | theme_boost |
    And I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then I should see "<lightmessage>" in the "#admin-brandcolor-darkmodetabs-light" "css_element"
    And I should not see "<darkmessage>" in the "#admin-brandcolor-darkmodetabs-light" "css_element"
    When I click on "#admin-brandcolor-darkmodetabs-dark-tab" "css_element"
    Then I should see "<darkmessage>" in the "#admin-brandcolor-darkmodetabs-dark" "css_element"
    And I should not see "<lightmessage>" in the "#admin-brandcolor-darkmodetabs-dark" "css_element"

    Examples:
      | value | lightmessage                                                                             | darkmessage                                                                                         |
      | 0     | This setting can be diversified as soon as the dark mode is enabled.                     | This setting is only relevant as soon as the dark mode is enabled.                                  |
      | 1     | This setting has a dark mode variant which lets you set a different value for dark mode. | This is the dark mode variant of this setting. It is only used when the page is shown in dark mode. |

  Scenario: Find just the dark mode settings with the action link of the dark mode support notification
    Given the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
    And I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on ".action-darkmode" "css_element" in the "#admin-navbarcolor .theme-boost-union-settingdarkmodenotification" "css_element"
    # The action link points to the admin search.
    Then "body#page-admin-search" "css_element" should exist
    # The admin search finds the dark mode settings from the general settings tab.
    And ".theme-boost-union-darkmodestatus" "css_element" should exist in the "#region-main" "css_element"
    And I should see "Set dark mode in Boost" in the "#region-main" "css_element"
    # But the admin search does not find any setting which shows the dark mode support notification, even if these settings
    # contain the action link (and thus the search term) in their descriptions.
    And ".theme-boost-union-settingdarkmodenotification" "css_element" should not exist
    And "#admin-navbarcolor" "css_element" should not exist
    And "#admin-navbartint" "css_element" should not exist
    And "#admin-logo" "css_element" should not exist
    And "#admin-brandcolor" "css_element" should not exist
    # And the admin search does not find any other setting at all.
    And "#region-main .form-item" "css_element" should not exist

  @javascript
  Scenario Outline: Explain the dark mode behaviour of a setting in the modal of the dark mode support notification
    Given the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
    And I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    And I click on ".action-info" "css_element" in the "#admin-<setting> .theme-boost-union-settingdarkmodenotification" "css_element"
    Then ".modal-dialog" "css_element" should be visible
    And I should see "Dark mode support" in the ".modal-dialog .modal-title" "css_element"
    And I should see "<details>" in the ".modal-dialog .modal-body" "css_element"
    And I should see "in a flavour needs" in the ".modal-dialog .modal-body" "css_element"
    And I should see "General rules" in the ".modal-dialog .modal-body h6" "css_element"
    When I click on ".modal-dialog .btn-close" "css_element"
    Then ".modal-dialog" "css_element" should not be visible

    Examples:
      | setting               | details                                                                                                                                            |
      | logo                  | If you do not upload a dark mode logo, the logo from the light mode setting remains visible in dark mode.                                          |
      | logocompact           | Emails and LTI registrations always use the compact logo from the light mode setting, regardless of the color mode.                                |
      | logocompact           | Ideally, you upload a dark mode version of the very same logo, or at least a logo with identical dimensions.                                       |
      | backgroundimage       | If you do not upload a dark mode background image, the background image from the light mode setting remains visible in dark mode.                  |
      | brandcolor            | Moodle core automatically lightens the color of the light mode setting until it is readable on dark backgrounds.                                   |
      | brandcolor            | The primary buttons are solidly colored areas as well, so they do not follow the dark mode brand color.                                            |
      | linkcolor             | Only for the hover color of links, the dark mode link color which you set is still lightened if necessary to remain visible.                       |
      | buttonbrandcolor      | If you do not set a dark mode primary button color, the primary buttons keep their light mode color in dark mode without any automatic adjustment. |
      | bootstrapcolorsuccess | The dark mode Bootstrap colors are used for colored texts.                                                                                         |
