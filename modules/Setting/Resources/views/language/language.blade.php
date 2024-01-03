@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-7">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Language Settings</h3>
                            </div>

                            {{-- <div class="col-4 text-right">
                                    <a href=""
                                        class="btn btn-sm btn-primary">Back</a>
                                </div> --}}
                        </div>
                    </div>

                    <div class="col-12">
                        <p>Languages</p>
                        <div class="dropdown mb-3">
                            <select class="selectpicker" data-live-search="true" title="Select Option" data-width="700px">
                                <option value="english">English</option>
                                <option value="arabic">Arabic</option>
                                <option value="portuguese">Portuguese</option>
                                <option value="french">French</option>
                                <option value="spanish">Spanish</option>
                            </select>
                        </div>
                    </div>
<button class="btn btn-success col-3 ml-3 mb-3">Save Changes</button>
                </div>
            </div>
        </div>

        <footer class="footer">
            <div class="row align-items-center justify-content-xl-between">
            </div>
        </footer>
    </div>
    <script>
        $(document).ready(function() {
            $('.selectpicker').selectpicker();
        });
    </script>

@endsection
