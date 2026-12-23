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
class ReferralProgramJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding();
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
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('key', $data)) {
            $object->setKey($data['key']);
        }
        if (\array_key_exists('name', $data)) {
            $object->setName($data['name']);
        }
        if (\array_key_exists('waitingDays', $data)) {
            $object->setWaitingDays($data['waitingDays']);
        }
        if (\array_key_exists('monthlyLimit', $data) && $data['monthlyLimit'] !== null) {
            $object->setMonthlyLimit($data['monthlyLimit']);
        }
        elseif (\array_key_exists('monthlyLimit', $data) && $data['monthlyLimit'] === null) {
            $object->setMonthlyLimit(null);
        }
        if (\array_key_exists('isEnabled', $data)) {
            $object->setIsEnabled($data['isEnabled']);
        }
        if (\array_key_exists('linkPath', $data)) {
            $object->setLinkPath($data['linkPath']);
        }
        if (\array_key_exists('trigger', $data)) {
            $object->setTrigger($data['trigger']);
        }
        if (\array_key_exists('inviterReward', $data)) {
            $object->setInviterReward($this->denormalizer->denormalize($data['inviterReward'], \Voidhash\Generated\Core\Model\ReferralRewardTermsJsonEncoding::class, 'json', $context));
        }
        if (\array_key_exists('friendReward', $data)) {
            $object->setFriendReward($this->denormalizer->denormalize($data['friendReward'], \Voidhash\Generated\Core\Model\ReferralRewardTermsJsonEncoding::class, 'json', $context));
        }
        if (\array_key_exists('createdAt', $data)) {
            $object->setCreatedAt($data['createdAt']);
        }
        if (\array_key_exists('updatedAt', $data)) {
            $object->setUpdatedAt($data['updatedAt']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['key'] = $data->getKey();
        $dataArray['name'] = $data->getName();
        $dataArray['waitingDays'] = $data->getWaitingDays();
        $dataArray['monthlyLimit'] = $data->getMonthlyLimit();
        $dataArray['isEnabled'] = $data->getIsEnabled();
        $dataArray['linkPath'] = $data->getLinkPath();
        $dataArray['trigger'] = $data->getTrigger();
        $dataArray['inviterReward'] = $this->normalizer->normalize($data->getInviterReward(), 'json', $context);
        $dataArray['friendReward'] = $this->normalizer->normalize($data->getFriendReward(), 'json', $context);
        $dataArray['createdAt'] = $data->getCreatedAt();
        $dataArray['updatedAt'] = $data->getUpdatedAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ReferralProgramJsonEncoding::class => false];
    }
}