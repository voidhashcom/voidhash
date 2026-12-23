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
class CreateAdConversionMappingBodyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\CreateAdConversionMappingBody::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\CreateAdConversionMappingBody::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\CreateAdConversionMappingBody();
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
        if (\array_key_exists('isEnabled', $data) && $data['isEnabled'] !== null) {
            $object->setIsEnabled($data['isEnabled']);
        }
        elseif (\array_key_exists('isEnabled', $data) && $data['isEnabled'] === null) {
            $object->setIsEnabled(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['event'] = $data->getEvent();
        $dataArray['network'] = $data->getNetwork();
        $dataArray['sendAs'] = $data->getSendAs();
        if ($data->isInitialized('valueProperty')) {
            $dataArray['valueProperty'] = $data->getValueProperty();
        }
        if ($data->isInitialized('currency')) {
            $dataArray['currency'] = $data->getCurrency();
        }
        if ($data->isInitialized('currencyProperty')) {
            $dataArray['currencyProperty'] = $data->getCurrencyProperty();
        }
        if ($data->isInitialized('isEnabled')) {
            $dataArray['isEnabled'] = $data->getIsEnabled();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\CreateAdConversionMappingBody::class => false];
    }
}