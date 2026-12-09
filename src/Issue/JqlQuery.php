<?php

namespace JiraCloud\Issue;

/**
 * Class JqlQuery used to build JQL queries for issue searching.
 *
 * Usage example:
 * ```
 * $query = new JqlQuery();
 * $query->setProject('Project-Key')
 *     ->setAssignee('someUser');
 *
 * $issues = $issueService->search($query->getQuery());
 * ```
 *
 * @see https://docs.atlassian.com/software/jira/docs/api/REST/latest/#api/2/search search method
 * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-861257209.html jql usage
 * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html jql
 *      fields reference
 * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html jql
 *      operators reference
 * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-keywords-reference-861257220.html jql
 *      keywords reference
 * @see https://help.tempo.io/timesheets/latest/expected-changes-in-timesheets-on-forge Tempo Forge JQL
 */
class JqlQuery
{
    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-EQUALSEQUALS:=
     *      jql reference
     */
    const OPERATOR_EQUALS = '=';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-NOT_EQUALSNOTEQUALS:!=
     *      jql reference
     */
    const OPERATOR_NOT_EQUALS = '!=';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-GREATER_THAN%3EGREATERTHAN:%3E
     *      jql reference
     */
    const OPERATOR_GREATER_THAN = '>';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-GREATER_THAN_EQUALS%3E=GREATERTHANEQUALS:%3E=
     *      jql reference
     */
    const OPERATOR_GREATER_THAN_EQUALS = '>=';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-LESS_THAN%3CLESSTHAN:%3C
     *      jql reference
     */
    const OPERATOR_LESS_THAN = '<';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-LESS_THAN_EQUALS%3C=LESSTHANEQUALS:%3C=
     *      jql reference
     */
    const OPERATOR_LESS_THAN_EQUALS = '<=';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-ININ
     *      jql reference
     */
    const OPERATOR_IN = 'in';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-NOT_INNOTIN
     *      jql reference
     */
    const OPERATOR_NOT_IN = 'not in';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-CONTAINS~CONTAINS:~
     *      jql reference
     */
    const OPERATOR_CONTAINS = '~';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-DOES_NOT_CONTAINDOESNOTCONTAIN:!~
     *      jql reference
     */
    const OPERATOR_DOES_NOT_CONTAIN = '!~';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-ISIS
     *      jql reference
     */
    const OPERATOR_IS = 'is';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-IS_NOTISNOT
     *      jql reference
     */
    const OPERATOR_IS_NOT = 'is not';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-WASWAS
     *      jql reference
     */
    const OPERATOR_WAS = 'was';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-WAS_INWASIN
     *      jql reference
     */
    const OPERATOR_WAS_IN = 'was in';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-WAS_NOT_INWASNOTIN
     *      jql reference
     */
    const OPERATOR_WAS_NOT_IN = 'was not in';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-WAS_NOTWASNOT
     *      jql reference
     */
    const OPERATOR_WAS_NOT = 'was not';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-operators-reference-861257221.html#Advancedsearching-operatorsreference-CHANGEDCHANGED
     *      jql reference
     */
    const OPERATOR_CHANGED = 'changed';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-keywords-reference-861257220.html#Advancedsearching-keywordsreference-ANDAND
     *      jql reference
     */
    const KEYWORD_AND = 'and';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-keywords-reference-861257220.html#Advancedsearching-keywordsreference-OROR
     *      jql reference
     */
    const KEYWORD_OR = 'or';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-keywords-reference-861257220.html#Advancedsearching-keywordsreference-NOTNOT
     *      jql reference
     */
    const KEYWORD_NOT = 'not';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-keywords-reference-861257220.html#Advancedsearching-keywordsreference-EMPTYEMPTY
     *      jql reference
     */
    const KEYWORD_EMPTY = 'empty';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-keywords-reference-861257220.html#Advancedsearching-keywordsreference-NULLNULL
     *      jql reference
     */
    const KEYWORD_NULL = 'null';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-keywords-reference-861257220.html#Advancedsearching-keywordsreference-ORDER_BYORDERBY
     *      jql reference
     */
    const KEYWORD_ORDER_BY = 'order by';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-affectedVersionAffectedVersionAffectedversion
     *      jql field reference
     */
    const FIELD_AFFECTED_VERSION = 'affectedVersion';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-ApprovalsApprovals
     *      jql field reference
     */
    const FIELD_APPROVALS = 'approvals';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-AssigneeAssignee
     *      jql field reference
     */
    const FIELD_ASSIGNEE = 'assignee';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-attachmentsAttachments
     *      jql field reference
     */
    const FIELD_ATTACHMENTS = 'attachments';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-CategoryCategory
     *      jql field reference
     */
    const FIELD_CATEGORY = 'category';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-CommentCommentsComment
     *      jql field reference
     */
    const FIELD_COMMENT = 'comment';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-ComponentComponent
     *      jql field reference
     */
    const FIELD_COMPONENT = 'component';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-CreatedCreatedDatecreatedDateCreated
     *      jql field reference
     */
    const FIELD_CREATED = 'created';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-CreatorCreator
     *      jql field reference
     */
    const FIELD_CREATOR = 'creator';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-CustomerRequestTypeCustomerRequestType
     *      jql field reference
     */
    const FIELD_CUSTOMER_REQUEST_TYPE = '"Customer Request Type"';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-DescriptionDescription
     *      jql field reference
     */
    const FIELD_DESCRIPTION = 'description';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-DueDueDatedueDateDue
     *      jql field reference
     */
    const FIELD_DUE = 'due';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-EnvironmentEnvironment
     *      jql field reference
     */
    const FIELD_ENVIRONMENT = 'environment';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-epic_linkEpiclink
     *      jql field reference
     */
    const FIELD_EPIC_LINK = '"epic link"';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-filterFilter
     *      jql field reference
     */
    const FIELD_FILTER = 'filter';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-FixVersionfixVersionFixversion
     *      jql field reference
     */
    const FIELD_FIX_VERSION = 'fixVersion';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-IssueIssuekey
     *      jql field reference
     */
    const FIELD_ISSUE_KEY = 'issueKey';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-labelsLabels
     *      jql field reference
     */
    const FIELD_LABELS = 'labels';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-LastViewedLastViewedDatelastViewedDateLastviewed
     *      jql field reference
     */
    const FIELD_LAST_VIEWED = 'lastViewed';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-LevelLevel
     *      jql field reference
     */
    const FIELD_LEVEL = 'level';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-originalEstimateOriginalEstimateOriginalestimate
     *      jql field reference
     */
    const FIELD_ORIGINAL_ESTIMATE = 'originalEstimate';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-ParentParent
     *      jql field reference
     */
    const FIELD_PARENT = 'parent';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-PriorityPriority
     *      jql field reference
     */
    const FIELD_PRIORITY = 'priority';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-ProjectProject
     *      jql field reference
     */
    const FIELD_PROJECT = 'project';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-remainingEstimateRemainingEstimateRemainingestimate
     *      jql field reference
     */
    const FIELD_REMAINING_ESTIMATE = 'remainingEstimate';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-ReporterReporter
     *      jql field reference
     */
    const FIELD_REPORTER = 'reporter';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-requestChannelTypeRequestchanneltype
     *      jql field reference
     */
    const FIELD_REQUEST_CHANNEL_TYPE = 'request-channel-type';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-requestLastActivityTimeRequestlastactivitytime
     *      jql field reference
     */
    const FIELD_REQUEST_LAST_ACTIVITY_TIME = 'request-last-activity-time';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-ResolutionResolution
     *      jql field reference
     */
    const FIELD_RESOLUTION = 'resolution';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-ResolvedResolutionDateresolutionDateResolved
     *      jql field reference
     */
    const FIELD_RESOLVED = 'resolved';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-SprintSprint
     *      jql field reference
     */
    const FIELD_SPRINT = 'sprint';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-StatusStatus
     *      jql field reference
     */
    const FIELD_STATUS = 'status';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-SummarySummary
     *      jql field reference
     */
    const FIELD_SUMMARY = 'summary';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-textTextText
     *      jql field reference
     */
    const FIELD_TEXT = 'text';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-TimeSpenttimeSpentTimespent
     *      jql field reference
     */
    const FIELD_TIME_SPENT = 'timeSpent';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-TypeType
     *      jql field reference
     */
    const FIELD_TYPE = 'type';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-UpdatedUpdatedDateupdatedDateUpdated
     *      jql field reference
     */
    const FIELD_UPDATED = 'updated';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-voterVoterVoter
     *      jql field reference
     */
    const FIELD_VOTER = 'voter';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-VotesVotes
     *      jql field reference
     */
    const FIELD_VOTES = 'votes';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-watcherWatcherWatcher
     *      jql field reference
     */
    const FIELD_WATCHER = 'watcher';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-WatchersWatchers
     *      jql field reference
     */
    const FIELD_WATCHERS = 'watchers';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-WorkLogAuthorworklogAuthorWorklogauthor
     *      jql field reference
     */
    const FIELD_WORKLOG_AUTHOR = 'worklogAuthor';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-WorkLogCommentworklogCommentWorklogcomment
     *      jql field reference
     */
    const FIELD_WORKLOG_COMMENT = 'worklogComment';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-WorkLogDateworklogDateWorklogdate
     *      jql field reference
     */
    const FIELD_WORKLOG_DATE = 'worklogDate';

    /**
     * @see https://confluence.atlassian.com/jiracoreserver073/advanced-searching-fields-reference-861257219.html#Advancedsearching-fieldsreference-WorkRatioworkRatioWorkratio
     *      jql field reference
     */
    const FIELD_WORK_RATIO = 'workRatio';

    /**
     * Tempo Account object. Exact comparisons are emitted as {@see FIELD_ACCOUNT_NAME}.
     *
     * @see https://help.tempo.io/timesheets/latest/expected-changes-in-timesheets-on-forge
     */
    const FIELD_ACCOUNT = 'Account';

    /**
     * Tempo Account name property. Replaces `Account =` after the Forge migration.
     */
    const FIELD_ACCOUNT_NAME = 'Account.name';

    /**
     * Tempo Team object. Exact comparisons are emitted as {@see FIELD_TEMPO_TEAM_NAME}.
     */
    const FIELD_TEMPO_TEAM = 'Tempo Team';

    /**
     * Tempo Team name property. Replaces `"Tempo Team" =` after the Forge migration.
     */
    const FIELD_TEMPO_TEAM_NAME = '"Tempo Team.name"';

    /**
     * Replaces the legacy `issue.internal` field. Both names are accepted by Tempo.
     */
    const FIELD_ISSUE_INTERNAL = 'issueInternal';

    protected string $query = '';

    /**
     * Quote value. Also can be used with JqlFunctions.
     *
     * Example: JqlQuery::quote('some "value"') returns '"some \\"value\\""'
     *
     * JqlQuery::quote(JqlFunction::now()) returns 'now()'
     *
     * @param string|JqlFunction $value
     *
     * @return string
     */
    public static function quote($value)
    {
        if ($value instanceof JqlFunction) {
            return $value->expression;
        }

        $value = str_replace('"', '\\\\"', $value);

        return '"'.$value.'"';
    }

    /**
     * Quote jql field name.
     * Doesn't quote already "quoted" or 'quoted' strings.
     *
     * Example: JqlQuery::quoteField(JqlQuery::FIELD_PROJECT) returns '"project"'
     *
     * JqlQuery::quoteField('"Quoted Custom Field"') returns '"Quoted Custom Field"' (no changes)
     *
     * @param string $name
     *
     * @return string
     */
    public static function quoteField($name)
    {
        if (self::isUnquotedJqlField($name)) {
            return $name;
        }

        $first = substr($name, 0, 1);
        $last = substr($name, -1, 1);

        if ($first === '"' && $last === '"') {
            return $name; // already "quoted"
        }
        if ($first === "'" && $last === "'") {
            return $name; // already 'quoted'
        }

        return self::quote($name);
    }

    /**
     * Fields whose JQL form must not be wrapped in quotes.
     *
     * `cf[10000]` is id syntax, and `Account.name` is property access.
     * Quoting either changes the field Jira resolves.
     */
    private static function isUnquotedJqlField(string $name): bool
    {
        return preg_match('/^cf\[\d+\]$/i', $name) === 1
            || strcasecmp($name, self::FIELD_ACCOUNT) === 0
            || strcasecmp($name, self::FIELD_ACCOUNT_NAME) === 0;
    }

    /**
     * Apply Tempo Forge field and operator rules.
     *
     * Account and Tempo Team exact matches use the `.name` property.
     * Contains stays on the object so every property is searched.
     * Custom field ids only support contains, so `=` and `!=` become `~` and `!~`.
     * `issue.internal` is rewritten to `issueInternal`.
     *
     * @return array{0: string, 1: string}
     */
    private static function prepareField(string $field, string $operator): array
    {
        $customFieldId = self::canonicalCustomFieldId($field);
        if ($customFieldId !== null) {
            return [$customFieldId, self::operatorForCustomFieldId($operator)];
        }

        $tempoObject = self::tempoObjectField($field);
        if ($tempoObject !== null) {
            if (self::isExactMatchOperator($operator)) {
                $field = $tempoObject === self::FIELD_ACCOUNT
                    ? self::FIELD_ACCOUNT_NAME
                    : self::FIELD_TEMPO_TEAM_NAME;
            } else {
                $field = $tempoObject;
            }

            return [$field, $operator];
        }

        if (strcasecmp(self::unquoteField($field), 'issue.internal') === 0) {
            return [self::FIELD_ISSUE_INTERNAL, $operator];
        }

        return [$field, $operator];
    }

    private static function canonicalCustomFieldId(string $field): ?string
    {
        $name = self::unquoteField($field);
        if (preg_match('/^cf\[(\d+)\]$/i', $name, $matches) === 1) {
            return 'cf['.$matches[1].']';
        }
        if (preg_match('/^customfield_(\d+)$/i', $name, $matches) === 1) {
            return 'cf['.$matches[1].']';
        }

        return null;
    }

    /**
     * @return string|null canonical object field (`Account` or `"Tempo Team"`)
     */
    private static function tempoObjectField(string $field): ?string
    {
        $name = self::unquoteField($field);
        if (strcasecmp($name, self::FIELD_ACCOUNT) === 0) {
            return self::FIELD_ACCOUNT;
        }
        if (strcasecmp($name, self::FIELD_TEMPO_TEAM) === 0) {
            return '"Tempo Team"';
        }

        return null;
    }

    private static function isExactMatchOperator(string $operator): bool
    {
        return in_array(strtolower(trim($operator)), ['=', '!=', 'in', 'not in'], true);
    }

    private static function operatorForCustomFieldId(string $operator): string
    {
        return match (strtolower(trim($operator))) {
            '=' => self::OPERATOR_CONTAINS,
            '!=' => self::OPERATOR_DOES_NOT_CONTAIN,
            default => $operator,
        };
    }

    private static function unquoteField(string $field): string
    {
        $field = trim($field);
        $length = strlen($field);
        if ($length < 2) {
            return $field;
        }

        $first = $field[0];
        $last = $field[$length - 1];
        if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
            return substr($field, 1, -1);
        }

        return $field;
    }

    protected function joinExpression(string $expression, string $joinOperation): void
    {
        if (!empty($this->query)) {
            $this->query .= " $joinOperation ";
        }
        $this->query .= $expression;
    }

    /**
     * Get built JQL query string.
     *
     * @return string
     */
    public function getQuery(): string
    {
        return $this->query;
    }

    /**
     * Adds any text expression to query.
     *
     * Example: $query->addAnyExpression('and project = "projectKey"');
     *
     * @param string $expression
     *
     * @return static $this
     */
    public function addAnyExpression(string $expression): self
    {
        $this->query .= " $expression";

        return $this;
    }

    /**
     * Adds expression with any operator and any field to query.
     *
     * Example: $query->addExpression({@see JqlQuery::FIELD_PROJECT}, {@see JqlQuery::OPERATOR_EQUALS}, 'projectKey')
     *
     * Other Example: $query->addExpression('project', '=', 'projectKey');
     *
     * Do not use this method with array values.
     * Use addInExpression, addNotInExpression or addAnyExpression instead.
     *
     * @param string             $field            field name
     * @param string             $operator         supported scalar operator (see OPERATOR_ constants.
     *                                             {@see JqlQuery::OPERATOR_EQUALS} etc.)
     * @param string|JqlFunction $value            field value
     * @param string             $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                             to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function addExpression(string $field, string $operator, string|JqlFunction $value, string $logicLinkKeyword = self::KEYWORD_AND): self
    {
        [$field, $operator] = self::prepareField($field, $operator);

        $this->joinExpression(
            self::quoteField($field)." $operator ".self::quote($value),
            $logicLinkKeyword
        );

        return $this;
    }

    /**
     * Adds 'in' or 'not in' expression with any field to query.
     *
     * Example: $query->addInExpression({@see JqlQuery::FIELD_ASSIGNEE}, ['user1', 'user2'])
     *
     * @param string   $field            field name
     * @param string[] $values           field values array
     * @param string   $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                   to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     * @param bool     $needQuote        if set to false, don't add quote to values param
     * @param bool     $notIn
     *
     * @return JqlQuery
     */
    private function _addExpression(string $field, array $values, string $logicLinkKeyword = self::KEYWORD_AND, bool $needQuote = true, bool $notIn = true): self
    {
        $operator = $notIn ? self::OPERATOR_NOT_IN : self::OPERATOR_IN;
        [$field] = self::prepareField($field, $operator);

        if (self::canonicalCustomFieldId($field) !== null && $values !== []) {
            return $this->addCustomFieldIdListExpression($field, $values, $logicLinkKeyword, $needQuote, $notIn);
        }

        $valuesQuoted = [];
        foreach ($values as $value) {
            if ($needQuote) {
                $valuesQuoted[] = self::quote($value);
            } else {
                $valuesQuoted[] = $value;
            }
        }

        $this->joinExpression(
            self::quoteField($field).' '.$operator.' ('.implode(', ', $valuesQuoted).')',
            $logicLinkKeyword
        );

        return $this;
    }

    /**
     * Forge custom field ids accept only contains. `in` / `not in` become a
     * parenthesized any/all contains clause so the surrounding AND/OR stays intact.
     *
     * @param string[] $values
     */
    private function addCustomFieldIdListExpression(string $field, array $values, string $logicLinkKeyword, bool $needQuote, bool $notIn): self
    {
        $operator = $notIn ? self::OPERATOR_DOES_NOT_CONTAIN : self::OPERATOR_CONTAINS;
        $joiner = $notIn ? self::KEYWORD_AND : self::KEYWORD_OR;
        $parts = [];
        foreach ($values as $value) {
            $rendered = $needQuote ? self::quote($value) : $value;
            $parts[] = $field.' '.$operator.' '.$rendered;
        }

        $expression = count($parts) === 1
            ? $parts[0]
            : '('.implode(' '.$joiner.' ', $parts).')';

        $this->joinExpression($expression, $logicLinkKeyword);

        return $this;
    }

    /**
     * Adds 'in' expression with any field to query.
     *
     * Example: $query->addInExpression({@see JqlQuery::FIELD_ASSIGNEE}, ['user1', 'user2'])
     *
     * @param string   $field            field name
     * @param string[] $values           field values array
     * @param string   $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                   to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     * @param bool     $needQuote        if set to false, don't add quote to values param
     *
     * @return JqlQuery
     */
    public function addInExpression(string $field, array $values, string $logicLinkKeyword = self::KEYWORD_AND, bool $needQuote = true): self
    {
        return $this->_addExpression($field, $values, $logicLinkKeyword, $needQuote, false);
    }

    /**
     * Adds 'not in' expression with any field to query.
     *
     * Example: $query->addNotInExpression({@see JqlQuery::FIELD_ASSIGNEE}, ['user1', 'user2'])
     *
     * @param string   $field            field name
     * @param string[] $values           field values array
     * @param string   $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                   to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     * @param bool     $needQuote        if set to false, don't add quote to values param
     *
     * @return JqlQuery
     */
    public function addNotInExpression(string $field, array $values, string $logicLinkKeyword = self::KEYWORD_AND, bool $needQuote = true)
    {
        return $this->_addExpression($field, $values, $logicLinkKeyword, $needQuote, true);
    }

    /**
     * Adds 'is null' expression with any field to query.
     *
     * Example: $query->addIsNullExpression({@see JqlQuery::FIELD_ASSIGNEE})
     *
     * @param string $field            field name
     * @param string $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                 to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function addIsNullExpression($field, $logicLinkKeyword = self::KEYWORD_AND)
    {
        $this->joinExpression(self::quoteField($field).' is null', $logicLinkKeyword);

        return $this;
    }

    /**
     * Adds 'is not null' expression with any field to query.
     *
     * Example: $query->addIsNotNullExpression({@see JqlQuery::FIELD_ASSIGNEE})
     *
     * @param string $field            field name
     * @param string $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                 to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function addIsNotNullExpression($field, $logicLinkKeyword = self::KEYWORD_AND)
    {
        $this->joinExpression(self::quoteField($field).' is not null', $logicLinkKeyword);

        return $this;
    }

    /**
     * Adds 'is empty' expression with any field to query.
     *
     * Example: $query->addIsEmptyExpression({@see JqlQuery::FIELD_ASSIGNEE})
     *
     * @param string $field            field name
     * @param string $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                 to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function addIsEmptyExpression($field, $logicLinkKeyword = self::KEYWORD_AND)
    {
        $this->joinExpression(self::quoteField($field).' is empty', $logicLinkKeyword);

        return $this;
    }

    /**
     * Adds 'is not empty' expression with any field to query.
     *
     * Example: $query->addIsNotEmptyExpression({@see JqlQuery::FIELD_ASSIGNEE})
     *
     * @param string $field            field name
     * @param string $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                 to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function addIsNotEmptyExpression($field, $logicLinkKeyword = self::KEYWORD_AND)
    {
        $this->joinExpression(self::quoteField($field).' is not empty', $logicLinkKeyword);

        return $this;
    }

    /**
     * Add custom field test to equality.
     * This method can be used with system fields and 'custom fields' (defined by user).
     *
     * Example: $query->setCustomField('My Custom field', 'value')
     * appends 'and "My Custom field" = "value"' expression
     *
     * Tempo Timesheets on Forge changed three cases, and this method emits the new syntax:
     * - `Account` exact match becomes `Account.name = ...`
     * - `Tempo Team` exact match becomes `"Tempo Team.name" = ...`
     * - custom field ids (`cf[10000]`, `customfield_10000`) become `cf[10000] ~ ...`
     *   because Forge no longer allows `=`, `!=`, `in`, or `not in` on those ids.
     *   Contains searches every property of the object, so prefer {@see setAccount()}
     *   or {@see setTempoTeam()} when the name is what you want.
     *
     * @param string                  $field            custom field name or id
     * @param string|JqlFunction      $value            value to compare
     * @param string                  $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                                  to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function setCustomField($field, $value, $logicLinkKeyword = self::KEYWORD_AND)
    {
        return $this->addExpression($field, self::OPERATOR_EQUALS, $value, $logicLinkKeyword);
    }

    /**
     * Match a Tempo Account by name (`Account.name = "..."`).
     *
     * @param string|JqlFunction $name
     * @param string             $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *
     * @return JqlQuery
     */
    public function setAccount(string|JqlFunction $name, string $logicLinkKeyword = self::KEYWORD_AND): self
    {
        return $this->addExpression(self::FIELD_ACCOUNT, self::OPERATOR_EQUALS, $name, $logicLinkKeyword);
    }

    /**
     * Match a Tempo Team by name (`"Tempo Team.name" = "..."`).
     *
     * @param string|JqlFunction $name
     * @param string             $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *
     * @return JqlQuery
     */
    public function setTempoTeam(string|JqlFunction $name, string $logicLinkKeyword = self::KEYWORD_AND): self
    {
        return $this->addExpression(self::FIELD_TEMPO_TEAM, self::OPERATOR_EQUALS, $name, $logicLinkKeyword);
    }

    /**
     * Adds project condition.
     *
     * Example: $query->setProject('projectKey')
     *
     * @param string $idOrKey          project id or key
     * @param string $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                 to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function setProject($idOrKey, $logicLinkKeyword = self::KEYWORD_AND)
    {
        return $this->addExpression(self::FIELD_PROJECT, self::OPERATOR_EQUALS, $idOrKey, $logicLinkKeyword);
    }

    /**
     * Adds priority condition.
     *
     * Example: $query->setPriority('high')
     *
     * @param string $priority         priority id or name
     * @param string $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                 to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function setPriority($priority, $logicLinkKeyword = self::KEYWORD_AND)
    {
        return $this->addExpression(self::FIELD_PRIORITY, self::OPERATOR_EQUALS, $priority, $logicLinkKeyword);
    }

    /**
     * Adds assignee condition.
     *
     * Example: $query->setAssignee('user1')
     *
     * @param string $user             user id or name
     * @param string $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                 to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function setAssignee($user, $logicLinkKeyword = self::KEYWORD_AND)
    {
        return $this->addExpression(self::FIELD_ASSIGNEE, self::OPERATOR_EQUALS, $user, $logicLinkKeyword);
    }

    /**
     * Adds issue status condition.
     *
     * Example: $query->setStatus('Open')
     *
     * @param string $status           issue status id or name
     * @param string $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                 to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function setStatus($status, $logicLinkKeyword = self::KEYWORD_AND)
    {
        return $this->addExpression(self::FIELD_STATUS, self::OPERATOR_EQUALS, $status, $logicLinkKeyword);
    }

    /**
     * Adds issue type condition.
     *
     * Example: $query->setType('bug')
     *
     * @param string $type             issue type id or name
     * @param string $logicLinkKeyword use {@see JqlQuery::KEYWORD_AND} or {@see JqlQuery::KEYWORD_OR}
     *                                 to set join logical operation. Default {@see JqlQuery::KEYWORD_AND}.
     *
     * @return JqlQuery
     */
    public function setType($type, $logicLinkKeyword = self::KEYWORD_AND)
    {
        return $this->addExpression(self::FIELD_TYPE, self::OPERATOR_EQUALS, $type, $logicLinkKeyword);
    }
}
