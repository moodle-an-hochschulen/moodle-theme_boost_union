@theme @theme_boost_union @theme_boost_union_smartmenusettings @theme_boost_union_smartmenusettings_menus @theme_boost_union_smartmenusettings_menus_navigation
Feature: Configuring the theme_boost_union plugin on the "Smart menus" page, navigating through the levels of the individual smart menus
  In order to use the features
  As admin
  I need to be able to configure the theme Boost Union plugin

  Background:
    # For this feature, we would not really need the home and my courses nodes. However, we still enable them to keep the feature
    # and the steps with the 'More' menu in particular consistent with the other smart menu features.
    Given the following config values are set as admin:
      | config          | value |
      | enablemyhome    | 1     |
      | enablemycourses | 1     |
    And the following "courses" exist:
      | fullname     | shortname | category |
      | Test course1 | C1        | 0        |
      | Test course2 | C2        | 0        |

  @javascript
  Scenario: Smartmenu: Menus: Navigation - Make full submenu header clickable
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links                          |
      | location | Main navigation, Menu bar, User menu |
    And the following "theme_boost_union > smart menu item" exists:
      | menu     | Quick links       |
      | title    | Available courses |
      | itemtype | Dynamic courses   |
      | category | 0                 |
      | itemmode | Submenu           |
    When I log in as "admin"
    And I click on "Quick links" "link" in the ".primary-navigation" "css_element"
    And I click on "Available courses" "link" in the ".primary-navigation" "css_element"
    Then I should see "Test course1" in the ".primary-navigation" "css_element"
    And I should see "Test course2" in the ".primary-navigation" "css_element"
    And I should see "Available courses" in the ".primary-navigation .header .carousel-navigation-link" "css_element"
    # Primary navigation.
    And I click on ".carousel-item.active .header" "css_element" in the ".primary-navigation" "css_element"
    Then I should see "Available courses" in the ".primary-navigation .carousel-item" "css_element"
    And I should not see "Available courses" in the ".primary-navigation .header .carousel-navigation-link" "css_element"
    And I should not see "Test course1" in the ".primary-navigation" "css_element"
    # User menu (where the header becomes fully clickable as soon as a smart menu is added).
    And I click on "#user-menu-toggle" "css_element"
    And I click on "Quick links" "link" in the "#usermenu-carousel" "css_element"
    And I click on "Available courses" "link" in the "#usermenu-carousel" "css_element"
    Then I should see "Test course1" in the "#usermenu-carousel" "css_element"
    And I should see "Test course2" in the "#usermenu-carousel" "css_element"
    And I should see "Available courses" in the "#usermenu-carousel .carousel-item.active .header .carousel-navigation-link" "css_element"
    And I click on ".carousel-item.active .header" "css_element" in the "#usermenu-carousel" "css_element"
    Then I should see "Available courses" in the "#usermenu-carousel .carousel-item.active" "css_element"
    And I should not see "Available courses" in the "#usermenu-carousel .carousel-item.active .header .carousel-navigation-link" "css_element"
    And I should not see "Test course1" in the "#usermenu-carousel" "css_element"

  @javascript
  Scenario: Smartmenu: Menus: Navigation - Opening a smart menu submenu should not scroll to top of the page
    Given the following "theme_boost_union > smart menu" exists:
      | title    | All courses     |
      | location | Main navigation |
      | mode     | Submenu         |
    And the following "theme_boost_union > smart menu item" exists:
      | menu     | All courses     |
      | title    | Category 1      |
      | itemtype | Dynamic courses |
      | itemmode | Submenu         |
    When I log in as "admin"
    And I change the viewport size to "medium"
    And I am on "Test course1" course homepage
    And I make the navbar fixed
    Then I scroll page to DOM element with ID "page-footer"
    And I click on "All courses" "link" in the ".primary-navigation" "css_element"
    And I click on "Category 1" "link" in the ".primary-navigation" "css_element"
    Then page top is not at the top of the viewport

  @javascript
  Scenario: Smartmenu: Menus: Navigation - Navigate through all levels of a smart menu in the user menu with the arrow keys
    # The courses of the "Course list" item are shown on the third level of the menu.
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | User menu   |
    And the following "theme_boost_union > smart menu item" exists:
      | menu     | Quick links     |
      | title    | Course list     |
      | itemtype | Dynamic courses |
      | itemmode | Submenu         |
    When I log in as "admin"
    And I click on "#user-menu-toggle" "css_element"
    And I set the focus on the "//div[@id='usermenu-carousel']//div[contains(@class, 'carousel-item') and contains(@class, 'active')]//a[normalize-space() = 'Quick links']" "xpath_element"
    # The backward arrow key does not slide the carousel on the main level.
    And I press the left key
    Then I should see "Profile" in the "#usermenu-carousel .carousel-item.active" "css_element"
    And the focused element is "Quick links" "link" in the "#usermenu-carousel .carousel-item.active" "css_element"
    # The forward arrow key opens the second level and focuses it.
    And I press the right key
    And I should see "Course list" in the "#usermenu-carousel .carousel-item.active" "css_element"
    And I should not see "Profile" in the "#usermenu-carousel .carousel-item.active" "css_element"
    And the focused element is "#usermenu-carousel .carousel-item.active" "css_element"
    # The forward arrow key opens the third level and focuses it.
    And I set the focus on the "//div[@id='usermenu-carousel']//div[contains(@class, 'carousel-item') and contains(@class, 'active')]//a[normalize-space() = 'Course list']" "xpath_element"
    And the focused element is "Course list" "link" in the "#usermenu-carousel .carousel-item.active" "css_element"
    And I press the right key
    And I should see "Test course1" in the "#usermenu-carousel .carousel-item.active" "css_element"
    And the focused element is "#usermenu-carousel .carousel-item.active" "css_element"
    # The backward arrow key returns to the second level and focuses the link which opened the third level.
    And I press the left key
    And I should see "Course list" in the "#usermenu-carousel .carousel-item.active" "css_element"
    And I should not see "Test course1" in the "#usermenu-carousel .carousel-item.active" "css_element"
    And the focused element is "Course list" "link" in the "#usermenu-carousel .carousel-item.active" "css_element"
    # The backward arrow key returns to the main level and focuses the link which opened the second level.
    And I press the left key
    And I should see "Profile" in the "#usermenu-carousel .carousel-item.active" "css_element"
    And the focused element is "Quick links" "link" in the "#usermenu-carousel .carousel-item.active" "css_element"

  @javascript
  Scenario Outline: Smartmenu: Menus: Navigation - Navigate through the third level of a smart menu with the arrow keys
    # The courses of the "Course list" item are shown on the third level of the menu.
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links               |
      | location | Main navigation, Menu bar |
    And the following "theme_boost_union > smart menu item" exists:
      | menu     | Quick links     |
      | title    | Course list     |
      | itemtype | Dynamic courses |
      | itemmode | Submenu         |
    When I log in as "admin"
    And I click on "Quick links" "link" in the "<container>" "css_element"
    And I set the focus on the "//<xpathcontainer>//div[contains(@class, 'carousel-item') and contains(@class, 'active')]//a[normalize-space() = 'Course list']" "xpath_element"
    # The forward arrow key opens the third level and focuses it.
    And I press the right key
    Then I should see "Test course1" in the "<container> .carousel-item.active" "css_element"
    And the focused element is "<container> .carousel-item.active" "css_element"
    # The backward arrow key returns to the second level and focuses the link which opened the third level.
    And I press the left key
    And I should not see "Test course1" in the "<container> .carousel-item.active" "css_element"
    And the focused element is "Course list" "link" in the "<container> .carousel-item.active" "css_element"

    Examples:
      | container            | xpathcontainer                               |
      | .primary-navigation  | div[contains(@class, 'primary-navigation')]  |
      | .boost-union-menubar | nav[contains(@class, 'boost-union-menubar')] |
