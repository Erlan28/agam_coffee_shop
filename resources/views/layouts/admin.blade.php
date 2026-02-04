<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Agam Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-amber-900 to-amber-800 text-white shadow-lg">
            <div class="h-20 flex items-center px-6 border-b border-amber-700">
                <i class="fas fa-coffee mr-3 text-2xl"></i>
                <div>
                    <h1 class="text-xl font-bold">Agam Coffee</h1>
                    <p class="text-xs text-amber-100">Admin Panel</p>
                </div>
            </div>

            <nav class="mt-6 pb-4">
                <a href="{{ route('admin.dashboard') }}" class="@if(request()->routeIs('admin.dashboard')) bg-amber-700 @endif flex items-center px-6 py-3 hover:bg-amber-700 transition">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
                <a href="{{ route('admin.menu.index') }}" class="@if(request()->routeIs('admin.menu.*')) bg-amber-700 @endif flex items-center px-6 py-3 hover:bg-amber-700 transition">
                    <i class="fas fa-list w-5"></i>
                    <span class="ml-3">Kelola Menu</span>
                </a>
                <a href="{{ route('admin.order.index') }}" class="@if(request()->routeIs('admin.order.*')) bg-amber-700 @endif flex items-center px-6 py-3 hover:bg-amber-700 transition">
                    <i class="fas fa-shopping-cart w-5"></i>
                    <span class="ml-3">Pesanan</span>
                </a>
                <a href="{{ route('admin.gallery.index') }}" class="@if(request()->routeIs('admin.gallery.*')) bg-amber-700 @endif flex items-center px-6 py-3 hover:bg-amber-700 transition">
                    <i class="fas fa-images w-5"></i>
                    <span class="ml-3">Galeri</span>
                </a>
                <a href="{{ route('admin.contact.index') }}" class="@if(request()->routeIs('admin.contact.*')) bg-amber-700 @endif flex items-center px-6 py-3 hover:bg-amber-700 transition">
                    <i class="fas fa-envelope w-5"></i>
                    <span class="ml-3">Pesan Masuk</span>
                </a>
                <a href="{{ route('admin.profile.show') }}" class="@if(request()->routeIs('admin.profile.*')) bg-amber-700 @endif flex items-center px-6 py-3 hover:bg-amber-700 transition">
                    <i class="fas fa-user-cog w-5"></i>
                    <span class="ml-3">Profil</span>
                </a>
            </nav>

            <div class="absolute bottom-0 w-64 border-t border-amber-700">
                <form action="{{ route('admin.logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-6 py-3 hover:bg-red-700 transition text-left">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span class="ml-3">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-white shadow-sm border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.profile.show') }}" class="flex items-center gap-2 hover:text-amber-600 transition">
                            <span class="text-gray-600 hover:text-amber-600">{{ Auth::user()->name ?? 'Admin' }}</span>
                            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Admin' }}&background=d97706&color=fff" alt="Avatar" class="w-10 h-10 rounded-full hover:ring-2 hover:ring-amber-600 transition">
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="max-w-7xl mx-auto px-6 py-8">
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center gap-3">
                        <i class="fas fa-check-circle text-green-600"></i>
                        <span class="text-green-800">{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <h6 class="text-red-800 font-semibold mb-2">Gagal Validasi!</h6>
                        <ul class="text-red-700 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
