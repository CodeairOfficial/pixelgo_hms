@extends('vendor-sites.layout.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            @include('vendor-sites.guest.sidebar')
        </div>
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">My Profile</h5>
                </div>
                <div class="card-body">
                    <form action="{{ url('guest/profile') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row mb-4">
                            <div class="col-md-3 text-center">
                                <div class="mb-3">
                                    {{-- Group 10 (FA-407): Guest has `image`
                                    (not profile_image) and no firstname /
                                    lastname / bio. The old form posted
                                    fields the model does not have and the
                                    submit 500d on a unique:guest_accounts
                                    rule (no such table). --}}
                                    @if($guest->image)
                                        <img src="{{ getImage(getFilePath('userProfile') . '/' . $guest->image, getFileSize('userProfile')) }}" alt="Profile" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                                    @else
                                        <img src="https://via.placeholder.com/150" alt="Profile" class="img-thumbnail rounded-circle">
                                    @endif
                                </div>
                                <input type="file" name="image" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-9">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ old('name', $guest->name) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" value="{{ $guest->email }}" readonly>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Mobile</label>
                                        <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $guest->mobile) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Address</label>
                                        <input type="text" name="address" class="form-control" value="{{ old('address', $guest->address) }}">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
