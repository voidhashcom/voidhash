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
class ErrorIssueNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ErrorIssue::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ErrorIssue::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ErrorIssue();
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
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('environment', $data)) {
            $object->setEnvironment($data['environment']);
        }
        if (\array_key_exists('type', $data)) {
            $object->setType($data['type']);
        }
        if (\array_key_exists('message', $data)) {
            $object->setMessage($data['message']);
        }
        if (\array_key_exists('level', $data)) {
            $object->setLevel($data['level']);
        }
        if (\array_key_exists('mechanism', $data)) {
            $object->setMechanism($data['mechanism']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('resolvedAt', $data) && $data['resolvedAt'] !== null) {
            $object->setResolvedAt($data['resolvedAt']);
        }
        elseif (\array_key_exists('resolvedAt', $data) && $data['resolvedAt'] === null) {
            $object->setResolvedAt(null);
        }
        if (\array_key_exists('resolvedVersion', $data) && $data['resolvedVersion'] !== null) {
            $object->setResolvedVersion($data['resolvedVersion']);
        }
        elseif (\array_key_exists('resolvedVersion', $data) && $data['resolvedVersion'] === null) {
            $object->setResolvedVersion(null);
        }
        if (\array_key_exists('reopenedAt', $data) && $data['reopenedAt'] !== null) {
            $object->setReopenedAt($data['reopenedAt']);
        }
        elseif (\array_key_exists('reopenedAt', $data) && $data['reopenedAt'] === null) {
            $object->setReopenedAt(null);
        }
        if (\array_key_exists('reopenedVersion', $data) && $data['reopenedVersion'] !== null) {
            $object->setReopenedVersion($data['reopenedVersion']);
        }
        elseif (\array_key_exists('reopenedVersion', $data) && $data['reopenedVersion'] === null) {
            $object->setReopenedVersion(null);
        }
        if (\array_key_exists('occurrences', $data)) {
            $object->setOccurrences($data['occurrences']);
        }
        if (\array_key_exists('people', $data)) {
            $object->setPeople($data['people']);
        }
        if (\array_key_exists('firstSeenAt', $data)) {
            $object->setFirstSeenAt($data['firstSeenAt']);
        }
        if (\array_key_exists('lastSeenAt', $data)) {
            $object->setLastSeenAt($data['lastSeenAt']);
        }
        if (\array_key_exists('latestVersion', $data) && $data['latestVersion'] !== null) {
            $object->setLatestVersion($data['latestVersion']);
        }
        elseif (\array_key_exists('latestVersion', $data) && $data['latestVersion'] === null) {
            $object->setLatestVersion(null);
        }
        if (\array_key_exists('platforms', $data)) {
            $values = [];
            foreach ($data['platforms'] as $value) {
                $values[] = $value;
            }
            $object->setPlatforms($values);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['environment'] = $data->getEnvironment();
        $dataArray['type'] = $data->getType();
        $dataArray['message'] = $data->getMessage();
        $dataArray['level'] = $data->getLevel();
        $dataArray['mechanism'] = $data->getMechanism();
        $dataArray['status'] = $data->getStatus();
        $dataArray['resolvedAt'] = $data->getResolvedAt();
        $dataArray['resolvedVersion'] = $data->getResolvedVersion();
        $dataArray['reopenedAt'] = $data->getReopenedAt();
        $dataArray['reopenedVersion'] = $data->getReopenedVersion();
        $dataArray['occurrences'] = $data->getOccurrences();
        $dataArray['people'] = $data->getPeople();
        $dataArray['firstSeenAt'] = $data->getFirstSeenAt();
        $dataArray['lastSeenAt'] = $data->getLastSeenAt();
        $dataArray['latestVersion'] = $data->getLatestVersion();
        $values = [];
        foreach ($data->getPlatforms() as $value) {
            $values[] = $value;
        }
        $dataArray['platforms'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ErrorIssue::class => false];
    }
}