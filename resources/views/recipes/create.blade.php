@extends('layouts.app')

@section('content')
<h2>Add Recipe</h2>

<form action="{{ route('recipes.store') }}" method="POST">
@csrf

<input type="text" name="name" class="form-control mb-2" placeholder="Name">
<textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
<textarea name="ingredients" class="form-control mb-2" placeholder="Ingredients"></textarea>
<textarea name="instructions" class="form-control mb-2" placeholder="Instructions"></textarea>

<button class="btn btn-success">Save</button>
</form>
@endsection