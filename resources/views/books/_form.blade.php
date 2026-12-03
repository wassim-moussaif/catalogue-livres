<label for="title"> Titre</label>
<input id="title" name="title" value="{{ old('title', $book->title ?? '') }}">
@error('title') <p class="error">{{ $message }}</p> @enderror <label for= "author"> Auteur</label>
<input id="author" name="author" value="{{ old('author', $book->author ?? '') }}">
@error('author') <p class="error">{{ $message }}</p> @enderror <label for= "price"> Prix en MAD</label>
<input id="price" name="price" inputmode="decimal"
value="{{ old('price', $book->price ?? '') }}">
@error('price') <p class="error"> {{ $message }}</p> @enderror
<input type="hidden" name="available" value="0">
<input type="checkbox" name= "available" value="1"
@checked (old('available', $book->available ?? true))>
Disponible
@error('available') <p class="error"> {{ $message }}</p> @enderror