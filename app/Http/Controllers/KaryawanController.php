<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KaryawanController extends Controller
{
    // =========================
    // HALAMAN KARYAWAN
    // =========================
    public function index()
    {
        // ambil user yang login
        $userId = Auth::id();

        return view('karyawan.index', [

            // ambil tugas berdasarkan status MILIK USER
            'open' => Order::where('user_id', $userId)
                        ->where('status', 'open')
                        ->latest()->get(),

            'in_progress' => Order::where('user_id', $userId)
                        ->where('status', 'in_progress')
                        ->latest()->get(),

            'done' => Order::where('user_id', $userId)
                        ->where('status', 'done')
                        ->latest()->get(),
        ]);
    }


    // =========================
    // UPDATE STATUS (OPEN → DOING → DONE)
    // =========================
   public function updateStatus(Request $request, $id)
{
    $order = Order::findOrFail($id);

    // keamanan: hanya boleh ubah tugas sendiri
    if ($order->user_id != Auth::id()) {
        abort(403);
    }

    // validasi status
    $request->validate([
        'status' => 'required|in:in_progress,done'
    ]);

    // ⛔ CEK TERLAMBAT
    $isLate = Carbon::parse($order->deadline)->isPast();

    // ❌ kalau terlambat, tidak boleh jadi done
    if ($isLate && $request->status == 'done') {
        return back()->with('error', 'Tidak bisa diselesaikan karena sudah TERLAMBAT ⛔');
    }

    // update status
    $order->update([
        'status' => $request->status
    ]);

    return back()->with('success', 'Status berhasil diupdate 🌸');
    }

    public function uploadFile(Request $request, $id)
{
    $order = Order::findOrFail($id);

    // cek hanya pemilik task
    if ($order->user_id != Auth::id()) {
        abort(403);
    }

    $request->validate([
        'user_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ]);

    // hapus file lama kalau ada
    if ($order->user_file && Storage::disk('public')->exists($order->user_file)) {
        Storage::disk('public')->delete($order->user_file);
    }

    // simpan file baru
    $filePath = $request->file('user_file')->store('orders/user', 'public');

    $order->update([
        'user_file' => $filePath
    ]);

    return back()->with('success', 'File berhasil diupload 🌸');
}
}