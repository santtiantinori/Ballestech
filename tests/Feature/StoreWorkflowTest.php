<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->withoutVite();
    }

    public function test_dashboard_titles_follow_the_authenticated_role(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $seller = User::factory()->create(['role' => 'empleado']);

        $this->actingAs($admin, 'web')->get(route('dashboard'))
            ->assertOk()->assertSee('Panel Admin')->assertDontSee('Panel VENDEDOR');
        $this->actingAs($seller, 'web')->get(route('dashboard'))
            ->assertOk()->assertSee('Panel VENDEDOR')->assertDontSee('Panel Admin');
        $this->actingAs(Client::firstOrFail(), 'client')->get(route('store.dashboard'))
            ->assertOk()->assertDontSee('Panel Admin')->assertDontSee('Panel VENDEDOR');
    }

    public function test_product_page_displays_cart_confirmation_after_adding_an_item(): void
    {
        $product = Product::firstOrFail();
        $this->actingAs(Client::firstOrFail(), 'client')
            ->from(route('store.product.show', $product))
            ->followingRedirects()
            ->post(route('store.cart.add', $product))
            ->assertOk()
            ->assertSee('Producto agregado al carrito correctamente');
    }

    public function test_category_deletion_displays_the_error_without_deleting_products(): void
    {
        $category = Category::firstOrFail();
        $this->actingAs(User::firstOrFail())
            ->followingRedirects()
            ->delete(route('categories.destroy', $category))
            ->assertOk()
            ->assertSee('No se puede eliminar esta categoría porque tiene productos asociados.');
        $this->assertModelExists($category);
    }

    public function test_admin_can_create_clients_with_or_without_a_store_password(): void
    {
        $this->actingAs(User::firstOrFail());
        $client = ['name' => 'Prueba', 'last_name' => 'Alta', 'email' => 'alta@example.test', 'dni' => '99999992'];

        $this->get(route('clients.create'))->assertOk()->assertSee('Contraseña (opcional)');
        $this->post(route('clients.store'), $client)->assertRedirect(route('clients.index'))->assertSessionHasNoErrors();
        $this->assertNotEmpty(Client::where('email', $client['email'])->sole()->password);

        $client['email'] = 'tienda@example.test';
        $client['dni'] = '99999993';
        $client['is_active'] = '1';
        $client['password'] = 'ClaveDePrueba123';

        $this->post(route('clients.store'), $client)->assertSessionHasErrors('password');
        $this->post(route('clients.store'), $client + ['password_confirmation' => $client['password']])
            ->assertRedirect(route('clients.index'))->assertSessionHasNoErrors();
        $this->post(route('store.login.submit'), ['email' => $client['email'], 'password' => $client['password']])
            ->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs(Client::where('email', $client['email'])->sole(), 'client');
    }

    public function test_api_exposes_catalog_and_only_the_signed_in_clients_orders(): void
    {
        $product = Product::firstOrFail();
        $this->getJson('/api/products')->assertOk()->assertJsonPath('data.0.id', $product->id);
        $this->getJson("/api/products/{$product->id}")->assertOk()
            ->assertJsonMissingPath('purchase_price');
        $this->getJson('/api/products/99999')->assertNotFound();
        $this->getJson('/api/orders')->assertUnauthorized();

        $client = Client::firstOrFail();
        $other = Client::factory()->create(['dni' => '99999991']);
        $other->orders()->create(['total' => 22000, 'status' => 'pendiente']);
        $this->actingAs($client, 'client')->getJson('/api/orders')
            ->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_paid_client_can_review_a_product_once(): void
    {
        $product = Product::firstOrFail();
        $client = Client::firstOrFail();
        $url = route('store.reviews.store', $product);
        $detail = route('store.product.show', $product);

        $this->get($detail)->assertOk()->assertSee('Sin reseñas');
        $this->post($url)->assertRedirect(route('store.login'));
        $client->orders()->whereIn('status', ['pagado', 'entregado'])->update(['status' => 'pendiente']);
        $this->actingAs($client, 'client')->post($url, ['rating' => 5, 'comment' => 'Excelente'])
            ->assertForbidden();
        $client->orders()->first()->update(['status' => 'pagado']);
        $this->from($detail)->post($url, ['rating' => 8, 'comment' => 'Excelente'])->assertSessionHasErrors('rating');
        $this->from($detail)->post($url, ['rating' => 5, 'comment' => 'Excelente'])->assertRedirect($detail);
        $this->from($detail)->post($url, ['rating' => 3, 'comment' => 'Duplicada'])->assertRedirect($detail);
        $this->assertDatabaseCount('reviews', 1);
        $this->get($detail)->assertOk()->assertSee('Excelente')->assertSee('5,0/5');
    }

    public function test_checkout_saves_shipping_and_cancellation_restocks_once(): void
    {
        $client = Client::firstOrFail();
        $product = Product::firstOrFail();
        $cart = Cart::create(['client_id' => $client->id]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 2, 'unit_price' => $product->sale_price]);
        $stock = $product->stock;

        $this->actingAs($client, 'client')->get(route('store.cart'))->assertOk();
        $this->post(route('store.checkout'), ['street' => 'Calle 25', 'city' => 'Córdoba', 'postal_code' => '5000'])
            ->assertRedirect();
        $order = $client->orders()->latest('id')->first();
        $this->assertSame('Calle 25', $order->address->street);
        $this->assertSame($stock - 2, $product->fresh()->stock);

        $url = route('orders.status', $order);
        $seller = User::factory()->create(['role' => 'empleado']);
        $this->actingAs($seller, 'web')->get(route('orders.show', $order))
            ->assertOk()->assertDontSee('Guardar cambios');
        $this->patch($url, ['status' => 'pagado'])->assertForbidden();

        $this->actingAs(User::where('role', 'admin')->firstOrFail(), 'web')
            ->get(route('orders.show', $order))->assertOk()->assertSee('Guardar cambios');
        $this->patch($url, ['status' => 'entregado'])->assertSessionHasErrors('status');
        $this->patch($url, ['status' => 'cancelado'])->assertSessionHas('success');
        $this->patch($url, ['status' => 'cancelado'])->assertSessionHas('success');
        $this->assertSame($stock, $product->fresh()->stock);
    }
}
