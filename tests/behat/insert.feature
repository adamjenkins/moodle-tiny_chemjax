@tiny @tiny_chemjax @editor_tiny @javascript
Feature: Insert ChemJax notation using the TinyMCE dialog
  In order to write chemistry formulas
  As a teacher
  I need to insert ChemJax notation from a dialog with a live preview

  Background:
    # The button is offered only where the ChemJax filter is on, and the filter installs off.
    Given the "chemjax" filter is "on"

  Scenario: Insert notation into a page activity
    Given the following "courses" exist:
      | fullname | shortname |
      | ChemJax  | CJ102     |
    # contentformat 1 (FORMAT_HTML) is required: the page generator's default
    # (FORMAT_MOODLE) prevents TinyMCE from attaching to "Page content" at
    # all, so the dialog steps below would find no editor. Do not remove it.
    And the following "activities" exist:
      | activity | course | idnumber | name      | content | contentformat |
      | page     | CJ102  | p1       | Chem page | x       | 1             |
    And I log in as "admin"
    # A large window keeps the "Page content" field's editor on-screen on
    # load; TinyMCE defers initialising editors that are scrolled out of
    # view, and a small window would leave this one uninitialised (mirrors
    # core's editor_tiny/plugins/h5p behat coverage of the same edit form).
    And I change window size to "large"
    And I am on the "Chem page" "page activity editing" page
    # The Insert menu entry, not the toolbar button: on a site with many editor plugins the
    # button can sit in the toolbar overflow, where it is not clickable (2026-12-18).
    When I click on the "Insert > ChemJax formula" menu item for the "Page content" TinyMCE editor
    And I set the field "ChemJax notation" to "\cjx{CH_3 -CH_3}"
    # The preview is drawn in the dialog by the filter's engine, with the molecular formula.
    Then "//div[contains(@class, 'tiny_chemjax_preview')]//*[local-name()='svg']" "xpath_element" should exist
    And I should see "C2H6" in the "ChemJax formula" "dialogue"
    And I click on "Insert" "button" in the "ChemJax formula" "dialogue"
    And I click on "Save and display" "button"
    # The saved content goes through the filter on display; its loader draws the placeholder
    # (filter_chemjax's render.feature checks the drawing itself).
    Then "//span[contains(@class, 'filter-chemjax-formula')]" "xpath_element" should exist

  Scenario: The help modal opens from the dialog
    Given I log in as "admin"
    And I open my profile in edit mode
    And I expand all toolbars for the "Description" TinyMCE editor
    When I click on the "ChemJax formula" button for the "Description" TinyMCE editor
    And I click on "Notation help" "button" in the "ChemJax formula" "dialogue"
    Then I should see "How to write ChemJax notation"
    And "//div[contains(@class, 'tiny_chemjax_help_draw')]//*[local-name()='svg']" "xpath_element" should exist

  Scenario: Inserting with formatted text selected keeps that text
    Given the following "courses" exist:
      | fullname | shortname |
      | ChemJax  | CJ103     |
    And the following "activities" exist:
      | activity | course | idnumber | name       | content                                 | contentformat |
      | page     | CJ103  | p2       | Keep page  | <p><b>Keep me</b> \cjx{CH_4} after</p>  | 1             |
    And I log in as "admin"
    And I change window size to "large"
    And I am on the "Keep page" "page activity editing" page
    # The selection holds bold text as well as a formula: it is not a formula to update.
    And I select the "p" element in position "0" of the "Page content" TinyMCE editor
    When I click on the "Insert > ChemJax formula" menu item for the "Page content" TinyMCE editor
    Then the field "ChemJax notation" matches value ""
    And I set the field "ChemJax notation" to "\cjx{CH_3 -CH_3}"
    And I click on "Insert" "button" in the "ChemJax formula" "dialogue"
    And I click on "Save and display" "button"
    # TinyMCE saves bold as <strong>.
    Then "//strong[contains(., 'Keep me')]" "xpath_element" should exist
    And I should see "after"
