<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('user:make-admin {email}', function (string $email) {
    $user = \App\Models\User::where('email', $email)->first();

    if (! $user) {
        $this->error('No user with that email.');

        return 1;
    }

    $user->forceFill(['role' => 'admin'])->save();
    $this->info("{$email} is now an admin.");
})->purpose('Give a user the admin role');
