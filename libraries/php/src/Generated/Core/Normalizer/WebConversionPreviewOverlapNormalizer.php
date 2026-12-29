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
class WebConversionPreviewOverlapNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\WebConversionPreviewOverlap::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\WebConversionPreviewOverlap::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\WebConversionPreviewOverlap();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isPurchasesOnlyEnabled', $data) && \is_int($data['isPurchasesOnlyEnabled'])) {
            $data['isPurchasesOnlyEnabled'] = (bool) $data['isPurchasesOnlyEnabled'];
        }
        if (\array_key_exists('isPurchasesOnlyEnabled', $data)) {
            $object->setIsPurchasesOnlyEnabled($data['isPurchasesOnlyEnabled']);
        }
        if (\array_key_exists('purchasesTakenFromPurchasesOnly', $data)) {
            $object->setPurchasesTakenFromPurchasesOnly($data['purchasesTakenFromPurchasesOnly']);
        }
        if (\array_key_exists('conflictingHosts', $data)) {
            $values = [];
            foreach ($data['conflictingHosts'] as $value) {
                $values[] = $value;
            }
            $object->setConflictingHosts($values);
        }
        if (\array_key_exists('appDestinationPlatforms', $data)) {
            $values_1 = [];
            foreach ($data['appDestinationPlatforms'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setAppDestinationPlatforms($values_1);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['isPurchasesOnlyEnabled'] = $data->getIsPurchasesOnlyEnabled();
        $dataArray['purchasesTakenFromPurchasesOnly'] = $data->getPurchasesTakenFromPurchasesOnly();
        $values = [];
        foreach ($data->getConflictingHosts() as $value) {
            $values[] = $value;
        }
        $dataArray['conflictingHosts'] = $values;
        $values_1 = [];
        foreach ($data->getAppDestinationPlatforms() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['appDestinationPlatforms'] = $values_1;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\WebConversionPreviewOverlap::class => false];
    }
}