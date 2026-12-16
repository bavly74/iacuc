<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnimalCareApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $isChemicalEuthanasia = (string) $this->input('perform_euthanasia') === '1'
            && $this->input('euthanasia_method') === 'chemical_method';

        $isPhysicalEuthanasia = (string) $this->input('perform_euthanasia') === '1'
            && $this->input('euthanasia_method') === 'physical_method';

        $isOtherChemicalMethod = $isChemicalEuthanasia
            && $this->input('chemical_method') === 'other_method';

        $isHazardousChemicalsUsed = (string) $this->input('hazardous_chemicals_used') === '1';
        $isThesis = $this->input('project_type') === 'thesis';

        $allowedPainCategories = array_keys(config('iacuc.pain_categories', []));
        $allowedProcedures = array_keys(config('iacuc.procedures', []));
        $allowedAmounts = array_values(array_unique(array_column(config('iacuc.payment_options', []), 'amount')));

        return [
            // Step 1: Applicant Details
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'affiliation' => ['required', 'string', 'max:255'],
            'faculty_id' => ['required', 'integer', 'exists:faculties,id'],
            'department_id' => [
                'required',
                'integer',
                Rule::exists('departments', 'id')->where(function ($query) {
                    $query->where('faculty_id', $this->input('faculty_id'))
                        ->whereNull('deleted_at');
                }),
            ],
            'university' => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:animal_care_applications,email'],
            'mobile' => ['required', 'string', 'max:255'],

            // Step 2: Co-researchers / Supervisors
            'supervisors' => ['required', 'array', 'min:1'],
            'supervisors.*.name' => ['required', 'string', 'max:255'],
            'supervisors.*.affiliation' => ['required', 'string', 'max:255'],
            'supervisors.*.email' => [
                'required',
                'email',
                'max:255',
                'distinct',
                'unique:animal_care_application_supervisors,email',
            ],

            // Step 3: Research / Proposal Details
            'submission_type' => ['required', Rule::in(['new_protocol', 'renewal', 'amendment'])],
            'project_type' => ['required', Rule::in(['thesis', 'research'])],
            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['required', 'string', 'max:255'],
            'objectives' => ['required', 'string'],
            'experimental_design' => ['required', 'string', 'max:255'],
            'scientific_importance' => ['required', 'string'],
            'subject_area' => ['required', 'string', 'max:255'],
            'is_funded' => ['required', Rule::in(['1', '2', '3', 1, 2, 3])],
            'funding_source' => ['nullable', 'string', 'max:255'],

            // Step 4: Information on the Animal Used
            'strain' => ['required', 'string', 'max:255'],
            'age' => ['required', 'numeric', 'min:0'],
            'gender' => ['required', Rule::in(['0', '1', 0, 1])],
            'female_reproductive_status' => ['required_if:gender,0', 'nullable', 'array'],
            'female_reproductive_status.*' => [
                Rule::in(['Mature female', 'Immature female', 'Pregnant female', 'Lactating female']),
            ],
            'total_animals_number' => ['required', 'integer', 'min:1'],
            'animals_number' => ['required', 'integer', 'min:1'],
            'parameters_calculation' => ['required', 'string', 'max:255'],
            'software_calculation' => ['required', 'string', 'max:255'],
            'minimum_calculation' => ['required', 'string', 'max:255'],
            'is_rare' => ['required', Rule::in(['0', '1', 0, 1])],
            'species' => ['required_if:is_rare,1', 'nullable', 'string'],
            'is_license_required' => ['required', Rule::in(['0', '1', 0, 1])],
            'license_attach' => [
                'required_if:is_license_required,1',
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240',
            ],
            'source' => ['required', 'string', 'max:255'],
            'experiment_duration' => ['required', 'string', 'max:255'],

            // Step 5: Methodology - Euthanasia
            'perform_euthanasia' => ['required', Rule::in(['0', '1', 0, 1])],
            'euthanasia_method' => [
                'required_if:perform_euthanasia,1',
                'nullable',
                Rule::in(['chemical_method', 'physical_method']),
            ],
            'chemical_method' => [
                Rule::requiredIf($isChemicalEuthanasia),
                'nullable',
                Rule::in([
                    'anesthetic_overdose',
                    'decapitation_under_anesthesia',
                    'cervical_dislocation_under_anesthesia',
                    'exsanguination_perfusion_under_anesthesia',
                    'other_method',
                ]),
            ],
            'other_chemical_method' => [
                Rule::requiredIf($isOtherChemicalMethod),
                'nullable',
                'string',
                'max:255',
            ],
            'drug' => [Rule::requiredIf($isChemicalEuthanasia), 'nullable', 'string', 'max:255'],
            'dose' => [Rule::requiredIf($isChemicalEuthanasia), 'nullable', 'string', 'max:255'],
            'route' => [Rule::requiredIf($isChemicalEuthanasia), 'nullable', 'string', 'max:255'],
            'physical_method' => [
                Rule::requiredIf($isPhysicalEuthanasia),
                'nullable',
                Rule::in(['decapitation', 'cervical_dislocation']),
            ],
            'physical_method_description' => [
                Rule::requiredIf($isPhysicalEuthanasia),
                'nullable',
                'string',
            ],

            // Step 6: Pain Category
            'pain_category' => ['required', Rule::in($allowedPainCategories)],

            // Step 7: Animal Housing Requirements
            'housing' => ['required', Rule::in(['group', 'individual'])],
            'cage_type' => ['required', Rule::in(['standard', 'non_standard'])],
            'bedding' => ['required', Rule::in(['normal', 'special'])],
            'feeding' => ['required', Rule::in(['normal', 'special_diet'])],
            'watering' => ['required', Rule::in(['normal', 'supplemented'])],
            'temprature' => ['required', Rule::in(['ambient', 'other'])],
            'other_temprature' => ['required_if:temprature,other', 'nullable', 'string', 'max:255'],
            'humidity' => ['required', Rule::in(['ambient', 'other'])],
            'other_humidity' => ['required_if:humidity,other', 'nullable', 'string', 'max:255'],
            'environment_specification' => ['nullable', 'string'],
            'experimental_work_place' => ['required', 'string', 'max:255'],
            'facilities_available' => ['required', Rule::in(['0', '1', 0, 1])],
            'weekdays_caring_person' => ['required', 'string', 'max:255'],
            'weekdays_holidays_caring_person' => ['required', 'string', 'max:255'],
            'health_risk' => ['required', Rule::in(['0', '1', 0, 1])],
            'method_of_disposal' => ['required', Rule::in(['incinerator_of_faculty_of_medicine', 'other'])],
            'other_method_of_disposal' => ['required_if:method_of_disposal,other', 'nullable', 'string'],

            // Step 8: Procedures
            'species_name' => ['required', 'string', 'max:255'],
            'species_procedure' => ['required', 'array', 'min:1'],
            'species_procedure.*' => ['integer', Rule::in($allowedProcedures)],

            // Step 9: Research Risks
            'hazardous_chemicals_used' => ['required', Rule::in(['0', '1', 0, 1])],
            'hazardous_chemicals' => [Rule::requiredIf($isHazardousChemicalsUsed), 'nullable', 'array'],
            'hazardous_chemicals.*.chemical_name' => [
                Rule::requiredIf($isHazardousChemicalsUsed),
                'nullable',
                'string',
                'max:255',
            ],
            'hazardous_chemicals.*.chemical_risk' => [
                Rule::requiredIf($isHazardousChemicalsUsed),
                'nullable',
                'string',
                'max:255',
            ],
            'hazardous_chemicals.*.how_to_deal' => [
                Rule::requiredIf($isHazardousChemicalsUsed),
                'nullable',
                'string',
            ],
            'familiar_with_safety_rules' => ['required', Rule::in(['0', '1', 0, 1])],
            'how_waste_disposed' => ['required', 'string'],
            'research_involve_fieldwork' => ['required', Rule::in(['0', '1', 0, 1])],
            'where_fieldwork' => ['required_if:research_involve_fieldwork,1', 'nullable', 'string', 'max:255'],
            'received_required_permission_fieldwork' => ['required', Rule::in(['0', '1', 0, 1])],
            'fieldwork_permission_attach' => [
                'required_if:received_required_permission_fieldwork,1',
                'nullable',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'max:10240',
            ],

            // Step 10: Attachments
            'research_attachment' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'previous_agreement_attachment' => [
                Rule::requiredIf($isThesis),
                'nullable',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'max:10240',
            ],
            'outside_asu_agreement_attachment' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'max:10240',
            ],
            'agreement_attachment' => [
                Rule::requiredIf($isThesis),
                'nullable',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'max:10240',
            ],
            'animal_house_agreement' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'max:10240',
            ],
            'conflict_interest_attachment' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'max:10240',
            ],
            'renewal_request_attachment' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'max:10240',
            ],

            // Step 11: Payment Amount
            'amount' => ['required', 'numeric', Rule::in($allowedAmounts)],
        ];
    }

    /**
     * Custom attribute names for clearer validation errors.
     *
     * @return array
     */
    public function attributes()
    {
        $isResearch = $this->input('project_type') === 'research';

        return [
            'faculty_id' => 'faculty',
            'department_id' => 'department',
            'national_id' => 'passport number / national ID',
            'mobile' => 'phone number',
            'supervisors.*.name' => 'supervisor name',
            'supervisors.*.affiliation' => 'supervisor affiliation',
            'supervisors.*.email' => 'supervisor email',
            'title_en' => 'research title (English)',
            'title_ar' => 'research title (Arabic)',
            'temprature' => 'temperature',
            'other_temprature' => 'other temperature',
            'species_procedure' => 'procedures',
            'hazardous_chemicals.*.chemical_name' => 'chemical name',
            'hazardous_chemicals.*.chemical_risk' => 'chemical risk',
            'hazardous_chemicals.*.how_to_deal' => 'how to deal with chemical',
            'research_attachment' => $isResearch ? 'research copy attachment' : 'signed protocol attachment',
            'previous_agreement_attachment' => 'previous ethics committee approvals attachment',
            'outside_asu_agreement_attachment' => 'external administrative approval attachment',
            'agreement_attachment' => 'department postgraduate council approval letter',
            'animal_house_agreement' => 'animal house / department head approval attachment',
            'conflict_interest_attachment' => $isResearch ? 'research participation consent form' : 'conflict of interest form',
            'renewal_request_attachment' => 'renewal request attachment',
            'amount' => 'payment fee',
        ];
    }
}
