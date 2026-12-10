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
class PersonImportNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\PersonImport::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\PersonImport::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\PersonImport();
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
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('mode', $data)) {
            $object->setMode($data['mode']);
        }
        if (\array_key_exists('fileName', $data) && $data['fileName'] !== null) {
            $object->setFileName($data['fileName']);
        }
        elseif (\array_key_exists('fileName', $data) && $data['fileName'] === null) {
            $object->setFileName(null);
        }
        if (\array_key_exists('fileFingerprint', $data) && $data['fileFingerprint'] !== null) {
            $object->setFileFingerprint($data['fileFingerprint']);
        }
        elseif (\array_key_exists('fileFingerprint', $data) && $data['fileFingerprint'] === null) {
            $object->setFileFingerprint(null);
        }
        if (\array_key_exists('mappingFingerprint', $data) && $data['mappingFingerprint'] !== null) {
            $object->setMappingFingerprint($data['mappingFingerprint']);
        }
        elseif (\array_key_exists('mappingFingerprint', $data) && $data['mappingFingerprint'] === null) {
            $object->setMappingFingerprint(null);
        }
        if (\array_key_exists('uploadedThroughRow', $data)) {
            $object->setUploadedThroughRow($data['uploadedThroughRow']);
        }
        if (\array_key_exists('counts', $data)) {
            $object->setCounts($this->denormalizer->denormalize($data['counts'], \Voidhash\Generated\Core\Model\PersonImportCounts::class, 'json', $context));
        }
        if (\array_key_exists('lastError', $data) && $data['lastError'] !== null) {
            $object->setLastError($data['lastError']);
        }
        elseif (\array_key_exists('lastError', $data) && $data['lastError'] === null) {
            $object->setLastError(null);
        }
        if (\array_key_exists('requestedAt', $data)) {
            $object->setRequestedAt($data['requestedAt']);
        }
        if (\array_key_exists('concludedAt', $data) && $data['concludedAt'] !== null) {
            $object->setConcludedAt($data['concludedAt']);
        }
        elseif (\array_key_exists('concludedAt', $data) && $data['concludedAt'] === null) {
            $object->setConcludedAt(null);
        }
        if (\array_key_exists('completedAt', $data) && $data['completedAt'] !== null) {
            $object->setCompletedAt($data['completedAt']);
        }
        elseif (\array_key_exists('completedAt', $data) && $data['completedAt'] === null) {
            $object->setCompletedAt(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['status'] = $data->getStatus();
        $dataArray['mode'] = $data->getMode();
        $dataArray['fileName'] = $data->getFileName();
        $dataArray['fileFingerprint'] = $data->getFileFingerprint();
        $dataArray['mappingFingerprint'] = $data->getMappingFingerprint();
        $dataArray['uploadedThroughRow'] = $data->getUploadedThroughRow();
        $dataArray['counts'] = $this->normalizer->normalize($data->getCounts(), 'json', $context);
        $dataArray['lastError'] = $data->getLastError();
        $dataArray['requestedAt'] = $data->getRequestedAt();
        $dataArray['concludedAt'] = $data->getConcludedAt();
        $dataArray['completedAt'] = $data->getCompletedAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\PersonImport::class => false];
    }
}