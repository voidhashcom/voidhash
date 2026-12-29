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
class AdsMeasurementReportPlatformReportedNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdsMeasurementReportPlatformReported::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdsMeasurementReportPlatformReported::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdsMeasurementReportPlatformReported();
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
        if (\array_key_exists('impressions', $data)) {
            $object->setImpressions($data['impressions']);
        }
        if (\array_key_exists('clicks', $data)) {
            $object->setClicks($data['clicks']);
        }
        if (\array_key_exists('linkClicks', $data)) {
            $object->setLinkClicks($data['linkClicks']);
        }
        if (\array_key_exists('actions', $data)) {
            $values = [];
            foreach ($data['actions'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\AdsMeasurementReportPlatformReportedActionsItem::class, 'json', $context);
            }
            $object->setActions($values);
        }
        if (\array_key_exists('results', $data)) {
            $values_1 = [];
            foreach ($data['results'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Voidhash\Generated\Core\Model\AdsMeasurementReportPlatformReportedResultsItem::class, 'json', $context);
            }
            $object->setResults($values_1);
        }
        if (\array_key_exists('attributionSettings', $data)) {
            $values_2 = [];
            foreach ($data['attributionSettings'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setAttributionSettings($values_2);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['dateBasis'] = $data->getDateBasis();
        $dataArray['impressions'] = $data->getImpressions();
        $dataArray['clicks'] = $data->getClicks();
        $dataArray['linkClicks'] = $data->getLinkClicks();
        $values = [];
        foreach ($data->getActions() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['actions'] = $values;
        $values_1 = [];
        foreach ($data->getResults() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['results'] = $values_1;
        $values_2 = [];
        foreach ($data->getAttributionSettings() as $value_2) {
            $values_2[] = $value_2;
        }
        $dataArray['attributionSettings'] = $values_2;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdsMeasurementReportPlatformReported::class => false];
    }
}