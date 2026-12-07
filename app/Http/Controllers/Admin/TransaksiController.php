<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TransaksiRequest;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use App\Services\PeminjamanService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    protected PeminjamanService $peminjamanService;

    public function __construct(PeminjamanService $peminjamanService)
    {
        $this->peminjamanService = $peminjamanService;
    }

    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);

        if ($request->filled('status')) {
            $status = $request->status;
            if (in_array($status, ['Menunggu', 'Dipinjam', 'Dikembalikan', 'Ditolak'], true)) {
                $query->where('StatusPeminjaman', $status);
            } elseif ($status === 'Terlambat') {
                $query->where('StatusPeminjaman', 'Dipinjam')
                      ->whereRaw('COALESCE(TanggalPengembalian, DATE_ADD(TanggalPeminjaman, INTERVAL 3 DAY)) < ?', [now()->format('Y-m-d')]);
            }
        }

        if ($request->filled('user_id')) {
            $query->where('UserID', (int) $request->user_id);
        }

        if ($request->filled('tgl_mulai')) {
            $query->where('TanggalPeminjaman', '>=', $request->tgl_mulai);
        }
        if ($request->filled('tgl_selesai')) {
            $query->where('TanggalPeminjaman', '<=', $request->tgl_selesai);
        }

        if ($request->filled('q')) {
            $q = mb_substr(trim((string) $request->q), 0, 100);
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
            $query->where(function ($w) use ($escaped) {
                $w->whereHas('user', fn($u) => $u->where('NamaLengkap', 'LIKE', "%{$escaped}%")->orWhere('Username', 'LIKE', "%{$escaped}%"))
                  ->orWhereHas('buku', fn($b) => $b->where('Judul', 'LIKE', "%{$escaped}%"));
            });
        }

        $transaksiList = $query->orderByRaw("CASE WHEN StatusPeminjaman = 'Menunggu' THEN 0 ELSE 1 END")
            ->orderBy('PeminjamanID', 'desc')
            ->paginate(15)
            ->withQueryString();

        $jumlahMenunggu = Peminjaman::where('StatusPeminjaman', 'Menunggu')->count();
        $anggotaList = User::where('role', 'peminjam')->orderBy('NamaLengkap')->get();

        return view('admin.transaksi.index', compact('transaksiList', 'anggotaList', 'jumlahMenunggu'));
    }

    public function create()
    {
        $anggotaList = User::where('role', 'peminjam')
            ->withCount(['peminjaman as pinjaman_berjalan_count' => function ($q) {
                $q->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam']);
            }])
            ->orderBy('NamaLengkap')
            ->get();

        $bukuTersedia = Buku::withCount(['peminjaman as pinjaman_terpakai_count' => function ($q) {
                $q->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam']);
            }])
            ->whereRaw('Stok > (SELECT COUNT(*) FROM peminjaman WHERE peminjaman.BukuID = buku.BukuID AND StatusPeminjaman IN ("Menunggu", "Dipinjam"))')
            ->orderBy('Judul')
            ->get();

        return view('admin.transaksi.create', compact('anggotaList', 'bukuTersedia'));
    }

    public function store(TransaksiRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $user = User::lockForUpdate()->findOrFail($request->UserID);
            $buku = Buku::lockForUpdate()->findOrFail($request->BukuID);

            if ($user->hasPinjamanTerlambat()) {
                return back()->withInput()->with('error', 'Anggota ' . $user->NamaLengkap . ' masih memiliki pinjaman terlambat yang belum dikembalikan.');
            }

            if ($user->pinjamanBerjalan()->where('BukuID', $buku->BukuID)->exists()) {
                return back()->withInput()->with('error', 'Anggota ' . $user->NamaLengkap . ' sudah meminjam/mengajukan buku ini.');
            }

            if ($user->pinjamanBerjalan()->count() >= 3) {
                return back()->withInput()->with('error', 'Anggota ' . $user->NamaLengkap . ' sudah mencapai batas 3 pinjaman aktif/menunggu.');
            }

            $terpakai = Peminjaman::where('BukuID', $buku->BukuID)
                ->whereIn('StatusPeminjaman', ['Menunggu', 'Dipinjam'])
                ->count();

            if (((int) $buku->Stok - $terpakai) <= 0) {
                return back()->withInput()->with('error', 'Stok buku "' . $buku->Judul . '" sedang habis.');
            }

            $created = Peminjaman::create([
                'UserID' => $user->UserID,
                'BukuID' => $buku->BukuID,
                'TanggalPeminjaman' => $request->TanggalPeminjaman,
                'TanggalPengembalian' => $request->TanggalPengembalian,
                'StatusPeminjaman' => 'Dipinjam',
            ]);

            Peminjaman::simpanBatasKembali((int) $created->PeminjamanID, $request->TanggalPengembalian);

            return redirect()->route('admin.transaksi.index')
                ->with('success', 'Transaksi peminjaman baru berhasil dicatat.');
        });
    }

    public function setujui(int $id)
    {
        $hasil = $this->peminjamanService->setujuiPinjaman($id);
        return back()->with($hasil['status'] ? 'success' : 'error', $hasil['pesan']);
    }

    public function tolak(int $id)
    {
        $hasil = $this->peminjamanService->tolakPinjaman($id);
        return back()->with($hasil['status'] ? 'success' : 'error', $hasil['pesan']);
    }

    public function kembalikan(int $id)
    {
        $hasil = $this->peminjamanService->kembalikanBuku($id);
        return back()->with($hasil['status'] ? 'success' : 'error', $hasil['pesan']);
    }

    public function destroy(int $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $pid = (int) $peminjaman->PeminjamanID;
        $peminjaman->delete();
        Peminjaman::hapusBatasKembali($pid);

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Data transaksi peminjaman berhasil dihapus.');
    }
}
