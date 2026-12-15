<?php

namespace App\Identity;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as Mail;

final class Notice extends Notification
{
    public function __construct(private string $message, private ?string $link = null) {}

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(): MailMessage
    {
        $mail = (new MailMessage)->subject('Senang account security')->line($this->message);

        return $this->link ? $mail->action('Confirm email address', $this->link) : $mail->line('Contact support if you did not make this change.');
    }

    public static function available(): bool
    {
        return config('mail.default') === 'array' && config('mail.mailers.array.transport') === 'array' && ! config('mail.mailers.array.url') && app()->environment('local', 'testing');
    }

    public static function deliver(User|string $target, Notification|string $notice): void
    {
        if (! self::available()) {
            return;
        }
        try {
            $recipient = is_string($target) ? Mail::route('mail', $target) : $target;
            $recipient->notify(is_string($notice) ? new self($notice) : $notice);
        } catch (\Throwable) {
            logger()->warning('Identity notification unavailable');
        }
    }
}
