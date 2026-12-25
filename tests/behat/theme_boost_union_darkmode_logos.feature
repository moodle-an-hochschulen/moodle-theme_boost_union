@theme @theme_boost_union @theme_boost_union_darkmode @theme_boost_union_darkmode_logos
Feature: Supporting the dark mode of Moodle core in the theme_boost_union plugin, covering the logos in dark mode
  In order to use the features
  As admin
  I need to be able to configure dark mode variants of the logos

  Background:
    Given the following "categories" exist:
      | name  | category | idnumber |
      | Cat 1 | 0        | CAT1     |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | CAT1     |

  @javascript
  Scenario Outline: Setting: Logo - Upload a custom logo and a custom dark mode logo to the theme
    Given the following "theme_boost_union > setting files" exist:
      | filearea     | filepath                                         |
      | logo         | theme/boost_union/tests/fixtures/moodlelogo.png  |
      | logodarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config            | value        | plugin      |
      | enablecolourmodes | 1            | theme_boost |
      | defaultcolourmode | <colourmode> | theme_boost |
    When I am on login page
    # We can't check the uploaded image files visually, but we can verify that the logos are shipped from the theme_boost_union global logo fileareas.
    Then "//div[@id='loginlogo']//img[@id='logoimage'][contains(@src, 'pluginfile.php/1/theme_boost_union/logo/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist
    And "//div[@id='loginlogo']//img[@id='logoimagedarkmode'][contains(@src, 'pluginfile.php/1/theme_boost_union/logodarkmode/')][contains(@src, 'flavourlogo.png')]" "xpath_element" should exist
    # And we can verify that just the logo which matches the color mode is shown.
    And "#loginlogo #logoimage" "css_element" <lightshould> be visible
    And "#loginlogo #logoimagedarkmode" "css_element" <darkshould> be visible
    # The logos must not only be referenced in the HTML source, they must be served properly as well.
    And DOM element "#loginlogo #logoimage" should be a successfully loaded image
    And DOM element "#loginlogo #logoimagedarkmode" should be a successfully loaded image

    Examples:
      | colourmode | lightshould | darkshould |
      | light      | should      | should not |
      | dark       | should not  | should     |

  @javascript
  Scenario Outline: Setting: Logo - Apply the login logo max width and height to the dark mode logo as well
    Given the following "theme_boost_union > setting files" exist:
      | filearea     | filepath                                         |
      | logo         | theme/boost_union/tests/fixtures/moodlelogo.png  |
      | logodarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config             | value    | plugin            |
      | enablecolourmodes  | 1        | theme_boost       |
      | defaultcolourmode  | dark     | theme_boost       |
      | loginlogomaxwidth  | <width>  | theme_boost_union |
      | loginlogomaxheight | <height> | theme_boost_union |
    And the theme cache is purged and the theme is reloaded
    When I am on login page
    # Reloading the page is necessary to ensure that the CSS is applied, as it might not appear on the first load due to caching.
    And I reload the page
    Then "#loginlogo #logoimagedarkmode" "css_element" should be visible
    And DOM element "#logoimagedarkmode" <shouldornotwidth> have computed style "max-width" "<width>"
    And DOM element "#logoimagedarkmode" <shouldornotheight> have computed style "max-height" "<height>"
    # The light mode logo which is hidden in dark mode must get the very same restrictions.
    And DOM element "#logoimage" <shouldornotwidth> have computed style "max-width" "<width>"
    And DOM element "#logoimage" <shouldornotheight> have computed style "max-height" "<height>"

    Examples:
      | width | height | shouldornotwidth | shouldornotheight |
      |       |        | should not       | should not        |
      | 50px  | 50px   | should           | should            |
      | 50px  |        | should           | should not        |

  @javascript
  Scenario: Setting: Logo - Do not upload a custom dark mode logo to the theme (fallback to the logo in dark mode)
    Given the following "theme_boost_union > setting files" exist:
      | filearea | filepath                                        |
      | logo     | theme/boost_union/tests/fixtures/moodlelogo.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    When I am on login page
    Then "//div[@id='loginlogo']//img[@id='logoimage'][contains(@src, 'pluginfile.php/1/theme_boost_union/logo/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist
    And "#loginlogo #logoimagedarkmode" "css_element" should not exist
    # The logo is not hidden in dark mode.
    And "#loginlogo #logoimage.colormode-dark-hide" "css_element" should not exist
    And "#loginlogo #logoimage" "css_element" should be visible

  Scenario: Setting: Logo - Upload a custom dark mode logo to the theme, but no custom logo (countercheck)
    Given the following "theme_boost_union > setting files" exist:
      | filearea     | filepath                                         |
      | logodarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    When I am on login page
    # The dark mode logo is not used as there isn't a logo on the same level.
    Then "#loginlogo #logoimagedarkmode" "css_element" should not exist
    And "#loginlogo #logoimage" "css_element" should not exist

  Scenario: Setting: Logo - Upload a custom logo and a custom dark mode logo to the theme, but do not enable the dark mode (countercheck)
    Given the following "theme_boost_union > setting files" exist:
      | filearea     | filepath                                         |
      | logo         | theme/boost_union/tests/fixtures/moodlelogo.png  |
      | logodarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 0     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    When I am on login page
    Then "//div[@id='loginlogo']//img[@id='logoimage'][contains(@src, 'pluginfile.php/1/theme_boost_union/logo/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist
    And "#loginlogo #logoimagedarkmode" "css_element" should not exist
    And "#loginlogo #logoimage.colormode-dark-hide" "css_element" should not exist

  @javascript
  Scenario Outline: Setting: Compact logo - Upload a custom compact logo and a custom dark mode compact logo to the theme
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                         |
      | logocompact         | theme/boost_union/tests/fixtures/moodlelogo.png  |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config            | value        | plugin      |
      | enablecolourmodes | 1            | theme_boost |
      | defaultcolourmode | <colourmode> | theme_boost |
    When I log in as "admin"
    # We can't check the uploaded image files visually, but we can verify that the compact logos are shipped from the theme_boost_union global logo fileareas.
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompact/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist
    And "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompactdarkmode/')][contains(@src, 'flavourlogo.png')]" "xpath_element" should exist
    # And we can verify that just the compact logo which matches the color mode is shown.
    And ".navbar .logo:not(.logodarkmode)" "css_element" <lightshould> be visible
    And ".navbar .logo.logodarkmode" "css_element" <darkshould> be visible
    # The compact logos must not only be referenced in the HTML source, they must be served properly as well.
    And DOM element ".navbar .logo:not(.logodarkmode)" should be a successfully loaded image
    And DOM element ".navbar .logo.logodarkmode" should be a successfully loaded image

    Examples:
      | colourmode | lightshould | darkshould |
      | light      | should      | should not |
      | dark       | should not  | should     |

  @javascript
  Scenario: Setting: Compact logo - Do not upload a custom dark mode compact logo to the theme (fallback to the compact logo in dark mode)
    Given the following "theme_boost_union > setting files" exist:
      | filearea    | filepath                                        |
      | logocompact | theme/boost_union/tests/fixtures/moodlelogo.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    When I log in as "admin"
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompact/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist
    And ".navbar .logo.logodarkmode" "css_element" should not exist
    # The compact logo is not hidden in dark mode.
    And ".navbar .logo.colormode-dark-hide" "css_element" should not exist
    And ".navbar .logo:not(.logodarkmode)" "css_element" should be visible

  Scenario: Setting: Compact logo - Upload a custom dark mode compact logo to the theme, but no custom compact logo (countercheck)
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                         |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    When I log in as "admin"
    # The dark mode compact logo is not used as there isn't a compact logo on the same level.
    Then ".navbar .logo.logodarkmode" "css_element" should not exist
    And ".navbar .logo:not(.logodarkmode)" "css_element" should not exist

  Scenario: Setting: Compact logo - Upload a custom compact logo and a custom dark mode compact logo to the theme, but do not enable the dark mode (countercheck)
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                         |
      | logocompact         | theme/boost_union/tests/fixtures/moodlelogo.png  |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 0     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    When I log in as "admin"
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompact/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist
    And ".navbar .logo.logodarkmode" "css_element" should not exist
    And ".navbar .logo.colormode-dark-hide" "css_element" should not exist

  @javascript
  Scenario Outline: Setting: Compact logo - Show the custom compact logo and the custom dark mode compact logo in the navbar of the secure layout
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                         |
      | logocompact         | theme/boost_union/tests/fixtures/moodlelogo.png  |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    # The secure layout is only used on a few pages in Moodle core. The easiest way to reach one of them is the site policy
    # agreement page of tool_policy. Thus, we enable tool_policy as site policy handler and add a policy.
    And the following config values are set as admin:
      | config            | value        | plugin      |
      | enablecolourmodes | 1            | theme_boost |
      | defaultcolourmode | <colourmode> | theme_boost |
      | sitepolicyhandler | tool_policy  |             |
    And the following "users" exist:
      | username |
      | user1    |
    And the following policies exist:
      | Name             | Revision | Content    | Summary     | Status |
      | This site policy |          | full text2 | short text2 | active |
    # The site policy page is shown with the secure layout as long as the site policy is not accepted yet.
    When I log in as "user1"
    Then I should see "This site policy"
    And "body.pagelayout-secure" "css_element" should exist
    And "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompact/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist
    And "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompactdarkmode/')][contains(@src, 'flavourlogo.png')]" "xpath_element" should exist
    And ".navbar .logo:not(.logodarkmode)" "css_element" <lightshould> be visible
    And ".navbar .logo.logodarkmode" "css_element" <darkshould> be visible
    And DOM element ".navbar .logo:not(.logodarkmode)" should be a successfully loaded image
    And DOM element ".navbar .logo.logodarkmode" should be a successfully loaded image

    Examples:
      | colourmode | lightshould | darkshould |
      | light      | should      | should not |
      | dark       | should not  | should     |

  @javascript
  Scenario Outline: Setting: Compact logo - Show the custom compact logo and the custom dark mode compact logo in the primary drawer on mobile devices
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                         |
      | logocompact         | theme/boost_union/tests/fixtures/moodlelogo.png  |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config            | value        | plugin      |
      | enablecolourmodes | 1            | theme_boost |
      | defaultcolourmode | <colourmode> | theme_boost |
    When I log in as "admin"
    And I change viewport size to "mobile"
    And I click on ".navbar-toggler[data-target=theme_boost-drawers-primary]" "css_element"
    Then "//div[@id='theme_boost-drawers-primary']//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompact/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist
    And "//div[@id='theme_boost-drawers-primary']//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompactdarkmode/')][contains(@src, 'flavourlogo.png')]" "xpath_element" should exist
    And "#theme_boost-drawers-primary .logo:not(.logodarkmode)" "css_element" <lightshould> be visible
    And "#theme_boost-drawers-primary .logo.logodarkmode" "css_element" <darkshould> be visible
    And DOM element "#theme_boost-drawers-primary .logo:not(.logodarkmode)" should be a successfully loaded image
    And DOM element "#theme_boost-drawers-primary .logo.logodarkmode" should be a successfully loaded image

    Examples:
      | colourmode | lightshould | darkshould |
      | light      | should      | should not |
      | dark       | should not  | should     |

  # Unfortunately, this can't be tested with Behat yet as we do not have a way to test sent emails yet.
  # However, the fact that the e-mails (i.e. the e-mails of the e-mail factor of the multi-factor authentication) get the
  # compact logo from the theme without asking for a color mode and thus always get the light mode compact logo is covered
  # by the PHPUnit test in tests/darkmode_level_test.php.
  # Scenario: Setting: Compact logo - Show the custom compact logo (and not the custom dark mode compact logo) in e-mails

  # Unfortunately, this can't be tested with Behat yet as we would need an external LTI platform for a tool registration.
  # However, the fact that the LTI tool registration gets the compact logo from the theme without asking for a color mode
  # and thus always gets the light mode compact logo is covered by the PHPUnit test in tests/darkmode_level_test.php.
  # Scenario: Setting: Compact logo - Show the custom compact logo (and not the custom dark mode compact logo) in LTI tool registrations

  # Unfortunately, this can't be tested with Behat yet as the full logo is not displayed anywhere outside the login page
  # (where no flavour applies). However, the fallbacks between the levels are covered by the PHPUnit test
  # in tests/darkmode_level_test.php.
  # Scenario: Flavours: Logo - Upload a logo and a dark mode logo (with the global logos being overridden)

  # Unfortunately, this can't be tested with Behat yet as the full logo is not displayed anywhere outside the login page
  # (where no flavour applies). However, the fallbacks between the levels are covered by the PHPUnit test
  # in tests/darkmode_level_test.php.
  # Scenario: Flavours: Logo - Upload a logo, but no dark mode logo (with the global dark mode logo not being used as fallback)

  # Unfortunately, this can't be tested with Behat yet as the full logo is not displayed anywhere outside the login page
  # (where no flavour applies). However, the fallbacks between the levels are covered by the PHPUnit test
  # in tests/darkmode_level_test.php.
  # Scenario: Flavours: Logo - Upload a dark mode logo, but no logo (with the global logos being served properly)

  # Unfortunately, this can't be tested with Behat yet as the full logo is not displayed anywhere outside the login page
  # (where no flavour applies). However, the fallbacks between the levels are covered by the PHPUnit test
  # in tests/darkmode_level_test.php.
  # Scenario: Flavours: Logo - Do not upload any logo (with the global logos being served properly)

  @javascript
  Scenario: Flavours: Compact logo - Upload a compact logo and a dark mode compact logo (with the global compact logos being overridden)
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                        |
      | logocompact         | theme/boost_union/tests/fixtures/moodlelogo.png |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/moodlelogo.svg |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                          | filepath                                         |
      | My shiny new flavour | flavours_look_logocompact         | theme/boost_union/tests/fixtures/flavourlogo.png |
      | My shiny new flavour | flavours_look_logocompactdarkmode | theme/boost_union/tests/fixtures/flavourlogo.svg |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/flavours_look_logocompact/')][contains(@src, 'flavourlogo.png')]" "xpath_element" should exist
    And "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/flavours_look_logocompactdarkmode/')][contains(@src, 'flavourlogo.svg')]" "xpath_element" should exist
    And ".navbar .logo.logodarkmode" "css_element" should be visible
    And ".navbar .logo:not(.logodarkmode)" "css_element" should not be visible
    # The compact logos of the flavour must not only be referenced in the HTML source, they must be served properly as well.
    And DOM element ".navbar .logo:not(.logodarkmode)" should be a successfully loaded image
    And DOM element ".navbar .logo.logodarkmode" should be a successfully loaded image
    And "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompact/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should not exist
    And "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompactdarkmode/')][contains(@src, 'moodlelogo.svg')]" "xpath_element" should not exist

  @javascript
  Scenario: Flavours: Compact logo - Upload a compact logo, but no dark mode compact logo (with the global dark mode compact logo not being used as fallback)
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                        |
      | logocompact         | theme/boost_union/tests/fixtures/moodlelogo.png |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/moodlelogo.svg |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                  | filepath                                         |
      | My shiny new flavour | flavours_look_logocompact | theme/boost_union/tests/fixtures/flavourlogo.png |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # The compact logo of the flavour remains visible in dark mode, it is not combined with the global dark mode compact logo.
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/flavours_look_logocompact/')][contains(@src, 'flavourlogo.png')]" "xpath_element" should exist
    And ".navbar .logo.logodarkmode" "css_element" should not exist
    And ".navbar .logo.colormode-dark-hide" "css_element" should not exist
    And ".navbar .logo" "css_element" should be visible
    And "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompactdarkmode/')][contains(@src, 'moodlelogo.svg')]" "xpath_element" should not exist

  @javascript
  Scenario: Flavours: Compact logo - Upload a dark mode compact logo, but no compact logo (with the global compact logos being served properly)
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                        |
      | logocompact         | theme/boost_union/tests/fixtures/moodlelogo.png |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/moodlelogo.svg |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following "theme_boost_union > flavour files" exist:
      | flavour              | filearea                          | filepath                                         |
      | My shiny new flavour | flavours_look_logocompactdarkmode | theme/boost_union/tests/fixtures/flavourlogo.svg |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    # The dark mode compact logo of the flavour is not used as there isn't a compact logo in the flavour.
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompact/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist
    And "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompactdarkmode/')][contains(@src, 'moodlelogo.svg')]" "xpath_element" should exist
    And ".navbar .logo.logodarkmode" "css_element" should be visible
    And "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/flavours_look_logocompactdarkmode/')][contains(@src, 'flavourlogo.svg')]" "xpath_element" should not exist

  @javascript
  Scenario: Flavours: Compact logo - Do not upload any compact logo (with the global compact logos being served properly)
    Given the following "theme_boost_union > setting files" exist:
      | filearea            | filepath                                        |
      | logocompact         | theme/boost_union/tests/fixtures/moodlelogo.png |
      | logocompactdarkmode | theme/boost_union/tests/fixtures/moodlelogo.svg |
    And the following "theme_boost_union > flavours" exist:
      | title                | applytocategories_ids |
      | My shiny new flavour | CAT1                  |
    And the following config values are set as admin:
      | config            | value | plugin      |
      | enablecolourmodes | 1     | theme_boost |
      | defaultcolourmode | dark  | theme_boost |
    When I log in as "admin"
    And I am on "Course 1" course homepage
    Then "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompact/')][contains(@src, 'moodlelogo.png')]" "xpath_element" should exist
    And "//nav[contains(@class, 'navbar')]//img[contains(@class, 'logo')][contains(@src, 'pluginfile.php/1/theme_boost_union/logocompactdarkmode/')][contains(@src, 'moodlelogo.svg')]" "xpath_element" should exist
    And ".navbar .logo.logodarkmode" "css_element" should be visible
    And ".navbar .logo:not(.logodarkmode)" "css_element" should not be visible
