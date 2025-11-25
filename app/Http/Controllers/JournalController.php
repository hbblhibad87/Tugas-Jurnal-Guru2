<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index()
    {
        $journals = Journal::latest()->limit(20)->get();
        return view('journals.index', ['recentJournals' => $journals]);
    }

    public function create()
    {
        return view('journals.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'time' => 'nullable|string|max:50',
            'title' => 'required|string|max:191',
            'class' => 'nullable|string|max:100',
            'summary' => 'nullable|string',
        ]);

        // if auth available, attach user id
        if (auth()->check()) {
            $data['user_id'] = auth()->id();
        }

        Journal::create($data);

        return redirect('/jurnal')->with('status', 'Jurnal berhasil ditambahkan.');
    }

    public function show($id)
    {
        $j = Journal::findOrFail($id);
        return view('journals.show', ['journal' => $j]);
    }

    public function edit($id)
    {
        $j = Journal::findOrFail($id);
        return view('journals.edit', ['journal' => $j]);
    }

    public function update(Request $request, $id)
    {
        $j = Journal::findOrFail($id);
        $data = $request->validate([
            'time' => 'nullable|string|max:50',
            'title' => 'required|string|max:191',
            'class' => 'nullable|string|max:100',
            'summary' => 'nullable|string',
        ]);
        $j->update($data);
        return redirect('/jurnal')->with('status', 'Jurnal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $j = Journal::findOrFail($id);
        $j->delete();
        return redirect('/jurnal')->with('status', 'Jurnal dihapus.');
    }
}
