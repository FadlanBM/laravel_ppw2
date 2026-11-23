<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard beserta daftar notifikasi user.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $notifikasi = $user->notifications()->latest()->take(10)->get();
        $unreadCount = $user->unreadNotifications->count();

        return view('dashboard', compact('user', 'notifikasi', 'unreadCount'));
    }

    /**
     * Menandai seluruh notifikasi sebagai sudah dibaca.
     */
    public function bacaSemua(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
