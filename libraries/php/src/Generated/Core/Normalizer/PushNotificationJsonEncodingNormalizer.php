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
class PushNotificationJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\PushNotificationJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\PushNotificationJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\PushNotificationJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isMessagePurged', $data) && \is_int($data['isMessagePurged'])) {
            $data['isMessagePurged'] = (bool) $data['isMessagePurged'];
        }
        if (\array_key_exists('isTransactional', $data) && \is_int($data['isTransactional'])) {
            $data['isTransactional'] = (bool) $data['isTransactional'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('message', $data)) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['message'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setMessage($values);
        }
        if (\array_key_exists('isMessagePurged', $data)) {
            $object->setIsMessagePurged($data['isMessagePurged']);
        }
        if (\array_key_exists('requestedPersonCount', $data)) {
            $object->setRequestedPersonCount($data['requestedPersonCount']);
        }
        if (\array_key_exists('requestedDistinctIdCount', $data)) {
            $object->setRequestedDistinctIdCount($data['requestedDistinctIdCount']);
        }
        if (\array_key_exists('unresolvedDistinctIds', $data)) {
            $values_1 = [];
            foreach ($data['unresolvedDistinctIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setUnresolvedDistinctIds($values_1);
        }
        if (\array_key_exists('deviceCount', $data)) {
            $object->setDeviceCount($data['deviceCount']);
        }
        if (\array_key_exists('succeededCount', $data)) {
            $object->setSucceededCount($data['succeededCount']);
        }
        if (\array_key_exists('failedCount', $data)) {
            $object->setFailedCount($data['failedCount']);
        }
        if (\array_key_exists('skippedCount', $data)) {
            $object->setSkippedCount($data['skippedCount']);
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
        if (\array_key_exists('topicId', $data) && $data['topicId'] !== null) {
            $object->setTopicId($data['topicId']);
        }
        elseif (\array_key_exists('topicId', $data) && $data['topicId'] === null) {
            $object->setTopicId(null);
        }
        if (\array_key_exists('isTransactional', $data)) {
            $object->setIsTransactional($data['isTransactional']);
        }
        if (\array_key_exists('idempotencyKey', $data) && $data['idempotencyKey'] !== null) {
            $object->setIdempotencyKey($data['idempotencyKey']);
        }
        elseif (\array_key_exists('idempotencyKey', $data) && $data['idempotencyKey'] === null) {
            $object->setIdempotencyKey(null);
        }
        if (\array_key_exists('createdAt', $data)) {
            $object->setCreatedAt($data['createdAt']);
        }
        if (\array_key_exists('completedAt', $data) && $data['completedAt'] !== null) {
            $object->setCompletedAt($data['completedAt']);
        }
        elseif (\array_key_exists('completedAt', $data) && $data['completedAt'] === null) {
            $object->setCompletedAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['status'] = $data->getStatus();
        $values = [];
        foreach ($data->getMessage() as $key => $value) {
            $values[$key] = $value;
        }
        $dataArray['message'] = $values;
        $dataArray['isMessagePurged'] = $data->getIsMessagePurged();
        $dataArray['requestedPersonCount'] = $data->getRequestedPersonCount();
        $dataArray['requestedDistinctIdCount'] = $data->getRequestedDistinctIdCount();
        $values_1 = [];
        foreach ($data->getUnresolvedDistinctIds() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['unresolvedDistinctIds'] = $values_1;
        $dataArray['deviceCount'] = $data->getDeviceCount();
        $dataArray['succeededCount'] = $data->getSucceededCount();
        $dataArray['failedCount'] = $data->getFailedCount();
        $dataArray['skippedCount'] = $data->getSkippedCount();
        $dataArray['heldCount'] = $data->getHeldCount();
        $dataArray['heldUntil'] = $data->getHeldUntil();
        $dataArray['cappedCount'] = $data->getCappedCount();
        $dataArray['unsubscribedCount'] = $data->getUnsubscribedCount();
        $dataArray['droppedCount'] = $data->getDroppedCount();
        $dataArray['topicId'] = $data->getTopicId();
        $dataArray['isTransactional'] = $data->getIsTransactional();
        $dataArray['idempotencyKey'] = $data->getIdempotencyKey();
        $dataArray['createdAt'] = $data->getCreatedAt();
        $dataArray['completedAt'] = $data->getCompletedAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\PushNotificationJsonEncoding::class => false];
    }
}