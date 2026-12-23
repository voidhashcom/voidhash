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
class NewSymbolFileJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\NewSymbolFileJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\NewSymbolFileJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\NewSymbolFileJsonEncoding();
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
        if (\array_key_exists('kind', $data)) {
            $object->setKind($data['kind']);
        }
        if (\array_key_exists('name', $data)) {
            $object->setName($data['name']);
        }
        if (\array_key_exists('contentHash', $data)) {
            $object->setContentHash($data['contentHash']);
        }
        if (\array_key_exists('sizeBytes', $data)) {
            $object->setSizeBytes($data['sizeBytes']);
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
        if (\array_key_exists('isNameUnique', $data) && $data['isNameUnique'] !== null) {
            $object->setIsNameUnique($data['isNameUnique']);
        }
        elseif (\array_key_exists('isNameUnique', $data) && $data['isNameUnique'] === null) {
            $object->setIsNameUnique(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['kind'] = $data->getKind();
        $dataArray['name'] = $data->getName();
        $dataArray['contentHash'] = $data->getContentHash();
        $dataArray['sizeBytes'] = $data->getSizeBytes();
        if ($data->isInitialized('imageId')) {
            $dataArray['imageId'] = $data->getImageId();
        }
        if ($data->isInitialized('appVersion')) {
            $dataArray['appVersion'] = $data->getAppVersion();
        }
        if ($data->isInitialized('appBuild')) {
            $dataArray['appBuild'] = $data->getAppBuild();
        }
        if ($data->isInitialized('platform')) {
            $dataArray['platform'] = $data->getPlatform();
        }
        if ($data->isInitialized('updateId')) {
            $dataArray['updateId'] = $data->getUpdateId();
        }
        if ($data->isInitialized('isNameUnique')) {
            $dataArray['isNameUnique'] = $data->getIsNameUnique();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\NewSymbolFileJsonEncoding::class => false];
    }
}