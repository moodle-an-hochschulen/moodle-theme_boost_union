@theme @theme_boost_union @theme_boost_union_flavourssettings @theme_boost_union_flavourssettings_look
Feature: Configuring the theme_boost_union plugin on the "Flavours" page, applying the look features
  In order to use the features
  As admin
  I need to be able to configure the theme Boost Union plugin

  Background:
    Given the following "categories" exist:
      | name   | category | idnumber |
      | Cat 1  | 0        | CAT1     |
    And the following "courses" exist:
      | fullname  | shortname | category |
      | Course 1  | C1        | CAT1     |

  # Unfortunately, this can't be tested with Behat yet as the full logo is not displayed anywhere outside the login page
  # However, the fact that the URL of the flavour's logo can be served is covered by the PHPUnit test
  # in tests/flavours_logo_url_test.php.
  # Scenario: Flavours: Logo - Upload a logo (with a global logo not having been uploaded before)

  # Unfortunately, this can't be tested with Behat yet as the full logo is not displayed anywhere outside the login page
  # Scenario: Flavours: Logo - Upload a logo (with a global logo being overridden)

  # Unfortunately, this can't be tested with Behat yet as the full logo is not displayed anywhere outside the login page
  # Scenario: Flavours: Logo - Do not upload a logo (with a global logo being served properly)

  Scenario: Flavours: Compact logo - Upload a compact logo (with a global compact logo not having been uploaded before)
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                  | filepath                                         |
      | My shiny new flavour | flavours_look_logocompact | theme/boost_union/tests/fixtures/flavourlogo.png |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # We can't check the uploaded image file visually, but we can verify that the compact logo is shipped from the theme_boost_union flavour filearea.
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/flavours_look_logocompact')][contains(@src, 'flavourlogo.png')]" "xpath_element" should exist

  Scenario: Flavours: Compact logo - Upload a compact logo (with a global compact logo being overridden)
    Given the following "theme_boost_union > setting files" exist:
      | filearea    | filepath                                        |
      | logocompact | theme/boost_union/tests/fixtures/moodlelogo.png |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                  | filepath                                         |
      | My shiny new flavour | flavours_look_logocompact | theme/boost_union/tests/fixtures/flavourlogo.png |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # We can't check the uploaded image file visually, but we can verify that the compact logo is shipped from the theme_boost_union flavour filearea.
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/flavours_look_logocompact')][contains(@src, 'flavourlogo.png')]" "xpath_element" should exist

  Scenario: Flavours: Compact logo - Do not upload a compact logo (with a global compact logo being served properly)
    Given the following "theme_boost_union > setting files" exist:
      | filearea    | filepath                                        |
      | logocompact | theme/boost_union/tests/fixtures/moodlelogo.png |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # We can't check the uploaded image file visually, but we can verify that the compact logo is shipped from the theme_boost_union global logo filearea.
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompact')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist

  Scenario: Setting: Compact logo - Upload a PNG compact logo and check that it is resized on the server-side
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                  | filepath                                         |
      | My shiny new flavour | flavours_look_logocompact | theme/boost_union/tests/fixtures/flavourlogo.png |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/flavours_look_logocompact/')][contains(@src, '/300x300/')][contains(@src, 'flavourlogo.png')]" "xpath_element" should exist

  Scenario: Setting: Compact logo - Upload a SVG compact logo and check that it is not resized on the server-side
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                  | filepath                                         |
      | My shiny new flavour | flavours_look_logocompact | theme/boost_union/tests/fixtures/flavourlogo.svg |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/flavours_look_logocompact/')][contains(@src, '/1/')][contains(@src, 'flavourlogo.svg')]" "xpath_element" should exist

  Scenario: Flavours: Favicon - Upload a favicon (with a global favicon not having been uploaded before)
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea              | filepath                                            |
      | My shiny new flavour | flavours_look_favicon | theme/boost_union/tests/fixtures/flavourfavicon.ico |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # We can't check the uploaded image file visually, but we can verify that the favicon is shipped from the theme_boost_union flavour filearea.
    Then "//head//link[contains(@rel, 'shortcut')][contains(@href, 'pluginfile.php/1/theme_boost_union/flavours_look_favicon')][contains(@href, 'flavourfavicon.ico')]" "xpath_element" should exist

  Scenario: Flavours: Favicon - Upload a favicon (with a global favicon being overridden)
    Given the following "theme_boost_union > setting files" exist:
      | filearea | filepath                                      |
      | favicon  | theme/boost_union/tests/fixtures/favicon.ico |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea              | filepath                                            |
      | My shiny new flavour | flavours_look_favicon | theme/boost_union/tests/fixtures/flavourfavicon.ico |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # We can't check the uploaded image file visually, but we can verify that the favicon is shipped from the theme_boost_union flavour filearea.
    Then "//head//link[contains(@rel, 'shortcut')][contains(@href, 'pluginfile.php/1/theme_boost_union/flavours_look_favicon')][contains(@href, 'flavourfavicon.ico')]" "xpath_element" should exist

  Scenario: Flavours: Favicon - Do not upload a favicon (with a global favicon being served properly)
    Given the following "theme_boost_union > setting files" exist:
      | filearea | filepath                                     |
      | favicon  | theme/boost_union/tests/fixtures/favicon.ico |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # We can't check the uploaded image file visually, but we can verify that the favicon is shipped from the theme_boost_union global favicon filearea.
    Then "//head//link[contains(@rel, 'shortcut')][contains(@href, 'pluginfile.php/1/theme_boost_union/favicon')][contains(@href, 'favicon.ico')]" "xpath_element" should exist

  @javascript
  Scenario: Flavours: Background image - Upload a background image (with a global background image not having been uploaded before)
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                      | filepath                                       |
      | My shiny new flavour | flavours_look_backgroundimage | theme/boost_union/tests/fixtures/login_bg2.png |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then DOM element "body" should have computed style "background-size" "cover"
    And DOM element "body" should have background image with file name "login_bg2.png"

  @javascript
  Scenario: Flavours: Background image - Upload a background image (with a global background image being overridden)
    Given the following "theme_boost_union > setting files" exist:
      | filearea        | filepath                                       |
      | backgroundimage | theme/boost_union/tests/fixtures/login_bg1.png |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                      | filepath                                       |
      | My shiny new flavour | flavours_look_backgroundimage | theme/boost_union/tests/fixtures/login_bg2.png |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then DOM element "body" should have computed style "background-size" "cover"
    And DOM element "body" should have background image with file name "login_bg2.png"

  @javascript
  Scenario: Flavours: Background image - Upload a background image (and do not show it on small screens, just like the global background image)
    Given the following "theme_boost_union > setting files" exist:
      | filearea        | filepath                                       |
      | backgroundimage | theme/boost_union/tests/fixtures/login_bg1.png |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                      | filepath                                       |
      | My shiny new flavour | flavours_look_backgroundimage | theme/boost_union/tests/fixtures/login_bg2.png |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # Boost core shows the global background image only on screens which are at least 768px wide.
    # The flavour background image has to behave the same way.
    And I change viewport size to "767x1024"
    Then DOM element "body" should have computed style "background-image" "none"
    And I change viewport size to "768x1024"
    And DOM element "body" should have background image with file name "login_bg2.png"

  @javascript
  Scenario: Flavours: Background image - Do not upload a background image (with a global background image being served properly)
    Given the following "theme_boost_union > setting files" exist:
      | filearea        | filepath                                       |
      | backgroundimage | theme/boost_union/tests/fixtures/login_bg1.png |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then DOM element "body" should have computed style "background-size" "cover"
    And DOM element "body" should have background image with file name "login_bg1.png"

  @javascript
  Scenario Outline: Flavours: Background image - Define the background image position (with a global setting not having been set before)
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_backgroundimagepos |
      | My shiny new flavour | CAT1                  | <position>              |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                      | filepath                                       |
      | My shiny new flavour | flavours_look_backgroundimage | theme/boost_union/tests/fixtures/login_bg1.png |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then DOM element "body" should have computed style "background-position" "<cssvalue>"

    # We do not want to burn too much CPU time by testing all available options. We just test one non-default value.
    Examples:
      | position      | cssvalue |
      | center center | 50% 50%  |

  @javascript
  Scenario Outline: Flavours: Background image - Define the background image position (with the global setting being overridden)
    Given the following config values are set as admin:
      | config                  | value            | plugin            |
      | backgroundimageposition | <globalposition> | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_backgroundimagepos |
      | My shiny new flavour | CAT1                  | <position>              |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                      | filepath                                       |
      | My shiny new flavour | flavours_look_backgroundimage | theme/boost_union/tests/fixtures/login_bg1.png |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then DOM element "body" should have computed style "background-position" "<cssvalue>"
    And DOM element "body" should not have computed style "background-position" "<shouldnotcssvalue>"

    # We do not want to burn too much CPU time by testing all available options. We just test one non-default value.
    Examples:
      | globalposition | position      | cssvalue | shouldnotcssvalue |
      | bottom right   | center center | 50% 50%  | 100% 100%         |

  @javascript
  Scenario Outline: Flavours: Background image - Do not define the background image position (with a global setting being served properly)
    Given the following config values are set as admin:
      | config                  | value      | plugin            |
      | backgroundimageposition | <position> | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_backgroundimagepos |
      | My shiny new flavour | CAT1                  | nochange                |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                      | filepath                                       |
      | My shiny new flavour | flavours_look_backgroundimage | theme/boost_union/tests/fixtures/login_bg1.png |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then DOM element "body" should have computed style "background-position" "<cssvalue>"

    # We do not want to burn too much CPU time by testing all available options. We just test one non-default value.
    Examples:
      | position      | cssvalue |
      | center center | 50% 50%  |

  @javascript
  Scenario: Flavours: Primary brand color - Set the primary brand color (with a global color not having been set before)
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_brandcolor |
      | My shiny new flavour | CAT1                  | #FF0000         |
    And the following "activities" exist:
      | activity | name      | intro                                                     | course |
      | label    | Label one | <span class="mytesttext text-primary">My test text</span> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test text"
    Then DOM element ".mytesttext" should have computed style "color" "rgb(255, 0, 0)"

  @javascript
  Scenario: Flavours: Primary brand color - Set the primary brand color (with the global setting being overridden)
    Given the following config values are set as admin:
      | config     | value   | plugin            |
      | brandcolor | #FFFFFF | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_brandcolor |
      | My shiny new flavour | CAT1                  | #FF0000         |
    And the following "activities" exist:
      | activity | name      | intro                                                     | course |
      | label    | Label one | <span class="mytesttext text-primary">My test text</span> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test text"
    Then DOM element ".mytesttext" should have computed style "color" "rgb(255, 0, 0)"

  @javascript
  Scenario: Flavours: Primary brand color - Do not set the primary brand color (with a global setting being served properly)
    Given the following config values are set as admin:
      | config     | value   | plugin            |
      | brandcolor | #FF0000 | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "activities" exist:
      | activity | name      | intro                                                     | course |
      | label    | Label one | <span class="mytesttext text-primary">My test text</span> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test text"
    Then DOM element ".mytesttext" should have computed style "color" "rgb(255, 0, 0)"

  @javascript
  Scenario Outline: Flavours: Branded gray tones - Enable branded gray tones (with no global setting being set before)
    Given the following config values are set as admin:
      | config     | value   | plugin            |
      | brandcolor | #FF0000 | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_brandedgraytones |
      | My shiny new flavour | CAT1                  | <brandedgraytones>    |
    And the following "activities" exist:
      | activity | name      | intro                                                       | course |
      | label    | Label one | <span class="mytesttext text-secondary">My test text</span> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test text"
    Then DOM element ".mytesttext" should have computed style "color" "<expectedcolor>"

    Examples:
      | brandedgraytones | expectedcolor      |
      | yes              | rgb(195, 182, 182) |
      | no               | rgb(206, 212, 218) |

  @javascript
  Scenario Outline: Flavours: Branded gray tones - Enable branded gray tones (with the global setting being overridden)
    Given the following config values are set as admin:
      | config           | value   | plugin            |
      | brandcolor       | #FF0000 | theme_boost_union |
      | brandedgraytones | no      | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_brandedgraytones |
      | My shiny new flavour | CAT1                  | <brandedgraytones>    |
    And the following "activities" exist:
      | activity | name      | intro                                                       | course |
      | label    | Label one | <span class="mytesttext text-secondary">My test text</span> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test text"
    Then DOM element ".mytesttext" should have computed style "color" "<expectedcolor>"

    Examples:
      | brandedgraytones | expectedcolor      |
      | yes              | rgb(195, 182, 182) |
      | no               | rgb(206, 212, 218) |

  @javascript
  Scenario Outline: Flavours: Branded gray tones - Do not change the branded gray tones setting (with a global setting being served properly)
    Given the following config values are set as admin:
      | config           | value              | plugin            |
      | brandcolor       | #FF0000            | theme_boost_union |
      | brandedgraytones | <brandedgraytones> | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_brandedgraytones |
      | My shiny new flavour | CAT1                  | nochange              |
    And the following "activities" exist:
      | activity | name      | intro                                                       | course |
      | label    | Label one | <span class="mytesttext text-secondary">My test text</span> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test text"
    Then DOM element ".mytesttext" should have computed style "color" "<expectedcolor>"

    Examples:
      | brandedgraytones | expectedcolor      |
      | yes              | rgb(195, 182, 182) |
      | no               | rgb(206, 212, 218) |

  @javascript
  Scenario: Flavours: Link color - Set the link color (with a global color not having been set before)
    Given the following config values are set as admin:
      | config     | value       | plugin            |
      | brandcolor | #FF0000     | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_linkcolor |
      | My shiny new flavour | CAT1                  | #00FF00        |
    And the following "activities" exist:
      | activity | name      | intro                                           | course |
      | label    | Label one | <a href="#" class="mytestlink">My test link</a> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test link"
    Then DOM element ".mytestlink" should have computed style "color" "rgb(0, 255, 0)"

  @javascript
  Scenario: Flavours: Link color - Set the link color (with the global setting being overridden)
    Given the following config values are set as admin:
      | config     | value   | plugin            |
      | brandcolor | #FF0000 | theme_boost_union |
      | linkcolor  | #FFFFFF | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_linkcolor |
      | My shiny new flavour | CAT1                  | #00FF00        |
    And the following "activities" exist:
      | activity | name      | intro                                           | course |
      | label    | Label one | <a href="#" class="mytestlink">My test link</a> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test link"
    Then DOM element ".mytestlink" should have computed style "color" "rgb(0, 255, 0)"

  @javascript
  Scenario: Flavours: Link color - Do not set the link color (with a global setting being served properly)
    Given the following config values are set as admin:
      | config     | value   | plugin            |
      | brandcolor | #FF0000 | theme_boost_union |
      | linkcolor  | #00FF00 | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "activities" exist:
      | activity | name      | intro                                           | course |
      | label    | Label one | <a href="#" class="mytestlink">My test link</a> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test link"
    Then DOM element ".mytestlink" should have computed style "color" "rgb(0, 255, 0)"

  @javascript
  Scenario: Flavours: Button brand color - Set the button brand color (with a global color not having been set before)
    Given the following config values are set as admin:
      | config     | value       | plugin            |
      | brandcolor | #FF0000     | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_buttonbrandcolor |
      | My shiny new flavour | CAT1                  | #00FF00               |
    And the following "activities" exist:
      | activity | name      | intro                                                               | course |
      | label    | Label one | <a href="#" class="mytestbutton btn btn-primary">My test button</a> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test button"
    Then DOM element ".mytestbutton" should have computed style "background-color" "rgb(0, 255, 0)"

  @javascript
  Scenario: Flavours: Button brand color - Set the button brand color (with the global setting being overridden)
    Given the following config values are set as admin:
      | config           | value   | plugin            |
      | brandcolor       | #FF0000 | theme_boost_union |
      | buttonbrandcolor | #FFFFFF | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_buttonbrandcolor |
      | My shiny new flavour | CAT1                  | #00FF00               |
    And the following "activities" exist:
      | activity | name      | intro                                                               | course |
      | label    | Label one | <a href="#" class="mytestbutton btn btn-primary">My test button</a> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test button"
    Then DOM element ".mytestbutton" should have computed style "background-color" "rgb(0, 255, 0)"

  @javascript
  Scenario: Flavours: Button brand color - Do not set the button brand color (with a global setting being served properly)
    Given the following config values are set as admin:
      | config           | value   | plugin            |
      | brandcolor       | #FF0000 | theme_boost_union |
      | buttonbrandcolor | #00FF00 | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "activities" exist:
      | activity | name      | intro                                                               | course |
      | label    | Label one | <a href="#" class="mytestbutton btn btn-primary">My test button</a> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test button"
    Then DOM element ".mytestbutton" should have computed style "background-color" "rgb(0, 255, 0)"

  @javascript
  Scenario Outline: Flavours: Bootstrap colors - Set the Bootstrap colors (with a global color not having been set before)
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_bootstrapcolor<type> |
      | My shiny new flavour | CAT1                  | <colorhex>                |
    And the following "activities" exist:
      | activity | name      | intro                                                    | course |
      | label    | Label one | <span class="mytesttext text-<type>">My test text</span> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test text"
    Then DOM element ".mytesttext" should have computed style "color" "<colorrgb>"

    Examples:
      | type    | colorhex | colorrgb         |
      | success | #FF0000  | rgb(255, 0, 0)   |
      | info    | #00FF00  | rgb(0, 255, 0)   |
      | warning | #0000FF  | rgb(0, 0, 255)   |
      | danger  | #FFFF00  | rgb(255, 255, 0) |

  @javascript
  Scenario Outline: Flavours: Bootstrap colors - Set the Bootstrap colors (with the global setting being overridden)
    Given the following config values are set as admin:
      | config               | value   | plugin            |
      | bootstrapcolor<type> | #FFFFFF | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_bootstrapcolor<type> |
      | My shiny new flavour | CAT1                  | <colorhex>                |
    And the following "activities" exist:
      | activity | name      | intro                                                    | course |
      | label    | Label one | <span class="mytesttext text-<type>">My test text</span> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test text"
    Then DOM element ".mytesttext" should have computed style "color" "<colorrgb>"

    # We only test 1 out of 4 color types as we have tested the rest already in the previous scenario.
    Examples:
      | type    | colorhex | colorrgb       |
      | success | #FF0000  | rgb(255, 0, 0) |

  @javascript
  Scenario Outline: Flavours: Bootstrap colors - Do not set the Bootstrap colors (with a global setting being served properly)
    Given the following config values are set as admin:
      | config               | value      | plugin            |
      | bootstrapcolor<type> | <colorhex> | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "activities" exist:
      | activity | name      | intro                                                    | course |
      | label    | Label one | <span class="mytesttext text-<type>">My test text</span> | C1     |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should see "My test text"
    Then DOM element ".mytesttext" should have computed style "color" "<colorrgb>"

    # We only test 1 out of 4 color types as we have tested the rest already in the previous scenario.
    Examples:
      | type    | colorhex | colorrgb       |
      | success | #FF0000  | rgb(255, 0, 0) |

  @javascript
  Scenario Outline: Flavours: Activity icon colors - Setting the color (with a global color not having been set before)
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_aicol<purposename> |
      | My shiny new flavour | CAT1                  | <colorhex>              |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I turn editing mode on
    And I click on "Add content" "button" in the "New section" "section"
    And I click on "Activity or resource" "button" in the "New section" "section"
    # First, we test that the default filter is _not_ set anymore.
    Then DOM element "[data-region=chooser-container] [data-internal=<modname>] .activityiconcontainer img" should not have a CSS filter close to hex color "<originalhex>"
    # And then we test if the applied filter is close enough to the hex color.
    And DOM element "[data-region=chooser-container] [data-internal=<modname>] .activityiconcontainer img" should have a CSS filter close enough to hex color "<colorhex>"

    # Unfortunately, we can only test 5 out of 7 purpose types as Moodle does does not ship with any activity with the
    # administration and interface types. But this should be an acceptable test coverage anyway.
    Examples:
      | purposename        | modname | colorhex | originalhex |
      | assessment         | assign  | #FFFF00  | #f90086     |
      | collaboration      | data    | #00FF00  | #5b40ff     |
      | communication      | choice  | #0000FF  | #eb6200     |
      | content            | book    | #FFFF00  | #0099ad     |
      | interactivecontent | lesson  | #00FFFF  | #8d3d1b     |

  @javascript
  Scenario Outline: Flavours: Activity icon colors - Setting the color (with the global setting being overridden)
    Given the following config values are set as admin:
      | config                         | value   | plugin            |
      | activityiconcolor<purposename> | #00FFFF | theme_boost_union |
    And the theme cache is purged and the theme is reloaded
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_aicol<purposename> |
      | My shiny new flavour | CAT1                  | <colorhex>              |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I turn editing mode on
    And I click on "Add content" "button" in the "New section" "section"
    And I click on "Activity or resource" "button" in the "New section" "section"
    # First, we test that the default filter is _not_ set anymore.
    Then DOM element "[data-region=chooser-container] [data-internal=<modname>] .activityiconcontainer img" should not have a CSS filter close to hex color "<originalhex>"
    # And then we test if the applied filter is close enough to the hex color.
    And DOM element "[data-region=chooser-container] [data-internal=<modname>] .activityiconcontainer img" should have a CSS filter close enough to hex color "<colorhex>"

    # We only test 1 out of 6 purpose types as we have tested the rest already in the previous scenario.
    Examples:
      | purposename        | modname | colorhex | originalhex |
      | assessment         | assign  | #FFFF00  | #f90086     |

  @javascript
  Scenario Outline: Flavours: Activity icon colors - Do not set the color (with a global setting being served properly)
    Given the following config values are set as admin:
      | config                         | value      | plugin            |
      | activityiconcolor<purposename> | <colorhex> | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I turn editing mode on
    And I click on "Add content" "button" in the "New section" "section"
    And I click on "Activity or resource" "button" in the "New section" "section"
    # First, we test that the default filter is _not_ set anymore.
    Then DOM element "[data-region=chooser-container] [data-internal=<modname>] .activityiconcontainer img" should not have a CSS filter close to hex color "<originalhex>"
    # And then we test if the applied filter is close enough to the hex color.
    And DOM element "[data-region=chooser-container] [data-internal=<modname>] .activityiconcontainer img" should have a CSS filter close enough to hex color "<colorhex>"

    # We only test 1 out of 6 purpose types as we have tested the rest already in the previous scenario.
    Examples:
      | purposename        | modname | colorhex | originalhex |
      | assessment         | assign  | #FFFF00  | #f90086     |

  Scenario Outline: Setting: Navbar color - Set the navbar color (with a global color not having been set before)
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_navbarcolor |
      | My shiny new flavour | CAT1                  | <setting>        |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then the "class" attribute of ".navbar" "css_element" should contain "<classes>"

    Examples:
      | setting      | classes                |
      | light        | bg-body                |
      | dark         | navbar-dark bg-dark    |
      | coloredlight | bg-primary             |
      | coloreddark  | navbar-dark bg-primary |

  Scenario Outline: Setting: Navbar color - Set the navbar color (with the global setting being overridden)
    Given the following config values are set as admin:
      | config      | value           | plugin            |
      | navbarcolor | <globalsetting> | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_navbarcolor |
      | My shiny new flavour | CAT1                  | <setting>        |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then the "class" attribute of ".navbar" "css_element" should contain "<classes>"
    And the "class" attribute of ".navbar" "css_element" should not contain "<shouldnotclasses>"

    # We only test 1 out of 4 color types as we have tested the rest already in the previous scenario.
    Examples:
      | globalsetting | setting | classes | shouldnotclasses    |
      | dark          | light   | bg-body | navbar-dark bg-dark |

  Scenario Outline: Setting: Navbar color - Do not set the navbar color (with a global setting being served properly)
    Given the following config values are set as admin:
      | config      | value     | plugin            |
      | navbarcolor | <setting> | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_navbarcolor |
      | My shiny new flavour | CAT1                  | nochange         |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then the "class" attribute of ".navbar" "css_element" should contain "<classes>"

    # We only test 1 out of 4 color types as we have tested the rest already in the previous scenario.
    Examples:
      | setting | classes             |
      | dark    | navbar-dark bg-dark |

  @javascript
  Scenario Outline: Setting: Navbar tint - Set the navbar tint color in a flavour (with no global tint having been set before)
    Given the following config values are set as admin:
      | config            | value       | plugin            |
      | navbarcolor       | coloreddark | theme_boost_union |
      | enablecolourmodes | 1           | theme_boost       |
    And the following "user preferences" exist:
      | user  | preference             | value        |
      | admin | theme_boost_colourmode | <colourmode> |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_navbartint |
      | My shiny new flavour | CAT1                  | #FF0000         |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # Reloading the page is necessary to ensure that the navbar color is applied, as sometimes it might not appear on the first load due to caching.
    And I reload the page
    Then DOM element ".navbar" should have computed style "background-color" "<expectedcolor>"

    # In the dark color mode, the navbar tint is not applied as the navbar is always dark there.
    Examples:
      | colourmode | expectedcolor   |
      | light      | rgb(255, 0, 0)  |
      | dark       | rgb(29, 33, 37) |

  @javascript
  Scenario: Setting: Navbar tint - Set the navbar tint color (with the global setting being overridden)
    Given the following config values are set as admin:
      | config      | value        | plugin            |
      | navbarcolor | coloredlight | theme_boost_union |
      | navbartint  | #FFFFFF      | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | look_navbartint |
      | My shiny new flavour | CAT1                  | #FF0000         |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # Reloading the page is necessary to ensure that the navbar color is applied, as sometimes it might not appear on the first load due to caching.
    And I reload the page
    Then DOM element ".navbar" should have computed style "background-color" "rgb(255, 0, 0)"

  @javascript
  Scenario: Setting: Navbar tint - Do not set the navbar tint (with a global setting being served properly)
    Given the following config values are set as admin:
      | config      | value        | plugin            |
      | navbarcolor | coloredlight | theme_boost_union |
      | navbartint  | #FF0000      | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # Reloading the page is necessary to ensure that the navbar color is applied, as sometimes it might not appear on the first load due to caching.
    And I reload the page
    Then DOM element ".navbar" should have computed style "background-color" "rgb(255, 0, 0)"

  @javascript
  Scenario: Setting: Navbar tint - Use the primary brand color as fallback when no tint is set in global settings or flavour
    Given the following config values are set as admin:
      | config      | value        | plugin            |
      | navbarcolor | coloredlight | theme_boost_union |
      | brandcolor  | #FF0000      | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # Reloading the page is necessary to ensure that the navbar color is applied, as sometimes it might not appear on the first load due to caching.
    And I reload the page
    Then DOM element ".navbar" should have computed style "background-color" "rgb(255, 0, 0)"

  @javascript
  Scenario: Flavours: Raw (initial) SCSS - Add custom SCSS to the page
    Given the following "theme_boost_union > flavours" exist:
      | title                | look_rawscsspre    | look_rawscss                              |
      | My shiny new flavour | $myvariable: none; | #page-header h1 { display: $myvariable; } |
    When I log in as "admin"
    And I navigate to "Appearance > Boost Union > Flavours" in site administration
    And I click on ".action-preview" "css_element" in the "My shiny new flavour" "table_row"
    Then I should not see "Preview flavour" in the "#page-header .page-header-headings" "css_element"

  Scenario: Flavours: Footnote - Set a flavour-specific footnote (with no global footnote set)
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | content_footnote           |
      | My shiny new flavour | CAT1                  | <p>My flavour footnote</p> |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then "#footnote" "css_element" should exist
    And I should see "My flavour footnote" in the "#footnote" "css_element"

  Scenario: Flavours: Footnote - Set a flavour-specific footnote (with global footnote being overridden)
    Given the following config values are set as admin:
      | config   | value                     | plugin            |
      | footnote | <p>My global footnote</p> | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | content_footnote           |
      | My shiny new flavour | CAT1                  | <p>My flavour footnote</p> |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then "#footnote" "css_element" should exist
    And I should see "My flavour footnote" in the "#footnote" "css_element"
    And I should not see "My global footnote" in the "#footnote" "css_element"

  Scenario: Flavours: Footnote - Do not set a flavour-specific footnote (with global footnote being served properly)
    Given the following config values are set as admin:
      | config   | value                     | plugin            |
      | footnote | <p>My global footnote</p> | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then "#footnote" "css_element" should exist
    And I should see "My global footnote" in the "#footnote" "css_element"

  Scenario: Flavours: Footer popover content - Set flavour-specific footer popover contents (with no global footer popover contents set)
    Given the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | content_footerpopoverstart      | content_footerpopoverend      |
      | My shiny new flavour | CAT1                  | <p>My flavour popover start</p> | <p>My flavour popover end</p> |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then I should see "My flavour popover start" in the ".theme_boost_union_footer_popovercontentstart" "css_element"
    And I should see "My flavour popover end" in the ".theme_boost_union_footer_popovercontentend" "css_element"

  Scenario: Flavours: Footer popover content - Set flavour-specific footer popover contents (with global footer popover contents being overridden)
    Given the following config values are set as admin:
      | config                    | value                          | plugin            |
      | footerpopovercontentstart | <p>My global popover start</p> | theme_boost_union |
      | footerpopovercontentend   | <p>My global popover end</p>   | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids | content_footerpopoverstart      | content_footerpopoverend      |
      | My shiny new flavour | CAT1                  | <p>My flavour popover start</p> | <p>My flavour popover end</p> |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then I should see "My flavour popover start" in the ".theme_boost_union_footer_popovercontentstart" "css_element"
    And I should not see "My global popover start" in the ".footer-content-popover" "css_element"
    And I should see "My flavour popover end" in the ".theme_boost_union_footer_popovercontentend" "css_element"
    And I should not see "My global popover end" in the ".footer-content-popover" "css_element"

  Scenario: Flavours: Footer popover content - Do not set flavour-specific footer popover contents (with global footer popover contents being served properly)
    Given the following config values are set as admin:
      | config                    | value                          | plugin            |
      | footerpopovercontentstart | <p>My global popover start</p> | theme_boost_union |
      | footerpopovercontentend   | <p>My global popover end</p>   | theme_boost_union |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then I should see "My global popover start" in the ".theme_boost_union_footer_popovercontentstart" "css_element"
    And I should see "My global popover end" in the ".theme_boost_union_footer_popovercontentend" "css_element"

  # Please note: In theme designer mode, Moodle core sends the stylesheets with an Expires header of
  # THEME_DESIGNER_CACHE_LIFETIME (10 seconds by default) and without a revision in the stylesheet URL. If this
  # scenario runs faster than that, the browser serves the old stylesheet from its cache and the last step fails.
  # Github actions therefore sets THEME_DESIGNER_CACHE_LIFETIME to 0 in config.php via the extra-config input
  # of the moodle-plugin-ci workflow, see https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/issues/1415.
  @javascript
  Scenario Outline: Flavours: Flavour SCSS should be applied immediately in normal operation as well as if theme designer mode is on (with styles_debug.php).
    Given the following config values are set as admin:
      | config            | value    |
      | themedesignermode | <config> |
    And all caches are purged
    And the following "theme_boost_union > flavours" exist:
      | title        | applytocategories_ids | look_rawscss                         |
      | Test Flavour | CAT1                  | .path-course-view #page-header h1 { display: none; } |
    # Please note: The admin user gets the plain textarea editor here to avoid loading TinyMCE on the flavour edit form.
    # In theme designer mode, each TinyMCE instance fetches the editor CSS from styles_debug.php which compiles
    # the editor SCSS on every request. Since Moodle 5.3 (MDL-68037), this compilation is very slow and makes the
    # TinyMCE autosave AJAX calls run into the pending JS timeout of Behat on Github actions.
    And the following "user preferences" exist:
      | user  | preference | value    |
      | admin | htmleditor | textarea |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    And I should not see "Course 1" in the "#page-header .page-header-headings" "css_element"
    And I navigate to "Appearance > Boost Union > Flavours" in site administration
    And I click on ".action-edit" "css_element" in the "Test Flavour" "table_row"
    And I set the field "Raw SCSS" to ""
    And I click on "Save changes" "button"
    And I am on "Course 1" course homepage
    Then I should see "Course 1" in the "#page-header .page-header-headings" "css_element"

    Examples:
      | config |
      | 0      |
      | 1      |
