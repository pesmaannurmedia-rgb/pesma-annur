<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::latest()->paginate(10);
        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.programs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:3072',
            'is_active' => 'nullable|boolean',
        ]);

        $program = new Program($request->except('image', 'is_active'));
        $program->slug = Str::slug($request->title);
        $program->is_active = $request->has('is_active');

        if ($request->hasFile('image')) {
            $program->image = $request->file('image')->store('programs', 'public');
        }

        $program->save();

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program)
    {
        return view('admin.programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:3072',
            'is_active' => 'nullable|boolean',
        ]);

        $program->fill($request->except('image', 'is_active'));
        $program->is_active = $request->has('is_active');
        
        if ($request->title !== $program->getOriginal('title')) {
            $program->slug = Str::slug($request->title);
        }

        if ($request->hasFile('image')) {
            if ($program->image && Storage::disk('public')->exists($program->image)) {
                Storage::disk('public')->delete($program->image);
            }
            $program->image = $request->file('image')->store('programs', 'public');
        }

        $program->save();

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program)
    {
        if ($program->image && Storage::disk('public')->exists($program->image)) {
            Storage::disk('public')->delete($program->image);
        }
        $program->delete();
        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil dihapus.');
    }
}
