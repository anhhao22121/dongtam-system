<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Random trạng thái theo tỷ lệ thực tế (Done nhiều nhất)
        $status = $this->faker->randomElement(['new', 'processing', 'done', 'done', 'done', 'cancel']);
        
        return [
            'total_amount' => 0, // Sẽ tính lại sau
            'status' => $status,
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'), // Quan trọng để vẽ biểu đồ tháng
        ];
    }
}
