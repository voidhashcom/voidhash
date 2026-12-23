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
class ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagementNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagement::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagement::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagement();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('windowDays', $data) && $data['windowDays'] !== null) {
            $object->setWindowDays($data['windowDays']);
        }
        elseif (\array_key_exists('windowDays', $data) && $data['windowDays'] === null) {
            $object->setWindowDays(null);
        }
        if (\array_key_exists('ignoreActiveWithinDays', $data) && $data['ignoreActiveWithinDays'] !== null) {
            $object->setIgnoreActiveWithinDays($data['ignoreActiveWithinDays']);
        }
        elseif (\array_key_exists('ignoreActiveWithinDays', $data) && $data['ignoreActiveWithinDays'] === null) {
            $object->setIgnoreActiveWithinDays(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('windowDays')) {
            $dataArray['windowDays'] = $data->getWindowDays();
        }
        if ($data->isInitialized('ignoreActiveWithinDays')) {
            $dataArray['ignoreActiveWithinDays'] = $data->getIgnoreActiveWithinDays();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagement::class => false];
    }
}