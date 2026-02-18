@extends('layouts.master')
@section('title' , 'Admission')
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="{{ asset('/css/app.css') }}">
<link rel="stylesheet" href="{{ asset('/css/animate.min.css') }}">
@endsection
@section('content')
<div class="full-screen-img relative">
    <img src="{{ asset('/pic/d32f2724-27a2-4d53-803b-59a842bc8325.JPG') }}" alt="admission-logo" class="w-100">
    <p
        class="absolute top-2/4 left-2/4 transform -translate-y-2/4 -translate-x-2/4 text-4xl lg:text-8xl text-white z-10 mb-0">
        Apply Now
    </p>
    <div class="overlay absolute top-0 left-0 w-full h-full bg-black opacity-40 z-0"></div>
</div>
<div class="apply-options container mt-4 mb-3">
    <div class="row justify-content-center">
        <div class="col-lg-4">
            <h3 class="m-0 text-center">Ready to apply for admission?</h3>
            <p class="text-center">Fill out our free online application</p>
            <button class="text-capitalize admission-red-btn text-center mx-auto d-block focus:outline-none">apply
                today</button>
        </div>
        <div class="col-lg-4">
            <h3 class="m-0 text-center">Want to learn more about GAIB?</h3>
            <p class="text-center">Sign up to receive more information and to stay up to date with GAIB Team.
            </p>
            <a href="{{ route('admission-form') }}">
                <button class="text-capitalize admission-black-btn text-center mx-auto d-block focus:outline-none">get
                    more info</button>
            </a>
        </div>
        <div class="col-lg-4">
            <h3 class="m-0 text-center text-capitalize">ready to join the GAIB family ? </h3>
            <p class="text-center">Make the best decision of your day and put down your deposit!</p>
            <a href="#">
                <button
                    class="text-capitalize admission-red-btn text-center mx-auto d-block focus:outline-none mt-8">deposit
                    now</button>
            </a>
        </div>
    </div>
</div>
<div class="admission-tabs container">
    <ul>
        @foreach($data as $key => $tab)
        <li class="{{ $key === 0 ? 'active' : '' }}" data-target="{{ $key }}">{{ $tab->name }}</li>
        @endforeach
    </ul>
    <div class="tab-details-container bg-gray-100">
        @foreach($data as $index => $row)
        <div class="tab-details p-4 animate__animated animate__fadeIn {{ $index === 0 ? 'active' : '' }}">
            {!! $row->body !!}
        </div>
        @endforeach
    </div>
</div>
@endsection
@section('js')
<script src="{{ asset('/js/app.js') }}"></script>
@endsection