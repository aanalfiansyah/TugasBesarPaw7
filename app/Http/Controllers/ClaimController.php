<?php
namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function create(Request $request)
    {
        $item = Item::findOrFail($request->item_id);
        return view('claims.create', compact('item'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'description' => 'required|string',
            'proof' => 'nullable|image|max:2048',
        ]);

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('proof')) {
            $path = $request->file('proof')->store('proofs', 'public');
            $validated['proof'] = $path;
        }

        Claim::create($validated);

        return redirect()->route('items.my-reports')
            ->with('success', 'Klaim berhasil diajukan!');
    }

    public function show(Claim $claim)
    {
        $this->authorize('view', $claim);
        return view('claims.show', compact('claim'));
    }
}
