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
class AdCreativeInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdCreativeInput::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdCreativeInput::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdCreativeInput();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('hasEnhancements', $data) && \is_int($data['hasEnhancements'])) {
            $data['hasEnhancements'] = (bool) $data['hasEnhancements'];
        }
        if (\array_key_exists('kind', $data)) {
            $object->setKind($data['kind']);
        }
        if (\array_key_exists('creativeId', $data) && $data['creativeId'] !== null) {
            $object->setCreativeId($data['creativeId']);
        }
        elseif (\array_key_exists('creativeId', $data) && $data['creativeId'] === null) {
            $object->setCreativeId(null);
        }
        if (\array_key_exists('postId', $data) && $data['postId'] !== null) {
            $object->setPostId($data['postId']);
        }
        elseif (\array_key_exists('postId', $data) && $data['postId'] === null) {
            $object->setPostId(null);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->setName($data['name']);
        }
        elseif (\array_key_exists('name', $data) && $data['name'] === null) {
            $object->setName(null);
        }
        if (\array_key_exists('imageHash', $data) && $data['imageHash'] !== null) {
            $object->setImageHash($data['imageHash']);
        }
        elseif (\array_key_exists('imageHash', $data) && $data['imageHash'] === null) {
            $object->setImageHash(null);
        }
        if (\array_key_exists('videoId', $data) && $data['videoId'] !== null) {
            $object->setVideoId($data['videoId']);
        }
        elseif (\array_key_exists('videoId', $data) && $data['videoId'] === null) {
            $object->setVideoId(null);
        }
        if (\array_key_exists('primaryTexts', $data) && $data['primaryTexts'] !== null) {
            $values = [];
            foreach ($data['primaryTexts'] as $value) {
                $values[] = $value;
            }
            $object->setPrimaryTexts($values);
        }
        elseif (\array_key_exists('primaryTexts', $data) && $data['primaryTexts'] === null) {
            $object->setPrimaryTexts(null);
        }
        if (\array_key_exists('headlines', $data) && $data['headlines'] !== null) {
            $values_1 = [];
            foreach ($data['headlines'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setHeadlines($values_1);
        }
        elseif (\array_key_exists('headlines', $data) && $data['headlines'] === null) {
            $object->setHeadlines(null);
        }
        if (\array_key_exists('descriptions', $data) && $data['descriptions'] !== null) {
            $values_2 = [];
            foreach ($data['descriptions'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setDescriptions($values_2);
        }
        elseif (\array_key_exists('descriptions', $data) && $data['descriptions'] === null) {
            $object->setDescriptions(null);
        }
        if (\array_key_exists('callToAction', $data)) {
            $object->setCallToAction($data['callToAction']);
        }
        if (\array_key_exists('linkUrl', $data) && $data['linkUrl'] !== null) {
            $object->setLinkUrl($data['linkUrl']);
        }
        elseif (\array_key_exists('linkUrl', $data) && $data['linkUrl'] === null) {
            $object->setLinkUrl(null);
        }
        if (\array_key_exists('displayLink', $data) && $data['displayLink'] !== null) {
            $object->setDisplayLink($data['displayLink']);
        }
        elseif (\array_key_exists('displayLink', $data) && $data['displayLink'] === null) {
            $object->setDisplayLink(null);
        }
        if (\array_key_exists('urlParameters', $data) && $data['urlParameters'] !== null) {
            $object->setUrlParameters($data['urlParameters']);
        }
        elseif (\array_key_exists('urlParameters', $data) && $data['urlParameters'] === null) {
            $object->setUrlParameters(null);
        }
        if (\array_key_exists('pageId', $data) && $data['pageId'] !== null) {
            $object->setPageId($data['pageId']);
        }
        elseif (\array_key_exists('pageId', $data) && $data['pageId'] === null) {
            $object->setPageId(null);
        }
        if (\array_key_exists('instagramAccountId', $data) && $data['instagramAccountId'] !== null) {
            $object->setInstagramAccountId($data['instagramAccountId']);
        }
        elseif (\array_key_exists('instagramAccountId', $data) && $data['instagramAccountId'] === null) {
            $object->setInstagramAccountId(null);
        }
        if (\array_key_exists('hasEnhancements', $data) && $data['hasEnhancements'] !== null) {
            $object->setHasEnhancements($data['hasEnhancements']);
        }
        elseif (\array_key_exists('hasEnhancements', $data) && $data['hasEnhancements'] === null) {
            $object->setHasEnhancements(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['kind'] = $data->getKind();
        if ($data->isInitialized('creativeId')) {
            $dataArray['creativeId'] = $data->getCreativeId();
        }
        if ($data->isInitialized('postId')) {
            $dataArray['postId'] = $data->getPostId();
        }
        if ($data->isInitialized('name')) {
            $dataArray['name'] = $data->getName();
        }
        if ($data->isInitialized('imageHash')) {
            $dataArray['imageHash'] = $data->getImageHash();
        }
        if ($data->isInitialized('videoId')) {
            $dataArray['videoId'] = $data->getVideoId();
        }
        if ($data->isInitialized('primaryTexts')) {
            $values = [];
            foreach ($data->getPrimaryTexts() as $value) {
                $values[] = $value;
            }
            $dataArray['primaryTexts'] = $values;
        }
        if ($data->isInitialized('headlines')) {
            $values_1 = [];
            foreach ($data->getHeadlines() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['headlines'] = $values_1;
        }
        if ($data->isInitialized('descriptions')) {
            $values_2 = [];
            foreach ($data->getDescriptions() as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['descriptions'] = $values_2;
        }
        if ($data->isInitialized('callToAction') && null !== $data->getCallToAction()) {
            $dataArray['callToAction'] = $data->getCallToAction();
        }
        if ($data->isInitialized('linkUrl')) {
            $dataArray['linkUrl'] = $data->getLinkUrl();
        }
        if ($data->isInitialized('displayLink')) {
            $dataArray['displayLink'] = $data->getDisplayLink();
        }
        if ($data->isInitialized('urlParameters')) {
            $dataArray['urlParameters'] = $data->getUrlParameters();
        }
        if ($data->isInitialized('pageId')) {
            $dataArray['pageId'] = $data->getPageId();
        }
        if ($data->isInitialized('instagramAccountId')) {
            $dataArray['instagramAccountId'] = $data->getInstagramAccountId();
        }
        if ($data->isInitialized('hasEnhancements')) {
            $dataArray['hasEnhancements'] = $data->getHasEnhancements();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdCreativeInput::class => false];
    }
}