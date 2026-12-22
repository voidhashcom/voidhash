<?php

namespace Voidhash\Generated\EventCapture\Exception;

class EventCaptureCaptureBadRequestException extends BadRequestException
{
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(?\Psr\Http\Message\ResponseInterface $response = null)
    {
        parent::__construct('CaptureInvalidRequestError | CaptureIdentityTokenRequiredError');
        $this->response = $response;
    }
    public function getResponse(): ?\Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}