<?php

namespace Voidhash\Resources;

use Voidhash\Generated\Core\Client;
use Voidhash\Generated\Core\Model\LocationJsonEncoding;
use Voidhash\Internal\PageCollector;
use Voidhash\Internal\ProjectScope;

final class FlowsResource
{
    public function __construct(
        private readonly Client $core,
        private readonly ProjectScope $project,
    ) {
    }

    /** @return list<LocationJsonEncoding> */
    public function locations(): array
    {
        $projectId = $this->project->id();

        return PageCollector::collect(fn (array $query) => $this->core->locationsList($projectId, $query));
    }
}
