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
class RedemptionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\Redemption::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\Redemption::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\Redemption();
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
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('environment', $data)) {
            $object->setEnvironment($data['environment']);
        }
        if (\array_key_exists('stripeCheckoutSessionId', $data)) {
            $object->setStripeCheckoutSessionId($data['stripeCheckoutSessionId']);
        }
        if (\array_key_exists('productId', $data)) {
            $object->setProductId($data['productId']);
        }
        if (\array_key_exists('productName', $data) && $data['productName'] !== null) {
            $object->setProductName($data['productName']);
        }
        elseif (\array_key_exists('productName', $data) && $data['productName'] === null) {
            $object->setProductName(null);
        }
        if (\array_key_exists('buyerPersonId', $data)) {
            $object->setBuyerPersonId($data['buyerPersonId']);
        }
        if (\array_key_exists('buyerDistinctId', $data) && $data['buyerDistinctId'] !== null) {
            $object->setBuyerDistinctId($data['buyerDistinctId']);
        }
        elseif (\array_key_exists('buyerDistinctId', $data) && $data['buyerDistinctId'] === null) {
            $object->setBuyerDistinctId(null);
        }
        if (\array_key_exists('redeemedByPersonId', $data) && $data['redeemedByPersonId'] !== null) {
            $object->setRedeemedByPersonId($data['redeemedByPersonId']);
        }
        elseif (\array_key_exists('redeemedByPersonId', $data) && $data['redeemedByPersonId'] === null) {
            $object->setRedeemedByPersonId(null);
        }
        if (\array_key_exists('redeemedByDistinctId', $data) && $data['redeemedByDistinctId'] !== null) {
            $object->setRedeemedByDistinctId($data['redeemedByDistinctId']);
        }
        elseif (\array_key_exists('redeemedByDistinctId', $data) && $data['redeemedByDistinctId'] === null) {
            $object->setRedeemedByDistinctId(null);
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->setEmail($data['email']);
        }
        elseif (\array_key_exists('email', $data) && $data['email'] === null) {
            $object->setEmail(null);
        }
        if (\array_key_exists('createdAt', $data)) {
            $object->setCreatedAt($data['createdAt']);
        }
        if (\array_key_exists('linkExpiresAt', $data) && $data['linkExpiresAt'] !== null) {
            $object->setLinkExpiresAt($data['linkExpiresAt']);
        }
        elseif (\array_key_exists('linkExpiresAt', $data) && $data['linkExpiresAt'] === null) {
            $object->setLinkExpiresAt(null);
        }
        if (\array_key_exists('redeemedAt', $data) && $data['redeemedAt'] !== null) {
            $object->setRedeemedAt($data['redeemedAt']);
        }
        elseif (\array_key_exists('redeemedAt', $data) && $data['redeemedAt'] === null) {
            $object->setRedeemedAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['status'] = $data->getStatus();
        $dataArray['environment'] = $data->getEnvironment();
        $dataArray['stripeCheckoutSessionId'] = $data->getStripeCheckoutSessionId();
        $dataArray['productId'] = $data->getProductId();
        $dataArray['productName'] = $data->getProductName();
        $dataArray['buyerPersonId'] = $data->getBuyerPersonId();
        $dataArray['buyerDistinctId'] = $data->getBuyerDistinctId();
        $dataArray['redeemedByPersonId'] = $data->getRedeemedByPersonId();
        $dataArray['redeemedByDistinctId'] = $data->getRedeemedByDistinctId();
        $dataArray['email'] = $data->getEmail();
        $dataArray['createdAt'] = $data->getCreatedAt();
        $dataArray['linkExpiresAt'] = $data->getLinkExpiresAt();
        $dataArray['redeemedAt'] = $data->getRedeemedAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\Redemption::class => false];
    }
}