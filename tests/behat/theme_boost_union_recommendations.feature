@theme @theme_boost_union @theme_boost_union_recommendations
Feature: Recommendations in theme_boost_union
  In order to configure Boost Union robustly
  As admin
  I need to be able to access and review Recommendations

  Background:
    Given I log in as "admin"

  Scenario: Admin can navigate to recommendations and sees table structure
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then "body#page-admin-theme-boost_union-recommendations-overview" "css_element" should exist
    And "table#recommendations-moodlecore" "css_element" should exist
    And I should see "Status" in the "table#recommendations-moodlecore" "css_element"
    And I should see "Recommendation" in the "table#recommendations-moodlecore" "css_element"
    And I should see "Summary" in the "table#recommendations-moodlecore" "css_element"
    And I should see "Actions" in the "table#recommendations-moodlecore" "css_element"
    And "table#recommendations-moodlecore .recommendations-actions .action-edit" "css_element" should exist
    And "table#recommendations-moodlecore .recommendations-actions .action-details" "css_element" should exist

  @javascript
  Scenario: Admin can open and close recommendation info modal
    Given the following config values are set as admin:
      | config         | value |
      | slasharguments | 0     |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    And I should see "Slash arguments support" in the "table#recommendations-moodlecore" "css_element"
    When I click on ".action-details" "css_element" in the "Slash arguments support" "table_row"
    Then ".modal-dialog" "css_element" should be visible
    And I should see "Slash arguments support" in the ".modal-title" "css_element"
    And I should see "Slash arguments should be enabled" in the ".modal-body" "css_element"
    And I should see "Some Boost Union features rely on the Moodle core function slasharguments" in the ".modal-body" "css_element"
    And I should see "Current status" in the ".modal-body" "css_element"
    And I should see "Warning" in the ".modal-body" "css_element"
    And I should see "configured improperly and may not work as you would expect it" in the ".modal-body" "css_element"
    And I should see "Possible solutions" in the ".modal-body" "css_element"
    And I should see "click the wand icon to let Boost Union auto-fix this recommendation" in the ".modal-body" "css_element"
    When I click on ".modal-dialog .btn-close" "css_element"
    Then ".modal-dialog" "css_element" should not be visible

  @javascript
  Scenario: Admin sees HTML in the recommendation description rendered in the recommendation info modal (with the mwpextension recommendation as an example)
    Given MWP core is simulated to be present
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    And I click on ".action-details" "css_element" in the "Boost Union MWP extension" "table_row"
    Then ".modal-dialog" "css_element" should be visible
    And I should see "won't have any support for tenants" in the ".modal-body" "css_element"
    And I should see "But don't worry, there is the Boost Union MWP edition" in the ".modal-body" "css_element"
    And I should not see "<br />" in the ".modal-body" "css_element"
    And I should not see "<a href" in the ".modal-body" "css_element"
    And "bdecent product presentation page" "link" should exist in the ".modal-body" "css_element"

  Scenario: Admin can mute and unmute a recommendation
    Given the following config values are set as admin:
      | config         | value |
      | slasharguments | 0     |
    And the following config values are set as admin:
      | config | value        | plugin      |
      | preset | default.scss | theme_boost |
    And I navigate to "Appearance > Boost Union > Recommendations" in site administration
    And I should see "Slash arguments support" in the "table#recommendations-moodlecore" "css_element"
    And I should see "Warning" in the "Slash arguments support" "table_row"
    And "Slash arguments support" "text" should appear before "Theme Boost preset" "text"
    And ".action-unmute" "css_element" should not exist in the "Slash arguments support" "table_row"
    And ".action-mute" "css_element" should exist in the "Slash arguments support" "table_row"
    When I click on ".action-mute" "css_element" in the "Slash arguments support" "table_row"
    Then I should see "Muted" in the "Slash arguments support" "table_row"
    And I should see "The recommendation has been muted."
    And "Slash arguments support" "text" should appear after "Theme Boost preset" "text"
    And ".action-unmute" "css_element" should exist in the "Slash arguments support" "table_row"
    And ".action-mute" "css_element" should not exist in the "Slash arguments support" "table_row"
    When I click on ".action-unmute" "css_element" in the "Slash arguments support" "table_row"
    Then I should see "Warning" in the "Slash arguments support" "table_row"
    And I should see "The recommendation has been unmuted."
    And "Slash arguments support" "text" should appear before "Theme Boost preset" "text"
    And ".action-unmute" "css_element" should not exist in the "Slash arguments support" "table_row"
    And ".action-mute" "css_element" should exist in the "Slash arguments support" "table_row"

  Scenario Outline: Verify Recommendation slasharguments (Status check)
    Given the following config values are set as admin:
      | config         | value                 |
      | slasharguments | <slashargumentsvalue> |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should see "Slash arguments support" in the "table#recommendations-moodlecore" "css_element"
    And I should see "<statustext>" in the "Slash arguments support" "table_row"

    Examples:
      | slashargumentsvalue | statustext |
      | 1                   | OK         |
      | 0                   | Warning    |

  Scenario: Verify Recommendation slasharguments (Autofix check)
    Given the following config values are set as admin:
      | config         | value |
      | slasharguments | 0     |
    And I navigate to "Appearance > Boost Union > Recommendations" in site administration
    And I should see "Warning" in the "Slash arguments support" "table_row"
    And ".action-autofix" "css_element" should exist in the "Slash arguments support" "table_row"
    When I click on ".action-autofix" "css_element" in the "Slash arguments support" "table_row"
    Then I should see "OK" in the "Slash arguments support" "table_row"
    And I should see "The recommendation has been fixed automatically."
    And ".action-autofix" "css_element" should not exist in the "Slash arguments support" "table_row"

  Scenario Outline: Verify Recommendation themeboostpreset (Status check)
    Given the following config values are set as admin:
      | config | value         | plugin      |
      | preset | <presetvalue> | theme_boost |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should see "Theme Boost preset" in the "table#recommendations-moodlecore" "css_element"
    And I should see "<statustext>" in the "Theme Boost preset" "table_row"

    Examples:
      | presetvalue  | statustext |
      | default.scss | OK         |
      | classic.scss | Warning    |

  Scenario Outline: Verify Recommendation themeboostdarkmode (Status check)
    Given the following config values are set as admin:
      | config            | value   | plugin      |
      | enablecolourmodes | <value> | theme_boost |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should see "Theme Boost dark mode" in the "table#recommendations-moodlecore" "css_element"
    And I should see "<statustext>" in the "Theme Boost dark mode" "table_row"
    And ".action-edit" "css_element" should exist in the "Theme Boost dark mode" "table_row"
    And ".action-autofix" "css_element" should not exist in the "Theme Boost dark mode" "table_row"
    # Follow the edit link to verify that the dark mode setting is still located where the recommendation points to
    # (and has not been moved to another place by Boost Core).
    When I click on ".action-edit" "css_element" in the "Theme Boost dark mode" "table_row"
    Then "body#page-admin-setting-themesettingboost" "css_element" should exist
    And "#admin-enablecolourmodes" "css_element" should exist in the "#theme_boost_experimental" "css_element"
    And I should see "Enable colour modes" in the "#admin-enablecolourmodes" "css_element"

    Examples:
      | value | statustext |
      | 1     | OK         |
      | 0     | Notice     |

  Scenario: Verify Recommendation themeboostpreset (Autofix check)
    Given the following config values are set as admin:
      | config | value        | plugin      |
      | preset | classic.scss | theme_boost |
    And I navigate to "Appearance > Boost Union > Recommendations" in site administration
    And I should see "Warning" in the "Theme Boost preset" "table_row"
    And ".action-autofix" "css_element" should exist in the "Theme Boost preset" "table_row"
    When I click on ".action-autofix" "css_element" in the "Theme Boost preset" "table_row"
    Then I should see "OK" in the "Theme Boost preset" "table_row"
    And I should see "The recommendation has been fixed automatically."
    And ".action-autofix" "css_element" should not exist in the "Theme Boost preset" "table_row"

  Scenario Outline: Verify Recommendation corelogo / corecompactlogo / corefavicon (Status check for negative case)
    Given the following "theme_boost_union > core files" exist:
      | filearea   | filepath     |
      | <filearea> | <uploadfile> |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should see "<recommendationtitle>" in the "table#recommendations-moodlecore" "css_element"
    And I should see "Notice" in the "<recommendationtitle>" "table_row"

    Examples:
      | filearea    | uploadfile                                     | recommendationtitle   |
      | logo        | theme/boost_union/tests/fixtures/login_bg1.png | Logo upload         |
      | logocompact | theme/boost_union/tests/fixtures/login_bg2.png | Compact logo upload |
      | favicon     | theme/boost_union/tests/fixtures/favicon.ico   | Favicon upload      |

  Scenario Outline: Verify Recommendation corelogo / corecompactlogo / corefavicon (Status check for positive case)
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should see "<recommendationtitle>" in the "table#recommendations-moodlecore" "css_element"
    And I should see "OK" in the "<recommendationtitle>" "table_row"

    Examples:
      | recommendationtitle   |
      | Logo upload         |
      | Compact logo upload |
      | Favicon upload      |

  Scenario Outline: Verify Recommendation corelogo / corecompactlogo / corefavicon (Autofix check)
    Given the following "theme_boost_union > core files" exist:
      | filearea   | filepath     |
      | <filearea> | <uploadfile> |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should see "<recommendationtitle>" in the "table#recommendations-moodlecore" "css_element"
    And I should see "Notice" in the "<recommendationtitle>" "table_row"
    And ".action-autofix" "css_element" should exist in the "<recommendationtitle>" "table_row"
    When I click on ".action-autofix" "css_element" in the "<recommendationtitle>" "table_row"
    Then I should see "OK" in the "<recommendationtitle>" "table_row"
    And I should see "The recommendation has been fixed automatically."
    And ".action-autofix" "css_element" should not exist in the "<recommendationtitle>" "table_row"

    Examples:
      | filearea    | uploadfile                                     | recommendationtitle   |
      | logo        | theme/boost_union/tests/fixtures/login_bg1.png | Logo upload         |
      | logocompact | theme/boost_union/tests/fixtures/login_bg2.png | Compact logo upload |
      | favicon     | theme/boost_union/tests/fixtures/favicon.ico   | Favicon upload      |

  Scenario Outline: Verify Recommendation coreauthinstructions (Status check)
    Given the following config values are set as admin:
      | config            | value                   |
      | auth_instructions | <authinstructionsvalue> |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should see "Auth instructions" in the "table#recommendations-moodlecore" "css_element"
    And I should see "<statustext>" in the "Auth instructions" "table_row"

    Examples:
      | authinstructionsvalue                | statustext |
      | <p>Legacy core auth instructions</p> | Notice     |
      |                                      | OK         |

  Scenario: Verify Recommendation coreauthinstructions (Autofix check)
    Given the following config values are set as admin:
      | config            | value                                |
      | auth_instructions | <p>Legacy core auth instructions</p> |
    And I navigate to "Appearance > Boost Union > Recommendations" in site administration
    And I should see "Auth instructions" in the "table#recommendations-moodlecore" "css_element"
    And I should see "Notice" in the "Auth instructions" "table_row"
    And ".action-autofix" "css_element" should exist in the "Auth instructions" "table_row"
    When I click on ".action-autofix" "css_element" in the "Auth instructions" "table_row"
    Then I should see "OK" in the "Auth instructions" "table_row"
    And I should see "The recommendation has been fixed automatically."
    And ".action-autofix" "css_element" should not exist in the "Auth instructions" "table_row"

  Scenario Outline: Verify Recommendation infobannerloginpagesidebyside (Status check - Negative case)
    Given the following config values are set as admin:
      | config           | value                   | plugin            |
      | loginarrangement | <loginarrangementvalue> | theme_boost_union |
      | infobanner1pages | <infobanner1pagesvalue> | theme_boost_union |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should see "Info banner on login page" in the "table#recommendations-usability" "css_element"
    And I should see "<statustext>" in the "Info banner on login page" "table_row"

    Examples:
      | loginarrangementvalue | infobanner1pagesvalue | statustext |
      | sidebyside            | login                 | Check      |

  Scenario Outline: Verify Recommendation infobannerloginpagesidebyside (Status check - Positive case)
    Given the following config values are set as admin:
      | config           | value                   | plugin            |
      | loginarrangement | <loginarrangementvalue> | theme_boost_union |
      | infobanner1pages | <infobanner1pagesvalue> | theme_boost_union |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should not see "Info banner on login page"

    Examples:
      | loginarrangementvalue | infobanner1pagesvalue |
      | sidebyside            |                       |
      |                       | login                 |

  Scenario Outline: Verify Recommendation footnoteloginpagesidebyside (Status check - Negative case)
    Given the following config values are set as admin:
      | config           | value                   | plugin            |
      | loginarrangement | <loginarrangementvalue> | theme_boost_union |
      | footnotelayouts  | <footnotelayoutsvalue>  | theme_boost_union |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should see "Footnote on login page" in the "table#recommendations-usability" "css_element"
    And I should see "<statustext>" in the "Footnote on login page" "table_row"

    Examples:
      | loginarrangementvalue | footnotelayoutsvalue | statustext |
      | sidebyside            | login                | Check      |

  Scenario Outline: Verify Recommendation footnoteloginpagesidebyside (Status check - Positive case)
    Given the following config values are set as admin:
      | config           | value                   | plugin            |
      | loginarrangement | <loginarrangementvalue> | theme_boost_union |
      | footnotelayouts  | <footnotelayoutsvalue>  | theme_boost_union |
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should not see "Footnote on login page"

    Examples:
      | loginarrangementvalue | footnotelayoutsvalue |
      | sidebyside            |                      |
      |                       | login                |

  Scenario: Verify recommendation notification and view-all action on settings page (with the core logo recommendation as an example)
    Given the following "theme_boost_union > core files" exist:
      | filearea | filepath                                       |
      | logo     | theme/boost_union/tests/fixtures/login_bg1.png |
    When I navigate to "Appearance > Boost Union > Look" in site administration
    Then "div.theme-boost-union-recommendationnotification" "css_element" should exist
    And I should see "Logo upload" in the "div.theme-boost-union-recommendationnotification" "css_element"
    And "div.theme-boost-union-recommendationnotification .recommendations-actions .action-viewall" "css_element" should exist
    And I click on "View all recommendations" "link"
    Then "body#page-admin-theme-boost_union-recommendations-overview" "css_element" should exist

  Scenario: Verify recommendation notification using arguments (with the infobannerloginpagesidebyside recommendation as an example)
    Given the following config values are set as admin:
      | loginarrangement   | sidebyside  | theme_boost_union |
      | infobanner1enabled | yes         | theme_boost_union |
      | infobanner1pages   | login       | theme_boost_union |
      | infobanner2enabled | yes         | theme_boost_union |
      | infobanner2pages   | mydashboard | theme_boost_union |
      | infobanner3enabled | No         | theme_boost_union |
    When I navigate to "Appearance > Boost Union > Content" in site administration
    And I click on "Info banner" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then ".theme-boost-union-recommendationnotification" "css_element" should exist in the "#admin-infobanner1pages" "css_element"
    And ".theme-boost-union-recommendationnotification" "css_element" should not exist in the "#admin-infobanner2pages" "css_element"
    And ".theme-boost-union-recommendationnotification" "css_element" should not exist in the "#admin-infobanner3pages" "css_element"

  Scenario Outline: Verify Recommendation toolimagepicker (Status check)
    # The presence of the companion plugin is simulated as a Behat run cannot install or uninstall it on the fly.
    # The 'installed' example, however, is skipped if tool_imagepicker is not really installed.
    Given tool_imagepicker is simulated to be "<state>"
    When I navigate to "Appearance > Boost Union > Recommendations" in site administration
    Then I should see "Companion plugin tool_imagepicker" in the "table#recommendations-thirdparty" "css_element"
    And I should see "<statustext>" in the "Companion plugin tool_imagepicker" "table_row"

    Examples:
      | state         | statustext |
      | installed     | OK         |
      | not installed | Notice     |
