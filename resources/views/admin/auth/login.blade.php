<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Coffee Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-amber-900 via-amber-800 to-amber-900 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <!-- Card -->
        <div class="bg-white rounded-lg shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-amber-700 to-amber-600 px-6 py-8 text-center">
                <i class="fas fa-coffee text-4xl text-white mb-3 block"></i>
                <h1 class="text-3xl font-bold text-white">Agam Coffee Shop</h1>
                <p class="text-amber-100 mt-2">Admin Panel</p>
            </div>

            <!-- Form -->
            <div class="px-6 py-8">
                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    
                    <div class="mb-6">
                        <label for="email" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-envelope mr-2 text-amber-600"></i>Email
                        </label>
                        <input type="email" id="email" name="email" 
                               class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-amber-500 transition @error('email') border-red-500 @enderror" 
                               placeholder="nama@email.com" required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="password" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-lock mr-2 text-amber-600"></i>Password
                        </label>
                        <input type="password" id="password" name="password" 
                               class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-amber-500 transition @error('password') border-red-500 @enderror" 
                               placeholder="••••••••" required>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white font-bold py-2 rounded-lg transition duration-300 flex items-center justify-center gap-2">
                        <i class="fas fa-sign-in-alt"></i>
                        Masuk
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 text-center border-t border-gray-200">
                <p class="text-gray-600 text-sm">© {{ date('Y') }} Agam Coffee Admin. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
