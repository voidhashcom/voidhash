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
class AutomationCatalogJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('triggers', $data)) {
            $values = [];
            foreach ($data['triggers'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingTriggersItem::class, 'json', $context);
            }
            $object->setTriggers($values);
        }
        if (\array_key_exists('settings', $data)) {
            $values_1 = [];
            foreach ($data['settings'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Voidhash\Generated\Core\Model\AutomationCatalogField::class, 'json', $context);
            }
            $object->setSettings($values_1);
        }
        if (\array_key_exists('steps', $data)) {
            $values_2 = [];
            foreach ($data['steps'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingStepsItem::class, 'json', $context);
            }
            $object->setSteps($values_2);
        }
        if (\array_key_exists('actions', $data)) {
            $values_3 = [];
            foreach ($data['actions'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingActionsItem::class, 'json', $context);
            }
            $object->setActions($values_3);
        }
        if (\array_key_exists('functions', $data)) {
            $values_4 = [];
            foreach ($data['functions'] as $value_4) {
                $values_4[] = $this->denormalizer->denormalize($value_4, \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingFunctionsItem::class, 'json', $context);
            }
            $object->setFunctions($values_4);
        }
        if (\array_key_exists('operators', $data)) {
            $values_5 = [];
            foreach ($data['operators'] as $value_5) {
                $values_5[] = $this->denormalizer->denormalize($value_5, \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingOperatorsItem::class, 'json', $context);
            }
            $object->setOperators($values_5);
        }
        if (\array_key_exists('objects', $data)) {
            $values_6 = [];
            foreach ($data['objects'] as $value_6) {
                $values_6[] = $this->denormalizer->denormalize($value_6, \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingObjectsItem::class, 'json', $context);
            }
            $object->setObjects($values_6);
        }
        if (\array_key_exists('events', $data)) {
            $values_7 = [];
            foreach ($data['events'] as $value_7) {
                $values_7[] = $this->denormalizer->denormalize($value_7, \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingEventsItem::class, 'json', $context);
            }
            $object->setEvents($values_7);
        }
        if (\array_key_exists('limits', $data)) {
            $object->setLimits($this->denormalizer->denormalize($data['limits'], \Voidhash\Generated\Core\Model\AutomationCatalogJsonEncodingLimits::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $values = [];
        foreach ($data->getTriggers() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['triggers'] = $values;
        $values_1 = [];
        foreach ($data->getSettings() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['settings'] = $values_1;
        $values_2 = [];
        foreach ($data->getSteps() as $value_2) {
            $values_2[] = $this->normalizer->normalize($value_2, 'json', $context);
        }
        $dataArray['steps'] = $values_2;
        $values_3 = [];
        foreach ($data->getActions() as $value_3) {
            $values_3[] = $this->normalizer->normalize($value_3, 'json', $context);
        }
        $dataArray['actions'] = $values_3;
        $values_4 = [];
        foreach ($data->getFunctions() as $value_4) {
            $values_4[] = $this->normalizer->normalize($value_4, 'json', $context);
        }
        $dataArray['functions'] = $values_4;
        $values_5 = [];
        foreach ($data->getOperators() as $value_5) {
            $values_5[] = $this->normalizer->normalize($value_5, 'json', $context);
        }
        $dataArray['operators'] = $values_5;
        $values_6 = [];
        foreach ($data->getObjects() as $value_6) {
            $values_6[] = $this->normalizer->normalize($value_6, 'json', $context);
        }
        $dataArray['objects'] = $values_6;
        $values_7 = [];
        foreach ($data->getEvents() as $value_7) {
            $values_7[] = $this->normalizer->normalize($value_7, 'json', $context);
        }
        $dataArray['events'] = $values_7;
        $dataArray['limits'] = $this->normalizer->normalize($data->getLimits(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AutomationCatalogJsonEncoding::class => false];
    }
}