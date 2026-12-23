<?php

namespace Voidhash\Generated\Core\Exception;

class SdkGetReferralNotFoundException extends NotFoundException
{
    /**
     * @var \Voidhash\Generated\Core\Model\ApiSdkReferralProgramNotFoundErrorJsonEncoding
     */
    private $apiSdkReferralProgramNotFoundErrorJsonEncoding;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Voidhash\Generated\Core\Model\ApiSdkReferralProgramNotFoundErrorJsonEncoding $apiSdkReferralProgramNotFoundErrorJsonEncoding, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Api/SdkReferralProgramNotFoundError');
        $this->apiSdkReferralProgramNotFoundErrorJsonEncoding = $apiSdkReferralProgramNotFoundErrorJsonEncoding;
        $this->response = $response;
    }
    public function getApiSdkReferralProgramNotFoundErrorJsonEncoding(): \Voidhash\Generated\Core\Model\ApiSdkReferralProgramNotFoundErrorJsonEncoding
    {
        return $this->apiSdkReferralProgramNotFoundErrorJsonEncoding;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}