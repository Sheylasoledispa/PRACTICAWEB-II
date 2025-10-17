<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Categoria;
use App\Models\Producto;

//crear registros de manera masiva 
class ProductoFactory extends Factory
{
    protected $model = Producto::class;


    public function definition(): array
    {
        return [
      "nombre"       => $this->faker->unique()->words(3, true),
      "sku"          => strtoupper($this->faker->unique()->bothify('SKU-#####')),
      "precio"       => $this->faker->randomFloat(2, 1, 500),
      "stock"        => $this->faker->numberBetween(0, 200),
      "categoria_id" => Categoria::factory(),
      "activo"       => $this->faker->boolean(90), 
        ];
    }
}
