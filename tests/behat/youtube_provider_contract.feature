@mod @mod_videolearningtool @mod_videolearningtool_youtube_provider @javascript
Feature: YouTube provider contracts remain deterministic in the browser
  In order to verify provider parity without public network availability
  As a Video Learning Tool learner
  I need the production YouTube adapter to run against a local deterministic SDK double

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
      | activity   | course | name                       | behatproviderfixture | allowseekforward | allowseekbackward | resumeplayback |
      | videolearningtool | C1     | YouTube provider contracts | youtube              | 0                | 1                 | 1              |

  Scenario: Resume play pause and seek policy use the production YouTube adapter
    Given "student1" watched "YouTube provider contracts" through "12" seconds
    And I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "YouTube provider contracts" "link"
    Then the deterministic Video Learning Tool "youtube" provider is ready
    And the "youtube" provider time is between "11" and "13"
    When I play the deterministic Video Learning Tool "youtube" provider
    Then the "youtube" provider time is between "14" and "20"
    When I pause the deterministic Video Learning Tool "youtube" provider
    Then the playback credit window for "student1" in "YouTube provider contracts" is closed by an accepted pause
    When I seek the deterministic Video Learning Tool "youtube" provider to "5" seconds
    Then the "youtube" provider time is between "4" and "6"
    And the Video Learning Tool browser resume position reaches "5" seconds
    When I seek the deterministic Video Learning Tool "youtube" provider to "30" seconds
    Then the "youtube" provider time is between "4.75" and "5.25"

  Scenario: No-forward-seek playback still persists periodic heartbeats before pause
    Given the following config values are set as admin:
      | heartbeatinterval | 5 | mod_videolearningtool |
    And I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "YouTube provider contracts" "link"
    Then the deterministic Video Learning Tool "youtube" provider is ready
    When I play the deterministic Video Learning Tool "youtube" provider
    And I watch the Video Learning Tool player through "12" seconds
    Then the "youtube" provider time is between "12" and "17"
    When I pause the deterministic Video Learning Tool "youtube" provider
    Then the playback credit window for "student1" in "YouTube provider contracts" is closed by an accepted pause
    And the watched Video Learning Tool progress for "student1" in "YouTube provider contracts" is contiguous and retained
