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
class AdAudienceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdAudience::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdAudience::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdAudience();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isTooSmall', $data) && \is_int($data['isTooSmall'])) {
            $data['isTooSmall'] = (bool) $data['isTooSmall'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('cohortId', $data)) {
            $object->setCohortId($data['cohortId']);
        }
        if (\array_key_exists('adAccountId', $data)) {
            $object->setAdAccountId($data['adAccountId']);
        }
        if (\array_key_exists('network', $data)) {
            $object->setNetwork($data['network']);
        }
        if (\array_key_exists('listId', $data) && $data['listId'] !== null) {
            $object->setListId($data['listId']);
        }
        elseif (\array_key_exists('listId', $data) && $data['listId'] === null) {
            $object->setListId(null);
        }
        if (\array_key_exists('acceptedAt', $data)) {
            $object->setAcceptedAt($data['acceptedAt']);
        }
        if (\array_key_exists('acceptedBy', $data)) {
            $object->setAcceptedBy($data['acceptedBy']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('issue', $data) && $data['issue'] !== null) {
            $object->setIssue($data['issue']);
        }
        elseif (\array_key_exists('issue', $data) && $data['issue'] === null) {
            $object->setIssue(null);
        }
        if (\array_key_exists('isTooSmall', $data)) {
            $object->setIsTooSmall($data['isTooSmall']);
        }
        if (\array_key_exists('eligible', $data)) {
            $object->setEligible($data['eligible']);
        }
        if (\array_key_exists('sent', $data)) {
            $object->setSent($data['sent']);
        }
        if (\array_key_exists('waitingToRemove', $data)) {
            $object->setWaitingToRemove($data['waitingToRemove']);
        }
        if (\array_key_exists('stoppedAt', $data) && $data['stoppedAt'] !== null) {
            $object->setStoppedAt($data['stoppedAt']);
        }
        elseif (\array_key_exists('stoppedAt', $data) && $data['stoppedAt'] === null) {
            $object->setStoppedAt(null);
        }
        if (\array_key_exists('lastSyncedAt', $data) && $data['lastSyncedAt'] !== null) {
            $object->setLastSyncedAt($data['lastSyncedAt']);
        }
        elseif (\array_key_exists('lastSyncedAt', $data) && $data['lastSyncedAt'] === null) {
            $object->setLastSyncedAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['cohortId'] = $data->getCohortId();
        $dataArray['adAccountId'] = $data->getAdAccountId();
        $dataArray['network'] = $data->getNetwork();
        $dataArray['listId'] = $data->getListId();
        $dataArray['acceptedAt'] = $data->getAcceptedAt();
        $dataArray['acceptedBy'] = $data->getAcceptedBy();
        $dataArray['status'] = $data->getStatus();
        $dataArray['issue'] = $data->getIssue();
        $dataArray['isTooSmall'] = $data->getIsTooSmall();
        $dataArray['eligible'] = $data->getEligible();
        $dataArray['sent'] = $data->getSent();
        $dataArray['waitingToRemove'] = $data->getWaitingToRemove();
        $dataArray['stoppedAt'] = $data->getStoppedAt();
        $dataArray['lastSyncedAt'] = $data->getLastSyncedAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdAudience::class => false];
    }
}