<?php

namespace App\Observers;

use App\Models\User;
use App\Services\ActivityLogger;

class UserObserver
{
    public function created(User $model): void
    {
        ActivityLogger::log([
            'user_id'  => auth()->id(),
            'action'   => 'user_created',
            'subject_type' => User::class,
            'subject_id'   => $model->id,
            'message'  => "User #{$model->id} created",
            'properties' => ['email' => $model->email, 'username' => $model->username],
        ]);
    }

    public function updated(User $model): void
    {
        ActivityLogger::log([
            'user_id'  => auth()->id(),
            'action'   => 'user_updated',
            'subject_type' => User::class,
            'subject_id'   => $model->id,
            'message'  => "User #{$model->id} updated",
        ]);
    }

    public function deleted(User $model): void
    {
        ActivityLogger::log([
            'user_id'  => auth()->id(),
            'action'   => 'user_deleted',
            'subject_type' => User::class,
            'subject_id'   => $model->id,
            'message'  => "User #{$model->id} deleted",
        ]);
    }
}
