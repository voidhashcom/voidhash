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
class AdsMeasurementReportMeasuredNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdsMeasurementReportMeasured::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdsMeasurementReportMeasured::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdsMeasurementReportMeasured();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('dateBasis', $data)) {
            $object->setDateBasis($data['dateBasis']);
        }
        if (\array_key_exists('attributionWindowDays', $data)) {
            $object->setAttributionWindowDays($data['attributionWindowDays']);
        }
        if (\array_key_exists('matched', $data)) {
            $object->setMatched($this->denormalizer->denormalize($data['matched'], \Voidhash\Generated\Core\Model\AdsMeasuredOutcomes::class, 'json', $context));
        }
        if (\array_key_exists('outside', $data)) {
            $object->setOutside($this->denormalizer->denormalize($data['outside'], \Voidhash\Generated\Core\Model\AdsMeasuredOutcomes1::class, 'json', $context));
        }
        if (\array_key_exists('unknown', $data)) {
            $object->setUnknown($this->denormalizer->denormalize($data['unknown'], \Voidhash\Generated\Core\Model\AdsMeasuredOutcomes2::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['dateBasis'] = $data->getDateBasis();
        $dataArray['attributionWindowDays'] = $data->getAttributionWindowDays();
        $dataArray['matched'] = $this->normalizer->normalize($data->getMatched(), 'json', $context);
        $dataArray['outside'] = $this->normalizer->normalize($data->getOutside(), 'json', $context);
        $dataArray['unknown'] = $this->normalizer->normalize($data->getUnknown(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdsMeasurementReportMeasured::class => false];
    }
}