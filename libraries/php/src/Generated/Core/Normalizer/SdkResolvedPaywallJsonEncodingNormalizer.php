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
class SdkResolvedPaywallJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('location', $data)) {
            $object->setLocation($this->denormalizer->denormalize($data['location'], \Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncodingLocation::class, 'json', $context));
        }
        if (\array_key_exists('showing', $data)) {
            $object->setShowing($this->denormalizer->denormalize($data['showing'], \Voidhash\Generated\Core\Model\SdkResolvedPaywallShowingJsonEncoding::class, 'json', $context));
        }
        if (\array_key_exists('proof', $data) && $data['proof'] !== null) {
            $object->setProof($this->denormalizer->denormalize($data['proof'], \Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncodingProof::class, 'json', $context));
        }
        elseif (\array_key_exists('proof', $data) && $data['proof'] === null) {
            $object->setProof(null);
        }
        if (\array_key_exists('withdrawnPackages', $data) && $data['withdrawnPackages'] !== null) {
            $values = [];
            foreach ($data['withdrawnPackages'] as $value) {
                $values[] = $value;
            }
            $object->setWithdrawnPackages($values);
        }
        elseif (\array_key_exists('withdrawnPackages', $data) && $data['withdrawnPackages'] === null) {
            $object->setWithdrawnPackages(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['location'] = $this->normalizer->normalize($data->getLocation(), 'json', $context);
        $dataArray['showing'] = $this->normalizer->normalize($data->getShowing(), 'json', $context);
        if ($data->isInitialized('proof')) {
            $dataArray['proof'] = $this->normalizer->normalize($data->getProof(), 'json', $context);
        }
        if ($data->isInitialized('withdrawnPackages')) {
            $values = [];
            foreach ($data->getWithdrawnPackages() as $value) {
                $values[] = $value;
            }
            $dataArray['withdrawnPackages'] = $values;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncoding::class => false];
    }
}