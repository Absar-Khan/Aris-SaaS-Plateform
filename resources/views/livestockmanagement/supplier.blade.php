@extends('livestockmanagement.layout.mainlayout')
@section('content')
    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
        <div class="br-pagetitle">
            <i class="icon ion-ios-home-outline"></i>
            <div>
                <h4>Livestock Management</h4>
            </div>
        </div>
        <div class="br-pagetitle d-flex justify-content-between">
            <div>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                    <i class="fas fa-plus"></i> Add New Supplier
                </button>
                                <!-- Modal -->
                                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header" style="background-color: #17A2BB">
                                                    <h5 class="modal-title" id="exampleModalLabel" style="color: white;">Add New Supplier</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <!-- Form fields -->
                                                    <form action="{{route('livestockmanagement.supplier')}}" method="POST" enctype="multipart/form-data" >
                                                        @csrf
                                                        <div class="form-group">
                                                            <label for="name">Name:</label>
                                                            <input type="text" class="form-control" name="name">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="email">E-mail:</label>
                                                            <input type="email" class="form-control" name="email">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="phone">Phone:</label>
                                                            <input type="tel" class="form-control" name="phone">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="address">Address:</label>
                                                            <input type="text" class="form-control" name="address">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="description">Description:</label>
                                                            <textarea class="form-control" name="description"></textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <input type="file" name="image" accept="image/*">
                                                        </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                </div>
                                            </form>

                                            </div>
                                        </div>
                                    </div>

                                {{-- Modal 1 End --}}
            </div>
            <div class="d-flex">
                <div class="mx-1">
                    <button type="button" onclick="window.print()" class="btn btn-primary ">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>

        <div class="br-pagebody">
            <div class="row row-sm">


            <div class="col-lg-12 bg-white mt-4 pt-2">
                <table id="myTable" class="display table-striped">
                    <thead>
                        <tr>
                            <th>SL.No.</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>E-mail</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Options</th>

                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Img</td>
                            <td>Bachir </td>
                            <td>bachirnajm@gmail.com	</td>
                            <td>+97466188305	</td>
                            <td>Salwa Road	</td>
                            <td>
                                <div>
                                    <button type="button" class="btn btn-warning" data-toggle="modal"
                                        data-target="#exampleModal">
                                        <i class="fas fa-edit"></i>Edit
                                    </button>
                                    <!-- Modal -->
                                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    ...
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary">Save changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Modal 1 End --}}
                                    <button type="button" class="btn btn-danger" >
                                        <i class="fas fa-trash-alt"></i>Delete
                                    </button>
                                    <a href="/viewvariant" class="btn text-white" style="background-color: #17A2BB;">
                                        <i class="fas fa-eye"></i> View Ledger
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    @endsection
