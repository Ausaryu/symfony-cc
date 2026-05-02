<?php

namespace App\Dto;

use phpDocumentor\Reflection\Types\Integer;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\When;

class VersionDto
{
    public ?int $id = null;
    public ?string $name = null;
    #[When('this.id is null', constraints: [new NotNull()])]
    public ?UploadedFile $picture = null;
}
