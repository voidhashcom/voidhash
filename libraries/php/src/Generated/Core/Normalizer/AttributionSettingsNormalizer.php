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
class AttributionSettingsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AttributionSettings::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AttributionSettings::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AttributionSettings();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isUninstallEstimateEnabled', $data) && \is_int($data['isUninstallEstimateEnabled'])) {
            $data['isUninstallEstimateEnabled'] = (bool) $data['isUninstallEstimateEnabled'];
        }
        if (\array_key_exists('isUninstallEstimateEnabled', $data)) {
            $object->setIsUninstallEstimateEnabled($data['isUninstallEstimateEnabled']);
        }
        if (\array_key_exists('iosTeamId', $data) && $data['iosTeamId'] !== null) {
            $object->setIosTeamId($data['iosTeamId']);
        }
        elseif (\array_key_exists('iosTeamId', $data) && $data['iosTeamId'] === null) {
            $object->setIosTeamId(null);
        }
        if (\array_key_exists('androidCertFingerprints', $data)) {
            $values = [];
            foreach ($data['androidCertFingerprints'] as $value) {
                $values[] = $value;
            }
            $object->setAndroidCertFingerprints($values);
        }
        if (\array_key_exists('appLinkWebUrl', $data) && $data['appLinkWebUrl'] !== null) {
            $object->setAppLinkWebUrl($data['appLinkWebUrl']);
        }
        elseif (\array_key_exists('appLinkWebUrl', $data) && $data['appLinkWebUrl'] === null) {
            $object->setAppLinkWebUrl(null);
        }
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('disabledSources', $data)) {
            $values_1 = [];
            foreach ($data['disabledSources'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setDisabledSources($values_1);
        }
        if (\array_key_exists('conversionValues', $data)) {
            $object->setConversionValues($this->denormalizer->denormalize($data['conversionValues'], \Voidhash\Generated\Core\Model\AttributionSettingsConversionValues::class, 'json', $context));
        }
        if (\array_key_exists('reengagement', $data)) {
            $object->setReengagement($this->denormalizer->denormalize($data['reengagement'], \Voidhash\Generated\Core\Model\ReengagementSettings::class, 'json', $context));
        }
        if (\array_key_exists('linkHosts', $data)) {
            $values_2 = [];
            foreach ($data['linkHosts'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setLinkHosts($values_2);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['isUninstallEstimateEnabled'] = $data->getIsUninstallEstimateEnabled();
        $dataArray['iosTeamId'] = $data->getIosTeamId();
        $values = [];
        foreach ($data->getAndroidCertFingerprints() as $value) {
            $values[] = $value;
        }
        $dataArray['androidCertFingerprints'] = $values;
        $dataArray['appLinkWebUrl'] = $data->getAppLinkWebUrl();
        $dataArray['projectId'] = $data->getProjectId();
        $values_1 = [];
        foreach ($data->getDisabledSources() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['disabledSources'] = $values_1;
        $dataArray['conversionValues'] = $this->normalizer->normalize($data->getConversionValues(), 'json', $context);
        $dataArray['reengagement'] = $this->normalizer->normalize($data->getReengagement(), 'json', $context);
        $values_2 = [];
        foreach ($data->getLinkHosts() as $value_2) {
            $values_2[] = $value_2;
        }
        $dataArray['linkHosts'] = $values_2;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AttributionSettings::class => false];
    }
}