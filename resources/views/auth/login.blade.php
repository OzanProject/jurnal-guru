<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | {{ $appSettings['site_name'] ?? 'E-Jurnal Guru' }}</title>
  
  <!-- Favicon -->
  @if(isset($appSettings['logo']) && $appSettings['logo'])
    <link rel="icon" type="image/png" href="{{ asset($appSettings['logo']) }}">
  @endif

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>

<body class="bg-slate-50 flex flex-col items-center justify-center min-h-screen px-4 py-12">

  <!-- Wrapper to prevent side-by-side layout (Fix Footer loncat) -->
  <div class="max-w-md w-full">
    <div class="bg-white rounded-3xl shadow-2xl shadow-indigo-100 border border-slate-100 overflow-hidden">
        <div class="bg-indigo-600 px-6 py-10 text-center bg-gradient-to-br from-indigo-600 to-indigo-800">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-white/10 mb-5 text-white shadow-xl backdrop-blur-sm border border-white/20 mx-auto">
            @if(isset($appSettings['logo']) && $appSettings['logo'])
                <img src="{{ asset($appSettings['logo']) }}" class="h-12 w-12 object-contain">
            @else
                <i class="fa-solid fa-book-open text-3xl"></i>
            @endif
        </div>
        <h1 class="text-2xl font-black text-white tracking-tight uppercase tracking-widest">{{ $appSettings['site_name'] ?? 'E-Jurnal Guru' }}</h1>
        <p class="text-indigo-100 text-[10px] mt-2 font-bold uppercase opacity-80 letter tracking-[0.2em]">Sistem Jurnal Mengajar Digital</p>
        </div>

        <div class="p-8">
        @if($errors->any())
            <div class="bg-red-50 text-red-600 text-sm p-3 rounded-lg mb-6 border border-red-100 flex items-start">
            <i class="fa-solid fa-circle-exclamation mt-0.5 mr-2"></i>
            <span>{{ $errors->first() }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-600 text-sm p-3 rounded-lg mb-6 border border-emerald-100 flex items-start">
            <i class="fa-solid fa-circle-check mt-0.5 mr-2"></i>
            <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-5">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-envelope text-gray-400"></i>
                </div>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none"
                placeholder="nama@sekolah.com">
            </div>
            </div>

            <div class="mb-6">
            <div class="flex justify-between items-center mb-2">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 hover:underline transition">Lupa Password?</a>
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-lock text-gray-400"></i>
                </div>
                <input type="password" id="password" name="password" required
                class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none"
                placeholder="••••••••">
            </div>
            </div>

            <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-indigo-100 transition duration-200">
            Masuk ke Sistem
            </button>

            <div class="text-center mt-6">
                <p class="text-xs text-gray-400">Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:underline italic">Daftar Akun Guru</a>
                </p>
            </div>
        </form>
        </div>
    </div>

    <p class="text-center text-xs text-gray-400 mt-8">
        &copy; {{ date('Y') }} {{ $appSettings['site_name'] ?? 'Sistem Manajemen Jurnal' }}.
    </p>
  </div>

</body>

</html>

</html>