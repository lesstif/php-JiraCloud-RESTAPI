<?php

namespace JiraCloud\Issue;

#[\AllowDynamicProperties]
class Statuscategory
{
    public string $self;

    public string $id;

    public ?string $key;

    public string $colorName;

    public string $name;
}
