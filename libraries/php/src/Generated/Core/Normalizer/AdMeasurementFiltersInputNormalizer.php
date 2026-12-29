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
class AdMeasurementFiltersInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdMeasurementFiltersInput::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdMeasurementFiltersInput::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdMeasurementFiltersInput();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('pixelIds', $data) && $data['pixelIds'] !== null) {
            $values = [];
            foreach ($data['pixelIds'] as $value) {
                $values[] = $value;
            }
            $object->setPixelIds($values);
        }
        elseif (\array_key_exists('pixelIds', $data) && $data['pixelIds'] === null) {
            $object->setPixelIds(null);
        }
        if (\array_key_exists('appIds', $data) && $data['appIds'] !== null) {
            $values_1 = [];
            foreach ($data['appIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setAppIds($values_1);
        }
        elseif (\array_key_exists('appIds', $data) && $data['appIds'] === null) {
            $object->setAppIds(null);
        }
        if (\array_key_exists('hosts', $data) && $data['hosts'] !== null) {
            $values_2 = [];
            foreach ($data['hosts'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setHosts($values_2);
        }
        elseif (\array_key_exists('hosts', $data) && $data['hosts'] === null) {
            $object->setHosts(null);
        }
        if (\array_key_exists('paymentProviderIds', $data) && $data['paymentProviderIds'] !== null) {
            $values_3 = [];
            foreach ($data['paymentProviderIds'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->setPaymentProviderIds($values_3);
        }
        elseif (\array_key_exists('paymentProviderIds', $data) && $data['paymentProviderIds'] === null) {
            $object->setPaymentProviderIds(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('pixelIds')) {
            $values = [];
            foreach ($data->getPixelIds() as $value) {
                $values[] = $value;
            }
            $dataArray['pixelIds'] = $values;
        }
        if ($data->isInitialized('appIds')) {
            $values_1 = [];
            foreach ($data->getAppIds() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['appIds'] = $values_1;
        }
        if ($data->isInitialized('hosts')) {
            $values_2 = [];
            foreach ($data->getHosts() as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['hosts'] = $values_2;
        }
        if ($data->isInitialized('paymentProviderIds')) {
            $values_3 = [];
            foreach ($data->getPaymentProviderIds() as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['paymentProviderIds'] = $values_3;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdMeasurementFiltersInput::class => false];
    }
}