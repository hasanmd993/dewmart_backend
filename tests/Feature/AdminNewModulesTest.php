<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNewModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    protected function makeAdmin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        return $user;
    }

    public function test_admin_can_manage_brands(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('admin.brands.index'))->assertOk();

        $this->actingAs($admin)->post(route('admin.brands.store'), [
            'name' => 'CeraVe',
            'is_active' => true,
        ])->assertRedirect();

        $brand = Brand::where('name', 'CeraVe')->firstOrFail();
        $this->assertEquals('cerave', $brand->slug);

        $this->actingAs($admin)->patch(route('admin.brands.toggle-status', $brand))->assertRedirect();
        $this->assertFalse($brand->fresh()->is_active);

        $this->actingAs($admin)->delete(route('admin.brands.destroy', $brand))->assertRedirect();
        $this->assertDatabaseMissing('brands', ['id' => $brand->id]);
    }

    public function test_admin_can_manage_cms_pages(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('admin.pages.index'))->assertOk();

        $this->actingAs($admin)->post(route('admin.pages.store'), [
            'title' => 'Privacy Policy',
            'slug' => 'privacy-policy',
            'content' => '<p>Privacy content</p>',
            'is_published' => true,
        ])->assertRedirect();

        $page = Page::where('slug', 'privacy-policy')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.pages.toggle-status', $page))->assertRedirect();
        $this->assertFalse($page->fresh()->is_published);

        $this->actingAs($admin)->delete(route('admin.pages.destroy', $page))->assertRedirect();
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_admin_can_manage_inquiries(): void
    {
        $admin = $this->makeAdmin();
        $inquiry = Inquiry::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'subject' => 'Order Help',
            'message' => 'Need help with my order.',
            'status' => 'unread',
        ]);

        $this->actingAs($admin)->get(route('admin.inquiries.index'))->assertOk();

        $this->actingAs($admin)->patch(route('admin.inquiries.update', $inquiry), [
            'status' => 'replied',
            'admin_notes' => 'Called customer.',
        ])->assertRedirect();

        $this->assertEquals('replied', $inquiry->fresh()->status);

        $this->actingAs($admin)->delete(route('admin.inquiries.destroy', $inquiry))->assertRedirect();
        $this->assertDatabaseMissing('inquiries', ['id' => $inquiry->id]);
    }

    public function test_unauthorized_user_cannot_access_new_admin_modules(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.brands.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.pages.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.inquiries.index'))->assertForbidden();
    }
}
