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
class SdkResolvedPaywallJsonEncodingProofNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncodingProof::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncodingProof::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncodingProof();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('keyId', $data)) {
            $object->setKeyId($data['keyId']);
        }
        if (\array_key_exists('organizationId', $data)) {
            $object->setOrganizationId($data['organizationId']);
        }
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('environment', $data)) {
            $object->setEnvironment($data['environment']);
        }
        if (\array_key_exists('requirements', $data)) {
            $object->setRequirements($data['requirements']);
        }
        if (\array_key_exists('experimentId', $data)) {
            $object->setExperimentId($data['experimentId']);
        }
        if (\array_key_exists('arm', $data)) {
            $object->setArm($data['arm']);
        }
        if (\array_key_exists('nonce', $data)) {
            $object->setNonce($data['nonce']);
        }
        if (\array_key_exists('issuedAt', $data)) {
            $object->setIssuedAt($data['issuedAt']);
        }
        if (\array_key_exists('expiresAt', $data)) {
            $object->setExpiresAt($data['expiresAt']);
        }
        if (\array_key_exists('epoch', $data)) {
            $object->setEpoch($data['epoch']);
        }
        if (\array_key_exists('release', $data)) {
            $object->setRelease($data['release']);
        }
        if (\array_key_exists('assignment', $data)) {
            $object->setAssignment($data['assignment']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['keyId'] = $data->getKeyId();
        $dataArray['organizationId'] = $data->getOrganizationId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['environment'] = $data->getEnvironment();
        $dataArray['requirements'] = $data->getRequirements();
        $dataArray['experimentId'] = $data->getExperimentId();
        $dataArray['arm'] = $data->getArm();
        $dataArray['nonce'] = $data->getNonce();
        $dataArray['issuedAt'] = $data->getIssuedAt();
        $dataArray['expiresAt'] = $data->getExpiresAt();
        $dataArray['epoch'] = $data->getEpoch();
        $dataArray['release'] = $data->getRelease();
        $dataArray['assignment'] = $data->getAssignment();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\SdkResolvedPaywallJsonEncodingProof::class => false];
    }
}