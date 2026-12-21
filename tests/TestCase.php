<?php

namespace Tests;

use App\Models\Employee;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function createEmployee(array $attributes = []): Employee
    {
        return Employee::create(array_merge([
            'name' => 'Admin User',
            'role' => 'admin',
            'email' => 'employee'.uniqid().'@example.com',
            'password' => 'password123',
        ], $attributes));
    }
}
