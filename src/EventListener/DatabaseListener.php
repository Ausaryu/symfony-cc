<?php

namespace App\EventListener;

use App\Entity\Log;
use App\Entity\User;
use App\Enum\LogTypeEnum;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\PostPersistEventArgs;
use Doctrine\ORM\Event\PostRemoveEventArgs;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Event\PreRemoveEventArgs;
use Doctrine\ORM\Events;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Webmozart\Assert\Assert;

#[AsDoctrineListener(event: Events::postPersist)]
#[AsDoctrineListener(event: Events::postUpdate)]
#[AsDoctrineListener(event: Events::preRemove)]
#[AsDoctrineListener(event: Events::postRemove)]
class DatabaseListener
{
    private array $ids = [];

    public function __construct(private Security $security, private PropertyAccessorInterface $propertyAccessor)
    {
    }

    public function generateLog(mixed $object, EntityManagerInterface $entityManager, LogTypeEnum $typeEnum): void
    {
        $log = new Log();
        $log->setClass(get_class($object));
        $uow = $entityManager->getUnitOfWork();
        $changes = $uow->getEntityChangeSet($object);
        $log->setChanges($changes);
        $log->setCreatedAt(new \DateTimeImmutable());
        $currentUser = $this->security->getUser();
        Assert::nullOrIsInstanceOf($currentUser, User::class);
        $log->setCreatedBy($currentUser);
        $log->setType($typeEnum);
        if ($typeEnum === LogTypeEnum::Created || $typeEnum === LogTypeEnum::Updated) {
            $objectId = $this->propertyAccessor->getValue($object, 'id');
        } else {
            $objectId = $this->ids[spl_object_id($object)] ?? null;
        }
        Assert::positiveInteger($objectId);
        $log->setObjectId($objectId);
        $entityManager->persist($log);
        $entityManager->flush();
    }

    public function postPersist(PostPersistEventArgs $args): void
    {
        $object = $args->getObject();
        if ($object instanceof Log) {
            return;
        }
        $this->generateLog($object, $args->getObjectManager(), LogTypeEnum::Created);
    }

    public function postUpdate(PostUpdateEventArgs $args): void
    {
        $object = $args->getObject();
        if ($object instanceof Log) {
            return;
        }
        $this->generateLog($object, $args->getObjectManager(), LogTypeEnum::Updated);
    }

    public function PreRemove(PreRemoveEventArgs $args): void
    {
        $entity = $args->getObject();
        $objectId = $this->propertyAccessor->getValue($entity, 'id');
        Assert::positiveInteger($objectId);
        $this->ids[spl_object_id($entity)] = $objectId;
    }

    public function postRemove(PostRemoveEventArgs $args): void
    {
        $object = $args->getObject();
        if ($object instanceof Log) {
            return;
        }
        $this->generateLog($object, $args->getObjectManager(), LogTypeEnum::Deleted);
    }
}
