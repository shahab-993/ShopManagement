
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shop Management') | Shop System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        <aside class="w-64 bg-slate-900 text-white min-h-screen flex flex-col">

            <div class="px-6 py-6 border-b border-slate-700">
                <h1 class="text-2xl font-bold text-white">
                    Shop Management
                </h1>
                <p class="text-sm text-slate-400 mt-1">
                    Management System
                </p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">

                <a href="{{ route('categories.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>

                <div class="pt-4 pb-2 px-4 text-xs uppercase text-slate-400">
                    Management
                </div>

                <a href="{{ route('categories.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    📁 Categories
                </a>

                <a href="{{ route('units.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    ⚖️ Units
                </a>

                <a href="{{ route('products.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    📦 Products
                </a>

                <a href="{{ route('customers.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    👥 Customers
                </a>

                <div class="pt-4 pb-2 px-4 text-xs uppercase text-slate-400">
                    Transactions
                </div>

                <a href="{{ route('purchases.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    🛒 Purchases
                </a>

                <a href="{{ route('sales.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    💰 Sales
                </a>

                <a href="{{ route('expenses.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    💳 Expenses
                </a>

                <div class="pt-4 pb-2 px-4 text-xs uppercase text-slate-400">
                    System
                </div>

                <a href="{{ route('settings.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                    ⚙️ Settings
                </a>

            </nav>

            <div class="p-4 border-t border-slate-700 text-sm text-slate-400">
                Shop Management System
                <div class="mt-1">Version 1.0</div>
            </div>

        </aside>

        {{-- Main Content --}}
        <div class="flex-1 min-w-0">

            <header class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-semibold">
                        @yield('page-title', 'Dashboard')
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Welcome to your shop management system
                    </p>
                </div>

                <div class="text-sm text-gray-600">
                    <span class="font-medium">Admin</span>
                </div>
            </header>

            <main class="p-8">

                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </main>

        </div>

    </div>

</body>
</html>
