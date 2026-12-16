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
class ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItem();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isTest', $data) && \is_int($data['isTest'])) {
            $data['isTest'] = (bool) $data['isTest'];
        }
        if (\array_key_exists('day', $data)) {
            $object->setDay($data['day']);
        }
        if (\array_key_exists('isTest', $data)) {
            $object->setIsTest($data['isTest']);
        }
        if (\array_key_exists('framework', $data)) {
            $object->setFramework($data['framework']);
        }
        if (\array_key_exists('adNetworkId', $data)) {
            $object->setAdNetworkId($data['adNetworkId']);
        }
        if (\array_key_exists('sourceIdentifier', $data) && $data['sourceIdentifier'] !== null) {
            $object->setSourceIdentifier($data['sourceIdentifier']);
        }
        elseif (\array_key_exists('sourceIdentifier', $data) && $data['sourceIdentifier'] === null) {
            $object->setSourceIdentifier(null);
        }
        if (\array_key_exists('sequenceIndex', $data)) {
            $object->setSequenceIndex($data['sequenceIndex']);
        }
        if (\array_key_exists('conversionType', $data) && $data['conversionType'] !== null) {
            $object->setConversionType($data['conversionType']);
        }
        elseif (\array_key_exists('conversionType', $data) && $data['conversionType'] === null) {
            $object->setConversionType(null);
        }
        if (\array_key_exists('fineValue', $data) && $data['fineValue'] !== null) {
            $object->setFineValue($data['fineValue']);
        }
        elseif (\array_key_exists('fineValue', $data) && $data['fineValue'] === null) {
            $object->setFineValue(null);
        }
        if (\array_key_exists('coarseValue', $data) && $data['coarseValue'] !== null) {
            $object->setCoarseValue($data['coarseValue']);
        }
        elseif (\array_key_exists('coarseValue', $data) && $data['coarseValue'] === null) {
            $object->setCoarseValue(null);
        }
        if (\array_key_exists('meanings', $data)) {
            $values = [];
            foreach ($data['meanings'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItemMeaningsItem::class, 'json', $context);
            }
            $object->setMeanings($values);
        }
        if (\array_key_exists('wins', $data)) {
            $object->setWins($data['wins']);
        }
        if (\array_key_exists('losses', $data)) {
            $object->setLosses($data['losses']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['day'] = $data->getDay();
        $dataArray['isTest'] = $data->getIsTest();
        $dataArray['framework'] = $data->getFramework();
        $dataArray['adNetworkId'] = $data->getAdNetworkId();
        $dataArray['sourceIdentifier'] = $data->getSourceIdentifier();
        $dataArray['sequenceIndex'] = $data->getSequenceIndex();
        $dataArray['conversionType'] = $data->getConversionType();
        $dataArray['fineValue'] = $data->getFineValue();
        $dataArray['coarseValue'] = $data->getCoarseValue();
        $values = [];
        foreach ($data->getMeanings() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['meanings'] = $values;
        $dataArray['wins'] = $data->getWins();
        $dataArray['losses'] = $data->getLosses();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdApplePostbacksReportsPostbacksPostResponse200DataItem::class => false];
    }
}