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
class SdkFlowPreviewDeliveryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SdkFlowPreviewDelivery::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SdkFlowPreviewDelivery::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SdkFlowPreviewDelivery();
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
        if (\array_key_exists('number', $data)) {
            $object->setNumber($data['number']);
        }
        if (\array_key_exists('flowPackage', $data)) {
            $object->setFlowPackage($this->denormalizer->denormalize($data['flowPackage'], \Voidhash\Generated\Core\Model\SdkFlowPreviewDeliveryFlowPackage::class, 'json', $context));
        }
        if (\array_key_exists('inputs', $data)) {
            $values = [];
            foreach ($data['inputs'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\SdkFlowPreviewDeliveryInputsItem::class, 'json', $context);
            }
            $object->setInputs($values);
        }
        if (\array_key_exists('actions', $data)) {
            $values_1 = [];
            foreach ($data['actions'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Voidhash\Generated\Core\Model\SdkFlowPreviewDeliveryActionsItem::class, 'json', $context);
            }
            $object->setActions($values_1);
        }
        if (\array_key_exists('products', $data)) {
            $values_2 = [];
            foreach ($data['products'] as $value_2) {
                $values_3 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
                foreach ($value_2 as $key => $value_3) {
                    $values_3[$key] = $value_3;
                }
                $values_2[] = $values_3;
            }
            $object->setProducts($values_2);
        }
        if (\array_key_exists('lease', $data)) {
            $object->setLease($this->denormalizer->denormalize($data['lease'], \Voidhash\Generated\Core\Model\SdkFlowPreviewDeliveryLease::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['name'] = $data->getName();
        $dataArray['number'] = $data->getNumber();
        $dataArray['flowPackage'] = $this->normalizer->normalize($data->getFlowPackage(), 'json', $context);
        $values = [];
        foreach ($data->getInputs() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['inputs'] = $values;
        $values_1 = [];
        foreach ($data->getActions() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['actions'] = $values_1;
        $values_2 = [];
        foreach ($data->getProducts() as $value_2) {
            $values_3 = [];
            foreach ($value_2 as $key => $value_3) {
                $values_3[$key] = $value_3;
            }
            $values_2[] = $values_3;
        }
        $dataArray['products'] = $values_2;
        $dataArray['lease'] = $this->normalizer->normalize($data->getLease(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SdkFlowPreviewDelivery::class => false];
    }
}