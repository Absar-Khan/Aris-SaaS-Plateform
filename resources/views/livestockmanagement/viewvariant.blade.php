@extends('livestockmanagement.layout.mainlayout')
@section('content')
    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
        <div class="br-pagetitle">
            <i class="icon ion-ios-home-outline"></i>
            <div>
                <h4>Livestock Management</h4>
                <h5>View Variant</h5>
            </div>
        </div>
        <div class="br-pagetitle d-flex justify-content-between">
            <div>
                <a href="/livestockmanagement" class="btn btn-primary">
                    <i class="fa fa-arrow-left"></i>Back To Dashboard
                </a>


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
                        <tr colspan="3">
                            <th colspan="3" style="background-color: #d1ecf1">Livestock Name: Gweno.</th>
                            <th colspan="3" style="background-color: #d1ecf1">Description: Mopidh moyieng maber radar</th>
                        </tr>
                        <tr>
                            <th>SL.No.</th>
                            <th>Name</th>
                            <th>Purchased Quantity(U)</th>
                            <th>Description</th>
                            <th>Options</th>

                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td></td>
                            <td>Total </td>
                            <td>0</td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
             </div>

        </div>
    @endsection
