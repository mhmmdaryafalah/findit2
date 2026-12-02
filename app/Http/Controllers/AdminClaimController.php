<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use Illuminate\Http\Request;

class AdminClaimController extends Controller
{
    public function index()
    {
        $claims = Claim::with('item')
            ->latest()
            ->get();

        return view('admin.claims.index', compact('claims'));
    }

    public function updateStatus(Request $request, Claim $claim)
    {
        // Klaim yang sudah diproses tidak boleh diubah lagi
        abort_unless($claim->status === 'pending', 409);

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        // Satu barang hanya boleh punya satu klaim yang disetujui
        if ($validated['status'] === 'approved') {
            abort_if(
                $claim->item->claims()->where('status', 'approved')->exists(),
                409,
                'Barang ini sudah memiliki klaim yang disetujui.'
            );
        }

        $claim->update([
            'status' => $validated['status'],
        ]);

        return redirect('/admin/daftar-klaim')
            ->with('success', 'Status pengajuan klaim berhasil diperbarui!');
    }
}
