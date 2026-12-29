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
class WebConversionPreviewNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\WebConversionPreview::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\WebConversionPreview::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\WebConversionPreview();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isTruncated', $data) && \is_int($data['isTruncated'])) {
            $data['isTruncated'] = (bool) $data['isTruncated'];
        }
        if (\array_key_exists('range', $data)) {
            $object->setRange($this->denormalizer->denormalize($data['range'], \Voidhash\Generated\Core\Model\WebConversionPreviewRange::class, 'json', $context));
        }
        if (\array_key_exists('eligible', $data)) {
            $object->setEligible($data['eligible']);
        }
        if (\array_key_exists('eligibleByKind', $data)) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['eligibleByKind'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setEligibleByKind($values);
        }
        if (\array_key_exists('values', $data)) {
            $values_1 = [];
            foreach ($data['values'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Voidhash\Generated\Core\Model\WebConversionPreviewValuesItem::class, 'json', $context);
            }
            $object->setValues($values_1);
        }
        if (\array_key_exists('withheld', $data)) {
            $object->setWithheld($data['withheld']);
        }
        if (\array_key_exists('withheldByReason', $data)) {
            $values_2 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['withheldByReason'] as $key_1 => $value_2) {
                $values_2[$key_1] = $value_2;
            }
            $object->setWithheldByReason($values_2);
        }
        if (\array_key_exists('unreadable', $data)) {
            $object->setUnreadable($data['unreadable']);
        }
        if (\array_key_exists('isTruncated', $data)) {
            $object->setIsTruncated($data['isTruncated']);
        }
        if (\array_key_exists('overlap', $data)) {
            $object->setOverlap($this->denormalizer->denormalize($data['overlap'], \Voidhash\Generated\Core\Model\WebConversionPreviewOverlap::class, 'json', $context));
        }
        if (\array_key_exists('samples', $data)) {
            $values_3 = [];
            foreach ($data['samples'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \Voidhash\Generated\Core\Model\WebConversionPreviewSamplesItem::class, 'json', $context);
            }
            $object->setSamples($values_3);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['range'] = $this->normalizer->normalize($data->getRange(), 'json', $context);
        $dataArray['eligible'] = $data->getEligible();
        $values = [];
        foreach ($data->getEligibleByKind() as $key => $value) {
            $values[$key] = $value;
        }
        $dataArray['eligibleByKind'] = $values;
        $values_1 = [];
        foreach ($data->getValues() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['values'] = $values_1;
        $dataArray['withheld'] = $data->getWithheld();
        $values_2 = [];
        foreach ($data->getWithheldByReason() as $key_1 => $value_2) {
            $values_2[$key_1] = $value_2;
        }
        $dataArray['withheldByReason'] = $values_2;
        $dataArray['unreadable'] = $data->getUnreadable();
        $dataArray['isTruncated'] = $data->getIsTruncated();
        $dataArray['overlap'] = $this->normalizer->normalize($data->getOverlap(), 'json', $context);
        $values_3 = [];
        foreach ($data->getSamples() as $value_3) {
            $values_3[] = $this->normalizer->normalize($value_3, 'json', $context);
        }
        $dataArray['samples'] = $values_3;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\WebConversionPreview::class => false];
    }
}