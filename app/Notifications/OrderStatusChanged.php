<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Pedido {$this->order->code}: {$this->order->status->label()}")
            ->line("Tu pedido ahora está: {$this->order->status->label()}.")
            ->action('Ver pedido', route('orders.show', $this->order));
    }
}
