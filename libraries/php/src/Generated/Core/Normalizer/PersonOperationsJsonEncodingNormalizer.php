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
class PersonOperationsJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\PersonOperationsJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\PersonOperationsJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\PersonOperationsJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('set', $data)) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['set'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setSet($values);
        }
        if (\array_key_exists('setOnce', $data)) {
            $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['setOnce'] as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $object->setSetOnce($values_1);
        }
        if (\array_key_exists('increment', $data) && $data['increment'] !== null) {
            $values_2 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['increment'] as $key_2 => $value_2) {
                $values_2[$key_2] = $value_2;
            }
            $object->setIncrement($values_2);
        }
        elseif (\array_key_exists('increment', $data) && $data['increment'] === null) {
            $object->setIncrement(null);
        }
        if (\array_key_exists('addToList', $data)) {
            $values_3 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['addToList'] as $key_3 => $value_3) {
                $values_4 = [];
                foreach ($value_3 as $value_4) {
                    $values_4[] = $value_4;
                }
                $values_3[$key_3] = $values_4;
            }
            $object->setAddToList($values_3);
        }
        if (\array_key_exists('removeFromList', $data)) {
            $values_5 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['removeFromList'] as $key_4 => $value_5) {
                $values_6 = [];
                foreach ($value_5 as $value_6) {
                    $values_6[] = $value_6;
                }
                $values_5[$key_4] = $values_6;
            }
            $object->setRemoveFromList($values_5);
        }
        if (\array_key_exists('unset', $data) && $data['unset'] !== null) {
            $values_7 = [];
            foreach ($data['unset'] as $value_7) {
                $values_7[] = $value_7;
            }
            $object->setUnset($values_7);
        }
        elseif (\array_key_exists('unset', $data) && $data['unset'] === null) {
            $object->setUnset(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('set') && null !== $data->getSet()) {
            $values = [];
            foreach ($data->getSet() as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['set'] = $values;
        }
        if ($data->isInitialized('setOnce') && null !== $data->getSetOnce()) {
            $values_1 = [];
            foreach ($data->getSetOnce() as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $dataArray['setOnce'] = $values_1;
        }
        if ($data->isInitialized('increment')) {
            $values_2 = [];
            foreach ($data->getIncrement() as $key_2 => $value_2) {
                $values_2[$key_2] = $value_2;
            }
            $dataArray['increment'] = $values_2;
        }
        if ($data->isInitialized('addToList') && null !== $data->getAddToList()) {
            $values_3 = [];
            foreach ($data->getAddToList() as $key_3 => $value_3) {
                $values_4 = [];
                foreach ($value_3 as $value_4) {
                    $values_4[] = $value_4;
                }
                $values_3[$key_3] = $values_4;
            }
            $dataArray['addToList'] = $values_3;
        }
        if ($data->isInitialized('removeFromList') && null !== $data->getRemoveFromList()) {
            $values_5 = [];
            foreach ($data->getRemoveFromList() as $key_4 => $value_5) {
                $values_6 = [];
                foreach ($value_5 as $value_6) {
                    $values_6[] = $value_6;
                }
                $values_5[$key_4] = $values_6;
            }
            $dataArray['removeFromList'] = $values_5;
        }
        if ($data->isInitialized('unset')) {
            $values_7 = [];
            foreach ($data->getUnset() as $value_7) {
                $values_7[] = $value_7;
            }
            $dataArray['unset'] = $values_7;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\PersonOperationsJsonEncoding::class => false];
    }
}