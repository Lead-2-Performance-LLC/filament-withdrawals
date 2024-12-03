<?php

namespace TomatoPHP\FilamentWithdrawals\Services;

class Helper
{

    public static function loadWithdrawalMethodModelClass()
    {
        $modelClass = config('filament-withdrawals.withdrawal_method_model');

        return $modelClass;
    }

    public static function loadWithdrawalMethodOptionModelClass()
    {
        $modelClass = config('filament-withdrawals.withdrawal_method_option_model');

        return $modelClass;
    }

    public static function loadWithdrawalRequestModelClass()
    {
        $modelClass = config('filament-withdrawals.withdrawal_request_model');

        return $modelClass;
    }
}
