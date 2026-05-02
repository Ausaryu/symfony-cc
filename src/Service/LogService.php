<?php

namespace App\Service;

use App\Entity\Log;
use App\Repository\LogRepository;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;

readonly class LogService
{
    public function __construct(private PropertyAccessorInterface $propertyAccessor, private LogRepository $logRepository)
    {
    }

    /** @return array<Log> */
    public function getLogs(mixed $object): array
    {
        $objectId = $this->propertyAccessor->getValue($object, 'id');
        $objectClass = $object::class;

        return $this->logRepository->findBy(['objectId' => $objectId, 'class' => $objectClass], ['createdAt' => 'DESC']);
    }
}
