@extends('layouts.app')
@section('content')

    <h6 class="pb-1 mb-4 text-muted">Notifications</h6>

    @foreach ($EventRegistration as $notification)
        <div class="row mb-5">

            <div class="col-md-6 col-lg-12 mb-3">
                <div class="card border-0 shadow-sm">
                    <h5 class="card-header bg-light ">
                        <i class="fas fa-user-check me-2"></i>New Student Registered
                    </h5>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <!-- Content -->
                                <p class="mb-2 fs-5">
                                    {{ $notification->student->name }} has registered for {{ $notification->event->title}}

                                </p>
                                <small class="text-muted">
                                    <i class="far fa-clock me-1"></i> {{ $notification->created_at->diffForHumans() }}
                                </small>
                                <!--/ Content -->
                            </div>
                            @if($notification->status == 'pending')
                                <div class="ms-3 d-flex gap-2 flex-shrink-0">
                                    <a href="{{ route('registration.status', [$notification->id, 'approved']) }}"
                                        class="btn btn-outline-success">
                                        <i class="fas fa-check me-1"></i>Approve
                                    </a>
                                    <a href="{{ route('registration.status', [$notification->id, 'rejected']) }}"
                                        class="btn btn-outline-danger">
                                        <i class="fas fa-times me-1"></i>Reject
                                    </a>
                                </div>

                            @elseif($notification->status == 'approved')
                                <div class="ms-3 d-flex gap-2 flex-shrink-0">
                                    <button type="button" class="btn btn-success" disabled>Approved</button>

                                </div>
                            @else
                                <div class="ms-3 d-flex gap-2 flex-shrink-0">
                                    <button type="button" class="btn btn-danger" disabled>Rejected</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    {{ $EventRegistration->links() }}
    @foreach ($Events as $event)
        <div class="row mb-5">

            <div class="col-md-6 col-lg-12 mb-3">
                <div class="card border-0 shadow-sm">
                    <h5 class="card-header bg-light ">
                        <i class="fas fa-user-check me-2"></i>New Event Created
                    </h5>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <!-- Content -->
                                <p class="mb-2 fs-5">
                                    {{ $event->title }} has created
                                </p>
                                <small class="text-muted">
                                    <i class="far fa-clock me-1"></i> {{ $event->created_at->diffForHumans() }}
                                </small>
                                <!--/ Content -->
                            </div>
                            @if($event->status == 'pending')
                                <div class="ms-3 d-flex gap-2 flex-shrink-0">
                                    <a href="{{ route('event.status', parameters: [$event->id, 'approved']) }}"
                                        class="btn btn-outline-success">
                                        <i class="fas fa-check me-1"></i>Approve
                                    </a>
                                    <a href="{{ route('event.status', [$event->id, 'rejected']) }}" class="btn btn-outline-danger">
                                        <i class="fas fa-times me-1"></i>Reject
                                    </a>
                                </div>

                            @elseif($event->status == 'approved')
                                <div class="ms-3 d-flex gap-2 flex-shrink-0">
                                    <button type="button" class="btn btn-success" disabled>Approved</button>

                                </div>
                            @else
                                <div class="ms-3 d-flex gap-2 flex-shrink-0">
                                    <button type="button" class="btn btn-danger" disabled>Rejected</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endforeach
    {{ $Events->links() }}
@endsection