<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Product;
use Faker\Generator as Faker;

$factory->define(Product::class, function (Faker $faker) {
    return [
        'name' => $faker->unique()->word,
        'category_id' => \App\Category::query()->inRandomOrder()->first()->id,
        'description' => $faker->text,
        'price' => $faker->numberBetween(100, 1000),
        'image' => $faker->imageUrl(),
    ];
});
