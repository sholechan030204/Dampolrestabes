<?php
namespace App\Http\Controllers;

use App\Models\Polsek;
use App\Models\User;
use Illuminate\Http\Request;

class PolsekController extends Controller
{
    public function index()
    {
        $polseks = Polsek::with('user')->withCount(['users as anggota_count'])->get();
        return view('polsek.index', compact('polseks'));
    }

    public function create()
    {
        return view('polsek.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_polsek' => 'required|string|max:255|unique:polseks',
        ]);

        $validated['user_id'] = 1; // Default user ID for now

        Polsek::create($validated);

        return redirect()->route('polsek.index')->with('success', 'Polsek berhasil ditambahkan!');
    }

    public function show(Polsek $polsek)
    {
        $polsek->load(['user', 'users']);
        return view('polsek.show', compact('polsek'));
    }

    public function edit(Polsek $polsek)
    {
        return view('polsek.edit', compact('polsek'));
    }

    public function update(Request $request, Polsek $polsek)
    {
        $validated = $request->validate([
            'nama_polsek' => 'required|string|max:255|unique:polseks,nama_polsek,' . $polsek->id,
        ]);

        $polsek->update($validated);

        return redirect()->route('polsek.index')->with('success', 'Polsek berhasil diperbarui!');
    }

    public function destroy(Polsek $polsek)
    {
        // Update users to remove polsek_id before deleting
        User::where('polsek_id', $polsek->id)->update(['polsek_id' => null]);
        
        $polsek->delete();
        return redirect()->route('polsek.index')->with('success', 'Polsek berhasil dihapus!');
    }

    public function getUsers(Polsek $polsek)
    {
        $users = $polsek->users()->with(['laporans'])->get();
        return response()->json($users);
    }
}