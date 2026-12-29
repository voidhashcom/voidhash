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
class WebConversionDestinationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\WebConversionDestination::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\WebConversionDestination::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\WebConversionDestination();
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
        if (\array_key_exists('host', $data)) {
            $object->setHost($data['host']);
        }
        if (\array_key_exists('pixelId', $data)) {
            $object->setPixelId($data['pixelId']);
        }
        if (\array_key_exists('paymentProviderIds', $data)) {
            $values = [];
            foreach ($data['paymentProviderIds'] as $value) {
                $values[] = $value;
            }
            $object->setPaymentProviderIds($values);
        }
        if (\array_key_exists('events', $data)) {
            $values_1 = [];
            foreach ($data['events'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Voidhash\Generated\Core\Model\WebConversionDestinationEventsItem::class, 'json', $context);
            }
            $object->setEvents($values_1);
        }
        if (\array_key_exists('isEnabled', $data)) {
            $object->setIsEnabled($data['isEnabled']);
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
        if (\array_key_exists('createdAt', $data)) {
            $object->setCreatedAt($data['createdAt']);
        }
        if (\array_key_exists('lastSentAt', $data) && $data['lastSentAt'] !== null) {
            $object->setLastSentAt($data['lastSentAt']);
        }
        elseif (\array_key_exists('lastSentAt', $data) && $data['lastSentAt'] === null) {
            $object->setLastSentAt(null);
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
        if (\array_key_exists('pausedUntil', $data) && $data['pausedUntil'] !== null) {
            $object->setPausedUntil($data['pausedUntil']);
        }
        elseif (\array_key_exists('pausedUntil', $data) && $data['pausedUntil'] === null) {
            $object->setPausedUntil(null);
        }
        if (\array_key_exists('delivery', $data)) {
            $object->setDelivery($this->denormalizer->denormalize($data['delivery'], \Voidhash\Generated\Core\Model\WebConversionDestinationDelivery::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['network'] = $data->getNetwork();
        $dataArray['host'] = $data->getHost();
        $dataArray['pixelId'] = $data->getPixelId();
        $values = [];
        foreach ($data->getPaymentProviderIds() as $value) {
            $values[] = $value;
        }
        $dataArray['paymentProviderIds'] = $values;
        $values_1 = [];
        foreach ($data->getEvents() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['events'] = $values_1;
        $dataArray['isEnabled'] = $data->getIsEnabled();
        $dataArray['hasCredential'] = $data->getHasCredential();
        $dataArray['enabledAt'] = $data->getEnabledAt();
        $dataArray['createdAt'] = $data->getCreatedAt();
        $dataArray['lastSentAt'] = $data->getLastSentAt();
        $dataArray['lastError'] = $data->getLastError();
        $dataArray['lastErrorAt'] = $data->getLastErrorAt();
        $dataArray['pausedUntil'] = $data->getPausedUntil();
        $dataArray['delivery'] = $this->normalizer->normalize($data->getDelivery(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\WebConversionDestination::class => false];
    }
}