<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SliderRequest;
use App\Models\Slider;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SliderController extends Controller
{
    public function index(): View
    {
        return view('admin.sliders.index', [
            'sliders' => Slider::withTrashed()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sliders.create');
    }

    public function store(SliderRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image']);
        $data['image_url'] = $this->storeImage($request->file('image'));
        $data['is_active'] = $request->boolean('is_active');

        Slider::create($data);

        ActivityLogger::log('slider_created', 'sliders', "Slider dibuat: {$data['title']}");

        return redirect()->route('admin.sliders.index')->with('success', 'Slider berhasil ditambahkan.');
    }

    public function edit(Slider $slider): View
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(SliderRequest $request, Slider $slider): RedirectResponse
    {
        $data = $request->safe()->except(['image']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->deleteImage($slider->image_url);
            $data['image_url'] = $this->storeImage($request->file('image'));
        }

        $slider->update($data);

        ActivityLogger::log('slider_updated', 'sliders', "Slider diubah: {$data['title']}");

        return redirect()->route('admin.sliders.index')->with('success', 'Slider berhasil diperbarui.');
    }

    public function toggle(Request $request, Slider $slider): RedirectResponse
    {
        $slider->update(['is_active' => $request->boolean('is_active')]);

        ActivityLogger::log('slider_updated', 'sliders', "Status slider diubah: {$slider->title}");

        return back()->with('success', 'Status slider diperbarui.');
    }

    public function destroy(Slider $slider): RedirectResponse
    {
        $title = $slider->title;
        $slider->delete();

        ActivityLogger::log('slider_deleted', 'sliders', "Slider dihapus: {$title}");

        return back()->with('success', 'Slider dipindahkan ke trash.');
    }

    public function restore($id): RedirectResponse
    {
        $slider = Slider::withTrashed()->findOrFail($id);
        $slider->restore();

        ActivityLogger::log('slider_restored', 'sliders', "Slider dipulihkan: {$slider->title}");

        return back()->with('success', 'Slider berhasil dipulihkan.');
    }

    public function forceDelete($id): RedirectResponse
    {
        $slider = Slider::withTrashed()->findOrFail($id);
        $this->deleteImage($slider->image_url);
        $slider->forceDelete();

        ActivityLogger::log('slider_deleted', 'sliders', "Slider dihapus permanen: {$slider->title}");

        return back()->with('success', 'Slider dihapus permanen.');
    }

    private function storeImage($file): ?string
    {
        if (! $file) {
            return null;
        }

        return '/storage/'.$file->store('sliders', 'public');
    }

    private function deleteImage(?string $url): void
    {
        if ($url && str_starts_with($url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $url));
        }
    }
}
