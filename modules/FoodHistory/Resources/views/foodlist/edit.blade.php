@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
{{ __('Livestock') }}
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
                            <h3 class="mb-0">Edit Food</h3>
                        </div>

                        <div class="col-4 text-right">
                            <a href="{{route('food.index')}}" class="btn btn-sm btn-primary">Back</a>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                </div>

                <div class="card-body">
                    <form action="{{route('food.update',$food->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">

                            <div id="form-group-date" class="form-group col-md-6">
                                <label class="form-control-label" for="date">Food Name*</label>
                                <input step=".01" type="text" name="name" id="reference"
                                    class="form-control form-control" placeholder="Enter Food Name" value="{{$food->name}}"
                                    required="">
                            </div>
                            <div id="form-group-date" class="form-group col-md-6">
                                <label class="form-control-label" for="date">Food Purchase and Distribute Unit*</label>
                                <select class="form-select input-width" name="unit_id"
                                    aria-label="Livestock id" style="width: 450px;">
                                    <option value="" selected disabled>Select Unit</option>
                                    @foreach($unit as $item)
                                    <option value="{{$item->id}}"{{$item->id == $food->unit_id ? 'selected' : ''}}>{{$item->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="form-group-reference" class="form-group col-md-12">
                                <label class="form-control-label" for="reference">Description*</label>
                                <textarea name="description" id="reference"
                                class="form-control form-control" placeholder="Enter Description" required="">{{$food->description}}</textarea>

                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary text-white">Update Food</button>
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
