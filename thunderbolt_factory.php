<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Thunderbolt_model::class, function (Faker\Generator $faker) {
    $devices = [
        ['name' => 'Thunderbolt Display', 'vendor' => 'Apple Inc.', 'speed' => 40000],
        ['name' => 'CalDigit TS4', 'vendor' => 'CalDigit, Inc.', 'speed' => 40000],
        ['name' => 'OWC Thunderbolt Hub', 'vendor' => 'Other World Computing', 'speed' => 40000],
        ['name' => 'Belkin Thunderbolt 4 Dock', 'vendor' => 'Belkin International, Inc.', 'speed' => 40000],
        ['name' => 'LG UltraFine 5K', 'vendor' => 'LG Electronics', 'speed' => 40000],
    ];
    $d = $faker->randomElement($devices);
    $connected = $faker->boolean(70);

    return [
        'name' => $d['name'],
        'device_serial_number' => strtoupper($faker->bothify('########')),
        'vendor' => $d['vendor'],
        'current_speed' => $connected ? $d['speed'] : 0,
        'device_json' => json_encode([
            'Name' => $d['name'],
            'Vendor' => $d['vendor'],
            'Link Status' => $connected ? 'Up' : 'Down',
            'Receptacle' => $faker->randomElement(['1', '2']),
        ]),
        'timestamp' => $faker->dateTimeBetween('-30 days')->format('U'),
        'connected' => $connected ? 'True' : 'False',
        'switch_uid_key' => '0x' . substr(md5($d['name']), 0, 16),
    ];
});
