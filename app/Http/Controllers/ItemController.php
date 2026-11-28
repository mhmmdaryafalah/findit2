<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // Menampilkan formulir laporan
    public function create()
    {
        return view('items.create');
    }

    // Menyimpan laporan barang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'type' => 'required|in:lost,found',
            'location' => 'required|string|max:255',
            'incident_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'storage_status' => 'required_if:type,found|nullable|in:held_by_reporter,security_post,student_affairs,other',
            'holder_name' => 'required_if:storage_status,held_by_reporter|nullable|string|max:255',
            'storage_location' => 'required_if:storage_status,security_post,student_affairs,other|nullable|string|max:255',
        ]);

        // Bersihkan informasi penyimpanan untuk laporan barang hilang
        if ($validated['type'] === 'lost') {
            $validated['storage_status'] = null;
            $validated['storage_location'] = null;
            $validated['holder_name'] = null;
        }

        // Jika barang masih dipegang pelapor, lokasi penyimpanan tidak diperlukan
        if (($validated['storage_status'] ?? null) === 'held_by_reporter') {
            $validated['storage_location'] = null;
        }

        // Jika barang dititipkan di tempat lain, nama pemegang tidak diperlukan
        if (
            isset($validated['storage_status']) &&
            $validated['storage_status'] !== 'held_by_reporter'
        ) {
            $validated['holder_name'] = null;
        }

        // Menyimpan foto secara privat
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('items', 'local');
        }

        Item::create($validated);

        return redirect('/laporkan-barang')
            ->with('success', 'Laporan berhasil dikirim!');
    }
}