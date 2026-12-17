<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::withCount('donations')
            ->orderBy('is_general', 'desc')
            ->latest()
            ->paginate(12);

        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        $existingCategories = Program::whereNotNull('category')->distinct()->pluck('category')->filter()->values();

        return view('admin.programs.form', [
            'program' => new Program(),
            'existingCategories' => $existingCategories,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        if ($request->input('category') === '__custom__' && $request->filled('custom_category')) {
            $request->merge(['category' => trim($request->input('custom_category'))]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100', 'not_in:__custom__'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'target_amount' => ['nullable', 'numeric', 'min:0'],
            'is_general' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'banner' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $slugBase = Str::slug($validated['title']);
        $slug = $slugBase;
        $counter = 1;
        while (Program::where('slug', $slug)->exists()) {
            $slug = "{$slugBase}-{$counter}";
            $counter++;
        }

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('programs', 'public');
        }

        Program::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'] ?? 'Umum',
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'target_amount' => $validated['target_amount'] ?: null,
            'collected_amount' => 0,
            'is_general' => $request->boolean('is_general'),
            'is_active' => $request->boolean('is_active', true),
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'banner_image' => $bannerPath,
        ]);

        return redirect()->route('admin.programs.index')
            ->with('success', "Program '{$validated['title']}' berhasil ditambahkan.");
    }

    public function edit(Program $program)
    {
        $existingCategories = Program::whereNotNull('category')->distinct()->pluck('category')->filter()->values();

        return view('admin.programs.form', [
            'program' => $program,
            'existingCategories' => $existingCategories,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Program $program)
    {
        if ($request->input('category') === '__custom__' && $request->filled('custom_category')) {
            $request->merge(['category' => trim($request->input('custom_category'))]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100', 'not_in:__custom__'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'target_amount' => ['nullable', 'numeric', 'min:0'],
            'is_general' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'banner' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $bannerPath = $program->banner_image;
        if ($request->hasFile('banner')) {
            if ($bannerPath && Storage::disk('public')->exists($bannerPath)) {
                Storage::disk('public')->delete($bannerPath);
            }
            $bannerPath = $request->file('banner')->store('programs', 'public');
        }

        $program->update([
            'title' => $validated['title'],
            'category' => $validated['category'] ?? 'Umum',
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'target_amount' => $validated['target_amount'] ?: null,
            'is_general' => $request->boolean('is_general'),
            'is_active' => $request->boolean('is_active'),
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'banner_image' => $bannerPath,
        ]);

        return redirect()->route('admin.programs.index')
            ->with('success', "Program '{$program->title}' berhasil diperbarui.");
    }

    public function toggleStatus(Program $program)
    {
        $program->is_active = !$program->is_active;
        $program->save();

        $status = $program->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->back()->with('success', "Status program {$program->title} berhasil {$status}.");
    }
}
