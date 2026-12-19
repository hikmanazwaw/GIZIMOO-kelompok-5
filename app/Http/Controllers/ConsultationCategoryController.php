<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationCategoryRequest;
use App\Models\ConsultationCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class ConsultationCategoryController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', ConsultationCategory::class);
        $categories = ConsultationCategory::query()->orderBy('sort_order')->orderBy('name')->get();

        return view('consultations.categories', compact('categories'));
    }

    public function store(StoreConsultationCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = (bool) $data['is_active'];
        ConsultationCategory::query()->create($data);

        return back()->with('success', 'Kategori konsultasi berhasil ditambahkan.');
    }

    public function update(
        StoreConsultationCategoryRequest $request,
        ConsultationCategory $consultation_category,
    ): RedirectResponse {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name'], $consultation_category->getKey());
        $data['is_active'] = (bool) $data['is_active'];

        if (! $consultation_category->update($data)) {
            return back()->with('error', 'Kategori konsultasi gagal diperbarui.');
        }

        return back()->with('success', 'Kategori konsultasi berhasil diperbarui.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'kategori';
        $slug = $baseSlug;
        $suffix = 2;

        while (
            ConsultationCategory::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
