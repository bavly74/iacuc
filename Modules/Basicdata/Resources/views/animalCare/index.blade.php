@extends('basicdata::layouts.master')
@section('title', 'Animal Care Requests')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Animal Care Requests</h1>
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
                            <span>Animal Care</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Animal Care Requests</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-light sample_1 table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Applicant Name</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Faculty</th>
                                <th class="text-center">Department</th>
                                <th class="text-center">Research Title</th>
                                <th class="text-center">Submission Type</th>
                                <th class="text-center">Amount (EGP)</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Submitted At</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $statusClasses = [
                                    'pending' => 'label-default',
                                    'approved' => 'label-success',
                                    'disapproved' => 'label-danger',
                                    'minor_changes' => 'label-warning',
                                    'deferred' => 'label-info',
                                ];
                            @endphp
                            @foreach($data as $row)
                            @php
                                $status = $row->status ?? 'pending';
                                $badgeClass = $statusClasses[$status] ?? 'label-default';
                            @endphp
                            <tr>
                                <td class="text-center">{{ $row->id }}</td>
                                <td class="text-center">{{ $row->first_name }} {{ $row->last_name }}</td>
                                <td class="text-center">{{ $row->email }}</td>
                                <td class="text-center">{{ $row->faculty->name_english ?? 'N/A' }}</td>
                                <td class="text-center">{{ $row->department->name_english ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                        {{ optional($row->researchDetail)->title_en ?? 'N/A' }}
                                    </p>
                                </td>
                                <td class="text-center">
                                    {{ optional($row->researchDetail)->submission_type ? ucwords(str_replace('_', ' ', $row->researchDetail->submission_type)) : 'N/A' }}
                                </td>
                                <td class="text-center">{{ number_format((float) $row->amount, 2) }} EGP</td>
                                <td class="text-center">
                                    <span class="label {{ $badgeClass }}" style="font-size: 12px; padding: 5px 8px;">
                                        {{ ucwords(str_replace('_', ' ', $status)) }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $row->created_at ? $row->created_at->format('Y-m-d H:i') : 'N/A' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('animal-care.show', ['id' => $row->id]) }}" class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i> View Details
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
