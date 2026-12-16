<?php

namespace App\Identity;

enum Role: string
{
    case Member = 'member';
    case Editor = 'editor';
    case Applications = 'application-manager';
    case Support = 'support';
    case Security = 'security-admin';
    case Super = 'super-admin';

    public function permits(string $permission): bool
    {
        return match ($permission) {
            'identity.assign' => $this === self::Super,
            'identity.suspend' => in_array($this, [self::Super, self::Security], true),
            default => false,
        };
    }
}
