<form action="{{ route('recipes.update',$recipe->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="name" value="{{ $recipe->name }}" class="form-control mb-2">
<textarea name="description" class="form-control mb-2">{{ $recipe->description }}</textarea>
<textarea name="ingredients" class="form-control mb-2">{{ $recipe->ingredients }}</textarea>
<textarea name="instructions" class="form-control mb-2">{{ $recipe->instructions }}</textarea>

<button class="btn btn-primary">Update</button>
</form>