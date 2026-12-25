@theme @theme_boost_union @theme_boost_union_darkmode @theme_boost_union_darkmode_flags
Feature: Supporting the dark mode of Moodle core in the theme_boost_union plugin, covering the flags within the dark mode tabs of the settings
  In order to use the features
  As admin
  I need to see within the dark mode tabs if a value is set for a light mode setting and for its dark mode variant

  @javascript
  Scenario Outline: Flag the dark mode tabs of a color setting with the colors which are set when the page is loaded
    Given the following config values are set as admin:
      | config             | value        | plugin            |
      | brandcolor         | <lightvalue> | theme_boost_union |
      | brandcolordarkmode | <darkvalue>  | theme_boost_union |
    And I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then "#admin-brandcolor-darkmodetabs-light-tab .theme-boost-union-darkmodeset-color" "css_element" <lightshould> be visible
    And "#admin-brandcolor-darkmodetabs-dark-tab .theme-boost-union-darkmodeset-color" "css_element" <darkshould> be visible
    # A color setting is never flagged with the icon as long as it holds a valid color.
    And "#admin-brandcolor-darkmodetabs-light-tab [data-region=darkmodeset-icon]" "css_element" should not be visible
    And "#admin-brandcolor-darkmodetabs-dark-tab [data-region=darkmodeset-icon]" "css_element" should not be visible
    And DOM element "#admin-brandcolor-darkmodetabs-light-tab .theme-boost-union-darkmodeset-color" should have computed style "background-color" "<lightcolor>"
    And DOM element "#admin-brandcolor-darkmodetabs-dark-tab .theme-boost-union-darkmodeset-color" should have computed style "background-color" "<darkcolor>"

    Examples:
      | lightvalue | darkvalue | lightshould | darkshould | lightcolor       | darkcolor        |
      |            |           | should not  | should not | rgba(0, 0, 0, 0) | rgba(0, 0, 0, 0) |
      | #FF0000    |           | should      | should not | rgb(255, 0, 0)   | rgba(0, 0, 0, 0) |
      |            | #00FF00   | should not  | should     | rgba(0, 0, 0, 0) | rgb(0, 255, 0)   |
      | #FF0000    | #00FF00   | should      | should     | rgb(255, 0, 0)   | rgb(0, 255, 0)   |

  @javascript
  Scenario: Update the flags of the dark mode tabs of a color setting as soon as a color is set, changed or removed on the page
    Given I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then "#admin-brandcolor-darkmodetabs-light-tab .theme-boost-union-darkmodeset-color" "css_element" should not be visible
    And "#admin-brandcolor-darkmodetabs-dark-tab .theme-boost-union-darkmodeset-color" "css_element" should not be visible
    # Set a color in the light mode tab.
    When I set the field "s_theme_boost_union_brandcolor" to "#FF0000"
    Then "#admin-brandcolor-darkmodetabs-light-tab .theme-boost-union-darkmodeset-color" "css_element" should be visible
    And DOM element "#admin-brandcolor-darkmodetabs-light-tab .theme-boost-union-darkmodeset-color" should have computed style "background-color" "rgb(255, 0, 0)"
    And "#admin-brandcolor-darkmodetabs-dark-tab .theme-boost-union-darkmodeset-color" "css_element" should not be visible
    # Change the color in the light mode tab.
    When I set the field "s_theme_boost_union_brandcolor" to "#0000FF"
    Then DOM element "#admin-brandcolor-darkmodetabs-light-tab .theme-boost-union-darkmodeset-color" should have computed style "background-color" "rgb(0, 0, 255)"
    # Set a color in the dark mode tab.
    When I click on "#admin-brandcolor-darkmodetabs-dark-tab" "css_element"
    And I set the field "s_theme_boost_union_brandcolordarkmode" to "#00FF00"
    Then "#admin-brandcolor-darkmodetabs-dark-tab .theme-boost-union-darkmodeset-color" "css_element" should be visible
    And DOM element "#admin-brandcolor-darkmodetabs-dark-tab .theme-boost-union-darkmodeset-color" should have computed style "background-color" "rgb(0, 255, 0)"
    And "#admin-brandcolor-darkmodetabs-light-tab .theme-boost-union-darkmodeset-color" "css_element" should be visible
    # Set a value which is not a valid color in the dark mode tab. The tab is flagged with the invalid icon then.
    When I set the field "s_theme_boost_union_brandcolordarkmode" to "nonsense"
    Then "#admin-brandcolor-darkmodetabs-dark-tab [data-region=darkmodeset-invalid]" "css_element" should be visible
    And "#admin-brandcolor-darkmodetabs-dark-tab .theme-boost-union-darkmodeset-color" "css_element" should not be visible
    And "#admin-brandcolor-darkmodetabs-dark-tab [data-region=darkmodeset-icon]" "css_element" should not be visible
    # Set a valid color in the dark mode tab again.
    When I set the field "s_theme_boost_union_brandcolordarkmode" to "#00FF00"
    Then "#admin-brandcolor-darkmodetabs-dark-tab [data-region=darkmodeset-invalid]" "css_element" should not be visible
    And "#admin-brandcolor-darkmodetabs-dark-tab .theme-boost-union-darkmodeset-color" "css_element" should be visible
    # Remove the color in the dark mode tab.
    When I set the field "s_theme_boost_union_brandcolordarkmode" to ""
    Then "#admin-brandcolor-darkmodetabs-dark-tab .theme-boost-union-darkmodeset-color" "css_element" should not be visible
    And "#admin-brandcolor-darkmodetabs-dark-tab [data-region=darkmodeset-icon]" "css_element" should not be visible
    And "#admin-brandcolor-darkmodetabs-dark-tab [data-region=darkmodeset-invalid]" "css_element" should not be visible
    # Remove the color in the light mode tab.
    When I click on "#admin-brandcolor-darkmodetabs-light-tab" "css_element"
    And I set the field "s_theme_boost_union_brandcolor" to ""
    Then "#admin-brandcolor-darkmodetabs-light-tab .theme-boost-union-darkmodeset-color" "css_element" should not be visible
    And "#admin-brandcolor-darkmodetabs-light-tab [data-region=darkmodeset-icon]" "css_element" should not be visible

  @javascript @_file_upload
  Scenario: Flag the dark mode tabs of a logo setting with an icon as soon as a logo is uploaded
    Given I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then "#admin-logo-darkmodetabs-light-tab [data-region=darkmodeset-icon]" "css_element" should not be visible
    And "#admin-logo-darkmodetabs-dark-tab [data-region=darkmodeset-icon]" "css_element" should not be visible
    # Upload a logo in the light mode tab.
    When I upload "theme/boost_union/tests/fixtures/moodlelogo.png" file to "Logo" filemanager
    Then "#admin-logo-darkmodetabs-light-tab [data-region=darkmodeset-icon]" "css_element" should be visible
    # A logo setting is never flagged with a color.
    And "#admin-logo-darkmodetabs-light-tab .theme-boost-union-darkmodeset-color" "css_element" should not be visible
    And "#admin-logo-darkmodetabs-dark-tab [data-region=darkmodeset-icon]" "css_element" should not be visible
    # Upload a logo in the dark mode tab.
    When I click on "#admin-logo-darkmodetabs-dark-tab" "css_element"
    And I upload "theme/boost_union/tests/fixtures/moodlelogo.png" file to "Logo (Dark mode)" filemanager
    Then "#admin-logo-darkmodetabs-dark-tab [data-region=darkmodeset-icon]" "css_element" should be visible
    And "#admin-logo-darkmodetabs-dark-tab .theme-boost-union-darkmodeset-color" "css_element" should not be visible
    And "#admin-logo-darkmodetabs-light-tab [data-region=darkmodeset-icon]" "css_element" should be visible

  @javascript
  Scenario: Flag the dark mode tabs of a logo setting with an icon when the page is loaded and remove the flag as soon as the logo is removed
    Given the following "theme_boost_union > setting files" exist:
      | filearea     | filepath                                         |
      | logo         | theme/boost_union/tests/fixtures/moodlelogo.png  |
      | logodarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then "#admin-logo-darkmodetabs-light-tab [data-region=darkmodeset-icon]" "css_element" should be visible
    And "#admin-logo-darkmodetabs-dark-tab [data-region=darkmodeset-icon]" "css_element" should be visible
    # Remove the logo in the light mode tab.
    # The file is deleted with single steps instead of the core step 'I delete "..." from "..." filemanager', as the core
    # step clicks the "Yes" button in the confirmation modal without waiting for the modal to be shown completely and is
    # flaky because of this. This is a workaround for MDL-91067 and can be reverted as soon as this is fixed in Moodle core.
    When I click on "moodlelogo.png" "link" in the "#admin-logo-darkmodetabs-light" "css_element"
    And I click on "Delete" "button" in the "Edit moodlelogo.png" "dialogue"
    And I click on "Yes" "button" in the "Confirm" "dialogue"
    Then "#admin-logo-darkmodetabs-light-tab [data-region=darkmodeset-icon]" "css_element" should not be visible
    And "#admin-logo-darkmodetabs-dark-tab [data-region=darkmodeset-icon]" "css_element" should be visible
    # Remove the logo in the dark mode tab.
    When I click on "#admin-logo-darkmodetabs-dark-tab" "css_element"
    And I click on "flavourlogo.png" "link" in the "#admin-logo-darkmodetabs-dark" "css_element"
    And I click on "Delete" "button" in the "Edit flavourlogo.png" "dialogue"
    And I click on "Yes" "button" in the "Confirm" "dialogue"
    Then "#admin-logo-darkmodetabs-dark-tab [data-region=darkmodeset-icon]" "css_element" should not be visible
