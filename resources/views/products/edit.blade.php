<x-admin-layout>
    <x-slot name="header">Edit Produk</x-slot>

    @include('products.form', ['product' => $product])
</x-admin-layout>
