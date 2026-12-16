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
class AdConversionDestinationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdConversionDestination::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdConversionDestination::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdConversionDestination();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isEnabled', $data) && \is_int($data['isEnabled'])) {
            $data['isEnabled'] = (bool) $data['isEnabled'];
        }
        if (\array_key_exists('hasCredential', $data) && \is_int($data['hasCredential'])) {
            $data['hasCredential'] = (bool) $data['hasCredential'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('network', $data)) {
            $object->setNetwork($data['network']);
        }
        if (\array_key_exists('platform', $data)) {
            $object->setPlatform($data['platform']);
        }
        if (\array_key_exists('externalId', $data)) {
            $object->setExternalId($data['externalId']);
        }
        if (\array_key_exists('appId', $data)) {
            $object->setAppId($data['appId']);
        }
        if (\array_key_exists('isEnabled', $data)) {
            $object->setIsEnabled($data['isEnabled']);
        }
        if (\array_key_exists('events', $data)) {
            $values = [];
            foreach ($data['events'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\AdConversionEventsItem::class, 'json', $context);
            }
            $object->setEvents($values);
        }
        if (\array_key_exists('hasCredential', $data)) {
            $object->setHasCredential($data['hasCredential']);
        }
        if (\array_key_exists('enabledAt', $data) && $data['enabledAt'] !== null) {
            $object->setEnabledAt($data['enabledAt']);
        }
        elseif (\array_key_exists('enabledAt', $data) && $data['enabledAt'] === null) {
            $object->setEnabledAt(null);
        }
        if (\array_key_exists('lastSentAt', $data) && $data['lastSentAt'] !== null) {
            $object->setLastSentAt($data['lastSentAt']);
        }
        elseif (\array_key_exists('lastSentAt', $data) && $data['lastSentAt'] === null) {
            $object->setLastSentAt(null);
        }
        if (\array_key_exists('pausedUntil', $data) && $data['pausedUntil'] !== null) {
            $object->setPausedUntil($data['pausedUntil']);
        }
        elseif (\array_key_exists('pausedUntil', $data) && $data['pausedUntil'] === null) {
            $object->setPausedUntil(null);
        }
        if (\array_key_exists('lastError', $data) && $data['lastError'] !== null) {
            $object->setLastError($data['lastError']);
        }
        elseif (\array_key_exists('lastError', $data) && $data['lastError'] === null) {
            $object->setLastError(null);
        }
        if (\array_key_exists('lastErrorAt', $data) && $data['lastErrorAt'] !== null) {
            $object->setLastErrorAt($data['lastErrorAt']);
        }
        elseif (\array_key_exists('lastErrorAt', $data) && $data['lastErrorAt'] === null) {
            $object->setLastErrorAt(null);
        }
        if (\array_key_exists('countsByStatus', $data)) {
            $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['countsByStatus'] as $key => $value_1) {
                $values_1[$key] = $value_1;
            }
            $object->setCountsByStatus($values_1);
        }
        if (\array_key_exists('countsByReason', $data)) {
            $values_2 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['countsByReason'] as $key_1 => $value_2) {
                $values_2[$key_1] = $value_2;
            }
            $object->setCountsByReason($values_2);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['network'] = $data->getNetwork();
        $dataArray['platform'] = $data->getPlatform();
        $dataArray['externalId'] = $data->getExternalId();
        $dataArray['appId'] = $data->getAppId();
        $dataArray['isEnabled'] = $data->getIsEnabled();
        $values = [];
        foreach ($data->getEvents() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['events'] = $values;
        $dataArray['hasCredential'] = $data->getHasCredential();
        $dataArray['enabledAt'] = $data->getEnabledAt();
        $dataArray['lastSentAt'] = $data->getLastSentAt();
        $dataArray['pausedUntil'] = $data->getPausedUntil();
        $dataArray['lastError'] = $data->getLastError();
        $dataArray['lastErrorAt'] = $data->getLastErrorAt();
        $values_1 = [];
        foreach ($data->getCountsByStatus() as $key => $value_1) {
            $values_1[$key] = $value_1;
        }
        $dataArray['countsByStatus'] = $values_1;
        $values_2 = [];
        foreach ($data->getCountsByReason() as $key_1 => $value_2) {
            $values_2[$key_1] = $value_2;
        }
        $dataArray['countsByReason'] = $values_2;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdConversionDestination::class => false];
    }
}