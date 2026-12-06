@extends('admin.template')
@section('title', 'Halaman Kelola Artikel')
@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Halaman Kelola Artikel</h5>
            <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">Tambah Artikel</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered w-100" id="tb_article">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Isi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($articles as $index => $article)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if ($article->image)
                            <img src="{{ asset('uploads/articles/' . $article->image) }}" alt="{{ $article->title }}" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                            @else
                            <span>No Image Available</span>
                            @endif
                        </td>
                        <td>{{ $article->title }}</td>
                        <td>{{ $article->author }}</td>
                        <td>{{ Str::limit($article->content, 80) }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah anda ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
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
        $('#tb_article').DataTable();
    });
</script>
@endpush