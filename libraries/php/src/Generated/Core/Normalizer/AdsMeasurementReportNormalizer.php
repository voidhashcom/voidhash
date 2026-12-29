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
class AdsMeasurementReportNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdsMeasurementReport::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdsMeasurementReport::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdsMeasurementReport();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('returnOnAdSpend', $data) && \is_int($data['returnOnAdSpend'])) {
            $data['returnOnAdSpend'] = (float) $data['returnOnAdSpend'];
        }
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('from', $data)) {
            $object->setFrom($data['from']);
        }
        if (\array_key_exists('to', $data)) {
            $object->setTo($data['to']);
        }
        if (\array_key_exists('timezone', $data)) {
            $object->setTimezone($data['timezone']);
        }
        if (\array_key_exists('currency', $data)) {
            $object->setCurrency($data['currency']);
        }
        if (\array_key_exists('scope', $data)) {
            $object->setScope($this->denormalizer->denormalize($data['scope'], \Voidhash\Generated\Core\Model\AdsMeasurementReportScope::class, 'json', $context));
        }
        if (\array_key_exists('spend', $data)) {
            $object->setSpend($this->denormalizer->denormalize($data['spend'], \Voidhash\Generated\Core\Model\AdsMeasurementReportSpend::class, 'json', $context));
        }
        if (\array_key_exists('platformReported', $data)) {
            $object->setPlatformReported($this->denormalizer->denormalize($data['platformReported'], \Voidhash\Generated\Core\Model\AdsMeasurementReportPlatformReported::class, 'json', $context));
        }
        if (\array_key_exists('measured', $data)) {
            $object->setMeasured($this->denormalizer->denormalize($data['measured'], \Voidhash\Generated\Core\Model\AdsMeasurementReportMeasured::class, 'json', $context));
        }
        if (\array_key_exists('matches', $data)) {
            $object->setMatches($this->denormalizer->denormalize($data['matches'], \Voidhash\Generated\Core\Model\AdsMeasurementReportMatches::class, 'json', $context));
        }
        if (\array_key_exists('modeled', $data)) {
            $object->setModeled($this->denormalizer->denormalize($data['modeled'], \Voidhash\Generated\Core\Model\AdsMeasurementReportModeled::class, 'json', $context));
        }
        if (\array_key_exists('returnOnAdSpend', $data) && $data['returnOnAdSpend'] !== null) {
            $object->setReturnOnAdSpend($data['returnOnAdSpend']);
        }
        elseif (\array_key_exists('returnOnAdSpend', $data) && $data['returnOnAdSpend'] === null) {
            $object->setReturnOnAdSpend(null);
        }
        if (\array_key_exists('campaigns', $data)) {
            $values = [];
            foreach ($data['campaigns'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\AdsMeasurementReportCampaignsItem::class, 'json', $context);
            }
            $object->setCampaigns($values);
        }
        if (\array_key_exists('properties', $data)) {
            $values_1 = [];
            foreach ($data['properties'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Voidhash\Generated\Core\Model\AdsMeasurementReportPropertiesItem::class, 'json', $context);
            }
            $object->setProperties($values_1);
        }
        if (\array_key_exists('gaps', $data)) {
            $values_2 = [];
            foreach ($data['gaps'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Voidhash\Generated\Core\Model\AdsMeasurementReportGapsItem::class, 'json', $context);
            }
            $object->setGaps($values_2);
        }
        if (\array_key_exists('warnings', $data)) {
            $values_3 = [];
            foreach ($data['warnings'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \Voidhash\Generated\Core\Model\AdsMeasurementReportWarningsItem::class, 'json', $context);
            }
            $object->setWarnings($values_3);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['from'] = $data->getFrom();
        $dataArray['to'] = $data->getTo();
        $dataArray['timezone'] = $data->getTimezone();
        $dataArray['currency'] = $data->getCurrency();
        $dataArray['scope'] = $this->normalizer->normalize($data->getScope(), 'json', $context);
        $dataArray['spend'] = $this->normalizer->normalize($data->getSpend(), 'json', $context);
        $dataArray['platformReported'] = $this->normalizer->normalize($data->getPlatformReported(), 'json', $context);
        $dataArray['measured'] = $this->normalizer->normalize($data->getMeasured(), 'json', $context);
        $dataArray['matches'] = $this->normalizer->normalize($data->getMatches(), 'json', $context);
        $dataArray['modeled'] = $this->normalizer->normalize($data->getModeled(), 'json', $context);
        $dataArray['returnOnAdSpend'] = $data->getReturnOnAdSpend();
        $values = [];
        foreach ($data->getCampaigns() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['campaigns'] = $values;
        $values_1 = [];
        foreach ($data->getProperties() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['properties'] = $values_1;
        $values_2 = [];
        foreach ($data->getGaps() as $value_2) {
            $values_2[] = $this->normalizer->normalize($value_2, 'json', $context);
        }
        $dataArray['gaps'] = $values_2;
        $values_3 = [];
        foreach ($data->getWarnings() as $value_3) {
            $values_3[] = $this->normalizer->normalize($value_3, 'json', $context);
        }
        $dataArray['warnings'] = $values_3;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdsMeasurementReport::class => false];
    }
}