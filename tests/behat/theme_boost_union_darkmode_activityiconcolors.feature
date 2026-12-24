@theme @theme_boost_union @theme_boost_union_darkmode @theme_boost_union_darkmode_activityiconcolors
Feature: Supporting the dark mode of Moodle core in the theme_boost_union plugin, covering the activity icon colors in dark mode
  In order to use the features
  As admin
  I need to be able to configure dark mode variants of the activity icon colors

  Background:
    Given the following "categories" exist:
      | name  | category | idnumber |
      | Cat 1 | 0        | CAT1     |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | CAT1     |

  @javascript
  Scenario Outline: Setting: Activity icon colors - Set a color and its dark mode variant
    Given the following config values are set as admin:
      | config                              | value        | plugin            |
      | activityiconcolorassessment         | <lightvalue> | theme_boost_union |
      | activityiconcolorassessmentdarkmode | <darkvalue>  | theme_boost_union |
      | enablecolourmodes                   | 1            | theme_boost       |
      | defaultcolourmode                   | <colourmode> | theme_boost       |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I turn editing mode on
    And I click on "Add content" "button" in the "New section" "section"
    And I click on "Activity or resource" "button" in the "New section" "section"
    # First, we test that the other filter is _not_ set.
    Then DOM element "[data-region=chooser-container] [data-internal=assign] .activityiconcontainer img" should not have a CSS filter close to hex color "<otherhex>"
    # And then we test if the applied filter is close enough to the hex color.
    And DOM element "[data-region=chooser-container] [data-internal=assign] .activityiconcontainer img" should have a CSS filter close enough to hex color "<expectedhex>"

    # We only test 1 out of 7 purpose types as all purpose types are handled with the same code and as the light mode colors
    # of all testable purpose types are covered in theme_boost_union_looksettings_activitybranding.feature already.
    Examples:
      | lightvalue | darkvalue | colourmode | expectedhex | otherhex |
      | #AA0000    | #FFFF00   | light      | #AA0000     | #FFFF00  |
      | #AA0000    | #FFFF00   | dark       | #FFFF00     | #AA0000  |

  @javascript
  Scenario Outline: Setting: Activity icon colors - Set a color, but not its dark mode variant (fallback to the color which Moodle core derives from the light mode color)
    Given the following config values are set as admin:
      | config                              | value        | plugin            |
      | activityiconcolorassessment         | <lightvalue> | theme_boost_union |
      | activityiconcolorassessmentdarkmode | <darkvalue>  | theme_boost_union |
      | enablecolourmodes                   | 1            | theme_boost       |
      | defaultcolourmode                   | <colourmode> | theme_boost       |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I turn editing mode on
    And I click on "Add content" "button" in the "New section" "section"
    And I click on "Activity or resource" "button" in the "New section" "section"
    # First, we test that the other filter is _not_ set.
    Then DOM element "[data-region=chooser-container] [data-internal=assign] .activityiconcontainer img" should not have a CSS filter close to hex color "<otherhex>"
    # And then we test if the applied filter is close enough to the hex color.
    And DOM element "[data-region=chooser-container] [data-internal=assign] .activityiconcontainer img" should have a CSS filter close enough to hex color "<expectedhex>"

    # Moodle core uses a lighter tint (30%) of the light mode color in dark mode.
    Examples:
      | lightvalue | darkvalue | colourmode | expectedhex | otherhex |
      | #AA0000    |           | dark       | #C44D4D     | #AA0000  |

  @javascript
  Scenario Outline: Setting: Activity icon colors - Set the dark mode variant of a color, but not the color itself (countercheck)
    Given the following config values are set as admin:
      | config                              | value        | plugin            |
      | activityiconcolorassessment         | <lightvalue> | theme_boost_union |
      | activityiconcolorassessmentdarkmode | <darkvalue>  | theme_boost_union |
      | enablecolourmodes                   | 1            | theme_boost       |
      | defaultcolourmode                   | <colourmode> | theme_boost       |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I turn editing mode on
    And I click on "Add content" "button" in the "New section" "section"
    And I click on "Activity or resource" "button" in the "New section" "section"
    # First, we test that the other filter is _not_ set.
    Then DOM element "[data-region=chooser-container] [data-internal=assign] .activityiconcontainer img" should not have a CSS filter close to hex color "<otherhex>"
    # And then we test if the applied filter is close enough to the hex color.
    And DOM element "[data-region=chooser-container] [data-internal=assign] .activityiconcontainer img" should have a CSS filter close enough to hex color "<expectedhex>"

    # The dark mode color is not used as there isn't a light mode color on the same level.
    # The expected color is the lighter tint (30%) which Moodle core derives from its default color (#f90086) in dark mode.
    Examples:
      | lightvalue | darkvalue | colourmode | expectedhex | otherhex |
      |            | #FFFF00   | dark       | #FB4DAA     | #FFFF00  |

  @javascript
  Scenario Outline: Setting: Activity icon colors - Set a color and its dark mode variant, but do not enable the dark mode (countercheck)
    Given the following config values are set as admin:
      | config                              | value   | plugin            |
      | activityiconcolorassessment         | #AA0000 | theme_boost_union |
      | activityiconcolorassessmentdarkmode | #FFFF00 | theme_boost_union |
      | enablecolourmodes                   | 0       | theme_boost       |
      | defaultcolourmode                   | dark    | theme_boost       |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I turn editing mode on
    And I click on "Add content" "button" in the "New section" "section"
    And I click on "Activity or resource" "button" in the "New section" "section"
    # First, we test that the other filter is _not_ set.
    Then DOM element "[data-region=chooser-container] [data-internal=assign] .activityiconcontainer img" should not have a CSS filter close to hex color "<otherhex>"
    # And then we test if the applied filter is close enough to the hex color.
    And DOM element "[data-region=chooser-container] [data-internal=assign] .activityiconcontainer img" should have a CSS filter close enough to hex color "<expectedhex>"

    Examples:
      | expectedhex | otherhex |
      | #AA0000     | #FFFF00  |

  @javascript
  Scenario Outline: Flavours: Activity icon colors - Set a color and its dark mode variant in a flavour and in the global settings
    Given the following config values are set as admin:
      | config                              | value         | plugin            |
      | activityiconcolorassessment         | <globallight> | theme_boost_union |
      | activityiconcolorassessmentdarkmode | <globaldark>  | theme_boost_union |
      | enablecolourmodes                   | 1             | theme_boost       |
      | defaultcolourmode                   | dark          | theme_boost       |
    And the theme cache is purged and the theme is reloaded
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_aicolassessment | look_aicolassessmentdarkmode |
      | My shiny new flavour | CAT1                  | <flavourlight>       | <flavourdark>                |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I turn editing mode on
    And I click on "Add content" "button" in the "New section" "section"
    And I click on "Activity or resource" "button" in the "New section" "section"
    # First, we test that the other filter is _not_ set.
    Then DOM element "[data-region=chooser-container] [data-internal=assign] .activityiconcontainer img" should not have a CSS filter close to hex color "<otherhex>"
    # And then we test if the applied filter is close enough to the hex color.
    And DOM element "[data-region=chooser-container] [data-internal=assign] .activityiconcontainer img" should have a CSS filter close enough to hex color "<expectedhex>"

    # The examples cover these cases:
    # 1. The flavour has both colors: The dark mode color of the flavour is used (with the global colors being overridden).
    # 2. The flavour has both colors: The dark mode color of the flavour is used (with the global colors not having been set before).
    # 3. The flavour has just a light mode color: Moodle core derives the dark mode color from the light mode color of the flavour,
    #    the global dark mode color is not used as fallback.
    # 4. The flavour has just a dark mode color: It is not used, the global dark mode color is served properly.
    # 5. The flavour does not have any color: The global dark mode color is served properly.
    Examples:
      | globallight | globaldark | flavourlight | flavourdark | expectedhex | otherhex |
      | #AA0000     | #FFFF00    | #0000AA      | #00FFFF     | #00FFFF     | #FFFF00  |
      |             |            | #0000AA      | #00FFFF     | #00FFFF     | #FB4DAA  |
      | #AA0000     | #FFFF00    | #0000AA      |             | #4D4DC4     | #FFFF00  |
      | #AA0000     | #FFFF00    |              | #00FFFF     | #FFFF00     | #00FFFF  |
      | #AA0000     | #FFFF00    |              |             | #FFFF00     | #AA0000  |

  @javascript
  Scenario Outline: Setting: Activity icon purposes - Use the dark mode activity icon color of the new purpose if the purpose of an activity is changed
    Given the following "activities" exist:
      | activity | name       | course | idnumber |
      | forum    | Test forum | C1     | forum1   |
      | wiki     | Test wiki  | C1     | wiki1    |
    And the following config values are set as admin:
      | config                                 | value          | plugin            |
      | activitypurposeforum                   | content        | theme_boost_union |
      | activityiconcolorcollaboration         | #AA00AA        | theme_boost_union |
      | activityiconcolorcollaborationdarkmode | #FFEE00        | theme_boost_union |
      | activityiconcolorcontent               | <contentlight> | theme_boost_union |
      | activityiconcolorcontentdarkmode       | <contentdark>  | theme_boost_union |
      | enablecolourmodes                      | 1              | theme_boost       |
      | defaultcolourmode                      | dark           | theme_boost       |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # The wiki keeps its collaboration purpose and gets the dark mode color of this purpose.
    Then DOM element ".activity.modtype_wiki .activityiconcontainer.courseicon img" should have a CSS filter close enough to hex color "#FFEE00"
    # The forum is not a collaboration activity anymore, it must not get the dark mode color of this purpose.
    And DOM element ".activity.modtype_forum .activityiconcontainer.courseicon img" should not have a CSS filter close to hex color "#FFEE00"
    # Instead, it gets the dark mode color of the content purpose
    # (which is the lighter tint of the light mode color from Moodle core if there isn't a dark mode color configured).
    And DOM element ".activity.modtype_forum .activityiconcontainer.courseicon img" should have a CSS filter close enough to hex color "<forumhex>"

    Examples:
      | contentlight | contentdark | forumhex |
      |              |             | #4DB8C6  |
      | #0000AA      |             | #4D4DC4  |
      | #112233      | #FF8800     | #FF8800  |
