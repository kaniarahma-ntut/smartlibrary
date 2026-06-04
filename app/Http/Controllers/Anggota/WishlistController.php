<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function toggle(Request $request, Book $book)
    {
        $user = auth()->user();
        $exists = Wishlist::where('user_id', $user->id)->where('book_id', $book->id)->first();

        if ($exists) {
            $exists->delete();
            $message = 'Dihapus dari wishlist';
        } else {
            Wishlist::create(['user_id' => $user->id, 'book_id' => $book->id]);
            $message = 'Ditambahkan ke wishlist';
        }
        return back()->with('success', $message);
    }
}
