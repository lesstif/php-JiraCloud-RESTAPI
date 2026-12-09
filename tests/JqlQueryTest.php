<?php

namespace JiraCloud\Test;

use JiraCloud\Issue\JqlFunction;
use JiraCloud\Issue\JqlQuery;
use PHPUnit\Framework\TestCase;

/**
 * Tempo Timesheets on Forge changed JQL for Account, Tempo Team, and custom field ids.
 *
 * @see https://github.com/lesstif/php-JiraCloud-RESTAPI/issues/121
 * @see https://help.tempo.io/timesheets/latest/expected-changes-in-timesheets-on-forge
 */
class JqlQueryTest extends TestCase
{
    public function testNamedCustomFieldKeepsEquals(): void
    {
        $query = new JqlQuery();

        $query->setCustomField('My Custom field', 'value');

        $this->assertSame('"My Custom field" = "value"', $query->getQuery());
    }

    public function testAccountEqualsUsesNameProperty(): void
    {
        $query = new JqlQuery();

        $query->setCustomField('Account', 'Maintenance');

        $this->assertSame('Account.name = "Maintenance"', $query->getQuery());
    }

    public function testQuotedAccountNotEqualsUsesNameProperty(): void
    {
        $query = new JqlQuery();

        $query->addExpression('"Account"', JqlQuery::OPERATOR_NOT_EQUALS, 'Maintenance');

        $this->assertSame('Account.name != "Maintenance"', $query->getQuery());
    }

    public function testAccountInUsesNameProperty(): void
    {
        $query = new JqlQuery();

        $query->addInExpression('Account', ['Maintenance', 'Research']);

        $this->assertSame('Account.name in ("Maintenance", "Research")', $query->getQuery());
    }

    public function testTempoTeamNotInUsesNameProperty(): void
    {
        $query = new JqlQuery();

        $query->addNotInExpression('Tempo Team', ['Alpha', 'Delta']);

        $this->assertSame('"Tempo Team.name" not in ("Alpha", "Delta")', $query->getQuery());
    }

    public function testAccountContainsSearchesTheObject(): void
    {
        $query = new JqlQuery();

        $query->addExpression('Account', JqlQuery::OPERATOR_CONTAINS, 'OPEX');

        $this->assertSame('Account ~ "OPEX"', $query->getQuery());
    }

    public function testTempoTeamDoesNotContainSearchesTheObject(): void
    {
        $query = new JqlQuery();

        $query->addExpression('"Tempo Team"', JqlQuery::OPERATOR_DOES_NOT_CONTAIN, 'Alpha');

        $this->assertSame('"Tempo Team" !~ "Alpha"', $query->getQuery());
    }

    public function testCustomFieldIdEqualsBecomesContains(): void
    {
        $query = new JqlQuery();

        $query->setCustomField('cf[10000]', 'Maintenance');

        $this->assertSame('cf[10000] ~ "Maintenance"', $query->getQuery());
    }

    public function testRestCustomFieldIdNotEqualsBecomesDoesNotContain(): void
    {
        $query = new JqlQuery();

        $query->addExpression('customfield_10000', JqlQuery::OPERATOR_NOT_EQUALS, 'Maintenance');

        $this->assertSame('cf[10000] !~ "Maintenance"', $query->getQuery());
    }

    public function testCustomFieldIdInBecomesContainsAny(): void
    {
        $query = new JqlQuery();

        $query->setProject('TEST')
            ->addInExpression('cf[10000]', ['Maintenance', 'Research']);

        $this->assertSame(
            '"project" = "TEST" and (cf[10000] ~ "Maintenance" or cf[10000] ~ "Research")',
            $query->getQuery()
        );
    }

    public function testCustomFieldIdNotInBecomesDoesNotContainAll(): void
    {
        $query = new JqlQuery();

        $query->addNotInExpression('"customfield_10000"', ['Maintenance', 'Research']);

        $this->assertSame(
            '(cf[10000] !~ "Maintenance" and cf[10000] !~ "Research")',
            $query->getQuery()
        );
    }

    public function testCustomFieldIdContainsStaysContains(): void
    {
        $query = new JqlQuery();

        $query->addExpression('cf[10000]', JqlQuery::OPERATOR_CONTAINS, 'Maintenance');

        $this->assertSame('cf[10000] ~ "Maintenance"', $query->getQuery());
    }

    public function testUnquotedFunctionValueIsNotQuoted(): void
    {
        $query = new JqlQuery();

        $query->addInExpression('cf[10000]', ['currentUser()'], JqlQuery::KEYWORD_AND, false);

        $this->assertSame('cf[10000] ~ currentUser()', $query->getQuery());
    }

    public function testAccountAcceptsJqlFunctionValue(): void
    {
        $query = new JqlQuery();

        $query->addExpression(JqlQuery::FIELD_ACCOUNT, JqlQuery::OPERATOR_EQUALS, JqlFunction::currentUser());

        $this->assertSame('Account.name = currentUser()', $query->getQuery());
    }

    public function testIssueInternalAliasUsesNewFieldName(): void
    {
        $query = new JqlQuery();

        $query->addExpression('issue.internal', JqlQuery::OPERATOR_EQUALS, 'TRUE');

        $this->assertSame('"issueInternal" = "TRUE"', $query->getQuery());
    }

    public function testSetAccountAndSetTempoTeamUseForgeSyntax(): void
    {
        $query = new JqlQuery();

        $query->setAccount('Maintenance')
            ->setTempoTeam('Palavin', JqlQuery::KEYWORD_OR);

        $this->assertSame(
            'Account.name = "Maintenance" or "Tempo Team.name" = "Palavin"',
            $query->getQuery()
        );
    }
}
