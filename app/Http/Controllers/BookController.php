<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('author')->get(); // relasi ke author
        return response()->json([
            'status' => 'success',
            'data' => $books
        ]);
    }
}