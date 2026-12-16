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
class SdkLinkResultLinkNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SdkLinkResultLink::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SdkLinkResultLink::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SdkLinkResultLink();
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
        if (\array_key_exists('deepLinkPath', $data) && $data['deepLinkPath'] !== null) {
            $object->setDeepLinkPath($data['deepLinkPath']);
        }
        elseif (\array_key_exists('deepLinkPath', $data) && $data['deepLinkPath'] === null) {
            $object->setDeepLinkPath(null);
        }
        if (\array_key_exists('data', $data)) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['data'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setData($values);
        }
        if (\array_key_exists('campaign', $data)) {
            $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['campaign'] as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $object->setCampaign($values_1);
        }
        if (\array_key_exists('adNetwork', $data) && $data['adNetwork'] !== null) {
            $object->setAdNetwork($data['adNetwork']);
        }
        elseif (\array_key_exists('adNetwork', $data) && $data['adNetwork'] === null) {
            $object->setAdNetwork(null);
        }
        if (\array_key_exists('clickedAt', $data) && $data['clickedAt'] !== null) {
            $object->setClickedAt($data['clickedAt']);
        }
        elseif (\array_key_exists('clickedAt', $data) && $data['clickedAt'] === null) {
            $object->setClickedAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['deepLinkPath'] = $data->getDeepLinkPath();
        $values = [];
        foreach ($data->getData() as $key => $value) {
            $values[$key] = $value;
        }
        $dataArray['data'] = $values;
        $values_1 = [];
        foreach ($data->getCampaign() as $key_1 => $value_1) {
            $values_1[$key_1] = $value_1;
        }
        $dataArray['campaign'] = $values_1;
        $dataArray['adNetwork'] = $data->getAdNetwork();
        $dataArray['clickedAt'] = $data->getClickedAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SdkLinkResultLink::class => false];
    }
}