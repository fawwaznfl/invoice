<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{

    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Note::query();

        // Filter company
        $query->where('company_id', $user->company_id);

        // SEARCH
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('category_note', 'like', '%' . $request->search . '%')
                ->orWhere('catatan', 'like', '%' . $request->search . '%');
            });
        }

        $notes = $query->latest()->paginate(10);

        return view('notes.index', compact('notes'));
    }


    public function create()
    {
        return view('notes.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'category_note' => 'required',
            'catatan' => 'required'
        ]);

        Note::create([
            'company_id' => Auth::user()->company_id,
            'category_note' => $request->category_note,
            'catatan' => $request->catatan
        ]);

        return redirect()->route('notes.index')
            ->with('success','Note berhasil ditambahkan');
    }


    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }


    public function update(Request $request, Note $note)
    {
        $request->validate([
            'category_note' => 'required',
            'catatan' => 'required'
        ]);

        $note->update([
            'category_note' => $request->category_note,
            'catatan' => $request->catatan
        ]);

        return redirect()->route('notes.index')
            ->with('success','Note berhasil diupdate');
    }


    public function destroy(Note $note)
    {
        $note->delete();

        return back()->with('success','Note berhasil dihapus');
    }

}