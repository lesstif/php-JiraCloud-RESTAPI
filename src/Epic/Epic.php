<?php

namespace JiraCloud\Epic;

use JiraCloud\JsonSerializableTrait;

#[\AllowDynamicProperties]
class Epic implements \JsonSerializable
{
    use JsonSerializableTrait;

    public int $id;
    public string $key;
    public string $self;
    public string $name;

    public string $summary;

    public EpicColor $color;

    public bool $done;
}
