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
class SymbolFileJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SymbolFileJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SymbolFileJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SymbolFileJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isNameUnique', $data) && \is_int($data['isNameUnique'])) {
            $data['isNameUnique'] = (bool) $data['isNameUnique'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('kind', $data)) {
            $object->setKind($data['kind']);
        }
        if (\array_key_exists('name', $data)) {
            $object->setName($data['name']);
        }
        if (\array_key_exists('imageId', $data) && $data['imageId'] !== null) {
            $object->setImageId($data['imageId']);
        }
        elseif (\array_key_exists('imageId', $data) && $data['imageId'] === null) {
            $object->setImageId(null);
        }
        if (\array_key_exists('appVersion', $data) && $data['appVersion'] !== null) {
            $object->setAppVersion($data['appVersion']);
        }
        elseif (\array_key_exists('appVersion', $data) && $data['appVersion'] === null) {
            $object->setAppVersion(null);
        }
        if (\array_key_exists('appBuild', $data) && $data['appBuild'] !== null) {
            $object->setAppBuild($data['appBuild']);
        }
        elseif (\array_key_exists('appBuild', $data) && $data['appBuild'] === null) {
            $object->setAppBuild(null);
        }
        if (\array_key_exists('platform', $data) && $data['platform'] !== null) {
            $object->setPlatform($data['platform']);
        }
        elseif (\array_key_exists('platform', $data) && $data['platform'] === null) {
            $object->setPlatform(null);
        }
        if (\array_key_exists('updateId', $data) && $data['updateId'] !== null) {
            $object->setUpdateId($data['updateId']);
        }
        elseif (\array_key_exists('updateId', $data) && $data['updateId'] === null) {
            $object->setUpdateId(null);
        }
        if (\array_key_exists('isNameUnique', $data)) {
            $object->setIsNameUnique($data['isNameUnique']);
        }
        if (\array_key_exists('sizeBytes', $data)) {
            $object->setSizeBytes($data['sizeBytes']);
        }
        if (\array_key_exists('createdAt', $data)) {
            $object->setCreatedAt($data['createdAt']);
        }
        if (\array_key_exists('expiresAt', $data)) {
            $object->setExpiresAt($data['expiresAt']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['kind'] = $data->getKind();
        $dataArray['name'] = $data->getName();
        $dataArray['imageId'] = $data->getImageId();
        $dataArray['appVersion'] = $data->getAppVersion();
        $dataArray['appBuild'] = $data->getAppBuild();
        $dataArray['platform'] = $data->getPlatform();
        $dataArray['updateId'] = $data->getUpdateId();
        $dataArray['isNameUnique'] = $data->getIsNameUnique();
        $dataArray['sizeBytes'] = $data->getSizeBytes();
        $dataArray['createdAt'] = $data->getCreatedAt();
        $dataArray['expiresAt'] = $data->getExpiresAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SymbolFileJsonEncoding::class => false];
    }
}