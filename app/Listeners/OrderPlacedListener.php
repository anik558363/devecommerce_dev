<?php

namespace App\Listeners;

use App\Events\OrderPlacedEvent;
use App\Traits\EmailTemplateTrait;
use App\Traits\PushNotificationTrait;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderPlacedListener implements ShouldQueue
{
    use InteractsWithQueue, PushNotificationTrait, EmailTemplateTrait;

    public int $tries = 3;
    public int $timeout = 30;
    public array $backoff = [10, 60, 180];

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderPlacedEvent $event): void
    {
        if ($event->email) {
            $this->sendMail($event);
        }
        if ($event->notification) {
            $this->sendNotification($event);
        }

    }

    private function sendMail(OrderPlacedEvent $event): void
    {
        $email = $event->email;
        $data = $event->data;
        try {
            $this->sendingMail(sendMailTo: $email, userType: $data['userType'], templateName: $data['templateName'], data: $data);
        } catch (\Throwable $exception) {
            Log::error('OrderPlacedListener mail failed', [
                'email' => $email,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    private function sendNotification(OrderPlacedEvent $event): void
    {
        $key = $event->notification->key;
        $type = $event->notification->type;
        $order = $event->notification->order;
        $this->sendOrderNotification(key: $key, type: $type, order: $order);
    }

    public function failed(OrderPlacedEvent $event, \Throwable $exception): void
    {
        Log::error('OrderPlacedListener job failed', [
            'email' => $event->email,
            'error' => $exception->getMessage(),
        ]);
    }
}
