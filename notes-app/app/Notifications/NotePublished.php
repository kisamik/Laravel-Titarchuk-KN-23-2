<?php

namespace App\Notifications;

use App\Models\Note;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotePublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Note $note)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Створено нотатку «'.$this->note->title.'»')
            ->greeting('Вітаємо, '.$notifiable->name.'!')
            ->line('У вашому записнику з\'явилася нова нотатка.')
            ->line('Пріоритет: '.$this->note->priorityLabel());

        if ($this->note->deadline) {
            $mail->line('Дедлайн: '.$this->note->deadline->format('d.m.Y'));
        }

        return $mail->action('Переглянути нотатку', route('notes.show', $this->note))
            ->salutation('Ваш «Записник»');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'note_id' => $this->note->id,
            'title' => $this->note->title,
            'priority' => $this->note->priority,
        ];
    }
}
