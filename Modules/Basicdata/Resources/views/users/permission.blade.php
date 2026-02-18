@extends('basicdata::layouts.master')
@section('title' , 'Edit Permissions')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">User Permissions</h1>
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
                            <span>User Permissions</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>User Permissions</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <br>
                <form action="{{ route('permissions.store' , ['id' => request()->route('id')]) }}" method="POST">
                    @csrf
                    @checkfor(['root'])
                    <div class="form-group">
                        <h6 class="mr-3">Root Access</h6>
                        <input type="checkbox" name="permissions[]" value="root"
                            {{ $user->hasPermission('root') ? 'checked' : ''}}>
                    </div>
                    @endcheckfor
                    <br>
                    <h2 class="text-xl text-center py-4">Main Dashboard Permissions</h2>
                    <table class="table table-light  table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center">Modules</th>
                                <th class="text-center">View</th>
                                <th class="text-center">Add</th>
                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center text-capitalize">Slider</td>
                                <td class="text-center">
                                    <input type="checkbox" value="slider_view" name="permissions[]"
                                        {{ $user->hasPermission('slider_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="slider_add" name="permissions[]"
                                        {{ $user->hasPermission('slider_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="slider_edit" name="permissions[]"
                                        {{ $user->hasPermission('slider_edit')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="slider_delete" name="permissions[]"
                                        {{ $user->hasPermission('slider_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">News</td>
                                <td class="text-center">
                                    <input type="checkbox" value="news_view" name="permissions[]"
                                        {{ $user->hasPermission('news_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="news_add" name="permissions[]"
                                        {{ $user->hasPermission('news_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="news_edit" name="permissions[]"
                                        {{ $user->hasPermission('news_edit')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="news_delete" name="permissions[]"
                                        {{ $user->hasPermission('news_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Events</td>
                                <td class="text-center">
                                    <input type="checkbox" value="events_view" name="permissions[]"
                                        {{ $user->hasPermission('events_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="events_add" name="permissions[]"
                                        {{ $user->hasPermission('events_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="events_edit" name="permissions[]"
                                        {{ $user->hasPermission('events_edit')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="events_delete" name="permissions[]"
                                        {{ $user->hasPermission('events_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Announcements</td>
                                <td class="text-center">
                                    <input type="checkbox" value="announcements_view" name="permissions[]"
                                        {{ $user->hasPermission('announcements_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="announcements_add" name="permissions[]"
                                        {{ $user->hasPermission('announcements_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="announcements_edit" name="permissions[]"
                                        {{ $user->hasPermission('announcements_edit')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="announcements_delete" name="permissions[]"
                                        {{ $user->hasPermission('announcements_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Media Center</td>
                                <td class="text-center">
                                    <input type="checkbox" value="uploads_view" name="permissions[]"
                                        {{ $user->hasPermission('uploads_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="uploads_add" name="permissions[]"
                                        {{ $user->hasPermission('uploads_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">
                                    <input type="checkbox" value="uploads_delete" name="permissions[]"
                                        {{ $user->hasPermission('uploads_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Gallery</td>
                                <td class="text-center">
                                    <input type="checkbox" value="gallery_view" name="permissions[]"
                                        {{ $user->hasPermission('gallery_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    ------
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Menu</td>
                                <td class="text-center">
                                    <input type="checkbox" value="menu_view" name="permissions[]"
                                        {{ $user->hasPermission('menu_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="menu_add" name="permissions[]"
                                        {{ $user->hasPermission('menu_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="menu_edit" name="permissions[]"
                                        {{ $user->hasPermission('menu_edit')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="menu_delete" name="permissions[]"
                                        {{ $user->hasPermission('menu_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Page</td>
                                <td class="text-center">
                                    <input type="checkbox" value="page_view" name="permissions[]"
                                        {{ $user->hasPermission('page_view')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="page_add" name="permissions[]"
                                        {{ $user->hasPermission('page_add')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="page_edit" name="permissions[]"
                                        {{ $user->hasPermission('page_edit')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="page_delete" name="permissions[]"
                                        {{ $user->hasPermission('page_delete')  ? 'checked' : ''}}>

                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">User</td>
                                <td class="text-center">
                                    <input type="checkbox" value="users_view" name="permissions[]"
                                        {{ $user->hasPermission('users_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="users_add" name="permissions[]"
                                        {{ $user->hasPermission('users_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="users_edit" name="permissions[]"
                                        {{ $user->hasPermission('users_edit')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="users_delete" name="permissions[]"
                                        {{ $user->hasPermission('users_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">About Us</td>
                                <td class="text-center">
                                    <input type="checkbox" value="about_view" name="permissions[]"
                                        {{ $user->hasPermission('about_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    ------
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Centers & Units</td>
                                <td class="text-center">
                                    <input type="checkbox" value="centers_view" name="permissions[]"
                                        {{ $user->hasPermission('centers_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="centers_add" name="permissions[]"
                                        {{ $user->hasPermission('centers_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="centers_edit" name="permissions[]"
                                        {{ $user->hasPermission('centers_edit')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="centers_delete" name="permissions[]"
                                        {{ $user->hasPermission('centers_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Services</td>
                                <td class="text-center">
                                    <input type="checkbox" value="services_view" name="permissions[]"
                                        {{ $user->hasPermission('services_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="services_add" name="permissions[]"
                                        {{ $user->hasPermission('services_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="services_edit" name="permissions[]"
                                        {{ $user->hasPermission('services_edit')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="services_delete" name="permissions[]"
                                        {{ $user->hasPermission('services_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Statisitcs</td>
                                <td class="text-center">
                                    <input type="checkbox" value="stats_view" name="permissions[]"
                                        {{ $user->hasPermission('stats_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="stats_add" name="permissions[]"
                                        {{ $user->hasPermission('stats_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Leaders Speech</td>
                                <td class="text-center">
                                    <input type="checkbox" value="leaders_view" name="permissions[]"
                                        {{ $user->hasPermission('leaders_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">
                                    ----
                                </td>
                                <td class="text-center">----</td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Footer Links</td>
                                <td class="text-center">
                                    <input type="checkbox" value="footer_view" name="permissions[]"
                                        {{ $user->hasPermission('footer_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="footer_add" name="permissions[]"
                                        {{ $user->hasPermission('footer_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="footer_edit" name="permissions[]"
                                        {{ $user->hasPermission('footer_edit')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="footer_delete" name="permissions[]"
                                        {{ $user->hasPermission('footer_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Social Media Links</td>
                                <td class="text-center">
                                    <input type="checkbox" value="social_view" name="permissions[]"
                                        {{ $user->hasPermission('social_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="social_add" name="permissions[]"
                                        {{ $user->hasPermission('social_add')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="social_edit" name="permissions[]"
                                        {{ $user->hasPermission('social_edit')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="social_delete" name="permissions[]"
                                        {{ $user->hasPermission('social_delete')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Blocks</td>
                                <td class="text-center">
                                    <input type="checkbox" value="blocks_view" name="permissions[]"
                                        {{ $user->hasPermission('blocks_view')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">
                                    ----
                                </td>
                                <td class="text-center">----</td>
                            </tr>
                        </tbody>
                    </table>
                    <h2 class="text-xl text-center py-4">Students Affairs Permissions <input type="checkbox"
                            value="view_std" name="permissions[]"
                            {{ $user->hasPermission('view_std')  ? 'checked' : ''}}> </h2>
                    <table class="table table-light  table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center">Modules</th>
                                <th class="text-center">View</th>
                                <th class="text-center">Add</th>
                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center text-capitalize">Menu</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_menu_std" name="permissions[]"
                                        {{ $user->hasPermission('view_menu_std')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="add_menu_std" name="permissions[]"
                                        {{ $user->hasPermission('add_menu_std')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="edit_menu_std" name="permissions[]"
                                        {{ $user->hasPermission('edit_menu_std')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="delete_menu_std" name="permissions[]"
                                        {{ $user->hasPermission('delete_menu_std')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Page</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_page_std" name="permissions[]"
                                        {{ $user->hasPermission('view_page_std')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="add_page_std" name="permissions[]"
                                        {{ $user->hasPermission('add_page_std')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="edit_page_std" name="permissions[]"
                                        {{ $user->hasPermission('edit_page_std')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="delete_page_std" name="permissions[]"
                                        {{ $user->hasPermission('delete_page_std')  ? 'checked' : ''}}>

                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">About Us</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_about_std" name="permissions[]"
                                        {{ $user->hasPermission('view_about_std')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    ------
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Services</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_service_std" name="permissions[]"
                                        {{ $user->hasPermission('view_service_std')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="add_service_std" name="permissions[]"
                                        {{ $user->hasPermission('add_service_std')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="edit_service_std" name="permissions[]"
                                        {{ $user->hasPermission('edit_service_std')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="delete_service_std" name="permissions[]"
                                        {{ $user->hasPermission('delete_service_std')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Leaders Speech</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_leaders_std" name="permissions[]"
                                        {{ $user->hasPermission('view_leaders_std')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                            </tr>
                        </tbody>
                    </table>
                    <h2 class="text-xl text-center py-4">Postgraduate Affairs Permissions <input type="checkbox"
                            value="view_pstd" name="permissions[]"
                            {{ $user->hasPermission('view_pstd')  ? 'checked' : ''}}></h2>
                    <table class="table table-light  table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center">Modules</th>
                                <th class="text-center">View</th>
                                <th class="text-center">Add</th>
                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center text-capitalize">Menu</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_menu_pstd" name="permissions[]"
                                        {{ $user->hasPermission('view_menu_pstd')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="add_menu_pstd" name="permissions[]"
                                        {{ $user->hasPermission('add_menu_pstd')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="edit_menu_pstd" name="permissions[]"
                                        {{ $user->hasPermission('edit_menu_pstd')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="delete_menu_pstd" name="permissions[]"
                                        {{ $user->hasPermission('delete_menu_pstd')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Page</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_page_pstd" name="permissions[]"
                                        {{ $user->hasPermission('view_page_pstd')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="add_page_pstd" name="permissions[]"
                                        {{ $user->hasPermission('add_page_pstd')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="edit_page_pstd" name="permissions[]"
                                        {{ $user->hasPermission('edit_page_pstd')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="delete_page_pstd" name="permissions[]"
                                        {{ $user->hasPermission('delete_page_pstd')  ? 'checked' : ''}}>

                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">About Us</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_about_pstd" name="permissions[]"
                                        {{ $user->hasPermission('view_about_pstd')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    ------
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Services</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_service_pstd" name="permissions[]"
                                        {{ $user->hasPermission('view_service_pstd')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="add_service_pstd" name="permissions[]"
                                        {{ $user->hasPermission('add_service_pstd')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="edit_service_pstd" name="permissions[]"
                                        {{ $user->hasPermission('edit_service_pstd')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="delete_service_pstd" name="permissions[]"
                                        {{ $user->hasPermission('delete_service_pstd')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Leaders Speech</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_leaders_pstd" name="permissions[]"
                                        {{ $user->hasPermission('view_leaders_pstd')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                            </tr>
                        </tbody>
                    </table>
                    <h2 class="text-xl text-center py-4">Community Sectors Permissions <input type="checkbox"
                            value="view_ce" name="permissions[]" {{ $user->hasPermission('view_ce')  ? 'checked' : ''}}>
                    </h2>
                    <table class="table table-light  table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center">Modules</th>
                                <th class="text-center">View</th>
                                <th class="text-center">Add</th>
                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center text-capitalize">Menu</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_menu_ce" name="permissions[]"
                                        {{ $user->hasPermission('view_menu_ce')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="add_menu_ce" name="permissions[]"
                                        {{ $user->hasPermission('add_menu_ce')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="edit_menu_ce" name="permissions[]"
                                        {{ $user->hasPermission('edit_menu_ce')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="delete_menu_ce" name="permissions[]"
                                        {{ $user->hasPermission('delete_menu_ce')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Page</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_page_ce" name="permissions[]"
                                        {{ $user->hasPermission('view_page_ce')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="add_page_ce" name="permissions[]"
                                        {{ $user->hasPermission('add_page_ce')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="edit_page_ce" name="permissions[]"
                                        {{ $user->hasPermission('edit_page_ce')  ? 'checked' : ''}}>

                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="delete_page_ce" name="permissions[]"
                                        {{ $user->hasPermission('delete_page_ce')  ? 'checked' : ''}}>

                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">About Us</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_about_ce" name="permissions[]"
                                        {{ $user->hasPermission('view_about_ce')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    ------
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Services</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_service_ce" name="permissions[]"
                                        {{ $user->hasPermission('view_service_ce')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="add_service_ce" name="permissions[]"
                                        {{ $user->hasPermission('add_service_ce')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="edit_service_ce" name="permissions[]"
                                        {{ $user->hasPermission('edit_service_ce')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" value="delete_service_ce" name="permissions[]"
                                        {{ $user->hasPermission('delete_service_ce')  ? 'checked' : ''}}>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-capitalize">Leaders Speech</td>
                                <td class="text-center">
                                    <input type="checkbox" value="view_leaders_ce" name="permissions[]"
                                        {{ $user->hasPermission('view_leaders_ce')  ? 'checked' : ''}}>
                                </td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                                <td class="text-center">----</td>
                            </tr>
                        </tbody>
                    </table>
                    <button class="btn btn-primary pull-right">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection