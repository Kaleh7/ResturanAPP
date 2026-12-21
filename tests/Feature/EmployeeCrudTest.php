<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EmployeeCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_employees_index(): void
    {
        $admin = $this->createEmployee(['name' => 'Boss Admin']);

        $this->actingAs($admin, 'employee')
            ->get('/employees')
            ->assertOk()
            ->assertSee('Boss Admin');
    }

    public function test_admin_can_view_create_employee_form(): void
    {
        $this->actingAs($this->createEmployee(), 'employee')
            ->get('/employees/create')
            ->assertOk()
            ->assertSee('Add Employee');
    }

    public function test_admin_can_create_an_employee(): void
    {
        $this->actingAs($this->createEmployee(), 'employee')
            ->post('/employees', [
                'name' => 'New Staff',
                'role' => 'operation',
                'email' => 'staff@example.com',
                'password' => 'secret123',
            ])
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseHas('employees', [
            'name' => 'New Staff',
            'role' => 'operation',
            'email' => 'staff@example.com',
        ]);
    }

    public function test_admin_can_view_an_employee(): void
    {
        $admin = $this->createEmployee();
        $target = $this->createEmployee(['name' => 'Target Staff', 'email' => 'target@example.com']);

        $this->actingAs($admin, 'employee')
            ->get(route('employees.show', $target))
            ->assertOk()
            ->assertSee('Target Staff')
            ->assertSee('target@example.com');
    }

    public function test_admin_can_update_employee_without_changing_password(): void
    {
        $admin = $this->createEmployee();
        $target = $this->createEmployee([
            'name' => 'Old Name',
            'role' => 'operation',
            'email' => 'keep@example.com',
            'password' => 'originalpass',
        ]);

        $this->actingAs($admin, 'employee')
            ->put(route('employees.update', $target), [
                'name' => 'Updated Name',
                'role' => 'admin',
                'email' => 'keep@example.com',
                'password' => '',
            ])
            ->assertRedirect(route('employees.index'));

        $target->refresh();
        $this->assertSame('Updated Name', $target->name);
        $this->assertSame('admin', $target->role);
        $this->assertTrue(Hash::check('originalpass', $target->password));
    }

    public function test_admin_can_update_employee_password(): void
    {
        $admin = $this->createEmployee();
        $target = $this->createEmployee([
            'email' => 'changepw@example.com',
            'password' => 'originalpass',
        ]);

        $this->actingAs($admin, 'employee')
            ->put(route('employees.update', $target), [
                'name' => $target->name,
                'role' => $target->role,
                'email' => 'changepw@example.com',
                'password' => 'newpassword123',
            ])
            ->assertRedirect(route('employees.index'));

        $target->refresh();
        $this->assertTrue(Hash::check('newpassword123', $target->password));
    }

    public function test_admin_can_delete_an_employee(): void
    {
        $admin = $this->createEmployee();
        $target = $this->createEmployee(['email' => 'delete@example.com']);

        $this->actingAs($admin, 'employee')
            ->delete(route('employees.destroy', $target))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees', [
            'id' => $target->id,
        ]);
    }
}
