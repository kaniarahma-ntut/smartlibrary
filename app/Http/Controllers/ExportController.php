<?php
namespace App\Http\Controllers;

use App\Models\Book;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function exportBooks()
    {
        $books = Book::withCount('bookItems')->get();
        $pdf = Pdf::loadView('exports.books', compact('books'));
        return $pdf->download('daftar-buku.pdf');
    }
    // similar for users, peminjamans
}
