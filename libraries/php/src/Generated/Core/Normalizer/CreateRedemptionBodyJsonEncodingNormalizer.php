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
class CreateRedemptionBodyJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\CreateRedemptionBodyJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\CreateRedemptionBodyJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\CreateRedemptionBodyJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isReissue', $data) && \is_int($data['isReissue'])) {
            $data['isReissue'] = (bool) $data['isReissue'];
        }
        if (\array_key_exists('stripeCheckoutSessionId', $data)) {
            $object->setStripeCheckoutSessionId($data['stripeCheckoutSessionId']);
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->setEmail($data['email']);
        }
        elseif (\array_key_exists('email', $data) && $data['email'] === null) {
            $object->setEmail(null);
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
        if (\array_key_exists('isReissue', $data) && $data['isReissue'] !== null) {
            $object->setIsReissue($data['isReissue']);
        }
        elseif (\array_key_exists('isReissue', $data) && $data['isReissue'] === null) {
            $object->setIsReissue(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['stripeCheckoutSessionId'] = $data->getStripeCheckoutSessionId();
        if ($data->isInitialized('email')) {
            $dataArray['email'] = $data->getEmail();
        }
        if ($data->isInitialized('answers')) {
            $values = [];
            foreach ($data->getAnswers() as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['answers'] = $values;
        }
        if ($data->isInitialized('isReissue')) {
            $dataArray['isReissue'] = $data->getIsReissue();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\CreateRedemptionBodyJsonEncoding::class => false];
    }
}