@extends('layouts.app')
@section('content')
    <h1>View  Events</h1>
      <div class="card">
                            <!-- <pre class="mt-5">
                                        {{ print_r(session()->all(), true) }}
                            </pre> -->
 
                        <div class="row">
                          <div class="col-6">
                            <h5 class="card-header mt-2">Event Lists</h5>
                          </div>
                          <div class="col-6">
                            <a href="{{ route('event.create') }}" class="btn btn-primary float-end mt-4 me-4">Create New Event</a>
                          </div>
                        </div>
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
                        <th>Status</th>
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
                          <td>@if($event->banner_image)<img src="{{ asset('storage/app/public/event_banners/' . $event->banner_image) }}" alt="Banner Image" style="width: 100px; height: auto;">@else<span class="text-muted">No Image</span>@endif</td>
                          <td>{{ $event->is_featured ? 'Yes' : 'No' }}</td>
                          <td>{{ $event->visibility}}</td>
                          <td>{{ $event->status }}</td>
                           <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <form action="{{ route('event.edit',$event->id) }}" method="get">
                                @csrf
                                @method('EDIT')
                                  <button type="submit"  class="dropdown-item" href=""
                                ><i class="bx bx-edit-alt me-1"></i> Edit</button>
                              </form>
                            
                              <form action="{{ route('event.destroy',$event->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button  type="submit" class="dropdown-item" onclick="return confirm('Are you sure you want to delete this Event?')"
                                ><i class="bx bx-trash me-1"></i> Delete</button>
                              </form>
                              
                            </div>
                          </div>
                        </td>
                        </tr>
                        @endforeach
                     
                      
                    </tbody>
                  </table>
                </div>
              </div>
@endsection