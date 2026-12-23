<?php

namespace Voidhash\Resources;

use Voidhash\Exception\ApiException;
use Voidhash\Generated\Core\Client;
use Voidhash\Generated\Core\Model\AdConversionMapping;
use Voidhash\Generated\Core\Model\CreateAdConversionMappingBody;
use Voidhash\Generated\Core\Model\UpdateAdConversionMappingBody;
use Voidhash\Internal\PageCollector;
use Voidhash\Internal\ProjectScope;

/**
 * Your own events that are sent to ad networks as conversions, for people who
 * allow ad data sharing.
 */
final class AdConversionMappingsResource
{
    public function __construct(
        private readonly Client $core,
        private readonly ProjectScope $project,
    ) {
    }

    /**
     * Every mapping, with what became of its last seven days of events.
     *
     * @return list<AdConversionMapping>
     */
    public function list(): array
    {
        $projectId = $this->project->id();

        return PageCollector::collect(fn (array $query) => $this->core->adConversionMappingsList($projectId, $query));
    }

    public function get(string $mappingId): AdConversionMapping
    {
        return $this->core->adConversionMappingsGet($this->project->id(), $mappingId) ?? throw ApiException::unexpectedResponse();
    }

    /**
     * Sends an event from now on, never earlier ones. A retry with the same
     * `$idempotencyKey` returns the mapping the first request created.
     */
    public function create(CreateAdConversionMappingBody $mapping, ?string $idempotencyKey = null): AdConversionMapping
    {
        $headers = $idempotencyKey === null ? [] : ['idempotency-key' => $idempotencyKey];

        return $this->core->adConversionMappingsCreate($this->project->id(), $mapping, $headers)
            ?? throw ApiException::unexpectedResponse();
    }

    /**
     * Changes the settings that were set, for later events. Turning a mapping
     * off drops its waiting events; turning it on again starts from now.
     */
    public function update(string $mappingId, UpdateAdConversionMappingBody $changes): AdConversionMapping
    {
        return $this->core->adConversionMappingsUpdate($this->project->id(), $mappingId, $changes)
            ?? throw ApiException::unexpectedResponse();
    }

    /** Stops sending the event and drops what is waiting. */
    public function delete(string $mappingId): void
    {
        $this->core->adConversionMappingsDelete($this->project->id(), $mappingId);
    }
}
