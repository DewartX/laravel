<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3), // Фейковое предложение
            'content' => $this->faker->paragraph(3), // Фейковый текст
            'author' => $this->faker->name(), // Фейковое имя
        ];
    }
}