@extends('layouts.master')

@section('content')
<h1>Kategori Produk</h1>
<hr>

@if (session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        Daftar Kategori Produk
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data_kategori ?? $categories ?? [] as $item)
                <tr>
                    <th scope="row">
                        {{ method_exists($data_kategori ?? $categories, 'firstItem') ? ($data_kategori ?? $categories)->firstItem() + $loop->index : $loop->iteration }}
                    </th>
                    <td>{{ $item->nama_kategori ?? $item->name_category ?? $item->name }}</td>
                    <td>{{ $item->deskripsi ?? $item->description ?? '-' }}</td>
                    <td>
                        <a href="/category/{{ $item->id_category ?? $item->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                        <form action="/category/{{ $item->id_category ?? $item->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @php
            $paginator = $data_kategori ?? $categories ?? null;
        @endphp

        @if ($paginator && method_exists($paginator, 'total') && $paginator->total() > 0)
            <div class="mt-3">
                {{ $paginator->links() }}
            </div>

            <div class="mt-2 small text-dark">
                <div>Halaman : {{ $paginator->currentPage() }}</div>
                <div>Jumlah Data: {{ $paginator->total() }}</div>
                <div>Data Per Halaman : {{ $paginator->perPage() }}</div>
            </div>
        @endif
    </div>
</div>
@endsection