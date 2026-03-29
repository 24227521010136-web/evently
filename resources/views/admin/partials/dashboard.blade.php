@extends('layouts.app')
@section('content')

    {{-- Welcome Section --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5>Welcome Admin 👋</h5>
                    <p class="mb-0">
                        This is your Admin Dashboard. <br>
                        Here You can Approve / Reject Newly created Events , Manage Event Categories , Track Student
                        Participation and Registrations
                    </p>
                    <br>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        {{-- Total Events --}}
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-calendar bx-md"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Events</span>
                    <h3 class="card-title mb-2">{{ $countTotal }}</h3>
                    <small class="text-muted">All Events</small>
                </div>
            </div>
        </div>

        {{-- Pending Events --}}
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-time bx-md text-warning"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Pending Approval</span>
                    <h3 class="card-title mb-2">{{ $countPending }}</h3>
                    <small class="text-muted">Events Pending </small>
                </div>
            </div>
        </div>

        {{-- Approved Events --}}
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-check-circle bx-md text-success"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Approved Events</span>
                    <h3 class="card-title mb-2">{{ $countApproved }}</h3>
                    <small class="text-muted">Live & active</small>
                </div>
            </div>
        </div>

        {{-- Rejected Events --}}
        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <i class="bx bx-x-circle bx-md text-danger"></i>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Rejected Events</span>
                    <h3 class="card-title mb-2">{{ $countRejected }}</h3>
                    <small class="text-muted">Rejected</small>
                </div>
            </div>
        </div>

    </div>
    <div class="row">
        <h5 class="recent-title" style="fw-semibold mb-3"> <i class="bx bx-calendar-event"></i> Recent Events </h5>
        <table class="table">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Category</th>
                    <th> Start Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($recentEvents as $events)
                    <tr>
                        <td>{{ $events->title }}</td>
                        <td>{{ $events->category->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($events->start_datetime)->format('d F Y') }}</td>
                        @if($events->status == 'approved')
                            <td><span class="badge bg-success">Approved</span></td>
                        @elseif($events->status == 'pending')
                            <td><span class="badge bg-warning">Pending</span></td>
                        @else
                            <td><span class="badge bg-danger">Rejected</span></td>

                        @endif
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>

@endsection