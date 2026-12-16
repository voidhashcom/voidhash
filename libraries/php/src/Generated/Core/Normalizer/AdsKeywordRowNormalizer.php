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
class AdsKeywordRowNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdsKeywordRow::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdsKeywordRow::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdsKeywordRow();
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
        if (\array_key_exists('campaignId', $data)) {
            $object->setCampaignId($data['campaignId']);
        }
        if (\array_key_exists('adGroupId', $data)) {
            $object->setAdGroupId($data['adGroupId']);
        }
        if (\array_key_exists('text', $data)) {
            $object->setText($data['text']);
        }
        if (\array_key_exists('matchType', $data)) {
            $object->setMatchType($data['matchType']);
        }
        if (\array_key_exists('reported', $data)) {
            $object->setReported($this->denormalizer->denormalize($data['reported'], \Voidhash\Generated\Core\Model\AdsKeywordRowReported::class, 'json', $context));
        }
        if (\array_key_exists('measured', $data) && $data['measured'] !== null) {
            $object->setMeasured($this->denormalizer->denormalize($data['measured'], \Voidhash\Generated\Core\Model\AdsKeywordRowMeasured::class, 'json', $context));
        }
        elseif (\array_key_exists('measured', $data) && $data['measured'] === null) {
            $object->setMeasured(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['campaignId'] = $data->getCampaignId();
        $dataArray['adGroupId'] = $data->getAdGroupId();
        $dataArray['text'] = $data->getText();
        $dataArray['matchType'] = $data->getMatchType();
        $dataArray['reported'] = $this->normalizer->normalize($data->getReported(), 'json', $context);
        $dataArray['measured'] = $this->normalizer->normalize($data->getMeasured(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdsKeywordRow::class => false];
    }
}