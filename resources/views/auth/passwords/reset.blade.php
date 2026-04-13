<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | {{ $appSettings['site_name'] ?? 'E-Jurnal Guru' }}</title>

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
            <i class="fa-solid fa-shield-halved text-2xl"></i>
        </div>
        <h1 class="text-xl font-black text-white tracking-tight uppercase tracking-widest">Konfirmasi OTP</h1>
        <p class="text-indigo-100 text-[9px] mt-1 font-bold uppercase opacity-80 letter tracking-[0.2em]">Masukkan Kode & Password Baru</p>
        </div>

        <div class="p-8">
        @if($errors->any())
            <div class="bg-red-50 text-red-600 text-xs p-3 rounded-xl mb-6 border border-red-100">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('status'))
            <div class="bg-emerald-50 text-emerald-600 text-xs p-4 rounded-xl mb-6 border border-emerald-100">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-3 text-center">6-Digit Kode OTP</label>
                <input type="text" name="otp_code" maxlength="6" required autofocus
                    class="w-full text-center tracking-[1em] text-2xl font-black py-4 rounded-2xl border-2 border-slate-100 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 outline-none transition-all"
                    placeholder="000000">
                <p class="mt-2 text-center text-[10px] text-gray-400 italic">Silakan periksa kotak masuk email Anda.</p>
            </div>

            <div class="pt-4 border-t border-slate-50 space-y-4">
                <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Password Baru</label>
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
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Ulangi Password Baru</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-shield-halved text-gray-400 text-xs"></i>
                    </div>
                    <input type="password" name="password_confirmation" required
                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-sm"
                    placeholder="Harus sama dengan di atas">
                </div>
                </div>
            </div>

            <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-4 rounded-2xl shadow-lg shadow-indigo-100 transition duration-200 text-sm mt-2">
            Ganti Password & Login
            </button>

            <div class="text-center pt-2">
                <p class="text-[10px] text-gray-400">Tidak menerima kode? 
                    <a href="{{ route('password.request') }}" class="text-indigo-600 font-bold hover:underline">Kirim ulang</a>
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
