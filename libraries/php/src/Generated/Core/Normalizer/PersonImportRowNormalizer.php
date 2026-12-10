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
class PersonImportRowNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\PersonImportRow::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\PersonImportRow::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\PersonImportRow();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('rowNumber', $data)) {
            $object->setRowNumber($data['rowNumber']);
        }
        if (\array_key_exists('distinctId', $data)) {
            $object->setDistinctId($data['distinctId']);
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->setEmail($data['email']);
        }
        elseif (\array_key_exists('email', $data) && $data['email'] === null) {
            $object->setEmail(null);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->setName($data['name']);
        }
        elseif (\array_key_exists('name', $data) && $data['name'] === null) {
            $object->setName(null);
        }
        if (\array_key_exists('signedUpAt', $data) && $data['signedUpAt'] !== null) {
            $object->setSignedUpAt($data['signedUpAt']);
        }
        elseif (\array_key_exists('signedUpAt', $data) && $data['signedUpAt'] === null) {
            $object->setSignedUpAt(null);
        }
        if (\array_key_exists('traits', $data) && $data['traits'] !== null) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['traits'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setTraits($values);
        }
        elseif (\array_key_exists('traits', $data) && $data['traits'] === null) {
            $object->setTraits(null);
        }
        if (\array_key_exists('device', $data)) {
            $object->setDevice($this->denormalizer->denormalize($data['device'], \Voidhash\Generated\Core\Model\PersonImportDevice::class, 'json', $context));
        }
        if (\array_key_exists('stripeCustomerId', $data) && $data['stripeCustomerId'] !== null) {
            $object->setStripeCustomerId($data['stripeCustomerId']);
        }
        elseif (\array_key_exists('stripeCustomerId', $data) && $data['stripeCustomerId'] === null) {
            $object->setStripeCustomerId(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['rowNumber'] = $data->getRowNumber();
        $dataArray['distinctId'] = $data->getDistinctId();
        if ($data->isInitialized('email')) {
            $dataArray['email'] = $data->getEmail();
        }
        if ($data->isInitialized('name')) {
            $dataArray['name'] = $data->getName();
        }
        if ($data->isInitialized('signedUpAt')) {
            $dataArray['signedUpAt'] = $data->getSignedUpAt();
        }
        if ($data->isInitialized('traits')) {
            $values = [];
            foreach ($data->getTraits() as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['traits'] = $values;
        }
        if ($data->isInitialized('device') && null !== $data->getDevice()) {
            $dataArray['device'] = $this->normalizer->normalize($data->getDevice(), 'json', $context);
        }
        if ($data->isInitialized('stripeCustomerId')) {
            $dataArray['stripeCustomerId'] = $data->getStripeCustomerId();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\PersonImportRow::class => false];
    }
}