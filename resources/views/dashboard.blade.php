<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | E-Transaction</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-full bg-slate-950 text-white">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(34,211,238,0.16),_transparent_30%),linear-gradient(180deg,_#020617_0%,_#0f172a_100%)]">
        <header class="border-b border-white/10">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-300">E-Transaction</p>
                    <h1 class="mt-2 text-2xl font-bold">Dashboard Transaksi</h1>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm text-slate-300">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-2xl border border-white/15 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-6 py-8 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-400/30 bg-rose-400/10 px-4 py-3 text-sm text-rose-100">
                    {{ $errors->first() }}
                </div>
            @endif

            <section class="grid gap-6 lg:grid-cols-[360px_minmax(0,1fr)]">
                <div class="rounded-3xl border border-white/10 bg-white/6 p-6 backdrop-blur-xl">
                    <h2 class="text-xl font-semibold">Tambah Transaksi</h2>
                    <p class="mt-2 text-sm text-slate-300">Input data transaksi baru untuk langsung muncul pada tabel dashboard.</p>

                    <form action="{{ route('transactions.store') }}" method="POST" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-100">Nama Transaksi</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" class="mt-2 block w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none placeholder:text-slate-500 focus:border-cyan-400" placeholder="Contoh: Pembelian ATK" required />
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-medium text-slate-100">Nominal</label>
                            <input id="price" type="number" name="price" value="{{ old('price') }}" min="0" class="mt-2 block w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none placeholder:text-slate-500 focus:border-cyan-400" placeholder="50000" required />
                        </div>

                        <button type="submit" class="w-full rounded-2xl bg-cyan-500 px-4 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400">
                            Simpan Transaksi
                        </button>
                    </form>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/6 p-6 backdrop-blur-xl">
                    <div class="flex flex-col gap-3 border-b border-white/10 pb-5 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-xl font-semibold">Data Transaksi</h2>
                            <p class="mt-2 text-sm text-slate-300">Seluruh data ditampilkan langsung dari database transaksi.</p>
                        </div>

                        <div class="rounded-2xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-3 text-sm text-cyan-100">
                            Total transaksi: <span class="font-semibold">{{ $transactions->count() }}</span>
                        </div>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-3xl border border-white/10">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-white/10">
                                <thead class="bg-slate-950/60">
                                    <tr class="text-left text-sm text-slate-300">
                                        <th class="px-4 py-4 font-medium">No</th>
                                        <th class="px-4 py-4 font-medium">Nama</th>
                                        <th class="px-4 py-4 font-medium">Harga</th>
                                        <th class="px-4 py-4 font-medium">Tanggal</th>
                                        <th class="px-4 py-4 font-medium">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/10 bg-slate-900/40 text-sm text-slate-100">
                                    @forelse ($transactions as $transaction)
                                        <tr>
                                            <td class="px-4 py-4 text-slate-400">{{ $loop->iteration }}</td>
                                            <td class="px-4 py-4 font-medium">{{ $transaction->name }}</td>
                                            <td class="px-4 py-4">Rp {{ number_format($transaction->price, 0, ',', '.') }}</td>
                                            <td class="px-4 py-4 text-slate-300">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                            <td class="px-4 py-4">
                                                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-xl border border-rose-400/30 bg-rose-400/10 px-3 py-2 text-xs font-semibold text-rose-100 transition hover:bg-rose-400/20">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-400">
                                                Belum ada data transaksi. Tambahkan data pertama Anda dari form di sebelah kiri.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>

</html>
