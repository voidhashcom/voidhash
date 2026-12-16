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
class SdkResolvePaywallBodyJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SdkResolvePaywallBodyJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SdkResolvePaywallBodyJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SdkResolvePaywallBodyJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('reportsExposure', $data) && \is_int($data['reportsExposure'])) {
            $data['reportsExposure'] = (bool) $data['reportsExposure'];
        }
        if (\array_key_exists('locationSlug', $data)) {
            $object->setLocationSlug($data['locationSlug']);
        }
        if (\array_key_exists('interfaceRevision', $data) && $data['interfaceRevision'] !== null) {
            $object->setInterfaceRevision($data['interfaceRevision']);
        }
        elseif (\array_key_exists('interfaceRevision', $data) && $data['interfaceRevision'] === null) {
            $object->setInterfaceRevision(null);
        }
        if (\array_key_exists('reportsExposure', $data) && $data['reportsExposure'] !== null) {
            $object->setReportsExposure($data['reportsExposure']);
        }
        elseif (\array_key_exists('reportsExposure', $data) && $data['reportsExposure'] === null) {
            $object->setReportsExposure(null);
        }
        if (\array_key_exists('attribution', $data)) {
            $object->setAttribution($this->denormalizer->denormalize($data['attribution'], \Voidhash\Generated\Core\Model\SdkAttributionInput::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['locationSlug'] = $data->getLocationSlug();
        if ($data->isInitialized('interfaceRevision')) {
            $dataArray['interfaceRevision'] = $data->getInterfaceRevision();
        }
        if ($data->isInitialized('reportsExposure')) {
            $dataArray['reportsExposure'] = $data->getReportsExposure();
        }
        if ($data->isInitialized('attribution') && null !== $data->getAttribution()) {
            $dataArray['attribution'] = $this->normalizer->normalize($data->getAttribution(), 'json', $context);
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SdkResolvePaywallBodyJsonEncoding::class => false];
    }
}