<?php

namespace Voidhash\Resources;

use Voidhash\Exception\ApiException;
use Voidhash\Generated\Core\Client;
use Voidhash\Generated\Core\Model\CreatePersonBodyJsonEncoding;
use Voidhash\Generated\Core\Model\PersonEntitlementJsonEncoding;
use Voidhash\Generated\Core\Model\PersonJsonEncoding;
use Voidhash\Generated\Core\Model\PersonOperationsJsonEncoding;
use Voidhash\Generated\Core\Model\UpdatePersonBodyJsonEncoding;
use Voidhash\Internal\PageCollector;
use Voidhash\Internal\ProjectScope;

final class PersonsResource
{
    public readonly EntitlementsResource $entitlements;

    public function __construct(
        private readonly Client $core,
        private readonly ProjectScope $project,
    ) {
        $this->entitlements = new EntitlementsResource($core, $project);
    }

    /**
     * Creates a person for a distinct id, or writes the given email and name
     * onto the person who already has it.
     */
    public function create(CreatePersonBodyJsonEncoding $params): PersonJsonEncoding
    {
        return $this->core->personsCreate($this->project->id(), $params) ?? throw ApiException::unexpectedResponse();
    }

    /** @return list<PersonJsonEncoding> */
    public function list(): array
    {
        $projectId = $this->project->id();

        return PageCollector::collect(fn (array $query) => $this->core->personsList($projectId, $query));
    }

    /** @throws ApiException with code `person_not_found` for an unknown or erased person */
    public function get(string $personId): PersonJsonEncoding
    {
        return $this->core->personsGet($this->project->id(), $personId) ?? throw ApiException::unexpectedResponse();
    }

    /** The person with this distinct id, or null when Voidhash has never seen it. */
    public function getByDistinctId(string $distinctId): ?PersonJsonEncoding
    {
        $persons = $this->core->personsList($this->project->id(), ['distinctId' => $distinctId])
            ?? throw ApiException::unexpectedResponse();

        return $persons->getData()[0] ?? null;
    }

    /**
     * Writes profile fields and traits for the person with the given distinct
     * id, creating the person when the distinct id is new.
     *
     * Traits describe the person and persist across events, so a fact like a
     * subscription plan belongs here rather than repeated on every event's
     * properties.
     *
     * @param array{
     *   distinctId: string,
     *   email?: string|null,
     *   name?: string|null,
     *   setOnce?: array<string, mixed>,
     *   traits?: array<string, mixed>
     * } $params
     */
    public function setAttributes(array $params): PersonJsonEncoding
    {
        $projectId = $this->project->id();
        $person = $this->getByDistinctId($params['distinctId']);
        if ($person === null) {
            $create = (new CreatePersonBodyJsonEncoding())->setDistinctId($params['distinctId']);
            if (array_key_exists('email', $params)) {
                $create->setEmail($params['email']);
            }
            if (array_key_exists('name', $params)) {
                $create->setName($params['name']);
            }
            $person = $this->core->personsCreate($projectId, $create) ?? throw ApiException::unexpectedResponse();
        }

        $update = new UpdatePersonBodyJsonEncoding();
        if (array_key_exists('email', $params)) {
            $update->setEmail($params['email']);
        }
        if (array_key_exists('name', $params)) {
            $update->setName($params['name']);
        }
        if (array_key_exists('setOnce', $params)) {
            $update->setSetOnce($params['setOnce']);
        }
        if (array_key_exists('traits', $params)) {
            $update->setTraits($params['traits']);
        }

        return $this->core->personsUpdate($projectId, $person->getId(), $update) ?? throw ApiException::unexpectedResponse();
    }

    /**
     * Changes the attributes of the person with the given distinct id by what
     * they hold, creating the person when the distinct id is new. The whole
     * call applies or none of it, and each attribute can be named once in it.
     *
     * - `set` sets attributes, whatever they hold; `email` and `name` set the person's own.
     * - `setOnce` sets them only while the person has no value for them.
     * - `increment` adds to numbers; a number the person does not have starts at 0.
     * - `addToList` and `removeFromList` change lists of text.
     * - `unset` removes attributes.
     *
     * Every call counts, so name it with `$operationId` before you retry it:
     * the same id changes nothing more for 90 days.
     *
     * @param array{
     *   set?: array<string, string|int|float|bool|null>,
     *   setOnce?: array<string, string|int|float|bool|null>,
     *   increment?: array<string, int|float>,
     *   addToList?: array<string, list<string>>,
     *   removeFromList?: array<string, list<string>>,
     *   unset?: list<string>
     * } $operations
     *
     * @throws ApiException with code `operations_refused` for a change that does not fit, such as
     *   adding to a number where the person has text
     */
    public function update(string $distinctId, array $operations, ?string $operationId = null): PersonJsonEncoding
    {
        $change = new PersonOperationsJsonEncoding();
        foreach ($operations as $kind => $values) {
            match ($kind) {
                'set' => $change->setSet($values),
                'setOnce' => $change->setSetOnce($values),
                'increment' => $change->setIncrement($values),
                'addToList' => $change->setAddToList($values),
                'removeFromList' => $change->setRemoveFromList($values),
                'unset' => $change->setUnset($values),
                default => throw new \InvalidArgumentException("There is no person operation \"{$kind}\"."),
            };
        }
        $update = (new UpdatePersonBodyJsonEncoding())->setOperations($change);
        if ($operationId !== null) {
            $update->setOperationId($operationId);
        }

        $person = $this->getByDistinctId($distinctId)
            ?? $this->create((new CreatePersonBodyJsonEncoding())->setDistinctId($distinctId));

        return $this->core->personsUpdate($this->project->id(), $person->getId(), $update) ?? throw ApiException::unexpectedResponse();
    }

    /**
     * The person's entitlements: one per perk they can use now, including the
     * access of persons merged into them.
     *
     * @return list<PersonEntitlementJsonEncoding>
     *
     * @throws ApiException with code `person_not_found` for an unknown or erased person
     */
    public function getEntitlements(string $personId): array
    {
        $projectId = $this->project->id();

        return PageCollector::collect(
            fn (array $query) => $this->core->personsListEntitlements($projectId, $personId, $query),
        );
    }
}
