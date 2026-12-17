<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('reports')->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['required', 'string', 'max:60'],
            'color' => ['required', 'string', 'max:20'],
            'has_emergency_notice' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'],
            'color' => $validated['color'],
            'has_emergency_notice' => $request->boolean('has_emergency_notice'),
            'is_active' => true,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        AuditService::log('admin.category_created', "Creación de categoría {$category->name}.", $category);

        return back()->with('success', "Categoría {$category->name} creada correctamente.");
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['required', 'string', 'max:60'],
            'color' => ['required', 'string', 'max:20'],
            'has_emergency_notice' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'],
            'color' => $validated['color'],
            'has_emergency_notice' => $request->boolean('has_emergency_notice'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        AuditService::log('admin.category_updated', "Actualización de categoría {$category->name}.", $category);

        return back()->with('success', "Categoría {$category->name} actualizada.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->reports()->exists()) {
            return back()->withErrors(['category' => 'No se puede eliminar una categoría que tiene reportes asociados. Puedes desactivarla.']);
        }

        $name = $category->name;
        $category->delete();

        AuditService::log('admin.category_deleted', "Eliminación de categoría {$name}.", $category);

        return back()->with('success', "Categoría {$name} eliminada.");
    }
}
