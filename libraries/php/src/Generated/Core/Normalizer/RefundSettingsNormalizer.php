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
class RefundSettingsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\RefundSettings::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\RefundSettings::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\RefundSettings();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isSharingCoveredByTerms', $data) && \is_int($data['isSharingCoveredByTerms'])) {
            $data['isSharingCoveredByTerms'] = (bool) $data['isSharingCoveredByTerms'];
        }
        if (\array_key_exists('isSampleProvided', $data) && \is_int($data['isSampleProvided'])) {
            $data['isSampleProvided'] = (bool) $data['isSampleProvided'];
        }
        if (\array_key_exists('isDeliveredWithoutPerk', $data) && \is_int($data['isDeliveredWithoutPerk'])) {
            $data['isDeliveredWithoutPerk'] = (bool) $data['isDeliveredWithoutPerk'];
        }
        if (\array_key_exists('answering', $data)) {
            $object->setAnswering($data['answering']);
        }
        if (\array_key_exists('isSharingCoveredByTerms', $data)) {
            $object->setIsSharingCoveredByTerms($data['isSharingCoveredByTerms']);
        }
        if (\array_key_exists('isSampleProvided', $data)) {
            $object->setIsSampleProvided($data['isSampleProvided']);
        }
        if (\array_key_exists('isDeliveredWithoutPerk', $data)) {
            $object->setIsDeliveredWithoutPerk($data['isDeliveredWithoutPerk']);
        }
        if (\array_key_exists('policies', $data)) {
            $values = [];
            foreach ($data['policies'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\RefundPolicy::class, 'json', $context);
            }
            $object->setPolicies($values);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['answering'] = $data->getAnswering();
        $dataArray['isSharingCoveredByTerms'] = $data->getIsSharingCoveredByTerms();
        $dataArray['isSampleProvided'] = $data->getIsSampleProvided();
        $dataArray['isDeliveredWithoutPerk'] = $data->getIsDeliveredWithoutPerk();
        $values = [];
        foreach ($data->getPolicies() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['policies'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\RefundSettings::class => false];
    }
}