@extends('admin.layouts.app')
@section('title', 'Modifier le Produit')

@section('content')
<div class="container-fluid">
    <div class="py-3"><h2 class="fs-18 fw-semibold m-0">Modifier : {{ $product->name }}</h2></div>
    @if ($errors->any())
        <div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom du produit</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <x-admin.rich-editor name="description" :value="old('description', $product->description)" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="product_category_id" class="form-label">Catégorie</label>
                            <select class="form-select" id="product_category_id" name="product_category_id" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @if(old('product_category_id', $product->product_category_id) == $category->id) selected @endif>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                         <div class="mb-3">
                            <label for="price" class="form-label">Prix (€)</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image du produit</label>
                            <input class="form-control" type="file" id="image" name="image">
                            @if($product->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="Image actuelle" style="max-height: 100px; border-radius: 5px;">
                                    <small class="d-block text-muted">Image actuelle. Télécharger un nouveau fichier la remplacera.</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
