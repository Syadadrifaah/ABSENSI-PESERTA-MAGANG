<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\logbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogbookController extends Controller
{
    //
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'  => 'required|date',
            'kegiatan' => 'required',
        ]);

        logbook::create([
            'user_id'  => Auth::id(),
            'tanggal'  => $request->tanggal,
            'kegiatan' => $request->kegiatan,
        ]);

        return redirect()->back()->with('success', 'Logbook berhasil disimpan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
        ]);

        $logbook = Logbook::findOrFail($id);

        if ($logbook->user_id !== Auth::id()) {
            return back()->with('comment', 'Anda tidak memiliki akses untuk mengubah logbook ini');
        }

        $logbook->update([
            'tanggal' => $request->tanggal,
            'kegiatan' => $request->kegiatan,
        ]);

        return back()->with('success', 'Logbook berhasil diperbarui');
    }

    public function destroy($id)
    {
        $logbook = Logbook::findOrFail($id);

        if ($logbook->user_id !== Auth::id()) {
            return back()->with('comment', 'Anda tidak memiliki akses untuk menghapus logbook ini');
        }

        $logbook->delete();

        return back()->with('success', 'Logbook berhasil dihapus');
    }

    // public function adminlog (Request $request){

    //     $query = logbook::with(['user']);

    //     // 🔍 SEARCH: nama & email user
    //     if ($request->filled('search')) {
    //         $search = $request->search;

    //         $query->whereHas('user', function ($q) use ($search) {
    //             $q->where('name', 'like', "%{$search}%");
    //         });
    //     }

    //     if ($request->filled('start_date') && $request->filled('end_date')) {
    //         $query->whereBetween('tanggal', [
    //             $request->start_date,
    //             $request->end_date
    //         ]);
    //     }

    //     $data = $query
    //         ->orderBy('tanggal','desc')
    //         ->paginate(10)
    //         ->withQueryString();
        
    //     // $data = logbook::with('user.Employee')
    //     //         ->latest()
    //     //         ->paginate(10);

    //     return view('logbook.index', compact('data'));
    // }

    public function adminlog(Request $request) {
        // 1. Inisialisasi query dengan relasi yang dibutuhkan
        // Saya tambahkan 'user.Employee' di sini agar eager loading sekalian
        $query = logbook::with(['user.Employee']);

        // 2. Filter berdasarkan SEARCH: nama user
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // 3. Filter berdasarkan RANGE TANGGAL
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // 4. Eksekusi query (Gunakan satu variabel saja agar konsisten)
        $data = $query->latest('tanggal')
                    ->paginate(10)
                    ->withQueryString(); // Penting agar filter tidak hilang saat pindah halaman

        // 5. Kirim ke view
        return view('logbook.index', compact('data'));
    }

}
