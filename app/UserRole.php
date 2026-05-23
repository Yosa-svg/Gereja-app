<?php

namespace App;

enum UserRole: string
{
    case Admin = 'admin';
    case Operator = 'operator';

    public function label(): string
    {
        return match ($this) {
            UserRole::Admin => 'Admin',
            UserRole::Operator => 'Operator',
        };
    }

    public function isAdmin(): bool
    {
        return $this === UserRole::Admin;
    }
}
