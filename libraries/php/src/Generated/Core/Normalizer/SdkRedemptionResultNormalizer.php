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
class SdkRedemptionResultNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SdkRedemptionResult::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SdkRedemptionResult::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SdkRedemptionResult();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('person', $data)) {
            $object->setPerson($this->denormalizer->denormalize($data['person'], \Voidhash\Generated\Core\Model\SdkPersonJsonEncoding::class, 'json', $context));
        }
        if (\array_key_exists('answers', $data) && $data['answers'] !== null) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['answers'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setAnswers($values);
        }
        elseif (\array_key_exists('answers', $data) && $data['answers'] === null) {
            $object->setAnswers(null);
        }
        if (\array_key_exists('maskedEmail', $data) && $data['maskedEmail'] !== null) {
            $object->setMaskedEmail($data['maskedEmail']);
        }
        elseif (\array_key_exists('maskedEmail', $data) && $data['maskedEmail'] === null) {
            $object->setMaskedEmail(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['status'] = $data->getStatus();
        $dataArray['person'] = $this->normalizer->normalize($data->getPerson(), 'json', $context);
        $values = [];
        foreach ($data->getAnswers() as $key => $value) {
            $values[$key] = $value;
        }
        $dataArray['answers'] = $values;
        $dataArray['maskedEmail'] = $data->getMaskedEmail();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SdkRedemptionResult::class => false];
    }
}