@regression
@ticket-BB-27925
@fixture-OroResourceLibraryBundle:resource_library_news.yml
Feature: Resource Library News and Announcements
  In order to read company news
  As a Buyer
  I need to see news and announcements in the Resource Library

  Scenario: Feature Background
    Given sessions active:
      | Admin | first_session  |
      | Buyer | second_session |
    And I proceed as the Admin
    And I login as administrator
    And I go to Marketing/ Web Catalogs
    And click "Edit Content Tree" on row "Default Web Catalog" in grid
    And I save form
    And I should see "Content Node has been saved" flash message
    And I set "Default Web Catalog" as default web catalog

  Scenario: News date on the Resource Library page is readable
    Given I proceed as the Buyer
    And I login as AmandaRCole@example.org buyer
    When I am on "/resource-library"
    Then I should see "Product Launch"
    And I should see "Oct 13, 2026"
