@extends('layouts.app');
@section('content')
    <h1>Registrations</h1>
    <div class="card">
        <div class="row">
            <div class="col-6">
                <h5 class="card-header mt-2">Lists</h5>
            </div>
          
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Students</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($students as $data)
                        <tr class="table-secondary">
                            <td>{{ $data->student->name }} has registered for {{ $data->event->title }}</td>
                          
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection