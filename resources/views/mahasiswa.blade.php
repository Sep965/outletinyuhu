<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto max-w-5xl px-6 py-12">
        <section class="overflow-hidden rounded-3xl bg-gradient-to-r from-blue-700 via-sky-600 to-cyan-500 p-8 text-white shadow-2xl">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-white/80">Laravel + Tailwind</p>
            <h1 class="mt-3 text-4xl font-black">Data Mahasiswa</h1>
            <p class="mt-3 max-w-2xl text-base text-white/90">
                Tailwind sudah aktif di project <span class="font-bold">outletinyuhu</span> dan siap dipakai di file Blade ini.
            </p>
        </section>

        <section class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-lg">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Daftar Mahasiswa</h2>
                    <p class="mt-1 text-sm text-slate-500">Contoh tampilan yang sudah menggunakan utility Tailwind.</p>
                </div>
                <button class="rounded-full bg-sky-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-sky-700">
                    + Tambah Mahasiswa
                </button>
            </div>

            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full text-left">
                    <thead class="bg-slate-900 text-white">
                        <tr>
                            <th class="px-4 py-3 font-semibold">NIM</th>
                            <th class="px-4 py-3 font-semibold">Nama</th>
                            <th class="px-4 py-3 font-semibold">Jurusan</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">230001</td>
                            <td class="px-4 py-4 font-medium text-slate-800">Septiana</td>
                            <td class="px-4 py-4 text-slate-600">Informatika</td>
                            <td class="px-4 py-4">
                                <div class="flex gap-2">
                                    <button class="rounded-lg bg-amber-400 px-3 py-2 text-sm font-semibold text-slate-900 transition hover:bg-amber-500">Edit</button>
                                    <button class="rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">230002</td>
                            <td class="px-4 py-4 font-medium text-slate-800">Rahma</td>
                            <td class="px-4 py-4 text-slate-600">Sistem Informasi</td>
                            <td class="px-4 py-4">
                                <div class="flex gap-2">
                                    <button class="rounded-lg bg-amber-400 px-3 py-2 text-sm font-semibold text-slate-900 transition hover:bg-amber-500">Edit</button>
                                    <button class="rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
