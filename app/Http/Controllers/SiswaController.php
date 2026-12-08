<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class SiswaController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();

        return view('siswa.index', compact('totalSiswa'));
    }

    public function data()
    {
        $query = Siswa::query();

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->addColumn('aksi', function ($siswa) {
                return '
                    <button class="btn btn-warning btn-sm btn-edit"
                        data-id="'.$siswa->id.'">
                        Edit
                    </button>

                    <button class="btn btn-danger btn-sm btn-delete"
                        data-id="'.$siswa->id.'">
                        Hapus
                    </button>
                ';
            })
            ->rawColumns(['aksi'])
            ->toJson();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => ['required', 'unique:siswas,nis'],
            'nama' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:50'],
            'jurusan' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        Siswa::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil ditambahkan.'
        ]);
    }

    public function show(Siswa $siswa)
    {
        return response()->json($siswa);
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nis' => [
                'required',
                Rule::unique('siswas', 'nis')->ignore($siswa->id),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:50'],
            'jurusan' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $siswa->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil diperbarui.'
        ]);
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil dihapus.'
        ]);
    }
}
