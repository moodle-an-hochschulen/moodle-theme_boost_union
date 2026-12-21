@theme @theme_boost_union @theme_boost_union_backup_restore @core_backup
Feature: Backup and restore course-specific Boost Union settings
  In order to preserve course customizations
  As a teacher or admin
  I need course-specific theme settings to be included in course backups

  Background:
    Given the following "users" exist:
      | username |
      | teacher1 |
    And the following "courses" exist:
      | fullname | shortname | format |
      | Course 1 | C1        | topics |
      | Course 2 | C2        | topics |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
      | teacher1 | C2     | editingteacher |
    Given the following config values are set as admin:
      | config                                   | value               | plugin            |
      | courseheaderenabled                      | yes                 | theme_boost_union |
      | courseheaderenabled_courseoverride       | 1                   | theme_boost_union |
      | courseheaderlayout                       | headingabove        | theme_boost_union |
      | courseheaderlayout_courseoverride        | 1                   | theme_boost_union |
      | courseheaderheight                       | 150px               | theme_boost_union |
      | courseheaderheight_courseoverride        | 1                   | theme_boost_union |
      | courseheaderimageposition                | left top            | theme_boost_union |
      | courseheaderimageposition_courseoverride | 1                   | theme_boost_union |
      | courseheaderimagesource                  | dedicatedplusglobal | theme_boost_union |
      | sectionzeroappearance_courseoverride     | 1                   | theme_boost_union |
      | sectiononeplusappearance_courseoverride  | 1                   | theme_boost_union |
    And the following config values are set as admin:
      | enableasyncbackup | 0 |
    And I log in as "teacher1"
    And I am on the "Course 1" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    And I set the following fields to these values:
      | Enable enhanced course header | yes                                 |
      | Course header layout          | stacked                             |
      | Course header height          | 250px                               |
      | Course header image position  | right center                        |
      | Appearance of section 0       | Show section 0 without collapsing   |
      | Appearance of sections ≥ 1     | Show sections ≥ 1 without collapsing |
    And I upload "theme/boost_union/tests/fixtures/login_bg1.png" file to "Course header image" filemanager
    And I press "Save and display"
    And I log out

  @javascript @_file_upload
  Scenario Outline: Course-specific settings are preserved in backup and restore (when restoring into a new course, performed by the admin)
    When I log in as "admin"
    And I backup "Course 1" course using this options:
      | Confirmation | Filename | test_backup.mbz |
    And I restore "test_backup.mbz" backup into a new course using this options:
      | Settings | Include course header settings | <include> |
    And I am on the "Course 1 copy 1" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    # We cannot cover the 'no' case here due to the hide_if rules in the form.
    Then the field "Enable enhanced course header" matches value "<enable>"
    And the field "Course header layout" matches value "<layout>"
    And the field "Course header height" matches value "<height>"
    And the field "Course header image position" matches value "<position>"
    And I <fileshouldornot> see "login_bg1.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"

    Examples:
      | include | enable    | layout    | height    | position     | fileshouldornot |
      | 1       | yes       | stacked   | 250px     | right center | should          |
      | 0       | useglobal | useglobal | useglobal | useglobal    | should not      |

  @javascript @_file_upload
  Scenario Outline: Course-specific settings are preserved in backup and restore (when restoring into the same course, performed by the teacher)
    When I log in as "teacher1"
    And I backup "Course 1" course using this options:
      | Confirmation | Filename | test_backup.mbz |
    And I am on the "Course 2" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    Then the field "Enable enhanced course header" matches value "useglobal"
    And the field "Course header layout" matches value "useglobal"
    And the field "Course header height" matches value "useglobal"
    And the field "Course header image position" matches value "useglobal"
    And I should not see "login_bg1.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"
    And I am on the "Course 2" "restore" page
    And I merge "test_backup.mbz" backup into the current course <mergestrategy>:
      | Settings | Include course header settings | <include>   |
      | Schema   | Overwrite course configuration | <overwrite> |
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    # We cannot cover the 'no' case here due to the hide_if rules in the form.
    Then the field "Enable enhanced course header" matches value "<enable>"
    And the field "Course header layout" matches value "<layout>"
    And the field "Course header height" matches value "<height>"
    And the field "Course header image position" matches value "<position>"
    And I <fileshouldornot> see "login_bg1.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"

    Examples:
      | mergestrategy                                   | include | overwrite | enable    | layout    | height    | position     | fileshouldornot |
      | after deleting it's contents using this options | 1       | Yes       | yes       | stacked   | 250px     | right center | should          |
      | after deleting it's contents using this options | 0       | Yes       | useglobal | useglobal | useglobal | useglobal    | should not      |
      | using this options                              | 1       | Yes       | yes       | stacked   | 250px     | right center | should          |
      | using this options                              | 0       | Yes       | useglobal | useglobal | useglobal | useglobal    | should not      |
      | after deleting it's contents using this options | 1       | No        | useglobal | useglobal | useglobal | useglobal    | should not      |
      | after deleting it's contents using this options | 0       | No        | useglobal | useglobal | useglobal | useglobal    | should not      |
      | using this options                              | 1       | No        | useglobal | useglobal | useglobal | useglobal    | should not      |
      | using this options                              | 0       | No        | useglobal | useglobal | useglobal | useglobal    | should not      |

  @javascript @_file_upload
  Scenario Outline: Course-specific settings are only restored if the restoring user is allowed to override them in the target course
    Given the following "permission overrides" exist:
      | capability                                     | permission          | role           | contextlevel | reference |
      | theme/boost_union:overridecourseheaderincourse | <headerpermission>  | editingteacher | Course       | C2        |
      | theme/boost_union:overridesectionincourse      | <sectionpermission> | editingteacher | Course       | C2        |
    When I log in as "teacher1"
    And I backup "Course 1" course using this options:
      | Confirmation | Filename | test_backup.mbz |
    And I am on the "Course 2" "restore" page
    And I merge "test_backup.mbz" backup into the current course using this options:
      | Settings | Include course header settings | 1   |
      | Schema   | Overwrite course configuration | Yes |
    And I log out
    # The teacher might not be allowed to see the settings in the course settings form, so we check the result as admin.
    And I log in as "admin"
    # As the course configuration was overwritten, course 2 was renamed during the restore.
    And I am on the "Course 1 copy 1" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    Then the field "Enable enhanced course header" matches value "<enable>"
    And the field "Course header layout" matches value "<layout>"
    And the field "Course header height" matches value "<height>"
    And the field "Course header image position" matches value "<position>"
    And I <fileshouldornot> see "login_bg1.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"
    And the field "Appearance of section 0" matches value "<sectionzero>"
    And the field "Appearance of sections ≥ 1" matches value "<sectiononeplus>"

    Examples:
      | headerpermission | sectionpermission | enable    | layout    | height    | position     | fileshouldornot | sectionzero    | sectiononeplus |
      | Allow            | Allow             | yes       | stacked   | 250px     | right center | should          | notcollapsible | notcollapsible |
      | Prevent          | Allow             | useglobal | useglobal | useglobal | useglobal    | should not      | notcollapsible | notcollapsible |
      | Allow            | Prevent           | yes       | stacked   | 250px     | right center | should          | useglobal      | useglobal      |

  @javascript @_file_upload
  Scenario Outline: Course-specific settings are preserved in backup and restore (when restoring into the same course) and an existing coure header image is cleared
    Given I log in as "teacher1"
    And I am on the "Course 2" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    And I upload "theme/boost_union/tests/fixtures/login_bg2.png" file to "Course header image" filemanager
    And I press "Save and display"
    When I backup "Course 1" course using this options:
      | Confirmation | Filename | test_backup.mbz |
    And I am on the "Course 2" "restore" page
    And I merge "test_backup.mbz" backup into the current course <mergestrategy>:
      | Settings | Include course header settings | 1           |
      | Schema   | Overwrite course configuration | <overwrite> |
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    Then I <shouldornot> see "login_bg1.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"
    And I <shouldornotinverse> see "login_bg2.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"

    Examples:
      | mergestrategy                                   | overwrite | shouldornot | shouldornotinverse |
      | after deleting it's contents using this options | Yes       | should      | should not         |
      | using this options                              | Yes       | should      | should not         |
      | after deleting it's contents using this options | No        | should not  | should not         |
      | using this options                              | No        | should not  | should             |

  @javascript @_file_upload
  Scenario: Course-specific settings are preserved when copying a course (performed by the admin)
    # Workaround for https://moodle.atlassian.net/browse/MDL-86764
    Given the following config values are set as admin:
      | config         | value      |
      | backup_version | 2010072300 |
    When I log in as "admin"
    And I am on the "Course 1" "course" page
    And I navigate to "Course reuse" in current page administration
    And I click on "Copy course" "link"
    And I set the following fields to these values:
      | Course full name  | Course 1 Copy |
      | Course short name | C1COPY        |
    And I press "Copy and view"
    And I run all adhoc tasks
    And I am on the "Course 1 Copy" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    Then the field "Enable enhanced course header" matches value "yes"
    And the field "Course header layout" matches value "stacked"
    And the field "Course header height" matches value "250px"
    And the field "Course header image position" matches value "right center"
    And I should see "login_bg1.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"

  @javascript @_file_upload
  Scenario Outline: Course-specific settings are only preserved when copying a course if the copying user is allowed to override them
    # Workaround for https://moodle.atlassian.net/browse/MDL-86764
    Given the following config values are set as admin:
      | config         | value      |
      | backup_version | 2010072300 |
    And the following "users" exist:
      | username |
      | manager1 |
    And the following "role assigns" exist:
      | user     | role    | contextlevel | reference |
      | manager1 | manager | System       |           |
    And the following "permission overrides" exist:
      | capability                                     | permission          | role    | contextlevel | reference |
      | theme/boost_union:overridecourseheaderincourse | <headerpermission>  | manager | System       |           |
      | theme/boost_union:overridesectionincourse      | <sectionpermission> | manager | System       |           |
    When I log in as "manager1"
    And I am on the "Course 1" "course" page
    And I navigate to "Course reuse" in current page administration
    And I click on "Copy course" "link"
    And I set the following fields to these values:
      | Course full name  | Course 1 Copy |
      | Course short name | C1COPY        |
    And I press "Copy and view"
    # The course copy is executed by an adhoc task, i.e. not within the session of the copying user.
    And I run all adhoc tasks
    And I log out
    # The manager might not be allowed to see the settings in the course settings form, so we check the result as admin.
    And I log in as "admin"
    And I am on the "Course 1 Copy" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    Then the field "Enable enhanced course header" matches value "<enable>"
    And the field "Course header layout" matches value "<layout>"
    And the field "Course header height" matches value "<height>"
    And the field "Course header image position" matches value "<position>"
    And I <fileshouldornot> see "login_bg1.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"
    And the field "Appearance of section 0" matches value "<sectionzero>"
    And the field "Appearance of sections ≥ 1" matches value "<sectiononeplus>"

    Examples:
      | headerpermission | sectionpermission | enable    | layout    | height    | position     | fileshouldornot | sectionzero    | sectiononeplus |
      | Allow            | Allow             | yes       | stacked   | 250px     | right center | should          | notcollapsible | notcollapsible |
      | Prevent          | Allow             | useglobal | useglobal | useglobal | useglobal    | should not      | notcollapsible | notcollapsible |
      | Allow            | Prevent           | yes       | stacked   | 250px     | right center | should          | useglobal      | useglobal      |

  @javascript @_file_upload
  Scenario Outline: Course-specific settings are transferred during course import (performed by the teacher)
    Given the following config values are set as admin:
      | config                     | value     | plugin            |
      | courseheaderimporttransfer | <setting> | theme_boost_union |
    And the following "permission overrides" exist:
      | capability                                         | permission   | role           | contextlevel | reference |
      | theme/boost_union:transfercourseheaderduringimport | <permission> | editingteacher | Course       | C2        |
    When I log in as "teacher1"
    And I am on the "Course 2" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    Then the field "Enable enhanced course header" matches value "useglobal"
    And the field "Course header layout" matches value "useglobal"
    And the field "Course header height" matches value "useglobal"
    And the field "Course header image position" matches value "useglobal"
    And I should not see "login_bg1.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"
    And I am on the "Course 2" "course" page
    And I navigate to "Course reuse" in current page administration
    And I click on "Import" "link"
    And I click on "importid" "radio" in the "Course 1" "table_row"
    And I press "Continue"
    And I press "Jump to final step"
    And I am on the "Course 2" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    # We cannot cover the 'no' case here due to the hide_if rules in the form.
    Then the field "Enable enhanced course header" matches value "<enable>"
    And the field "Course header layout" matches value "<layout>"
    And the field "Course header height" matches value "<height>"
    And the field "Course header image position" matches value "<position>"
    And I <fileshouldornot> see "login_bg1.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"

    Examples:
      | setting      | permission | enable    | layout    | height    | position     | fileshouldornot |
      | never        | Allow      | useglobal | useglobal | useglobal | useglobal    | should not      |
      | bycapability | Allow      | yes       | stacked   | 250px     | right center | should          |
      | bycapability | Prevent    | useglobal | useglobal | useglobal | useglobal    | should not      |
      | always       | Allow      | yes       | stacked   | 250px     | right center | should          |

  @javascript @_file_upload
  Scenario Outline: Course-specific settings are transferred during course import and an existing coure header image is cleared
    Given the following config values are set as admin:
      | config                     | value     | plugin            |
      | courseheaderimporttransfer | <setting> | theme_boost_union |
    And I log in as "teacher1"
    And I am on the "Course 2" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    And I upload "theme/boost_union/tests/fixtures/login_bg2.png" file to "Course header image" filemanager
    And I press "Save and display"
    When I am on the "Course 2" "course" page
    And I navigate to "Course reuse" in current page administration
    And I click on "Import" "link"
    And I click on "importid" "radio" in the "Course 1" "table_row"
    And I press "Continue"
    And I press "Jump to final step"
    And I am on the "Course 2" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    Then I <shouldornot> see "login_bg1.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"
    And I <shouldornotinverse> see "login_bg2.png" in the "#id_theme_boost_union_courseheaderimage_filemanager_fieldset" "css_element"

    Examples:
      | setting | shouldornot | shouldornotinverse |
      | never   | should not  | should             |
      | always  | should      | should not         |

  @javascript @_file_upload
  Scenario Outline: Remaining course-specific settings (which do not have a restore control) are backupped and restored regardless of the restore options
    When I log in as "admin"
    And I backup "Course 1" course using this options:
      | Confirmation | Filename | test_backup.mbz |
    And I restore "test_backup.mbz" backup into a new course using this options:
      | Settings | Include course header settings | <includeheader> |
    And I am on the "Course 1 copy 1" "course" page
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    # Course settings which are registered without a 'restorecontrolledby' in
    # \theme_boost_union\coursesettings\coursesettings::get_course_settings_config() are not
    # gated by any restore checkbox. They are therefore always restored.
    # When adding a new course setting without a 'restorecontrolledby', add it to the Background and to these examples.
    Then the field "<settingfield>" matches value "<settingvalue>"

    Examples:
      | includeheader | settingfield              | settingvalue                        |
      | 1             | Appearance of section 0   | Show section 0 without collapsing   |
      | 0             | Appearance of section 0   | Show section 0 without collapsing   |
      | 1             | Appearance of sections ≥ 1 | Show sections ≥ 1 without collapsing |
      | 0             | Appearance of sections ≥ 1 | Show sections ≥ 1 without collapsing |
