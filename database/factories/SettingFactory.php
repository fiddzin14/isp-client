<?php

use App\Models\Main\Setting\Setting;
use Faker\Generator as Faker;

$factory->define(Setting::class, function (Faker $faker) {
    return [
        'name' => $faker->word,
        'uuid' => $faker->uuid,
        'created_by' => 1,
    ];
});
