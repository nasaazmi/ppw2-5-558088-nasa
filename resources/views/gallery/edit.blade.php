<form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')   {{-- HTML form hanya bisa GET/POST, jadi PUT "dipalsukan" lewat ini --}}

    <input type="text" class="form-control" name="title" value="{{ old('title', $gallery->title) }}">
    <textarea class="form-control" name="description" rows="5">{{ old('description', $gallery->description) }}</textarea>

    <img src="{{ asset('storage/posts_image/'.$gallery->picture) }}" width="120" class="mb-2">
    <input type="file" name="picture">

    <button type="submit" class="btn btn-primary">Update</button>
</form>