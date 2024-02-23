@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
{{ __('Update Client') }}
@endsection

@section('content')
<div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
        </div>
        <div class="container-fluid mt--7">
            <div class="row">
                <div class="col">
                    <div class="card shadow">
                        <div class="card-header border-0">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h3 class="mb-0">Update Client</h3>
                                </div>
                                <div class="col-4 text-right">
                                    <a href="{{ route('client.index') }}" class="btn btn-sm btn-info">Back</a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('client.update', $client->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="name">Name</label>
                                        <input type="text" name="name" id="name" class="form-control" placeholder="Name" value="{{ old('name', $client->name) }}" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="email">Email</label>
                                        <input type="text" name="email" id="email" class="form-control" placeholder="Email" value="{{ old('email', $client->email) }}" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="phone">Phone</label>
                                        <input type="number" name="phone" id="phone" class="form-control" placeholder="Phone" value="{{ old('phone', $client->phone) }}" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="address">Address</label>
                                        <input type="text" name="address" id="address" class="form-control" placeholder="Address" value="{{ old('address', $client->address) }}" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="description">Description</label>
                                        <input type="text" name="description" id="description" class="form-control" placeholder="Description" value="{{ old('description', $client->description) }}" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="image">Image</label>
                                        <div class="custom-file">
                                            <input type="file" name="image" id="image" class="custom-file-input" required>
                                            <label class="custom-file-label" for="image">Choose file</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="oldImage">Old Image</label>
                                        <img height="150px" width="200px" class="d-block mt-2" src="/Images/{{ $client->image }}">
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="footer">
                <div class="row align-items-center justify-content-xl-between">
                </div>
            </footer>
        </div>
@endsection
