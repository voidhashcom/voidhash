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
class AttributionConversionRuleNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AttributionConversionRule::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AttributionConversionRule::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AttributionConversionRule();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isWindowLocked', $data) && \is_int($data['isWindowLocked'])) {
            $data['isWindowLocked'] = (bool) $data['isWindowLocked'];
        }
        if (\array_key_exists('event', $data)) {
            $object->setEvent($data['event']);
        }
        if (\array_key_exists('fineValue', $data)) {
            $object->setFineValue($data['fineValue']);
        }
        if (\array_key_exists('coarseValue', $data)) {
            $object->setCoarseValue($data['coarseValue']);
        }
        if (\array_key_exists('minRevenueMinor', $data) && $data['minRevenueMinor'] !== null) {
            $object->setMinRevenueMinor($data['minRevenueMinor']);
        }
        elseif (\array_key_exists('minRevenueMinor', $data) && $data['minRevenueMinor'] === null) {
            $object->setMinRevenueMinor(null);
        }
        if (\array_key_exists('currency', $data) && $data['currency'] !== null) {
            $object->setCurrency($data['currency']);
        }
        elseif (\array_key_exists('currency', $data) && $data['currency'] === null) {
            $object->setCurrency(null);
        }
        if (\array_key_exists('isWindowLocked', $data)) {
            $object->setIsWindowLocked($data['isWindowLocked']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['event'] = $data->getEvent();
        $dataArray['fineValue'] = $data->getFineValue();
        $dataArray['coarseValue'] = $data->getCoarseValue();
        $dataArray['minRevenueMinor'] = $data->getMinRevenueMinor();
        $dataArray['currency'] = $data->getCurrency();
        $dataArray['isWindowLocked'] = $data->getIsWindowLocked();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AttributionConversionRule::class => false];
    }
}