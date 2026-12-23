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
class ExperimentResultsJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ExperimentResultsJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ExperimentResultsJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ExperimentResultsJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('experimentId', $data)) {
            $object->setExperimentId($data['experimentId']);
        }
        if (\array_key_exists('primaryMetricEventName', $data)) {
            $object->setPrimaryMetricEventName($data['primaryMetricEventName']);
        }
        if (\array_key_exists('variants', $data)) {
            $values = [];
            foreach ($data['variants'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\ExperimentVariantResultJsonEncoding::class, 'json', $context);
            }
            $object->setVariants($values);
        }
        if (\array_key_exists('exposuresLeftOut', $data)) {
            $object->setExposuresLeftOut($data['exposuresLeftOut']);
        }
        if (\array_key_exists('exposuresAtFetch', $data) && $data['exposuresAtFetch'] !== null) {
            $object->setExposuresAtFetch($data['exposuresAtFetch']);
        }
        elseif (\array_key_exists('exposuresAtFetch', $data) && $data['exposuresAtFetch'] === null) {
            $object->setExposuresAtFetch(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['experimentId'] = $data->getExperimentId();
        $dataArray['primaryMetricEventName'] = $data->getPrimaryMetricEventName();
        $values = [];
        foreach ($data->getVariants() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['variants'] = $values;
        $dataArray['exposuresLeftOut'] = $data->getExposuresLeftOut();
        $dataArray['exposuresAtFetch'] = $data->getExposuresAtFetch();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ExperimentResultsJsonEncoding::class => false];
    }
}