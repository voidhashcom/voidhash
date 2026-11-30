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
class AdManagementSettingsJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdManagementSettingsJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdManagementSettingsJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdManagementSettingsJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isEnabled', $data) && \is_int($data['isEnabled'])) {
            $data['isEnabled'] = (bool) $data['isEnabled'];
        }
        if (\array_key_exists('adAccountId', $data)) {
            $object->setAdAccountId($data['adAccountId']);
        }
        if (\array_key_exists('isEnabled', $data)) {
            $object->setIsEnabled($data['isEnabled']);
        }
        if (\array_key_exists('enabledAt', $data) && $data['enabledAt'] !== null) {
            $object->setEnabledAt($data['enabledAt']);
        }
        elseif (\array_key_exists('enabledAt', $data) && $data['enabledAt'] === null) {
            $object->setEnabledAt(null);
        }
        if (\array_key_exists('currency', $data)) {
            $object->setCurrency($data['currency']);
        }
        if (\array_key_exists('pageId', $data) && $data['pageId'] !== null) {
            $object->setPageId($data['pageId']);
        }
        elseif (\array_key_exists('pageId', $data) && $data['pageId'] === null) {
            $object->setPageId(null);
        }
        if (\array_key_exists('instagramAccountId', $data) && $data['instagramAccountId'] !== null) {
            $object->setInstagramAccountId($data['instagramAccountId']);
        }
        elseif (\array_key_exists('instagramAccountId', $data) && $data['instagramAccountId'] === null) {
            $object->setInstagramAccountId(null);
        }
        if (\array_key_exists('datasetId', $data) && $data['datasetId'] !== null) {
            $object->setDatasetId($data['datasetId']);
        }
        elseif (\array_key_exists('datasetId', $data) && $data['datasetId'] === null) {
            $object->setDatasetId(null);
        }
        if (\array_key_exists('urlParameters', $data)) {
            $object->setUrlParameters($data['urlParameters']);
        }
        if (\array_key_exists('dsaBeneficiary', $data) && $data['dsaBeneficiary'] !== null) {
            $object->setDsaBeneficiary($data['dsaBeneficiary']);
        }
        elseif (\array_key_exists('dsaBeneficiary', $data) && $data['dsaBeneficiary'] === null) {
            $object->setDsaBeneficiary(null);
        }
        if (\array_key_exists('dsaPayor', $data) && $data['dsaPayor'] !== null) {
            $object->setDsaPayor($data['dsaPayor']);
        }
        elseif (\array_key_exists('dsaPayor', $data) && $data['dsaPayor'] === null) {
            $object->setDsaPayor(null);
        }
        if (\array_key_exists('dailyBudgetLimit', $data) && $data['dailyBudgetLimit'] !== null) {
            $object->setDailyBudgetLimit($data['dailyBudgetLimit']);
        }
        elseif (\array_key_exists('dailyBudgetLimit', $data) && $data['dailyBudgetLimit'] === null) {
            $object->setDailyBudgetLimit(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['adAccountId'] = $data->getAdAccountId();
        $dataArray['isEnabled'] = $data->getIsEnabled();
        $dataArray['enabledAt'] = $data->getEnabledAt();
        $dataArray['currency'] = $data->getCurrency();
        $dataArray['pageId'] = $data->getPageId();
        $dataArray['instagramAccountId'] = $data->getInstagramAccountId();
        $dataArray['datasetId'] = $data->getDatasetId();
        $dataArray['urlParameters'] = $data->getUrlParameters();
        $dataArray['dsaBeneficiary'] = $data->getDsaBeneficiary();
        $dataArray['dsaPayor'] = $data->getDsaPayor();
        $dataArray['dailyBudgetLimit'] = $data->getDailyBudgetLimit();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdManagementSettingsJsonEncoding::class => false];
    }
}