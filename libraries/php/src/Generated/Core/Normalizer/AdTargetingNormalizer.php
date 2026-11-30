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
class AdTargetingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdTargeting::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdTargeting::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdTargeting();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isAudienceExpansionEnabled', $data) && \is_int($data['isAudienceExpansionEnabled'])) {
            $data['isAudienceExpansionEnabled'] = (bool) $data['isAudienceExpansionEnabled'];
        }
        if (\array_key_exists('countries', $data)) {
            $values = [];
            foreach ($data['countries'] as $value) {
                $values[] = $value;
            }
            $object->setCountries($values);
        }
        if (\array_key_exists('ageMin', $data) && $data['ageMin'] !== null) {
            $object->setAgeMin($data['ageMin']);
        }
        elseif (\array_key_exists('ageMin', $data) && $data['ageMin'] === null) {
            $object->setAgeMin(null);
        }
        if (\array_key_exists('ageMax', $data) && $data['ageMax'] !== null) {
            $object->setAgeMax($data['ageMax']);
        }
        elseif (\array_key_exists('ageMax', $data) && $data['ageMax'] === null) {
            $object->setAgeMax(null);
        }
        if (\array_key_exists('genders', $data) && $data['genders'] !== null) {
            $values_1 = [];
            foreach ($data['genders'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setGenders($values_1);
        }
        elseif (\array_key_exists('genders', $data) && $data['genders'] === null) {
            $object->setGenders(null);
        }
        if (\array_key_exists('customAudienceIds', $data) && $data['customAudienceIds'] !== null) {
            $values_2 = [];
            foreach ($data['customAudienceIds'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setCustomAudienceIds($values_2);
        }
        elseif (\array_key_exists('customAudienceIds', $data) && $data['customAudienceIds'] === null) {
            $object->setCustomAudienceIds(null);
        }
        if (\array_key_exists('excludedCustomAudienceIds', $data) && $data['excludedCustomAudienceIds'] !== null) {
            $values_3 = [];
            foreach ($data['excludedCustomAudienceIds'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->setExcludedCustomAudienceIds($values_3);
        }
        elseif (\array_key_exists('excludedCustomAudienceIds', $data) && $data['excludedCustomAudienceIds'] === null) {
            $object->setExcludedCustomAudienceIds(null);
        }
        if (\array_key_exists('isAudienceExpansionEnabled', $data) && $data['isAudienceExpansionEnabled'] !== null) {
            $object->setIsAudienceExpansionEnabled($data['isAudienceExpansionEnabled']);
        }
        elseif (\array_key_exists('isAudienceExpansionEnabled', $data) && $data['isAudienceExpansionEnabled'] === null) {
            $object->setIsAudienceExpansionEnabled(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $values = [];
        foreach ($data->getCountries() as $value) {
            $values[] = $value;
        }
        $dataArray['countries'] = $values;
        if ($data->isInitialized('ageMin')) {
            $dataArray['ageMin'] = $data->getAgeMin();
        }
        if ($data->isInitialized('ageMax')) {
            $dataArray['ageMax'] = $data->getAgeMax();
        }
        if ($data->isInitialized('genders')) {
            $values_1 = [];
            foreach ($data->getGenders() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['genders'] = $values_1;
        }
        if ($data->isInitialized('customAudienceIds')) {
            $values_2 = [];
            foreach ($data->getCustomAudienceIds() as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['customAudienceIds'] = $values_2;
        }
        if ($data->isInitialized('excludedCustomAudienceIds')) {
            $values_3 = [];
            foreach ($data->getExcludedCustomAudienceIds() as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['excludedCustomAudienceIds'] = $values_3;
        }
        if ($data->isInitialized('isAudienceExpansionEnabled')) {
            $dataArray['isAudienceExpansionEnabled'] = $data->getIsAudienceExpansionEnabled();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdTargeting::class => false];
    }
}