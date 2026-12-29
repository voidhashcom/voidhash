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
class AdsMeasurementReportMatchesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdsMeasurementReportMatches::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdsMeasurementReportMatches::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdsMeasurementReportMatches();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('network', $data)) {
            $object->setNetwork($this->denormalizer->denormalize($data['network'], \Voidhash\Generated\Core\Model\AdsMeasuredOutcomes3::class, 'json', $context));
        }
        if (\array_key_exists('campaign', $data)) {
            $object->setCampaign($this->denormalizer->denormalize($data['campaign'], \Voidhash\Generated\Core\Model\AdsMeasuredOutcomes4::class, 'json', $context));
        }
        if (\array_key_exists('adSet', $data)) {
            $object->setAdSet($this->denormalizer->denormalize($data['adSet'], \Voidhash\Generated\Core\Model\AdsMeasuredOutcomes5::class, 'json', $context));
        }
        if (\array_key_exists('ad', $data)) {
            $object->setAd($this->denormalizer->denormalize($data['ad'], \Voidhash\Generated\Core\Model\AdsMeasuredOutcomes6::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['network'] = $this->normalizer->normalize($data->getNetwork(), 'json', $context);
        $dataArray['campaign'] = $this->normalizer->normalize($data->getCampaign(), 'json', $context);
        $dataArray['adSet'] = $this->normalizer->normalize($data->getAdSet(), 'json', $context);
        $dataArray['ad'] = $this->normalizer->normalize($data->getAd(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdsMeasurementReportMatches::class => false];
    }
}