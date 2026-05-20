<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Brand</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto max-w-6xl px-6 py-10">
        <section class="overflow-hidden rounded-3xl bg-gradient-to-r from-red-950 via-red-900 to-red-700 p-8 text-white shadow-2xl">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-white/80">CRUD Brand</p>
            <h1 class="mt-3 text-4xl font-black">Manajemen Brand</h1>
            <p class="mt-3 max-w-3xl text-white/90">
                Alur halaman ini sederhana dan jelas: lihat daftar brand, tambah data baru, buka detail, edit, lalu hapus jika memang sudah tidak dipakai.
            </p>
        </section>

        <section class="mt-8 grid gap-4 md:grid-cols-3">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg">
                <p class="text-sm text-slate-500">Total Brand</p>
                <h2 class="mt-2 text-3xl font-black text-red-900">{{ $totalBrands }}</h2>
                <p class="mt-2 text-sm text-slate-600">Semua brand yang tersimpan di database outletinyuhu.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg">
                <p class="text-sm text-slate-500">Brand Aktif</p>
                <h2 class="mt-2 text-3xl font-black text-emerald-700">{{ $activeBrands }}</h2>
                <p class="mt-2 text-sm text-slate-600">Brand dengan status aktif dan siap digunakan.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg">
                <p class="text-sm text-slate-500">Alur CRUD</p>
                <h2 class="mt-2 text-xl font-black text-slate-900">Index, Create, Show, Edit, Delete</h2>
                <p class="mt-2 text-sm text-slate-600">Semua alur memakai route resource Laravel.</p>
            </div>
        </section>

        @if (session('success'))
            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <section class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-lg">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Daftar Brand</h2>
                    <p class="mt-1 text-sm text-slate-500">Ini adalah halaman utama CRUD brand pada project Laravel outletinyuhu.</p>
                </div>
                <a href="{{ route('brands.create') }}" class="inline-flex items-center justify-center rounded-full bg-red-800 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-900">
                    + Tambah Brand
                </a>
            </div>

            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full text-left">
                    <thead class="bg-slate-900 text-white">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Nama Brand</th>
                            <th class="px-4 py-3 font-semibold">Deskripsi</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($brands as $brand)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-4 font-semibold text-slate-800">{{ $brand->brand_name }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $brand->description ?: 'Belum ada deskripsi.' }}</td>
                                <td class="px-4 py-4">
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
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap items-center justify-center gap-2">
                                        <a href="{{ route('brands.show', $brand) }}" class="rounded-lg bg-sky-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">Detail</a>
                                        <a href="{{ route('brands.edit', $brand) }}" class="rounded-lg border border-yellow-500 bg-yellow-400 px-3 py-2 text-sm font-semibold text-slate-900 transition hover:bg-yellow-500">Edit</a>
                                        <form action="{{ route('brands.destroy', $brand) }}" method="POST" class="delete-form" data-brand-name="{{ $brand->brand_name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="delete-button rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-slate-500">
                                    Belum ada brand. Mulai dari tombol tambah brand di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/30 p-4 backdrop-blur-md">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg">
            <div class="mx-auto max-w-6xl px-6 py-10">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.66 18h16.68a1 1 0 00.87-1.5l-7.5-13a1 1 0 00-1.74 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Hapus Brand?</h3>
                    <p class="mt-1 text-sm leading-5 text-slate-600">
                        Brand <span id="deleteBrandName" class="font-bold text-slate-800"></span> akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.
                    </p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3">
                <button id="cancelDelete" type="button" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                    Batal
                </button>
                <button id="confirmDelete" type="button" class="inline-flex items-center justify-center rounded-xl bg-red-800 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-red-900">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        const deleteModal = document.getElementById('deleteModal');
        const deleteBrandName = document.getElementById('deleteBrandName');
        const confirmDelete = document.getElementById('confirmDelete');
        const cancelDelete = document.getElementById('cancelDelete');
        const deleteButtons = document.querySelectorAll('.delete-button');
        let activeDeleteForm = null;

        function openDeleteModal(form) {
            activeDeleteForm = form;
            deleteBrandName.textContent = form.dataset.brandName || 'ini';
            deleteModal.classList.remove('hidden');
            deleteModal.classList.add('flex');
        }

        function closeDeleteModal() {
            activeDeleteForm = null;
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
        }

        deleteButtons.forEach((button) => {
            button.addEventListener('click', () => {
                openDeleteModal(button.closest('.delete-form'));
            });
        });

        cancelDelete.addEventListener('click', closeDeleteModal);

        confirmDelete.addEventListener('click', () => {
            if (activeDeleteForm) {
                activeDeleteForm.submit();
            }
        });

        deleteModal.addEventListener('click', (event) => {
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !deleteModal.classList.contains('hidden')) {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
