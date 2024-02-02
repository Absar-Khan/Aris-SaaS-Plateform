@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

<style>
    .add-reproduction-button {
        margin-left: 850px;
        /* Adjust the value as needed */
    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container mt-4">
        <form action="{{route('stock.adddistribute')}}" method="post">
          @csrf
          <div class="row">
          <div class="col-md-3 mb-3">
            <label for="input3" class="form-label">Distribute Date*</label>
            <input type="date" class="form-control" name="distribute_date" placeholder="dd/MM/YY">
        </div>
    </div>
            @foreach ($dataBatches as $item)
            <input type="hidden" name="assignbatch_id" value="{{$item->id}}">
            <input type="hidden" name="foodlist_id" value="{{$item->foodlist->id}}">
                <div class="row">
                    <div class="col-md-2 mb-3">
                        <label for="input1" class="form-label">Shed*</label>
                        <input type="text" class="form-control" value="{{$item->shedassign->shed->title}}" readonly>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label for="input2" class="form-label">Batch*</label>
                        <input type="text" class="form-control" value="{{$item->shedassign->batch_title}}" readonly>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label for="input3" class="form-label">Demand*</label>
                        <input type="text" class="form-control" value="{{$item->demand}}" readonly>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="input3" class="form-label">Distribute*</label>
                        <input type="number" class="form-control" name="distribute[]" placeholder="Enter Distribute">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="input3" class="form-label">Note*</label>
                        <input type="text" class="form-control" name="note[]" placeholder="Enter Note">
                    </div>

                </div>
            @endforeach

            <button class="btn btn-primary" type="submit">Submit</button>
        </form>
    </div>
@endsection
