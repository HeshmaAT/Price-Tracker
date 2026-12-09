<?php

namespace App\Enums;

enum NotificationMethod: string
{
    case Email = 'email';
    case Push = 'push';
    case Sms = 'Sms';

    public function label(): string
    {
        return match ($this) {
            self::Email => 'Email',
            self::Push => 'Push',
            self::Sms => 'Sms'
        };
    }
}
