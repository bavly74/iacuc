@extends('layouts.master')
@section('title' , 'GAIB | Apply Now')
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="{{ asset('/css/app.css') }}">
@endsection
@section('content')
<div class="container sec-spacer">
    <div class="sec-title mb-50 text-center">
        <h2>GAIB | Get More Info</h2>
    </div>
    @if(session('success'))
    <div class="col-lg-8 mx-auto">
        <div class="alert alert-secondary">
            {{ session('success') }}
        </div>
    </div>
    @endif
    <div class="form-container mx-auto d-flex justify-content-center w-4/6">
        <form action="{{ route('contact-us.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="form-group col-lg-6">
                    <label class="text-capitalize">first name</label>
                    <input type="text" class="form-control {{ $errors->has('first_name') ? 'is-invalid' : ''  }}"
                        placeholder="First Name" required name="first_name" value="{{ old('first_name') }}">
                </div>
                <div class="form-group col-lg-6">
                    <label class="text-capitalize">last name</label>
                    <input type="text" class="form-control {{ $errors->has('last_name') ? 'is-invalid' : '' }}"
                        placeholder="Last Name" required value="{{ old('last_name') }}" name="last_name">
                </div>
            </div>
            <div class="row">
                <div class="form-group col-lg-6">
                    <label class="text-capitalize">email</label>
                    <input type="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        placeholder="Email" name="email" required value="{{ old('email') }}">
                </div>
                <div class="form-group col-lg-6">
                    <label class="text-capitalize">mobile number</label>
                    <input type="number" class="form-control {{ $errors->has('mobile') ? 'is-invalid' : '' }}"
                        name="mobile" placeholder="Mobile Number" required value="{{ old('mobile') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="text-capitalize">What program will you be wanting to join in Global Affairs?</label>
                <select name="global_affairs_program"
                    class="custom-select {{ $errors->has('global_affairs_program') ? 'is-invalid' : '' }}" required>
                    <option value="">Choose One</option>
                    <option value="Diploma">Diploma</option>
                    <option value="Masters">Masters</option>
                    <option value="PHD">PHD</option>
                </select>
            </div>
            <div class="form-group">
                <label class="text-capitalize">What program will you be wanting to join in International
                    Business?</label>
                <select name="international_business_program"
                    class="custom-select {{ $errors->has('international_business_program') ? 'is-invalid' : '' }}"
                    required>
                    <option value="">Choose One</option>
                    <option value="Diploma">Diploma</option>
                    <option value="Masters">Masters</option>
                    <option value="PHD">PHD</option>
                </select>
            </div>
            <div class="form-group">
                <label>Message</label>
                <textarea name="message" id="" cols="30" rows="5"
                    class="form-control resize-none {{ $errors->has('message') ? 'is-invalid' : '' }}">
                    {{ old('message') }}
                </textarea>
            </div>
            <div class="form-group text-center mt-4">
                <button class="btn btn-dark col-lg-6">Submit</button>
            </div>
        </form>
    </div>
</div>
@endsection