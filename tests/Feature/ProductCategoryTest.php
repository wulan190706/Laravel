<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_index_displays_dynamic_data_and_action_modal(): void
    {
        $product = Product::create([
            'name_product' => 'Nasi Goreng Spesial',
            'stock_product' => 25,
            'price_product' => 35000,
            'desc_product' => 'Nasi goreng dengan telur dan ayam',
            'id_category' => 2,
        ]);

        $response = $this->get('/product');

        $response->assertStatus(200);
        $response->assertSee('Nasi Goreng Spesial');
        $response->assertSee('25');
        $response->assertSee('Rp. 35.000');
        $response->assertSee('Nasi goreng dengan telur dan ayam');
        $response->assertSee('/product/' . $product->id_product . '/edit');
        $response->assertSee('deleteModal' . $product->id_product);
        $response->assertSee('KONFIRMASI ULANG !!!');
    }

    public function test_product_store_validates_invalid_input_and_saves_valid_product(): void
    {
        $invalidResponse = $this->from('/product/addProduct')->post('/product', [
            'name_product' => 'abc',
            'stock_product' => -1,
            'price_product' => -10,
            'desc_product' => '',
        ]);

        $invalidResponse->assertRedirect('/product/addProduct');
        $invalidResponse->assertSessionHasErrors([
            'name_product',
            'stock_product',
            'price_product',
            'desc_product',
        ]);

        $validResponse = $this->post('/product', [
            'name_product' => 'Burger Damar 011',
            'stock_product' => 15,
            'price_product' => 45000,
            'desc_product' => 'Burger daging sapi spesial',
        ]);

        $validResponse->assertRedirect('/product');
        $validResponse->assertSessionHas('message', 'Data Berhasil Ditambahkan');
        $this->assertDatabaseHas('products', [
            'name_product' => 'Burger Damar 011',
            'stock_product' => 15,
            'price_product' => 45000,
        ]);
    }

    public function test_product_show_displays_product_detail(): void
    {
        $product = Product::create([
            'name_product' => 'Burger Damar 011',
            'stock_product' => 15,
            'price_product' => 45000,
            'desc_product' => 'Burger daging sapi spesial',
            'id_category' => 1,
        ]);

        $response = $this->get('/product/' . $product->id_product);

        $response->assertStatus(200);
        $response->assertSee('Burger Damar 011');
        $response->assertSee('15');
        $response->assertSee('Rp. 45.000');
        $response->assertSee('Burger daging sapi spesial');
    }

    public function test_product_edit_and_update_modifies_product_with_validation(): void
    {
        $product = Product::create([
            'name_product' => 'Burger Damar 011',
            'stock_product' => 15,
            'price_product' => 45000,
            'desc_product' => 'Burger daging sapi spesial',
            'id_category' => 1,
        ]);

        $editResponse = $this->get('/product/' . $product->id_product . '/edit');
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Burger Damar 011');
        $editResponse->assertSee('Update Data');

        $updateResponse = $this->put('/product/' . $product->id_product, [
            'name_product' => 'Burger Damar 011',
            'stock_product' => 30,
            'price_product' => 50000,
            'desc_product' => 'Burger daging sapi ekstra keju',
        ]);

        $updateResponse->assertRedirect('/product');
        $updateResponse->assertSessionHas('message', 'Data Berhasil Diupdate');
        $this->assertDatabaseHas('products', [
            'id_product' => $product->id_product,
            'stock_product' => 30,
            'price_product' => 50000,
            'desc_product' => 'Burger daging sapi ekstra keju',
        ]);
    }

    public function test_product_destroy_deletes_product_and_redirects_with_message(): void
    {
        $product = Product::create([
            'name_product' => 'Burger Keju',
            'stock_product' => 10,
            'price_product' => 45000,
            'desc_product' => 'Burger daging sapi dengan keju',
            'id_category' => 1,
        ]);

        $response = $this->delete('/product/' . $product->id_product);

        $response->assertRedirect('/product');
        $response->assertSessionHas('message', 'Data Berhasil Dihapus');
        $this->assertDatabaseMissing('products', [
            'id_product' => $product->id_product,
        ]);
    }

    public function test_product_destroy_returns_404_when_product_not_found(): void
    {
        $response = $this->delete('/product/99999');

        $response->assertStatus(404);
    }

    public function test_category_index_displays_categories_pagination_info_and_navbar_link(): void
    {
        Category::create([
            'category_name' => 'Makanan Nusantara',
            'description' => 'Aneka makanan khas Indonesia',
        ]);

        $response = $this->get('/category');

        $response->assertStatus(200);
        $response->assertSee('Kategori Produk');
        $response->assertSee('Makanan Nusantara');
        $response->assertSee('Aneka makanan khas Indonesia');
        $response->assertSee('Halaman : 1');
        $response->assertSee('Jumlah Data : 1');
        $response->assertSee('Data Per Halaman : 5');
    }
}
