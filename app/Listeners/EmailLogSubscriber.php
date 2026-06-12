<?php

namespace App\Listeners;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Spatie\Activitylog\Facades\Activity;

class EmailLogSubscriber
{
    /**
     * Handle the message sending event.
     */
    public function handleMessageSending(MessageSending $event): void
    {
        $message = $event->message;
        $subject = $message->getSubject();
        
        $toAddresses = [];
        foreach ($message->getTo() as $address) {
            $toAddresses[] = $address->getAddress();
        }

        Activity::causedByAnonymous()
            ->useLog('email')
            ->withProperties([
                'subject' => $subject,
                'to' => $toAddresses,
                'mailer' => config('mail.default'),
                'status' => 'sending',
            ])
            ->log('Attempting to send email: ' . $subject);
    }

    /**
     * Handle the message sent event.
     */
    public function handleMessageSent(MessageSent $event): void
    {
        $message = $event->message;
        $subject = $message->getSubject();
        
        $toAddresses = [];
        foreach ($message->getTo() as $address) {
            $toAddresses[] = $address->getAddress();
        }

        // Find the pending log to update it (avoid duplicate logs)
        $pendingLog = \Spatie\Activitylog\Models\Activity::where('log_name', 'email')
            ->where('description', 'Attempting to send email: ' . $subject)
            ->where('properties->status', 'sending')
            ->latest()
            ->first();

        if ($pendingLog) {
            $props = $pendingLog->properties->toArray();
            $props['status'] = 'sent';
            
            $pendingLog->update([
                'description' => 'Successfully sent email: ' . $subject,
                'properties' => $props,
            ]);
            return;
        }

        Activity::causedByAnonymous()
            ->useLog('email')
            ->withProperties([
                'subject' => $subject,
                'to' => $toAddresses,
                'mailer' => config('mail.default'),
                'status' => 'sent',
            ])
            ->log('Successfully sent email: ' . $subject);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     * @return void
     */
    public function subscribe($events): void
    {
        $events->listen(
            MessageSending::class,
            [EmailLogSubscriber::class, 'handleMessageSending']
        );

        $events->listen(
            MessageSent::class,
            [EmailLogSubscriber::class, 'handleMessageSent']
        );
    }
}
