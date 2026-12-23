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
class CreateReferralProgramBodyJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\CreateReferralProgramBodyJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\CreateReferralProgramBodyJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\CreateReferralProgramBodyJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isEnabled', $data) && \is_int($data['isEnabled'])) {
            $data['isEnabled'] = (bool) $data['isEnabled'];
        }
        if (\array_key_exists('key', $data)) {
            $object->setKey($data['key']);
        }
        if (\array_key_exists('name', $data)) {
            $object->setName($data['name']);
        }
        if (\array_key_exists('trigger', $data)) {
            $object->setTrigger($data['trigger']);
        }
        if (\array_key_exists('inviterReward', $data)) {
            $object->setInviterReward($this->denormalizer->denormalize($data['inviterReward'], \Voidhash\Generated\Core\Model\ReferralRewardInput::class, 'json', $context));
        }
        if (\array_key_exists('friendReward', $data)) {
            $object->setFriendReward($this->denormalizer->denormalize($data['friendReward'], \Voidhash\Generated\Core\Model\ReferralRewardInput::class, 'json', $context));
        }
        if (\array_key_exists('waitingDays', $data) && $data['waitingDays'] !== null) {
            $object->setWaitingDays($data['waitingDays']);
        }
        elseif (\array_key_exists('waitingDays', $data) && $data['waitingDays'] === null) {
            $object->setWaitingDays(null);
        }
        if (\array_key_exists('monthlyLimit', $data) && $data['monthlyLimit'] !== null) {
            $object->setMonthlyLimit($data['monthlyLimit']);
        }
        elseif (\array_key_exists('monthlyLimit', $data) && $data['monthlyLimit'] === null) {
            $object->setMonthlyLimit(null);
        }
        if (\array_key_exists('isEnabled', $data) && $data['isEnabled'] !== null) {
            $object->setIsEnabled($data['isEnabled']);
        }
        elseif (\array_key_exists('isEnabled', $data) && $data['isEnabled'] === null) {
            $object->setIsEnabled(null);
        }
        if (\array_key_exists('linkPath', $data) && $data['linkPath'] !== null) {
            $object->setLinkPath($data['linkPath']);
        }
        elseif (\array_key_exists('linkPath', $data) && $data['linkPath'] === null) {
            $object->setLinkPath(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['key'] = $data->getKey();
        $dataArray['name'] = $data->getName();
        $dataArray['trigger'] = $data->getTrigger();
        if ($data->isInitialized('inviterReward') && null !== $data->getInviterReward()) {
            $dataArray['inviterReward'] = $this->normalizer->normalize($data->getInviterReward(), 'json', $context);
        }
        if ($data->isInitialized('friendReward') && null !== $data->getFriendReward()) {
            $dataArray['friendReward'] = $this->normalizer->normalize($data->getFriendReward(), 'json', $context);
        }
        if ($data->isInitialized('waitingDays')) {
            $dataArray['waitingDays'] = $data->getWaitingDays();
        }
        if ($data->isInitialized('monthlyLimit')) {
            $dataArray['monthlyLimit'] = $data->getMonthlyLimit();
        }
        if ($data->isInitialized('isEnabled')) {
            $dataArray['isEnabled'] = $data->getIsEnabled();
        }
        if ($data->isInitialized('linkPath')) {
            $dataArray['linkPath'] = $data->getLinkPath();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\CreateReferralProgramBodyJsonEncoding::class => false];
    }
}