<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DehydratorController;
use PhpMqtt\Client\Facades\MQTT;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Route untuk kontrol ESP32
|--------------------------------------------------------------------------
*/

Route::post('/control', [DehydratorController::class, 'control'])->name('control');

/*
|--------------------------------------------------------------------------
| MQTT Test
|--------------------------------------------------------------------------
*/

Route::get('/mqtt-test', function () {

    MQTT::connection()->publish(
        'smartdehydrator/control',
        json_encode([
            'mode'     => 'manual',
            'heater'   => true,
            'fan'      => false,
            'exhaust'  => false,
        ]),
        0
    );

    return 'MQTT Publish Success';
});