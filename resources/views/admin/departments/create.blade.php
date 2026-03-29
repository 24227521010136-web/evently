@extends('layouts.app')
@section('content')


  <form action="{{ route('department.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="basic-default-fullname">Department Name</label>
            <input type="text" class="form-control" id="basic-default-fullname" placeholder="Department" name="name" value="{{ old('name') }}" />
        </div>
        @error('name')
                  <small class="text-danger">{{ $message }}</small>
        @enderror
        <br>
        <br>
        <button type="submit" class="btn btn-primary" value="submit">Save</button>
    </form>
@endsection