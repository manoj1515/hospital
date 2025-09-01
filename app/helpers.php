<?php

if (! function_exists('canAccess')) {
    function canAccess($permissionName)
    {
        $user = auth()->user();
        return $user && $user->hasPermission($permissionName);
    }
}
