<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpMqtt\Client\Facades\MQTT;
use App\Models\SensorLog;

class DehydratorController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Kirim perintah ke ESP32 melalui MQTT
    |--------------------------------------------------------------------------
    */
    public function control(Request $request)
    {
        $data = [
            'mode'     => $request->mode,
            'heater'   => filter_var($request->heater, FILTER_VALIDATE_BOOLEAN),
            'fan'      => filter_var($request->fan, FILTER_VALIDATE_BOOLEAN),
            'exhaust'  => filter_var($request->exhaust, FILTER_VALIDATE_BOOLEAN),
        ];

        MQTT::connection()->publish(
            'smartdehydrator/control',
            json_encode($data),
            0
        );

        return response()->json([
            'success' => true,
            'message' => 'Perintah berhasil dikirim ke ESP32'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ESP32 mengirim data sensor
    |--------------------------------------------------------------------------
    */
    public function sensor(Request $request)
    {
        SensorLog::create([

            'temperature' => $request->temperature,
            'humidity'    => $request->humidity,

            'heater'      => $request->heater,
            'fan'         => $request->fan,
            'exhaust'     => $request->exhaust,

            'mode'        => $request->mode,

            'set_point'   => $request->set_point,

            'wifi_rssi'   => $request->wifi_rssi,

        ]);

        return response()->json([
            'success' => true
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard mengambil data terakhir
    |--------------------------------------------------------------------------
    */
    public function latest()
    {
        $sensor = SensorLog::latest()->first();

        if (!$sensor) {

            return response()->json([
                'temperature' => 0,
                'humidity'    => 0,
                'heater'      => false,
                'fan'         => false,
                'exhaust'     => false,
                'mode'        => 'adaptive',
                'set_point'   => 60,
            ]);
        }

        return response()->json($sensor);
    }
}