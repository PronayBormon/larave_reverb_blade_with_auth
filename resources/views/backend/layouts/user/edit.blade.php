@extends('backend.app')

@section('title', 'User Edit')

@section('content')
    {{-- PAGE-HEADER --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">User Form</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">User</a></li>
                <li class="breadcrumb-item active" aria-current="page">User</li>
            </ol>
        </div>
    </div>
    {{-- PAGE-HEADER --}}


    <div class="row">
        <div class="col-lg-12 col-xl-12 col-md-12 col-sm-12">
            <div class="card box-shadow-0">
                <div class="card-body">
                    <form method="post" action="{{ route('user.update', ['id' => $data->id]) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                          <div class="form-group">
                            <label for="name" class="form-label">First Name:</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                name="first_name" placeholder="first_name" id="first_name" value="{{ $data->first_name ?? old('first_name') }}">
                            @error('first_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="name" class="form-label">Last Name:</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                name="last_name" placeholder="last_name" id="last_name" value="{{ $data->last_name ?? old('last_name') }}">
                            @error('last_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   name="email" placeholder="email" id="email" value="{{ $data->email ?? old('email') }}">
                            @error('email')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label for="password" class="form-label">Password:</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   name="password" placeholder="Enter password" id="password" value="{{ old('password') }}">
                            <p class="mt-1 text-info">Keep empty, to not change password</p>
                            @error('password')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="avatar" class="form-label">Avatar:</label>
                            <input type="file" class="dropify @error('avatar') is-invalid @enderror"
                                   name="avatar" placeholder="avatar" id="avatar" data-default-file="{{ asset('storage/'.$data->avatar) }}">
                            @error('avatar')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                         <div class="form-group">
                            <label for="name" class="form-label">Role:</label>
                            <select name="role" id="role" class="form-control">
                                <option value="Executive" {{ $data->role=='Executive'? 'selected': '' }}>Executive</option>
                                <option value="User" {{ $data->role=='User'? 'selected': '' }}>User</option>
                                <option value="Admin" {{ $data->role=='Admin'? 'selected': '' }}>Admin</option>
                            </select>
                            @error('role')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button class="btn btn-primary" type="submit">Submit</button>
                            <a href="{{ route('user.index') }}" class="btn btn-danger me-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
