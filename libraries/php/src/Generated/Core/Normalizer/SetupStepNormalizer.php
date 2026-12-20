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
class SetupStepNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SetupStep::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SetupStep::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SetupStep();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isRequired', $data) && \is_int($data['isRequired'])) {
            $data['isRequired'] = (bool) $data['isRequired'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('group', $data)) {
            $object->setGroup($data['group']);
        }
        if (\array_key_exists('quest', $data)) {
            $object->setQuest($data['quest']);
        }
        if (\array_key_exists('title', $data)) {
            $object->setTitle($data['title']);
        }
        if (\array_key_exists('name', $data)) {
            $object->setName($data['name']);
        }
        if (\array_key_exists('instruction', $data)) {
            $object->setInstruction($data['instruction']);
        }
        if (\array_key_exists('state', $data)) {
            $object->setState($data['state']);
        }
        if (\array_key_exists('isRequired', $data)) {
            $object->setIsRequired($data['isRequired']);
        }
        if (\array_key_exists('blockers', $data)) {
            $values = [];
            foreach ($data['blockers'] as $value) {
                $values[] = $value;
            }
            $object->setBlockers($values);
        }
        if (\array_key_exists('evidence', $data)) {
            $values_1 = [];
            foreach ($data['evidence'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setEvidence($values_1);
        }
        if (\array_key_exists('revision', $data)) {
            $object->setRevision($data['revision']);
        }
        if (\array_key_exists('confirmation', $data) && $data['confirmation'] !== null) {
            $object->setConfirmation($data['confirmation']);
        }
        elseif (\array_key_exists('confirmation', $data) && $data['confirmation'] === null) {
            $object->setConfirmation(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['group'] = $data->getGroup();
        $dataArray['quest'] = $data->getQuest();
        $dataArray['title'] = $data->getTitle();
        $dataArray['name'] = $data->getName();
        $dataArray['instruction'] = $data->getInstruction();
        $dataArray['state'] = $data->getState();
        $dataArray['isRequired'] = $data->getIsRequired();
        $values = [];
        foreach ($data->getBlockers() as $value) {
            $values[] = $value;
        }
        $dataArray['blockers'] = $values;
        $values_1 = [];
        foreach ($data->getEvidence() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['evidence'] = $values_1;
        $dataArray['revision'] = $data->getRevision();
        $dataArray['confirmation'] = $data->getConfirmation();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SetupStep::class => false];
    }
}