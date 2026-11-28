<?php

namespace App\Http\Controllers;

use App\Models\Item;

class ItemDetailController extends Controller
{
    public function show(Item $item)
    {
        abort_unless(
            in_array($item->status, ['approved', 'returned'], true),
            404
        );

        return view('items.detail', compact('item'));
    }
}