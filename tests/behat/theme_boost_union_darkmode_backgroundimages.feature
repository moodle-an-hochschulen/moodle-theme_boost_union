@theme @theme_boost_union @theme_boost_union_darkmode @theme_boost_union_darkmode_backgroundimages
Feature: Supporting the dark mode of Moodle core in the theme_boost_union plugin, covering the background images in dark mode
  In order to use the features
  As admin
  I need to be able to configure dark mode variants of the background images

  Background:
    Given the following "categories" exist:
      | name  | category | idnumber |
      | Cat 1 | 0        | CAT1     |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | CAT1     |

  @javascript
  Scenario Outline: Setting: Background image - Upload a background image and a dark mode background image to the theme
    Given the following "theme_boost_union > setting files" exist:
      | filearea                | filepath                                       |
      | backgroundimage         | theme/boost_union/tests/fixtures/login_bg1.png |
      | backgroundimagedarkmode | theme/boost_union/tests/fixtures/login_bg2.png |
    And the following config values are set as admin:
      | config            | value        | plugin      |
      | enablecolourmodes | 1            | theme_boost |
      | defaultcolourmode | <colourmode> | theme_boost |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    # Reloading the page is necessary to ensure that the CSS is applied, as it might not appear on the first load due to caching.
    And I reload the page
    # We can't check the uploaded image files visually, but we can verify that just the background image which matches the color mode is shown.
    Then DOM element "body" should have computed style "background-size" "cover"
    And DOM element "body" should have background image with file name "<filename>"
    # The background image must not only be referenced in the CSS, it must be served properly as well.
    And DOM element "body" should have a successfully loaded background image

    Examples:
      | colourmode | filename      |
      | light      | login_bg1.png |
      | dark       | login_bg2.png |

  @javascript
  Scenario: Setting: Background image - Apply the background image position to the dark mode background image as well
    Given the following "theme_boost_union > setting files" exist:
      | filearea                | filepath                                       |
      | backgroundimage         | theme/boost_union/tests/fixtures/login_bg1.png |
      | backgroundimagedarkmode | theme/boost_union/tests/fixtures/login_bg2.png |
    And the following config values are set as admin:
      | config                  | value         | plugin            |
      | enablecolourmodes       | 1             | theme_boost       |
      | defaultcolourmode       | dark          | theme_boost       |
      | backgroundimageposition | right bottom  | theme_boost_union |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    # Reloading the page is necessary to ensure that the CSS is applied, as it might not appear on the first load due to caching.
    And I reload the page
    Then DOM element "body" should have background image with file name "login_bg2.png"
    And DOM element "body" should have computed style "background-position" "100% 100%"

  @javascript
  Scenario: Setting: Background image - Do not upload a dark mode background image to the theme (fallback to the light background image in dark mode)
    Given the following "theme_boost_union > setting files" exist:
      | filearea        | filepath                                       |
      | backgroundimage | theme/boost_union/tests/fixtures/login_bg1.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    # Reloading the page is necessary to ensure that the CSS is applied, as it might not appear on the first load due to caching.
    And I reload the page
    Then DOM element "body" should have background image with file name "login_bg1.png"

  @javascript
  Scenario: Setting: Background image - Upload a dark mode background image to the theme, but no light background image (countercheck)
    Given the following "theme_boost_union > setting files" exist:
      | filearea                | filepath                                       |
      | backgroundimagedarkmode | theme/boost_union/tests/fixtures/login_bg2.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    # Reloading the page is necessary to ensure that the CSS is applied, as it might not appear on the first load due to caching.
    And I reload the page
    # The dark mode background image is not used as there isn't a background image on the same level.
    Then DOM element "body" should have computed style "background-image" "none"

  @javascript
  Scenario: Setting: Background image - Upload a background image and a dark mode background image to the theme, but do not enable the dark mode (countercheck)
    Given the following "theme_boost_union > setting files" exist:
      | filearea                | filepath                                       |
      | backgroundimage         | theme/boost_union/tests/fixtures/login_bg1.png |
      | backgroundimagedarkmode | theme/boost_union/tests/fixtures/login_bg2.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 0     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    # Reloading the page is necessary to ensure that the CSS is applied, as it might not appear on the first load due to caching.
    And I reload the page
    Then DOM element "body" should have background image with file name "login_bg1.png"

  @javascript
  Scenario: Setting: Background image - Do not show the dark mode background image on the login page
    Given the following "theme_boost_union > setting files" exist:
      | filearea                | filepath                                       |
      | backgroundimage         | theme/boost_union/tests/fixtures/login_bg1.png |
      | backgroundimagedarkmode | theme/boost_union/tests/fixtures/login_bg2.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    And the theme cache is purged and the theme is reloaded
    When I am on login page
    # Like the background image, the dark mode background image is not shown on the login page.
    Then DOM element "body" should have computed style "background-image" "none"

  @javascript
  Scenario Outline: Flavours: Background image - Upload a background image and a dark mode background image (with the global background images being overridden)
    Given the following "theme_boost_union > setting files" exist:
      | filearea                | filepath                                       |
      | backgroundimage         | theme/boost_union/tests/fixtures/login_bg1.png |
      | backgroundimagedarkmode | theme/boost_union/tests/fixtures/login_bg2.png |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                              | filepath                                        |
      | My shiny new flavour | flavours_look_backgroundimage         | theme/boost_union/tests/fixtures/login_bg3.png  |
      | My shiny new flavour | flavours_look_backgroundimagedarkmode | theme/boost_union/tests/fixtures/moodlelogo.png |
    And the following config values are set as admin:
      | config            | value        | plugin      |
      | enablecolourmodes | 1            | theme_boost |
      | defaultcolourmode | <colourmode> | theme_boost |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # Reloading the page is necessary to ensure that the CSS is applied, as it might not appear on the first load due to caching.
    And I reload the page
    Then DOM element "body" should have computed style "background-size" "cover"
    And DOM element "body" should have background image with file name "<filename>"
    # The background image of the flavour must not only be referenced in the CSS, it must be served properly as well.
    And DOM element "body" should have a successfully loaded background image

    Examples:
      | colourmode | filename       |
      | light      | login_bg3.png  |
      | dark       | moodlelogo.png |

  @javascript
  Scenario: Flavours: Background image - Upload a light background image, but no dark mode background image (with the global dark mode background image not being used as fallback)
    Given the following "theme_boost_union > setting files" exist:
      | filearea                | filepath                                       |
      | backgroundimage         | theme/boost_union/tests/fixtures/login_bg1.png |
      | backgroundimagedarkmode | theme/boost_union/tests/fixtures/login_bg2.png |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                      | filepath                                       |
      | My shiny new flavour | flavours_look_backgroundimage | theme/boost_union/tests/fixtures/login_bg3.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # Reloading the page is necessary to ensure that the CSS is applied, as it might not appear on the first load due to caching.
    And I reload the page
    # The background image of the flavour remains visible in dark mode, it is not combined with the global dark mode background image.
    Then DOM element "body" should have background image with file name "login_bg3.png"

  @javascript
  Scenario: Flavours: Background image - Upload a dark mode background image, but no light background image (with the global background images being served properly)
    Given the following "theme_boost_union > setting files" exist:
      | filearea                | filepath                                       |
      | backgroundimage         | theme/boost_union/tests/fixtures/login_bg1.png |
      | backgroundimagedarkmode | theme/boost_union/tests/fixtures/login_bg2.png |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                              | filepath                                        |
      | My shiny new flavour | flavours_look_backgroundimagedarkmode | theme/boost_union/tests/fixtures/moodlelogo.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # Reloading the page is necessary to ensure that the CSS is applied, as it might not appear on the first load due to caching.
    And I reload the page
    # The dark mode background image of the flavour is not used as there isn't a background image in the flavour.
    Then DOM element "body" should have background image with file name "login_bg2.png"

  @javascript
  Scenario: Flavours: Background image - Do not upload any background image (with the global background images being served properly)
    Given the following "theme_boost_union > setting files" exist:
      | filearea                | filepath                                       |
      | backgroundimage         | theme/boost_union/tests/fixtures/login_bg1.png |
      | backgroundimagedarkmode | theme/boost_union/tests/fixtures/login_bg2.png |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    And the theme cache is purged and the theme is reloaded
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # Reloading the page is necessary to ensure that the CSS is applied, as it might not appear on the first load due to caching.
    And I reload the page
    Then DOM element "body" should have background image with file name "login_bg2.png"
