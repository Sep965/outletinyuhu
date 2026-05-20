<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BrandController extends Controller
{
    public function index(): View
    {
        return view('brands.index', [
            'brands' => Brand::latest()->get(),
            'totalBrands' => Brand::count(),
            'activeBrands' => Brand::where('status', 'active')->count(),
        ]);
    }

    public function create(): View
    {
        return view('brands.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:100', 'unique:brands,brand_name'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,inactive'],
        ], [
            'brand_name.required' => 'Nama brand wajib diisi.',
            'brand_name.unique' => 'Nama brand sudah digunakan.',
            'status.required' => 'Status brand wajib dipilih.',
        ]);

        Brand::create($validated);

        return redirect()
            ->route('brands.index')
            ->with('success', 'Brand berhasil ditambahkan.');
    }

    public function show(Brand $brand): View
    {
        return view('brands.show', compact('brand'));
    }

    public function edit(Brand $brand): View
    {
        return view('brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:100', 'unique:brands,brand_name,' . $brand->id],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,inactive'],
        ], [
            'brand_name.required' => 'Nama brand wajib diisi.',
            'brand_name.unique' => 'Nama brand sudah digunakan.',
            'status.required' => 'Status brand wajib dipilih.',
        ]);

        $brand->update($validated);

        return redirect()
            ->route('brands.index')
            ->with('success', 'Brand berhasil diperbarui.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();

        return redirect()
            ->route('brands.index')
            ->with('success', 'Brand berhasil dihapus.');
    }
}
