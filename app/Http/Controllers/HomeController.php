<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Post;
use App\Models\Program;
use App\Settings\HomepageSettings;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(HomepageSettings $settings)
    {
        $programs = Program::with('category')
            ->where('status', 'active')
            ->latest()
            ->take(3)
            ->get();

        $totalDonation = Donation::where('status', 'success')->sum('amount');
        $totalDonors = Donation::where('status', 'success')->distinct('donator_email')->count();
        $activePrograms = Program::where('status', 'active')->count();

        // --- AWAL BAGIAN BARU ---
        // Ambil 3 berita terbaru
        $posts = Post::where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();
        // --- AKHIR BAGIAN BARU ---

        // Kirim semua data ke view
        return view('home', compact(
            'programs',
            'settings',
            'totalDonation',
            'totalDonors',
            'activePrograms',
            'posts'
        ));
    }
}
