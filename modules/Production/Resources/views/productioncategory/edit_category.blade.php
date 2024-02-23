@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Category') }}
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
                                <h3 class="mb-0">Update Category</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('production.index') }}" class="btn btn-sm btn-info">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-3"></div>
                        <div class="card-body col-6">
                            <form action="{{ route('production.update', $category->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div id="form-group-reference" class="form-group col-12">
                                        <label class="form-control-label" for="date"> Category Name</label>
                                        <input step=".01" type="text" name="name" id="date"
                                            class="form-control form-control" placeholder="Enter Name"
                                            value="{{ old('name', $category->name) }}" required="">
                                    </div>
                                    <div id="form-group-reference" class="form-group col-12">
                                        <label class="form-control-label" for="reference">Description</label>
                                        <textarea name="description" id="reference" class="form-control form-control"
                                            placeholder="Enter Description" required="" col="10" rows="10">{{ $category->description }}</textarea>
                                    </div>
                                    <div class="col-12 text-center"> <!-- Updated: Center the button within col-12 -->
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-3"></div>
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
