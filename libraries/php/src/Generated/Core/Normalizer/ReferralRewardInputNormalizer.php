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
class ReferralRewardInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ReferralRewardInput::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ReferralRewardInput::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ReferralRewardInput();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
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
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('perkId')) {
            $dataArray['perkId'] = $data->getPerkId();
        }
        if ($data->isInitialized('days')) {
            $dataArray['days'] = $data->getDays();
        }
        if ($data->isInitialized('credits')) {
            $values = [];
            foreach ($data->getCredits() as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['credits'] = $values;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ReferralRewardInput::class => false];
    }
}