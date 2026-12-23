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
class ErrorIssueOccurrenceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ErrorIssueOccurrence::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ErrorIssueOccurrence::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ErrorIssueOccurrence();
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
        if (\array_key_exists('issueId', $data)) {
            $object->setIssueId($data['issueId']);
        }
        if (\array_key_exists('occurredAt', $data)) {
            $object->setOccurredAt($data['occurredAt']);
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
        if (\array_key_exists('represents', $data)) {
            $object->setRepresents($data['represents']);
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
        if (\array_key_exists('platform', $data) && $data['platform'] !== null) {
            $object->setPlatform($data['platform']);
        }
        elseif (\array_key_exists('platform', $data) && $data['platform'] === null) {
            $object->setPlatform(null);
        }
        if (\array_key_exists('appVersion', $data) && $data['appVersion'] !== null) {
            $object->setAppVersion($data['appVersion']);
        }
        elseif (\array_key_exists('appVersion', $data) && $data['appVersion'] === null) {
            $object->setAppVersion(null);
        }
        if (\array_key_exists('appBuild', $data) && $data['appBuild'] !== null) {
            $object->setAppBuild($data['appBuild']);
        }
        elseif (\array_key_exists('appBuild', $data) && $data['appBuild'] === null) {
            $object->setAppBuild(null);
        }
        if (\array_key_exists('updateId', $data) && $data['updateId'] !== null) {
            $object->setUpdateId($data['updateId']);
        }
        elseif (\array_key_exists('updateId', $data) && $data['updateId'] === null) {
            $object->setUpdateId(null);
        }
        if (\array_key_exists('device', $data) && $data['device'] !== null) {
            $object->setDevice($data['device']);
        }
        elseif (\array_key_exists('device', $data) && $data['device'] === null) {
            $object->setDevice(null);
        }
        if (\array_key_exists('system', $data) && $data['system'] !== null) {
            $object->setSystem($data['system']);
        }
        elseif (\array_key_exists('system', $data) && $data['system'] === null) {
            $object->setSystem(null);
        }
        if (\array_key_exists('properties', $data)) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['properties'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setProperties($values);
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
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['issueId'] = $data->getIssueId();
        $dataArray['occurredAt'] = $data->getOccurredAt();
        $dataArray['type'] = $data->getType();
        $dataArray['message'] = $data->getMessage();
        $dataArray['level'] = $data->getLevel();
        $dataArray['mechanism'] = $data->getMechanism();
        $dataArray['represents'] = $data->getRepresents();
        $dataArray['personId'] = $data->getPersonId();
        $dataArray['distinctId'] = $data->getDistinctId();
        $dataArray['platform'] = $data->getPlatform();
        $dataArray['appVersion'] = $data->getAppVersion();
        $dataArray['appBuild'] = $data->getAppBuild();
        $dataArray['updateId'] = $data->getUpdateId();
        $dataArray['device'] = $data->getDevice();
        $dataArray['system'] = $data->getSystem();
        $values = [];
        foreach ($data->getProperties() as $key => $value) {
            $values[$key] = $value;
        }
        $dataArray['properties'] = $values;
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
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ErrorIssueOccurrence::class => false];
    }
}