<?php

namespace Voidhash\Resources;

use Voidhash\Exception\ApiException;
use Voidhash\Generated\Core\Client;
use Voidhash\Generated\Core\Model\PersonRefundPreference;
use Voidhash\Generated\Core\Model\RefundRequest;
use Voidhash\Generated\Core\Model\SetRefundPreferenceBodyJsonEncoding;
use Voidhash\Internal\PageCollector;
use Voidhash\Internal\ProjectScope;

/**
 * Refunds people asked the App Store for, and what it is told about one
 * person's requests. A person is named by exactly one of `personId` or
 * `distinctId`.
 */
final class RefundRequestsResource
{
    public function __construct(
        private readonly Client $core,
        private readonly ProjectScope $project,
    ) {
    }

    /**
     * The refund requests, newest first, with what the store was told and what
     * it decided: one person's when they are named, else everyone's.
     *
     * @param array{personId?: string, distinctId?: string} $person
     *
     * @return list<RefundRequest>
     */
    public function list(array $person = []): array
    {
        $projectId = $this->project->id();

        return PageCollector::collect(
            fn (array $query) => $this->core->refundRequestsList($projectId, $query + $person),
        );
    }

    /**
     * What was set for a person's refund requests; its preference is null when
     * the project's policies decide.
     *
     * @param array{personId?: string, distinctId?: string} $person
     *
     * @throws ApiException with code `person_not_found` for an unknown or erased person
     */
    public function getPreference(array $person): PersonRefundPreference
    {
        return $this->core->refundRequestsGetPreference($this->project->id(), $person) ?? throw ApiException::unexpectedResponse();
    }

    /**
     * Sets what the store is told about a person's refund requests, whatever
     * the project's policies say. It applies to requests not decided yet, never
     * replaces the person's consent, and does nothing while answering is off.
     *
     * @param array{
     *   personId?: string,
     *   distinctId?: string,
     *   preference: 'grant'|'decline'|'grant_prorated'|'none'
     * } $params
     *
     * @throws ApiException with code `person_not_found` for an unknown or erased person
     */
    public function setPreference(array $params): PersonRefundPreference
    {
        $body = (new SetRefundPreferenceBodyJsonEncoding())->setPreference($params['preference']);
        if (array_key_exists('personId', $params)) {
            $body->setPersonId($params['personId']);
        }
        if (array_key_exists('distinctId', $params)) {
            $body->setDistinctId($params['distinctId']);
        }

        return $this->core->refundRequestsSetPreference($this->project->id(), $body) ?? throw ApiException::unexpectedResponse();
    }

    /**
     * Removes what was set for a person, so the project's policies decide
     * again. Clearing what isn't set changes nothing.
     *
     * @param array{personId?: string, distinctId?: string} $person
     *
     * @throws ApiException with code `person_not_found` for an unknown or erased person
     */
    public function clearPreference(array $person): void
    {
        $this->core->refundRequestsClearPreference($this->project->id(), $person);
    }
}
