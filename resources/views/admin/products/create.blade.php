@extends('layouts.admin')

@section('title', 'Tambah produk')

@section('content')
    <div class="card shadow-sm" style="max-width: 720px;">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.products.store') }}">
                @csrf

                @include('admin.products._form', ['product' => new \App\Models\Product()])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection