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
class WebConversionDestinationDeliveryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\WebConversionDestinationDelivery::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\WebConversionDestinationDelivery::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\WebConversionDestinationDelivery();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('eligible', $data)) {
            $object->setEligible($data['eligible']);
        }
        if (\array_key_exists('pending', $data)) {
            $object->setPending($data['pending']);
        }
        if (\array_key_exists('acknowledged', $data)) {
            $object->setAcknowledged($data['acknowledged']);
        }
        if (\array_key_exists('withheld', $data)) {
            $object->setWithheld($data['withheld']);
        }
        if (\array_key_exists('withheldByReason', $data)) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['withheldByReason'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setWithheldByReason($values);
        }
        if (\array_key_exists('failed', $data)) {
            $object->setFailed($data['failed']);
        }
        if (\array_key_exists('failedByReason', $data)) {
            $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['failedByReason'] as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $object->setFailedByReason($values_1);
        }
        if (\array_key_exists('duplicates', $data)) {
            $object->setDuplicates($data['duplicates']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['eligible'] = $data->getEligible();
        $dataArray['pending'] = $data->getPending();
        $dataArray['acknowledged'] = $data->getAcknowledged();
        $dataArray['withheld'] = $data->getWithheld();
        $values = [];
        foreach ($data->getWithheldByReason() as $key => $value) {
            $values[$key] = $value;
        }
        $dataArray['withheldByReason'] = $values;
        $dataArray['failed'] = $data->getFailed();
        $values_1 = [];
        foreach ($data->getFailedByReason() as $key_1 => $value_1) {
            $values_1[$key_1] = $value_1;
        }
        $dataArray['failedByReason'] = $values_1;
        $dataArray['duplicates'] = $data->getDuplicates();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\WebConversionDestinationDelivery::class => false];
    }
}