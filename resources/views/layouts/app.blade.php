<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion Factures')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-white shadow-md print:hidden">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col gap-3 py-4 md:flex-row md:justify-between md:items-center">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                    <a href="{{ route('dashboard') }}" class="text-gray-900 font-bold">
                        Sonalgaz - Gestion Factures
                    </a>
                    <a href="{{ route('courriers.index') }}" class="text-gray-600 hover:text-gray-900">
                        Courriers
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="text-gray-600 hover:text-gray-900">
                        Fournisseurs
                    </a>
                    <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-900">
                        Factures
                    </a>
                    @if (auth()->user()->hasRole('ROLE_ADMIN'))
                        <a href="{{ route('users.index') }}" class="text-gray-600 hover:text-gray-900">
                            Utilisateurs
                        </a>
                    @endif
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600">
                        {{ auth()->user()->name }}
                        @if (auth()->user()->role)
                            <span class="text-gray-400">({{ auth()->user()->role->label }})</span>
                        @endif
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="max-w-7xl mx-auto mt-4 px-4 print:hidden">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="max-w-7xl mx-auto mt-4 px-4 print:hidden">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="max-w-7xl mx-auto py-6 px-4">
        @yield('content')
    </main>
</body>
</html>
