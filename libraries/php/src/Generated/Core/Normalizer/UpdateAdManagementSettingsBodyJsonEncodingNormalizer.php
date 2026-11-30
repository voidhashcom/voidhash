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
class UpdateAdManagementSettingsBodyJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\UpdateAdManagementSettingsBodyJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\UpdateAdManagementSettingsBodyJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\UpdateAdManagementSettingsBodyJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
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
        if (\array_key_exists('urlParameters', $data) && $data['urlParameters'] !== null) {
            $object->setUrlParameters($data['urlParameters']);
        }
        elseif (\array_key_exists('urlParameters', $data) && $data['urlParameters'] === null) {
            $object->setUrlParameters(null);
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
        if ($data->isInitialized('pageId')) {
            $dataArray['pageId'] = $data->getPageId();
        }
        if ($data->isInitialized('instagramAccountId')) {
            $dataArray['instagramAccountId'] = $data->getInstagramAccountId();
        }
        if ($data->isInitialized('datasetId')) {
            $dataArray['datasetId'] = $data->getDatasetId();
        }
        if ($data->isInitialized('urlParameters')) {
            $dataArray['urlParameters'] = $data->getUrlParameters();
        }
        if ($data->isInitialized('dsaBeneficiary')) {
            $dataArray['dsaBeneficiary'] = $data->getDsaBeneficiary();
        }
        if ($data->isInitialized('dsaPayor')) {
            $dataArray['dsaPayor'] = $data->getDsaPayor();
        }
        if ($data->isInitialized('dailyBudgetLimit')) {
            $dataArray['dailyBudgetLimit'] = $data->getDailyBudgetLimit();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\UpdateAdManagementSettingsBodyJsonEncoding::class => false];
    }
}