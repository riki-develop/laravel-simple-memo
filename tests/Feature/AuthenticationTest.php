<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_users_after_login(): void
    {
        $user = User::factory()->create();
        $admin = Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('test-password'),
        ]);

        $this->get('/admin')->assertRedirect('/login/admin');
        $this->delete("/admin/deleteUser/{$user->id}")->assertRedirect('/login/admin');
        $this->assertNotSoftDeleted($user);
        $this->get('/login/admin')->assertOk();
        $this->post('/login/admin', [
            'email' => $admin->email,
            'password' => 'test-password',
        ])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get('/admin')->assertOk()->assertSee($user->email);
        $this->delete("/admin/deleteUser/{$user->id}")->assertRedirect();
        $this->assertSoftDeleted($user);
        $this->get('/admin/trash')->assertOk()->assertSee($user->email);
        $this->post("/admin/restoreUser/{$user->id}")->assertRedirect();
        $this->assertNotSoftDeleted($user);
    }

    public function test_sanctum_token_can_access_the_user_endpoint(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test', ['*'], now()->addHour());

        $this->getJson('/api/user')->assertUnauthorized();
        $this->withToken($token->plainTextToken)->getJson('/api/user')
            ->assertOk()->assertJsonPath('id', $user->id);
    }

    public function test_password_reset_and_contact_forms_can_send_mail(): void
    {
        $user = User::factory()->create();
        $this->get('/password/reset')->assertOk();
        $this->post('/password/email', ['email' => $user->email])
            ->assertSessionHasNoErrors()->assertSessionHas('status');

        $this->get('/contact')->assertOk();
        $this->post('/contact', [
            'name' => $user->name,
            'email' => $user->email,
            'message' => 'テストのお問い合わせ',
        ])->assertSessionHas('success');
    }
}
