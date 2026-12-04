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
class AutomationVariableNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AutomationVariable::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AutomationVariable::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AutomationVariable();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('name', $data)) {
            $object->setName($data['name']);
        }
        if (\array_key_exists('value', $data)) {
            $value = $data['value'];
            if (is_array($data['value']) and (\array_key_exists('key', $data['value']) and $data['value']['key'] == 'string') and \array_key_exists('value', $data['value'])) {
                $value = $this->denormalizer->denormalize($data['value'], \Voidhash\Generated\Core\Model\AutomationStringLiteral::class, 'json', $context);
            } elseif (is_array($data['value']) and (\array_key_exists('key', $data['value']) and $data['value']['key'] == 'number') and \array_key_exists('value', $data['value'])) {
                $value = $this->denormalizer->denormalize($data['value'], \Voidhash\Generated\Core\Model\AutomationNumberLiteral::class, 'json', $context);
            } elseif (is_array($data['value']) and (\array_key_exists('key', $data['value']) and $data['value']['key'] == 'boolean') and \array_key_exists('value', $data['value'])) {
                $value = $this->denormalizer->denormalize($data['value'], \Voidhash\Generated\Core\Model\AutomationBooleanLiteral::class, 'json', $context);
            } elseif (is_array($data['value']) and (\array_key_exists('key', $data['value']) and $data['value']['key'] == 'list') and \array_key_exists('value', $data['value'])) {
                $value = $this->denormalizer->denormalize($data['value'], \Voidhash\Generated\Core\Model\AutomationListLiteral::class, 'json', $context);
            }
            $object->setValue($value);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['name'] = $data->getName();
        $value = $data->getValue();
        if (is_object($data->getValue())) {
            $value = $this->normalizer->normalize($data->getValue(), 'json', $context);
        } elseif (is_object($data->getValue())) {
            $value = $this->normalizer->normalize($data->getValue(), 'json', $context);
        } elseif (is_object($data->getValue())) {
            $value = $this->normalizer->normalize($data->getValue(), 'json', $context);
        } elseif (is_object($data->getValue())) {
            $value = $this->normalizer->normalize($data->getValue(), 'json', $context);
        }
        $dataArray['value'] = $value;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AutomationVariable::class => false];
    }
}