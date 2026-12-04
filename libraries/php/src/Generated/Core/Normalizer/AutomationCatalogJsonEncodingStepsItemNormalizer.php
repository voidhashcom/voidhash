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
class AutomationCatalogJsonEncodingStepsItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingStepsItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingStepsItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingStepsItem();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isLoop', $data) && \is_int($data['isLoop'])) {
            $data['isLoop'] = (bool) $data['isLoop'];
        }
        if (\array_key_exists('type', $data)) {
            $object->setType($data['type']);
        }
        if (\array_key_exists('label', $data)) {
            $object->setLabel($data['label']);
        }
        if (\array_key_exists('sentence', $data)) {
            $object->setSentence($data['sentence']);
        }
        if (\array_key_exists('description', $data)) {
            $object->setDescription($data['description']);
        }
        if (\array_key_exists('isLoop', $data)) {
            $object->setIsLoop($data['isLoop']);
        }
        if (\array_key_exists('fields', $data)) {
            $values = [];
            foreach ($data['fields'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\AutomationCatalogField::class, 'json', $context);
            }
            $object->setFields($values);
        }
        if (\array_key_exists('exits', $data)) {
            $values_1 = [];
            foreach ($data['exits'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Voidhash\Generated\Core\Model\AutomationCatalogExit::class, 'json', $context);
            }
            $object->setExits($values_1);
        }
        if (\array_key_exists('exitsFrom', $data) && $data['exitsFrom'] !== null) {
            $object->setExitsFrom($data['exitsFrom']);
        }
        elseif (\array_key_exists('exitsFrom', $data) && $data['exitsFrom'] === null) {
            $object->setExitsFrom(null);
        }
        if (\array_key_exists('results', $data)) {
            $values_2 = [];
            foreach ($data['results'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Voidhash\Generated\Core\Model\AutomationCatalogResult::class, 'json', $context);
            }
            $object->setResults($values_2);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['type'] = $data->getType();
        $dataArray['label'] = $data->getLabel();
        $dataArray['sentence'] = $data->getSentence();
        $dataArray['description'] = $data->getDescription();
        $dataArray['isLoop'] = $data->getIsLoop();
        $values = [];
        foreach ($data->getFields() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['fields'] = $values;
        $values_1 = [];
        foreach ($data->getExits() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['exits'] = $values_1;
        $dataArray['exitsFrom'] = $data->getExitsFrom();
        $values_2 = [];
        foreach ($data->getResults() as $value_2) {
            $values_2[] = $this->normalizer->normalize($value_2, 'json', $context);
        }
        $dataArray['results'] = $values_2;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingStepsItem::class => false];
    }
}