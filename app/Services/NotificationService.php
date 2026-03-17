<?php

namespace App\Services;

use App\Models\User;
use App\Models\Notification;

class NotificationService
{
    public static function sendToRole($roles, $title, $message, $type = null, $reference_id = null)
    {
        $users = User::whereIn('dashboard_type', (array) $roles)->get();

        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'reference_id' => $reference_id
            ]);
        }
    }
}