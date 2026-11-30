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
class UpdateAdGroupBodyJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\UpdateAdGroupBodyJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\UpdateAdGroupBodyJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\UpdateAdGroupBodyJsonEncoding();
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
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->setName($data['name']);
        }
        elseif (\array_key_exists('name', $data) && $data['name'] === null) {
            $object->setName(null);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('budgetAmount', $data) && $data['budgetAmount'] !== null) {
            $object->setBudgetAmount($data['budgetAmount']);
        }
        elseif (\array_key_exists('budgetAmount', $data) && $data['budgetAmount'] === null) {
            $object->setBudgetAmount(null);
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
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('name')) {
            $dataArray['name'] = $data->getName();
        }
        if ($data->isInitialized('status') && null !== $data->getStatus()) {
            $dataArray['status'] = $data->getStatus();
        }
        if ($data->isInitialized('budgetAmount')) {
            $dataArray['budgetAmount'] = $data->getBudgetAmount();
        }
        if ($data->isInitialized('bidAmount')) {
            $dataArray['bidAmount'] = $data->getBidAmount();
        }
        if ($data->isInitialized('minRoas')) {
            $dataArray['minRoas'] = $data->getMinRoas();
        }
        if ($data->isInitialized('targeting') && null !== $data->getTargeting()) {
            $dataArray['targeting'] = $this->normalizer->normalize($data->getTargeting(), 'json', $context);
        }
        if ($data->isInitialized('placements') && null !== $data->getPlacements()) {
            $dataArray['placements'] = $this->normalizer->normalize($data->getPlacements(), 'json', $context);
        }
        if ($data->isInitialized('startsAt')) {
            $dataArray['startsAt'] = $data->getStartsAt();
        }
        if ($data->isInitialized('endsAt')) {
            $dataArray['endsAt'] = $data->getEndsAt();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\UpdateAdGroupBodyJsonEncoding::class => false];
    }
}