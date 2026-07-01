<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->paginate(20);
        return view('admin.promos.index', compact('promos'));
    }

    public function create() { return view('admin.promos.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'code'         => 'required|string|max:50|unique:promos',
            'name'         => 'required|string|max:100',
            'type'         => 'required|in:percentage,fixed',
            'discount'     => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'usage_limit'  => 'nullable|integer|min:1',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after_or_equal:start_date',
            'status'       => 'required|in:active,inactive',
        ]);
        Promo::create($request->all());
        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil ditambahkan!');
    }

    public function edit(Promo $promo) { return view('admin.promos.edit', compact('promo')); }

    public function update(Request $request, Promo $promo)
    {
        $request->validate([
            'code'   => 'required|string|max:50|unique:promos,code,' . $promo->id,
            'name'   => 'required|string|max:100',
            'type'   => 'required|in:percentage,fixed',
            'discount' => 'required|numeric|min:0',
        ]);
        $promo->update($request->all());
        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil diperbarui!');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();
        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil dihapus.');
    }
}
