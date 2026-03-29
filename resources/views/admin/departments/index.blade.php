@extends('layouts.app')
@section('content')
   
    <h1>Departments</h1>
      <div class="card">
                        <div class="row">
                          <div class="col-6">
                            <h5 class="card-header mt-2">Department Lists</h5>
                          </div>
                          <div class="col-6">
                            <a href="{{ route('department.create') }}" class="btn btn-primary float-end mt-4 me-4">Create New Department</a>
                          </div>
                        </div>
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Department Name</th>  
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @foreach ($departments as $dept)
                         <tr class="table-secondary">
                          <td>{{ $dept->name }}</td>
                           <td>
                             <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <form action="{{ route('department.edit',$dept->id) }}" method="get">
                                @csrf
                                @method('EDIT')
                                  <button type="submit"  class="dropdown-item" href=""
                                ><i class="bx bx-edit-alt me-1"></i> Edit</button>
                              </form>
                            
                              <form action="{{ route('department.destroy',$dept->id) }}" method="post">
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
