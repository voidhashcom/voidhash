<?php

namespace Voidhash\Generated\Core\Exception;

class SdkSetPushTopicNotFoundException extends NotFoundException
{
    /**
     * @var \Voidhash\Generated\Core\Model\ApiPushTopicNotFoundErrorJsonEncoding
     */
    private $apiPushTopicNotFoundErrorJsonEncoding;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Voidhash\Generated\Core\Model\ApiPushTopicNotFoundErrorJsonEncoding $apiPushTopicNotFoundErrorJsonEncoding, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Api/PushTopicNotFoundError');
        $this->apiPushTopicNotFoundErrorJsonEncoding = $apiPushTopicNotFoundErrorJsonEncoding;
        $this->response = $response;
    }
    public function getApiPushTopicNotFoundErrorJsonEncoding(): \Voidhash\Generated\Core\Model\ApiPushTopicNotFoundErrorJsonEncoding
    {
        return $this->apiPushTopicNotFoundErrorJsonEncoding;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}