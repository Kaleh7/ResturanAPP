<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Restaurant')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: sans-serif; margin: 0; color: #111827; background: #f9fafb; }
        nav {
            background: #1f2937;
            color: #fff;
            padding: 12px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .nav-group { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; }
        nav a { color: #f3f4f6; text-decoration: none; font-weight: 500; }
        nav a:hover { text-decoration: underline; }
        nav .brand { font-weight: 700; font-size: 1.1em; color: #fff; margin-right: 8px; }
        nav form { display: inline; margin: 0; }
        nav .nav-btn {
            background: #dc2626;
            color: #fff;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
        }
        main { max-width: 950px; margin: 32px auto; padding: 24px; background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .button { display: inline-block; padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 4px; margin-bottom: 16px; }
        .button-green { padding: 10px 18px; background: #16a34a; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 1em; margin-bottom: 24px; }
        .button-danger { padding: 8px 14px; background: #dc2626; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .alert { padding: 10px 14px; background: #dcfce7; color: #166534; border-radius: 4px; margin-bottom: 16px; }
        .alert-error { padding: 10px 14px; background: #fee2e2; color: #991b1b; border-radius: 4px; margin-bottom: 16px; }
        .card { border: 1px solid #ddd; border-radius: 6px; padding: 20px; margin-bottom: 16px; }
        .form-box { max-width: 480px; }
        .form-box label { display: block; margin-top: 12px; font-weight: bold; }
        .form-box input, .form-box select { width: 100%; padding: 8px; margin-top: 4px; }
        .form-box button { margin-top: 16px; padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: #dc2626; font-size: 0.9em; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; vertical-align: top; }
        th, tfoot td { background: #f3f4f6; font-weight: bold; }
        table form { display: inline; }
        input[type="number"].qty-input { width: 65px; padding: 4px; }
        .order-card { border: 1px solid #ddd; border-radius: 6px; padding: 16px; margin-bottom: 20px; }
        .order-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .status { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 0.85em; font-weight: bold; background: #e5e7eb; color: #1f2937; text-transform: capitalize; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-preparing { background: #dbeafe; color: #1e40af; }
        .status-delivered { background: #dcfce7; color: #166534; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <nav>
        <div class="nav-group">
            <a href="{{ route('menuitems.index') }}" class="brand">RestuAPP</a>
            <a href="{{ route('menuitems.index') }}">Menu</a>
            <a href="{{ route('sections.index') }}">Sections</a>

            @auth('customer')
                <a href="{{ route('cart.index') }}">Cart</a>
                <a href="{{ route('orders.mine') }}">My orders</a>
                <a href="{{ route('customers.me') }}">Profile</a>
            @endauth

            @auth('employee')
                <a href="{{ route('orders.index') }}">Orders</a>
                <a href="{{ route('employees.index') }}">Employees</a>
            @endauth
        </div>

        <div class="nav-group">
            @guest('customer')
                <a href="{{ route('customers.login') }}">Customer Login</a>
                <a href="{{ route('customers.register') }}">Register</a>
            @endguest

            @auth('customer')
                <form method="POST" action="{{ route('customers.logout') }}">
                    @csrf
                    <button type="submit" class="nav-btn">Customer Logout</button>
                </form>
            @endauth

            @guest('employee')
                <a href="{{ route('employee.login') }}">Staff Login</a>
            @endguest

            @auth('employee')
                <form method="POST" action="{{ route('employee.logout') }}">
                    @csrf
                    <button type="submit" class="nav-btn">Staff Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
