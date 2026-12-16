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
            'registry.propose' => in_array($this, [self::Applications, self::Super], true),
            'registry.review' => in_array($this, [self::Security, self::Super], true),
            'registry.inspect' => in_array($this, [self::Applications, self::Security, self::Super], true),
            'identity.assign' => $this === self::Super,
            'identity.suspend' => in_array($this, [self::Super, self::Security], true),
            default => false,
        };
    }
}
