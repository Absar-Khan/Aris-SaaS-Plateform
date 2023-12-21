@extends('layouts.app', ['title' => __('Livestock Purchase')])

@section('admin_title')
    {{ __('Livestock Purchase') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>

    <div class="container mt-4">
        <!-- Form row -->
        <div class="row">
          <div class="col-md-6">
            <form>
              <div class="form-group">
                <label for="input1">Input 1</label>
                <input type="text" class="form-control" id="input1" placeholder="Enter Input 1">
              </div>
            </form>
          </div>
          <div class="col-md-6">
            <form>
              <div class="form-group">
                <label for="input2">Input 2</label>
                <input type="text" class="form-control" id="input2" placeholder="Enter Input 2">
              </div>
            </form>
          </div>
        </div>

        <!-- Table and form row -->
        <div class="row">
          <div class="col-md-8">
            <table class="table">
              <thead>
                <tr>
                  <th scope="col">Column 1</th>
                  <th scope="col">Column 2</th>
                  <!-- Add more columns as needed -->
                </tr>
              </thead>
              <tbody>
                <!-- Add table rows as needed -->
                <tr>
                  <td>Data 1</td>
                  <td>Data 2</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-md-4">
            <form>
              <div class="form-group">
                <label for="input3">Input 3</label>
                <input type="text" class="form-control" id="input3" placeholder="Enter Input 3">
              </div>
            </form>
          </div>
        </div>
      </div>
    @include('layouts.footers.auth')
@endsection
