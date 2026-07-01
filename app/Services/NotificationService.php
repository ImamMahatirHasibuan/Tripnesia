<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public function send(User $user, string $title, string $message, string $type = 'info', ?string $actionUrl = null): Notification
    {
        return Notification::create([
            'user_id'    => $user->id,
            'title'      => $title,
            'message'    => $message,
            'type'       => $type,
            'action_url' => $actionUrl,
        ]);
    }

    public function sendToAll(string $title, string $message, string $type = 'info'): void
    {
        $users = User::all();
        foreach ($users as $user) {
            $this->send($user, $title, $message, $type);
        }
    }
}
