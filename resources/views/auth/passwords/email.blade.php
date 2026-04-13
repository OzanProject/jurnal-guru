<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password | {{ $appSettings['site_name'] ?? 'E-Jurnal Guru' }}</title>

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
    <div class="bg-white rounded-3xl shadow-2xl shadow-rose-100 border border-slate-100 overflow-hidden">
        <div class="bg-rose-600 px-6 py-8 text-center bg-gradient-to-br from-rose-600 to-rose-800">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/10 mb-4 text-white shadow-xl backdrop-blur-sm border border-white/20 mx-auto">
                <i class="fa-solid fa-key text-2xl"></i>
            </div>
            <h1 class="text-xl font-black text-white tracking-tight uppercase tracking-widest">Lupa Password?</h1>
            <p class="text-rose-100 text-[9px] mt-1 font-bold uppercase opacity-80 letter tracking-[0.2em]">Reset via Kode OTP Email</p>
        </div>

        <div class="p-8">
        @if($errors->any())
            <div class="bg-red-50 text-red-600 text-xs p-3 rounded-xl mb-6 border border-red-100 flex items-start">
                <i class="fa-solid fa-circle-exclamation mt-0.5 mr-2"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        @if(session('status'))
            <div class="bg-emerald-50 text-emerald-600 text-xs p-4 rounded-xl mb-6 border border-emerald-100 flex items-start">
                <i class="fa-solid fa-circle-check mt-0.5 mr-2"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
            @csrf

            <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Alamat Email Terdaftar</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-envelope text-gray-400 text-xs"></i>
                </div>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition outline-none text-sm"
                placeholder="nama@email.com">
            </div>
            <p class="mt-2 text-[10px] text-gray-400 px-1">Kami akan mengirimkan kode OTP 6-digit ke email ini untuk mengonfirmasi identitas Anda.</p>
            </div>

            <button type="submit"
            class="w-full bg-rose-600 hover:bg-rose-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-rose-100 transition duration-200 text-sm">
            Kirim Kode Verifikasi
            </button>

            <div class="text-center pt-2">
                <a href="{{ route('login') }}" class="text-xs text-indigo-600 font-bold hover:underline">
                    <i class="fa-solid fa-arrow-left-long mr-1"></i> Kembali ke Login
                </a>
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
