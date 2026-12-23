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
class ApiV1SdkLinksClaimPostBodyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ApiV1SdkLinksClaimPostBody::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ApiV1SdkLinksClaimPostBody::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ApiV1SdkLinksClaimPostBody();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('installId', $data)) {
            $object->setInstallId($data['installId']);
        }
        if (\array_key_exists('deviceId', $data) && $data['deviceId'] !== null) {
            $object->setDeviceId($data['deviceId']);
        }
        elseif (\array_key_exists('deviceId', $data) && $data['deviceId'] === null) {
            $object->setDeviceId(null);
        }
        if (\array_key_exists('token', $data)) {
            $object->setToken($data['token']);
        }
        if (\array_key_exists('openedAgoMs', $data) && $data['openedAgoMs'] !== null) {
            $object->setOpenedAgoMs($data['openedAgoMs']);
        }
        elseif (\array_key_exists('openedAgoMs', $data) && $data['openedAgoMs'] === null) {
            $object->setOpenedAgoMs(null);
        }
        if (\array_key_exists('idleMs', $data) && $data['idleMs'] !== null) {
            $object->setIdleMs($data['idleMs']);
        }
        elseif (\array_key_exists('idleMs', $data) && $data['idleMs'] === null) {
            $object->setIdleMs(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['installId'] = $data->getInstallId();
        if ($data->isInitialized('deviceId')) {
            $dataArray['deviceId'] = $data->getDeviceId();
        }
        $dataArray['token'] = $data->getToken();
        if ($data->isInitialized('openedAgoMs')) {
            $dataArray['openedAgoMs'] = $data->getOpenedAgoMs();
        }
        if ($data->isInitialized('idleMs')) {
            $dataArray['idleMs'] = $data->getIdleMs();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ApiV1SdkLinksClaimPostBody::class => false];
    }
}