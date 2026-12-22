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
class RefundPolicyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\RefundPolicy::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\RefundPolicy::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\RefundPolicy();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('preference', $data)) {
            $object->setPreference($data['preference']);
        }
        if (\array_key_exists('productIds', $data) && $data['productIds'] !== null) {
            $values = [];
            foreach ($data['productIds'] as $value) {
                $values[] = $value;
            }
            $object->setProductIds($values);
        }
        elseif (\array_key_exists('productIds', $data) && $data['productIds'] === null) {
            $object->setProductIds(null);
        }
        if (\array_key_exists('daysSincePurchase', $data)) {
            $object->setDaysSincePurchase($this->denormalizer->denormalize($data['daysSincePurchase'], \Voidhash\Generated\Core\Model\RefundPolicyRange::class, 'json', $context));
        }
        if (\array_key_exists('earlierRequests', $data)) {
            $object->setEarlierRequests($this->denormalizer->denormalize($data['earlierRequests'], \Voidhash\Generated\Core\Model\RefundPolicyRange::class, 'json', $context));
        }
        if (\array_key_exists('earlierRefunds', $data)) {
            $object->setEarlierRefunds($this->denormalizer->denormalize($data['earlierRefunds'], \Voidhash\Generated\Core\Model\RefundPolicyRange::class, 'json', $context));
        }
        if (\array_key_exists('minDaysUsed', $data) && $data['minDaysUsed'] !== null) {
            $object->setMinDaysUsed($data['minDaysUsed']);
        }
        elseif (\array_key_exists('minDaysUsed', $data) && $data['minDaysUsed'] === null) {
            $object->setMinDaysUsed(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['preference'] = $data->getPreference();
        if ($data->isInitialized('productIds')) {
            $values = [];
            foreach ($data->getProductIds() as $value) {
                $values[] = $value;
            }
            $dataArray['productIds'] = $values;
        }
        if ($data->isInitialized('daysSincePurchase') && null !== $data->getDaysSincePurchase()) {
            $dataArray['daysSincePurchase'] = $this->normalizer->normalize($data->getDaysSincePurchase(), 'json', $context);
        }
        if ($data->isInitialized('earlierRequests') && null !== $data->getEarlierRequests()) {
            $dataArray['earlierRequests'] = $this->normalizer->normalize($data->getEarlierRequests(), 'json', $context);
        }
        if ($data->isInitialized('earlierRefunds') && null !== $data->getEarlierRefunds()) {
            $dataArray['earlierRefunds'] = $this->normalizer->normalize($data->getEarlierRefunds(), 'json', $context);
        }
        if ($data->isInitialized('minDaysUsed')) {
            $dataArray['minDaysUsed'] = $data->getMinDaysUsed();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\RefundPolicy::class => false];
    }
}