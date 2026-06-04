<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku - Smart Library</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #1B262C; color: white; }
    </style>
</head>
<body>
    <h2>Daftar Buku</h2>
    <table>
        <thead>
            <tr><th>Judul</th><th>ISBN</th><th>Penulis</th><th>Kategori</th><th>Jumlah Item</th></tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->judul }}</td>
                <td>{{ $book->ISBN }}</td>
                <td>{{ $book->penulis }}</td>
                <td>{{ $book->kategori }}</td>
                <td>{{ $book->book_items_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
