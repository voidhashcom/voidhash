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
class PaymentCoverageReportProvidersItemNotificationsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\PaymentCoverageReportProvidersItemNotifications::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\PaymentCoverageReportProvidersItemNotifications::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\PaymentCoverageReportProvidersItemNotifications();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('firstArrivedAt', $data) && $data['firstArrivedAt'] !== null) {
            $object->setFirstArrivedAt($data['firstArrivedAt']);
        }
        elseif (\array_key_exists('firstArrivedAt', $data) && $data['firstArrivedAt'] === null) {
            $object->setFirstArrivedAt(null);
        }
        if (\array_key_exists('lastArrivedAt', $data) && $data['lastArrivedAt'] !== null) {
            $object->setLastArrivedAt($data['lastArrivedAt']);
        }
        elseif (\array_key_exists('lastArrivedAt', $data) && $data['lastArrivedAt'] === null) {
            $object->setLastArrivedAt(null);
        }
        if (\array_key_exists('lastTestAt', $data) && $data['lastTestAt'] !== null) {
            $object->setLastTestAt($data['lastTestAt']);
        }
        elseif (\array_key_exists('lastTestAt', $data) && $data['lastTestAt'] === null) {
            $object->setLastTestAt(null);
        }
        if (\array_key_exists('lastPaymentAt', $data) && $data['lastPaymentAt'] !== null) {
            $object->setLastPaymentAt($data['lastPaymentAt']);
        }
        elseif (\array_key_exists('lastPaymentAt', $data) && $data['lastPaymentAt'] === null) {
            $object->setLastPaymentAt(null);
        }
        if (\array_key_exists('waiting', $data)) {
            $object->setWaiting($this->denormalizer->denormalize($data['waiting'], \Voidhash\Generated\Core\Model\PaymentCoverageReportProvidersItemNotificationsWaiting::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['status'] = $data->getStatus();
        $dataArray['firstArrivedAt'] = $data->getFirstArrivedAt();
        $dataArray['lastArrivedAt'] = $data->getLastArrivedAt();
        $dataArray['lastTestAt'] = $data->getLastTestAt();
        $dataArray['lastPaymentAt'] = $data->getLastPaymentAt();
        $dataArray['waiting'] = $this->normalizer->normalize($data->getWaiting(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\PaymentCoverageReportProvidersItemNotifications::class => false];
    }
}