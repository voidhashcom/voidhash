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
class ReferralJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ReferralJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ReferralJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ReferralJsonEncoding();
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
        if (\array_key_exists('programId', $data)) {
            $object->setProgramId($data['programId']);
        }
        if (\array_key_exists('programKey', $data)) {
            $object->setProgramKey($data['programKey']);
        }
        if (\array_key_exists('environment', $data)) {
            $object->setEnvironment($data['environment']);
        }
        if (\array_key_exists('inviter', $data)) {
            $object->setInviter($this->denormalizer->denormalize($data['inviter'], \Voidhash\Generated\Core\Model\ReferralPerson::class, 'json', $context));
        }
        if (\array_key_exists('friend', $data)) {
            $object->setFriend($this->denormalizer->denormalize($data['friend'], \Voidhash\Generated\Core\Model\ReferralPerson::class, 'json', $context));
        }
        if (\array_key_exists('channel', $data)) {
            $object->setChannel($data['channel']);
        }
        if (\array_key_exists('trigger', $data)) {
            $object->setTrigger($data['trigger']);
        }
        if (\array_key_exists('joinedAt', $data)) {
            $object->setJoinedAt($data['joinedAt']);
        }
        if (\array_key_exists('triggeredAt', $data) && $data['triggeredAt'] !== null) {
            $object->setTriggeredAt($data['triggeredAt']);
        }
        elseif (\array_key_exists('triggeredAt', $data) && $data['triggeredAt'] === null) {
            $object->setTriggeredAt(null);
        }
        if (\array_key_exists('voidReason', $data) && $data['voidReason'] !== null) {
            $object->setVoidReason($data['voidReason']);
        }
        elseif (\array_key_exists('voidReason', $data) && $data['voidReason'] === null) {
            $object->setVoidReason(null);
        }
        if (\array_key_exists('rewards', $data)) {
            $values = [];
            foreach ($data['rewards'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\ReferralRewardJsonEncoding::class, 'json', $context);
            }
            $object->setRewards($values);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['programId'] = $data->getProgramId();
        $dataArray['programKey'] = $data->getProgramKey();
        $dataArray['environment'] = $data->getEnvironment();
        $dataArray['inviter'] = $this->normalizer->normalize($data->getInviter(), 'json', $context);
        $dataArray['friend'] = $this->normalizer->normalize($data->getFriend(), 'json', $context);
        $dataArray['channel'] = $data->getChannel();
        $dataArray['trigger'] = $data->getTrigger();
        $dataArray['joinedAt'] = $data->getJoinedAt();
        $dataArray['triggeredAt'] = $data->getTriggeredAt();
        $dataArray['voidReason'] = $data->getVoidReason();
        $values = [];
        foreach ($data->getRewards() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['rewards'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ReferralJsonEncoding::class => false];
    }
}