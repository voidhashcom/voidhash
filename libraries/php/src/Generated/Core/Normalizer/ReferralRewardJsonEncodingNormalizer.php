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
class ReferralRewardJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ReferralRewardJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ReferralRewardJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ReferralRewardJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('side', $data)) {
            $object->setSide($data['side']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('perkId', $data) && $data['perkId'] !== null) {
            $object->setPerkId($data['perkId']);
        }
        elseif (\array_key_exists('perkId', $data) && $data['perkId'] === null) {
            $object->setPerkId(null);
        }
        if (\array_key_exists('days', $data) && $data['days'] !== null) {
            $object->setDays($data['days']);
        }
        elseif (\array_key_exists('days', $data) && $data['days'] === null) {
            $object->setDays(null);
        }
        if (\array_key_exists('credits', $data) && $data['credits'] !== null) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['credits'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setCredits($values);
        }
        elseif (\array_key_exists('credits', $data) && $data['credits'] === null) {
            $object->setCredits(null);
        }
        if (\array_key_exists('availableAt', $data)) {
            $object->setAvailableAt($data['availableAt']);
        }
        if (\array_key_exists('grantedAt', $data) && $data['grantedAt'] !== null) {
            $object->setGrantedAt($data['grantedAt']);
        }
        elseif (\array_key_exists('grantedAt', $data) && $data['grantedAt'] === null) {
            $object->setGrantedAt(null);
        }
        if (\array_key_exists('cancelledAt', $data) && $data['cancelledAt'] !== null) {
            $object->setCancelledAt($data['cancelledAt']);
        }
        elseif (\array_key_exists('cancelledAt', $data) && $data['cancelledAt'] === null) {
            $object->setCancelledAt(null);
        }
        if (\array_key_exists('cancelReason', $data) && $data['cancelReason'] !== null) {
            $object->setCancelReason($data['cancelReason']);
        }
        elseif (\array_key_exists('cancelReason', $data) && $data['cancelReason'] === null) {
            $object->setCancelReason(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['side'] = $data->getSide();
        $dataArray['status'] = $data->getStatus();
        $dataArray['perkId'] = $data->getPerkId();
        $dataArray['days'] = $data->getDays();
        $values = [];
        foreach ($data->getCredits() as $key => $value) {
            $values[$key] = $value;
        }
        $dataArray['credits'] = $values;
        $dataArray['availableAt'] = $data->getAvailableAt();
        $dataArray['grantedAt'] = $data->getGrantedAt();
        $dataArray['cancelledAt'] = $data->getCancelledAt();
        $dataArray['cancelReason'] = $data->getCancelReason();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ReferralRewardJsonEncoding::class => false];
    }
}