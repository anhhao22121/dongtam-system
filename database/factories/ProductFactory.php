<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
        return [
            'sku' => strtoupper($this->faker->bothify('PROD-####')),
            'name' => 'Áo ' . $this->faker->colorName() . ' ' . $this->faker->word(),
            'price' => $this->faker->numberBetween(100, 2000) * 1000, // Giá từ 100k - 2tr
            'stock_quantity' => $this->faker->numberBetween(0, 100), // Có cái = 0 để test hết hàng
            'image' => null, // Hoặc đường dẫn ảnh giả nếu muốn
            'size' => $this->faker->randomElement(['S', 'M', 'L', 'XL']),
            'color' => $this->faker->colorName(),
            'material' => 'Cotton',
            'gender' => $this->faker->randomElement(['nam', 'nu', 'unisex']),
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
