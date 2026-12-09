<?php

namespace JiraCloud\Role;

use JiraCloud\ClassSerialize;

#[\AllowDynamicProperties]
class Role
{
    use ClassSerialize;

    public string $name;
    public int $id;
    public string $description;
    public string $self;
    public array $actors;
}
