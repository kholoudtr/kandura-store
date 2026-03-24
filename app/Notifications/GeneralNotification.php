<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GeneralNotification extends Notification
// implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public $type;
    protected $relatedId;

    public function __construct($type ,$relatedId)
    {
        $this->type = $type;
        $this->relatedId = is_object($relatedId) ? $relatedId->id : $relatedId;

    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable): array
{
    $channels = [];

     if ($this->type && str_contains($this->type->methods, 'db')) {
        $channels[] = 'database';
    }


    return $channels;
}
    /**
     * Get the mail representation of the notification.
     */
    // public function toDatabase(object $notifiable): DatabaseMessage
    // {
    //     $body = $this->type->body;
    //     return new DatabaseMessage([
    //         'title' => $this->type->title,
    //         'body' => $body,
    //         'action' => $this->type->action,
    //         'event' => $this->type->event,
    //         'order_id' => $this->relatedId,
    //     ]);

    //     // return (new MailMessage)
    //     //     ->line('The introduction to the notification.')
    //     //     ->action('Notification Action', url('/'))
    //     //     ->line('Thank you for using our application!');
    // }

    public function toDatabase(object $notifiable): array
{
    return [
        'title'    => $this->type->title,
        'body'     => $this->type->body,
        'action'   => $this->type->action,
        'event'    => $this->type->event,
        'order_id' => $this->relatedId,
        'design_id' => $this->type->event == 'design created' ? $this->relatedId : null,
        ];
}

    public function toPush(object $notifiable)
    {
        $body = $this->type->body;
        return [
            'title' => $this->type->title,
            'body' => $body
        ];
    }

    // public function replacePlaceholders($text)
    // {
    //     if(!$this->model) return $text;

    //     if(isset($this->model->id)){
    //         $text = str_replace('{order_id}',$this->model->id,$text);
    //         $text = str_replace('{design_id}',$this->model->id,$text);
    //     }
    //      if(isset($this->model->status)){
    //     $text = str_replace('{status}', $this->model->status, $text);
    // }
    //     return $text;
    // }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title'     => $this->type->title ?? 'No Title',
            'body'      => $this->type->body ?? '',
            'action'    => $this->type->action ?? null,
            'event'     => $this->type->event ?? 'general',
            'order_id'  => $this->relatedId,
            'design_id' => (isset($this->type->event) && $this->type->event == 'design created') ? $this->relatedId : null,
        ];
    }
}
