@extends('layouts.app')
@section('content')
    <h1>Update Event Category</h1>

    <form action="{{ route('event-category.update', $EventCategory->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
         <label class="form-label" for="basic-default-fullname">Event Category</label>
            <input type="text" class="form-control" id="basic-default-fullname" placeholder="Event Category Name" name="name"
                value="{{ old('name', $EventCategory->name) }}" />
                @error('name')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
        </div>

        <button type="submit" class="btn btn-primary" value="submit">Update</button>
    </form>

@endsection