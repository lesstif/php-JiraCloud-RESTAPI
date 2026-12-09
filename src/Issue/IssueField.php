<?php

namespace JiraCloud\Issue;

use AllowDynamicProperties;
use DateTimeInterface;
use DH\Adf\Node\Block\Document;
use JiraCloud\ADF\ADFMarkType;
use JiraCloud\ADF\AtlassianDocumentFormat;
use JiraCloud\ClassSerialize;
use JiraCloud\Project\Project;

#[AllowDynamicProperties]
class IssueField implements \JsonSerializable
{
    use ClassSerialize;

    public string $summary;

    public array $progress;

    public ?TimeTracking $timeTracking = null;

    public ?IssueType $issuetype;

    public ?Reporter $reporter = null;

    public ?DateTimeInterface $created;

    public ?DateTimeInterface $updated = null;

    public ?AtlassianDocumentFormat $description = null;

    public ?Priority $priority = null;

    public ?IssueStatus $status = null;

    public ?array $labels = null;

    public Project $project;

    public ?array $environment;

    /* @var \JiraCloud\Issue\Component[] This property must don't describe the type feature for JSON deserialized. */
    public $components;

    public ?Comments $comment = null;

    public object $votes;

    public ?object $resolution;

    public ?array $fixVersions = null;

    public ?Reporter $creator;

    public ?object $watches;

    public ?object $worklog;

    public ?Reporter $assignee = null;

    /** @var \JiraCloud\Issue\Version[]|null */
    public ?array $versions = null;

    /** @var \JiraCloud\Issue\Attachment[] */
    public $attachment;

    public ?string $aggregatetimespent;

    public ?string $timeestimate;

    public ?string $aggregatetimeoriginalestimate;

    public ?string $resolutiondate;

    /**
     * When the issue last moved between status categories.
     * Kept as the API datetime string so serialized fields match the Jira payload.
     *
     * @see https://github.com/lesstif/php-JiraCloud-RESTAPI/issues/114
     */
    public ?string $statuscategorychangedate = null;

    public ?DateTimeInterface $duedate = null;

    private string $duedateString;

    public array $issuelinks;

    /** @var \JiraCloud\Issue\Issue[] */
    public $subtasks;

    public int $workratio;

    public ?object $aggregatetimeestimate;

    public ?object $aggregateprogress;

    public ?object $lastViewed;

    public ?object $timeoriginalestimate;

    /** @var object|null */
    public $parent;

    public ?array $customFields;

    public ?SecurityScheme $security;

    public function __construct($updateIssue = false)
    {
        if ($updateIssue !== true) {
            $this->project = new \JiraCloud\Project\Project();

            $this->assignee = new Reporter();
            // priority maybe empty.
            //$this->priority = new Priority();

            $this->issuetype = new IssueType();
        }
    }

    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        $vars = array_filter(get_object_vars($this), function ($var) {
            return !is_null($var);
        });

        // if assignee property has empty value then remove it.
        // @see https://github.com/lesstif/php-jira-rest-client/issues/126
        // @see https://github.com/lesstif/php-jira-rest-client/issues/177
        if (!empty($this->assignee)) {
            // do nothing
            if ($this->assignee->isWantUnassigned() === true) {
            } elseif ($this->assignee->isEmpty()) {
                unset($vars['assignee']);
            }
        }

        // clear undefined json property
        unset($vars['customFields']);

        // repackaging custom field
        if (!empty($this->customFields)) {
            foreach ($this->customFields as $key => $value) {
                $vars[$key] = $value;
            }
        }

        // replace duedate field
        if (!empty($this->duedateString)) {
            $vars['duedate'] = $this->duedateString;
            unset($vars['duedateString']);
        }

        if (!empty($this->timeTracking)) {
            $vars['timetracking'] = $this->timeTracking;
            unset($vars['timeTracking']);
        }

        return $vars;
    }

    public function getCustomFields(): ?array
    {
        return $this->customFields;
    }

    public function addCustomField(string $key, string|int|float|array|Document|null $value): static
    {
        if (!isset($this->customFields)) {
            $this->customFields = [];
        }

        $this->customFields[$key] = $value;

        return $this;
    }

    /**
     * Single or multi user-picker custom fields take account ids, not select-list values.
     *
     * @param string|array<int, string> $accountId
     *
     * @see https://github.com/lesstif/php-JiraCloud-RESTAPI/issues/81
     */
    public function addUserCustomField(string $key, string|array $accountId): static
    {
        if (is_array($accountId)) {
            $value = [];
            foreach ($accountId as $id) {
                $value[] = ['accountId' => $id];
            }
        } else {
            $value = ['accountId' => $accountId];
        }

        return $this->addCustomField($key, $value);
    }

    public function getProjectKey(): string
    {
        return $this->project->key;
    }

    public function getProjectId(): string
    {
        return $this->project->id;
    }

    public function setProjectKey(string $key): static
    {
        $this->project->key = $key;

        return $this;
    }

    public function setProjectId(string $id): static
    {
        $this->project->id = $id;

        return $this;
    }

    public function setSummary(string $summary)
    {
        $this->summary = $summary;

        return $this;
    }

    /**
     * set issue reporter name.
     */
    public function setReporterName(string $name): static
    {
        if (is_null($this->reporter)) {
            $this->reporter = new Reporter();
        }

        $this->reporter->name = $name;

        return $this;
    }

    /**
     * set issue reporter accountId.
     */
    public function setReporterAccountId(string $accountId): static
    {
        if (is_null($this->reporter)) {
            $this->reporter = new Reporter();
        }

        $this->reporter->accountId = $accountId;

        return $this;
    }

    /**
     * set issue assignee name.
     */
    public function setAssigneeNameAsString(string $name): static
    {
        if ($this->assignee === null) {
            $this->assignee = new Reporter();
        }

        $this->assignee->name = $name;

        return $this;
    }

    /**
     * set issue assignee accountId.
     */
    public function setAssigneeAccountId(string $accountId): static
    {
        if (is_null($this->assignee)) {
            $this->assignee = new Reporter();
        }

        $this->assignee->accountId = $accountId;

        // REST API V3 must name field set to null.
        $this->assignee->name = null;
        $this->assignee->setWantUnassigned(true);

        return $this;
    }

    /**
     * set issue priority name.
     */
    public function setPriorityNameAsString(string $name): static
    {
        if ($this->priority === null) {
            $this->priority = new Priority();
        }

        $this->priority->name = $name;

        return $this;
    }

    /**
     * set issue description.
     *
     * REST API V3 must use addDescriptionXXXX
     */
    public function setDescription(?AtlassianDocumentFormat $description): static
    {
        if (!empty($description)) {
            $this->description = $description;
        }

        return $this;
    }

    /**
     * Jira issue collector "environment" field. Strings are stored as ADF.
     *
     * @param AtlassianDocumentFormat|string|array<string, mixed>|null $environment
     *
     * @see https://github.com/lesstif/php-JiraCloud-RESTAPI/issues/71
     */
    public function setEnvironment(AtlassianDocumentFormat|string|array|null $environment): static
    {
        if (is_string($environment)) {
            $environment = new AtlassianDocumentFormat($environment);
        }

        if ($environment instanceof AtlassianDocumentFormat) {
            $this->environment = json_decode(json_encode($environment), true);

            return $this;
        }

        $this->environment = $environment;

        return $this;
    }

    /**
     * add a Affects version.
     */
    public function addVersionAsString(string $version): static
    {
        if (is_null($this->versions)) {
            $this->versions = [];
        }

        $this->versions[] = new Version($version);

        return $this;
    }

    public function addVersionAsArray(array $version): static
    {
        if (is_null($this->versions)) {
            $this->versions = [];
        }

        foreach ($version as $v) {
            $this->versions[] = new Version($v);
        }

        return $this;
    }

    /**
     * add issue label.
     */
    public function addLabelAsString(string $label): static
    {
        $this->labels[] = $label;

        return $this;
    }

    /**
     * set issue type.
     *
     * @param string $issueTypeName IssueType as string(for example,Bug, Task, etc..)
     */
    public function setIssueTypeAsString(string $issueTypeName): static
    {
        $this->issuetype = new IssueType();

        $this->issuetype->name = $issueTypeName;

        return $this;
    }

    public function setIssueType(IssueType $issueType): static
    {
        $this->issuetype = $issueType;

        return $this;
    }

    public function getIssueType(): IssueType
    {
        return $this->issuetype;
    }

    /**
     *  set parent issue.
     */
    public function setParentKeyOrId(string $keyOrId): static
    {
        if (is_null($this->parent)) {
            $this->parent = new Issue();
        }

        if (is_numeric($keyOrId)) {
            $this->parent->id = $keyOrId;
        } else {
            $this->parent->key = $keyOrId;
        }

        return $this;
    }

    public function setParent(?Issue $parent): void
    {
        $this->parent = $parent;
    }

    /**
     * add issue component.
     */
    public function addComponentsAsArray(array $component): static
    {
        foreach ($component as $c) {
            $this->components[] = new Component($c);
        }

        return $this;
    }

    public function addComponentAsString(string $component): static
    {
        $this->components[] = new Component($component);

        return $this;
    }

    /**
     * set security level.
     */
    public function setSecurityId(int $issue_security_id): static
    {
        if (empty($this->security)) {
            $this->security = new SecurityScheme();
        }

        $this->security->id = $issue_security_id;

        return $this;
    }

    /**
     * set issue's due date.
     */
    public function setDueDateAsString(string $duedate): static
    {
        $this->duedateString = $duedate;

        return $this;
    }

    public function setDueDateAsDateTime(DateTimeInterface $duedate, $format = 'Y-m-d'): static
    {
        $this->duedateString = $duedate->format($format);

        return $this;
    }

    /**
     * set Assignee to Unassigned.
     *
     * @see https://confluence.atlassian.com/jirakb/how-to-set-assignee-to-unassigned-via-rest-api-in-jira-744721880.html
     */
    public function setAssigneeToUnassigned(): static
    {
        if (is_null($this->assignee)) {
            $this->assignee = new Reporter();
        }

        $this->assignee->setWantUnassigned(true);

        return $this;
    }

    public function setAssigneeToDefault(): static
    {
        if (is_null($this->assignee)) {
            $this->assignee = new Reporter();
        }

        $this->assignee->name = '-1';

        return $this;
    }

    /**
     * @param \JiraCloud\ADF\AtlassianDocumentFormat|null $description
     *
     * @return $this
     */
    public function addDescriptionParagraph(string $text, ADFMarkType $markType): static
    {
        if (empty($this->description)) {
            $this->description = new AtlassianDocumentFormat();
        }

        $this->description->addParagraph('paragraph', $markType);

        return $this;
    }
}
