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
class ErrorIssueDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ErrorIssueDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ErrorIssueDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ErrorIssueDetail();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isSymbolicated', $data) && \is_int($data['isSymbolicated'])) {
            $data['isSymbolicated'] = (bool) $data['isSymbolicated'];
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
        if (\array_key_exists('frames', $data)) {
            $values_1 = [];
            foreach ($data['frames'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Voidhash\Generated\Core\Model\ErrorIssueFrame::class, 'json', $context);
            }
            $object->setFrames($values_1);
        }
        if (\array_key_exists('framesOmitted', $data)) {
            $object->setFramesOmitted($data['framesOmitted']);
        }
        if (\array_key_exists('causes', $data)) {
            $values_2 = [];
            foreach ($data['causes'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Voidhash\Generated\Core\Model\ErrorIssueCause::class, 'json', $context);
            }
            $object->setCauses($values_2);
        }
        if (\array_key_exists('isSymbolicated', $data)) {
            $object->setIsSymbolicated($data['isSymbolicated']);
        }
        if (\array_key_exists('symbols', $data)) {
            $object->setSymbols($this->denormalizer->denormalize($data['symbols'], \Voidhash\Generated\Core\Model\ErrorIssueSymbols::class, 'json', $context));
        }
        if (\array_key_exists('versions', $data)) {
            $values_3 = [];
            foreach ($data['versions'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \Voidhash\Generated\Core\Model\ErrorIssueVersion::class, 'json', $context);
            }
            $object->setVersions($values_3);
        }
        if (\array_key_exists('devices', $data)) {
            $values_4 = [];
            foreach ($data['devices'] as $value_4) {
                $values_4[] = $this->denormalizer->denormalize($value_4, \Voidhash\Generated\Core\Model\ErrorIssueDevice::class, 'json', $context);
            }
            $object->setDevices($values_4);
        }
        if (\array_key_exists('systems', $data)) {
            $values_5 = [];
            foreach ($data['systems'] as $value_5) {
                $values_5[] = $this->denormalizer->denormalize($value_5, \Voidhash\Generated\Core\Model\ErrorIssueSystem::class, 'json', $context);
            }
            $object->setSystems($values_5);
        }
        if (\array_key_exists('days', $data)) {
            $values_6 = [];
            foreach ($data['days'] as $value_6) {
                $values_6[] = $this->denormalizer->denormalize($value_6, \Voidhash\Generated\Core\Model\ErrorIssueDay::class, 'json', $context);
            }
            $object->setDays($values_6);
        }
        if (\array_key_exists('peopleInTrial', $data)) {
            $object->setPeopleInTrial($data['peopleInTrial']);
        }
        if (\array_key_exists('peoplePaying', $data)) {
            $object->setPeoplePaying($data['peoplePaying']);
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
        $values_1 = [];
        foreach ($data->getFrames() as $value_1) {
            $values_1[] = $this->normalizer->normalize($value_1, 'json', $context);
        }
        $dataArray['frames'] = $values_1;
        $dataArray['framesOmitted'] = $data->getFramesOmitted();
        $values_2 = [];
        foreach ($data->getCauses() as $value_2) {
            $values_2[] = $this->normalizer->normalize($value_2, 'json', $context);
        }
        $dataArray['causes'] = $values_2;
        $dataArray['isSymbolicated'] = $data->getIsSymbolicated();
        $dataArray['symbols'] = $this->normalizer->normalize($data->getSymbols(), 'json', $context);
        $values_3 = [];
        foreach ($data->getVersions() as $value_3) {
            $values_3[] = $this->normalizer->normalize($value_3, 'json', $context);
        }
        $dataArray['versions'] = $values_3;
        $values_4 = [];
        foreach ($data->getDevices() as $value_4) {
            $values_4[] = $this->normalizer->normalize($value_4, 'json', $context);
        }
        $dataArray['devices'] = $values_4;
        $values_5 = [];
        foreach ($data->getSystems() as $value_5) {
            $values_5[] = $this->normalizer->normalize($value_5, 'json', $context);
        }
        $dataArray['systems'] = $values_5;
        $values_6 = [];
        foreach ($data->getDays() as $value_6) {
            $values_6[] = $this->normalizer->normalize($value_6, 'json', $context);
        }
        $dataArray['days'] = $values_6;
        $dataArray['peopleInTrial'] = $data->getPeopleInTrial();
        $dataArray['peoplePaying'] = $data->getPeoplePaying();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ErrorIssueDetail::class => false];
    }
}