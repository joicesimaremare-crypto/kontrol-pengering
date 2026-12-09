<?php

namespace App\Services;

use PhpMqtt\Client\Facades\MQTT;

class MQTTService
{
    public function publish($topic, $payload)
    {
        MQTT::connection()->publish(
            $topic,
            json_encode($payload),
            0
        );
    }
}