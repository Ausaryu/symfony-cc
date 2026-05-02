<?php

namespace App\Twig;

use App\Entity\Log;
use App\Service\LogService;
use Twig\Attribute\AsTwigFilter;

readonly class LogExtension
{
    public function __construct(private LogService $logService)
    {
    }

    /** @return array<Log> */
    #[AsTwigFilter('logs')]
    public function logs(mixed $object): array
    {
        return $this->logService->getLogs($object);
    }
}
