<?php

namespace App\Service;

use App\Repository\LogRepository;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;

readonly class LogService
{
    public function __construct(private PropertyAccessorInterface $propertyAccessor, private LogRepository $logRepository)
    {
    }

    public function getLogs(mixed $object): array
    {
        $objectId = $this->propertyAccessor->getValue($object, 'id');
        $objectClass = get_class($object);
        return $this->logRepository->findBy(['objectId' => $objectId, 'class' => $objectClass], ['createdAt' => 'DESC']);
    }
}
