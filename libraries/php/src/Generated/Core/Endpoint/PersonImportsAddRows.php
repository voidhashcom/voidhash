<?php

namespace Voidhash\Generated\Core\Endpoint;

class PersonImportsAddRows extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $projectId;
    protected $importId;
    /**
     * Adds up to 1,000 rows of the file to an import still `uploading`, each for the line it came from, and records that every line through `throughRow` was sent. A row for a line the import holds already is kept as it was, so a request that may not have arrived can be sent again. Rows are checked when they are applied, so a row that breaks the rules fails alone and the import's report says why. Fails with `invalid_request` for a row over 16 KiB or past `throughRow`, with `conflict` (`person_import_closed`) once the import was concluded or ended, and with `conflict` (`person_import_row_limit`) past 1,000,000 rows.
     * @param string $projectId The project's id, `proj_...`. A secret key works only in the project it belongs to.
     * @param string $importId The import's id, `person_import_...`.
     * @param \Voidhash\Generated\Core\Model\AddPersonImportRowsBody $requestBody
     */
    public function __construct(string $projectId, string $importId, \Voidhash\Generated\Core\Model\AddPersonImportRowsBody $requestBody)
    {
        $this->projectId = $projectId;
        $this->importId = $importId;
        $this->body = $requestBody;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{projectId}', '{importId}'], [$this->projectId, $this->importId], '/api/v1/projects/{projectId}/person-imports/{importId}/rows');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\AddPersonImportRowsBody) {
            return [['Content-Type' => ['application/json']], $serializer->serialize($this->body, 'json')];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsForbiddenException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsConflictException
     * @throws \Voidhash\Generated\Core\Exception\PersonImportsAddRowsInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\PersonImport
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PersonImport', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonImportsAddRowsBadRequestException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InvalidRequestErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonImportsAddRowsUnauthorizedException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\UnauthenticatedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonImportsAddRowsForbiddenException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\PermissionDeniedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonImportsAddRowsNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\NotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonImportsAddRowsConflictException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ConflictErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\PersonImportsAddRowsInternalServerErrorException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\InternalErrorJsonEncoding', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['secretKey', 'cliToken'];
    }
}