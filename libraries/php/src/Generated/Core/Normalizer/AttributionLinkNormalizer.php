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
class AttributionLinkNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AttributionLink::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AttributionLink::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AttributionLink();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isCreatedInApp', $data) && \is_int($data['isCreatedInApp'])) {
            $data['isCreatedInApp'] = (bool) $data['isCreatedInApp'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('name', $data)) {
            $object->setName($data['name']);
        }
        if (\array_key_exists('code', $data)) {
            $object->setCode($data['code']);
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
            $object->setPreview($this->denormalizer->denormalize($data['preview'], \Voidhash\Generated\Core\Model\AttributionLinkPreview::class, 'json', $context));
        }
        if (\array_key_exists('url', $data)) {
            $object->setUrl($data['url']);
        }
        if (\array_key_exists('clickCount', $data)) {
            $object->setClickCount($data['clickCount']);
        }
        if (\array_key_exists('installCount', $data)) {
            $object->setInstallCount($data['installCount']);
        }
        if (\array_key_exists('reengagementCount', $data)) {
            $object->setReengagementCount($data['reengagementCount']);
        }
        if (\array_key_exists('isCreatedInApp', $data)) {
            $object->setIsCreatedInApp($data['isCreatedInApp']);
        }
        if (\array_key_exists('createdByPersonId', $data) && $data['createdByPersonId'] !== null) {
            $object->setCreatedByPersonId($data['createdByPersonId']);
        }
        elseif (\array_key_exists('createdByPersonId', $data) && $data['createdByPersonId'] === null) {
            $object->setCreatedByPersonId(null);
        }
        if (\array_key_exists('archivedAt', $data) && $data['archivedAt'] !== null) {
            $object->setArchivedAt($data['archivedAt']);
        }
        elseif (\array_key_exists('archivedAt', $data) && $data['archivedAt'] === null) {
            $object->setArchivedAt(null);
        }
        if (\array_key_exists('createdAt', $data)) {
            $object->setCreatedAt($data['createdAt']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['name'] = $data->getName();
        $dataArray['code'] = $data->getCode();
        $dataArray['deepLinkPath'] = $data->getDeepLinkPath();
        $dataArray['iosFallbackUrl'] = $data->getIosFallbackUrl();
        $dataArray['androidFallbackUrl'] = $data->getAndroidFallbackUrl();
        $dataArray['webFallbackUrl'] = $data->getWebFallbackUrl();
        $values = [];
        foreach ($data->getCampaign() as $key => $value) {
            $values[$key] = $value;
        }
        $dataArray['campaign'] = $values;
        $values_1 = [];
        foreach ($data->getData() as $key_1 => $value_1) {
            $values_1[$key_1] = $value_1;
        }
        $dataArray['data'] = $values_1;
        $dataArray['preview'] = $this->normalizer->normalize($data->getPreview(), 'json', $context);
        $dataArray['url'] = $data->getUrl();
        $dataArray['clickCount'] = $data->getClickCount();
        $dataArray['installCount'] = $data->getInstallCount();
        $dataArray['reengagementCount'] = $data->getReengagementCount();
        $dataArray['isCreatedInApp'] = $data->getIsCreatedInApp();
        $dataArray['createdByPersonId'] = $data->getCreatedByPersonId();
        $dataArray['archivedAt'] = $data->getArchivedAt();
        $dataArray['createdAt'] = $data->getCreatedAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AttributionLink::class => false];
    }
}