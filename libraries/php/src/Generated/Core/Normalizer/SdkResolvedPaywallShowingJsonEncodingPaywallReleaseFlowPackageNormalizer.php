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
class SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('shouldEndFlowOnPurchase', $data) && \is_int($data['shouldEndFlowOnPurchase'])) {
            $data['shouldEndFlowOnPurchase'] = (bool) $data['shouldEndFlowOnPurchase'];
        }
        if (\array_key_exists('abiVersion', $data)) {
            $object->setAbiVersion($data['abiVersion']);
        }
        if (\array_key_exists('kind', $data)) {
            $object->setKind($data['kind']);
        }
        if (\array_key_exists('productIds', $data)) {
            $values = [];
            foreach ($data['productIds'] as $value) {
                $values[] = $value;
            }
            $object->setProductIds($values);
        }
        if (\array_key_exists('shouldEndFlowOnPurchase', $data)) {
            $object->setShouldEndFlowOnPurchase($data['shouldEndFlowOnPurchase']);
        }
        if (\array_key_exists('screensWithoutExit', $data) && $data['screensWithoutExit'] !== null) {
            $values_1 = [];
            foreach ($data['screensWithoutExit'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setScreensWithoutExit($values_1);
        }
        elseif (\array_key_exists('screensWithoutExit', $data) && $data['screensWithoutExit'] === null) {
            $object->setScreensWithoutExit(null);
        }
        if (\array_key_exists('sha256', $data)) {
            $object->setSha256($data['sha256']);
        }
        if (\array_key_exists('url', $data)) {
            $object->setUrl($data['url']);
        }
        if (\array_key_exists('runtime', $data) && $data['runtime'] !== null) {
            $object->setRuntime($this->denormalizer->denormalize($data['runtime'], \Voidhash\Generated\Core\Model\SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackageRuntime::class, 'json', $context));
        }
        elseif (\array_key_exists('runtime', $data) && $data['runtime'] === null) {
            $object->setRuntime(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['abiVersion'] = $data->getAbiVersion();
        $dataArray['kind'] = $data->getKind();
        $values = [];
        foreach ($data->getProductIds() as $value) {
            $values[] = $value;
        }
        $dataArray['productIds'] = $values;
        $dataArray['shouldEndFlowOnPurchase'] = $data->getShouldEndFlowOnPurchase();
        if ($data->isInitialized('screensWithoutExit')) {
            $values_1 = [];
            foreach ($data->getScreensWithoutExit() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['screensWithoutExit'] = $values_1;
        }
        $dataArray['sha256'] = $data->getSha256();
        $dataArray['url'] = $data->getUrl();
        $dataArray['runtime'] = $this->normalizer->normalize($data->getRuntime(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackage::class => false];
    }
}