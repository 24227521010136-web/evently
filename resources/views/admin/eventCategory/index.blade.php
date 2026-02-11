@extends('layouts.app')
@section('content')
   
    <h1>View  Event Categories</h1>
      <div class="card">
                        <div class="row">
                          <div class="col-6">
                            <h5 class="card-header mt-2">Event Categories</h5>
                          </div>
                          <div class="col-6">
                            <a href="{{ route('event-category.create') }}" class="btn btn-primary float-end mt-4 me-4">Create New Event Category</a>
                          </div>
                        </div>
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Event Category</th>
                        <th>Slug</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @foreach ($EventCategories as $EventCategory)
                         <tr class="table-secondary">
                          <td>{{ $EventCategory->name }}</td>
                          <td>{{ $EventCategory->slug }}</td>
                           <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <form action="{{ route('event-category.edit',$EventCategory->id) }}" method="get">
                                @csrf
                                @method('EDIT')
                                  <button type="submit"  class="dropdown-item" href=""
                                ><i class="bx bx-edit-alt me-1"></i> Edit</button>
                              </form>
                            
                              <form action="{{ route('event-category.destroy',$EventCategory->id) }}" method="post">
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
