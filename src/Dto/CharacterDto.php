<?php

namespace App\Dto;

class CharacterDto
{
    public ?string $name = null;
    /** @var array<VersionDto> */
    public array $versions = [];
}
