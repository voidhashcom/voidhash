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
class RefundRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\RefundRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\RefundRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\RefundRequest();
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
        if (\array_key_exists('personId', $data) && $data['personId'] !== null) {
            $object->setPersonId($data['personId']);
        }
        elseif (\array_key_exists('personId', $data) && $data['personId'] === null) {
            $object->setPersonId(null);
        }
        if (\array_key_exists('distinctId', $data) && $data['distinctId'] !== null) {
            $object->setDistinctId($data['distinctId']);
        }
        elseif (\array_key_exists('distinctId', $data) && $data['distinctId'] === null) {
            $object->setDistinctId(null);
        }
        if (\array_key_exists('store', $data)) {
            $object->setStore($data['store']);
        }
        if (\array_key_exists('environment', $data)) {
            $object->setEnvironment($data['environment']);
        }
        if (\array_key_exists('productId', $data) && $data['productId'] !== null) {
            $object->setProductId($data['productId']);
        }
        elseif (\array_key_exists('productId', $data) && $data['productId'] === null) {
            $object->setProductId(null);
        }
        if (\array_key_exists('productName', $data) && $data['productName'] !== null) {
            $object->setProductName($data['productName']);
        }
        elseif (\array_key_exists('productName', $data) && $data['productName'] === null) {
            $object->setProductName(null);
        }
        if (\array_key_exists('storeProductId', $data) && $data['storeProductId'] !== null) {
            $object->setStoreProductId($data['storeProductId']);
        }
        elseif (\array_key_exists('storeProductId', $data) && $data['storeProductId'] === null) {
            $object->setStoreProductId(null);
        }
        if (\array_key_exists('storeTransactionId', $data)) {
            $object->setStoreTransactionId($data['storeTransactionId']);
        }
        if (\array_key_exists('reason', $data) && $data['reason'] !== null) {
            $object->setReason($data['reason']);
        }
        elseif (\array_key_exists('reason', $data) && $data['reason'] === null) {
            $object->setReason(null);
        }
        if (\array_key_exists('requestedAt', $data)) {
            $object->setRequestedAt($data['requestedAt']);
        }
        if (\array_key_exists('answerBy', $data)) {
            $object->setAnswerBy($data['answerBy']);
        }
        if (\array_key_exists('answer', $data)) {
            $object->setAnswer($data['answer']);
        }
        if (\array_key_exists('decidedBy', $data) && $data['decidedBy'] !== null) {
            $object->setDecidedBy($data['decidedBy']);
        }
        elseif (\array_key_exists('decidedBy', $data) && $data['decidedBy'] === null) {
            $object->setDecidedBy(null);
        }
        if (\array_key_exists('policyId', $data) && $data['policyId'] !== null) {
            $object->setPolicyId($data['policyId']);
        }
        elseif (\array_key_exists('policyId', $data) && $data['policyId'] === null) {
            $object->setPolicyId(null);
        }
        if (\array_key_exists('answeredAt', $data) && $data['answeredAt'] !== null) {
            $object->setAnsweredAt($data['answeredAt']);
        }
        elseif (\array_key_exists('answeredAt', $data) && $data['answeredAt'] === null) {
            $object->setAnsweredAt(null);
        }
        if (\array_key_exists('notAnsweredReason', $data) && $data['notAnsweredReason'] !== null) {
            $object->setNotAnsweredReason($data['notAnsweredReason']);
        }
        elseif (\array_key_exists('notAnsweredReason', $data) && $data['notAnsweredReason'] === null) {
            $object->setNotAnsweredReason(null);
        }
        if (\array_key_exists('lastError', $data) && $data['lastError'] !== null) {
            $object->setLastError($data['lastError']);
        }
        elseif (\array_key_exists('lastError', $data) && $data['lastError'] === null) {
            $object->setLastError(null);
        }
        if (\array_key_exists('outcome', $data)) {
            $object->setOutcome($data['outcome']);
        }
        if (\array_key_exists('outcomeAt', $data) && $data['outcomeAt'] !== null) {
            $object->setOutcomeAt($data['outcomeAt']);
        }
        elseif (\array_key_exists('outcomeAt', $data) && $data['outcomeAt'] === null) {
            $object->setOutcomeAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['personId'] = $data->getPersonId();
        $dataArray['distinctId'] = $data->getDistinctId();
        $dataArray['store'] = $data->getStore();
        $dataArray['environment'] = $data->getEnvironment();
        $dataArray['productId'] = $data->getProductId();
        $dataArray['productName'] = $data->getProductName();
        $dataArray['storeProductId'] = $data->getStoreProductId();
        $dataArray['storeTransactionId'] = $data->getStoreTransactionId();
        $dataArray['reason'] = $data->getReason();
        $dataArray['requestedAt'] = $data->getRequestedAt();
        $dataArray['answerBy'] = $data->getAnswerBy();
        $dataArray['answer'] = $data->getAnswer();
        $dataArray['decidedBy'] = $data->getDecidedBy();
        $dataArray['policyId'] = $data->getPolicyId();
        $dataArray['answeredAt'] = $data->getAnsweredAt();
        $dataArray['notAnsweredReason'] = $data->getNotAnsweredReason();
        $dataArray['lastError'] = $data->getLastError();
        $dataArray['outcome'] = $data->getOutcome();
        $dataArray['outcomeAt'] = $data->getOutcomeAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\RefundRequest::class => false];
    }
}