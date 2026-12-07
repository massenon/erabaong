@extends('admin.layouts.app')
@section('title', 'Gestion des Produits')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex justify-content-between align-items-center">
        <h2 class="fs-18 fw-semibold m-0">Produits de la Boutique</h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="mdi mdi-plus"></i> Ajouter un produit</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-centered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Nom du Produit</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                        <tr>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" height="40" class="rounded">
                                @else
                                    <img src="{{ asset('admin-assets/images/products/product-1.png') }}" alt="Image par défaut" height="40" class="rounded">
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            <td><span class="badge bg-secondary">{{ $product->category->name ?? 'N/A' }}</span></td>
                            <td>{{ number_format($product->price, 2, ',', ' ') }} €</td>
                            <td class="d-flex">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary btn-sm me-1">Modifier</a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Suppr.</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center p-4">Aucun produit pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection