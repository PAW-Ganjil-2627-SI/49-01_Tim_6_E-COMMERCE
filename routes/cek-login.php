<?php

Route::get('/cek-login', function () {
    dd([
        'auth_check' => auth()->check(),
        'auth_id' => auth()->id(),
        'session_id' => session()->getId(),
        'session_data' => session()->all(),
    ]);
});

