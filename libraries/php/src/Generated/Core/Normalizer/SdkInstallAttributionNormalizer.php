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
class SdkInstallAttributionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SdkInstallAttribution::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SdkInstallAttribution::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SdkInstallAttribution();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isReinstall', $data) && \is_int($data['isReinstall'])) {
            $data['isReinstall'] = (bool) $data['isReinstall'];
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->setSource($data['source']);
        }
        elseif (\array_key_exists('source', $data) && $data['source'] === null) {
            $object->setSource(null);
        }
        if (\array_key_exists('adNetwork', $data) && $data['adNetwork'] !== null) {
            $object->setAdNetwork($data['adNetwork']);
        }
        elseif (\array_key_exists('adNetwork', $data) && $data['adNetwork'] === null) {
            $object->setAdNetwork(null);
        }
        if (\array_key_exists('campaignId', $data) && $data['campaignId'] !== null) {
            $object->setCampaignId($data['campaignId']);
        }
        elseif (\array_key_exists('campaignId', $data) && $data['campaignId'] === null) {
            $object->setCampaignId(null);
        }
        if (\array_key_exists('adsetId', $data) && $data['adsetId'] !== null) {
            $object->setAdsetId($data['adsetId']);
        }
        elseif (\array_key_exists('adsetId', $data) && $data['adsetId'] === null) {
            $object->setAdsetId(null);
        }
        if (\array_key_exists('adId', $data) && $data['adId'] !== null) {
            $object->setAdId($data['adId']);
        }
        elseif (\array_key_exists('adId', $data) && $data['adId'] === null) {
            $object->setAdId(null);
        }
        if (\array_key_exists('campaignName', $data) && $data['campaignName'] !== null) {
            $object->setCampaignName($data['campaignName']);
        }
        elseif (\array_key_exists('campaignName', $data) && $data['campaignName'] === null) {
            $object->setCampaignName(null);
        }
        if (\array_key_exists('adsetName', $data) && $data['adsetName'] !== null) {
            $object->setAdsetName($data['adsetName']);
        }
        elseif (\array_key_exists('adsetName', $data) && $data['adsetName'] === null) {
            $object->setAdsetName(null);
        }
        if (\array_key_exists('adName', $data) && $data['adName'] !== null) {
            $object->setAdName($data['adName']);
        }
        elseif (\array_key_exists('adName', $data) && $data['adName'] === null) {
            $object->setAdName(null);
        }
        if (\array_key_exists('kind', $data) && $data['kind'] !== null) {
            $object->setKind($data['kind']);
        }
        elseif (\array_key_exists('kind', $data) && $data['kind'] === null) {
            $object->setKind(null);
        }
        if (\array_key_exists('touchedAt', $data) && $data['touchedAt'] !== null) {
            $object->setTouchedAt($data['touchedAt']);
        }
        elseif (\array_key_exists('touchedAt', $data) && $data['touchedAt'] === null) {
            $object->setTouchedAt(null);
        }
        if (\array_key_exists('isReinstall', $data) && $data['isReinstall'] !== null) {
            $object->setIsReinstall($data['isReinstall']);
        }
        elseif (\array_key_exists('isReinstall', $data) && $data['isReinstall'] === null) {
            $object->setIsReinstall(null);
        }
        if (\array_key_exists('deepLinkPath', $data) && $data['deepLinkPath'] !== null) {
            $object->setDeepLinkPath($data['deepLinkPath']);
        }
        elseif (\array_key_exists('deepLinkPath', $data) && $data['deepLinkPath'] === null) {
            $object->setDeepLinkPath(null);
        }
        if (\array_key_exists('data', $data)) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['data'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setData($values);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['status'] = $data->getStatus();
        $dataArray['source'] = $data->getSource();
        $dataArray['adNetwork'] = $data->getAdNetwork();
        $dataArray['campaignId'] = $data->getCampaignId();
        $dataArray['adsetId'] = $data->getAdsetId();
        $dataArray['adId'] = $data->getAdId();
        $dataArray['campaignName'] = $data->getCampaignName();
        $dataArray['adsetName'] = $data->getAdsetName();
        $dataArray['adName'] = $data->getAdName();
        $dataArray['kind'] = $data->getKind();
        $dataArray['touchedAt'] = $data->getTouchedAt();
        $dataArray['isReinstall'] = $data->getIsReinstall();
        $dataArray['deepLinkPath'] = $data->getDeepLinkPath();
        $values = [];
        foreach ($data->getData() as $key => $value) {
            $values[$key] = $value;
        }
        $dataArray['data'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SdkInstallAttribution::class => false];
    }
}