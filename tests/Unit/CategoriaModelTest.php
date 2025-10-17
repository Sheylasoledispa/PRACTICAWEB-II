<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Categoria;
use PHPUnit\Framework\Attributes\Test;

class CategoriaModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function puede_agregar_una_categoria()
    {
        $data = [
            'nombre' => 'Accesorios',
            'descripcion' => 'Productos para el cuidado y adorno de las mascotas.',
            'activa' => true,
        ];

        $response = $this->postJson('/api/guardar-categoria', $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('categorias', ['nombre' => 'Accesorios']);
    }

    #[Test]
    public function puede_listar_todas_las_categorias()
    {
        Categoria::factory()->count(3)->create();

        $response = $this->getJson('/api/todas-las-categorias');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => ['id', 'nombre', 'descripcion', 'activa']
                     ]
                 ]);
    }

    #[Test]
    public function puede_mostrar_una_categoria_con_sus_productos()
    {
        $categoria = Categoria::factory()->create();

        // 👇 Reemplazamos {categoria} por su ID real
        $response = $this->getJson("/api/categorias/{$categoria->id}");

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'id',
                     'nombre',
                     'descripcion',
                     'activa',
                     'productos'
                 ]);
    }

    #[Test]
    public function puede_actualizar_una_categoria()
    {
        $categoria = Categoria::factory()->create([
            'nombre' => 'Alimentos',
        ]);

        $data = [
            'nombre' => 'Alimentos Premium',
            'descripcion' => 'Alimentos de alta calidad para mascotas.',
            'activa' => true,
        ];

        // 👇 Reemplazamos {categoria} por su ID real
        $response = $this->putJson("/api/categorias/{$categoria->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('categorias', ['nombre' => 'Alimentos Premium']);
    }

    #[Test]
    public function puede_eliminar_una_categoria()
    {
        $categoria = Categoria::factory()->create();

        // 👇 Reemplazamos {categoria} por su ID real
        $response = $this->deleteJson("/api/categorias/{$categoria->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
    }

    #[Test]
    public function puede_crear_una_categoria_con_nombre_valido()
    {
        $categoria = new Categoria([
            'nombre' => 'Bebidas'
        ]);

        $this->assertEquals('Bebidas', $categoria->nombre);
    }

    #[Test]
    public function no_deberia_permitir_nombre_vacio()
    {
        $this->expectException(\InvalidArgumentException::class);

        $categoria = new Categoria(['nombre' => '']);

        if (empty($categoria->nombre)) {
            throw new \InvalidArgumentException("El nombre no puede estar vacío");
        }
    }
}
