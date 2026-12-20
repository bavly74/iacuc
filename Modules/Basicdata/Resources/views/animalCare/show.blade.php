@extends('basicdata::layouts.master')
@section('title', 'Animal Care Request #' . $application->id)
@section('css')
<style>
    .iacuc-detail-panel {
        border: 1px solid #d9e3e8;
        border-radius: 6px;
        margin-bottom: 20px;
        background: #fff;
    }
    .iacuc-detail-panel .panel-heading {
        background: #004e66;
        color: #fff;
        padding: 12px 16px;
        font-weight: 700;
        font-size: 15px;
        border-radius: 5px 5px 0 0;
    }
    .iacuc-detail-panel .panel-body {
        padding: 16px;
    }
    .iacuc-detail-table th {
        width: 28%;
        background: #f7fafc;
        color: #243746;
        font-weight: 600;
    }
    .iacuc-detail-table td {
        word-break: break-word;
    }
    .iacuc-action-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        margin-top: 12px;
    }
    .iacuc-action-bar form {
        display: inline-block;
        margin: 0;
    }
    .iacuc-status-badge {
        font-size: 13px;
        padding: 6px 12px;
        display: inline-block;
    }
    .iacuc-comment-box {
        background: #fcf8e3;
        border: 1px solid #faebcc;
        border-radius: 4px;
        padding: 12px 14px;
        margin-top: 12px;
        color: #66512c;
    }
</style>
@endsection
@section('content')
@php
    $research = $application->researchDetail;
    $animal = $application->animalInfo;
    $methodology = $application->methodology;
    $risk = $application->researchRisk;
    $painCategories = config('iacuc.pain_categories', []);
    $proceduresMap = config('iacuc.procedures', []);
    $fundedLabels = [1 => 'Yes', 2 => 'No', 3 => 'Pending'];
    $statusClasses = [
        'pending' => 'label-default',
        'approved' => 'label-success',
        'disapproved' => 'label-danger',
        'minor_changes' => 'label-warning',
        'deferred' => 'label-info',
    ];
    $currentStatus = $application->status ?? 'pending';
    $currentBadgeClass = $statusClasses[$currentStatus] ?? 'label-default';
@endphp
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Animal Care Request #{{ $application->id }}</h1>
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
                        <a href="{{ route('animal-care.index') }}">
                            <span>Animal Care</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Details #{{ $application->id }}</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <a href="{{ route('animal-care.index') }}" class="btn btn-primary btn-sm" style="color: #fff;">
                        <i class="fa fa-arrow-left"></i> Back to All Requests
                    </a>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <div class="container-fluid container-fullw bg-white">
        <!-- 1. Applicant Details -->
        <div class="panel iacuc-detail-panel">
            <div class="panel-heading">1. Applicant Details</div>
            <div class="panel-body">
                <table class="table table-bordered iacuc-detail-table">
                    <tbody>
                        <tr>
                            <th>Full Name</th>
                            <td>{{ $application->first_name }} {{ $application->last_name }}</td>
                        </tr>
                        <tr>
                            <th>Affiliation</th>
                            <td>{{ $application->affiliation }}</td>
                        </tr>
                        <tr>
                            <th>Faculty</th>
                            <td>{{ $application->faculty->name_english ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Department</th>
                            <td>{{ $application->department->name_english ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>University</th>
                            <td>{{ $application->university }}</td>
                        </tr>
                        <tr>
                            <th>Passport / National ID</th>
                            <td>{{ $application->national_id }}</td>
                        </tr>
                        <tr>
                            <th>Institutional Email</th>
                            <td>{{ $application->email }}</td>
                        </tr>
                        <tr>
                            <th>Phone Number</th>
                            <td>{{ $application->mobile }}</td>
                        </tr>
                        <tr>
                            <th>Submitted At</th>
                            <td>{{ $application->created_at ? $application->created_at->format('Y-m-d H:i') : 'N/A' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2. Co-researchers / Supervisors -->
        <div class="panel iacuc-detail-panel">
            <div class="panel-heading">2. Co-researchers / Supervisors</div>
            <div class="panel-body">
                @if($application->supervisors->isNotEmpty())
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Affiliation</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($application->supervisors as $index => $supervisor)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $supervisor->name }}</td>
                            <td>{{ $supervisor->affiliation }}</td>
                            <td>{{ $supervisor->email }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-muted">No supervisors recorded.</p>
                @endif
            </div>
        </div>

        <!-- 3. Research / Proposal Details -->
        <div class="panel iacuc-detail-panel">
            <div class="panel-heading">3. Research / Proposal Details</div>
            <div class="panel-body">
                @if($research)
                <table class="table table-bordered iacuc-detail-table">
                    <tbody>
                        <tr>
                            <th>Submission Type</th>
                            <td>{{ ucwords(str_replace('_', ' ', $research->submission_type)) }}</td>
                        </tr>
                        <tr>
                            <th>Project Type</th>
                            <td>{{ ucwords(str_replace('_', ' ', $research->project_type)) }}</td>
                        </tr>
                        <tr>
                            <th>Title (English)</th>
                            <td>{{ $research->title_en }}</td>
                        </tr>
                        <tr>
                            <th>Title (Arabic)</th>
                            <td dir="rtl">{{ $research->title_ar }}</td>
                        </tr>
                        <tr>
                            <th>Aim &amp; Objectives</th>
                            <td>{!! nl2br(e($research->objectives)) !!}</td>
                        </tr>
                        <tr>
                            <th>Experimental Design</th>
                            <td>{{ $research->experimental_design }}</td>
                        </tr>
                        <tr>
                            <th>Why Non-Animal Alternatives Cannot Be Used</th>
                            <td>{!! nl2br(e($research->scientific_importance)) !!}</td>
                        </tr>
                        <tr>
                            <th>Subject Area</th>
                            <td>{{ str_replace('_', ' ', $research->subject_area) }}</td>
                        </tr>
                        <tr>
                            <th>Currently Funded</th>
                            <td>{{ $fundedLabels[$research->is_funded] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Funding Source</th>
                            <td>{{ $research->funding_source ?: 'N/A' }}</td>
                        </tr>
                    </tbody>
                </table>
                @else
                <p class="text-muted">No research details recorded.</p>
                @endif
            </div>
        </div>

        <!-- 4. Information on the Animal Used -->
        <div class="panel iacuc-detail-panel">
            <div class="panel-heading">4. Information on the Animal Used</div>
            <div class="panel-body">
                @if($animal)
                <table class="table table-bordered iacuc-detail-table">
                    <tbody>
                        <tr>
                            <th>Species / Strain</th>
                            <td>{{ $animal->strain }}</td>
                        </tr>
                        <tr>
                            <th>Age or Weight</th>
                            <td>{{ $animal->age }}</td>
                        </tr>
                        <tr>
                            <th>Gender</th>
                            <td>{{ (int) $animal->gender === 1 ? 'Male' : 'Female' }}</td>
                        </tr>
                        @if((int) $animal->gender === 0)
                        <tr>
                            <th>Female Reproductive Status</th>
                            <td>
                                @if(is_array($animal->female_reproductive_status) && count($animal->female_reproductive_status))
                                    {{ implode(', ', $animal->female_reproductive_status) }}
                                @else
                                    {{ $animal->female_reproductive_status ?: 'N/A' }}
                                @endif
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <th>Total Number of Animals</th>
                            <td>{{ $animal->total_animals_number }}</td>
                        </tr>
                        <tr>
                            <th>Number of Animals / Groups</th>
                            <td>{{ $animal->animals_number }}</td>
                        </tr>
                        <tr>
                            <th>Parameters Used for Calculation</th>
                            <td>{{ $animal->parameters_calculation }}</td>
                        </tr>
                        <tr>
                            <th>Software Used for Calculation</th>
                            <td>{{ $animal->software_calculation }}</td>
                        </tr>
                        <tr>
                            <th>Minimum Required for Calculation</th>
                            <td>{{ $animal->minimum_calculation }}</td>
                        </tr>
                        <tr>
                            <th>Using Rare or Endangered Animals?</th>
                            <td>{{ (int) $animal->is_rare === 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        @if((int) $animal->is_rare === 1)
                        <tr>
                            <th>Rare Species Details</th>
                            <td>{!! nl2br(e($animal->species)) !!}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Permit / License Required?</th>
                            <td>{{ (int) $animal->is_license_required === 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        @if($animal->license_attach)
                        <tr>
                            <th>License Attachment</th>
                            <td>
                                <a href="{{ asset('storage/' . $animal->license_attach) }}" target="_blank" class="btn btn-primary btn-xs">
                                    <i class="fa fa-download"></i> View / Download File
                                </a>
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <th>Source of Experimental Animals</th>
                            <td>{{ $animal->source }}</td>
                        </tr>
                        <tr>
                            <th>Approximate Duration of Experiment</th>
                            <td>{{ $animal->experiment_duration }}</td>
                        </tr>
                    </tbody>
                </table>
                @else
                <p class="text-muted">No animal information recorded.</p>
                @endif
            </div>
        </div>

        <!-- 5. Methodology, Pain Category, Housing & Procedures -->
        <div class="panel iacuc-detail-panel">
            <div class="panel-heading">5. Methodology, Pain Category, Housing &amp; Procedures</div>
            <div class="panel-body">
                @if($methodology)
                <table class="table table-bordered iacuc-detail-table">
                    <tbody>
                        <tr>
                            <th>Performing Euthanasia?</th>
                            <td>{{ (int) $methodology->perform_euthanasia === 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        @if($methodology->chemical_method)
                        <tr>
                            <th>Chemical Method</th>
                            <td>{{ ucwords(str_replace('_', ' ', $methodology->chemical_method)) }}</td>
                        </tr>
                        @if($methodology->other_chemical_method)
                        <tr>
                            <th>Other Chemical Method</th>
                            <td>{{ $methodology->other_chemical_method }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Drug / Dose / Route</th>
                            <td>Drug: {{ $methodology->drug ?? 'N/A' }} | Dose: {{ $methodology->dose ?? 'N/A' }} | Route: {{ $methodology->route ?? 'N/A' }}</td>
                        </tr>
                        @endif
                        @if($methodology->physical_method)
                        <tr>
                            <th>Physical Method</th>
                            <td>{{ ucwords(str_replace('_', ' ', $methodology->physical_method)) }}</td>
                        </tr>
                        <tr>
                            <th>Physical Method Description</th>
                            <td>{!! nl2br(e($methodology->physical_method_description)) !!}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Pain Category</th>
                            <td>
                                @if($methodology->pain_category && isset($painCategories[$methodology->pain_category]))
                                    <strong>{{ $painCategories[$methodology->pain_category]['title'] }}</strong>
                                @else
                                    {{ $methodology->pain_category ?? 'N/A' }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Micro-environment</th>
                            <td>
                                Housing: {{ ucwords(str_replace('_', ' ', $methodology->housing ?? 'N/A')) }} |
                                Cage: {{ ucwords(str_replace('_', ' ', $methodology->cage_type ?? 'N/A')) }} |
                                Bedding: {{ ucwords(str_replace('_', ' ', $methodology->bedding ?? 'N/A')) }} |
                                Feeding: {{ ucwords(str_replace('_', ' ', $methodology->feeding ?? 'N/A')) }} |
                                Watering: {{ ucwords(str_replace('_', ' ', $methodology->watering ?? 'N/A')) }}
                            </td>
                        </tr>
                        <tr>
                            <th>Temperature</th>
                            <td>
                                {{ ucfirst($methodology->temprature ?? 'N/A') }}
                                @if($methodology->other_temprature)
                                    — {{ $methodology->other_temprature }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Humidity</th>
                            <td>
                                {{ ucfirst($methodology->humidity ?? 'N/A') }}
                                @if($methodology->other_humidity)
                                    — {{ $methodology->other_humidity }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Environment Specification</th>
                            <td>{!! $methodology->environment_specification ? nl2br(e($methodology->environment_specification)) : 'N/A' !!}</td>
                        </tr>
                        <tr>
                            <th>Experimental Work Place</th>
                            <td>{{ $methodology->experimental_work_place ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Adequate Facilities Available?</th>
                            <td>{{ (int) $methodology->facilities_available === 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th>Weekdays Caring Person</th>
                            <td>{{ $methodology->weekdays_caring_person ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Weekends &amp; Holidays Caring Person</th>
                            <td>{{ $methodology->weekdays_holidays_caring_person ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Health Risk to Staff / Animals?</th>
                            <td>{{ (int) $methodology->health_risk === 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th>Method of Disposal</th>
                            <td>
                                {{ ucwords(str_replace('_', ' ', $methodology->method_of_disposal ?? 'N/A')) }}
                                @if($methodology->other_method_of_disposal)
                                    — {{ $methodology->other_method_of_disposal }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Species Name (Procedures)</th>
                            <td>{{ $methodology->species_name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Selected Live Animal Procedures</th>
                            <td>
                                @if(is_array($methodology->species_procedure) && count($methodology->species_procedure))
                                    <ul style="list-style: disc; padding-left: 20px; margin: 0;">
                                        @foreach($methodology->species_procedure as $procNum)
                                            <li>{{ $procNum }}. {{ $proceduresMap[$procNum] ?? 'Procedure #' . $procNum }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
                @else
                <p class="text-muted">No methodology details recorded.</p>
                @endif
            </div>
        </div>

        <!-- 6. Research Risks -->
        <div class="panel iacuc-detail-panel">
            <div class="panel-heading">6. Research Risks &amp; Fieldwork</div>
            <div class="panel-body">
                @if($risk)
                <table class="table table-bordered iacuc-detail-table">
                    <tbody>
                        <tr>
                            <th>Hazardous Chemicals Used?</th>
                            <td>{{ (int) $risk->hazardous_chemicals_used === 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th>Familiar with Safety Rules?</th>
                            <td>{{ (int) $risk->familiar_with_safety_rules === 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th>Waste Disposal Description</th>
                            <td>{!! nl2br(e($risk->how_waste_disposed)) !!}</td>
                        </tr>
                        <tr>
                            <th>Involves Fieldwork?</th>
                            <td>{{ (int) $risk->research_involve_fieldwork === 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        @if((int) $risk->research_involve_fieldwork === 1)
                        <tr>
                            <th>Fieldwork Location</th>
                            <td>{{ $risk->where_fieldwork ?? 'N/A' }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Received Fieldwork Permission?</th>
                            <td>{{ (int) $risk->received_required_permission_fieldwork === 1 ? 'Yes' : 'No' }}</td>
                        </tr>
                        @if($risk->fieldwork_permission_attach)
                        <tr>
                            <th>Fieldwork Permission Attachment</th>
                            <td>
                                <a href="{{ asset('storage/' . $risk->fieldwork_permission_attach) }}" target="_blank" class="btn btn-primary btn-xs">
                                    <i class="fa fa-download"></i> View / Download File
                                </a>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>

                @if($risk->chemicals->isNotEmpty())
                <h5 style="font-weight: 700; margin-top: 15px;">Hazardous Chemicals List</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Chemical Name</th>
                            <th>Risk</th>
                            <th>How to Deal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($risk->chemicals as $index => $chemical)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $chemical->chemical_name }}</td>
                            <td>{{ $chemical->chemical_risk }}</td>
                            <td>{!! nl2br(e($chemical->how_to_deal)) !!}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
                @else
                <p class="text-muted">No research risks recorded.</p>
                @endif
            </div>
        </div>

        <!-- 7. Attachments & Payment -->
        <div class="panel iacuc-detail-panel">
            <div class="panel-heading">7. Attachments &amp; Payment</div>
            <div class="panel-body">
                @php
                    $attachmentProjectType = optional($application->researchDetail)->project_type === 'research' ? 'research' : 'thesis';
                @endphp
                <table class="table table-bordered iacuc-detail-table">
                    <tbody>
                        @foreach(config('iacuc.attachments', []) as $fieldName => $attachment)
                            @php
                                $meta = $attachment[$attachmentProjectType] ?? $attachment['thesis'];
                                $filePath = $application->{$fieldName} ?? null;
                            @endphp
                            @if(!empty($meta['visible']) || $filePath)
                                @php
                                    $displayMeta = !empty($meta['label']) ? $meta : ($attachment['thesis'] ?? []);
                                    $displayTitle = $displayMeta['title'] ?? '';
                                    $displayDescription = $displayMeta['description'] ?? ($displayMeta['label'] ?? $fieldName);
                                @endphp
                                <tr>
                                    <th>
                                        @if($displayTitle)
                                            <strong>{{ $displayTitle }}</strong>
                                            @if($displayDescription)
                                                <div style="font-weight: 400; font-size: 12px; color: #526475; margin-top: 4px;">{{ $displayDescription }}</div>
                                            @endif
                                        @else
                                            {{ $displayDescription }}
                                        @endif
                                    </th>
                                    <td>
                                        @if($filePath)
                                            <a href="{{ asset('storage/' . $filePath) }}" target="_blank" class="btn btn-primary btn-xs">
                                                <i class="fa fa-download"></i> View / Download Document
                                            </a>
                                        @else
                                            None uploaded
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                        <tr>
                            <th>Selected Fee Amount</th>
                            <td><strong>{{ number_format((float) $application->amount, 2) }} EGP</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 8. Actions -->
        <div class="panel iacuc-detail-panel">
            <div class="panel-heading">8. Actions</div>
            <div class="panel-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 18px; list-style: disc;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <strong>Current Status:</strong>
                    <span class="label {{ $currentBadgeClass }} iacuc-status-badge" style="margin-left: 8px;">
                        {{ ucwords(str_replace('_', ' ', $currentStatus)) }}
                    </span>
                </div>

                @if($application->comments)
                    <div class="iacuc-comment-box">
                        <strong>Reviewer Comment:</strong>
                        <div style="margin-top: 6px;">{!! nl2br(e($application->comments)) !!}</div>
                    </div>
                @endif

                <div class="iacuc-action-bar">
                    <form action="{{ route('animal-care.updateStatus', ['id' => $application->id]) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to approve this application?');">
                        @csrf
                        <input type="hidden" name="status" value="approved">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-check"></i> Approve
                        </button>
                    </form>

                    <form action="{{ route('animal-care.updateStatus', ['id' => $application->id]) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to disapprove this application?');">
                        @csrf
                        <input type="hidden" name="status" value="disapproved">
                        <button type="submit" class="btn btn-danger">
                            <i class="fa fa-times"></i> Disapprove
                        </button>
                    </form>

                    <button type="button" class="btn btn-warning js-comment-action"
                        data-status="minor_changes"
                        data-title="Minor Changes — Add Comment"
                        data-submit-label="Submit Minor Changes"
                        data-submit-class="btn-warning">
                        <i class="fa fa-edit"></i> Minor Changes
                    </button>

                    <button type="button" class="btn btn-info js-comment-action"
                        data-status="deferred"
                        data-title="Deferred — Add Comment"
                        data-submit-label="Submit Deferred"
                        data-submit-class="btn-info">
                        <i class="fa fa-clock-o"></i> Deferred
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Comment Modal for Minor Changes / Deferred -->
<div class="modal fade" id="reviewCommentModal" tabindex="-1" role="dialog" aria-labelledby="reviewCommentModalTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('animal-care.updateStatus', ['id' => $application->id]) }}" method="POST" id="reviewCommentForm">
                @csrf
                <input type="hidden" name="status" id="modal-review-status" value="{{ old('status') }}">

                <div class="modal-header" style="background: #004e66; color: #fff;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.85;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="reviewCommentModalTitle">Add Comment</h4>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label for="modal-review-comments">Comment *</label>
                        <textarea
                            name="comments"
                            id="modal-review-comments"
                            rows="5"
                            class="form-control"
                            required
                            placeholder="Write your comment for the applicant..."
                        >{{ old('comments') }}</textarea>
                        @error('comments')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="modal-review-submit">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    jQuery(function ($) {
        var $modal = $('#reviewCommentModal');
        var $statusInput = $('#modal-review-status');
        var $commentsInput = $('#modal-review-comments');
        var $title = $('#reviewCommentModalTitle');
        var $submitBtn = $('#modal-review-submit');
        var existingStatus = @json($currentStatus);
        var existingComment = @json($application->comments ?? '');

        function openCommentModal(status, titleText, submitLabel, submitClass, prefillComment) {
            $statusInput.val(status);
            $title.text(titleText);
            $submitBtn
                .text(submitLabel)
                .removeClass('btn-primary btn-warning btn-info')
                .addClass(submitClass);

            if (prefillComment !== null) {
                $commentsInput.val(prefillComment);
            }

            $modal.modal('show');
            setTimeout(function () {
                $commentsInput.focus();
            }, 300);
        }

        $('.js-comment-action').on('click', function () {
            var $btn = $(this);
            var status = $btn.data('status');
            var prefill = (status === existingStatus) ? existingComment : '';

            openCommentModal(
                status,
                $btn.data('title'),
                $btn.data('submit-label'),
                $btn.data('submit-class'),
                prefill
            );
        });

        @if($errors->has('comments') && in_array(old('status'), ['minor_changes', 'deferred']))
            var oldStatus = @json(old('status'));
            var isMinor = oldStatus === 'minor_changes';
            openCommentModal(
                oldStatus,
                isMinor ? 'Minor Changes — Add Comment' : 'Deferred — Add Comment',
                isMinor ? 'Submit Minor Changes' : 'Submit Deferred',
                isMinor ? 'btn-warning' : 'btn-info',
                null
            );
        @endif
    });
</script>
@endsection
