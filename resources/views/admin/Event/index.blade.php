@extends('layouts.app')
@section('content')
    <h1>View  Events</h1>
      <div class="card">
         <!-- Validation Error Message Display  -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Success Message from Controller-->
                        @if (session('success'))
                            <div class="alert alert-primary alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            <!-- <pre class="mt-5">
                                        {{ print_r(session()->all(), true) }}
                            </pre> -->
                        @endif
                <h5 class="card-header">Contextual Classes</h5>
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Event Category</th>
                        <th>Organizer Type</th>
                        <th>Created By</th>
                        <th>Venue</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Mode</th>
                        <th>Maximum Participants</th>
                        <th>Registration Deadline</th>
                        <th>banner Image</th>
                        <th>Featured Event</th>
                        <th>Visibility</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @foreach ($Events as $event)
                         <tr class="table-secondary">
                          <td>{{ $event->title }}</td>
                          <td>{{ $event->slug }}</td>
                          <td>{{ $event->description }}</td>
                          <td>{{ $event->category->name }}</td>
                          <td>{{ $event->organizer_type }}</td>
                          <td>{{ $event->created_by }}</td>
                          <td>{{ $event->venue }}</td>
                          <td>{{ $event->start_datetime }}</td>
                          <td>{{ $event->end_datetime }}</td>
                          <td>{{ $event->mode }}</td>
                          <td>{{ $event->max_participants }}</td>
                          <td>{{ $event->registration_deadline }}</td>
                          <td><img src="{{ asset('storage/' . $event->banner_image) }}" alt="Banner Image" style="width: 100px; height: auto;"></td>
                          <td>{{ $event->is_featured ? 'Yes' : 'No' }}</td>
                          <td>{{ $event->visibility ? 'Visible' : 'Hidden' }}</td>
                        </tr>
                        @endforeach
                      <tr>
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="javascript:void(0);"
                                ><i class="bx bx-edit-alt me-1"></i> Edit</a
                              >
                              <a class="dropdown-item" href="javascript:void(0);"
                                ><i class="bx bx-trash me-1"></i> Delete</a
                              >
                            </div>
                          </div>
                        </td>
                      </tr>
                      
                    </tbody>
                  </table>
                </div>
              </div>
@endsection