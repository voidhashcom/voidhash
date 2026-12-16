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
class AppInstallNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Voidhash\Generated\Core\Model\AppInstall::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Voidhash\Generated\Core\Model\AppInstall::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Voidhash\Generated\Core\Model\AppInstall();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isReinstall', $data) && \is_int($data['isReinstall'])) {
            $data['isReinstall'] = (bool) $data['isReinstall'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('projectId', $data)) {
            $object->setProjectId($data['projectId']);
        }
        if (\array_key_exists('personId', $data)) {
            $object->setPersonId($data['personId']);
        }
        if (\array_key_exists('installId', $data)) {
            $object->setInstallId($data['installId']);
        }
        if (\array_key_exists('platform', $data)) {
            $object->setPlatform($data['platform']);
        }
        if (\array_key_exists('environment', $data)) {
            $object->setEnvironment($data['environment']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('firstOpenedAt', $data) && $data['firstOpenedAt'] !== null) {
            $object->setFirstOpenedAt($data['firstOpenedAt']);
        }
        elseif (\array_key_exists('firstOpenedAt', $data) && $data['firstOpenedAt'] === null) {
            $object->setFirstOpenedAt(null);
        }
        if (\array_key_exists('appVersion', $data) && $data['appVersion'] !== null) {
            $object->setAppVersion($data['appVersion']);
        }
        elseif (\array_key_exists('appVersion', $data) && $data['appVersion'] === null) {
            $object->setAppVersion(null);
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->setSource($data['source']);
        }
        elseif (\array_key_exists('source', $data) && $data['source'] === null) {
            $object->setSource(null);
        }
        if (\array_key_exists('adNetwork', $data) && $data['adNetwork'] !== null) {
            $object->setAdNetwork($data['adNetwork']);
        }
        elseif (\array_key_exists('adNetwork', $data) && $data['adNetwork'] === null) {
            $object->setAdNetwork(null);
        }
        if (\array_key_exists('touchedAt', $data) && $data['touchedAt'] !== null) {
            $object->setTouchedAt($data['touchedAt']);
        }
        elseif (\array_key_exists('touchedAt', $data) && $data['touchedAt'] === null) {
            $object->setTouchedAt(null);
        }
        if (\array_key_exists('uninstalledAt', $data) && $data['uninstalledAt'] !== null) {
            $object->setUninstalledAt($data['uninstalledAt']);
        }
        elseif (\array_key_exists('uninstalledAt', $data) && $data['uninstalledAt'] === null) {
            $object->setUninstalledAt(null);
        }
        if (\array_key_exists('isReinstall', $data)) {
            $object->setIsReinstall($data['isReinstall']);
        }
        if (\array_key_exists('suspicions', $data)) {
            $values = [];
            foreach ($data['suspicions'] as $value) {
                $values[] = $value;
            }
            $object->setSuspicions($values);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['projectId'] = $data->getProjectId();
        $dataArray['personId'] = $data->getPersonId();
        $dataArray['installId'] = $data->getInstallId();
        $dataArray['platform'] = $data->getPlatform();
        $dataArray['environment'] = $data->getEnvironment();
        $dataArray['status'] = $data->getStatus();
        $dataArray['firstOpenedAt'] = $data->getFirstOpenedAt();
        $dataArray['appVersion'] = $data->getAppVersion();
        $dataArray['source'] = $data->getSource();
        $dataArray['adNetwork'] = $data->getAdNetwork();
        $dataArray['touchedAt'] = $data->getTouchedAt();
        $dataArray['uninstalledAt'] = $data->getUninstalledAt();
        $dataArray['isReinstall'] = $data->getIsReinstall();
        $values = [];
        foreach ($data->getSuspicions() as $value) {
            $values[] = $value;
        }
        $dataArray['suspicions'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Voidhash\Generated\Core\Model\AppInstall::class => false];
    }
}