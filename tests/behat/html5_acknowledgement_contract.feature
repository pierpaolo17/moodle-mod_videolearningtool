@mod @mod_videolearningtool @mod_videolearningtool_acknowledgement @javascript
Feature: HTML5 acknowledgement contracts remain stable in the browser
  In order to keep explicit learner acknowledgement aligned with validated playback
  As a Video Learning Tool learner
  I need immediate and video-end acknowledgement policies to behave deterministically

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
      | activity   | course | name                     | behathtml5fixture | acknowledgementenabled | acknowledgementtext          | acknowledgementtiming |
      | videolearningtool | C1     | Anytime acknowledgement  | 1                 | 1                      | I acknowledge this statement | 0                     |
      | videolearningtool | C1     | Video-end acknowledgement | 1                 | 1                      | I acknowledge this statement | 1                     |

  Scenario: An anytime acknowledgement can be confirmed and remains persisted
    Given I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Anytime acknowledgement" "link"
    Then I should see "Acknowledgement"
    And I should see "I acknowledge this statement"
    And "#id_ackconfirm:not([disabled])" "css_element" should exist
    And "#videolearningtool-acknowledgement-submit:not([disabled])" "css_element" should exist
    When I click on "#id_ackconfirm" "css_element"
    And I press "Confirm acknowledgement"
    Then I should see "Your acknowledgement has been recorded."
    And I should see "Confirmed on"
    And "#videolearningtool-acknowledgement-form" "css_element" should not exist

  Scenario: A video-end acknowledgement stays disabled before validated playback reaches the end
    Given I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Video-end acknowledgement" "link"
    Then the Video Learning Tool HTML5 media is ready
    And I should see "The confirmation will become available after the final second of the video has been reached."
    And "#id_ackconfirm[disabled]" "css_element" should exist
    And "#videolearningtool-acknowledgement-submit[disabled]" "css_element" should exist

  Scenario: Validated playback through the final second unlocks the video-end acknowledgement
    Given "student1" watched "Video-end acknowledgement" through "59.5" seconds
    And I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Video-end acknowledgement" "link"
    Then the Video Learning Tool HTML5 media is ready
    And "#videolearningtool-acknowledgement-pending" "css_element" should not exist
    And "#id_ackconfirm:not([disabled])" "css_element" should exist
    And "#videolearningtool-acknowledgement-submit:not([disabled])" "css_element" should exist
    When I click on "#id_ackconfirm" "css_element"
    And I press "Confirm acknowledgement"
    Then I should see "Your acknowledgement has been recorded."
    And I should see "Confirmed on"

  Scenario Outline: A shorter configured duration unlocks confirmation while the credits continue
    Given the following "activities" exist:
      | activity   | course | name               | behathtml5fixture | behatproviderfixture | durationseconds | autoplay | acknowledgementenabled | acknowledgementtext | acknowledgementtiming |
      | videolearningtool | C1     | Before the credits | <upload>          | <sdk>                | 8               | 0        | 1                      | I confirm viewing   | 1                     |
    And I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Before the credits" "link"
    Then <ready>
    And "#id_ackconfirm[disabled]" "css_element" should exist
    When <play>
    And I watch the Video Learning Tool player through "9" seconds
    Then "#id_ackconfirm:not([disabled]):not(:checked)" "css_element" should exist
    And I watch the Video Learning Tool player through "10" seconds
    When I click on "#id_ackconfirm" "css_element"
    And I press "Confirm acknowledgement"
    Then I should see "Your acknowledgement has been recorded."

    Examples:
      | upload | sdk     | ready                                                    | play                                                   |
      | 1      |         | the Video Learning Tool HTML5 media is ready                      | I click on ".videolearningtool-ctrl-play" "css_element"       |
      |        | youtube | the deterministic Video Learning Tool "youtube" provider is ready | I play the deterministic Video Learning Tool "youtube" provider |
      |        | vimeo   | the deterministic Video Learning Tool "vimeo" provider is ready   | I play the deterministic Video Learning Tool "vimeo" provider   |

  Scenario: A learner can read teacher content, confirm below the player and return to the owning course
    Given the following "activities" exist:
      | activity          | course | name           | behathtml5fixture | teachervisibility | teachercontent        | ackposition | acknowledgementenabled | acknowledgementtext |
      | videolearningtool | C1     | Study material | 1                 | 1                 | Read the study guide. | 1           | 1                      | Confirm viewing.    |
    And I log in as "student1"
    When I am on the "Study material" "videolearningtool activity" page
    Then I should see "Read the study guide."
    And ".videolearningtool-player-wrap + .videolearningtool-delivery-notice + .videolearningtool-acknowledgement" "css_element" should exist
    When I follow "Back to course"
    Then I should see "Study material"
    And ".videolearningtool-player-wrap" "css_element" should not exist
