package voidhash

import (
	"context"
	"net/http"

	"github.com/voidhashcom/voidhash/libraries/go/api"
)

// NotificationsService sends server-to-server push notifications.
type NotificationsService struct {
	client *Client
}

// Send delivers a push notification to the devices of the persons and
// distinct ids it names or of the people in a cohort, now or at SendAt. It answers once the send is accepted; deliveries
// continue in the background. Distinct ids that name no person are reported
// in UnresolvedDistinctIds rather than refused.
//
// SaveToInbox also keeps the message in each person's inbox in the app, also
// for people without a device. With IsInboxOnly it goes only there.
func (s *NotificationsService) Send(ctx context.Context, notification Notification) (*SendNotificationResponse, error) {
	return s.send(ctx, notification, nil)
}

// SendWithIdempotencyKey is [NotificationsService.Send] made safe to retry:
// sending again with the same key returns the first send instead of notifying
// anyone twice.
func (s *NotificationsService) SendWithIdempotencyKey(ctx context.Context, notification Notification, idempotencyKey string) (*SendNotificationResponse, error) {
	return s.send(ctx, notification, &api.PushNotificationsCreateParams{IdempotencyKey: &idempotencyKey})
}

// Cancel calls off a notification that is still scheduled, so nobody gets it.
// It fails with the code `push_notification_not_scheduled` once it is being
// sent or was sent.
func (s *NotificationsService) Cancel(ctx context.Context, id string) (*SentNotification, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	cancelled := &SentNotification{}
	err = s.client.call(cancelled, func() (*http.Response, error) {
		return s.client.core.PushNotificationsCancel(ctx, projectID, id)
	})
	return cancelled, err
}

func (s *NotificationsService) send(ctx context.Context, notification Notification, params *api.PushNotificationsCreateParams) (*SendNotificationResponse, error) {
	projectID, err := s.client.project(ctx)
	if err != nil {
		return nil, err
	}
	response := &SendNotificationResponse{}
	err = s.client.call(response, func() (*http.Response, error) {
		return s.client.core.PushNotificationsCreate(ctx, projectID, params, notification)
	})
	return response, err
}
