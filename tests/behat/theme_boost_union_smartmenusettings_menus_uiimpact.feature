@theme @theme_boost_union @theme_boost_union_smartmenusettings @theme_boost_union_smartmenusettings_menus @theme_boost_union_smartmenusettings_menus_uiimpact
Feature: Configuring the theme_boost_union plugin on the "Smart menus" page, verifying the impact of the smart menus on the rest of the user interface
  In order to use the features
  As admin
  I need to be able to configure the theme Boost Union plugin

  # The smart menu menu bar is shown above the navbar and moves the navbar and all elements which are positioned
  # relative to the navbar down by its height of 40px. The scenarios in this feature verify that these elements are
  # placed correctly when the menu bar is shown and that they remain at their Moodle core position when the menu bar
  # is not shown (because there is no menu in the menu bar location, because the user is not allowed to see the menu
  # or because the menu bar is hidden on the current device).
  # For this purpose, each scenario creates a smart menu with one item and gets, in addition to the location of the
  # menu, the roles to which the item is restricted (itemroles). If the only item of the menu is restricted to
  # managers, the students and teachers who run the scenarios do not see the menu bar and all elements have to remain
  # at their Moodle core position.
  # In addition to that, the smart menu bottom bar is shown at the bottom of the viewport on small screens. The
  # scenarios verify as well that the drawers are placed between the navbar and the bottom bar there and that the
  # bottom bar alone does not move anything down.
  # Please note: Moodle core does not show the navbar with a fixed position in Behat runs (see body.behat-site in
  # theme/boost/scss/moodle/debug.scss). That's why the scenarios verify the position of the elements themselves
  # instead of verifying that they are not covered by the navbar.

  Background:
    Given the following config values are set as admin:
      | config                      | value   | plugin            |
      | courselistingpresentation   | cards   | theme_boost_union |
      | categorylistingpresentation | boxlist | theme_boost_union |
    And the following config values are set as admin:
      | config                    | value |
      | messaging                 | 1     |
      # We set courseswithsummarieslimit to a really small value to get the sticky category headers on the category
      # overview page with just a few test courses.
      | courseswithsummarieslimit | 1     |
    And the following "users" exist:
      | username | firstname | lastname |
      | teacher1 | Teacher   | One      |
      | student1 | Student   | One      |
      | manager1 | Manager   | One      |
    And the following "system role assigns" exist:
      | user     | course               | role    |
      | manager1 | Acceptance test site | manager |
    And the following "categories" exist:
      | name        | category | idnumber |
      | Category A  | 0        | CATA     |
      | Category B  | 0        | CATB     |
      | Category BB | CATB     | CATBB    |
    And the following "courses" exist:
      | fullname | shortname | category | numsections | initsections |
      | Course 1 | C1        | CATA     | 40          | 1            |
      | Course 2 | C2        | CATBB    | 1           | 0            |
      | Course 3 | C3        | CATBB    | 1           | 0            |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
      | student1 | C1     | student        |
    And the following "activities" exist:
      | activity | name     | course | idnumber | timelimit | grade_forum |
      | assign   | Assign 1 | C1     | assign1  |           |             |
      | quiz     | Quiz 1   | C1     | quiz1    | 3600      |             |
      | book     | Book 1   | C1     | book1    |           |             |
      | forum    | Forum 1  | C1     | forum1   |           | 100         |
    And the following "question categories" exist:
      | contextlevel    | reference | name           |
      | Activity module | quiz1     | Test questions |
    And the following "questions" exist:
      | questioncategory | qtype     | name | questiontext   |
      | Test questions   | truefalse | TF1  | First question |
    And quiz "Quiz 1" contains the following questions:
      | question | page |
      | TF1      | 1    |
    And the following "mod_book > chapters" exist:
      | book   | title     | content        |
      | Book 1 | Chapter 1 | First chapter  |
      | Book 1 | Chapter 2 | Second chapter |
    And the following "blocks" exist:
      | blockname      | contextlevel | reference | pagetypepattern | defaultregion |
      | calendar_month | Course       | C1        | course-view-*   | side-pre      |
    # All users start with both drawers closed, the scenarios open the drawers as needed.
    And the following "user preferences" exist:
      | user     | preference        | value |
      | teacher1 | drawer-open-index | 0     |
      | teacher1 | drawer-open-block | 0     |
      | student1 | drawer-open-index | 0     |
      | student1 | drawer-open-block | 0     |
      | manager1 | drawer-open-index | 0     |
      | manager1 | drawer-open-block | 0     |
    # A smart menu without any restriction makes sure that smart menus are shown to all users in any case, even if the
    # smart menu which is created by a scenario is restricted to particular roles.
    And the following "theme_boost_union > smart menu" exists:
      | title    | Main links      |
      | location | Main navigation |
    And the following "theme_boost_union > smart menu item" exists:
      | menu     | Main links         |
      | title    | Info               |
      | itemtype | Static             |
      | url      | https://moodle.org |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Move the navbar, the page and the drawer toggles down as soon as the menu bar is shown
    # In contrast to the other scenarios in this feature, this scenario verifies more than the item restriction:
    # - It restricts the menu itself as well (menuroles). A restricted menu and a menu whose items are all restricted
    #   are handled at different places in the code, but both result in the menu bar not being shown. This scenario
    #   verifies that both cases really lead to this result. As the page elements just react to the menu bar being
    #   shown or not, the other scenarios only need to verify one of the two cases.
    # - It is run by a manager as well (user) to verify that the menu bar is still shown and the elements are still
    #   moved down for the users who are allowed to see the restricted menu or item.
    # Both is only verified on large screens as the restrictions do not depend on the screen size. On medium and
    # small screens, this scenario just verifies the placement of the elements without and with the menu bar.
    Given the following "theme_boost_union > smart menu" exists:
      | title       | Quick links |
      | location    | <location>  |
      | roles       | <menuroles> |
      | rolecontext | Any         |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    When I am on the "Course 1" "course" page logged in as "<user>"
    # On large and medium screens (tablets), Moodle core shows the drawer toggles directly below the navbar. On small
    # screens (mobiles), it shows them at the bottom of the viewport (at 99% of the viewport height minus 150px) where
    # they must not be affected by the menu bar.
    # The bottom bar is shown on small screens only and must not move the navbar and the page down on its own.
    And I change the viewport size to "<viewport>"
    Then ".boost-union-menubar" "css_element" <menubarshouldornot> exist
    And DOM element ".navbar.fixed-top:not(.boost-union-menubar)" should be placed <navbartop> pixels below the top edge of the viewport
    And DOM element "#page" should have computed style "margin-top" "<pagetop>px"
    And DOM element "#page" should be placed <pagetop> pixels below the top edge of the viewport
    And DOM element ".drawer-toggler.drawer-left-toggle" should be placed <togglertop> pixels below the top edge of the viewport
    And DOM element ".drawer-toggler.drawer-right-toggle" should be placed <togglertop> pixels below the top edge of the viewport
    # On the dashboard, the page is moved down as well.
    # The dashboard is visited directly as its link is hidden in the primary navigation drawer on medium screens.
    And I visit "/my/"
    And DOM element ".navbar.fixed-top:not(.boost-union-menubar)" should be placed <navbartop> pixels below the top edge of the viewport
    And DOM element "#page" should be placed <pagetop> pixels below the top edge of the viewport

    Examples:
      | location                             | menuroles | itemroles | user     | viewport | menubarshouldornot | navbartop | pagetop | togglertop |
      | Main navigation                      |           |           | student1 | large    | should not         | 0         | 60      | 76         |
      | Menu bar                             |           |           | student1 | large    | should             | 40        | 100     | 116        |
      | Main navigation, Menu bar, User menu |           |           | student1 | large    | should             | 40        | 100     | 116        |
      | Menu bar                             | manager   |           | student1 | large    | should not         | 0         | 60      | 76         |
      | Menu bar                             | manager   |           | manager1 | large    | should             | 40        | 100     | 116        |
      | Menu bar                             |           | manager   | student1 | large    | should not         | 0         | 60      | 76         |
      | Menu bar                             |           | manager   | manager1 | large    | should             | 40        | 100     | 116        |
      | Main navigation                      |           |           | student1 | tablet   | should not         | 0         | 60      | 76         |
      | Menu bar                             |           |           | student1 | tablet   | should             | 40        | 100     | 116        |
      | Main navigation                      |           |           | student1 | mobile   | should not         | 0         | 60      | 593        |
      | Menu bar                             |           |           | student1 | mobile   | should             | 40        | 100     | 593        |
      | Bottom bar                           |           |           | student1 | mobile   | should not         | 0         | 60      | 593        |
      | Menu bar, Bottom bar                 |           |           | student1 | mobile   | should             | 40        | 100     | 593        |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Move and shorten the course index drawer and the block drawer as soon as the menu bar is shown (on large screens)
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    # On large screens, Moodle core shows the drawers directly below the navbar with the full remaining height.
    When I am on the "Course 1" "course" page logged in as "teacher1"
    And I change the viewport size to "medium"
    # The drawers are opened one after the other as Moodle core closes the course index as soon as the block drawer is
    # opened if there is not enough space for both drawers.
    And I click on ".drawer-toggler.drawer-right-toggle .btn" "css_element"
    Then DOM element "#theme_boost-drawers-blocks" should be placed <drawertop> pixels below the top edge of the viewport
    And DOM element "#theme_boost-drawers-blocks" should not exceed the bottom edge of the viewport
    And I click on "#theme_boost-drawers-blocks [data-action=closedrawer]" "css_element"
    And I click on ".drawer-toggler.drawer-left-toggle .btn" "css_element"
    And DOM element "#theme_boost-drawers-courseindex" should be placed <drawertop> pixels below the top edge of the viewport
    And DOM element "#theme_boost-drawers-courseindex" should not exceed the bottom edge of the viewport

    Examples:
      | location        | itemroles | drawertop |
      | Main navigation |           | 60        |
      | Menu bar        |           | 100       |
      | Menu bar        | manager   | 60        |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Keep the course index drawer and the block drawer above the navbar and the menu bar (on small screens)
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    # On medium and small screens, Moodle core shows the drawers above the navbar with the full viewport height. There,
    # the drawers have to cover the menu bar as well and must not be moved down, as they would exceed the bottom edge of
    # the viewport otherwise. The close buttons of the drawers have to remain clickable.
    When I am on the "Course 1" "course" page logged in as "student1"
    And I change the viewport size to "<viewport>"
    And I click on ".drawer-toggler.drawer-left-toggle .btn" "css_element"
    Then DOM element "#theme_boost-drawers-courseindex" should be placed <drawertop> pixels below the top edge of the viewport
    And DOM element "#theme_boost-drawers-courseindex" should not exceed the bottom edge of the viewport
    And I click on "#theme_boost-drawers-courseindex [data-action=closedrawer]" "css_element"
    And I click on ".drawer-toggler.drawer-right-toggle .btn" "css_element"
    And DOM element "#theme_boost-drawers-blocks" should be placed <drawertop> pixels below the top edge of the viewport
    And DOM element "#theme_boost-drawers-blocks" should not exceed the bottom edge of the viewport
    And I click on "#theme_boost-drawers-blocks [data-action=closedrawer]" "css_element"

    Examples:
      | location        | itemroles | viewport | drawertop |
      | Main navigation |           | tablet   | 0         |
      | Menu bar        |           | tablet   | 0         |
      | Menu bar        | manager   | tablet   | 0         |
      | Main navigation |           | mobile   | 0         |
      | Menu bar        |           | mobile   | 0         |
      | Menu bar        | manager   | mobile   | 0         |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Keep the primary navigation drawer above the navbar and the menu bar (on small screens)
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    # Moodle core shows the primary navigation drawer on small screens only. Like the other drawers, it is shown above
    # the navbar with the full viewport height. It has to cover the menu bar as well and must not be moved down.
    When I am on the "Course 1" "course" page logged in as "student1"
    And I change the viewport size to "mobile"
    And I click on ".navbar-toggler[data-target=theme_boost-drawers-primary]" "css_element"
    Then DOM element "#theme_boost-drawers-primary" should be placed <drawertop> pixels below the top edge of the viewport
    And DOM element "#theme_boost-drawers-primary" should not exceed the bottom edge of the viewport
    And I click on "#theme_boost-drawers-primary [data-action=closedrawer]" "css_element"

    Examples:
      | location        | itemroles | drawertop |
      | Main navigation |           | 0         |
      | Menu bar        |           | 0         |
      | Menu bar        | manager   | 0         |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Place the drawers between the navbar and the bottom bar as soon as the bottom bar is shown
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    # If the bottom bar is shown (which only happens on small screens), the navbar, the menu bar and the bottom bar are
    # shown above the drawers. Thus, the drawers are placed below the navbar (and its 1px border) and end above the
    # bottom bar (which has a height of 60px). The mobile viewport has a height of 750px.
    # If the user is not allowed to see the menu, the bottom bar is not shown and the drawers have to remain at their
    # Moodle core position, i.e. above the navbar with the full viewport height.
    When I am on the "Course 1" "course" page logged in as "student1"
    And I change the viewport size to "mobile"
    Then ".boost-union-bottom-menu" "css_element" <bottombarshouldornot> exist
    And I click on ".drawer-toggler.drawer-left-toggle .btn" "css_element"
    And DOM element "#theme_boost-drawers-courseindex" should be placed <drawertop> pixels below the top edge of the viewport
    And DOM element "#theme_boost-drawers-courseindex" should have computed style "height" "<drawerheight>px"
    And I click on "#theme_boost-drawers-courseindex [data-action=closedrawer]" "css_element"
    And I click on ".drawer-toggler.drawer-right-toggle .btn" "css_element"
    And DOM element "#theme_boost-drawers-blocks" should be placed <drawertop> pixels below the top edge of the viewport
    And DOM element "#theme_boost-drawers-blocks" should have computed style "height" "<drawerheight>px"
    And I click on "#theme_boost-drawers-blocks [data-action=closedrawer]" "css_element"
    And I open messaging
    And DOM element ".drawer[data-region=right-hand-drawer]" should be placed <drawertop> pixels below the top edge of the viewport
    And DOM element ".drawer[data-region=right-hand-drawer]" should have computed style "height" "<drawerheight>px"

    Examples:
      | location             | itemroles | bottombarshouldornot | drawertop | drawerheight |
      | Bottom bar           |           | should               | 61        | 629          |
      | Menu bar, Bottom bar |           | should               | 101       | 589          |
      | Menu bar, Bottom bar | manager   | should not           | 0         | 750          |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Place the navigation drawer of the bottom bar between the navbar and the bottom bar
    # The navigation drawer is opened with the "More" button in the bottom bar. This button is only shown if the
    # navigation items do not fit into the bottom bar. To make sure that this is the case, we enable the home and
    # my courses nodes and run the scenario as admin who sees the site administration node there as well.
    Given the following config values are set as admin:
      | config          | value |
      | enablemyhome    | 1     |
      | enablemycourses | 1     |
    And the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu     | Quick links        |
      | title    | Resources          |
      | itemtype | Static             |
      | url      | https://moodle.org |
    # The navigation drawer is placed below the navbar (and its 1px border) and ends above the bottom bar (which has
    # a height of 60px). The mobile viewport has a height of 750px.
    When I am on the "Course 1" "course" page logged in as "admin"
    And I change the viewport size to "mobile"
    And I click on "More" "button" in the ".bottom-navigation" "css_element"
    Then DOM element "#theme_boost-drawers-primary" should be placed <drawertop> pixels below the top edge of the viewport
    And DOM element "#theme_boost-drawers-primary" should have computed style "height" "<drawerheight>px"

    Examples:
      | location             | drawertop | drawerheight |
      | Bottom bar           | 61        | 629          |
      | Menu bar, Bottom bar | 101       | 589          |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Move and shorten the message drawer as soon as the menu bar is shown (and keep it above the navbar and the menu bar on small screens)
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    # On large and medium screens, Moodle core shows the message drawer below the navbar with the remaining height.
    # On small screens, it shows the message drawer above the navbar with the full viewport height. There, the drawer
    # has to cover the menu bar as well and must not be moved down.
    When I log in as "student1"
    And I change the viewport size to "<viewport>"
    And I open messaging
    Then DOM element ".drawer[data-region=right-hand-drawer]" should be placed <drawertop> pixels below the top edge of the viewport
    And DOM element ".drawer[data-region=right-hand-drawer]" should not exceed the bottom edge of the viewport

    Examples:
      | location        | itemroles | viewport | drawertop |
      | Main navigation |           | large    | 60        |
      | Menu bar        |           | large    | 100       |
      | Menu bar        | manager   | large    | 60        |
      | Main navigation |           | tablet   | 60        |
      | Menu bar        |           | tablet   | 100       |
      | Menu bar        | manager   | tablet   | 60        |
      | Main navigation |           | mobile   | 0         |
      | Menu bar        |           | mobile   | 0         |
      | Menu bar        | manager   | mobile   | 0         |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Move the sticky category headers down as soon as the menu bar is shown
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    When I log in as "student1"
    And I am on the "CATB" category page
    And I click on ".info" "css_element" in the ".course_category_tree > .content > .subcategories > .category.with_children" "css_element"
    Then ".theme_boost_union-stickycategory" "css_element" should exist
    And DOM element ".theme_boost_union-stickycategory" should have computed style "position" "sticky"
    And DOM element ".theme_boost_union-stickycategory" should have computed style "top" "<stickytop>px"

    Examples:
      | location        | itemroles | stickytop |
      | Main navigation |           | 60        |
      | Menu bar        |           | 100       |
      | Menu bar        | manager   | 60        |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Move the sticky elements of Moodle core down as soon as the menu bar is shown
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    # Please note: The sticky heading row of the grader report is moved down as well, but this cannot be verified here as
    # Moodle core does not show this row sticky in Behat runs (see body.behat-site in theme/boost/scss/moodle/debug.scss).
    # The heading row of the assignment grading table.
    When I am on the "Assign 1" "assign activity" page logged in as "teacher1"
    And I navigate to "Submissions" in current page administration
    Then DOM element ".path-mod-assign .gradingtable thead tr" should have computed style "position" "sticky"
    And DOM element ".path-mod-assign .gradingtable thead tr" should have computed style "top" "<stickytop>px"
    # The quiz timer.
    And I am on the "Quiz 1" "quiz activity" page logged in as "student1"
    And I press "Attempt quiz"
    And I click on "Start attempt" "button" in the "Start attempt" "dialogue"
    And I should see "Time left"
    And DOM element "#quiz-timer-wrapper" should have computed style "position" "sticky"
    And DOM element "#quiz-timer-wrapper" should have computed style "top" "<timertop>px"
    # The chapter navigation of the book.
    And I am on the "Book 1" "book activity" page logged in as "student1"
    And DOM element "#mod_book-chaptersnavigation" should have computed style "position" "sticky"
    And DOM element "#mod_book-chaptersnavigation" should have computed style "top" "<booktop>px"

    Examples:
      | location        | itemroles | stickytop | timertop | booktop |
      | Main navigation |           | 60        | 65       | 80      |
      | Menu bar        |           | 100       | 105      | 120     |
      | Menu bar        | manager   | 60        | 65       | 80      |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Move a PHP debugging message at the top of the page down as soon as the menu bar is shown
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    When I am on the "Course 1" "course" page logged in as "student1"
    Then a debugging message at the top of the page should be placed <messagetop> pixels below the top edge of the viewport

    Examples:
      | location        | itemroles | messagetop |
      | Main navigation |           | 60         |
      | Menu bar        |           | 100        |
      | Menu bar        | manager   | 60         |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Enlarge the scroll margin of anchor targets and focused elements as soon as the menu bar is shown
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    When I am on the "Course 1" "course" page logged in as "student1"
    And I press the tab key
    Then DOM element ":focus" should have computed style "scroll-margin-top" "<scrollmargin>px"

    Examples:
      | location        | itemroles | scrollmargin |
      | Main navigation |           | 70           |
      | Menu bar        |           | 110          |
      | Menu bar        | manager   | 70           |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Keep the focused skip links above the menu bar as soon as the menu bar is shown
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    # Moodle core shows the focused skip links at the top of the viewport with a z-index of 1031, which is one step above
    # the navbar, but the same z-index as the menu bar has. Thus, they have to be raised to remain visible.
    # If the bottom bar is shown (which only happens on small screens), the navbar and the menu bar get a z-index of
    # 1050 and 1051 and the skip links have to be raised even more.
    When I am on the "Course 1" "course" page logged in as "student1"
    And I change the viewport size to "<viewport>"
    And I press the tab key
    Then DOM element "a.visually-hidden-focusable:focus" should have computed style "position" "fixed"
    And DOM element "a.visually-hidden-focusable:focus" should have computed style "z-index" "<zindex>"

    Examples:
      | location             | itemroles | viewport | zindex |
      | Main navigation      |           | large    | 1031   |
      | Menu bar             |           | large    | 1032   |
      | Menu bar             | manager   | large    | 1031   |
      | Bottom bar           |           | mobile   | 1053   |
      | Menu bar, Bottom bar |           | mobile   | 1053   |
      | Menu bar, Bottom bar | manager   | mobile   | 1031   |

  # Please note: If the bottom bar is shown, the sticky footer of Moodle core (and the drawer toggles above it) are
  # moved up by the bottom bar height as well. This cannot be verified here as Moodle core does not enable the sticky
  # footer in Behat runs (see theme/boost/amd/src/sticky-footer.js).

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Keep the fullscreen layout above the menu bar as soon as the bottom bar is shown
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    # Moodle core shows the fullscreen layout (i.e. the grading interface of the forum) above the navbar with a z-index
    # of 1050. If the bottom bar is shown (which only happens on small screens), the navbar and the menu bar get a
    # z-index of 1050 and 1051 and the fullscreen layout has to be raised to remain above them.
    When I am on the "Forum 1" "forum activity" page logged in as "teacher1"
    And I change the viewport size to "<viewport>"
    And I press "Grade users"
    Then ".layout.fullscreen .unified-grader" "css_element" should exist
    And DOM element ".layout.fullscreen" should have computed style "z-index" "<zindex>"

    Examples:
      | location             | itemroles | viewport | zindex |
      | Main navigation      |           | mobile   | 1050   |
      | Menu bar             |           | mobile   | 1050   |
      | Bottom bar           |           | mobile   | 1053   |
      | Menu bar, Bottom bar |           | mobile   | 1053   |
      | Menu bar, Bottom bar | manager   | mobile   | 1050   |
      | Menu bar, Bottom bar |           | large    | 1050   |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Keep the notification popover and the user menu within the viewport as soon as the menu bar is shown
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    When I log in as "student1"
    # On screens with a low height, the popover is shown below the navbar and has to end within the viewport.
    And I change the viewport size to "800x360"
    And I open the notification popover
    Then DOM element "#nav-notification-popover-container .popover-region-container" should be placed <popovertoplow> pixels below the top edge of the viewport
    And DOM element "#nav-notification-popover-container .popover-region-container" should not exceed the bottom edge of the viewport
    And I reload the page
    And I click on "#user-menu-toggle" "css_element"
    # Moodle core limits the height of the user menu to the viewport height (which is 360px here) minus the navbar
    # height. This limit has to be reduced by the menu bar height.
    And DOM element "#user-action-menu" should have computed style "max-height" "<usermenumaxheight>px"
    # Please note: On very small screens (up to 480px width), Moodle core shows the popover with a fixed position, covering the
    # lower part of the navbar, and Boost Union moves it down by the menu bar height there as well. This cannot be verified
    # here as the browser window in Behat runs cannot be made narrow enough.

    Examples:
      | location        | itemroles | popovertoplow | usermenumaxheight |
      | Main navigation |           | 60            | 300               |
      | Menu bar        |           | 100           | 260               |
      | Menu bar        | manager   | 60            | 300               |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Keep the notification popover and the user menu above the bottom bar as soon as the bottom bar is shown
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Quick links |
      | location | <location>  |
    And the following "theme_boost_union > smart menu item" exists:
      | menu        | Quick links        |
      | title       | Resources          |
      | itemtype    | Static             |
      | url         | https://moodle.org |
      | roles       | <itemroles>        |
      | rolecontext | Any                |
    When I log in as "student1"
    # The bottom bar is shown on small screens only and has a height of 60px. The viewport has a height of 360px here.
    And I change the viewport size to "600x360"
    And I open the notification popover
    # Moodle core limits the height of the popover to 80% of the viewport height. This limit has to be reduced by the
    # menu bar height. As soon as the bottom bar is shown, the popover has to end above the bottom bar instead, i.e.
    # its height is limited to the viewport height minus the navbar height, the menu bar height and the bottom bar
    # height.
    Then DOM element "#nav-notification-popover-container .popover-region-container" should be placed <popovertop> pixels below the top edge of the viewport
    And DOM element "#nav-notification-popover-container .popover-region-container" should have computed style "max-height" "<popovermaxheight>px"
    And I reload the page
    And I click on "#user-menu-toggle" "css_element"
    # Moodle core limits the height of the user menu to the viewport height minus the navbar height. This limit has
    # to be reduced by the menu bar height and the bottom bar height.
    And DOM element "#user-action-menu" should have computed style "max-height" "<usermenumaxheight>px"

    Examples:
      | location             | itemroles | popovertop | popovermaxheight | usermenumaxheight |
      | Main navigation      |           | 60         | 288              | 300               |
      | Menu bar             |           | 100        | 248              | 260               |
      | Bottom bar           |           | 60         | 240              | 240               |
      | Menu bar, Bottom bar |           | 100        | 200              | 200               |
      | Menu bar, Bottom bar | manager   | 60         | 288              | 300               |

  @javascript
  Scenario Outline: Smartmenu: Menus: UI impact - Show the menu bar and move the page down only on the devices where the menu bar contains visible items
    Given the following "theme_boost_union > smart menu" exists:
      | title    | Menu bar links |
      | location | Menu bar       |
      | mode     | Inline         |
    And the following "theme_boost_union > smart menu item" exists:
      | menu     | Menu bar links    |
      | title    | Moodle org        |
      | itemtype | Static            |
      | url      | http://moodle.org |
      | itemmode | Inline            |
      | desktop  | <item1desk>       |
      | tablet   | <item1tab>        |
      | mobile   | <item1mob>        |
    And the following "theme_boost_union > smart menu item" exists:
      | menu     | Menu bar links              |
      | title    | Moodle Plugins              |
      | itemtype | Static                      |
      | url      | https://moodle.org/plugins/ |
      | itemmode | Inline                      |
      | desktop  | <item2desk>                 |
      | tablet   | <item2tab>                  |
      | mobile   | <item2mob>                  |
    When I log in as "admin"
    And I change the viewport size to "large"
    Then ".boost-union-menubar" "css_element" <menubarshouldornot> be visible
    And DOM element ".navbar.fixed-top:not(.boost-union-menubar)" should be placed <navbartop> pixels below the top edge of the viewport
    And DOM element "#page" should be placed <pagetop> pixels below the top edge of the viewport
    And I change the viewport size to "tablet"
    And ".boost-union-menubar" "css_element" <menubartabshouldornot> be visible
    And DOM element ".navbar.fixed-top:not(.boost-union-menubar)" should be placed <navbartabtop> pixels below the top edge of the viewport
    And DOM element "#page" should be placed <pagetabtop> pixels below the top edge of the viewport
    And I change the viewport size to "mobile"
    And ".boost-union-menubar" "css_element" <menubarmobshouldornot> be visible
    And DOM element ".navbar.fixed-top:not(.boost-union-menubar)" should be placed <navbarmobtop> pixels below the top edge of the viewport
    And DOM element "#page" should be placed <pagemobtop> pixels below the top edge of the viewport

    Examples:
      | item1desk | item1tab | item1mob | item2desk | item2tab | item2mob | menubarshouldornot | navbartop | pagetop | menubartabshouldornot | navbartabtop | pagetabtop | menubarmobshouldornot | navbarmobtop | pagemobtop |
      | 1         | 1        | 1        | 1         | 1        | 1        | should not         | 0         | 60      | should not            | 0            | 60         | should not            | 0            | 60         |
      | 0         | 1        | 1        | 1         | 1        | 1        | should             | 40        | 100     | should not            | 0            | 60         | should not            | 0            | 60         |
      | 1         | 0        | 1        | 1         | 1        | 1        | should not         | 0         | 60      | should                | 40           | 100        | should not            | 0            | 60         |
      | 1         | 1        | 0        | 1         | 1        | 0        | should not         | 0         | 60      | should not            | 0            | 60         | should                | 40           | 100        |
      | 0         | 0        | 1        | 0         | 0        | 1        | should             | 40        | 100     | should                | 40           | 100        | should not            | 0            | 60         |
