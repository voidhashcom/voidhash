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
class IdentityVerificationStatsJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\IdentityVerificationStatsJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\IdentityVerificationStatsJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\IdentityVerificationStatsJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('since', $data)) {
            $object->setSince($data['since']);
        }
        if (\array_key_exists('signed', $data)) {
            $object->setSigned($data['signed']);
        }
        if (\array_key_exists('unsigned', $data)) {
            $object->setUnsigned($data['unsigned']);
        }
        if (\array_key_exists('invalid', $data)) {
            $object->setInvalid($data['invalid']);
        }
        if (\array_key_exists('lastUnverifiedAt', $data) && $data['lastUnverifiedAt'] !== null) {
            $object->setLastUnverifiedAt($data['lastUnverifiedAt']);
        }
        elseif (\array_key_exists('lastUnverifiedAt', $data) && $data['lastUnverifiedAt'] === null) {
            $object->setLastUnverifiedAt(null);
        }
        if (\array_key_exists('clients', $data)) {
            $values = [];
            foreach ($data['clients'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Voidhash\Generated\Core\Model\IdentityVerificationClientStatsJsonEncoding::class, 'json', $context);
            }
            $object->setClients($values);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['since'] = $data->getSince();
        $dataArray['signed'] = $data->getSigned();
        $dataArray['unsigned'] = $data->getUnsigned();
        $dataArray['invalid'] = $data->getInvalid();
        $dataArray['lastUnverifiedAt'] = $data->getLastUnverifiedAt();
        $values = [];
        foreach ($data->getClients() as $value) {
            $values[] = $this->normalizer->normalize($value, 'json', $context);
        }
        $dataArray['clients'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\IdentityVerificationStatsJsonEncoding::class => false];
    }
}