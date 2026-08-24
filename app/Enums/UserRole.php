<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'superadmin';
    case KEPSEK = 'kepsek';
    case GURU = 'guru';
}
