<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin', function () {
    $user = User::Where('email', 'madfyy456@gmail.com')->first();
    $user->is_adman = 1;
    $user->save();
})->purpose('new admin');
