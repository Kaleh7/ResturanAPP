<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmployeeAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('employees.login');
    }

    public function login(EmployeeLoginRequest $request): RedirectResponse
    {
        if (! Auth::guard('employee')->attempt($request->validated())) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('employees.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('employee')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('employee.login');
    }
}
