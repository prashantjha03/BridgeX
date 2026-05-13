<?php

namespace App\Enums;

enum UserRole: string
{
    case STARTUP = 'startup';
    case CORPORATE = 'corporate';
    case ADMIN = 'admin';
    case SUPER_ADMIN = 'super_admin';
    case EMPLOYEE = 'employee';

    public function label(): string
    {
        return match ($this) {
            self::STARTUP => 'Startup',
            self::CORPORATE => 'Corporate',
            self::ADMIN => 'Admin',
            self::SUPER_ADMIN => 'Super Admin',
            self::EMPLOYEE => 'Employee',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::STARTUP => 'startup.dashboard',
            self::CORPORATE => 'corporate.dashboard',
            self::ADMIN => 'admin.dashboard',
            self::SUPER_ADMIN => 'super-admin.dashboard',
            self::EMPLOYEE => 'employee.dashboard',
        };
    }

    public function isInternal(): bool
    {
        return in_array($this, [self::ADMIN, self::SUPER_ADMIN, self::EMPLOYEE], true);
    }

    /**
     * @return array<int, string>
     */
    public static function publicValues(): array
    {
        return [self::STARTUP->value, self::CORPORATE->value];
    }

    /**
     * @return array<int, string>
     */
    public static function internalValues(): array
    {
        return [self::ADMIN->value, self::SUPER_ADMIN->value, self::EMPLOYEE->value];
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
