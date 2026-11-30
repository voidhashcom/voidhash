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
class AdManagementOptionsJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdManagementOptionsJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdManagementOptionsJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdManagementOptionsJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('currency', $data)) {
            $object->setCurrency($data['currency']);
        }
        if (\array_key_exists('pages', $data)) {
            $values = [];
            foreach ($data['pages'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\AdManagementPage::class, 'json', $context);
            }
            $object->setPages($values);
        }
        if (\array_key_exists('instagramAccounts', $data)) {
            $values_1 = [];
            foreach ($data['instagramAccounts'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Voidhash\Generated\Core\Model\AdManagementInstagramAccount::class, 'json', $context);
            }
            $object->setInstagramAccounts($values_1);
        }
        if (\array_key_exists('datasets', $data)) {
            $values_2 = [];
            foreach ($data['datasets'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Voidhash\Generated\Core\Model\AdManagementDataset::class, 'json', $context);
            }
            $object->setDatasets($values_2);
        }
        if (\array_key_exists('customAudiences', $data)) {
            $values_3 = [];
            foreach ($data['customAudiences'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \Voidhash\Generated\Core\Model\AdManagementAudience::class, 'json', $context);
            }
            $object->setCustomAudiences($values_3);
        }
        if (\array_key_exists('minimumDailyBudget', $data) && $data['minimumDailyBudget'] !== null) {
            $object->setMinimumDailyBudget($data['minimumDailyBudget']);
        }
        elseif (\array_key_exists('minimumDailyBudget', $data) && $data['minimumDailyBudget'] === null) {
            $object->setMinimumDailyBudget(null);
        }
        if (\array_key_exists('platformDsaDefaults', $data)) {
            $object->setPlatformDsaDefaults($this->denormalizer->denormalize($data['platformDsaDefaults'], \Voidhash\Generated\Core\Model\AdManagementOptionsJsonEncodingPlatformDsaDefaults::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['currency'] = $data->getCurrency();
        $values = [];
        foreach ($data->getPages() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['pages'] = $values;
        $values_1 = [];
        foreach ($data->getInstagramAccounts() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['instagramAccounts'] = $values_1;
        $values_2 = [];
        foreach ($data->getDatasets() as $value_2) {
            $values_2[] = $this->normalizer->normalize($value_2, 'json', $context);
        }
        $dataArray['datasets'] = $values_2;
        $values_3 = [];
        foreach ($data->getCustomAudiences() as $value_3) {
            $values_3[] = $this->normalizer->normalize($value_3, 'json', $context);
        }
        $dataArray['customAudiences'] = $values_3;
        $dataArray['minimumDailyBudget'] = $data->getMinimumDailyBudget();
        $dataArray['platformDsaDefaults'] = $this->normalizer->normalize($data->getPlatformDsaDefaults(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdManagementOptionsJsonEncoding::class => false];
    }
}