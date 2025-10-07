<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Category;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    // Fungsi ini untuk halaman daftar semua program (/programs)
    public function index(Request $request)
    {
        $categories = Category::all(); // Ambil semua kategori untuk ditampilkan di filter
        $query = Program::with('category')->where('status', 'active');

        // Cek apakah ada request filter berdasarkan kategori
        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $programs = $query->latest()->paginate(9);

        return view('programs.index', compact('programs', 'categories'));
    }

    // Fungsi ini untuk halaman detail satu program (/programs/{slug})
    public function show(Program $program)
    {
        // Eager load relasi updates agar lebih efisien
        $program->load('updates', 'donationItems');

        return view('programs.show', compact('program'));
    }
}
