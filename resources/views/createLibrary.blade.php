@extends('layout')

@section('content')
<h2 style="color:blue; margin-bottom: 20px;">Ajouter un nouveau livre </h2>


<form action="{{ route('Library.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label for="title">Titre :</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Entrez le titre du livre" required>
    </div>

    <div class="form-group">
        <label for="author">Auteur :</label>
        <input type="text" name="author" class="form-control" value="{{ old('author') }}" placeholder="Entrez le nom de l’auteur" required>
    </div>

    <div class="form-group">
        <label for="category">Catégorie :</label>
        <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="Ex : Roman, Science, Informatique..." required>
    </div>

    <div class="form-group">
        <label for="quantity">Quantité :</label>
        <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}" min="1" placeholder="Nombre d’exemplaires" required>
    </div>

    <div class="form-group">
    <label for="image">Image :</label>
    <input type="file" name="image" class="form-control">
    </div>

    <button type="submit" class="btn btn-success" style="float:right; width:250px;"> Ajouter le Livre</button>
</form>
@endsection
