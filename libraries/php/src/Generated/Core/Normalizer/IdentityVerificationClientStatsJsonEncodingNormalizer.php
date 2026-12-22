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
class IdentityVerificationClientStatsJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\IdentityVerificationClientStatsJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\IdentityVerificationClientStatsJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\IdentityVerificationClientStatsJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('platform', $data)) {
            $object->setPlatform($data['platform']);
        }
        if (\array_key_exists('appVersion', $data)) {
            $object->setAppVersion($data['appVersion']);
        }
        if (\array_key_exists('sdk', $data)) {
            $object->setSdk($data['sdk']);
        }
        if (\array_key_exists('sdkVersion', $data)) {
            $object->setSdkVersion($data['sdkVersion']);
        }
        if (\array_key_exists('signed', $data)) {
            $object->setSigned($data['signed']);
        }
        if (\array_key_exists('unsigned', $data)) {
            $object->setUnsigned($data['unsigned']);
        }
        if (\array_key_exists('invalid', $data)) {
            $object->setInvalid($data['invalid']);
        }
        if (\array_key_exists('lastInvalidReason', $data) && $data['lastInvalidReason'] !== null) {
            $object->setLastInvalidReason($data['lastInvalidReason']);
        }
        elseif (\array_key_exists('lastInvalidReason', $data) && $data['lastInvalidReason'] === null) {
            $object->setLastInvalidReason(null);
        }
        if (\array_key_exists('lastUnverifiedAt', $data) && $data['lastUnverifiedAt'] !== null) {
            $object->setLastUnverifiedAt($data['lastUnverifiedAt']);
        }
        elseif (\array_key_exists('lastUnverifiedAt', $data) && $data['lastUnverifiedAt'] === null) {
            $object->setLastUnverifiedAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['platform'] = $data->getPlatform();
        $dataArray['appVersion'] = $data->getAppVersion();
        $dataArray['sdk'] = $data->getSdk();
        $dataArray['sdkVersion'] = $data->getSdkVersion();
        $dataArray['signed'] = $data->getSigned();
        $dataArray['unsigned'] = $data->getUnsigned();
        $dataArray['invalid'] = $data->getInvalid();
        $dataArray['lastInvalidReason'] = $data->getLastInvalidReason();
        $dataArray['lastUnverifiedAt'] = $data->getLastUnverifiedAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\IdentityVerificationClientStatsJsonEncoding::class => false];
    }
}