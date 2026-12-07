<?php

namespace App\Providers;

use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.peminjam', function ($view) {
            $jumlahPinjamanAktif = 0;
            $jumlahPengajuanMenunggu = 0;
            $adaTerlambat = false;

            if (Auth::check() && Auth::user()->isPeminjam()) {
                $userId = Auth::user()->UserID;
                $today = Carbon::now()->format('Y-m-d');

                $jumlahPinjamanAktif = Peminjaman::where('UserID', $userId)
                    ->where('StatusPeminjaman', 'Dipinjam')
                    ->count();

                $jumlahPengajuanMenunggu = Peminjaman::where('UserID', $userId)
                    ->where('StatusPeminjaman', 'Menunggu')
                    ->count();

                if ($jumlahPinjamanAktif > 0) {
                    $adaTerlambat = Peminjaman::where('UserID', $userId)
                        ->where('StatusPeminjaman', 'Dipinjam')
                        ->whereRaw('COALESCE(TanggalPengembalian, DATE_ADD(TanggalPeminjaman, INTERVAL 3 DAY)) < ?', [$today])
                        ->exists();
                }
            }

            $view->with(compact('jumlahPinjamanAktif', 'jumlahPengajuanMenunggu', 'adaTerlambat'));
        });

        View::composer('layouts.admin', function ($view) {
            $jumlahMenungguAdmin = 0;
            if (Auth::check() && Auth::user()->isAdmin()) {
                $jumlahMenungguAdmin = Peminjaman::where('StatusPeminjaman', 'Menunggu')->count();
            }

            $view->with(compact('jumlahMenungguAdmin'));
        });
    }
}
