<?php

namespace App\Dto;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\When;

class VersionDto
{
    public ?int $id = null;
    public ?string $name = null;
    #[When('this.id is null', constraints: [new NotNull()])]
    public ?UploadedFile $picture = null;
}
