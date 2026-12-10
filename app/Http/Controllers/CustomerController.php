<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginCustomerRequest;
use App\Http\Requests\RegisterCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function showRegister(): View
    {
        return view('customers.register');
    }

    public function register(RegisterCustomerRequest $request): RedirectResponse
    {
        $customer = Customer::create($request->validated());
        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();

        return redirect()->route('customers.me');
    }

    public function showLogin(): View
    {
        return view('customers.login');
    }

    public function login(LoginCustomerRequest $request): RedirectResponse
    {
        if (! Auth::guard('customer')->attempt($request->validated())) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('customers.me'));
    }

    public function me(): View
    {
        return view('customers.me', ['customer' => Auth::guard('customer')->user()]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customers.login');
    }
}