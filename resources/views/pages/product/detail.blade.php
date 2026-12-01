@extends('layouts.master')

@section('content')
<h1>Detail Produk</h1>
<hr>

<div class="card">
    <div class="card-header">
        Detail Produk
    </div>
    <div class="card-body">
        <div class="card shadow-sm" style="max-width: 720px;">
            <div class="row g-0 align-items-center">
                <div class="col-md-5 bg-light d-flex align-items-center justify-content-center" style="min-height: 260px;">
                    <span class="text-secondary fs-4">400 &times; 400</span>
                </div>
                <div class="col-md-7">
                    <div class="card-body">
                        <h4 class="card-title mb-3">{{ $detail_produk->name_product }}</h4>

                        <p class="mb-2 pb-2 border-bottom text-secondary">
                            Harga: Rp. {{ number_format($detail_produk->price_product, 0, ',', '.') }}
                        </p>
                        <p class="mb-2 pb-2 border-bottom text-secondary">
                            Stok: {{ $detail_produk->stock_product }} pcs
                        </p>
                        <p class="mb-4 text-secondary">
                            Deskripsi: {{ $detail_produk->desc_product }}
                        </p>

                        <a href="/product" class="btn btn-primary">Kembali ke product</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 text-secondary small">
            {{ optional($detail_produk->updated_at ?? $detail_produk->created_at)->format('Y-m-d H:i:s') }}
        </div>
    </div>
</div>
@endsection