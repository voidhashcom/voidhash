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
class ErrorIssueFrameNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ErrorIssueFrame::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ErrorIssueFrame::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ErrorIssueFrame();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isInApp', $data) && \is_int($data['isInApp'])) {
            $data['isInApp'] = (bool) $data['isInApp'];
        }
        if (\array_key_exists('function', $data) && $data['function'] !== null) {
            $object->setFunction($data['function']);
        }
        elseif (\array_key_exists('function', $data) && $data['function'] === null) {
            $object->setFunction(null);
        }
        if (\array_key_exists('module', $data) && $data['module'] !== null) {
            $object->setModule($data['module']);
        }
        elseif (\array_key_exists('module', $data) && $data['module'] === null) {
            $object->setModule(null);
        }
        if (\array_key_exists('file', $data) && $data['file'] !== null) {
            $object->setFile($data['file']);
        }
        elseif (\array_key_exists('file', $data) && $data['file'] === null) {
            $object->setFile(null);
        }
        if (\array_key_exists('line', $data) && $data['line'] !== null) {
            $object->setLine($data['line']);
        }
        elseif (\array_key_exists('line', $data) && $data['line'] === null) {
            $object->setLine(null);
        }
        if (\array_key_exists('column', $data) && $data['column'] !== null) {
            $object->setColumn($data['column']);
        }
        elseif (\array_key_exists('column', $data) && $data['column'] === null) {
            $object->setColumn(null);
        }
        if (\array_key_exists('image', $data) && $data['image'] !== null) {
            $object->setImage($data['image']);
        }
        elseif (\array_key_exists('image', $data) && $data['image'] === null) {
            $object->setImage(null);
        }
        if (\array_key_exists('imageId', $data) && $data['imageId'] !== null) {
            $object->setImageId($data['imageId']);
        }
        elseif (\array_key_exists('imageId', $data) && $data['imageId'] === null) {
            $object->setImageId(null);
        }
        if (\array_key_exists('offset', $data) && $data['offset'] !== null) {
            $object->setOffset($data['offset']);
        }
        elseif (\array_key_exists('offset', $data) && $data['offset'] === null) {
            $object->setOffset(null);
        }
        if (\array_key_exists('compiled', $data)) {
            $object->setCompiled($this->denormalizer->denormalize($data['compiled'], \Voidhash\Generated\Core\Model\ErrorIssueCompiledFrame::class, 'json', $context));
        }
        if (\array_key_exists('isInApp', $data)) {
            $object->setIsInApp($data['isInApp']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('function')) {
            $dataArray['function'] = $data->getFunction();
        }
        if ($data->isInitialized('module')) {
            $dataArray['module'] = $data->getModule();
        }
        if ($data->isInitialized('file')) {
            $dataArray['file'] = $data->getFile();
        }
        if ($data->isInitialized('line')) {
            $dataArray['line'] = $data->getLine();
        }
        if ($data->isInitialized('column')) {
            $dataArray['column'] = $data->getColumn();
        }
        if ($data->isInitialized('image')) {
            $dataArray['image'] = $data->getImage();
        }
        if ($data->isInitialized('imageId')) {
            $dataArray['imageId'] = $data->getImageId();
        }
        if ($data->isInitialized('offset')) {
            $dataArray['offset'] = $data->getOffset();
        }
        if ($data->isInitialized('compiled') && null !== $data->getCompiled()) {
            $dataArray['compiled'] = $this->normalizer->normalize($data->getCompiled(), 'json', $context);
        }
        $dataArray['isInApp'] = $data->getIsInApp();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ErrorIssueFrame::class => false];
    }
}