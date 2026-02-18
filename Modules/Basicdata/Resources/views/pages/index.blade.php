@extends('basicdata::layouts.master')
@section('title' , 'View Pages')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Pages Manager</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        @if(request()->type == 'main')
                        @php $title = ''; @endphp
                        @elseif(request()->type == 'std')
                        @php $url = route('dashboard.studentsaffairs'); $title = 'Student Affairs'; @endphp
                        @elseif(request()->type == 'pstd')
                        @php $url = route('dashboard.postgraduate'); $title = 'Postgraduate Affairs'; @endphp
                        @else
                        @php $url = route('dashboard.community'); $title = 'Community Sector';@endphp
                        @endif
                        <a href="{{ route('dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    @if($title)
                    <li>
                        <a href="{{ $url }}">{{ $title }}</a>
                    </li>
                    @endif
                    <li>
                        <a href="#">
                            <span>Pages</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit delete Page</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @checkfor($permissions)
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('pages.create' , ['type' => request()->type]) }}" class="btn btn-success">Add
                        New Page</a>
                </h5>
                @endcheckfor
                <br>
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Title (English)</th>
                            <th class="text-center">Title (Arabic)</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Created By</th>
                            <th class="text-center">Page Link</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                    {{ $row->title_en ?? 'N/A' }}
                                </p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                    {{ $row->title_ar ?? 'N/A' }}
                                </p>
                            </td>
                            <td class="text-center">
                                {{ $row->is_published ? 'Published' : 'Not Published' }}
                            </td>
                            <td class="text-center">
                                {{ $row->createdBy->name ?? 'User Deleted' }}
                            </td>
                            <td class="text-center">
                                @php $sector; @endphp
                                @if(request()->type == 'main')
                                @php $sector = ''; @endphp
                                @elseif(request()->type == 'std')
                                @php $sector = '/student-affairs'; @endphp
                                @elseif(request()->type == 'pstd')
                                @php $sector = '/postgraduate-affairs'; @endphp
                                @else
                                @php $sector = '/environmental-sector'; @endphp
                                @endif
                                @hasLocale('ar')
                                <a class="text-blue-600" target="_blank"
                                    href="{{ url()->to('/ar'. $sector .'/page/' . $row->id) }}">
                                    Page Link (ar)
                                </a>
                                <br>
                                @endhasLocale
                                @hasLocale('en')
                                <a class="text-blue-600" target="_blank"
                                    href="{{ url()->to(''. $sector .'/page' . '/' . $row->id) }}">
                                    Page Link (en)
                                </a>
                                @endhasLocale
                            </td>
                            <td class="text-center">
                                @if($row->template == 1)
                                <a class="btn btn-warning mr-2"
                                    href="{{ route('sidmenuPage.view' , ['id' => $row->id , 'type' => request()->type]) }}">SideMenu</a>
                                @endif
                                @checkfor($canEdit)
                                <a href="{{ route('pages.edit' , ['id' => $row->id , 'type' => request()->type]) }}"
                                    class="mr-2">
                                    <button class="btn btn-info">Edit</button>
                                </a>
                                @endcheckfor
                                @checkfor($canDelete)
                                <form
                                    action="{{ route('pages.delete' , ['id' => $row->id , 'type' => request()->type]) }}"
                                    method="post" onsubmit="return confirm('Are You Sure ?')" class="inline-block">
                                    @csrf
                                    <button class="btn btn-danger">Delete</button>
                                </form>
                                @endcheckfor

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    document.querySelectorAll('.copy').forEach((el) => {
        el.addEventListener('click' , function(){
            const input = this.nextElementSibling;
            input.select();
            document.execCommand("copy");
            alert('copied ' + input.value);
        });
    });
</script>
@endsection