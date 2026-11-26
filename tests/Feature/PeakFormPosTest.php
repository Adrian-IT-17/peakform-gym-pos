<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PeakFormPosTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_every_management_route(): void
    {
        $product = Product::factory()->create();
        $customer = Customer::factory()->create();
        $staff = User::factory()->create();

        $routes = [
            ['get', '/'], ['get', '/dashboard'], ['get', '/products'], ['get', '/products/create'], ['get', "/products/{$product->id}/edit"],
            ['post', '/products'], ['put', "/products/{$product->id}"], ['delete', "/products/{$product->id}"],
            ['get', '/customers'], ['get', '/customers/create'], ['get', "/customers/{$customer->id}/edit"], ['post', '/customers'],
            ['put', "/customers/{$customer->id}"], ['delete', "/customers/{$customer->id}"],
            ['get', '/staff'], ['get', '/staff/create'], ['get', "/staff/{$staff->id}/edit"], ['post', '/staff'],
            ['put', "/staff/{$staff->id}"], ['delete', "/staff/{$staff->id}"], ['get', '/sales'], ['get', '/sales/create'], ['post', '/sales'], ['post', '/logout'],
        ];

        foreach ($routes as [$method, $uri]) {
            $this->{$method}($uri)->assertRedirect('/login');
        }
    }

    public function test_login_works_with_username(): void
    {
        $user = User::factory()->create(['username' => 'cashier', 'password' => 'StrongPass123']);

        $this->post('/login', ['username' => 'cashier', 'password' => 'StrongPass123'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        User::factory()->create(['username' => 'limited', 'password' => 'CorrectPassword123']);

        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['username' => 'limited', 'password' => 'incorrect-password'])
                ->assertRedirect();
        }

        $this->post('/login', ['username' => 'limited', 'password' => 'incorrect-password'])
            ->assertTooManyRequests();
    }

    public function test_valid_sale_decrements_stock_and_stores_server_total_and_seller(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 1299.50, 'stock_quantity' => 10]);
        $customer = Customer::factory()->create();

        $this->actingAs($user)->post('/sales', ['product_id' => $product->id, 'customer_id' => $customer->id, 'quantity' => 3, 'total_price' => 1])->assertRedirect('/sales/create');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 7]);
        $this->assertDatabaseHas('sales', ['product_id' => $product->id, 'customer_id' => $customer->id, 'sold_by' => $user->id, 'quantity' => 3, 'total_price' => 3898.50]);
    }

    public function test_oversell_is_rejected_without_changing_stock_or_creating_sale(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['name' => 'Adjustable Dumbbell Set', 'stock_quantity' => 3]);

        $this->actingAs($user)->from('/sales/create')->post('/sales', ['product_id' => $product->id, 'quantity' => 5])
            ->assertRedirect('/sales/create')
            ->assertSessionHasErrors(['quantity' => "Only 3 units of 'Adjustable Dumbbell Set' are in stock — you requested 5."]);

        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('sales', 0);
    }

    public function test_product_and_avatar_uploads_reject_non_images_and_files_over_two_mb(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $baseProduct = ['name' => 'Yoga Mat', 'price' => 899, 'stock_quantity' => 10];
        $baseStaff = ['username' => 'newstaff', 'full_name' => 'New Staff', 'password' => 'Password123', 'password_confirmation' => 'Password123'];

        $this->actingAs($user)->post('/products', $baseProduct + ['image' => UploadedFile::fake()->create('payload.php', 10, 'application/x-php')])->assertSessionHasErrors('image');
        $this->actingAs($user)->post('/products', $baseProduct + ['image' => UploadedFile::fake()->create('huge.jpg', 2049, 'image/jpeg')])->assertSessionHasErrors('image');
        $this->actingAs($user)->post('/staff', $baseStaff + ['avatar' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain')])->assertSessionHasErrors('avatar');
        $this->actingAs($user)->post('/staff', $baseStaff + ['avatar' => UploadedFile::fake()->create('huge.png', 2049, 'image/png')])->assertSessionHasErrors('avatar');
    }

    public function test_staff_password_is_stored_hashed(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/staff', ['username' => 'trainer1', 'full_name' => 'Gym Trainer', 'password' => 'SecretPass123', 'password_confirmation' => 'SecretPass123'])->assertRedirect('/staff');

        $staff = User::where('username', 'trainer1')->firstOrFail();
        $this->assertNotSame('SecretPass123', $staff->getRawOriginal('password'));
        $this->assertTrue(Hash::check('SecretPass123', $staff->password));
    }

    public function test_valid_product_and_avatar_images_are_reencoded_as_webp(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('GD is required for image processing.');
        }

        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/products', [
            'name' => 'Competition Kettlebell', 'price' => 2500, 'stock_quantity' => 5,
            'image' => UploadedFile::fake()->image('product.jpg', 400, 300),
        ])->assertRedirect('/products');
        $this->actingAs($admin)->post('/staff', [
            'username' => 'imageuser', 'full_name' => 'Image User', 'password' => 'Password123', 'password_confirmation' => 'Password123',
            'avatar' => UploadedFile::fake()->image('avatar.png', 200, 300),
        ])->assertRedirect('/staff');

        $productPath = Product::where('name', 'Competition Kettlebell')->value('image');
        $avatarPath = User::where('username', 'imageuser')->value('avatar');
        $this->assertStringEndsWith('.webp', $productPath);
        $this->assertStringEndsWith('.webp', $avatarPath);
        Storage::disk('public')->assertExists([$productPath, $avatarPath]);

        [$productWidth, $productHeight] = getimagesize(Storage::disk('public')->path($productPath));
        [$avatarWidth, $avatarHeight] = getimagesize(Storage::disk('public')->path($avatarPath));
        $this->assertSame([800, 800], [$productWidth, $productHeight]);
        $this->assertSame([256, 256], [$avatarWidth, $avatarHeight]);
        $this->assertStringNotContainsString('product.jpg', $productPath);
        $this->assertStringNotContainsString('avatar.png', $avatarPath);
    }

    public function test_replacing_and_deleting_product_images_removes_old_files(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('GD is required for image processing.');
        }

        Storage::fake('public');
        $admin = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)->put("/products/{$product->id}", [
            'name' => $product->name,
            'price' => $product->price,
            'stock_quantity' => $product->stock_quantity,
            'image' => UploadedFile::fake()->image('first.jpg', 300, 300),
        ])->assertRedirect('/products');
        $firstImage = $product->fresh()->image;

        $this->actingAs($admin)->put("/products/{$product->id}", [
            'name' => $product->name,
            'price' => $product->price,
            'stock_quantity' => $product->stock_quantity,
            'image' => UploadedFile::fake()->image('replacement.png', 400, 400),
        ])->assertRedirect('/products');
        $replacementImage = $product->fresh()->image;

        Storage::disk('public')->assertMissing($firstImage);
        Storage::disk('public')->assertExists($replacementImage);

        $this->actingAs($admin)->delete("/products/{$product->id}")
            ->assertSessionHas('success');

        Storage::disk('public')->assertMissing($replacementImage);
        $this->assertModelMissing($product);
    }

    public function test_blank_password_on_staff_edit_preserves_hash_and_same_username_is_allowed(): void
    {
        $admin = User::factory()->create();
        $staff = User::factory()->create(['username' => 'trainer', 'password' => 'OriginalPassword123']);
        $originalHash = $staff->getRawOriginal('password');

        $this->actingAs($admin)->put("/staff/{$staff->id}", [
            'username' => 'trainer',
            'full_name' => 'Updated Trainer',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect('/staff');

        $staff->refresh();
        $this->assertSame('Updated Trainer', $staff->full_name);
        $this->assertSame($originalHash, $staff->getRawOriginal('password'));
    }

    public function test_staff_cannot_delete_self_or_staff_who_recorded_sales(): void
    {
        $admin = User::factory()->create();
        $seller = User::factory()->create();
        $product = Product::factory()->create();
        Sale::create([
            'product_id' => $product->id,
            'customer_id' => null,
            'sold_by' => $seller->id,
            'quantity' => 1,
            'total_price' => $product->price,
        ]);

        $this->actingAs($admin)->delete("/staff/{$admin->id}")
            ->assertSessionHas('error', 'You cannot delete your own account.');
        $this->actingAs($admin)->delete("/staff/{$seller->id}")
            ->assertSessionHas('error', 'This staff member cannot be deleted because they recorded sales.');

        $this->assertModelExists($admin);
        $this->assertModelExists($seller);
    }

    public function test_customer_can_be_created_updated_and_deleted_without_removing_sales(): void
    {
        $admin = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)->post('/customers', [
            'full_name' => 'Jamie Cruz',
            'email' => 'jamie@example.com',
            'phone' => '09171234567',
        ])->assertRedirect('/customers');
        $customer = Customer::where('email', 'jamie@example.com')->firstOrFail();
        Sale::create([
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'sold_by' => $admin->id,
            'quantity' => 1,
            'total_price' => $product->price,
        ]);

        $this->actingAs($admin)->put("/customers/{$customer->id}", [
            'full_name' => 'Jamie D. Cruz',
            'email' => 'jamie@example.com',
            'phone' => '09171234567',
        ])->assertRedirect('/customers');
        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'full_name' => 'Jamie D. Cruz']);

        $this->actingAs($admin)->delete("/customers/{$customer->id}")
            ->assertSessionHas('success');

        $this->assertModelMissing($customer);
        $this->assertDatabaseHas('sales', ['product_id' => $product->id, 'customer_id' => null]);
    }

    public function test_product_names_are_escaped_in_management_pages(): void
    {
        $admin = User::factory()->create();
        $dangerousName = '<script>alert("xss")</script>';
        Product::factory()->create(['name' => $dangerousName]);

        $this->actingAs($admin)->get('/products')
            ->assertOk()
            ->assertSee($dangerousName)
            ->assertDontSee($dangerousName, false);
    }

    public function test_authenticated_management_pages_render_successfully(): void
    {
        $this->get('/login')->assertOk();

        $user = User::factory()->create();
        $product = Product::factory()->create();
        $customer = Customer::factory()->create();

        foreach (['/dashboard', '/products', '/products/create', "/products/{$product->id}/edit", '/customers', '/customers/create', "/customers/{$customer->id}/edit", '/staff', '/staff/create', "/staff/{$user->id}/edit", '/sales', '/sales/create'] as $uri) {
            $this->actingAs($user)->get($uri)->assertOk();
        }
    }

    public function test_product_with_sales_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        Sale::create(['product_id' => $product->id, 'customer_id' => null, 'sold_by' => $user->id, 'quantity' => 1, 'total_price' => $product->price]);

        $this->actingAs($user)->delete("/products/{$product->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }
}
