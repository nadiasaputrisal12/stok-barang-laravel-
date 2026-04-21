<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\BarangMasuk;


class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->keyword . '%')
                  ->orWhere('kategori', 'like', '%' . $request->keyword . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $barangs = $query->paginate(5);

        $totalStok = Barang::sum('stok');
        $totalNilai = Barang::sum(DB::raw('stok * harga'));

        $penjualans = Penjualan::with('barang')->latest()->get();
        $totalPendapatan = Penjualan::sum('total_harga');

        $stokMinimum = Barang::where('stok', '<=', 5)->get();

        return view('barang.index', compact(
            'barangs',
            'totalStok',
            'totalNilai',
             'penjualans',
            'totalPendapatan',
            'stokMinimum',
        ));
    }


    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_barang' => 'required',
        'kategori' => 'required',
        'stok' => 'required|numeric|min:0',
        'harga' => 'required|numeric|min:0',
    ]);

    // ✅ SIMPAN BARANG DULU
    $barang = Barang::create([
        'nama_barang' => $request->nama_barang,
        'kategori' => $request->kategori,
        'stok' => $request->stok,
        'harga' => $request->harga
    ]);

    // 🔥 TAMBAHAN WAJIB (BIAR MASUK KE REKAP MASUK)
    BarangMasuk::create([
        'barang_id' => $barang->id,
        'jumlah' => $request->stok,
        'created_at' => now() // ini jadi tanggal masuk
    ]);

    return redirect('/barang')->with('success', 'Barang berhasil ditambahkan');
}

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori' => 'required',
            'stok' => 'required|numeric|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        $barang->update($request->only([
            'nama_barang',
            'kategori',
            'stok',
            'harga'
        ]));

        return redirect('/barang')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect('/barang')->with('success', 'Barang berhasil dihapus');
    }

    public function prosesBeli(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'jumlah_beli' => 'required|numeric|min:1'
        ]);

        if ($request->jumlah_beli > $barang->stok) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        $totalHarga = 0;

        DB::transaction(function () use ($request, $barang, &$totalHarga) {

            $totalHarga = $request->jumlah_beli * $barang->harga;

            Penjualan::create([
                'barang_id' => $barang->id,
                'jumlah' => $request->jumlah_beli,
                'total_harga' => $totalHarga
            ]);

            $barang->stok -= $request->jumlah_beli;
            $barang->save();
        });

        return redirect('/barang')
            ->with('success', 'Pembelian berhasil. Total bayar: Rp ' . number_format($totalHarga, 0, ',', '.'));
    }

public function riwayat(Request $request)
{
    // QUERY
    $penjualanQuery = Penjualan::with('barang');
    $masukQuery = BarangMasuk::with('barang');

    // FILTER
    if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {

        $penjualanQuery->whereBetween('created_at', [
            $request->tanggal_awal . ' 00:00:00',
            $request->tanggal_akhir . ' 23:59:59'
        ]);

        $masukQuery->whereBetween('created_at', [
            $request->tanggal_awal . ' 00:00:00',
            $request->tanggal_akhir . ' 23:59:59'
        ]);
    }

    // DATA KELUAR
    $penjualans = $penjualanQuery->get()->map(function ($item) {
        return (object)[
            'nama' => $item->barang->nama_barang ?? '-',
            'jenis' => 'keluar',
            'jumlah' => $item->jumlah,
            'harga' => $item->total_harga,
            'tanggal' => $item->created_at
        ];
    });

    // DATA MASUK
    $barangMasuk = $masukQuery->get()->map(function ($item) {
        return (object)[
            'nama' => $item->barang->nama_barang ?? '-',
            'jenis' => 'masuk',
            'jumlah' => $item->jumlah,
            'harga' => 0,
            'tanggal' => $item->created_at
        ];
    });

    // GABUNG
    $riwayat = $penjualans
        ->concat($barangMasuk)
        ->sortByDesc('tanggal')
        ->values();

    // REKAP HARIAN
    $rekapHarian = Penjualan::select(
            DB::raw('DATE(created_at) as tanggal'),
            DB::raw('SUM(total_harga) as total')
        )
        ->groupBy('tanggal')
        ->orderBy('tanggal', 'desc')
        ->get();

    // TOTAL
    $totalPendapatan = Penjualan::sum('total_harga');

    // ⬅️ INI YANG KAMU KURANG!
  return view('barang.riwayat', [
    'riwayat' => $riwayat,
    'rekapHarian' => $rekapHarian,
    'totalPendapatan' => $totalPendapatan
]);
}
public function transaksi()
{
    $barangs = Barang::all();
    return view('barang.transaksi', compact('barangs'));
}
public function riwayatStok()
{
    // DATA KELUAR
    $penjualans = Penjualan::with('barang')->get()->map(function ($item) {
        return (object)[
            'nama' => $item->barang->nama_barang ?? '-',
            'jenis' => 'keluar',
            'jumlah' => $item->jumlah,
            'harga' => $item->total_harga,
            'tanggal' => $item->created_at
        ];
    });

    // DATA MASUK
    $barangMasuk = BarangMasuk::with('barang')->get()->map(function ($item) {
        return (object)[
            'nama' => $item->barang->nama_barang ?? '-',
            'jenis' => 'masuk',
            'jumlah' => $item->jumlah,
            'harga' => 0,
            'tanggal' => $item->created_at
        ];
    });

    // GABUNG
    $riwayat = $penjualans
        ->concat($barangMasuk)
        ->sortByDesc('tanggal')
        ->values();

     return view('barang.riwayat', compact('riwayat','rekapHarian','totalPendapatan'));
}

public function dashboard()
{
    $today = Carbon::today();

    // Hitung jumlah transaksi hari ini
    $totalTransaksi = Penjualan::whereDate('created_at', $today)->count();

    // Hitung total uang masuk hari ini
    $totalPenjualan = Penjualan::whereDate('created_at', $today)->sum('total_harga');

    return view('kasir.dashboard', compact('totalTransaksi', 'totalPenjualan'));
}
}

