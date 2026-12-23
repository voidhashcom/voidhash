<?php

namespace Voidhash\Resources;

use Voidhash\Exception\ApiException;
use Voidhash\Generated\Core\Client;
use Voidhash\Generated\Core\Model\AcceptedPushNotificationJsonEncoding;
use Voidhash\Generated\Core\Model\CreatePushNotificationBodyJsonEncoding;
use Voidhash\Generated\Core\Model\PushNotificationJsonEncoding;
use Voidhash\Internal\ProjectScope;

final class NotificationsResource
{
    public function __construct(
        private readonly Client $core,
        private readonly ProjectScope $project,
    ) {
    }

    /**
     * Sends a push notification to the devices of the persons it names or of
     * the people in a cohort, now or at its `sendAt`. It is accepted at once
     * and delivered in the background; distinct ids that name no person come
     * back in `unresolvedDistinctIds`.
     *
     * `saveToInbox` also keeps the message in each person's inbox in the app,
     * also for people without a device. With `isInboxOnly` it goes only there.
     */
    public function send(CreatePushNotificationBodyJsonEncoding $notification): AcceptedPushNotificationJsonEncoding
    {
        return $this->core->pushNotificationsCreate($this->project->id(), $notification)
            ?? throw ApiException::unexpectedResponse();
    }

    /**
     * Calls off a notification that is still scheduled, so nobody gets it.
     *
     * @throws ApiException with code `push_notification_not_scheduled` once it is being sent or was sent
     */
    public function cancel(string $id): PushNotificationJsonEncoding
    {
        return $this->core->pushNotificationsCancel($this->project->id(), $id)
            ?? throw ApiException::unexpectedResponse();
    }
}
