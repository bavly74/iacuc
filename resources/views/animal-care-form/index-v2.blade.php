@extends('layouts.master')
@section('title' , 'Animal Care')
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="{{ asset('/css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/iacuc-modern.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@29.1.1/dist/css/intlTelInput.css">
@endsection

@section('content')
<div class="container iacuc-shell" dir="ltr" lang="en">
<header class="iacuc-hero"><small>AIN SHAMS UNIVERSITY / IACUC</small><h1>Animal Care Application</h1><p>Research protocol submission &amp; ethical review</p></header>
    
    @if(session('success'))
    <div class="col-lg-8 mx-auto">
        <div class="alert alert-secondary">
            {{ session('success') }}
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="col-lg-8 mx-auto">
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    </div>
    @endif
    @if($errors->any())
    <div class="col-lg-8 mx-auto">
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif
    <div class="form-container mx-auto">
       
        <form id="multiStepForm" style="direction:ltr" method="POST" action="{{ route('animal-care-application.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="iacuc-layout">
<aside class="iacuc-sidebar" aria-label="Application steps"><div class="iacuc-progress"><small id="iacuc-progress-label">Step 1 of 11</small><progress id="iacuc-progress" value="1" max="11"></progress></div>
<!-- Step Indicators -->
            <div class="steps-container d-flex justify-content-center align-items-center mb-4" style="direction:ltr;">
                <div class="step-item active step">
                    <div class="step-circle">1</div>
                    <div class="step-label">Applicants Details</div>
                </div>
                <div class="step-line"></div>
                <div class="step-item step">
                    <div class="step-circle">2</div>
                    <div class="step-label">Co-researchers/ Supervisors</div>
                </div>
                <div class="step-line"></div>
                <div class="step-item step">
                    <div class="step-circle">3</div>
                    <div class="step-label">Research / Proposal details</div>
                </div>
                <div class="step-line"></div>
                <div class="step-item step">
                    <div class="step-circle">4</div>
                    <div class="step-label">Information on the Animal Used</div>
                </div>
                <div class="step-line"></div>
                <div class="step-item step">
                    <div class="step-circle">5</div>
                    <div class="step-label">Methodology</div>
                </div>

                <div class="step-line"></div>
                <div class="step-item step">
                    <div class="step-circle">6</div>
                    <div class="step-label">Pain Category</div>
                </div>

                <div class="step-line"></div>
                <div class="step-item step">
                    <div class="step-circle">7</div>
                    <div class="step-label">Animal Housing Requirements</div>
                </div>

                <div class="step-line"></div>
                <div class="step-item step">
                    <div class="step-circle">8</div>
                    <div class="step-label">Procedures</div>
                </div>

                <div class="step-line"></div>
                <div class="step-item step">
                    <div class="step-circle">9</div>
                    <div class="step-label">Research Risks</div>
                </div>

                <div class="step-line"></div>
                <div class="step-item step">
                    <div class="step-circle">10</div>
                    <div class="step-label">Attachments</div>
                </div>

                <div class="step-line"></div>
                <div class="step-item step">
                    <div class="step-circle">11</div>
                    <div class="step-label">Review &amp; Payment</div>
                </div>
            </div>

</aside><main class="iacuc-panel" aria-label="Application details">
            <div class="form-step active"  data-step="0">
                <h2 class="mb-3">Applicants Details</h2>
                <i class="mb-3">1. Principal Researcher/ Principal Investigator (PI), or supervisor in case of student research</i>
                <div class="row mt-3">
                    <div class="form-group col-6 mb-3">
                        <label>First Name *</label>
                        <input type="text" name="first_name" value="{{old('first_name')}}" class="form-control" data-required="true">
                        @error('first_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group col-6 mb-3">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" value="{{old('last_name')}}" class="form-control" data-required="true">
                        @error('last_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="form-group col-12 mb-3">
                        <label>Affiliation *</label>
                        <input type="text" name="affiliation" value="{{old('affiliation')}}" class="form-control" data-required="true">
                        @error('affiliation')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="form-group col-6 mb-3">
                        <label>Faculty *</label>
                        <select data-required="true" name="faculty_id" id="faculty" data-departments-url="{{ parse_url(url('/get-departments'), PHP_URL_PATH) }}" class="form-control" >
                            <option value="">Choose Faculty</option>
                            @foreach($faculties as $faculty) 
                                <option value="{{$faculty->id}}">{{$faculty->name_english}}</option>
                            @endforeach 
                        </select>
                        @error('faculty_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group col-6 mb-3">
                        <label>Department *</label>
                        <select data-required="true" name="department_id" id="department" class="form-control" >
                            
                            
                        </select>
                        @error('department_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-6 mb-3">
                        <label>University *</label>
                        <input data-required="true" value="{{old('university')}}" type="text" class="form-control" name="university" >
                        @error('university')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group col-6 mb-3">
                        <label>Passport Number/National ID *</label>
                        <input data-required="true" value="{{old('national_id')}}" type="text" class="form-control" name="national_id" >
                        @error('national_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
                <div class="row" >
                    <div class="form-group col-6 mb-3">
                        <label>Institutional Email *</label>
                        <input data-required="true" type="email" value="{{old('email')}}" class="form-control" name="email" >
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                    </div>

                    <div class="form-group col-6 mb-3">
                        <label>Phone number *</label>
                        <input data-required="true" type="text" value="{{old('mobile')}}" class="form-control" name="mobile" >
                            @error('mobile')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                    </div>

                </div>





                <button type="button" class="btn btn-primary next-step">Next</button>
            </div>

            <div class="form-step"  data-step="1">
                <h2 class="mb-3">Co-researchers/ Supervisors</h2>
                <div id="supervisors-container">

                    @foreach(old('supervisors', [['name'=>'','affiliation'=>'','email'=>'']]) as $index => $supervisor)

                        <div class="row supervisor-item align-items-end mt-2">

                            <div class="form-group col-md-4 mb-3">
                                <label>Name *</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="supervisors[{{ $index }}][name]"
                                    value="{{ $supervisor['name'] ?? '' }}"
                                    data-required="true">

                                @error("supervisors.$index.name")
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <label>Affiliation *</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="supervisors[{{ $index }}][affiliation]"
                                    value="{{ $supervisor['affiliation'] ?? '' }}"
                                    data-required="true">

                                @error("supervisors.$index.affiliation")
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-3 mb-3">
                                <label>Email *</label>
                                <input
                                    type="email"
                                    class="form-control"
                                    name="supervisors[{{ $index }}][email]"
                                    value="{{ $supervisor['email'] ?? '' }}"
                                    data-required="true">

                                @error("supervisors.$index.email")
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-1 mb-3">
                                @if($index > 0)
                                    <button type="button" class="btn btn-danger remove-supervisor">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="row mt-2">
                    <div class="col-2">
                        <button type="button" id="add-supervisor" class="btn btn-success">
                            <i class="fas fa-plus"></i> Add Supervisor
                        </button>
                    </div>
                    <div class="col-1">
                        <button type="button" class="btn btn-primary next-step">Next</button>
                    </div>

                    <div class="col-1">
                        <button type="button" class="btn btn-secondary prev-step">Previous</button>
                    </div>
                

                </div>

            </div>

            <div class="form-step"  data-step="2">
                <h2 class="mb-3">Research / Proposal details</h2>
                <div class="row">
                    <div class="form-group col-6 mb-3">
                        <label>Type of Submission *</label>
                        <select class="form-control" data-required="true" name="submission_type">
                            <option value="new_protocol">New protocol</option>
                            <option value="renewal">Renewal</option>
                            <option value="amendment">Amendment</option>
                        </select>
                        @error('submission_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group col-6 mb-3">
                        <label for="project_type">Type of the project *</label>
                        <select id="project_type" data-required="true" class="form-control" name="project_type">
                            <option value="thesis" {{ old('project_type', 'thesis') === 'thesis' ? 'selected' : '' }}>Thesis</option>
                            <option value="research" {{ old('project_type') === 'research' ? 'selected' : '' }}>Research</option>
                        </select>
                        @error('project_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-6 mb-3">
                        <label>Thesis/ Research title (in English) *</label>
                        <input type="text" name="title_en" data-required="true" class="form-control">
                        @error('title_en')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="form-group col-6 mb-3">
                        <label>Thesis/ Research title (in Arabic) *</label>
                        <input type="text" name="title_ar" data-required="true" class="form-control">
                        @error('title_ar')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Aim and Objective of Research (briefly) *</label>
                        <textarea name="objectives" class="form-control" data-required="true"></textarea>
                        @error('objectives')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Experimental Design *</label>
                        <input type="text" class="form-control" name="experimental_design" data-required="true" >
                        @error('experimental_design')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <h2>Scientific importance & validity:</h2>
                        <label>Why the study cannot be carried out with non-animal alternatives? *</label>
                        <textarea name="scientific_importance" class="form-control" data-required="true"></textarea>
                        @error('scientific_importance')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Subject Area *</label>
                        <select 
                        name="subject_area"
                        data-required="true"
                        class="form-control"
                        >
                        <option value="">Choose Subject Area</option>
                        <option value="Behavior">Behavior</option>
                        <option value="Biochemistry">Biochemistry</option>
                        <option value="Cell Biology">Cell Biology</option>
                        <option value="Neurobiology">Neurobiology</option>
                        <option value="Ecology">Ecology</option>
                        <option value="Genetics">Genetics</option>
                        <option value="Molecular biology">Molecular biology</option>
                        <option value="Cancer Biology">Cancer Biology</option>
                        <option value="Drug Discovery">Drug Discovery</option>
                        <option value="Immunology">Immunology</option>
                        <option value="Parasitology">Parasitology</option>
                        <option value="Microbial Infection">Microbial Infection</option>
                        <option value="Biomaterials">Biomaterials</option>
                        <option value="Physiology">Physiology</option>
                        <option value="Others">Others</option>
                        </select>

                        @error('subject_area')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label class="d-block">Is the protocol currently funded? *</label>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="is_funded"
                                id="funded_yes"
                                value="1"
                                data-required="true">
                            <label class="form-check-label" for="funded_yes">
                                Yes
                            </label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="is_funded"
                                id="funded_no"
                                value="2"
                                data-required="true">
                            <label class="form-check-label" for="funded_no">
                                No
                            </label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="is_funded"
                                id="funded_pending"
                                value="3"
                                data-required="true">
                            <label class="form-check-label" for="funded_pending">
                                Pending
                            </label>
                        </div>

                        @error('is_funded')
                            <span class="text-danger d-block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Funding Source</label>
                        <input type="text" name="funding_source" class="form-control" >
                        @error('funding_source')
                            <span class="text-danger">{{ $message }}</span>

                        @enderror
                    </div>
                </div>

                <button type="button" class="btn btn-primary next-step">Next</button>
                <button type="button" class="btn btn-secondary prev-step">Previous</button>

            
            </div>

            <div class="form-step"  data-step="3">
                <h2 class="mb-3">Information on the Animal Used</h2>
                <div class="row">
                    <div class="form-group col-6 mb-3">
                        <label>Species/ strain *</label>
                        <input type="text" name="strain" class="form-control" data-required="true">
                        @error('strain')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group col-6 mb-3">
                        <label>Age or Weight *</label>
                        <input type="number" step="any" name="age" class="form-control" data-required="true">
                        @error('age')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-6 mb-3">
                        <label>Gender *</label>
                        <select data-required="true" id="gender" name="gender" class="form-control">
                            <option value="1">Male</option>
                            <option value="0">Female</option>
                        </select>
                        @error('gender')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group col-6 mb-3 d-none" id="female_reproductive_status">
                        <label class="d-block">Please check its reproductive status *</label>
                        <div class="form-check">
                            <input class="form-check-input"
                                type="checkbox"
                                name="female_reproductive_status[]"
                                id="mature_female"
                                value="Mature female"
                                {{ is_array(old('female_reproductive_status')) && in_array('Mature female', old('female_reproductive_status')) ? 'checked' : '' }}>
                            <label class="form-check-label" for="mature_female">
                                Mature female
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                type="checkbox"
                                name="female_reproductive_status[]"
                                id="immature_female"
                                value="Immature female"
                                {{ is_array(old('female_reproductive_status')) && in_array('Immature female', old('female_reproductive_status')) ? 'checked' : '' }}>
                            <label class="form-check-label" for="immature_female">
                                Immature female
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                type="checkbox"
                                name="female_reproductive_status[]"
                                id="pregnant_female"
                                value="Pregnant female"
                                {{ is_array(old('female_reproductive_status')) && in_array('Pregnant female', old('female_reproductive_status')) ? 'checked' : '' }}>
                            <label class="form-check-label" for="pregnant_female">
                                Pregnant female
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                type="checkbox"
                                name="female_reproductive_status[]"
                                id="lactating_female"
                                value="Lactating female"
                                {{ is_array(old('female_reproductive_status')) && in_array('Lactating female', old('female_reproductive_status')) ? 'checked' : '' }}>
                            <label class="form-check-label" for="lactating_female">
                                Lactating female
                            </label>
                        </div>

                        @error('reproductive_status')
                            <span class="text-danger d-block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-6 mb-3">
                        <label>Total number of animals *</label>
                        <input type="number" name="total_animals_number" class="form-control" data-required="true">
                        @error('total_animals_number')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group col-6 mb-3">
                        <label>Number of animals / group *</label>
                        <input type="number" name="animals_number" class="form-control" data-required="true">
                        @error('animals_number')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <i>Sample Size Calculation: </i>

                <div class="row">
                    <div class="form-group col-4 mb-3">
                        <label>Parameters Used For Calculation *</label>
                        <input type="text" name="parameters_calculation" data-required="true" class="form-control">
                        @error('parameters_calculation')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group col-4 mb-3">
                            <label>Software Used For Calculation *</label>
                            <input type="text" name="software_calculation" data-required="true" class="form-control">
                            @error('software_calculation')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                    </div>
                    <div class="form-group col-4 mb-3">
                        <label>Minimum required For Sample Size *</label>
                            <input type="text" name="minimum_calculation" data-required="true" class="form-control">
                            @error('minimum_calculation')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Is the current research using rare or endangered animals? *</label>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="is_rare"
                                id="rare_yes"
                                value="1">
                            <label class="form-check-label" for="rare_yes">Yes</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="is_rare"
                                id="rare_no"
                                value="0">
                            <label class="form-check-label" for="rare_no">No</label>
                        </div>

                        @error('is_rare')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group d-none col-md-12 mb-3" id="rare_details">
                        <label>specify the animal species and how the researcher collects this animal species *</label>
                        <textarea class="form-control" name="species" id="rare_details_input"></textarea>
                        @error('species')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Is a permit/license required for  the use of animals mentioned above?  *</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="is_license_required"
                                id="is_license_required_yes"
                                value="1">
                            <label class="form-check-label" for="is_license_required_yes">Yes</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="is_license_required"
                                id="is_license_required_no"
                                value="0">
                            <label class="form-check-label" for="is_license_required_no">No</label>
                        </div>
                        @error('is_license_required')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group d-none col-md-12 mb-3" id="license_attachment">
                        <label>please attach a copy of the permission or explain the nature of the permission received. *</label>
                        <input type="file" class="form-control" name="license_attach" id="license_attachment_input" accept=".pdf,.jpg,.jpeg,.png" >
                        @error('license_attach')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>The source of the experimental animals *</label>
                        <input type="text" name="source" class="form-control" data-required="true">
                        @error('source')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group col-12 mb-3">
                        <label>The approximate duration of the experiment *</label>
                        <input type="text" name="experiment_duration" class="form-control" data-required="true">
                        @error('experiment_duration')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <button type="button" class="btn btn-primary next-step">Next</button>
                <button type="button" class="btn btn-secondary prev-step">Previous</button>

            </div>

            <div class="form-step"  data-step="4">
                <h2 class="mb-3">Methodology</h2>
                <h5 class="fw-bold text-danger mb-3">A. Methods of Euthanasia</h5>
                
                <div class="row">
                    <div class="form-group col-6 mb-3">
                        <label>Will you be performing euthanasia? * </label><br>
                        <input type="radio" value="1" name="perform_euthanasia" id="perform_euthanasia_yes">
                        <label class="form-check-label" for="perform_euthanasia_yes">
                                Yes
                        </label>
                        <input type="radio" value="0" name="perform_euthanasia" id="perform_euthanasia_no">
                        <label class="form-check-label" for="perform_euthanasia_no">
                                No
                        </label>

                        @error('perform_euthanasia')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group d-none col-6 mb-3" id="euthanasia_procedures">
                            <label>euthanasia procedures *</label>
                            <select name="euthanasia_method" id="euthanasia_method" class="form-control">
                                <option value="">Choose Method ...</option>
                                <option value="chemical_method">Chemical Method</option>
                                <option value="physical_method">Physical Method</option>
                            </select>
                    </div>
                </div>

                <div id="chemical_procedures" class="d-none">
                    <div class="row">
                        <div class="form-group col-12 mb-3">
                            <label>Chemical Methods *</label>
                            <select name="chemical_method" id="chemical_method" class="form-control">
                                <option value="anesthetic_overdose">Anesthetic Overdose</option>
                                <option value="decapitation_under_anesthesia">Decapitation Under Anesthesia</option>
                                <option value="cervical_dislocation_under_anesthesia">Cervical Dislocation Under Anesthesia</option>
                                <option value="exsanguination_perfusion_under_anesthesia">Exsanguination Perfusion Under Anesthesia</option>
                                <option value="other_method">Other Method</option>
                            </select>
                            
                            @error('chemical_method')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row d-none" id="other_chemical_method">
                        <div class="form-group col-12 mb-3">
                            <label>Other Chemical Mehod *</label>
                            <input type="text" name="other_chemical_method" class="form-control">
                            
                            @error('other_chemical_method')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>


                    <div class="row">
                        <div class="form-group col-4 mb-3">
                            <label>Drug *</label>
                            <input type="text" name="drug" class="form-control">
                            @error('drug')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-4 mb-3">
                            <label>Dose (mg/kg) / For gas use (%) *</label>
                            <input type="text" name="dose" class="form-control">
                            @error('dose')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-4 mb-3">
                            <label>Route *</label>
                            <input type="text" name="route" class="form-control">
                            @error('route')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                </div>

                <div class="d-none" id="physical_procedures">
                    <div class="row">
                        <div class="form-group col-12 mb-3">
                            <label>Phisycal Methods *</label>
                            <select name="physical_method" id="physical_method" class="form-control">
                                <option value="decapitation">Decapitation</option>
                                <option value="cervical_dislocation">Cervical Dislocation</option>
                            </select>
                            @error('physical_method')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-12 mb-3">
                            <label>Phisycal Method description *</label>
                            <textarea name="physical_method_description" class="form-control"></textarea>
                            @error('physical_method_description')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-primary next-step">Next</button>
                <button type="button" class="btn btn-secondary prev-step">Previous</button>
                
            </div>

            <div class="form-step" data-step="5">
                
                <div class="pain-category-section">
                    <h5 class="fw-bold text-danger mb-3">B. Pain Category</h5>
                
                    <div class="border rounded">
                        @foreach(config('iacuc.pain_categories') as $key => $cat)
                            <div class="d-flex align-items-start p-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div class="form-check me-3 mt-1">
                                    <input
                                        class="form-check-input pain-category-radio"
                                        type="radio"
                                        name="pain_category"
                                        id="pain_category_{{ $key }}"
                                        value="{{ $key }}"
                                        {{ old('pain_category', $application->pain_category ?? '') == $key ? 'checked' : '' }}
                                    >
                                </div>
                                <label for="pain_category_{{ $key }}" class="flex-grow-1" style="cursor:pointer;">
                                    <strong>{{ $cat['title'] }}</strong><br>
                                    <span class="text-muted">Examples:</span> {{ $cat['examples'] }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                
                    @error('pain_category')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div><br>

                <button type="button" class="btn btn-primary next-step">Next</button>
                <button type="button" class="btn btn-secondary prev-step">Previous</button>

            </div>

            <div class="form-step" data-step="6">
                <h5 class="fw-bold text-danger mb-3">C. Animal Housing Requirements</h5>

                <i>Micro- environment</i>
                <div class="row">
                    <div class="form-group col-4 mb-3">
                        <label>Housing *</label>
                        <select name="housing" class="form-control" data-required="true">
                            <option value="group">Group</option>
                            <option value="individual">Individual</option>
                        </select>
                        @error('housing')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-4 mb-3">
                        <label>Cage Type *</label>
                        <select name="cage_type" class="form-control" data-required="true">
                            <option value="standard">Standard</option>
                            <option value="non_standard">Non Standard</option>
                        </select>
                        @error('cage_type')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-4 mb-3">
                        <label>Bedding *</label>
                        <select name="bedding" class="form-control" data-required="true">
                            <option value="normal">Normal</option>
                            <option value="special">Special</option>
                        </select>
                        @error('bedding')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-4 mb-3">
                        <label>Feeding *</label>
                        <select name="feeding" class="form-control" data-required="true">
                            <option value="normal">Normal</option>
                            <option value="special_diet">Special Diet</option>
                        </select>
                        @error('feeding')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-4 mb-3">
                        <label>Watering *</label>
                        <select name="watering" class="form-control" data-required="true">
                            <option value="normal">Normal</option>
                            <option value="supplemented">Supplemented</option>
                        </select>
                        @error('watering')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <i>Macro- environment</i>
                <div class="row">
                    <div class="form-group col-4 mb-3">
                        <label>Temprature *</label>
                        <select name="temprature" id="temprature" class="form-control" data-required="true">
                            <option value="ambient">ambient</option>
                            <option value="other">Other</option>
                        </select>
                        @error('temprature')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-4 mb-3">
                        <label>Humidity *</label>
                        <select name="humidity" id="humidity" class="form-control" data-required="true">
                            <option value="ambient">ambient</option>
                            <option value="other">Other</option>
                        </select>
                        @error('humidity')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row d-none" id="other_temprature">
                    <div class="form-group col-12 mb-3">
                        <label>Other Temprature *</label>
                        <textarea name="other_temprature" class="form-control"></textarea>
                        @error('other_temprature')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row d-none" id="other_humidity">
                    <div class="form-group col-12 mb-3">
                        <label>Other Humidity *</label>
                        <textarea name="other_humidity" class="form-control"></textarea>
                        @error('other_humidity')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Please mention in detail any specification regarding micro- and macro-environment</label>
                        <textarea name="environment_specification" class="form-control" ></textarea>
                        @error('environment_specification')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Where will you conduct the experimental work? *</label>
                        <input type="text" name="experimental_work_place" class="form-control" data-required="true">
                        @error('experimental_work_place')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Are the facilities and housing conditions available at the animal house adequate to conduct this study and to provide optimum welfare to animals? * </label><br>
                        <input type="radio" name="facilities_available" class="form-check-label" value="1" id="facilities_available_yes">
                        <label for="facilities_available_yes">Yes</label>

                        <input type="radio" name="facilities_available" class="form-check-label" value="0" id="facilities_available_no">
                        <label for="facilities_available_no">No</label>
                        @error('facilities_available')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-6 mb-3">
                        <label>Who will be responsible for the care of animals during the weekdays? *</label>
                        <input type="text" name="weekdays_caring_person" class="form-control" data-required="true" >
                        @error('weekdays_caring_person')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-6 mb-3">
                        <label>Who will be responsible for the care of animals during the weekends and holidays? *</label>
                        <input type="text" name="weekdays_holidays_caring_person" class="form-control" data-required="true" >
                        @error('weekdays_holidays_caring_person')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Does this experiment pose any health risk to staff or other animals? *</label>
                        <input type="radio" name="health_risk" class="form-check-label" value="1" id="health_risk_yes">
                        <label for="health_risk_yes">Yes</label>
                        <input type="radio" name="health_risk" class="form-check-label" value="0" id="health_risk_no">
                        <label for="health_risk_no">No</label>
                        @error('health_risk')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3" >
                        <label>What is the method of disposal of sacrificed animals and biological wastes (solid waste; tissues and blood, etc.…) after research? *</label><br>
                        <input type="radio" name="method_of_disposal" class="form-check-label" value="incinerator_of_faculty_of_medicine" id="incinerator_of_faculty_of_medicine">
                        <label for="incinerator_of_faculty_of_medicine">Incinerator of faculty of medicine</label>

                        <input type="radio" name="method_of_disposal" class="form-check-label" value="other" id="incinerator_of_faculty_of_medicine_other">
                        <label for="incinerator_of_faculty_of_medicine_other">Other</label>
                        @error('method_of_disposal')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                
                <div class="row d-none" id="other_method_of_disposal">
                        <div class="form-group col-12 mb-3">
                            <label>Other Incinerator *</label>
                            <textarea name="other_method_of_disposal" class="form-control"></textarea>
                            @error('other_method_of_disposal')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                </div>
                
                <button type="button" class="btn btn-primary next-step">Next</button>
                <button type="button" class="btn btn-secondary prev-step">Previous</button>
                

            </div>

            <div class="form-step" data-step="7">
                <h5 class="fw-bold text-danger mb-3">D. Procedures to be done on live vertebrate animals</h5>
                <i>Please list the species to be used and check <b>all procedures</b> to be conducted on each species.</i>
                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Provide Species Name *:</label>
                        <input type="text" name="species_name" data-required="true" class="form-control">
                        @error('species_name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row" id="procedures">
                    <table class="w-full border-collapse border border-gray-800 text-sm">
                        <thead>
                            <tr class="bg-black text-white">
                                <th colspan="2" class="border border-gray-800 px-2 py-1 text-left">PROCEDURE</th>
                                <th class="border border-gray-800 px-2 py-1 w-10 text-center">
                                    <input type="checkbox" class="w-4 h-4" disabled>
                                </th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach (config('iacuc.procedures') as $num => $label)
                                <tr class="align-top">
                                    <td class="border border-gray-800 px-2 py-1 w-8 text-center">{{ $num }}</td>
                                    <td class="border border-gray-800 px-2 py-1">{{ $label }}</td>
                                    <td class="border border-gray-800 px-2 py-1 text-center">
                                        <input
                                            type="checkbox"
                                            name="species_procedure[]"
                                            value="{{ $num }}"
                                            id="procedure_{{ $num }}"
                                            {{ in_array($num, old('procedures', $selectedProcedures ?? [])) ? 'checked' : '' }}
                                            class="w-4 h-4 border-2 border-blue-700 rounded-sm accent-blue-700"
                                        >
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        @error('species_procedure')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </table>
                </div>

                <div class="row">
                    <div class="col-1">
                        <button type="button" class="btn btn-primary next-step">Next</button>
                    </div>
                    <div class="col-1">
                        <button type="button" class="btn btn-secondary prev-step">Previous</button>
                    </div>
                </div>

            </div>

            <div class="form-step" data-step="8">
                <h2 class="mb-3">Research Risks</h2>
                <h5 class="fw-bold text-danger mb-3">A- Hazardous Chemicals</h5>
                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Are hazardous chemicals used / produced in the project?  e.g., Toxic by inhalation, irritant, corrosive, flammable, explosive, … etc. *</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="hazardous_chemicals_used"
                                id="hazardous_chemicals_used_yes"
                                value="1"
                                data-required="true">
                            <label class="form-check-label" for="hazardous_chemicals_used_yes">
                                Yes
                            </label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="hazardous_chemicals_used"
                                id="hazardous_chemicals_used_no"
                                value="0"
                                data-required="true">
                            <label class="form-check-label" for="hazardous_chemicals_used_no">
                                No
                            </label>
                        </div>
                    </div>

                    @error('hazardous_chemicals_used')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                </div>
                <div class="d-none" id="chemical-container">
                    <h2>
                        Please list the hazardous chemicals used in the project
                    </h2>

                    <div class="row chemical-item align-items-end">

                        <div class="form-group col-md-3 mb-3">
                            <label>Name *</label>
                            <input type="text"
                                name="hazardous_chemicals[0][chemical_name]"
                                class="form-control"
                                data-required="true">
                        </div>

                        <div class="form-group col-md-3 mb-3">
                            <label>Risk *</label>
                            <input type="text"
                                name="hazardous_chemicals[0][chemical_risk]"
                                class="form-control"
                                data-required="true">
                        </div>

                        <div class="form-group col-md-5 mb-3">
                            <label>How to deal with it*</label>
                            <textarea name="hazardous_chemicals[0][how_to_deal]"
                                    class="form-control"
                                    data-required="true"></textarea>
                        </div>

                     

                    </div>
                    <button type="button" id="add-chemical" class="btn btn-warning mt-3 mb-3">
                        <i class="fas fa-plus"></i> Add hazardous chemical
                    </button>
                </div>

                <div class="row">
                    <div class="form-group col-12 mb-3">
                        <label>Are you familiar with the safety rules used in the research Laboratories? *</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="familiar_with_safety_rules"
                                id="familiar_with_safety_rules_yes"
                                value="1"
                                data-required="true">
                            <label class="form-check-label" for="familiar_with_safety_rules_yes">
                                Yes
                            </label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="familiar_with_safety_rules"
                                id="familiar_with_safety_rules_no"
                                value="0"
                                data-required="true">
                            <label class="form-check-label" for="familiar_with_safety_rules_no">
                                No
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row" >
                    <div class="form-groub col-12 mb-3">
                        <label>How will the waste of the experiment be disposed of? Describe in the space below</label>
                        <textarea name="how_waste_disposed" class="form-control" data-required="true"></textarea>
                        @error('how_waste_disposed')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <h5 class="fw-bold text-danger mb-3">B- Fieldwork</h5>
                <div class="row">
                    <div class="form-group mb-3">
                        <label>Will your research involve fieldwork? *</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="research_involve_fieldwork"
                                id="research_involve_fieldwork_yes"
                                value="1"
                                data-required="true">
                            <label class="form-check-label" for="research_involve_fieldwork_yes">
                                Yes
                            </label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="research_involve_fieldwork"
                                id="research_involve_fieldwork_no"
                                value="0"
                                data-required="true">
                            <label class="form-check-label" for="research_involve_fieldwork_no">
                                No
                            </label>
                        </div>
                    </div>

                </div>

                <div class="row d-none" id="where_fieldwork" >
                    <div class="form-group col-12 mb-3" >
                        <label>please specify where? *</label>
                        <input type="text" name="where_fieldwork" class="form-control" >
                        @error('where_fieldwork')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group mb-3">
                        <label>Have you received the required permission for fieldwork and data acquisition? *</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="received_required_permission_fieldwork"
                                id="received_required_permission_fieldwork_yes"
                                value="1"
                                data-required="true">
                            <label class="form-check-label" for="received_required_permission_fieldwork_yes">
                                Yes
                            </label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                type="radio"
                                name="received_required_permission_fieldwork"
                                id="received_required_permission_fieldwork_no"
                                value="0"
                                data-required="true">
                            <label class="form-check-label" for="received_required_permission_fieldwork_no">
                                No
                            </label>
                        </div>
                    </div>

                </div>

                <div class="row d-none" id="fieldwork_permission_attach" >
                    <div class="form-group col-12 mb-3" >
                        <label>please attach a copy of the permission or explain the nature of the permission received *</label>
                        <input type="file" name="fieldwork_permission_attach" class="form-control" >
                        @error('fieldwork_permission_attach')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="button" class="btn btn-primary next-step">Next: Attachments</button>

                <button type="button" class="btn btn-secondary prev-step">Previous</button>

            </div>

            <div class="form-step" data-step="9">
                @php
                    $selectedProjectType = old('project_type', 'thesis') === 'research' ? 'research' : 'thesis';
                    $thesisAttachmentsHeading = "Required Documents for Application — Master's and PhD Theses";
                    $researchAttachmentsHeading = 'Required Documents for Application — Independent Research Proposals (Research articles)';
                @endphp
                <h2 class="mb-3">Attachments</h2>
                <p>Upload supporting documents for your application. Documents already uploaded in earlier sections will be retained.</p>

                <div
                    id="iacuc-attachments-type-notice"
                    class="iacuc-review-notice iacuc-attachments-notice mb-3"
                    dir="ltr"
                    data-thesis-title="{{ $thesisAttachmentsHeading }}"
                    data-research-title="{{ $researchAttachmentsHeading }}"
                >
                    {{ $selectedProjectType === 'research' ? $researchAttachmentsHeading : $thesisAttachmentsHeading }}
                </div>

                <div class="iacuc-upload-grid">
                    @foreach(config('iacuc.attachments', []) as $fieldName => $attachment)
                        @php
                            $thesisMeta = $attachment['thesis'];
                            $researchMeta = $attachment['research'];
                            $activeMeta = $selectedProjectType === 'research' ? $researchMeta : $thesisMeta;
                            $isVisible = !empty($activeMeta['visible']);
                            $isRequired = $isVisible && !empty($activeMeta['required']);
                            $activeTitle = $activeMeta['title'] ?? '';
                            $activeDescription = $activeMeta['description'] ?? ($activeMeta['label'] ?? '');
                        @endphp
                        <div
                            class="form-group iacuc-upload-card{{ $isVisible ? '' : ' d-none' }}"
                            data-attachment-card="{{ $fieldName }}"
                            data-thesis-visible="{{ !empty($thesisMeta['visible']) ? '1' : '0' }}"
                            data-research-visible="{{ !empty($researchMeta['visible']) ? '1' : '0' }}"
                            data-thesis-required="{{ !empty($thesisMeta['required']) ? '1' : '0' }}"
                            data-research-required="{{ !empty($researchMeta['required']) ? '1' : '0' }}"
                            data-thesis-title="{{ $thesisMeta['title'] ?? '' }}"
                            data-research-title="{{ $researchMeta['title'] ?? '' }}"
                            data-thesis-description="{{ $thesisMeta['description'] ?? ($thesisMeta['label'] ?? '') }}"
                            data-research-description="{{ $researchMeta['description'] ?? ($researchMeta['label'] ?? '') }}"
                            data-thesis-label="{{ $thesisMeta['label'] }}"
                            data-research-label="{{ $researchMeta['label'] }}"
                            data-file-hint="{{ $attachment['file_hint'] }}"
                        >
                            <label for="iacuc_file_{{ $fieldName }}" class="iacuc-attachment-label" dir="ltr">
                                <strong class="iacuc-attachment-label-title">{{ $activeTitle ? $activeTitle . ':' : '' }}</strong> <span class="iacuc-attachment-label-text">{{ $activeDescription }}</span><span class="iacuc-attachment-required-mark text-danger">{{ $isRequired ? ' *' : '' }}</span>
                            </label>
                            <input
                                type="file"
                                class="form-control iacuc-upload"
                                id="iacuc_file_{{ $fieldName }}"
                                name="{{ $fieldName }}"
                                accept="{{ $attachment['accept'] }}"
                                @if($isRequired) data-required="true" @endif
                            >
                            <small class="iacuc-attachment-hint">{{ $isRequired ? 'Required' : 'Optional' }} — {{ $attachment['file_hint'] }}</small>
                            <div class="iacuc-file-list" aria-live="polite"></div>
                            @error($fieldName)
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-secondary prev-step">Previous</button>
                <button type="button" class="btn btn-primary next-step">Next: Review &amp; Payment</button>
            </div>

            <div class="form-step" data-step="10">
                <h2 tabindex="-1" class="mb-3">Review &amp; Payment</h2>
                <p>Please verify your information before submitting. Select <strong>Edit section</strong> to update any part of your application.</p>

                <div id="iacuc-review-sections"></div>

                <section class="iacuc-payment-card" aria-labelledby="iacuc-payment-title">
                    <h5 id="iacuc-payment-title">Choose Payment Fee *</h5>
                    <div class="iacuc-payment-options" role="radiogroup" aria-labelledby="iacuc-payment-title">
                        @php $amountMatched = false; @endphp
                        @foreach(config('iacuc.payment_options') as $key => $option)
                            @php
                                $isChecked = !$amountMatched && old('amount') !== null && (float) old('amount') === (float) $option['amount'];
                                if ($isChecked) {
                                    $amountMatched = true;
                                }
                            @endphp
                            <label class="iacuc-payment-option" for="payment_option_{{ $key }}">
                                <span class="iacuc-payment-option-main">
                                    <input
                                        type="radio"
                                        name="amount"
                                        id="payment_option_{{ $key }}"
                                        value="{{ $option['amount'] }}"
                                        data-label="{{ $option['label'] }}"
                                        data-price-label="{{ $option['price_label'] }}"
                                        {{ $isChecked ? 'checked' : '' }}
                                    >
                                    <span>{{ $option['label'] }}</span>
                                </span>
                                <span class="iacuc-payment-price">{{ $option['price_label'] }}</span>
                            </label>
                        @endforeach
                    </div>

                    @error('amount')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <div class="iacuc-payment-row">
                        <span>Selected category</span>
                        <strong id="iacuc-selected-category" dir="rtl">Please choose a fee category above</strong>
                    </div>
                    <div class="iacuc-payment-row">
                        <span>Application fee</span>
                        <strong id="iacuc-selected-fee" dir="rtl">Not selected</strong>
                    </div>
                </section>

                <div class="iacuc-declaration">
                    <label for="iacuc-confirm">
                        <input type="checkbox" id="iacuc-confirm" data-required="true">
                        I confirm that the information provided is accurate and complete.
                    </label>
                </div>

                <button type="button" class="btn btn-secondary prev-step">Previous</button>
                <button type="submit" class="btn btn-success" disabled>Submit &amp; Proceed to Payment</button>
            </div>

</main></div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script type="text/javascript" src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
<script src="{{asset('js/animal-care.js')}}"></script>
<script src="{{ asset('js/iacuc-modern.js') }}"></script>
<script src="{{ asset('js/iacuc-review.js') }}"></script>
@endsection
