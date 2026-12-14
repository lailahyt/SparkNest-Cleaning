<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            // Urutan sama dengan halaman depan. Jumlah permintaan menunjukkan data lama tetap tersimpan.
            'services' => Service::withCount('quoteRequests')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'description']);
        $data['is_active'] = $request->boolean('is_active');

        if ($path = $this->saveImage($request)) {
            $data['image'] = $path;
        }

        $service = Service::create($data);

        return redirect()
            ->route('admin.services.index')
            ->with('success', '"' . $service->name . '" was added.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', ['service' => $service]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'description']);
        $data['is_active'] = $request->boolean('is_active');

        $oldImage = $service->image;
        $newImage = $this->saveImage($request);

        if ($newImage) {
            $data['image'] = $newImage;
        }

        $service->update($data);

        // Hapus gambar lama hanya setelah data berhasil disimpan.
        if ($newImage && $oldImage) {
            $this->deleteUploadedImage($oldImage);
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', '"' . $service->name . '" was updated.');
    }

    public function toggle(Service $service): RedirectResponse
    {
        $service->update(['is_active' => ! $service->is_active]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', '"' . $service->name . '" is now ' . ($service->is_active ? 'active' : 'inactive') . '.');
    }

    /** Simpan gambar unggahan di disk "public". Nama file dibuat acak oleh Laravel, bukan dari nama asli. */
    private function saveImage(ServiceRequest $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->store('services', 'public');

        if ($path === false) {
            throw ValidationException::withMessages([
                'image' => 'The image could not be saved. Please try again.',
            ]);
        }

        return $path;
    }

    /** Gambar bawaan (public/images/...) tidak pernah dihapus, hanya hasil unggahan. */
    private function deleteUploadedImage(string $path): void
    {
        if (! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
