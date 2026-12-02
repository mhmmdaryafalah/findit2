<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    // Menampilkan formulir klaim
    public function create(Item $item)
    {
        abort_unless(
            $item->status === 'approved',
            404
        );

        return view('claims.create', compact('item'));
    }

    // Menyimpan pengajuan klaim
    public function store(Request $request, Item $item)
    {
        abort_unless(
            $item->status === 'approved',
            404
        );

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'whatsapp' => 'required|string|max:30',
            'reason' => 'required|string|max:2000',
        ]);

        $validated['item_id'] = $item->id;

        Claim::create($validated);

        return redirect('/barang/' . $item->id)
            ->with('success', 'Pengajuan klaim berhasil dikirim. Admin akan memeriksanya.');
    }
}
