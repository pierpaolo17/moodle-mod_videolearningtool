@mod @mod_videolearningtool @mod_videolearningtool_html5_playback @javascript
Feature: HTML5 playback contracts remain stable in the browser
  In order to keep resume and basic playback behaviour aligned with validated progress
  As a Video Learning Tool learner
  I need the local HTML5 adapter to resume, seek backward and play or pause deterministically

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email |
      | student1 | Student | One | student1@example.com |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1 | 0 |
    And the following "course enrolments" exist:
      | user | course | role |
      | student1 | C1 | student |
    And the following "activities" exist:
      | activity   | course | name               | behathtml5fixture | allowseekforward | allowseekbackward | resumeplayback |
      | videolearningtool | C1     | Playback contracts | 1                 | 0                | 1                 | 1              |

  Scenario: Validated progress resumes at the saved HTML5 position
    Given "student1" watched "Playback contracts" through "12" seconds
    And I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Playback contracts" "link"
    Then the Video Learning Tool HTML5 media is ready
    And the Video Learning Tool HTML5 media time is between "11" and "13"

  Scenario: A backward seek remains allowed inside validated progress
    Given "student1" watched "Playback contracts" through "20" seconds
    And I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Playback contracts" "link"
    Then the Video Learning Tool HTML5 media is ready
    And the Video Learning Tool HTML5 media time is between "19" and "21"
    When I seek the Video Learning Tool HTML5 media to "5" seconds
    Then the Video Learning Tool HTML5 media time is between "4" and "6"

  Scenario: The learner can play and pause the deterministic HTML5 media
    Given I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Playback contracts" "link"
    Then the Video Learning Tool HTML5 media is ready
    When I click on ".videolearningtool-ctrl-play" "css_element"
    Then the Video Learning Tool HTML5 media playback is "playing"
    And the Video Learning Tool HTML5 media time is between "2" and "8"
    When I click on ".videolearningtool-ctrl-play" "css_element"
    Then the Video Learning Tool HTML5 media playback is "paused"
    And the playback credit window for "student1" in "Playback contracts" is closed by an accepted pause

  Scenario: Persistent player notices survive a transient validation alert
    Given the following "activities" exist:
      | activity   | course | name            | behathtml5fixture | allowseekforward | resumeplayback | studentnotesenabled |
      | videolearningtool | C1     | Stacked notices | 1                 | 0                | 1              | 1                   |
    And "student1" watched "Stacked notices" through "12" seconds
    And I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Stacked notices" "link"
    Then the Video Learning Tool HTML5 media is ready
    And ".videolearningtool-resume-notice" "css_element" should exist
    And ".videolearningtool-seek-policy-notice" "css_element" should exist
    When I press "Save note"
    Then ".videolearningtool-status-message[role=\"alert\"]" "css_element" should exist
    And ".videolearningtool-resume-notice" "css_element" should exist
    And ".videolearningtool-seek-policy-notice" "css_element" should exist
    When I click on ".videolearningtool-status-message .videolearningtool-inline-notice-close" "css_element"
    Then ".videolearningtool-status-message" "css_element" should not exist
    And ".videolearningtool-resume-notice" "css_element" should exist
    And ".videolearningtool-seek-policy-notice" "css_element" should exist

  Scenario: A second manual pause keeps viewing saved before the first pause
    Given I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Playback contracts" "link"
    Then the Video Learning Tool HTML5 media is ready
    When I click on ".videolearningtool-ctrl-play" "css_element"
    Then the Video Learning Tool HTML5 media time is between "3" and "8"
    When I click on ".videolearningtool-ctrl-play" "css_element"
    Then the Video Learning Tool HTML5 media playback is "paused"
    And the playback credit window for "student1" in "Playback contracts" is closed by an accepted pause
    When I click on ".videolearningtool-ctrl-play" "css_element"
    And I watch the Video Learning Tool player through "12" seconds
    Then the Video Learning Tool HTML5 media time is between "12" and "17"
    When I click on ".videolearningtool-ctrl-play" "css_element"
    Then the Video Learning Tool HTML5 media playback is "paused"
    And the playback credit window for "student1" in "Playback contracts" is closed by an accepted pause
    And the watched Video Learning Tool progress for "student1" in "Playback contracts" is contiguous and retained
