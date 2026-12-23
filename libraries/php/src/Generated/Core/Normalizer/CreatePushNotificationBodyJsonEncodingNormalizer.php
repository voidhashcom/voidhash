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
class CreatePushNotificationBodyJsonEncodingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\CreatePushNotificationBodyJsonEncoding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\CreatePushNotificationBodyJsonEncoding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\CreatePushNotificationBodyJsonEncoding();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('relevanceScore', $data) && \is_int($data['relevanceScore'])) {
            $data['relevanceScore'] = (float) $data['relevanceScore'];
        }
        if (\array_key_exists('saveToInbox', $data) && \is_int($data['saveToInbox'])) {
            $data['saveToInbox'] = (bool) $data['saveToInbox'];
        }
        if (\array_key_exists('isInboxOnly', $data) && \is_int($data['isInboxOnly'])) {
            $data['isInboxOnly'] = (bool) $data['isInboxOnly'];
        }
        if (\array_key_exists('isTransactional', $data) && \is_int($data['isTransactional'])) {
            $data['isTransactional'] = (bool) $data['isTransactional'];
        }
        if (\array_key_exists('personIds', $data) && $data['personIds'] !== null) {
            $values = [];
            foreach ($data['personIds'] as $value) {
                $values[] = $value;
            }
            $object->setPersonIds($values);
        }
        elseif (\array_key_exists('personIds', $data) && $data['personIds'] === null) {
            $object->setPersonIds(null);
        }
        if (\array_key_exists('distinctIds', $data) && $data['distinctIds'] !== null) {
            $values_1 = [];
            foreach ($data['distinctIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setDistinctIds($values_1);
        }
        elseif (\array_key_exists('distinctIds', $data) && $data['distinctIds'] === null) {
            $object->setDistinctIds(null);
        }
        if (\array_key_exists('cohortId', $data) && $data['cohortId'] !== null) {
            $object->setCohortId($data['cohortId']);
        }
        elseif (\array_key_exists('cohortId', $data) && $data['cohortId'] === null) {
            $object->setCohortId(null);
        }
        if (\array_key_exists('sendAt', $data) && $data['sendAt'] !== null) {
            $object->setSendAt($data['sendAt']);
        }
        elseif (\array_key_exists('sendAt', $data) && $data['sendAt'] === null) {
            $object->setSendAt(null);
        }
        if (\array_key_exists('title', $data)) {
            $object->setTitle($data['title']);
        }
        if (\array_key_exists('body', $data)) {
            $object->setBody($data['body']);
        }
        if (\array_key_exists('subtitle', $data) && $data['subtitle'] !== null) {
            $object->setSubtitle($data['subtitle']);
        }
        elseif (\array_key_exists('subtitle', $data) && $data['subtitle'] === null) {
            $object->setSubtitle(null);
        }
        if (\array_key_exists('imageUrl', $data) && $data['imageUrl'] !== null) {
            $object->setImageUrl($data['imageUrl']);
        }
        elseif (\array_key_exists('imageUrl', $data) && $data['imageUrl'] === null) {
            $object->setImageUrl(null);
        }
        if (\array_key_exists('url', $data) && $data['url'] !== null) {
            $object->setUrl($data['url']);
        }
        elseif (\array_key_exists('url', $data) && $data['url'] === null) {
            $object->setUrl(null);
        }
        if (\array_key_exists('actions', $data) && $data['actions'] !== null) {
            $values_2 = [];
            foreach ($data['actions'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Voidhash\Generated\Core\Model\PushNotificationAction::class, 'json', $context);
            }
            $object->setActions($values_2);
        }
        elseif (\array_key_exists('actions', $data) && $data['actions'] === null) {
            $object->setActions(null);
        }
        if (\array_key_exists('threadId', $data) && $data['threadId'] !== null) {
            $object->setThreadId($data['threadId']);
        }
        elseif (\array_key_exists('threadId', $data) && $data['threadId'] === null) {
            $object->setThreadId(null);
        }
        if (\array_key_exists('interruptionLevel', $data)) {
            $object->setInterruptionLevel($data['interruptionLevel']);
        }
        if (\array_key_exists('relevanceScore', $data) && $data['relevanceScore'] !== null) {
            $object->setRelevanceScore($data['relevanceScore']);
        }
        elseif (\array_key_exists('relevanceScore', $data) && $data['relevanceScore'] === null) {
            $object->setRelevanceScore(null);
        }
        if (\array_key_exists('badgeIncrement', $data) && $data['badgeIncrement'] !== null) {
            $object->setBadgeIncrement($data['badgeIncrement']);
        }
        elseif (\array_key_exists('badgeIncrement', $data) && $data['badgeIncrement'] === null) {
            $object->setBadgeIncrement(null);
        }
        if (\array_key_exists('localized', $data) && $data['localized'] !== null) {
            $values_3 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['localized'] as $key => $value_3) {
                $values_3[$key] = $this->denormalizer->denormalize($value_3, \Voidhash\Generated\Core\Model\PushNotificationText::class, 'json', $context);
            }
            $object->setLocalized($values_3);
        }
        elseif (\array_key_exists('localized', $data) && $data['localized'] === null) {
            $object->setLocalized(null);
        }
        if (\array_key_exists('data', $data) && $data['data'] !== null) {
            $values_4 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['data'] as $key_1 => $value_4) {
                $values_4[$key_1] = $value_4;
            }
            $object->setData($values_4);
        }
        elseif (\array_key_exists('data', $data) && $data['data'] === null) {
            $object->setData(null);
        }
        if (\array_key_exists('sound', $data) && $data['sound'] !== null) {
            $object->setSound($data['sound']);
        }
        elseif (\array_key_exists('sound', $data) && $data['sound'] === null) {
            $object->setSound(null);
        }
        if (\array_key_exists('badge', $data) && $data['badge'] !== null) {
            $object->setBadge($data['badge']);
        }
        elseif (\array_key_exists('badge', $data) && $data['badge'] === null) {
            $object->setBadge(null);
        }
        if (\array_key_exists('priority', $data) && $data['priority'] !== null) {
            $object->setPriority($data['priority']);
        }
        elseif (\array_key_exists('priority', $data) && $data['priority'] === null) {
            $object->setPriority(null);
        }
        if (\array_key_exists('ttlSeconds', $data) && $data['ttlSeconds'] !== null) {
            $object->setTtlSeconds($data['ttlSeconds']);
        }
        elseif (\array_key_exists('ttlSeconds', $data) && $data['ttlSeconds'] === null) {
            $object->setTtlSeconds(null);
        }
        if (\array_key_exists('channelId', $data) && $data['channelId'] !== null) {
            $object->setChannelId($data['channelId']);
        }
        elseif (\array_key_exists('channelId', $data) && $data['channelId'] === null) {
            $object->setChannelId(null);
        }
        if (\array_key_exists('collapseId', $data) && $data['collapseId'] !== null) {
            $object->setCollapseId($data['collapseId']);
        }
        elseif (\array_key_exists('collapseId', $data) && $data['collapseId'] === null) {
            $object->setCollapseId(null);
        }
        if (\array_key_exists('topicId', $data) && $data['topicId'] !== null) {
            $object->setTopicId($data['topicId']);
        }
        elseif (\array_key_exists('topicId', $data) && $data['topicId'] === null) {
            $object->setTopicId(null);
        }
        if (\array_key_exists('saveToInbox', $data) && $data['saveToInbox'] !== null) {
            $object->setSaveToInbox($data['saveToInbox']);
        }
        elseif (\array_key_exists('saveToInbox', $data) && $data['saveToInbox'] === null) {
            $object->setSaveToInbox(null);
        }
        if (\array_key_exists('inboxExpiresAt', $data) && $data['inboxExpiresAt'] !== null) {
            $object->setInboxExpiresAt($data['inboxExpiresAt']);
        }
        elseif (\array_key_exists('inboxExpiresAt', $data) && $data['inboxExpiresAt'] === null) {
            $object->setInboxExpiresAt(null);
        }
        if (\array_key_exists('isInboxOnly', $data) && $data['isInboxOnly'] !== null) {
            $object->setIsInboxOnly($data['isInboxOnly']);
        }
        elseif (\array_key_exists('isInboxOnly', $data) && $data['isInboxOnly'] === null) {
            $object->setIsInboxOnly(null);
        }
        if (\array_key_exists('isTransactional', $data) && $data['isTransactional'] !== null) {
            $object->setIsTransactional($data['isTransactional']);
        }
        elseif (\array_key_exists('isTransactional', $data) && $data['isTransactional'] === null) {
            $object->setIsTransactional(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('personIds')) {
            $values = [];
            foreach ($data->getPersonIds() as $value) {
                $values[] = $value;
            }
            $dataArray['personIds'] = $values;
        }
        if ($data->isInitialized('distinctIds')) {
            $values_1 = [];
            foreach ($data->getDistinctIds() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['distinctIds'] = $values_1;
        }
        if ($data->isInitialized('cohortId')) {
            $dataArray['cohortId'] = $data->getCohortId();
        }
        if ($data->isInitialized('sendAt')) {
            $dataArray['sendAt'] = $data->getSendAt();
        }
        $dataArray['title'] = $data->getTitle();
        $dataArray['body'] = $data->getBody();
        if ($data->isInitialized('subtitle')) {
            $dataArray['subtitle'] = $data->getSubtitle();
        }
        if ($data->isInitialized('imageUrl')) {
            $dataArray['imageUrl'] = $data->getImageUrl();
        }
        if ($data->isInitialized('url')) {
            $dataArray['url'] = $data->getUrl();
        }
        if ($data->isInitialized('actions')) {
            $values_2 = [];
            foreach ($data->getActions() as $value_2) {
                $values_2[] = $this->normalizer->normalize($value_2, 'json', $context);
            }
            $dataArray['actions'] = $values_2;
        }
        if ($data->isInitialized('threadId')) {
            $dataArray['threadId'] = $data->getThreadId();
        }
        if ($data->isInitialized('interruptionLevel') && null !== $data->getInterruptionLevel()) {
            $dataArray['interruptionLevel'] = $data->getInterruptionLevel();
        }
        if ($data->isInitialized('relevanceScore')) {
            $dataArray['relevanceScore'] = $data->getRelevanceScore();
        }
        if ($data->isInitialized('badgeIncrement')) {
            $dataArray['badgeIncrement'] = $data->getBadgeIncrement();
        }
        if ($data->isInitialized('localized')) {
            $values_3 = [];
            foreach ($data->getLocalized() as $key => $value_3) {
                $values_3[$key] = $this->normalizer->normalize($value_3, 'json', $context);
            }
            $dataArray['localized'] = $values_3;
        }
        if ($data->isInitialized('data')) {
            $values_4 = [];
            foreach ($data->getData() as $key_1 => $value_4) {
                $values_4[$key_1] = $value_4;
            }
            $dataArray['data'] = $values_4;
        }
        if ($data->isInitialized('sound')) {
            $dataArray['sound'] = $data->getSound();
        }
        if ($data->isInitialized('badge')) {
            $dataArray['badge'] = $data->getBadge();
        }
        if ($data->isInitialized('priority')) {
            $dataArray['priority'] = $data->getPriority();
        }
        if ($data->isInitialized('ttlSeconds')) {
            $dataArray['ttlSeconds'] = $data->getTtlSeconds();
        }
        if ($data->isInitialized('channelId')) {
            $dataArray['channelId'] = $data->getChannelId();
        }
        if ($data->isInitialized('collapseId')) {
            $dataArray['collapseId'] = $data->getCollapseId();
        }
        if ($data->isInitialized('topicId')) {
            $dataArray['topicId'] = $data->getTopicId();
        }
        if ($data->isInitialized('saveToInbox')) {
            $dataArray['saveToInbox'] = $data->getSaveToInbox();
        }
        if ($data->isInitialized('inboxExpiresAt')) {
            $dataArray['inboxExpiresAt'] = $data->getInboxExpiresAt();
        }
        if ($data->isInitialized('isInboxOnly')) {
            $dataArray['isInboxOnly'] = $data->getIsInboxOnly();
        }
        if ($data->isInitialized('isTransactional')) {
            $dataArray['isTransactional'] = $data->getIsTransactional();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\CreatePushNotificationBodyJsonEncoding::class => false];
    }
}