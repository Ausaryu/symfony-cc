<?php

declare(strict_types=1);

namespace App\Twig;

use App\Service\LogService;
use Twig\Attribute\AsTwigFunction;
use Twig\Attribute\AsTwigFilter;

readonly class LogExtension
{
    public function __construct(private LogService $logService)
    {

    }

    #[AsTwigFilter('logs')]
    public function logs(mixed $object): array
    {
        return $this->logService->getLogs($object);
    }
}
