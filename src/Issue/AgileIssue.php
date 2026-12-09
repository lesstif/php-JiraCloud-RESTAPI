<?php

namespace JiraCloud\Issue;

use JiraCloud\JsonSerializableTrait;

#[\AllowDynamicProperties]
class AgileIssue extends Issue
{
    use JsonSerializableTrait;

    /** @var \JiraCloud\Issue\AgileIssueFields */
    public IssueField $fields;
}
