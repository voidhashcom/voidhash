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
class PaymentCoverageReportNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\PaymentCoverageReport::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\PaymentCoverageReport::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\PaymentCoverageReport();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isTruncated', $data) && \is_int($data['isTruncated'])) {
            $data['isTruncated'] = (bool) $data['isTruncated'];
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
        if (\array_key_exists('start', $data)) {
            $object->setStart($data['start']);
        }
        if (\array_key_exists('end', $data)) {
            $object->setEnd($data['end']);
        }
        if (\array_key_exists('dateBasis', $data)) {
            $object->setDateBasis($data['dateBasis']);
        }
        if (\array_key_exists('isTruncated', $data)) {
            $object->setIsTruncated($data['isTruncated']);
        }
        if (\array_key_exists('totals', $data)) {
            $object->setTotals($this->denormalizer->denormalize($data['totals'], \Voidhash\Generated\Core\Model\PaymentCoverageReportTotals::class, 'json', $context));
        }
        if (\array_key_exists('providers', $data)) {
            $values = [];
            foreach ($data['providers'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\PaymentCoverageReportProvidersItem::class, 'json', $context);
            }
            $object->setProviders($values);
        }
        if (\array_key_exists('issues', $data)) {
            $values_1 = [];
            foreach ($data['issues'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Voidhash\Generated\Core\Model\PaymentCoverageReportIssuesItem::class, 'json', $context);
            }
            $object->setIssues($values_1);
        }
        if (\array_key_exists('samples', $data)) {
            $object->setSamples($this->denormalizer->denormalize($data['samples'], \Voidhash\Generated\Core\Model\PaymentCoverageReportSamples::class, 'json', $context));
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
        $dataArray['start'] = $data->getStart();
        $dataArray['end'] = $data->getEnd();
        $dataArray['dateBasis'] = $data->getDateBasis();
        $dataArray['isTruncated'] = $data->getIsTruncated();
        $dataArray['totals'] = $this->normalizer->normalize($data->getTotals(), 'json', $context);
        $values = [];
        foreach ($data->getProviders() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['providers'] = $values;
        $values_1 = [];
        foreach ($data->getIssues() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['issues'] = $values_1;
        $dataArray['samples'] = $this->normalizer->normalize($data->getSamples(), 'json', $context);
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\PaymentCoverageReport::class => false];
    }
}