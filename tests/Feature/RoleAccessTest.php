<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed roles
        $this->artisan('db:seed', ['--class' => 'RolesTableSeeder']);
    }

    /** @test */
    public function super_admin_can_access_admin_dashboard()
    {
        $role = Role::where('slug', 'super_admin')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/admin/dashboard');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function supervisor_can_access_supervisor_dashboard()
    {
        $role = Role::where('slug', 'supervisor')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/supervisor/dashboard');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function coordinator_can_access_coordinator_dashboard()
    {
        $role = Role::where('slug', 'coordinator')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/coordinator/dashboard');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function ojt_student_can_access_ojt_dashboard()
    {
        $role = Role::where('slug', 'ojt_student')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/ojt/dashboard');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function supervisor_cannot_access_admin_routes()
    {
        $role = Role::where('slug', 'supervisor')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/admin/dashboard');
        
        $response->assertStatus(403);
    }

    /** @test */
    public function coordinator_cannot_access_admin_routes()
    {
        $role = Role::where('slug', 'coordinator')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/admin/dashboard');
        
        $response->assertStatus(403);
    }

    /** @test */
    public function ojt_student_cannot_access_admin_routes()
    {
        $role = Role::where('slug', 'ojt_student')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/admin/dashboard');
        
        $response->assertStatus(403);
    }

    /** @test */
    public function super_admin_can_access_supervisor_routes()
    {
        $role = Role::where('slug', 'super_admin')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/supervisor/dashboard');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function super_admin_can_access_coordinator_routes()
    {
        $role = Role::where('slug', 'super_admin')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/coordinator/dashboard');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function coordinator_cannot_access_supervisor_routes()
    {
        $role = Role::where('slug', 'coordinator')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/supervisor/dashboard');
        
        $response->assertStatus(403);
    }

    /** @test */
    public function supervisor_cannot_access_coordinator_routes()
    {
        $role = Role::where('slug', 'supervisor')->first();
        $user = User::factory()->create(['role_id' => $role->id]);

        $response = $this->actingAs($user)->get('/coordinator/dashboard');
        
        $response->assertStatus(403);
    }

    /** @test */
    public function user_role_helper_methods_work_correctly()
    {
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        $coordinatorRole = Role::where('slug', 'coordinator')->first();
        $studentRole = Role::where('slug', 'ojt_student')->first();

        $superAdmin = User::factory()->create(['role_id' => $superAdminRole->id]);
        $supervisor = User::factory()->create(['role_id' => $supervisorRole->id]);
        $coordinator = User::factory()->create(['role_id' => $coordinatorRole->id]);
        $student = User::factory()->create(['role_id' => $studentRole->id]);

        $this->assertTrue($superAdmin->isSuperAdmin());
        $this->assertFalse($superAdmin->isSupervisor());
        $this->assertFalse($superAdmin->isCoordinator());
        $this->assertFalse($superAdmin->isOjtStudent());

        $this->assertFalse($supervisor->isSuperAdmin());
        $this->assertTrue($supervisor->isSupervisor());
        $this->assertFalse($supervisor->isCoordinator());
        $this->assertFalse($supervisor->isOjtStudent());

        $this->assertFalse($coordinator->isSuperAdmin());
        $this->assertFalse($coordinator->isSupervisor());
        $this->assertTrue($coordinator->isCoordinator());
        $this->assertFalse($coordinator->isOjtStudent());

        $this->assertFalse($student->isSuperAdmin());
        $this->assertFalse($student->isSupervisor());
        $this->assertFalse($student->isCoordinator());
        $this->assertTrue($student->isOjtStudent());
    }

    /** @test */
    public function role_hierarchy_levels_are_correct()
    {
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $coordinatorRole = Role::where('slug', 'coordinator')->first();
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        $studentRole = Role::where('slug', 'ojt_student')->first();

        $this->assertEquals(4, $superAdminRole->hierarchy_level);
        $this->assertEquals(3, $coordinatorRole->hierarchy_level);
        $this->assertEquals(2, $supervisorRole->hierarchy_level);
        $this->assertEquals(1, $studentRole->hierarchy_level);
    }

    /** @test */
    public function dashboard_redirects_to_correct_role_dashboard()
    {
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        $coordinatorRole = Role::where('slug', 'coordinator')->first();

        $superAdmin = User::factory()->create(['role_id' => $superAdminRole->id]);
        $supervisor = User::factory()->create(['role_id' => $supervisorRole->id]);
        $coordinator = User::factory()->create(['role_id' => $coordinatorRole->id]);

        $this->actingAs($superAdmin)->get('/dashboard')
            ->assertRedirect('/admin/dashboard');

        $this->actingAs($supervisor)->get('/dashboard')
            ->assertRedirect('/supervisor/dashboard');

        $this->actingAs($coordinator)->get('/dashboard')
            ->assertRedirect('/coordinator/dashboard');
    }
}
