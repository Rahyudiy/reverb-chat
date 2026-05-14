<?php

use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/send', function (Request $request) {
    $validated = $request->validate([
        'username' => 'required|string|max:50',
        'message' => 'required|string|max:500',
    ]);

    broadcast(new MessageSent($validated['username'], $validated['message']));

    return response()->json(['status' => 'ok']);
});
