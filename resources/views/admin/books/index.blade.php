@extends('admin.template')
@section('title', 'Halaman Kelola Buku')
@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Halaman Kelola Buku</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.books.pdf') }}" class="btn btn-danger"target="_blank">Export PDF</a>
                <a href="{{ route('admin.books.create') }}" class="btn btn-primary">Tambah Data</a>
            </div>
        </div>
        <div class="table-responsive">
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            <table class="table table-bordered w-100" id="tb_book">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Genre</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($books as $index => $book)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if ($book->image)
                            <img src="{{ asset('images/' . $book->image) }}" alt="{{ $book->title }}" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                            @else
                            <span>No Image Available</span>
                            @endif
                        </td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->publisher }}</td>
                        <td>{{ $book->genre }}</td>
                        <td>Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                        <td>{{ Str::limit($book->description, 80) }}</td>
                        <td>
                            <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST"
                                onclick="return confirm('Apakah anda ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#tb_book').DataTable();
    });
</script>
@endpush