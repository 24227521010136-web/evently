@extends('layouts.app')
@section('content')
    <h1>Create Event Category</h1>

    <form action="{{ route('event-category.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="basic-default-fullname">Category Name</label>
            <input type="text" class="form-control" id="basic-default-fullname" placeholder="Category" name="name" value="{{ old('name') }}" />
        </div>
        <br>
        @error('name')
                  <small class="text-danger">{{ $message }}</small>
        @enderror
        <br>
        <br>
        <!-- <div class="mb-3">
            <label class="form-label" for="basic-default-company">slug</label>
            <input type="text" class="form-control" id="basic-default-company" placeholder="/event-category" name="slug" />
        </div> -->
        <button type="submit" class="btn btn-primary" value="submit">Save</button>
    </form>
@endsection