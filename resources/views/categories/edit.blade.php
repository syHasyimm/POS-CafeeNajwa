<x-admin-layout>
    <x-slot name="header">Edit Kategori</x-slot>

    @include('categories.form', ['category' => $category])
</x-admin-layout>
