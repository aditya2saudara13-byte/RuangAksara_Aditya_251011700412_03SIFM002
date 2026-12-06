@extends('admin.template')
@section('title', 'Kelola Buku')
@section('subtitle', 'Kelola daftar buku, harga, gambar, dan cetak laporan PDF')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <span>Show</span>
        <select id="page-length" class="form-select" style="width: 80px;">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
        </select>
        <span>entries</span>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <div class="input-group" style="width: 250px;">
            <input type="text" id="search-box" class="form-control" placeholder="Cari buku...">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        </div>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Buku</a>
        <a href="{{ route('admin.books.pdf') }}" target="_blank" class="btn btn-danger"><i class="bi bi-file-earmark-pdf-fill"></i> Export PDF</a>
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table w-100" id="tb_book">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Detail Buku</th>
                    <th>Penerbit & Genre</th>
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
                            <img src="{{ Str::startsWith($book->image, 'http') ? $book->image : asset('images/' . $book->image) }}"
                                alt="{{ $book->title }}" class="book-thumb">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="fw-bold fs-5">{{ $book->title }}</div>
                        <div class="text-muted">{{ $book->author }}</div>
                    </td>
                    <td>
                        <div>{{ $book->publisher }}</div>
                        <span class="genre-badge">{{ $book->genre }}</span>
                    </td>
                    <td class="text-nowrap">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                    <td style="min-width: 220px;">{{ Str::limit($book->description, 80) }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        const table = $('#tb_book').DataTable({
            // Search & "show entries" memakai kontrol buatan sendiri di atas tabel
            layout: {
                topStart: null,
                topEnd: null,
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            columnDefs: [{ orderable: false, targets: [1, 5, 6] }]
        });

        $('#search-box').on('keyup', function () {
            table.search(this.value).draw();
        });

        $('#page-length').on('change', function () {
            table.page.len(parseInt(this.value)).draw();
        });
    });
</script>
@endpush