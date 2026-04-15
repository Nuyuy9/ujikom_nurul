<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'open' => Order::where('status','open')->with('user')->latest()->get(),
            'in_progress' => Order::where('status','in_progress')->with('user')->latest()->get(),
            'done' => Order::where('status','done')->with('user')->latest()->get(),

            'total' => Order::count(),
            'totalOpen' => Order::where('status','open')->count(),
            'totalIn_Progress' => Order::where('status','in_progress')->count(),
            'totalDone' => Order::where('status','done')->count(),

            // 🔥 TAMBAHAN INI
            'totalLate' => Order::where('status','in_progress')
            ->where('deadline', '<', now())
            ->count(),

            'adminActive' => User::role('admin')->count(),
            'userActive' => User::role('user')->count(),

            'users' => User::role('user')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tugas' => 'required|string|max:255',
            'deadline' => 'required|date',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('orders/admin', 'public');
        }

        Order::create([
            'user_id' => $request->user_id,
            'tugas' => $request->tugas,
            'deadline' => $request->deadline,
            'status' => 'open',
            'file' => $filePath
        ]);

        return back()->with('success', 'Pesanan berhasil ditambahkan 🌸');
    }

   public function update(Request $request, $id)
{
    $order = Order::findOrFail($id);

    $request->validate([
        'user_id' => 'required|exists:users,id',
        'tugas' => 'required|string|max:255',
        'deadline' => 'required|date',
        'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ]);

    $data = [
        'user_id' => $request->user_id,
        'tugas' => $request->tugas,
        'deadline' => $request->deadline,
    ];

    // ✅ FIX FILE UPDATE
    if ($request->hasFile('file')) {

        if ($order->file && Storage::disk('public')->exists($order->file)) {
            Storage::disk('public')->delete($order->file);
        }

        $data['file'] = $request->file('file')->store('orders/admin', 'public');
    }

    $order->update($data);

    return back()->with('success', 'Pesanan berhasil diupdate ✨');
}

    public function delete($id)
    {
        $order = Order::findOrFail($id);

        if ($order->file && Storage::disk('public')->exists($order->file)) {
            Storage::disk('public')->delete($order->file);
        }

        if ($order->file_user && Storage::disk('public')->exists($order->file_user)) {
            Storage::disk('public')->delete($order->file_user);
        }

        $order->delete();

        return back()->with('success', 'Pesanan berhasil dihapus 🗑');
    }
}