<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Notice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin login page loads successfully.
     */
    public function test_admin_login_page_renders(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('Authenticate Securely');
    }

    /**
     * Test admin authentication works.
     */
    public function test_admin_can_login_with_correct_credentials(): void
    {
        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * Test non-admin user cannot login via admin portal.
     */
    public function test_non_admin_cannot_login_via_admin_portal(): void
    {
        $student = User::create([
            'name' => 'Test Student',
            'email' => 'student@test.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'student@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test admin dashboard access protection.
     */
    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_admin_dashboard(): void
    {
        $student = User::create([
            'name' => 'Test Student',
            'email' => 'student@test.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $response = $this->actingAs($student)->get('/admin/dashboard');

        $response->assertRedirect(route('student.dashboard'));
    }

    public function test_admin_can_access_admin_dashboard_and_see_users(): void
    {
        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $student = User::create([
            'name' => 'John Student',
            'email' => 'john@test.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $educator = User::create([
            'name' => 'Jane Educator',
            'email' => 'jane@test.com',
            'password' => Hash::make('password123'),
            'role' => 'educator',
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('John Student');
        $response->assertSee('Jane Educator');
    }

    /**
     * Test admin can remove a user.
     */
    public function test_admin_can_remove_a_user(): void
    {
        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $student = User::create([
            'name' => 'Remove Me',
            'email' => 'remove@test.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $student->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $student->id]);
    }

    /**
     * Test admin cannot delete themselves.
     */
    public function test_admin_cannot_delete_themselves(): void
    {
        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin->id));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    /**
     * Test notice posting and notification dispatching.
     */
    public function test_admin_can_create_notice_which_notifies_users(): void
    {
        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $student = User::create([
            'name' => 'Student Recipient',
            'email' => 'student@test.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $educator = User::create([
            'name' => 'Educator Recipient',
            'email' => 'educator@test.com',
            'password' => Hash::make('password123'),
            'role' => 'educator',
        ]);

        $response = $this->actingAs($admin)->post('/admin/notices', [
            'title' => 'Important Broadcast',
            'message' => 'This is a message from the system administrator.',
        ]);

        $response->assertRedirect(route('admin.notices.index'));
        $this->assertDatabaseHas('notices', [
            'title' => 'Important Broadcast',
            'posted_by' => $admin->id,
            'subject_id' => null,
        ]);

        // Assert notification database records were created for recipients
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $student->id,
            'notifiable_type' => User::class,
        ]);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $educator->id,
            'notifiable_type' => User::class,
        ]);
    }
}
