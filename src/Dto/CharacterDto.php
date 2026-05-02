<?php

namespace App\Dto;

use App\Enum\TouhouVersionEnum;

class CharacterDto
{
    public ?string $name = null;
    public ?TouhouVersionEnum $gameVersion = null;
    /** @var array<VersionDto> */
    public array $versions = [];
}
