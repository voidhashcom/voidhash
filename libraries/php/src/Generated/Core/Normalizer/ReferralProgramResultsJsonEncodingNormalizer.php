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
class ReferralProgramResultsJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ReferralProgramResultsJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ReferralProgramResultsJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ReferralProgramResultsJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('sharerCount', $data)) {
            $object->setSharerCount($data['sharerCount']);
        }
        if (\array_key_exists('joinedCount', $data)) {
            $object->setJoinedCount($data['joinedCount']);
        }
        if (\array_key_exists('convertedCount', $data)) {
            $object->setConvertedCount($data['convertedCount']);
        }
        if (\array_key_exists('notCountedCount', $data)) {
            $object->setNotCountedCount($data['notCountedCount']);
        }
        if (\array_key_exists('waitingRewardCount', $data)) {
            $object->setWaitingRewardCount($data['waitingRewardCount']);
        }
        if (\array_key_exists('grantedRewardCount', $data)) {
            $object->setGrantedRewardCount($data['grantedRewardCount']);
        }
        if (\array_key_exists('cancelledRewardCount', $data)) {
            $object->setCancelledRewardCount($data['cancelledRewardCount']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['sharerCount'] = $data->getSharerCount();
        $dataArray['joinedCount'] = $data->getJoinedCount();
        $dataArray['convertedCount'] = $data->getConvertedCount();
        $dataArray['notCountedCount'] = $data->getNotCountedCount();
        $dataArray['waitingRewardCount'] = $data->getWaitingRewardCount();
        $dataArray['grantedRewardCount'] = $data->getGrantedRewardCount();
        $dataArray['cancelledRewardCount'] = $data->getCancelledRewardCount();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ReferralProgramResultsJsonEncoding::class => false];
    }
}