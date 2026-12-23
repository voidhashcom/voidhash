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
class SdkMeasurementConfigNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SdkMeasurementConfig::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SdkMeasurementConfig::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SdkMeasurementConfig();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('disabledSources', $data)) {
            $values = [];
            foreach ($data['disabledSources'] as $value) {
                $values[] = $value;
            }
            $object->setDisabledSources($values);
        }
        if (\array_key_exists('conversionValues', $data)) {
            $object->setConversionValues($this->denormalizer->denormalize($data['conversionValues'], \Voidhash\Generated\Core\Model\SdkMeasurementConfigConversionValues::class, 'json', $context));
        }
        if (\array_key_exists('linkHosts', $data)) {
            $values_1 = [];
            foreach ($data['linkHosts'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setLinkHosts($values_1);
        }
        if (\array_key_exists('reengagement', $data)) {
            $object->setReengagement($this->denormalizer->denormalize($data['reengagement'], \Voidhash\Generated\Core\Model\ReengagementSettings::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $values = [];
        foreach ($data->getDisabledSources() as $value) {
            $values[] = $value;
        }
        $dataArray['disabledSources'] = $values;
        $dataArray['conversionValues'] = $this->normalizer->normalize($data->getConversionValues(), 'json', $context);
        $values_1 = [];
        foreach ($data->getLinkHosts() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['linkHosts'] = $values_1;
        $dataArray['reengagement'] = $this->normalizer->normalize($data->getReengagement(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SdkMeasurementConfig::class => false];
    }
}