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
class ApiV1ProjectsProjectIdAttributionLinksPostBodyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksPostBody::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksPostBody::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksPostBody();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('name', $data)) {
            $object->setName($data['name']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->setCode($data['code']);
        }
        elseif (\array_key_exists('code', $data) && $data['code'] === null) {
            $object->setCode(null);
        }
        if (\array_key_exists('deepLinkPath', $data) && $data['deepLinkPath'] !== null) {
            $object->setDeepLinkPath($data['deepLinkPath']);
        }
        elseif (\array_key_exists('deepLinkPath', $data) && $data['deepLinkPath'] === null) {
            $object->setDeepLinkPath(null);
        }
        if (\array_key_exists('iosFallbackUrl', $data) && $data['iosFallbackUrl'] !== null) {
            $object->setIosFallbackUrl($data['iosFallbackUrl']);
        }
        elseif (\array_key_exists('iosFallbackUrl', $data) && $data['iosFallbackUrl'] === null) {
            $object->setIosFallbackUrl(null);
        }
        if (\array_key_exists('androidFallbackUrl', $data) && $data['androidFallbackUrl'] !== null) {
            $object->setAndroidFallbackUrl($data['androidFallbackUrl']);
        }
        elseif (\array_key_exists('androidFallbackUrl', $data) && $data['androidFallbackUrl'] === null) {
            $object->setAndroidFallbackUrl(null);
        }
        if (\array_key_exists('webFallbackUrl', $data) && $data['webFallbackUrl'] !== null) {
            $object->setWebFallbackUrl($data['webFallbackUrl']);
        }
        elseif (\array_key_exists('webFallbackUrl', $data) && $data['webFallbackUrl'] === null) {
            $object->setWebFallbackUrl(null);
        }
        if (\array_key_exists('campaign', $data)) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['campaign'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setCampaign($values);
        }
        if (\array_key_exists('data', $data)) {
            $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['data'] as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $object->setData($values_1);
        }
        if (\array_key_exists('preview', $data)) {
            $object->setPreview($data['preview']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['name'] = $data->getName();
        if ($data->isInitialized('code')) {
            $dataArray['code'] = $data->getCode();
        }
        if ($data->isInitialized('deepLinkPath')) {
            $dataArray['deepLinkPath'] = $data->getDeepLinkPath();
        }
        if ($data->isInitialized('iosFallbackUrl')) {
            $dataArray['iosFallbackUrl'] = $data->getIosFallbackUrl();
        }
        if ($data->isInitialized('androidFallbackUrl')) {
            $dataArray['androidFallbackUrl'] = $data->getAndroidFallbackUrl();
        }
        if ($data->isInitialized('webFallbackUrl')) {
            $dataArray['webFallbackUrl'] = $data->getWebFallbackUrl();
        }
        if ($data->isInitialized('campaign') && null !== $data->getCampaign()) {
            $values = [];
            foreach ($data->getCampaign() as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['campaign'] = $values;
        }
        if ($data->isInitialized('data') && null !== $data->getData()) {
            $values_1 = [];
            foreach ($data->getData() as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $dataArray['data'] = $values_1;
        }
        if ($data->isInitialized('preview') && null !== $data->getPreview()) {
            $dataArray['preview'] = $data->getPreview();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionLinksPostBody::class => false];
    }
}