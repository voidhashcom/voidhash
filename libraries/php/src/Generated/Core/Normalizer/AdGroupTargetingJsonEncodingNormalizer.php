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
class AdGroupTargetingJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdGroupTargetingJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdGroupTargetingJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdGroupTargetingJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('adGroupId', $data)) {
            $object->setAdGroupId($data['adGroupId']);
        }
        if (\array_key_exists('targeting', $data)) {
            $object->setTargeting($this->denormalizer->denormalize($data['targeting'], \Voidhash\Generated\Core\Model\AdTargeting::class, 'json', $context));
        }
        if (\array_key_exists('placements', $data)) {
            $object->setPlacements($this->denormalizer->denormalize($data['placements'], \Voidhash\Generated\Core\Model\AdPlacements::class, 'json', $context));
        }
        if (\array_key_exists('unsupportedSettings', $data)) {
            $values = [];
            foreach ($data['unsupportedSettings'] as $value) {
                $values[] = $value;
            }
            $object->setUnsupportedSettings($values);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['adGroupId'] = $data->getAdGroupId();
        $dataArray['targeting'] = $this->normalizer->normalize($data->getTargeting(), 'json', $context);
        $dataArray['placements'] = $this->normalizer->normalize($data->getPlacements(), 'json', $context);
        $values = [];
        foreach ($data->getUnsupportedSettings() as $value) {
            $values[] = $value;
        }
        $dataArray['unsupportedSettings'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdGroupTargetingJsonEncoding::class => false];
    }
}