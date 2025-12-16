<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HANDA - Admin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
        .sidebar {
            background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
        }
        .nav-link {
            transition: all 0.2s ease;
        }
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }
        .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            border-left: 3px solid #60a5fa;
        }
        .logout-btn {
            transition: all 0.2s ease;
        }
        .logout-btn:hover {
            background: #dc2626;
            transform: translateX(4px);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="sidebar w-64 text-white fixed h-full overflow-y-auto shadow-xl">
            <div class="p-6">
                <div class="flex items-center justify-center mb-8 pb-6 border-b border-blue-400/30">
                    <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-semibold">HANDA</h1>
                        <p class="text-xs text-blue-200">Admin Portal</p>
                    </div>
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }} flex items-center px-4 py-3 rounded-lg text-sm">
                        <i class="fas fa-dashboard mr-3 w-5"></i> Dashboard
                    </a>
                    
                    <a href="{{ route('disaster-predictions.index') }}" class="nav-link {{ request()->routeIs('predictions.*') ? 'active' : '' }} flex items-center px-4 py-3 rounded-lg text-sm">
                        <i class="fas fa-cloud-bolt mr-3 w-5"></i> Predictions
                    </a>
                    <a href="{{ route('evacuation-areas.index') }}" class="nav-link {{ request()->routeIs('evacuation-areas.*') ? 'active' : '' }} flex items-center px-4 py-3 rounded-lg text-sm">
                        <i class="fas fa-house-flag mr-3 w-5"></i> Evacuation Areas
                    </a>
                    <a href="{{ route('facilities.index') }}" class="nav-link {{ request()->routeIs('facilities.*') ? 'active' : '' }} flex items-center px-4 py-3 rounded-lg text-sm">
                        <i class="fas fa-hospital mr-3 w-5"></i> Facilities
                    </a>
                    <a href="{{ route('families.index') }}" class="nav-link {{ request()->routeIs('families.*') ? 'active' : '' }} flex items-center px-4 py-3 rounded-lg text-sm">
                        <i class="fas fa-people-roof mr-3 w-5"></i> Families
                    </a>
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }} flex items-center px-4 py-3 rounded-lg text-sm">
                        <i class="fas fa-file-chart-line mr-3 w-5"></i> Reports
                    </a>
                </nav>
                <div class="mt-8 pt-6 border-t border-blue-400/30">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn w-full flex items-center px-4 py-3 rounded-lg bg-red-700/80 text-sm">
                            <i class="fas fa-sign-out mr-3 w-5"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-8">
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded mb-6 shadow-sm">
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded mb-6 shadow-sm">
                    <p class="text-sm">{{ session('error') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded mb-6 shadow-sm">
                    <ul class="text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
