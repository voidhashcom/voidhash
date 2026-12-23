<?php

namespace Voidhash\Resources;

use Voidhash\Exception\ApiException;
use Voidhash\Generated\Core\Client;
use Voidhash\Generated\Core\Model\CreateRedemptionBodyJsonEncoding;
use Voidhash\Generated\Core\Model\Redemption;
use Voidhash\Generated\Core\Model\RedemptionLink;
use Voidhash\Internal\PageCollector;
use Voidhash\Internal\ProjectScope;

/**
 * Links that hand what someone bought through your own Stripe checkout to the
 * person who opens them in the app, and who redeemed them.
 */
final class RedemptionsResource
{
    public function __construct(
        private readonly Client $core,
        private readonly ProjectScope $project,
    ) {
    }

    /**
     * Makes a one-time link for a paid Checkout Session of your own Stripe
     * account. It works for an hour. Every call makes another one, and the
     * first redeemed spends the rest.
     *
     * `email` comes back in webhooks, so your server can send a new link when
     * one expired; Voidhash sends no email. `answers` is handed to the app, up
     * to 8 KB as JSON. `isReissue` makes a link for a session that was already
     * redeemed: only for a buyer you have verified.
     *
     * @param array{
     *   stripeCheckoutSessionId: string,
     *   email?: string,
     *   answers?: array<string, mixed>,
     *   isReissue?: bool
     * } $params
     *
     * @throws ApiException with code `checkout_session_not_paid` until the session is paid, and
     *                      `checkout_session_redeemed` once its purchase was redeemed
     */
    public function create(array $params): RedemptionLink
    {
        $body = (new CreateRedemptionBodyJsonEncoding())->setStripeCheckoutSessionId($params['stripeCheckoutSessionId']);
        if (array_key_exists('email', $params)) {
            $body->setEmail($params['email']);
        }
        if (array_key_exists('answers', $params)) {
            $body->setAnswers($params['answers']);
        }
        if (array_key_exists('isReissue', $params)) {
            $body->setIsReissue($params['isReissue']);
        }

        return $this->core->redemptionsCreate($this->project->id(), $body) ?? throw ApiException::unexpectedResponse();
    }

    /**
     * The web purchases a link was made for, newest first, with who redeemed
     * them and when. Name a person by one of their ids, not both.
     *
     * @param array{personId?: string, distinctId?: string, stripeCheckoutSessionId?: string} $params
     *
     * @return list<Redemption>
     */
    public function list(array $params = []): array
    {
        $projectId = $this->project->id();

        return PageCollector::collect(
            fn (array $query) => $this->core->redemptionsList($projectId, $query + $params),
        );
    }

    /**
     * One redemption: whether it was redeemed, when and by whom.
     *
     * @throws ApiException with code `redemption_not_found` for an unknown one
     */
    public function get(string $redemptionId): Redemption
    {
        return $this->core->redemptionsGet($this->project->id(), $redemptionId) ?? throw ApiException::unexpectedResponse();
    }
}
