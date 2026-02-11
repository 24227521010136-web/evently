@extends('layouts.app')
@section('content')
    <h1>Update Event</h1>

    <form action="{{ route('event.update', $event->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <!-- Title -->
        <div class="mb-3">
            <!-- <input type="hiddennnnn" name="event_id" value="{{ $event->id }}"> -->
            <label class="form-label" for="basic-default-fullname">Title</label>
            <input type="text" class="form-control" id="basic-default-fullname" placeholder="Event Name" name="title"
                value="{{ old('title', $event->title) }}" />
                @error('title')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
        </div>

        <!-- Event Categories -->
        <div class="mb-3">
            <label for="defaultSelect" class="form-label">Event Categories</label>
            <select id="defaultSelect" class="form-select" name="event_category_id" required>
                <option selected disabled>Select Event Category</option>
                @foreach ($EventCategory as $EventCategories)
                    <option value="{{ $EventCategories->id }}" {{ old('event_category_id', $event->event_category_id) == $EventCategories->id ? 'selected' : '' }}>{{ $EventCategories->name }}</option>
                @endforeach
            </select>
            @error('event_category_id')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label" for="basic-default-message">Description</label>
            <textarea id="basic-default-message" class="form-control" placeholder="Event Description" name="description" required>{{ old('description', $event->description) }}</textarea>
            @error('description')
                  <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Created By -->
        <!-- <div class="mb-3">
            <label class="form-label" for="basic-default-fullname">Created By</label>
            <input type="text" class="form-control" id="basic-default-fullname" placeholder="Your Fullname"
                name="created_by" value="{{ old('created_by') }}" />
        </div> -->

        <!-- Venue -->
        <div class="mb-3">
            <label class="form-label" for="basic-default-message">Venue</label>
            <textarea id="basic-default-message" class="form-control" placeholder="Event Venue" name="venue" required>{{ old('venue', $event->venue) }}</textarea>
             @error('venue')
                  <small class="text-danger">{{ $message }}</small>
            @enderror

        </div>
        <!-- Start Datetime -->
        <div class="mb-3">
            <label for="html5-datetime-local-input" class="col-md-2 col-form-label">Start Datetime</label>
            <div class="col-md-10">
                <input class="form-control" type="datetime-local" name="start_datetime" value="{{ old('start_datetime',$event->start_datetime) }}"
                    id="html5-datetime-local-input" />
            </div>
             @error('start_datetime')
                  <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <!-- End Datetime -->
        <div class="mb-3">
            <label for="html5-datetime-local-input" class="col-md-2 col-form-label">EndDatetime</label>
            <div class="col-md-10">
                <input class="form-control" type="datetime-local" name="end_datetime" value="{{ old('end_datetime',$event->end_datetime) }}"
                    id="html5-datetime-local-input" />
            </div>
            @error('end_datetime')
                  <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- organizer_type enum Admin/Faculty -->
        <!-- <div class="mb-3">
            <label for="html5-datetime-local-input" class="col-md-2 col-form-label">Organizer Type : </label>
            <div class="form-check form-check-inline mt-3">
                <input class="form-check-input" type="radio" name="organizer_type" id="inlineRadio1" value="admin" />
                <label class="form-check-label" for="inlineRadio1">Admin</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="organizer_type" id="inlineRadio2" value="faculty" />
                <label class="form-check-label" for="inlineRadio2">Faculty</label>
            </div>
        </div> -->

        <!-- Event mode enum -->
        <!-- 'offline', 'online', 'hybrid' -->
        <div class="mb-3">
            <label for="html5-datetime-local-input" class="col-md-2 col-form-label"> Event Mode : </label>

            <select name="mode" id="event_mode" class="form-select" required>
                <option value="" selected disabled>Select mode</option>
                <option value="offline" {{ old('mode') == 'offline' || $event->mode == 'offline' ? 'selected' : '' }}>Offline</option>
                <option value="online" {{ old('mode') == 'online' || $event->mode == 'online' ? 'selected' : '' }}>Online</option>
                <option value="hybrid" {{ old('mode') == 'hybrid' || $event->mode == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
            </select>
            @error('mode')
                  <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- meeting_link -->
        <div class="mb-3 {{ in_array(old('mode', $event->mode), ['online', 'hybrid']) ? '' : 'd-none' }}" id="meeting_link_wrapper">
            <label class="form-label">Online Meeting Link</label>
            <input type="url" name="meeting_link" class="form-control" value="{{ old('meeting_link', $event->meeting_link) }}">
            @error('meeting_link')
                  <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- max_participants' -->
        <div class="mb-3">
            <label for="html5-number-input" class="col-md-2 col-form-label">Max Participants</label>
            <input class="form-control" type="number" value="{{ old('max_participants', $event->max_participants) }}" name="max_participants"
                id="html5-number-input" />
                @error('max_participants')
                  <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- registration_deadline  -->
        <div class="mb-3">
            <label for="html5-datetime-local-input" class="col-md-2 col-form-label">Registration Deadline</label>
            <div class="col-md-10">
                <input class="form-control" type="datetime-local" name="registration_deadline"
                    value="{{ old('registration_deadline', $event->registration_deadline) }}" id="html5-datetime-local-input" />
            </div>
            @error('registration_deadline')
                  <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- banner_image  -->
        <div class="mb-3 row">
            <div class="col-md-6">
                <label for="formFileMultiple" class="form-label">Banner Image</label>
                <input class="form-control" type="file" id="image" name="banner_image" accept="image/*" value="{{ old('banner_image', $event->banner_image) }}"/>
            </div>
            @if(!empty($event->banner_image))
            
            <img src="{{ asset('storage/' . $event->banner_image) }}" class="img-fluid mt-2" style="max-height:200px; object-fit: cover;" alt="Img" id="existingImage">
            @endif
            <div class="col-md-6">
                <div class="row mt-3" id="imgPreview" style="width: 100%; height: 100%; object-fit:cover;"></div>
            </div>
            @error('banner_image')
                  <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- is_featured')-->
        <div class="mb-3">
            <label class="form-label">Feature this event?</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_featured" id="featured_yes" value="1" {{ old('is_featured', $event->is_featured) == 1 ? 'checked' : '' }}>
                <label class="form-check-label" for="featured_yes">
                    Yes, feature this event
                </label>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_featured" id="featured_no" value="0" {{ old('is_featured', $event->is_featured) == 0 ? 'checked' : '' }}>
                <label class="form-check-label" for="featured_no">
                    No
                </label>
            </div>
            @error('is_featured')
                  <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <!-- visibility enum public/private -->
        <div class="mb-3">
            <label for="exampleFormControlSelect1" class="form-label">Event Visibility</label>
            <select class="form-select" id="exampleFormControlSelect1" name="visibility" aria-label="Default select example">
                <option selected disabled>Event Privacy</option>
                <option value="public"{{ old('visibility', $event->visibility) == 'public' ? 'selected' : '' }}>Public (Visible to everyone)</option>
                <option value="private"{{ old('visibility', $event->visibility) == 'private' ? 'selected' : '' }}>Private (Invite only)</option>
            </select>
            @error('visibility')
                  <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary" value="submit">Update</button>
    </form>

    <!-- Event Mode if Offline no Meeting Link field Providance -->
    <script>
        document.getElementById('event_mode').addEventListener('change', function () {
            const meetingLinkWrapper = document.getElementById('meeting_link_wrapper');

            if (this.value === 'online' || this.value === 'hybrid') {
                meetingLinkWrapper.classList.remove('d-none');
            } else {
                meetingLinkWrapper.classList.add('d-none');
            }
        });
    </script>
    <script>
        document.getElementById('image').addEventListener('change', function (event) {
            const previewContainer = document.getElementById('imgPreview');
            previewContainer.innerHTML = ''; // clear old previews

            const files = event.target.files;

            if (!files.length) return;

            Array.from(files).forEach(file => {
                if (!file.type.startsWith('image/')) return;

                const reader = new FileReader();

                reader.onload = function (e) {
                    const col = document.createElement('div');
                    col.classList.add('col-md-3', 'mb-3');

                    col.innerHTML = `
                    <div class="card">
                        <img src="${e.target.result}" class="card-img-top" style="height:150px; object-fit:cover;">
                    </div>
                `;

                    previewContainer.appendChild(col);
                };

                reader.readAsDataURL(file);
            });
        });
    </script>


@endsection