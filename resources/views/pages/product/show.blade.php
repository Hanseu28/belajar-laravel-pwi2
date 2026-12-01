@extends('layouts.master')

@section('content')
<h1>Daftar produk kami</h1>
<hr>
<a href="/product/addProduct" class="btn btn-primary mb-3">Tambah Data</a>

@if (session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        Produk Kami
    </div>
    <div class="alert alert-primary m-3 mb-0">
        <b>Nama Toko : </b> {{ $data_toko['nama_toko'] }}
        <br>
        <b>Alamat Toko : </b> {{ $data_toko['alamat_toko'] }}
        <br>
        <b>Status Toko : </b> {{ $data_toko['status_toko'] }}
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Produk</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data_produk as $item)
                <tr>
                    <th scope="row">{{ $data_produk->firstItem() + $loop->index }}</th>
                    <td>{{ $item->name_product }}</td>
                    <td>{{ $item->stock_product }}</td>
                    <td>Rp. {{ number_format($item->price_product, 0, ',', '.') }}</td>
                    <td>{{ $item->desc_product }}</td>
                    <td>
                        <a href="/product/{{ $item->id_product }}/edit" class="btn btn-warning btn-sm">Edit</a>
                        <button type="button"
                                class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $item->id_product }}">
                            Delete
                        </button>
                        <a href="/product/{{ $item->id_product }}" class="btn btn-info btn-sm text-white">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if ($data_produk->total() > 0)
            <div class="mt-3">
                {{ $data_produk->links() }}
            </div>

            <div class="mt-2 small text-dark">
                <div>Halaman : {{ $data_produk->currentPage() }}</div>
                <div>Jumlah Data : {{ $data_produk->total() }}</div>
                <div>Data Per Halaman : {{ $data_produk->perPage() }}</div>
            </div>
        @endif
    </div>
</div>

@foreach ($data_produk as $item)
<div class="modal fade" id="deleteModal{{ $item->id_product }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $item->id_product }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteModalLabel{{ $item->id_product }}">KONFIRMASI ULANG !!!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah anda yakin akan menghapus data {{ $item->name_product }} ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="/product/{{ $item->id_product }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Data</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection