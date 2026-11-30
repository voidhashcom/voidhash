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
class CreateAdGroupBodyJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\CreateAdGroupBodyJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\CreateAdGroupBodyJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\CreateAdGroupBodyJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('minRoas', $data) && \is_int($data['minRoas'])) {
            $data['minRoas'] = (float) $data['minRoas'];
        }
        if (\array_key_exists('campaignId', $data)) {
            $object->setCampaignId($data['campaignId']);
        }
        if (\array_key_exists('name', $data)) {
            $object->setName($data['name']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('budget', $data)) {
            $object->setBudget($this->denormalizer->denormalize($data['budget'], \Voidhash\Generated\Core\Model\AdBudgetInput::class, 'json', $context));
        }
        if (\array_key_exists('bidStrategy', $data)) {
            $object->setBidStrategy($data['bidStrategy']);
        }
        if (\array_key_exists('bidAmount', $data) && $data['bidAmount'] !== null) {
            $object->setBidAmount($data['bidAmount']);
        }
        elseif (\array_key_exists('bidAmount', $data) && $data['bidAmount'] === null) {
            $object->setBidAmount(null);
        }
        if (\array_key_exists('minRoas', $data) && $data['minRoas'] !== null) {
            $object->setMinRoas($data['minRoas']);
        }
        elseif (\array_key_exists('minRoas', $data) && $data['minRoas'] === null) {
            $object->setMinRoas(null);
        }
        if (\array_key_exists('optimizationEvent', $data)) {
            $object->setOptimizationEvent($data['optimizationEvent']);
        }
        if (\array_key_exists('conversionLocation', $data)) {
            $object->setConversionLocation($data['conversionLocation']);
        }
        if (\array_key_exists('datasetId', $data) && $data['datasetId'] !== null) {
            $object->setDatasetId($data['datasetId']);
        }
        elseif (\array_key_exists('datasetId', $data) && $data['datasetId'] === null) {
            $object->setDatasetId(null);
        }
        if (\array_key_exists('app', $data)) {
            $object->setApp($this->denormalizer->denormalize($data['app'], \Voidhash\Generated\Core\Model\AdConversionApp::class, 'json', $context));
        }
        if (\array_key_exists('attributionWindow', $data)) {
            $object->setAttributionWindow($this->denormalizer->denormalize($data['attributionWindow'], \Voidhash\Generated\Core\Model\AdAttributionWindow::class, 'json', $context));
        }
        if (\array_key_exists('targeting', $data)) {
            $object->setTargeting($this->denormalizer->denormalize($data['targeting'], \Voidhash\Generated\Core\Model\AdTargeting::class, 'json', $context));
        }
        if (\array_key_exists('placements', $data)) {
            $object->setPlacements($this->denormalizer->denormalize($data['placements'], \Voidhash\Generated\Core\Model\AdPlacements::class, 'json', $context));
        }
        if (\array_key_exists('startsAt', $data) && $data['startsAt'] !== null) {
            $object->setStartsAt($data['startsAt']);
        }
        elseif (\array_key_exists('startsAt', $data) && $data['startsAt'] === null) {
            $object->setStartsAt(null);
        }
        if (\array_key_exists('endsAt', $data) && $data['endsAt'] !== null) {
            $object->setEndsAt($data['endsAt']);
        }
        elseif (\array_key_exists('endsAt', $data) && $data['endsAt'] === null) {
            $object->setEndsAt(null);
        }
        if (\array_key_exists('dsaBeneficiary', $data) && $data['dsaBeneficiary'] !== null) {
            $object->setDsaBeneficiary($data['dsaBeneficiary']);
        }
        elseif (\array_key_exists('dsaBeneficiary', $data) && $data['dsaBeneficiary'] === null) {
            $object->setDsaBeneficiary(null);
        }
        if (\array_key_exists('dsaPayor', $data) && $data['dsaPayor'] !== null) {
            $object->setDsaPayor($data['dsaPayor']);
        }
        elseif (\array_key_exists('dsaPayor', $data) && $data['dsaPayor'] === null) {
            $object->setDsaPayor(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['campaignId'] = $data->getCampaignId();
        $dataArray['name'] = $data->getName();
        if ($data->isInitialized('status') && null !== $data->getStatus()) {
            $dataArray['status'] = $data->getStatus();
        }
        if ($data->isInitialized('budget') && null !== $data->getBudget()) {
            $dataArray['budget'] = $this->normalizer->normalize($data->getBudget(), 'json', $context);
        }
        if ($data->isInitialized('bidStrategy') && null !== $data->getBidStrategy()) {
            $dataArray['bidStrategy'] = $data->getBidStrategy();
        }
        if ($data->isInitialized('bidAmount')) {
            $dataArray['bidAmount'] = $data->getBidAmount();
        }
        if ($data->isInitialized('minRoas')) {
            $dataArray['minRoas'] = $data->getMinRoas();
        }
        $dataArray['optimizationEvent'] = $data->getOptimizationEvent();
        if ($data->isInitialized('conversionLocation') && null !== $data->getConversionLocation()) {
            $dataArray['conversionLocation'] = $data->getConversionLocation();
        }
        if ($data->isInitialized('datasetId')) {
            $dataArray['datasetId'] = $data->getDatasetId();
        }
        if ($data->isInitialized('app') && null !== $data->getApp()) {
            $dataArray['app'] = $this->normalizer->normalize($data->getApp(), 'json', $context);
        }
        if ($data->isInitialized('attributionWindow') && null !== $data->getAttributionWindow()) {
            $dataArray['attributionWindow'] = $this->normalizer->normalize($data->getAttributionWindow(), 'json', $context);
        }
        $dataArray['targeting'] = $this->normalizer->normalize($data->getTargeting(), 'json', $context);
        if ($data->isInitialized('placements') && null !== $data->getPlacements()) {
            $dataArray['placements'] = $this->normalizer->normalize($data->getPlacements(), 'json', $context);
        }
        if ($data->isInitialized('startsAt')) {
            $dataArray['startsAt'] = $data->getStartsAt();
        }
        if ($data->isInitialized('endsAt')) {
            $dataArray['endsAt'] = $data->getEndsAt();
        }
        if ($data->isInitialized('dsaBeneficiary')) {
            $dataArray['dsaBeneficiary'] = $data->getDsaBeneficiary();
        }
        if ($data->isInitialized('dsaPayor')) {
            $dataArray['dsaPayor'] = $data->getDsaPayor();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\CreateAdGroupBodyJsonEncoding::class => false];
    }
}