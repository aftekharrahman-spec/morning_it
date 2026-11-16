<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSecurityAndSidebarUpgradeTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, string $email, string $phone): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Account',
            'email' => $email,
            'phone' => $phone,
            'role' => $role,
            'password' => 'OldPass@2026',
            'remember_token' => 'old-token-value',
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    public function test_expenses_option_is_removed_from_admin_sidebar_dashboard_roles_and_routes(): void
    {
        $admin = $this->createUser('admin', 'admin@morningit.org', '01700000101');
        $manager = $this->createUser('manager', 'manager.dash@morningit.org', '01700000109');

        $dashboardRes = $this->actingAs($admin)->get('/admin/dashboard');
        $dashboardRes->assertStatus(200)
            ->assertDontSee('<span>Expenses</span>', false)
            ->assertDontSee('/admin/expenses', false)
            ->assertDontSee('Expense &amp; Accounts', false)
            ->assertDontSee('FINANCIAL &amp; REVENUE INTELLIGENCE', false)
            ->assertDontSee('রাজস্ব, ইনভয়েস ও পে-আউট হিসাব', false)
            ->assertSee('Students')
            ->assertSee('Teachers')
            ->assertSee('Admissions')
            ->assertSee('Micro Job Proofs')
            ->assertSee('Payouts')
            ->assertSee('Revenue')
            ->assertSee('Invoices &amp; Receipts', false)
            ->assertSee('Change Password', false)
            ->assertSee('/admin/change-password', false);

        $this->actingAs($manager)
            ->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertDontSee('FINANCIAL &amp; REVENUE INTELLIGENCE', false)
            ->assertDontSee('রাজস্ব, ইনভয়েস ও পে-আউট হিসাব', false);

        $rolesRes = $this->actingAs($admin)->get('/admin/roles');
        $rolesRes->assertStatus(200)
            ->assertDontSee('view_expenses', false)
            ->assertDontSee('Expenses (অফিস ও ল্যাব ব্যয়)', false);

        $this->actingAs($admin)
            ->get('/admin/expenses')
            ->assertStatus(404);
    }

    public function test_admin_can_view_dedicated_change_password_page_and_non_admins_are_blocked(): void
    {
        $admin = $this->createUser('admin', 'admin.sec@morningit.org', '01700000102');
        $student = $this->createUser('student', 'student.sec@morningit.org', '01700000103');

        // Guests redirect to login
        $this->get('/admin/change-password')->assertRedirect('/login');
        $this->post('/admin/change-password', [])->assertRedirect('/login');

        // Non-admin student cannot access or submit admin password page
        $this->actingAs($student)->get('/admin/change-password')->assertRedirect('/login');
        $this->actingAs($student)->post('/admin/change-password', [
            'current_password' => 'OldPass@2026',
            'password' => 'NewPass@2026',
            'password_confirmation' => 'NewPass@2026',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('OldPass@2026', $student->fresh()->password));

        // Admin renders full Change Password page with required fields
        $res = $this->actingAs($admin)->get('/admin/change-password');
        $res->assertStatus(200)
            ->assertSee('Change Password')
            ->assertSee('name="current_password"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_admin_and_manager_can_securely_update_password_and_login_with_new_credentials(): void
    {
        $admin = $this->createUser('admin', 'admin.change@morningit.org', '01700000104');

        $res = $this->actingAs($admin)
            ->from('/admin/change-password')
            ->post('/admin/change-password', [
                'current_password' => 'OldPass@2026',
                'password' => 'BrandNew@2027',
                'password_confirmation' => 'BrandNew@2027',
            ]);

        $res->assertRedirect(route('admin.password.edit'));
        $res->assertSessionHas('success');

        $freshAdmin = $admin->fresh();
        $this->assertTrue(Hash::check('BrandNew@2027', $freshAdmin->password));
        $this->assertFalse(Hash::check('OldPass@2026', $freshAdmin->password));
        $this->assertNotSame('old-token-value', $freshAdmin->remember_token);

        // Manager can also access and update their own password cleanly
        $manager = $this->createUser('manager', 'manager.sec@morningit.org', '01700000105');

        $this->actingAs($manager)
            ->get('/admin/change-password')
            ->assertStatus(200);

        $mgrRes = $this->actingAs($manager)
            ->post('/admin/change-password', [
                'current_password' => 'OldPass@2026',
                'password' => 'ManagerNew#99',
                'password_confirmation' => 'ManagerNew#99',
            ]);

        $mgrRes->assertRedirect(route('admin.password.edit'));
        $this->assertTrue(Hash::check('ManagerNew#99', $manager->fresh()->password));

        // Real authentication check via /login endpoint with old vs new password
        $this->post('/logout');

        $this->post('/login', [
            'email' => 'admin.change@morningit.org',
            'password' => 'OldPass@2026',
        ])->assertSessionHasErrors();
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'admin.change@morningit.org',
            'password' => 'BrandNew@2027',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($freshAdmin);
    }

    public function test_admin_change_password_validation_rejects_wrong_current_weak_mismatched_and_identical_passwords(): void
    {
        $admin = $this->createUser('admin', 'admin.val@morningit.org', '01700000106');

        // 1. Wrong current password
        $this->actingAs($admin)
            ->from('/admin/change-password')
            ->post('/admin/change-password', [
                'current_password' => 'WrongPass123',
                'password' => 'StrongNew#2027',
                'password_confirmation' => 'StrongNew#2027',
            ])
            ->assertRedirect('/admin/change-password')
            ->assertSessionHasErrors(['current_password']);

        $this->assertTrue(Hash::check('OldPass@2026', $admin->fresh()->password));

        // 2. Weak (< 8 chars) password
        $this->actingAs($admin)
            ->from('/admin/change-password')
            ->post('/admin/change-password', [
                'current_password' => 'OldPass@2026',
                'password' => '123456',
                'password_confirmation' => '123456',
            ])
            ->assertRedirect('/admin/change-password')
            ->assertSessionHasErrors(['password']);

        // 3. Mismatched confirmation
        $this->actingAs($admin)
            ->from('/admin/change-password')
            ->post('/admin/change-password', [
                'current_password' => 'OldPass@2026',
                'password' => 'StrongNew#2027',
                'password_confirmation' => 'Different#2027',
            ])
            ->assertRedirect('/admin/change-password')
            ->assertSessionHasErrors(['password']);

        // 4. Same as current password
        $this->actingAs($admin)
            ->from('/admin/change-password')
            ->post('/admin/change-password', [
                'current_password' => 'OldPass@2026',
                'password' => 'OldPass@2026',
                'password_confirmation' => 'OldPass@2026',
            ])
            ->assertRedirect('/admin/change-password')
            ->assertSessionHasErrors(['password']);

        $this->assertTrue(Hash::check('OldPass@2026', $admin->fresh()->password));
    }

    public function test_admin_profile_modal_also_includes_current_password_and_updates_safely(): void
    {
        $admin = $this->createUser('admin', 'admin.modal@morningit.org', '01700000107');

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('name="current_password"', false);

        $res = $this->actingAs($admin)
            ->from('/admin/dashboard')
            ->post(route('admin.profile.update'), [
                'name' => 'Updated Admin Name',
                'email' => 'admin.modal@morningit.org',
                'current_password' => 'OldPass@2026',
                'new_password' => 'ModalNew#2027',
                'new_password_confirmation' => 'ModalNew#2027',
            ]);

        $res->assertRedirect('/admin/dashboard');
        $res->assertSessionHas('success');

        $fresh = $admin->fresh();
        $this->assertSame('Updated Admin Name', $fresh->name);
        $this->assertTrue(Hash::check('ModalNew#2027', $fresh->password));
    }
}
