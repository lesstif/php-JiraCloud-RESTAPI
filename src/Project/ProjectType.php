<?php

namespace JiraCloud\Project;

use JiraCloud\ClassSerialize;

#[\AllowDynamicProperties]
class ProjectType
{
    use ClassSerialize;

    public string $key;

    public string $formattedKey;

    public string $descriptionI18nKey;

    public string $icon;

    public string $color;
}
