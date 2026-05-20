<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Brand</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto max-w-4xl px-6 py-10">
        <section class="rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-700 p-8 text-white shadow-2xl">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-white/80">Detail Brand</p>
            <h1 class="mt-3 text-4xl font-black">{{ $brand->brand_name }}</h1>
            <p class="mt-3 max-w-2xl text-white/90">
                Halaman ini dipakai untuk melihat detail satu brand secara penuh sebelum memutuskan edit atau hapus.
            </p>
        </section>

        <section class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-lg">
            <dl class="space-y-5">
                <div>
                    <dt class="text-sm font-bold uppercase tracking-wide text-slate-500">Nama Brand</dt>
                    <dd class="mt-1 text-xl font-semibold text-slate-900">{{ $brand->brand_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-bold uppercase tracking-wide text-slate-500">Deskripsi</dt>
                    <dd class="mt-1 leading-7 text-slate-700">{{ $brand->description ?: 'Belum ada deskripsi.' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-bold uppercase tracking-wide text-slate-500">Status</dt>
                    <dd class="mt-2">
                        @php
                            $statusClass = match ($brand->status) {
                                'active' => 'bg-emerald-100 text-emerald-700',
                                'inactive' => 'bg-slate-200 text-slate-700',
                                default => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide {{ $statusClass }}">
                            {{ $brand->status }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-bold uppercase tracking-wide text-slate-500">Dibuat</dt>
                    <dd class="mt-1 text-slate-700">{{ $brand->created_at?->format('d M Y H:i') }}</dd>
                </div>
            </dl>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('brands.edit', $brand) }}" class="rounded-full border border-yellow-500 bg-yellow-400 px-5 py-3 text-sm font-bold text-slate-900 transition hover:bg-yellow-500">
                    Edit Brand
                </a>
                <a href="{{ route('brands.index') }}" class="inline-flex items-center rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Kembali ke Daftar
                </a>
            </div>
        </section>
    </main>
</body>
</html>
