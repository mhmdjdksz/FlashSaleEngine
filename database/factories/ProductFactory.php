<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
            $products = [
                [
                    'name' => 'هدفون بی‌سیم مدل Pro',
                    'description' => 'هدفون بی‌سیم با کیفیت صدای عالی، طراحی ارگونومیک و باتری بادوام؛ مناسب برای موسیقی، مکالمه و استفاده روزمره.',
                ],
                [
                    'name' => 'ساعت هوشمند مدل Ultra',
                    'description' => 'ساعت هوشمند با طراحی مدرن، نمایشگر باکیفیت و امکانات متنوع برای پایش فعالیت‌های روزانه و ورزشی.',
                ],
                [
                    'name' => 'کفش اسپرت مردانه',
                    'description' => 'کفش اسپرت سبک و راحت با طراحی زیبا، مناسب پیاده‌روی و استفاده روزمره.',
                ],
                [
                    'name' => 'عینک آفتابی کلاسیک',
                    'description' => 'عینک آفتابی با طراحی شیک و لنزهای مناسب برای محافظت از چشم در برابر نور خورشید.',
                ],
            ];

        $product = fake()->randomElement($products);

        return [
            'name' => $product['name'],
            'description' => $product['description'],
            'price' => fake()->numberBetween(500000, 15000000),
            'stock' => fake()->numberBetween(0, 100),
        ];
    }
}
