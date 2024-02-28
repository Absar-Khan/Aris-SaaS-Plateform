@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Food') }}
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
                                <h3 class="mb-0">Add New Food</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('food.index') }}" class="btn btn-sm btn-info">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form action="{{ route('food.update', $food->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="date">Food Name <span
                                            class="text-danger">*</span></label>
                                    <input step=".01" type="text" name="name" id="reference"
                                        class="form-control form-control" placeholder="Enter Food Name" required
                                        value="{{ $food->name }}" required>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="unit_id">Food Purchase and Distribute Unit <span
                                            class="text-danger">*</span></label>
                                    <select name="unit_id" class="form-control" required>
                                        <option value="" selected disabled>Select</option>
                                        @foreach ($unit as $item)
                                            <option
                                                value="{{ $item->id }}"{{ $item->id == $food->unit_id ? 'selected' : '' }}>
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-12">
                                    <label class="form-control-label" for="reference">Description <span
                                            class="text-danger">*</span></label>
                                    <textarea name="description" id="reference" class="form-control" placeholder="Enter Description" required cols="5"
                                        rows="5">{{ $food->description }}</textarea>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <button type="submit" class="btn btn-primary text-white">Updated Product</button>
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
