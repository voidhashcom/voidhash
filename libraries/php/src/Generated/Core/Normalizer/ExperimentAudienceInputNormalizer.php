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
class ExperimentAudienceInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ExperimentAudienceInput::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ExperimentAudienceInput::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ExperimentAudienceInput();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('enrollmentPercentage', $data) && \is_int($data['enrollmentPercentage'])) {
            $data['enrollmentPercentage'] = (float) $data['enrollmentPercentage'];
        }
        if (\array_key_exists('people', $data)) {
            $object->setPeople($data['people']);
        }
        if (\array_key_exists('newWithinDays', $data) && $data['newWithinDays'] !== null) {
            $object->setNewWithinDays($data['newWithinDays']);
        }
        elseif (\array_key_exists('newWithinDays', $data) && $data['newWithinDays'] === null) {
            $object->setNewWithinDays(null);
        }
        if (\array_key_exists('conditions', $data) && $data['conditions'] !== null) {
            $values = [];
            foreach ($data['conditions'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\FeatureFlagConditionInput::class, 'json', $context);
            }
            $object->setConditions($values);
        }
        elseif (\array_key_exists('conditions', $data) && $data['conditions'] === null) {
            $object->setConditions(null);
        }
        if (\array_key_exists('cohortIds', $data) && $data['cohortIds'] !== null) {
            $values_1 = [];
            foreach ($data['cohortIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setCohortIds($values_1);
        }
        elseif (\array_key_exists('cohortIds', $data) && $data['cohortIds'] === null) {
            $object->setCohortIds(null);
        }
        if (\array_key_exists('enrollmentPercentage', $data) && $data['enrollmentPercentage'] !== null) {
            $object->setEnrollmentPercentage($data['enrollmentPercentage']);
        }
        elseif (\array_key_exists('enrollmentPercentage', $data) && $data['enrollmentPercentage'] === null) {
            $object->setEnrollmentPercentage(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['people'] = $data->getPeople();
        if ($data->isInitialized('newWithinDays')) {
            $dataArray['newWithinDays'] = $data->getNewWithinDays();
        }
        if ($data->isInitialized('conditions')) {
            $values = [];
            foreach ($data->getConditions() as $value) {
                $values[] = $this->normalizer->normalize($value, 'json', $context);
            }
            $dataArray['conditions'] = $values;
        }
        if ($data->isInitialized('cohortIds')) {
            $values_1 = [];
            foreach ($data->getCohortIds() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['cohortIds'] = $values_1;
        }
        if ($data->isInitialized('enrollmentPercentage')) {
            $dataArray['enrollmentPercentage'] = $data->getEnrollmentPercentage();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ExperimentAudienceInput::class => false];
    }
}