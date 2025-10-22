<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // GET: semua transaksi (admin only)
    public function index()
    {
        $user = Auth::user();

        // Pastikan hanya admin yang bisa akses
        if ($user->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak. Hanya admin yang dapat melihat semua transaksi.'], 403);
        }

        $transactions = Transaction::with(['user', 'book'])->get();
        return response()->json(['status' => 'success', 'data' => $transactions]);
    }

    // GET: detail transaksi by id (customer only)
    public function show($id)
    {
        $transaction = Transaction::with(['user', 'book'])->find($id);

        if (!$transaction) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        // Hanya customer yang memiliki transaksi ini yang bisa lihat
        $user = Auth::user();
        if ($user->role !== 'admin' && $transaction->user_id !== $user->id) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        return response()->json(['status' => 'success', 'data' => $transaction]);
    }

    // POST: create transaksi (customer only)
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'customer') {
            return response()->json(['message' => 'Hanya customer yang dapat membuat transaksi.'], 403);
        }

        $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $book = \App\Models\Book::find($request->book_id);
        $total = $book->price * $request->quantity;

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'book_id' => $request->book_id,
            'quantity' => $request->quantity,
            'total_price' => $total,
            'status' => 'borrowed',
            'transaction_date' => now(),
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil dibuat',
            'data' => $transaction
        ], 201);
    }

    // PUT: update transaksi (customer only)
    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        $user = Auth::user();
        if ($user->role !== 'customer' || $transaction->user_id !== $user->id) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $book = $transaction->book;
        $transaction->update([
            'quantity' => $request->quantity,
            'total_price' => $book->price * $request->quantity,
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil diperbarui',
            'data' => $transaction
        ]);
    }

    // DELETE: hapus transaksi (admin only)
    public function destroy($id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        $user = Auth::user();
        if ($user->role !== 'admin') {
            return response()->json(['message' => 'Hanya admin yang dapat menghapus transaksi.'], 403);
        }

        $transaction->delete();
        return response()->json(['message' => 'Transaksi berhasil dihapus']);
    }
}
