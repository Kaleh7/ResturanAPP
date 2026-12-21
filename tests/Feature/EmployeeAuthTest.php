<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_login_page_can_be_rendered(): void
    {
        $this->get('/employee/login')
            ->assertOk()
            ->assertSee('Employee Log In');
    }

    public function test_employee_can_login_with_valid_credentials(): void
    {
        $employee = $this->createEmployee([
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $this->post('/employee/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('employees.index'));

        $this->assertAuthenticatedAs($employee, 'employee');
    }

    public function test_employee_cannot_login_with_invalid_password(): void
    {
        $this->createEmployee([
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $this->from('/employee/login')
            ->post('/employee/login', [
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect('/employee/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest('employee');
    }

    public function test_guest_is_redirected_to_employee_login_when_visiting_employees(): void
    {
        $this->get('/employees')
            ->assertRedirect(route('employee.login'));
    }

    public function test_logged_in_employee_is_redirected_from_employee_login(): void
    {
        $employee = $this->createEmployee();

        $this->actingAs($employee, 'employee')
            ->get('/employee/login')
            ->assertRedirect(route('employees.index'));
    }

    public function test_employee_can_logout(): void
    {
        $employee = $this->createEmployee();

        $this->actingAs($employee, 'employee')
            ->post('/employee/logout')
            ->assertRedirect(route('employee.login'));

        $this->assertGuest('employee');
    }

    public function test_customer_session_cannot_access_employee_pages(): void
    {
        $customer = Customer::create([
            'name' => 'Jane Customer',
            'phone_number' => '0910000001',
            'email' => 'jane@example.com',
            'password' => 'password123',
        ]);

        $this->actingAs($customer, 'customer')
            ->get('/employees')
            ->assertRedirect(route('employee.login'));
    }

    public function test_operation_employee_gets_403_on_employee_pages(): void
    {
        $operator = $this->createEmployee(['role' => 'operation']);

        $this->actingAs($operator, 'employee')
            ->get('/employees')
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_employee_login_on_menuitems_create(): void
    {
        $this->get('/menuitems/create')
            ->assertRedirect(route('employee.login'));
    }
}
