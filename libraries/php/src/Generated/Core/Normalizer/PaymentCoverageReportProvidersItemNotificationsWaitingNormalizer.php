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
class PaymentCoverageReportProvidersItemNotificationsWaitingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\PaymentCoverageReportProvidersItemNotificationsWaiting::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\PaymentCoverageReportProvidersItemNotificationsWaiting::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\PaymentCoverageReportProvidersItemNotificationsWaiting();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('unmappedProduct', $data)) {
            $object->setUnmappedProduct($data['unmappedProduct']);
        }
        if (\array_key_exists('awaitingApp', $data)) {
            $object->setAwaitingApp($data['awaitingApp']);
        }
        if (\array_key_exists('awaitingPayment', $data)) {
            $object->setAwaitingPayment($data['awaitingPayment']);
        }
        if (\array_key_exists('oldestAt', $data) && $data['oldestAt'] !== null) {
            $object->setOldestAt($data['oldestAt']);
        }
        elseif (\array_key_exists('oldestAt', $data) && $data['oldestAt'] === null) {
            $object->setOldestAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['unmappedProduct'] = $data->getUnmappedProduct();
        $dataArray['awaitingApp'] = $data->getAwaitingApp();
        $dataArray['awaitingPayment'] = $data->getAwaitingPayment();
        $dataArray['oldestAt'] = $data->getOldestAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\PaymentCoverageReportProvidersItemNotificationsWaiting::class => false];
    }
}