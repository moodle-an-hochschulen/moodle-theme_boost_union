@theme @theme_boost_union @theme_boost_union_darkmode @theme_boost_union_darkmode_settings
Feature: Supporting the dark mode of Moodle core in the theme_boost_union plugin, covering the dark mode tabs of the settings
  In order to use the features
  As admin
  I need to be able to configure the light mode settings and their dark mode variants within dark mode tabs

  @javascript
  Scenario: Settings: Dark mode tabs - Switch between the light mode setting and its dark mode variant
    Given I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    # The light mode tab is active when the page is loaded.
    Then the "class" attribute of "#admin-brandcolor-darkmodetabs-light-tab" "css_element" should contain "active"
    And the "class" attribute of "#admin-brandcolor-darkmodetabs-dark-tab" "css_element" should not contain "active"
    And "#id_s_theme_boost_union_brandcolor" "css_element" should be visible
    And "#id_s_theme_boost_union_brandcolordarkmode" "css_element" should not be visible
    # Switch to the dark mode tab.
    When I click on "#admin-brandcolor-darkmodetabs-dark-tab" "css_element"
    Then the "class" attribute of "#admin-brandcolor-darkmodetabs-dark-tab" "css_element" should contain "active"
    And the "class" attribute of "#admin-brandcolor-darkmodetabs-light-tab" "css_element" should not contain "active"
    And "#id_s_theme_boost_union_brandcolordarkmode" "css_element" should be visible
    And "#id_s_theme_boost_union_brandcolor" "css_element" should not be visible
    # Switching the tab of one setting does not switch the tabs of the other settings.
    And "#id_s_theme_boost_union_linkcolor" "css_element" should be visible
    And "#id_s_theme_boost_union_linkcolordarkmode" "css_element" should not be visible
    # Switch back to the light mode tab.
    When I click on "#admin-brandcolor-darkmodetabs-light-tab" "css_element"
    Then "#id_s_theme_boost_union_brandcolor" "css_element" should be visible
    And "#id_s_theme_boost_union_brandcolordarkmode" "css_element" should not be visible

  @javascript
  Scenario: Settings: Dark mode tabs - Save the values of the light mode setting and its dark mode variant
    Given I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    And I set the field "s_theme_boost_union_brandcolor" to "#FF0000"
    And I click on "#admin-brandcolor-darkmodetabs-dark-tab" "css_element"
    And I set the field "s_theme_boost_union_brandcolordarkmode" to "#00FF00"
    And I press "Save changes"
    Then I should see "Changes saved"
    When I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    Then the field "s_theme_boost_union_brandcolor" matches value "#FF0000"
    When I click on "#admin-brandcolor-darkmodetabs-dark-tab" "css_element"
    Then the field "s_theme_boost_union_brandcolordarkmode" matches value "#00FF00"

  @javascript
  Scenario: Settings: Dark mode tabs - Show the dark mode tab right away if just the dark mode variant has a validation error
    Given I log in as "admin"
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    And I click on "#admin-brandcolor-darkmodetabs-dark-tab" "css_element"
    And I set the field "s_theme_boost_union_brandcolordarkmode" to "nonsense"
    And I press "Save changes"
    Then I should see "Some settings were not changed due to an error."
    And the "class" attribute of "#admin-brandcolor-darkmodetabs-dark-tab" "css_element" should contain "active"
    And "#id_s_theme_boost_union_brandcolordarkmode" "css_element" should be visible
    And "#id_s_theme_boost_union_brandcolor" "css_element" should not be visible
    # The tabs of the settings without a validation error still show the light mode tab.
    And the "class" attribute of "#admin-linkcolor-darkmodetabs-light-tab" "css_element" should contain "active"

  # Unfortunately, this can't be tested with Behat as a setting can only be forced in config.php and Behat does not
  # provide a way to force a setting for a single scenario.
  # Scenario: Settings: Dark mode tabs - Show the notice that a setting is forced in config.php within the tab of this setting

  @javascript
  Scenario: Settings: Dark mode tabs - Show the dark mode tabs in the admin search only if the search finds the light mode setting and its dark mode variant
    Given I log in as "admin"
    # A search term which matches the light mode setting as well as its dark mode variant shows both of them within one set of tabs.
    When I visit "/admin/search.php?query=bootstrapcolorsuccess"
    Then "#admin-bootstrapcolorsuccess .theme-boost-union-settingdarkmodetabs" "css_element" should exist
    And ".theme-boost-union-settingdarkmodetabs .theme-boost-union-settingdarkmodetabs" "css_element" should not exist
    And "#id_s_theme_boost_union_bootstrapcolorsuccess" "css_element" should be visible
    And "#id_s_theme_boost_union_bootstrapcolorsuccessdarkmode" "css_element" should not be visible
    When I click on "#admin-bootstrapcolorsuccess-darkmodetabs-dark-tab" "css_element"
    Then "#id_s_theme_boost_union_bootstrapcolorsuccessdarkmode" "css_element" should be visible
    And "#id_s_theme_boost_union_bootstrapcolorsuccess" "css_element" should not be visible
    # A search term which matches just the dark mode variant shows it as a setting of its own without any tabs.
    When I visit "/admin/search.php?query=bootstrapcolorsuccessdarkmode"
    Then ".theme-boost-union-settingdarkmodetabs" "css_element" should not exist
    And "#admin-bootstrapcolorsuccess" "css_element" should not exist
    And "#id_s_theme_boost_union_bootstrapcolorsuccessdarkmode" "css_element" should be visible
    And I should see "(Dark mode)" in the "#admin-bootstrapcolorsuccessdarkmode" "css_element"

  @javascript
  Scenario: Settings: Dark mode tabs - Use the dark mode tabs in the flavour form
    Given I log in as "admin"
    When I navigate to "Appearance > Boost Union > Flavours" in site administration
    And I click on "Create flavour" "button"
    And I expand all fieldsets
    And I set the field "Title" to "My shiny new flavour"
    # The light mode tab is active when the page is loaded.
    Then "#colourpicker_brandcolour" "css_element" should be visible
    And "#colourpicker_brandcolourdarkmode" "css_element" should not be visible
    When I set the field "look_brandcolor" to "#FF0000"
    And I click on "#fitem_colourpicker_brandcolour-darkmodetabs-dark-tab" "css_element"
    Then "#colourpicker_brandcolourdarkmode" "css_element" should be visible
    And "#colourpicker_brandcolour" "css_element" should not be visible
    When I set the field "look_brandcolordarkmode" to "#00FF00"
    And I click on "Save changes" "button"
    And I click on ".action-edit" "css_element" in the "My shiny new flavour" "table_row"
    And I expand all fieldsets
    Then the field "look_brandcolor" matches value "#FF0000"
    When I click on "#fitem_colourpicker_brandcolour-darkmodetabs-dark-tab" "css_element"
    Then the field "look_brandcolordarkmode" matches value "#00FF00"

  @javascript
  Scenario: Settings: Dark mode tabs - Show the dark mode tab right away if the URL points to the dark mode variant
    Given I log in as "admin"
    # In the admin search.
    When I visit "/admin/search.php?query=bootstrapcolorsuccess#admin-bootstrapcolorsuccessdarkmode"
    Then the "class" attribute of "#admin-bootstrapcolorsuccess-darkmodetabs-dark-tab" "css_element" should contain "active"
    And "#id_s_theme_boost_union_bootstrapcolorsuccessdarkmode" "css_element" should be visible
    And "#id_s_theme_boost_union_bootstrapcolorsuccess" "css_element" should not be visible
    # On the settings page (where the admin tab with the setting has to be the active one, which is the case if it was the last visited one).
    When I navigate to "Appearance > Boost Union > Look" in site administration
    And I click on "Site branding" "link" in the "#adminsettings .nav-tabs" "css_element"
    # The settings page has to be left first as the browser would not load it again if just the anchor in the URL changes.
    And I am on site homepage
    And I visit "/admin/settings.php?section=theme_boost_union_look#admin-bootstrapcolorsuccessdarkmode"
    Then the "class" attribute of "#admin-bootstrapcolorsuccess-darkmodetabs-dark-tab" "css_element" should contain "active"
    And "#id_s_theme_boost_union_bootstrapcolorsuccessdarkmode" "css_element" should be visible
    And "#id_s_theme_boost_union_bootstrapcolorsuccess" "css_element" should not be visible
    # The tabs of the other settings still show the light mode tab.
    And the "class" attribute of "#admin-brandcolor-darkmodetabs-light-tab" "css_element" should contain "active"
