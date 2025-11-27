<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;
    protected $type;

    /**
     * Create a new notification instance.
     *
     * @param $booking
     * @param $type
     */
    public function __construct($booking, $type)
    {
        $this->booking = $booking;
        $this->type = $type;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $message = '';

        if ($this->type === 'accepted') {
            $message = "Your booking for the property '{$this->booking->property->name}' has been accepted.";
        } elseif ($this->type === 'rejected') {
            $message = "Your booking for the property '{$this->booking->property->name}' has been rejected.";
        } elseif ($this->type === 'pending') {
            $message = "A new booking for your property '{$this->booking->property->name}' is pending approval.";
        }

        return (new MailMessage)
            ->subject("Booking {$this->type}")
            ->line($message)
            ->line("Booking Dates: {$this->booking->start_date} to {$this->booking->end_date}")
            ->action('View Booking', url('/bookings/dashboard'));
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toDatabase($notifiable)
    {
        return [
            'property_name' => $this->booking->property->name,
            'status' => $this->type,
            'start_date' => $this->booking->start_date,
            'end_date' => $this->booking->end_date,
            'client_name' => $this->booking->client->name ?? 'Unknown Client',
        ];
    }
}
