<?php

namespace Tests\Feature;


use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Producto;
use App\Models\Categoria;

class ProductoApiTest extends TestCase
{
    use RefreshDatabase;

    //guarda.
    
    public function test_guardar_producto_funciona_correctamente(): void
    {
        $categoria = Categoria::factory()->create();
         $data = [
            'categoria_id' => $categoria->id,
            'nombre' => 'Laptop HP',
            'sku' => 'SKU12345',
            'precio' => 999.99,
            'stock' => 10,
            'activo' => true
        ];
         $response = $this->postJson('/api/guardar-producto', $data);
         $response->assertStatus(201);
        $this->assertDatabaseHas('productos', ['nombre' => 'Laptop HP']);
    }
    
    //guarda todos los prooductos.
    public function test_consultar_todos_los_productos_funciona_correctamente(): void
    {
        $categoria = Categoria::factory()->create();
        Producto::factory()->create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Mouse Logitech'
        ]);

        $response = $this->getJson('/api/consultar-todos-productos');

        $response->assertStatus(200);
        $response->assertJsonFragment(['nombre' => 'Mouse Logitech']);
    }

    //no guardar productos.
    public function test_no_se_puede_guardar_producto_sin_datos(): void
    {
        $response = $this->postJson('/api/guardar-producto', []);

        $response->assertStatus(422); // Error de validación
    }
}
