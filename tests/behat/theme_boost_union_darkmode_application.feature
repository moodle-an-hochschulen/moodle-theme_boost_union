@theme @theme_boost_union @theme_boost_union_darkmode @theme_boost_union_darkmode_application
Feature: Supporting the dark mode of Moodle core in the theme_boost_union plugin, covering the application of the color mode
  In order to use the features
  As admin
  I need to be sure that the dark mode variants are applied regardless of the way the dark mode is triggered in Moodle core

  # Moodle core determines the color mode of a page in two ways: By the default color mode of the site (which is used
  # for logged-out users and for users who did not choose a color mode themselves) and by the color mode which a user
  # has chosen in the user menu (which is stored as user preference and which wins over the default color mode).
  # All other dark mode feature files trigger the dark mode with the default color mode of the site only.
  # This feature file verifies with two examples (the compact logo and the brand color) that both ways apply the
  # dark mode variants properly.

  Background:
    Given the following "categories" exist:
      | name  | category | idnumber |
      | Cat 1 | 0        | CAT1     |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | CAT1     |

  @javascript
  Scenario Outline: Color mode application: Compact logo - Apply the color mode based on the default color mode of the site
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                         |
      | logocompact         | theme/boost_union/tests/fixtures/moodlelogo.png  |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config            | value        | plugin      |
      | enablecolourmodes | 1            | theme_boost |
      | defaultcolourmode | <colourmode> | theme_boost |
    When I log in as "admin"
    Then ".navbar .logo:not(.logodarkmode)" "css_element" <lightshould> be visible
    And ".navbar .logo.logodarkmode" "css_element" <darkshould> be visible

    Examples:
      | colourmode | lightshould | darkshould |
      | light      | should      | should not |
      | dark       | should not  | should     |

  @javascript
  Scenario Outline: Color mode application: Compact logo - Apply the color mode based on the color mode which the user has chosen
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                         |
      | logocompact         | theme/boost_union/tests/fixtures/moodlelogo.png  |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config            | value               | plugin      |
      | enablecolourmodes | 1                   | theme_boost |
      | defaultcolourmode | <defaultcolourmode> | theme_boost |
    And the following "user preferences" exist:
      | user  | preference             | value            |
      | admin | theme_boost_colourmode | <usercolourmode> |
    When I log in as "admin"
    # The color mode which the user has chosen wins over the default color mode of the site.
    Then ".navbar .logo:not(.logodarkmode)" "css_element" <lightshould> be visible
    And ".navbar .logo.logodarkmode" "css_element" <darkshould> be visible

    Examples:
      | defaultcolourmode | usercolourmode | lightshould | darkshould |
      | dark              | light          | should      | should not |
      | light             | dark           | should not  | should     |

  @javascript
  Scenario Outline: Color mode application: Brand color - Apply the color mode based on the default color mode of the site
    Given the following config values are set as admin:
      | config             | value        | plugin            |
      | brandcolor         | #7A0000      | theme_boost_union |
      | brandcolordarkmode | #00FF00      | theme_boost_union |
      | enablecolourmodes  | 1            | theme_boost       |
      | defaultcolourmode  | <colourmode> | theme_boost       |
    And the following "activities" exist:
      | activity | name      | intro                                                           | course |
      | label    | Label one | <span class="mytestprimary text-primary">My primary text</span> | C1     |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My primary text"
    Then DOM element ".mytestprimary" should have computed style "color" "<expectedcolor>"

    Examples:
      | colourmode | expectedcolor  |
      | light      | rgb(122, 0, 0) |
      | dark       | rgb(0, 255, 0) |

  @javascript
  Scenario Outline: Color mode application: Brand color - Apply the color mode based on the color mode which the user has chosen
    Given the following config values are set as admin:
      | config             | value               | plugin            |
      | brandcolor         | #7A0000             | theme_boost_union |
      | brandcolordarkmode | #00FF00             | theme_boost_union |
      | enablecolourmodes  | 1                   | theme_boost       |
      | defaultcolourmode  | <defaultcolourmode> | theme_boost       |
    And the following "user preferences" exist:
      | user  | preference             | value            |
      | admin | theme_boost_colourmode | <usercolourmode> |
    And the following "activities" exist:
      | activity | name      | intro                                                           | course |
      | label    | Label one | <span class="mytestprimary text-primary">My primary text</span> | C1     |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My primary text"
    # The color mode which the user has chosen wins over the default color mode of the site.
    Then DOM element ".mytestprimary" should have computed style "color" "<expectedcolor>"

    Examples:
      | defaultcolourmode | usercolourmode | expectedcolor  |
      | dark              | light          | rgb(122, 0, 0) |
      | light             | dark           | rgb(0, 255, 0) |
