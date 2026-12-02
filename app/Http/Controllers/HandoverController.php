<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HandoverController extends Controller
{
    // Menampilkan daftar riwayat serah terima
    public function index()
    {
        $items = Item::where('status', 'returned')
            ->latest('handover_date')
            ->get();

        return view('admin.handovers.index', compact('items'));
    }

    // Menampilkan formulir serah terima
    public function create(Item $item)
    {
        abort_if($item->status === 'returned', 409);

        $approvedClaims = $item->claims()
            ->where('status', 'approved')
            ->latest()
            ->get();

        abort_if($approvedClaims->isEmpty(), 404);

        return view('admin.handovers.create', compact(
            'item',
            'approvedClaims'
        ));
    }

    // Menyimpan data serah terima
    public function store(Request $request, Item $item)
    {
        // Cegah data serah terima tertimpa
        abort_if($item->status === 'returned', 409);

        $validated = $request->validate([
            'claim_id' => 'required|integer',
            'handover_officer' => 'required|string|max:255',
            'handover_date' => 'required|date',
            'handover_photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'handover_notes' => 'nullable|string|max:2000',
        ]);

        $claim = $item->claims()
            ->where('status', 'approved')
            ->where('id', $validated['claim_id'])
            ->firstOrFail();

        $photoPath = $request->file('handover_photo')
            ->store('handovers', 'local');

        $item->update([
            'recipient_name' => $claim->name,
            'recipient_nim' => $claim->nim,
            'handover_officer' => $validated['handover_officer'],
            'handover_date' => $validated['handover_date'],
            'handover_photo' => $photoPath,
            'handover_notes' => $validated['handover_notes'] ?? null,
            'status' => 'returned',
        ]);

        return redirect('/daftar-laporan')
            ->with('success', 'Serah terima barang berhasil dicatat!');
    }

    // Menampilkan foto bukti hanya untuk admin
    public function showPhoto(Item $item)
    {
        abort_unless($item->status === 'returned', 404);

        abort_if(!$item->handover_photo, 404);

        abort_unless(
            Storage::disk('local')->exists($item->handover_photo),
            404
        );

        return Storage::disk('local')->response(
            $item->handover_photo
        );
    }
}
