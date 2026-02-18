@extends('layouts.master')
@section('title' , 'النتيجة')
@section('css')
<link rel="stylesheet" href="{{ asset('css/main.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
@endsection
@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay"
    style="background-image: url({{ asset('/storage/uploads/default/internal_bg.jpg') }})">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">النتيجة</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-30 mb-30" style="min-height: 250px;" dir="rtl">
    <div class="container">
        <div class="abt-title mb-30 flex  justify-content-between">
            <h2>النتيجة</h2>
            <a href="{{ route('results.index') }}"
                class="bg-red-600 text-white self-center px-2 py-2 focus:outline-none">الصفحة
                الرئيسية</a>
        </div>
        <div class="row">
            @if($notFound != 404)
            @if($result->status == 'محجوبة')
            <div class="col-lg-6 mx-auto">
                <div class="message bg-red-600 text-white p-2 text-center">
                    النتيجة محجوبة
                </div>
            </div>
            @else
            <div class="data shadow-lg col-lg-12 p-4">
                <span><i class="fas fa-user-graduate"></i> الأسم : </span>
                <span>{{ $result->stu_name }}</span>
                <hr>
                <span><i class="fas fa-sort-numeric-up-alt"></i> رقم الجلوس : </span>
                <span>{{ $seatNo }}</span>
                <hr>
                <span><i class="fas fa-list"></i> المرحلة أو الفرقة : </span>
                <span>{{ $level }}</span>
                <hr>
                <span><i class="fas fa-wave-square"></i> الدرجة الكلية : </span>
                <span>
                    @if($result->c_grade->grade)
                    {{ $result->c_grade->grade }}
                    @else
                    -
                    @endif
                </span>
                <hr>
                <span><i class="fas fa-file-signature"></i> التقدير العام : </span>
                <span>
                    @if($result->c_grade->general_grade)
                    {{ $result->c_grade->general_grade }}
                    @else
                    -
                    @endif
                </span>
                <hr>
                <span><i class="fas fa-table"></i> تفاصيل النتيجة <i class="fa fa-arrow-down"></i></span>
                <table class="table  mt-3 table-hover table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>المادة</th>
                            <th>الدرجة</th>
                            <th>التقدير</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($result->grades as $row)
                        <tr>
                            <td>{{ $row->crs_name }}</td>
                            <td>
                                @if((string)$row->grade == "0")
                                {{ $row->grade }}
                                @elseif((string)$row->grade)
                                {{ $row->grade }}
                                @else
                                -
                                @endif
                            </td>
                            <td>
                                @if((string)$row->general_grade == "0")
                                {{ $row->general_grade }}
                                @elseif($row->general_grade)
                                {{ $row->general_grade }}
                                @else
                                -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
            @else
            <div class="col-lg-6 mx-auto">
                <div class="message bg-red-600 text-white p-2 text-center">
                    لا يوجد بيانات لرقم الجلوس "{{ $seatNo }}"
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection