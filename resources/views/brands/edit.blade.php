<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Brand</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <main class="mx-auto max-w-4xl px-6 py-10">
        <section class="rounded-3xl bg-gradient-to-r from-amber-500 via-orange-500 to-red-500 p-8 text-white shadow-2xl">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-white/80">Edit Brand</p>
            <h1 class="mt-3 text-4xl font-black">Ubah Data Brand</h1>
            <p class="mt-3 max-w-2xl text-white/90">
                Anda sedang mengedit brand <span class="font-bold">{{ $brand->brand_name }}</span>.
            </p>
        </section>

        <section class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-lg">
            <form action="{{ route('brands.update', $brand) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="brand_name" class="mb-2 block text-sm font-bold text-slate-800">Nama Brand</label>
                    <input type="text" id="brand_name" name="brand_name" value="{{ old('brand_name', $brand->brand_name) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none transition focus:border-red-500 focus:ring-4 focus:ring-red-100" required>
                    @error('brand_name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-bold text-slate-800">Deskripsi</label>
                    <textarea id="description" name="description" rows="5" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none transition focus:border-red-500 focus:ring-4 focus:ring-red-100">{{ old('description', $brand->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-bold text-slate-800">Status</label>
                    <select id="status" name="status" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none transition focus:border-red-500 focus:ring-4 focus:ring-red-100" required>
                        <option value="draft" {{ old('status', $brand->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status', $brand->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $brand->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="rounded-full bg-red-800 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-900">
                        Update Brand
                    </button>
                    <a href="{{ route('brands.index') }}" class="inline-flex items-center rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        Kembali
                    </a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
