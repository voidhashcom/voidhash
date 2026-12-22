<?php

namespace Voidhash\Generated\Core\Endpoint;

class SdkSetPushTopic extends \Voidhash\Generated\Core\Runtime\Client\BaseEndpoint implements \Voidhash\Generated\Core\Runtime\Client\Endpoint
{
    protected $topicId;
    /**
     * Subscribes the person `x-distinct-id` names to a push topic or unsubscribes them, creating an anonymous person when there is none, and returns the topic as they have it now. Repeating a choice is safe. The latest choice counts, by `chosenAt`, so one a device reports late does not undo a newer one. Fails with `Api/PushTopicNotFoundError` when the app has no such topic or it is archived.
     * @param string $topicId The topic's id, `push_topic_...`.
     * @param \Voidhash\Generated\Core\Model\SdkSetPushTopicBodyJsonEncoding $requestBody
     * @param array{
     *    "x-distinct-id": string, //The distinct id of the end user the request acts for: the anonymous `vh_anon_…` id the SDK generated, or the id the app identified them with. At most 255 characters.
     *    "x-distinct-id-encoding"?: string, //`percent` when `x-distinct-id` holds the RFC 3986 percent-encoded UTF-8 form of an id that is not printable ASCII; leave it out when the header holds the id as is.
     *    "x-identity-token"?: string, //The identity token your backend signed for the end user in `x-distinct-id` (on `identify`, for the one in the body), or `pending` while the app waits for one. Needed for identified people where the app enforces identity tokens; anonymous ids never need it.
     *    "x-publishable-key": string, //The project's publishable key, `vh_pk_…`. A test key, `vh_pk_test_…`, works with store sandbox and test purchases.
     *    "x-client-bundle-id": string, //The app's bundle id on iOS or package name on Android, which picks the project's store configuration for purchases and promotional offers.
     *    "x-client-locale"?: string, //The end user's most preferred locale, such as `en-US`.
     *    "x-client-version"?: string, //The app's version, such as `2.4.1`.
     *    "x-is-backgrounded": string, //`true` when the app sent the request from the background, otherwise `false`.
     *    "x-is-debug-build": string, //`true` when the app is a debug build, otherwise `false`. Only debug builds can make simulated development purchases.
     *    "x-nonce"?: string, //A random id, new for every request, such as a lowercase UUID.
     *    "x-observer-mode": string, //`true` when the SDK runs in observer mode: another billing integration owns purchases and the SDK only reports them. Otherwise `false`.
     *    "x-platform": string, //The platform the app runs on, such as `ios`, `android` or `web`. Records where a new person signed up.
     *    "x-platform-brand"?: string, //The device's manufacturer, such as `Apple` or `Google`.
     *    "x-platform-device"?: string, //The device's model, such as `iPhone15,2`; in a browser, its `navigator.platform`.
     *    "x-platform-flavor": string, //`native` in an app, `browser` in a web page.
     *    "x-platform-flavor-version"?: string, //The version of the app hosting the SDK; native SDKs send the app's version, the web SDK leaves it out.
     *    "x-platform-version"?: string, //The operating system's version, such as `17.4`; in a browser, its user agent.
     *    "x-preferred-locales"?: string, //The end user's preferred locales, most preferred first, separated by commas, such as `en-US,de-DE`.
     *    "x-sdk": string, //The SDK making the request: `ios`, `android`, `react-native`, `nitro-ui` or `web`. A native SDK driven by another reports the outer one, such as `react-native` or `nitro-ui`.
     *    "x-sdk-version": string, //The version of the SDK making the request, such as `1.4.0`.
     *    "x-storefront"?: string, //The app store storefront (country) the end user buys from, when the SDK knows it.
     * } $headerParameters
     */
    public function __construct(string $topicId, \Voidhash\Generated\Core\Model\SdkSetPushTopicBodyJsonEncoding $requestBody, array $headerParameters = [])
    {
        $this->topicId = $topicId;
        $this->body = $requestBody;
        $this->headerParameters = $headerParameters;
    }
    use \Voidhash\Generated\Core\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{topicId}'], [$this->topicId], '/api/v1/sdk/push-topics/{topicId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Voidhash\Generated\Core\Model\SdkSetPushTopicBodyJsonEncoding) {
            return [['Content-Type' => ['application/json']], $serializer->serialize($this->body, 'json')];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['x-distinct-id', 'x-distinct-id-encoding', 'x-identity-token', 'x-publishable-key', 'x-client-bundle-id', 'x-client-locale', 'x-client-version', 'x-is-backgrounded', 'x-is-debug-build', 'x-nonce', 'x-observer-mode', 'x-platform', 'x-platform-brand', 'x-platform-device', 'x-platform-flavor', 'x-platform-flavor-version', 'x-platform-version', 'x-preferred-locales', 'x-sdk', 'x-sdk-version', 'x-storefront']);
        $optionsResolver->setRequired(['x-distinct-id', 'x-publishable-key', 'x-client-bundle-id', 'x-is-backgrounded', 'x-is-debug-build', 'x-observer-mode', 'x-platform', 'x-platform-flavor', 'x-sdk', 'x-sdk-version']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('x-distinct-id', ['string']);
        $optionsResolver->addAllowedTypes('x-distinct-id-encoding', ['string']);
        $optionsResolver->addAllowedTypes('x-identity-token', ['string']);
        $optionsResolver->addAllowedTypes('x-publishable-key', ['string']);
        $optionsResolver->addAllowedTypes('x-client-bundle-id', ['string']);
        $optionsResolver->addAllowedTypes('x-client-locale', ['string']);
        $optionsResolver->addAllowedTypes('x-client-version', ['string']);
        $optionsResolver->addAllowedTypes('x-is-backgrounded', ['string']);
        $optionsResolver->addAllowedTypes('x-is-debug-build', ['string']);
        $optionsResolver->addAllowedTypes('x-nonce', ['string']);
        $optionsResolver->addAllowedTypes('x-observer-mode', ['string']);
        $optionsResolver->addAllowedTypes('x-platform', ['string']);
        $optionsResolver->addAllowedTypes('x-platform-brand', ['string']);
        $optionsResolver->addAllowedTypes('x-platform-device', ['string']);
        $optionsResolver->addAllowedTypes('x-platform-flavor', ['string']);
        $optionsResolver->addAllowedTypes('x-platform-flavor-version', ['string']);
        $optionsResolver->addAllowedTypes('x-platform-version', ['string']);
        $optionsResolver->addAllowedTypes('x-preferred-locales', ['string']);
        $optionsResolver->addAllowedTypes('x-sdk', ['string']);
        $optionsResolver->addAllowedTypes('x-sdk-version', ['string']);
        $optionsResolver->addAllowedTypes('x-storefront', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Voidhash\Generated\Core\Exception\SdkSetPushTopicBadRequestException
     * @throws \Voidhash\Generated\Core\Exception\SdkSetPushTopicUnauthorizedException
     * @throws \Voidhash\Generated\Core\Exception\SdkSetPushTopicNotFoundException
     * @throws \Voidhash\Generated\Core\Exception\SdkSetPushTopicTooManyRequestsException
     * @throws \Voidhash\Generated\Core\Exception\SdkSetPushTopicInternalServerErrorException
     *
     * @return null|\Voidhash\Generated\Core\Model\SdkPushTopicJsonEncoding
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Voidhash\Generated\Core\Model\SdkPushTopicJsonEncoding', 'json');
        }
        if (is_null($contentType) === false && (400 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\SdkSetPushTopicBadRequestException($response);
        }
        if (is_null($contentType) === false && (401 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\SdkSetPushTopicUnauthorizedException($response);
        }
        if (is_null($contentType) === false && (404 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\SdkSetPushTopicNotFoundException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ApiPushTopicNotFoundErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (429 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\SdkSetPushTopicTooManyRequestsException($serializer->deserialize($body, 'Voidhash\Generated\Core\Model\ApiSdkRateLimitedErrorJsonEncoding', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && mb_strpos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Voidhash\Generated\Core\Exception\SdkSetPushTopicInternalServerErrorException($response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['publishableKey', 'secretKey'];
    }
}