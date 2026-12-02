@mod @mod_videolearningtool @javascript
Feature: Student personal history uses compact collapsible sections
  In order to keep the Video Learning Tool learner page focused on the active interaction controls
  As a student
  I need reaction buttons, note input and bookmark input to stay visible while only saved history is collapsed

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
      | activity   | course | name    | reactionsenabled | studentnotesenabled | bookmarksenabled |
      | videolearningtool | C1     | Video 1 | 1                | 1                   | 1                |

  Scenario: Active controls stay visible and saved personal history is collapsed by default
    Given I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Video 1" "link"
    Then "#videolearningtool-interval-bar ~ #videolearningtool-progress-summary" "css_element" should exist
    And "#videolearningtool-progress-summary ~ #videolearningtool-reactions" "css_element" should exist
    And "#videolearningtool-reactions .videolearningtool-reaction-btn" "css_element" should exist
    And "#videolearningtool-note-composer #videolearningtool-note-input" "css_element" should exist
    And ".videolearningtool-student-section-notes #videolearningtool-note-input" "css_element" should not exist
    And "#videolearningtool-bookmark-composer #videolearningtool-bookmark-input" "css_element" should exist
    And ".videolearningtool-student-section-bookmarks #videolearningtool-bookmark-input" "css_element" should not exist
    And I should see "My reactions" in the ".videolearningtool-student-section-reactions > summary" "css_element"
    And I should see "My notes" in the ".videolearningtool-student-section-notes > summary" "css_element"
    And I should see "My bookmarks" in the ".videolearningtool-student-section-bookmarks > summary" "css_element"
    And I should see "Student notes" in the "#videolearningtool-note-composer h3" "css_element"
    And I should see "Student bookmarks" in the "#videolearningtool-bookmark-composer h3" "css_element"
    And ".videolearningtool-student-section-reactions[open]" "css_element" should not exist
    And ".videolearningtool-student-section-notes[open]" "css_element" should not exist
    And ".videolearningtool-student-section-bookmarks[open]" "css_element" should not exist
    And "#videolearningtool-reactions-list-section ~ #videolearningtool-note-composer" "css_element" should exist
    And "#videolearningtool-note-composer ~ #videolearningtool-notes-panel" "css_element" should exist
    And "#videolearningtool-notes-panel ~ #videolearningtool-bookmark-composer" "css_element" should exist
    And "#videolearningtool-bookmark-composer ~ #videolearningtool-bookmarks-panel" "css_element" should exist
    When I click on ".videolearningtool-student-section-reactions > summary" "css_element"
    Then ".videolearningtool-student-section-reactions[open]" "css_element" should exist
    And ".videolearningtool-student-section-notes[open]" "css_element" should not exist
    When I click on ".videolearningtool-student-section-notes > summary" "css_element"
    Then ".videolearningtool-student-section-notes[open]" "css_element" should exist
    When I click on ".videolearningtool-student-section-bookmarks > summary" "css_element"
    Then ".videolearningtool-student-section-bookmarks[open]" "css_element" should exist

  Scenario: Empty or disabled optional features do not expose learner sections
    Given the following "activities" exist:
      | activity   | course | name    | reactionsenabled | behatemptyreactions | studentnotesenabled | bookmarksenabled |
      | videolearningtool | C1     | Video 2 | 1                | 1                   | 0                   | 0                |
    And I log in as "student1"
    And I am on "Course 1" course homepage
    When I click on "Video 2" "link"
    Then "#videolearningtool-reactions" "css_element" should not exist
    And ".videolearningtool-student-section-reactions" "css_element" should not exist
    And "#videolearningtool-note-composer" "css_element" should not exist
    And ".videolearningtool-student-section-notes" "css_element" should not exist
    And "#videolearningtool-bookmark-composer" "css_element" should not exist
    And ".videolearningtool-student-section-bookmarks" "css_element" should not exist
    And "#videolearningtool-forum-action" "css_element" should not exist
