@theme @theme_boost_union @theme_boost_union_looksettings @theme_boost_union_looksettings_generalsettings
Feature: Configuring the theme_boost_union plugin for the "General settings" tab on the "Look" page
  In order to use the features
  As admin
  I need to be able to configure the theme Boost Union plugin

  Background:
    Given the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |

  Scenario: Setting: Advertise the dark mode of Boost Core in Boost Union
    When I log in as "admin"
    And I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "General settings" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then I should see "Dark mode" in the "#theme_boost_union_look_general" "css_element"
    And I should see "If you want to offer the dark mode to your users, please enable it directly in Boost" in the "#theme_boost_union_look_general" "css_element"
    And "Set dark mode in Boost" "link" should exist in the "#theme_boost_union_look_general" "css_element"
    And "Set dark mode in Boost" "link" should appear before "Theme presets" "text"
    When I click on "Set dark mode in Boost" "link"
    Then "body#page-admin-setting-themesettingboost" "css_element" should exist
    And I should see "Enable colour modes"

  Scenario Outline: Setting: Show the status of the dark mode of Boost Core in Boost Union
    Given the following config values are set as admin:
      | config            | value   | plugin      |
      | enablecolourmodes | <value> | theme_boost |
    When I log in as "admin"
    And I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "General settings" "link" in the "#adminsettings .nav-tabs" "css_element"
    # The status is shown next to the button within an input group.
    Then I should see "Dark mode is currently <status>" in the "#theme_boost_union_look_general .input-group .theme-boost-union-darkmodestatus" "css_element"
    And ".theme-boost-union-darkmodestatus .badge.<shouldclass>" "css_element" should exist in the "#theme_boost_union_look_general" "css_element"
    And ".theme-boost-union-darkmodestatus .badge.<shouldnotclass>" "css_element" should not exist in the "#theme_boost_union_look_general" "css_element"
    And "Set dark mode in Boost" "link" should appear before ".theme-boost-union-darkmodestatus" "css_element"

    Examples:
      | value | status   | shouldclass     | shouldnotclass  |
      | 1     | Enabled  | text-bg-success | text-bg-info    |
      | 0     | Disabled | text-bg-info    | text-bg-success |

  Scenario Outline: Setting: Show the currently active theme preset of Boost Core in Boost Union
    Given the following config values are set as admin:
      | config | value   | plugin      |
      | preset | <value> | theme_boost |
    When I log in as "admin"
    And I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "General settings" "link" in the "#adminsettings .nav-tabs" "css_element"
    # The status is shown next to the button within an input group.
    Then I should see "The theme preset is currently <value>" in the "#theme_boost_union_look_general .input-group .theme-boost-union-presetstatus" "css_element"
    And ".theme-boost-union-presetstatus .badge.text-bg-secondary" "css_element" should exist in the "#theme_boost_union_look_general" "css_element"
    And "Set theme preset in Boost" "link" should appear before ".theme-boost-union-presetstatus" "css_element"

    Examples:
      | value        |
      | default.scss |
      | plain.scss   |

  @javascript @_file_upload
  Scenario: Setting: Inherit theme preset from Boost Core to Boost Union
    When I log in as "admin"
    And I navigate to "Appearance > Themes" in site administration
    And I click on "#theme-settings-boost" "css_element" in the "#theme-card-boost" "css_element"
    And I click on "General settings" "link" in the "#adminsettings .nav-tabs" "css_element"
    # We upload a preset which hides the heading in the page header.
    # This is just to make it easy to detect the effect of the preset.
    And I upload "theme/boost_union/tests/fixtures/preset.scss" file to "Additional theme preset files" filemanager
    And I click on "Save changes" "button"
    # We set the preset setting directly instead of picking it in the settings form.
    # Saving the settings form validates the preset by compiling the whole theme SCSS which might take so long
    # that the following steps would race with the still running save request.
    And the following config values are set as admin:
      | config | value       | plugin      |
      | preset | preset.scss | theme_boost |
    And the theme cache is purged and the theme is reloaded
    # We open an admin settings page before we go to the course page.
    # Boost Union does not serve its fallback CSS to admin settings pages (see config.php) but compiles the theme
    # CSS right away. Otherwise, the course page would be served with the outdated fallback CSS from before the
    # preset change.
    # At the same time, we check there that the uploaded preset is shown as currently active theme preset.
    And I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "General settings" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then I should see "The theme preset is currently preset.scss" in the "#theme_boost_union_look_general .theme-boost-union-presetstatus" "css_element"
    When I am on "Course 1" course homepage
    Then I should not see "Course 1" in the "#page-header .page-header-headings" "css_element"
