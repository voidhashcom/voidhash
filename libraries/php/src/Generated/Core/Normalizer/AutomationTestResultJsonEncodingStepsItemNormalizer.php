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
class AutomationTestResultJsonEncodingStepsItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AutomationTestResultJsonEncodingStepsItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AutomationTestResultJsonEncodingStepsItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AutomationTestResultJsonEncodingStepsItem();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('stepId', $data)) {
            $object->setStepId($data['stepId']);
        }
        if (\array_key_exists('stepType', $data)) {
            $object->setStepType($data['stepType']);
        }
        if (\array_key_exists('visit', $data)) {
            $object->setVisit($data['visit']);
        }
        if (\array_key_exists('round', $data) && $data['round'] !== null) {
            $object->setRound($data['round']);
        }
        elseif (\array_key_exists('round', $data) && $data['round'] === null) {
            $object->setRound(null);
        }
        if (\array_key_exists('exit', $data) && $data['exit'] !== null) {
            $object->setExit($data['exit']);
        }
        elseif (\array_key_exists('exit', $data) && $data['exit'] === null) {
            $object->setExit(null);
        }
        if (\array_key_exists('result', $data)) {
            $values = new \ArrayObject([], \ArrayObject::ARRAY_AS_PROPS);
            foreach ($data['result'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setResult($values);
        }
        if (\array_key_exists('summary', $data)) {
            $object->setSummary($data['summary']);
        }
        if (\array_key_exists('action', $data) && $data['action'] !== null) {
            $object->setAction($this->denormalizer->denormalize($data['action'], \Voidhash\Generated\Core\Model\AutomationTestResultJsonEncodingStepsItemAction::class, 'json', $context));
        }
        elseif (\array_key_exists('action', $data) && $data['action'] === null) {
            $object->setAction(null);
        }
        if (\array_key_exists('waitSeconds', $data) && $data['waitSeconds'] !== null) {
            $object->setWaitSeconds($data['waitSeconds']);
        }
        elseif (\array_key_exists('waitSeconds', $data) && $data['waitSeconds'] === null) {
            $object->setWaitSeconds(null);
        }
        if (\array_key_exists('waitsFor', $data) && $data['waitsFor'] !== null) {
            $object->setWaitsFor($data['waitsFor']);
        }
        elseif (\array_key_exists('waitsFor', $data) && $data['waitsFor'] === null) {
            $object->setWaitsFor(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['stepId'] = $data->getStepId();
        $dataArray['stepType'] = $data->getStepType();
        $dataArray['visit'] = $data->getVisit();
        $dataArray['round'] = $data->getRound();
        $dataArray['exit'] = $data->getExit();
        $values = [];
        foreach ($data->getResult() as $key => $value) {
            $values[$key] = $value;
        }
        $dataArray['result'] = $values;
        $dataArray['summary'] = $data->getSummary();
        $dataArray['action'] = $this->normalizer->normalize($data->getAction(), 'json', $context);
        $dataArray['waitSeconds'] = $data->getWaitSeconds();
        $dataArray['waitsFor'] = $data->getWaitsFor();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AutomationTestResultJsonEncodingStepsItem::class => false];
    }
}