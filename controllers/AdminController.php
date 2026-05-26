<?php
declare(strict_types=1);

class AdminController
{
    public static function dashboardData(): array
    {
        return [
            'users' => UserModel::stats(),
            'attendance' => AttendanceModel::stats(),
            'contracts' => ContractModel::expiringSoon(),
        ];
    }
}
