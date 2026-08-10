<?php

namespace App\Constants;

class RoleConstants
{
    const RECEPTIONIST = 'Receptionist';
    const MANAGER = 'Manager';
    const CHEF = 'Chef';
    const KITCHEN = 'Kitchen';
    const COOK = 'Cook';
    const WAITER = 'Waiter';
    const SERVER = 'Server';
    const HOUSEKEEPING = 'Housekeeping';
    const CLEANER = 'Cleaner';

    public static function getKitchenRoles()
    {
        return [self::CHEF, self::KITCHEN, self::COOK];
    }

    public static function getServiceRoles()
    {
        return [self::WAITER, self::SERVER];
    }

    public static function getManagementRoles()
    {
        return [self::MANAGER, self::RECEPTIONIST];
    }
}
