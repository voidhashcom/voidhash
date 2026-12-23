<?php

namespace Voidhash\Resources;

use Voidhash\Exception\ApiException;
use Voidhash\Generated\Core\Client;
use Voidhash\Generated\Core\Model\ProjectSchemaResponseJsonEncoding;
use Voidhash\Generated\Core\Model\SchemaEventsJsonEncoding;
use Voidhash\Generated\Core\Model\SchemaVersionJsonEncoding;
use Voidhash\Internal\ProjectScope;

final class SchemaResource
{
    public function __construct(
        private readonly Client $core,
        private readonly ProjectScope $project,
    ) {
    }

    public function get(): ProjectSchemaResponseJsonEncoding
    {
        return $this->core->schemaGet($this->project->id()) ?? throw ApiException::unexpectedResponse();
    }

    public function version(): SchemaVersionJsonEncoding
    {
        return $this->core->schemaGetVersion($this->project->id()) ?? throw ApiException::unexpectedResponse();
    }

    /**
     * The events the project's apps sent in the last 90 days, with the types of their properties:
     * at most the 500 sent most.
     */
    public function events(): SchemaEventsJsonEncoding
    {
        return $this->core->schemaGetEvents($this->project->id()) ?? throw ApiException::unexpectedResponse();
    }
}
