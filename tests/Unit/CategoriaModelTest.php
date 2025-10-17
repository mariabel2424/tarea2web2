<?php

namespace Tests\Unit;

//este estaba aqui de de framework se borra o no?
use PHPUnit\Framework\TestCase;

use Tests\TestCase;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoriaModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic unit test example.
     */
    public function test_se_puede_crear_categoria(): void
    {
        $categoria = Categoria::factory()->create([
            'nombre' => 'Hogar',
            'descripcion' => 'Artículos para el hogar',
        ]);

        $this->assertDatabaseHas('categorias', [
            'nombre' => 'Hogar',
        ]);

        $this->assertEquals('Hogar', $categoria->nombre);
    }
    public function test_categoria_tiene_muchos_productos(): void
    {
        $categoria = Categoria::factory()->create();
        $producto1 = Producto::factory()->create(['categoria_id' => $categoria->id]);
        $producto2 = Producto::factory()->create(['categoria_id' => $categoria->id]);

        $this->assertTrue($categoria->productos->contains($producto1));
        $this->assertTrue($categoria->productos->contains($producto2));
        $this->assertCount(2, $categoria->productos);
    }
    public function test_no_se_puede_crear_categoria_sin_nombre(): void
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        Categoria::create([
            'descripcion' => 'Sin nombre',
        ]);
    }
}
