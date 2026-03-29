@extends('layouts.app')
@section('content')
    <h1>Update Department</h1>

    <form action="{{ route('department.update', $department->id) }}" method="post">
        @csrf
        @method('post')
        <div class="mb-3">
         <label class="form-label" for="basic-default-fullname">Department</label>
            <input type="text" class="form-control" id="basic-default-fullname" placeholder="Department Name" name="name"
                value="{{ old('name', $department->name) }}" />
                @error('name')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
        </div>

        <button type="submit" class="btn btn-primary" value="submit">Update</button>
    </form>

@endsection