@extends('layouts.app');
@section('content')
    <h1>Faculty</h1>
    <div class="card">
        <div class="row">
            <div class="col-6">
                <h5 class="card-header mt-2">Faculties Lists</h5>
            </div>
          
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Faculty Name</th>
                        <th>Belongs To</th>
                        <th>Designation</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($faculty as $data)
                        <tr class="table-secondary">
                            <td>{{ $data->name }}</td>
                            <td>{{ $data->department ? $data->department->name : 'N/A' }}</td>
                            <td>{{ $data->designation }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection