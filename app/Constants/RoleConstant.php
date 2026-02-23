<?php

namespace App\Constants;

class RoleConstant
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PROPOSER = 'proposer';
    public const ROLE_MANAGEMENT = 'management';
    public const ROLE_L1_APPROVER = 'l1_approver';
    public const ROLE_L2_APPROVER = 'l2_approver';

    public static function roles(): array
    {
        return [
            self::ROLE_ADMIN,
            self::ROLE_PROPOSER,
            self::ROLE_MANAGEMENT,
            self::ROLE_L1_APPROVER,
            self::ROLE_L2_APPROVER,
        ];
    }
}
