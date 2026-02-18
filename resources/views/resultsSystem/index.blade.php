@extends('layouts.master')
@section('title' , 'نتائج الدراسات العليا للبرامج الاكاديمية')
@section('css')
<link rel="stylesheet" href="{{ asset('css/main.css') }}">
<style>
    .rs-banner-section .banner-title {
        font-size: -webkit-xxx-large !important;
    }

    @media (max-width:768px) {
        .rs-banner-section .banner-title {
            font-size: 30px !important;
        }
    }
</style>
@endsection

@section('content')

<div class="rs-banner-section">
    <div class="bg-black absolute left-0 top-0 bottom-0 w-full h-full opacity-40"></div>
    <img src="{{ asset('pic/austin-distel-gUIJ0YszPig-unsplash.jpg') }}" alt="slide">
    <div class="banner-inner">
        <div class="container">
            <div class="banner-text">
                <h3 class="banner-title">
                    نتائج الدراسات العليا للبرامج الاكاديمية دور مايو ٢٠٢١
                </h3>
            </div>
        </div>
    </div>
</div>

<div class="container !mt-20 ">
    <div class="sec-title-2 text-center lg:text-left">
        <h2 class="mb-30">احصل على نتيجتك</h2>
    </div>
</div>
<div class="search p-2 py-4 bg-white shadow-lg rounded-md mb-24 col-lg-8 mx-auto !w-11/12">
    <div class="container">
        <form action="{{ route('results.result') }}" method="POST" dir="{{ App::getLocale() == 'en' ? 'ltr' : 'rtl' }}">
            @csrf
            <div class="row flex-row justify-content-center">
                <div class="col-md-5">
                    <div class="form-group">
                        <label>رقم الجلوس</label>
                        <input type="number" class="form-control" name="seatNo" required>
                        @error('seatNo')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label>المرحلة أو الفرقة</label>
                        <select name="level" class="form-control" required>
                            <option value="">اختر</option>
                            @foreach ($levels as $level)
                            <option value="{{ Str::replaceFirst('.xlsx', '', $level->getFilename()) }}">
                                {{ Str::replaceFirst('.xlsx', '', $level->getFilename()) }}
                            </option>
                            @endforeach
                        </select>
                        @error('level')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="col-md-3 self-center pt-2 mx-auto">
                <button class="bg-red-600 text-white self-end btn-block py-2 focus:outline-none">بحث</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
@endsection