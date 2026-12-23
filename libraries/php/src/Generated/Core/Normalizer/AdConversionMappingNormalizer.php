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
class AdConversionMappingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AdConversionMapping::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AdConversionMapping::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AdConversionMapping();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isEnabled', $data) && \is_int($data['isEnabled'])) {
            $data['isEnabled'] = (bool) $data['isEnabled'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('event', $data)) {
            $object->setEvent($data['event']);
        }
        if (\array_key_exists('network', $data)) {
            $object->setNetwork($data['network']);
        }
        if (\array_key_exists('sendAs', $data)) {
            $object->setSendAs($data['sendAs']);
        }
        if (\array_key_exists('valueProperty', $data) && $data['valueProperty'] !== null) {
            $object->setValueProperty($data['valueProperty']);
        }
        elseif (\array_key_exists('valueProperty', $data) && $data['valueProperty'] === null) {
            $object->setValueProperty(null);
        }
        if (\array_key_exists('currency', $data) && $data['currency'] !== null) {
            $object->setCurrency($data['currency']);
        }
        elseif (\array_key_exists('currency', $data) && $data['currency'] === null) {
            $object->setCurrency(null);
        }
        if (\array_key_exists('currencyProperty', $data) && $data['currencyProperty'] !== null) {
            $object->setCurrencyProperty($data['currencyProperty']);
        }
        elseif (\array_key_exists('currencyProperty', $data) && $data['currencyProperty'] === null) {
            $object->setCurrencyProperty(null);
        }
        if (\array_key_exists('isEnabled', $data)) {
            $object->setIsEnabled($data['isEnabled']);
        }
        if (\array_key_exists('enabledAt', $data) && $data['enabledAt'] !== null) {
            $object->setEnabledAt($data['enabledAt']);
        }
        elseif (\array_key_exists('enabledAt', $data) && $data['enabledAt'] === null) {
            $object->setEnabledAt(null);
        }
        if (\array_key_exists('activePlatforms', $data)) {
            $values = [];
            foreach ($data['activePlatforms'] as $value) {
                $values[] = $value;
            }
            $object->setActivePlatforms($values);
        }
        if (\array_key_exists('countsByStatus', $data)) {
            $values_1 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['countsByStatus'] as $key => $value_1) {
                $values_1[$key] = $value_1;
            }
            $object->setCountsByStatus($values_1);
        }
        if (\array_key_exists('countsByReason', $data)) {
            $values_2 = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['countsByReason'] as $key_1 => $value_2) {
                $values_2[$key_1] = $value_2;
            }
            $object->setCountsByReason($values_2);
        }
        if (\array_key_exists('createdAt', $data)) {
            $object->setCreatedAt($data['createdAt']);
        }
        if (\array_key_exists('updatedAt', $data)) {
            $object->setUpdatedAt($data['updatedAt']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['event'] = $data->getEvent();
        $dataArray['network'] = $data->getNetwork();
        $dataArray['sendAs'] = $data->getSendAs();
        $dataArray['valueProperty'] = $data->getValueProperty();
        $dataArray['currency'] = $data->getCurrency();
        $dataArray['currencyProperty'] = $data->getCurrencyProperty();
        $dataArray['isEnabled'] = $data->getIsEnabled();
        $dataArray['enabledAt'] = $data->getEnabledAt();
        $values = [];
        foreach ($data->getActivePlatforms() as $value) {
            $values[] = $value;
        }
        $dataArray['activePlatforms'] = $values;
        $values_1 = [];
        foreach ($data->getCountsByStatus() as $key => $value_1) {
            $values_1[$key] = $value_1;
        }
        $dataArray['countsByStatus'] = $values_1;
        $values_2 = [];
        foreach ($data->getCountsByReason() as $key_1 => $value_2) {
            $values_2[$key_1] = $value_2;
        }
        $dataArray['countsByReason'] = $values_2;
        $dataArray['createdAt'] = $data->getCreatedAt();
        $dataArray['updatedAt'] = $data->getUpdatedAt();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AdConversionMapping::class => false];
    }
}