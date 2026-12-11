@mod @mod_videolearningtool @mod_videolearningtool_focus_exception @javascript
Feature: Course focus exceptions preserve visible split-view accessibility
  In order to use visible side-by-side tools without bypassing hidden-tab protection
  As a Video Learning Tool learner
  I need the effective player focus policy to honour the hidden course exception group

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email |
      | student1 | Student | One | student1@example.com |
      | student2 | Student | Two | student2@example.com |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1 | 0 |
    And the following "course enrolments" exist:
      | user | course | role |
      | student1 | C1 | student |
      | student2 | C1 | student |
    And the following "activities" exist:
      | activity | course | name | behathtml5fixture | pauseonfocusloss |
      | videolearningtool | C1 | Focus policy | 1 | 1 |
    And the following "group members" exist:
      | group | user |
      | mod_videolearningtool_focus_exception | student2 |

  Scenario Outline: The player receives the focus policy for the current learner
    Given the following config values are set as admin:
      | focuslosspolicy | <sitepolicy> | mod_videolearningtool |
    And I log in as "<learner>"
    And I am on "Course 1" course homepage
    When I click on "Focus policy" "link"
    Then the Video Learning Tool focus policy is "<effective>"

    Examples:
      | sitepolicy | learner  | effective  |
      | hiddenonly | student1 | strict     |
      | hiddenonly | student2 | hiddenonly |
      | strict     | student1 | strict     |
      | strict     | student2 | hiddenonly |
