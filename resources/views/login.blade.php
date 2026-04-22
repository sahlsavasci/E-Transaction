<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | E-Transaction</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="h-full">
    <div class="relative flex min-h-full items-center justify-center overflow-hidden px-6 py-12 lg:px-8">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(59,130,246,0.35),_transparent_35%),radial-gradient(circle_at_bottom,_rgba(14,165,233,0.18),_transparent_30%)]"></div>

        <div class="relative w-full max-w-md rounded-3xl border border-white/10 bg-white/8 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <div class="mb-8 text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-cyan-300">E-Transaction</p>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-white">Masuk ke Dashboard</h1>
                <p class="mt-3 text-sm text-slate-300">Kelola laporan transaksi dengan akses yang aman dan sederhana.</p>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-2xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-rose-400/30 bg-rose-400/10 px-4 py-3 text-sm text-rose-100">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-100">Email</label>
                    <div class="mt-2">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="block w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none placeholder:text-slate-500 focus:border-cyan-400" placeholder="admin@etrx.test" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium text-slate-100">Password</label>
                        <span class="text-xs text-slate-400">Default: `password`</span>
                    </div>
                    <div class="mt-2">
                        <input id="password" type="password" name="password" required autocomplete="current-password" class="block w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none placeholder:text-slate-500 focus:border-cyan-400" placeholder="Masukkan password" />
                    </div>
                </div>

                <label class="flex items-center gap-3 text-sm text-slate-300">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-white/10 bg-slate-950/70 text-cyan-400 focus:ring-cyan-400">
                    Ingat saya
                </label>

                <button type="submit" class="flex w-full justify-center rounded-2xl bg-cyan-500 px-4 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400">
                    Login
                </button>
            </form>

            <div class="mt-6 rounded-2xl border border-white/10 bg-slate-950/50 px-4 py-3 text-xs text-slate-400">
                Akun demo:
                <span class="font-semibold text-slate-200">admin@etrx.test</span>
                dengan password
                <span class="font-semibold text-slate-200">password</span>
            </div>
        </div>
    </div>
</body>

</html>
