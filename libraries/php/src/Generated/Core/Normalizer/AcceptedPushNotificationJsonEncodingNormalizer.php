<?php

namespace Voidhash\Generated\Core\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Voidhash\Generated\Core\Runtime\Normalizer\CheckArray;
use Voidhash\Generated\Core\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class AcceptedPushNotificationJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AcceptedPushNotificationJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AcceptedPushNotificationJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AcceptedPushNotificationJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('scheduledFor', $data) && $data['scheduledFor'] !== null) {
            $object->setScheduledFor($data['scheduledFor']);
        }
        elseif (\array_key_exists('scheduledFor', $data) && $data['scheduledFor'] === null) {
            $object->setScheduledFor(null);
        }
        if (\array_key_exists('deviceCount', $data)) {
            $object->setDeviceCount($data['deviceCount']);
        }
        if (\array_key_exists('heldCount', $data)) {
            $object->setHeldCount($data['heldCount']);
        }
        if (\array_key_exists('heldUntil', $data) && $data['heldUntil'] !== null) {
            $object->setHeldUntil($data['heldUntil']);
        }
        elseif (\array_key_exists('heldUntil', $data) && $data['heldUntil'] === null) {
            $object->setHeldUntil(null);
        }
        if (\array_key_exists('cappedCount', $data)) {
            $object->setCappedCount($data['cappedCount']);
        }
        if (\array_key_exists('unsubscribedCount', $data)) {
            $object->setUnsubscribedCount($data['unsubscribedCount']);
        }
        if (\array_key_exists('droppedCount', $data)) {
            $object->setDroppedCount($data['droppedCount']);
        }
        if (\array_key_exists('inboxExpiresAt', $data) && $data['inboxExpiresAt'] !== null) {
            $object->setInboxExpiresAt($data['inboxExpiresAt']);
        }
        elseif (\array_key_exists('inboxExpiresAt', $data) && $data['inboxExpiresAt'] === null) {
            $object->setInboxExpiresAt(null);
        }
        if (\array_key_exists('inboxCount', $data)) {
            $object->setInboxCount($data['inboxCount']);
        }
        if (\array_key_exists('unresolvedDistinctIds', $data)) {
            $values = [];
            foreach ($data['unresolvedDistinctIds'] as $value) {
                $values[] = $value;
            }
            $object->setUnresolvedDistinctIds($values);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['status'] = $data->getStatus();
        $dataArray['scheduledFor'] = $data->getScheduledFor();
        $dataArray['deviceCount'] = $data->getDeviceCount();
        $dataArray['heldCount'] = $data->getHeldCount();
        $dataArray['heldUntil'] = $data->getHeldUntil();
        $dataArray['cappedCount'] = $data->getCappedCount();
        $dataArray['unsubscribedCount'] = $data->getUnsubscribedCount();
        $dataArray['droppedCount'] = $data->getDroppedCount();
        $dataArray['inboxExpiresAt'] = $data->getInboxExpiresAt();
        $dataArray['inboxCount'] = $data->getInboxCount();
        $values = [];
        foreach ($data->getUnresolvedDistinctIds() as $value) {
            $values[] = $value;
        }
        $dataArray['unresolvedDistinctIds'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AcceptedPushNotificationJsonEncoding::class => false];
    }
}