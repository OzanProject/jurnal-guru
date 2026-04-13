<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi Guru | {{ $appSettings['site_name'] ?? 'E-Jurnal Guru' }}</title>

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

  <div class="max-w-md w-full">
    <div class="bg-white rounded-3xl shadow-2xl shadow-indigo-100 border border-slate-100 overflow-hidden">
        <div class="bg-indigo-600 px-6 py-8 text-center bg-gradient-to-br from-indigo-600 to-indigo-800">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/10 mb-4 text-white shadow-xl backdrop-blur-sm border border-white/20 mx-auto">
            @if(isset($appSettings['logo']) && $appSettings['logo'])
                <img src="{{ asset($appSettings['logo']) }}" class="h-10 w-10 object-contain">
            @else
                <i class="fa-solid fa-user-plus text-2xl"></i>
            @endif
        </div>
        <h1 class="text-xl font-black text-white tracking-tight uppercase tracking-widest">Daftar Akun Guru</h1>
        <p class="text-indigo-100 text-[9px] mt-1 font-bold uppercase opacity-80 letter tracking-[0.2em]">{{ $appSettings['site_name'] ?? 'E-Jurnal Monitoring' }}</p>
        </div>

        <div class="p-8">
        @if($errors->any())
            <div class="bg-red-50 text-red-600 text-xs p-3 rounded-lg mb-6 border border-red-100">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-user text-gray-400 text-xs"></i>
                </div>
                <input type="text" name="name" value="{{ old('name') }}" required
                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm"
                placeholder="Contoh: Budi Santoso, S.Pd">
            </div>
            </div>

            <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Alamat Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-envelope text-gray-400 text-xs"></i>
                </div>
                <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm"
                placeholder="nama@email.com">
            </div>
            </div>

            <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Password</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-lock text-gray-400 text-xs"></i>
                </div>
                <input type="password" name="password" required
                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm"
                placeholder="Minimal 8 karakter">
            </div>
            </div>

            <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Konfirmasi Password</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-shield-halved text-gray-400 text-xs"></i>
                </div>
                <input type="password" name="password_confirmation" required
                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm"
                placeholder="Ulangi password">
            </div>
            </div>

            <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-indigo-100 transition duration-200 text-sm mt-2">
            Buat Akun Sekarang
            </button>

            <div class="text-center pt-4">
                <p class="text-xs text-gray-500">Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">Masuk di sini</a>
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
