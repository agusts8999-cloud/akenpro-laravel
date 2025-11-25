<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    /**
     * Display downloads page
     */
    public function index()
    {
        $downloads = Download::active()
            ->ordered()
            ->get();

        // Group by category
        $downloadsByCategory = $downloads->groupBy('category');

        return view('downloads', compact('downloads', 'downloadsByCategory'));
    }

    /**
     * Handle file download
     */
    public function download($id)
    {
        $download = Download::findOrFail($id);

        // Check if file is active
        if (!$download->is_active) {
            abort(404, 'File tidak tersedia');
        }

        // Check if file exists
        if (!Storage::disk('public')->exists($download->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        // Increment download count
        $download->incrementDownloadCount();

        // Return file download
        return Storage::disk('public')->download(
            $download->file_path,
            $download->file_name
        );
    }
}
