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
class PaymentCoverageReportSamplesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\PaymentCoverageReportSamples::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\PaymentCoverageReportSamples::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\PaymentCoverageReportSamples();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('orphans', $data)) {
            $values = [];
            foreach ($data['orphans'] as $value) {
                $values[] = $value;
            }
            $object->setOrphans($values);
        }
        if (\array_key_exists('conflictingOwners', $data)) {
            $values_1 = [];
            foreach ($data['conflictingOwners'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setConflictingOwners($values_1);
        }
        if (\array_key_exists('latePayments', $data)) {
            $values_2 = [];
            foreach ($data['latePayments'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setLatePayments($values_2);
        }
        if (\array_key_exists('lateRefunds', $data)) {
            $values_3 = [];
            foreach ($data['lateRefunds'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->setLateRefunds($values_3);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $values = [];
        foreach ($data->getOrphans() as $value) {
            $values[] = $value;
        }
        $dataArray['orphans'] = $values;
        $values_1 = [];
        foreach ($data->getConflictingOwners() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['conflictingOwners'] = $values_1;
        $values_2 = [];
        foreach ($data->getLatePayments() as $value_2) {
            $values_2[] = $value_2;
        }
        $dataArray['latePayments'] = $values_2;
        $values_3 = [];
        foreach ($data->getLateRefunds() as $value_3) {
            $values_3[] = $value_3;
        }
        $dataArray['lateRefunds'] = $values_3;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\PaymentCoverageReportSamples::class => false];
    }
}