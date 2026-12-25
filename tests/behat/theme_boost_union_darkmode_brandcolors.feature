@theme @theme_boost_union @theme_boost_union_darkmode @theme_boost_union_darkmode_brandcolors
Feature: Supporting the dark mode of Moodle core in the theme_boost_union plugin, covering the brand colors in dark mode
  In order to use the features
  As admin
  I need to be able to configure dark mode variants of the brand color, the link color, the button color and the Bootstrap colors

  Background:
    Given the following "categories" exist:
      | name  | category | idnumber |
      | Cat 1 | 0        | CAT1     |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | CAT1     |

  @javascript
  Scenario Outline: Setting: Brand colors - Set a color and its dark mode variant
    Given the following config values are set as admin:
      | config            | value        | plugin            |
      | <setting>         | <lightvalue> | theme_boost_union |
      | <setting>darkmode | <darkvalue>  | theme_boost_union |
      | enablecolourmodes | 1            | theme_boost       |
      | defaultcolourmode | <colourmode> | theme_boost       |
    And the following "activities" exist:
      | activity | name        | intro                                                               | course |
      | label    | Label one   | <span class="mytestprimary text-primary">My primary text</span>     | C1     |
      | label    | Label two   | <span class="mytestsuccess text-success">My success text</span>     | C1     |
      | label    | Label three | <span class="mytestinfo text-info">My info text</span>              | C1     |
      | label    | Label four  | <span class="mytestwarning text-warning">My warning text</span>     | C1     |
      | label    | Label five  | <span class="mytestdanger text-danger">My danger text</span>        | C1     |
      | label    | Label six   | <a href="#" class="mytestlink">My test link</a>                     | C1     |
      | label    | Label seven | <a href="#" class="mytestbutton btn btn-primary">My test button</a> | C1     |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test link"
    Then DOM element "<element>" should have computed style "<style>" "<expectedcolor>"

    # A dark mode color is used exactly as it is set, it is not lightened to be readable on dark backgrounds
    # (in contrast to a light mode color which is lightened by Moodle core in dark mode). The last three examples verify
    # this with dark mode colors which are too dark to be readable on dark backgrounds.
    Examples:
      | setting               | lightvalue | darkvalue | colourmode | element        | style            | expectedcolor      |
      | brandcolor            | #7A0000    | #00FF00   | light      | .mytestprimary | color            | rgb(122, 0, 0)     |
      | brandcolor            | #7A0000    | #00FF00   | dark       | .mytestprimary | color            | rgb(0, 255, 0)     |
      | linkcolor             | #0000AA    | #00FFFF   | dark       | .mytestlink    | color            | rgb(0, 255, 255)   |
      | buttonbrandcolor      | #333399    | #EEEEEE   | dark       | .mytestbutton  | background-color | rgb(238, 238, 238) |
      | bootstrapcolorsuccess | #005500    | #FFFF00   | dark       | .mytestsuccess | color            | rgb(255, 255, 0)   |
      | bootstrapcolorinfo    | #003366    | #99FFFF   | dark       | .mytestinfo    | color            | rgb(153, 255, 255) |
      | bootstrapcolorwarning | #664400    | #FFAA00   | dark       | .mytestwarning | color            | rgb(255, 170, 0)   |
      | bootstrapcolordanger  | #660000    | #FF8888   | dark       | .mytestdanger  | color            | rgb(255, 136, 136) |
      | brandcolor            | #7A0000    | #003300   | dark       | .mytestprimary | color            | rgb(0, 51, 0)      |
      | linkcolor             | #0000AA    | #330033   | dark       | .mytestlink    | color            | rgb(51, 0, 51)     |
      | bootstrapcolorsuccess | #005500    | #333300   | dark       | .mytestsuccess | color            | rgb(51, 51, 0)     |

  @javascript
  Scenario Outline: Setting: Brand colors - Set a color, but not its dark mode variant (fallback to the color which Moodle core derives from the light mode color)
    Given the following config values are set as admin:
      | config            | value        | plugin            |
      | <setting>         | <lightvalue> | theme_boost_union |
      | <setting>darkmode | <darkvalue>  | theme_boost_union |
      | enablecolourmodes | 1            | theme_boost       |
      | defaultcolourmode | <colourmode> | theme_boost       |
    And the following "activities" exist:
      | activity | name        | intro                                                               | course |
      | label    | Label one   | <span class="mytestprimary text-primary">My primary text</span>     | C1     |
      | label    | Label two   | <span class="mytestsuccess text-success">My success text</span>     | C1     |
      | label    | Label three | <span class="mytestinfo text-info">My info text</span>              | C1     |
      | label    | Label four  | <span class="mytestwarning text-warning">My warning text</span>     | C1     |
      | label    | Label five  | <span class="mytestdanger text-danger">My danger text</span>        | C1     |
      | label    | Label six   | <a href="#" class="mytestlink">My test link</a>                     | C1     |
      | label    | Label seven | <a href="#" class="mytestbutton btn btn-primary">My test button</a> | C1     |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test link"
    Then DOM element "<element>" should have computed style "<style>" "<expectedcolor>"

    # Moodle core lightens the light mode color until it is readable on dark backgrounds.
    # The color of buttons is an exception, Moodle core uses it unchanged in dark mode.
    Examples:
      | setting               | lightvalue | darkvalue | colourmode | element        | style            | expectedcolor      |
      | brandcolor            | #7A0000    |           | dark       | .mytestprimary | color            | rgb(202, 153, 153) |
      | linkcolor             | #0000AA    |           | dark       | .mytestlink    | color            | rgb(166, 166, 225) |
      | buttonbrandcolor      | #333399    |           | dark       | .mytestbutton  | background-color | rgb(51, 51, 153)   |
      | bootstrapcolorsuccess | #005500    |           | dark       | .mytestsuccess | color            | rgb(140, 179, 140) |

  @javascript
  Scenario Outline: Setting: Brand colors - Set the dark mode variant of a color, but not the color itself (countercheck)
    Given the following config values are set as admin:
      | config            | value        | plugin            |
      | <setting>         | <lightvalue> | theme_boost_union |
      | <setting>darkmode | <darkvalue>  | theme_boost_union |
      | enablecolourmodes | 1            | theme_boost       |
      | defaultcolourmode | <colourmode> | theme_boost       |
    And the following "activities" exist:
      | activity | name        | intro                                                               | course |
      | label    | Label one   | <span class="mytestprimary text-primary">My primary text</span>     | C1     |
      | label    | Label two   | <span class="mytestsuccess text-success">My success text</span>     | C1     |
      | label    | Label three | <span class="mytestinfo text-info">My info text</span>              | C1     |
      | label    | Label four  | <span class="mytestwarning text-warning">My warning text</span>     | C1     |
      | label    | Label five  | <span class="mytestdanger text-danger">My danger text</span>        | C1     |
      | label    | Label six   | <a href="#" class="mytestlink">My test link</a>                     | C1     |
      | label    | Label seven | <a href="#" class="mytestbutton btn btn-primary">My test button</a> | C1     |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test link"
    Then DOM element "<element>" should have computed style "<style>" "<expectedcolor>"

    # The dark mode color is not used as there isn't a light mode color on the same level.
    # The expected colors are the colors which Moodle core derives from its default colors in dark mode.
    Examples:
      | setting               | lightvalue | darkvalue | colourmode | element        | style            | expectedcolor      |
      | brandcolor            |            | #00FF00   | dark       | .mytestprimary | color            | rgb(123, 174, 220) |
      | linkcolor             |            | #00FFFF   | dark       | .mytestlink    | color            | rgb(123, 174, 220) |
      | buttonbrandcolor      |            | #EEEEEE   | dark       | .mytestbutton  | background-color | rgb(15, 108, 191)  |
      | bootstrapcolorsuccess |            | #FFFF00   | dark       | .mytestsuccess | color            | rgb(134, 175, 132) |

  @javascript
  Scenario: Setting: Brand colors - Set a color and its dark mode variant, but do not enable the dark mode (countercheck)
    Given the following config values are set as admin:
      | config             | value   | plugin            |
      | brandcolor         | #7A0000 | theme_boost_union |
      | brandcolordarkmode | #00FF00 | theme_boost_union |
      | enablecolourmodes  | 0       | theme_boost       |
      | defaultcolourmode  | dark    | theme_boost       |
    And the following "activities" exist:
      | activity | name        | intro                                                               | course |
      | label    | Label one   | <span class="mytestprimary text-primary">My primary text</span>     | C1     |
      | label    | Label two   | <span class="mytestsuccess text-success">My success text</span>     | C1     |
      | label    | Label three | <span class="mytestinfo text-info">My info text</span>              | C1     |
      | label    | Label four  | <span class="mytestwarning text-warning">My warning text</span>     | C1     |
      | label    | Label five  | <span class="mytestdanger text-danger">My danger text</span>        | C1     |
      | label    | Label six   | <a href="#" class="mytestlink">My test link</a>                     | C1     |
      | label    | Label seven | <a href="#" class="mytestbutton btn btn-primary">My test button</a> | C1     |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test link"
    Then DOM element ".mytestprimary" should have computed style "color" "rgb(122, 0, 0)"

  @javascript
  Scenario Outline: Setting: Brand colors - Use the dark mode brand color for links (as long as there is no dedicated light mode link color), but not for primary buttons
    Given the following config values are set as admin:
      | config             | value              | plugin            |
      | brandcolor         | #7A0000            | theme_boost_union |
      | brandcolordarkmode | #00CC44            | theme_boost_union |
      | linkcolor          | <linkcolor>        | theme_boost_union |
      | buttonbrandcolor   | <buttonbrandcolor> | theme_boost_union |
      | enablecolourmodes  | 1                  | theme_boost       |
      | defaultcolourmode  | dark               | theme_boost       |
    And the following "activities" exist:
      | activity | name        | intro                                                               | course |
      | label    | Label one   | <span class="mytestprimary text-primary">My primary text</span>     | C1     |
      | label    | Label two   | <span class="mytestsuccess text-success">My success text</span>     | C1     |
      | label    | Label three | <span class="mytestinfo text-info">My info text</span>              | C1     |
      | label    | Label four  | <span class="mytestwarning text-warning">My warning text</span>     | C1     |
      | label    | Label five  | <span class="mytestdanger text-danger">My danger text</span>        | C1     |
      | label    | Label six   | <a href="#" class="mytestlink">My test link</a>                     | C1     |
      | label    | Label seven | <a href="#" class="mytestbutton btn btn-primary">My test button</a> | C1     |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test link"
    # If there is a dedicated light mode link color, the link color in dark mode is the color which Moodle core derives from it.
    Then DOM element ".mytestlink" should have computed style "color" "<expectedlinkcolor>"
    # The primary buttons do not follow the dark mode brand color. Just like all other colored areas, they keep their
    # light mode color (the light mode brand color or the dedicated light mode button color) in dark mode.
    And DOM element ".mytestbutton" should have computed style "background-color" "<expectedbuttoncolor>"

    Examples:
      | linkcolor | buttonbrandcolor | expectedlinkcolor  | expectedbuttoncolor |
      |           |                  | rgb(0, 204, 68)    | rgb(122, 0, 0)      |
      | #0000AA   |                  | rgb(166, 166, 225) | rgb(122, 0, 0)      |
      |           | #333399          | rgb(0, 204, 68)    | rgb(51, 51, 153)    |

  @javascript
  Scenario: Setting: Brand colors - Derive the colors of tinted areas from the dark mode variant of a color
    Given the following config values are set as admin:
      | config                        | value   | plugin            |
      | brandcolor                    | #7A0000 | theme_boost_union |
      | brandcolordarkmode            | #005544 | theme_boost_union |
      | bootstrapcolorsuccess         | #005500 | theme_boost_union |
      | bootstrapcolorsuccessdarkmode | #11CC11 | theme_boost_union |
      | bootstrapcolorinfo            | #003366 | theme_boost_union |
      | bootstrapcolorinfodarkmode    | #33AAFF | theme_boost_union |
      | bootstrapcolorwarning         | #664400 | theme_boost_union |
      | bootstrapcolorwarningdarkmode | #FFAA00 | theme_boost_union |
      | bootstrapcolordanger          | #660000 | theme_boost_union |
      | bootstrapcolordangerdarkmode  | #FF5555 | theme_boost_union |
      | enablecolourmodes             | 1       | theme_boost       |
      | defaultcolourmode             | dark    | theme_boost       |
    And the following "activities" exist:
      | activity | name        | intro                                                                 | course |
      | label    | Label one   | <div class="mytestalertprimary alert alert-primary">My primary</div>  | C1     |
      | label    | Label two   | <div class="mytestalertsuccess alert alert-success">My success</div>  | C1     |
      | label    | Label three | <div class="mytestalertinfo alert alert-info">My info</div>           | C1     |
      | label    | Label four  | <div class="mytestalertwarning alert alert-warning">My warning</div>  | C1     |
      | label    | Label five  | <div class="mytestalertdanger alert alert-danger">My danger</div>     | C1     |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My primary"
    # The text within the tinted area uses the dark mode color exactly as it is set.
    Then DOM element ".mytestalertprimary" should have computed style "color" "rgb(0, 85, 68)"
    # The background color of the tinted area is the dark mode color which is shaded by 80%.
    And DOM element ".mytestalertprimary" should have computed style "background-color" "rgb(0, 17, 14)"
    # The border color of the tinted area is the dark mode color which is shaded by 40%.
    And DOM element ".mytestalertprimary" should have computed style "border-top-color" "rgb(0, 51, 41)"
    # And the same applies to the Bootstrap colors.
    And DOM element ".mytestalertsuccess" should have computed style "color" "rgb(17, 204, 17)"
    And DOM element ".mytestalertsuccess" should have computed style "background-color" "rgb(3, 41, 3)"
    And DOM element ".mytestalertsuccess" should have computed style "border-top-color" "rgb(10, 122, 10)"
    And DOM element ".mytestalertinfo" should have computed style "background-color" "rgb(10, 34, 51)"
    And DOM element ".mytestalertinfo" should have computed style "border-top-color" "rgb(31, 102, 153)"
    And DOM element ".mytestalertwarning" should have computed style "background-color" "rgb(51, 34, 0)"
    And DOM element ".mytestalertwarning" should have computed style "border-top-color" "rgb(153, 102, 0)"
    And DOM element ".mytestalertdanger" should have computed style "background-color" "rgb(51, 17, 17)"
    And DOM element ".mytestalertdanger" should have computed style "border-top-color" "rgb(153, 51, 51)"

  @javascript
  Scenario Outline: Setting: Brand colors - Lighten the dark mode variant of a color for the hover color of links, the focus ring and the borders of focused elements
    Given the following config values are set as admin:
      | config            | value        | plugin            |
      | <setting>         | <lightvalue> | theme_boost_union |
      | <setting>darkmode | <darkvalue>  | theme_boost_union |
      | enablecolourmodes | 1            | theme_boost       |
      | defaultcolourmode | dark         | theme_boost       |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # The colors are verified by means of the CSS custom properties which Moodle core uses for these elements.
    Then DOM element "html" should have computed style "<property>" "<expectedcolor>"

    # The dark mode colors are chosen in a way that they are too dark to be visible on dark backgrounds.
    # The link color is used exactly as it is set nevertheless, but the hover color of links (which has to reach a contrast
    # of 7:1), the focus ring and the borders of focused elements (which have to reach a contrast of 3:1) are lightened.
    Examples:
      | setting    | lightvalue | darkvalue | property                                 | expectedcolor             |
      | brandcolor | #7A0000    | #005544   | --bs-link-color                          | #005544                   |
      | brandcolor | #7A0000    | #005544   | --bs-link-hover-color                    | #bfd5d0                   |
      | brandcolor | #7A0000    | #005544   | --bs-focus-ring-color                    | rgba(128, 170, 162, 0.75) |
      | brandcolor | #7A0000    | #005544   | --mds-border-interactive-primary-default | #599185                   |
      | linkcolor  | #0000AA    | #550055   | --bs-link-color                          | #550055                   |
      | linkcolor  | #0000AA    | #550055   | --bs-link-hover-color                    | #dcd                      |

  @javascript
  Scenario Outline: Flavours: Brand colors - Set a color and its dark mode variant in a flavour and in the global settings
    Given the following config values are set as admin:
      | config             | value         | plugin            |
      | brandcolor         | <globallight> | theme_boost_union |
      | brandcolordarkmode | <globaldark>  | theme_boost_union |
      | enablecolourmodes  | 1             | theme_boost       |
      | defaultcolourmode  | dark          | theme_boost       |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_brandcolor | look_brandcolordarkmode |
      | My shiny new flavour | CAT1                  | <flavourlight>  | <flavourdark>           |
    And the following "activities" exist:
      | activity | name        | intro                                                               | course |
      | label    | Label one   | <span class="mytestprimary text-primary">My primary text</span>     | C1     |
      | label    | Label two   | <span class="mytestsuccess text-success">My success text</span>     | C1     |
      | label    | Label three | <span class="mytestinfo text-info">My info text</span>              | C1     |
      | label    | Label four  | <span class="mytestwarning text-warning">My warning text</span>     | C1     |
      | label    | Label five  | <span class="mytestdanger text-danger">My danger text</span>        | C1     |
      | label    | Label six   | <a href="#" class="mytestlink">My test link</a>                     | C1     |
      | label    | Label seven | <a href="#" class="mytestbutton btn btn-primary">My test button</a> | C1     |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test link"
    Then DOM element ".mytestprimary" should have computed style "color" "<expectedcolor>"

    # We only test the brand color here and not the link color, the button color and the Bootstrap colors as well, as the
    # fallbacks between the flavour and the global settings are handled with the same code for all of these colors.
    # The examples cover these cases:
    # 1. The flavour has both colors: The dark mode color of the flavour is used (with the global colors being overridden).
    # 2. The flavour has both colors: The dark mode color of the flavour is used (with the global colors not having been set before).
    # 3. The flavour has just a light mode color: Moodle core derives the dark mode color from the light mode color of the flavour,
    #    the global dark mode color is not used as fallback.
    # 4. The flavour has just a dark mode color: It is not used, the global dark mode color is served properly.
    # 5. The flavour does not have any color: The global dark mode color is served properly.
    Examples:
      | globallight | globaldark | flavourlight | flavourdark | expectedcolor      |
      | #7A0000     | #00FF00    | #0000AA      | #FFFF00     | rgb(255, 255, 0)   |
      |             |            | #0000AA      | #FFFF00     | rgb(255, 255, 0)   |
      | #7A0000     | #00FF00    | #0000AA      |             | rgb(166, 166, 225) |
      | #7A0000     | #00FF00    |              | #FFFF00     | rgb(0, 255, 0)     |
      | #7A0000     | #00FF00    |              |             | rgb(0, 255, 0)     |
