@extends('basicdata::layouts.master')
@section('title' , 'Admission Messages')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Admission Messages</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Admission Messages</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <br>
                <table class="table table-light table-bordered text-center sample_1">
                    <thead>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Mobile Number</th>
                        <th>Global Affairs Program</th>
                        <th>International Business Program</th>
                        <th>Message</th>
                        @can('message_delete')
                        <th>Delete</th>
                        @endcan
                    </thead>
                    <tbody>
                        @foreach($data as $key => $row)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $row->first_name . ' ' . $row->last_name }}</td>
                            <td>{{ $row->email }}</td>
                            <td>{{ $row->mobile }}</td>
                            <td>{{ $row->global_program }}</td>
                            <td>{{ $row->international_business_program }}</td>
                            <td>
                                <button class="btn btn-primary" data-toggle="modal"
                                    data-target="#exampleModalCenter-{{ $row->id }}"><i class="fa fa-eye"></i> Show
                                    Message</button>
                            </td>
                            @can('message_delete')
                            <td>
                                <form action="{{ route('contact-us.delete' , ['id' => $row->id]) }}" method="POST"
                                    onsubmit="return window.confirm('Are You Sure ?')">
                                    @csrf
                                    <button class="btn  btn-danger"><i class="fa fa-times"></i> Delete</button>
                                </form>
                            </td>
                            @endcan
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@foreach($data as $row)
<div class="modal fade" id="exampleModalCenter-{{ $row->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Message</h5>
            </div>
            <div class="modal-body">
                {{ $row->message }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection