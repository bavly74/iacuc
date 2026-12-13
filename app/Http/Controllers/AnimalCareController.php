<?php

namespace App\Http\Controllers;

use App\AnimalCareApplication;
use App\Department;
use App\Faculty;
use App\Http\Requests\StoreAnimalCareApplicationRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AnimalCareController extends Controller
{
    public function index()
    {
        $faculties = Faculty::all();

        $view = request()->routeIs('animal-care-application.v2')
            ? 'animal-care-form.index-v2'
            : 'animal-care-form.index';

        return view($view, [
            'faculties' => $faculties,
        ]);
    }

    public function getDepartments(Faculty $faculty)
    {
        $departments = Department::where('faculty_id', $faculty->id)
            ->whereNull('deleted_at')
            ->get(['id', 'name_english', 'name_arabic']);

        return response()->json($departments, 200);
    }

    public function store(StoreAnimalCareApplicationRequest $request)
    {
        $data = $request->validated();
        $uploadDir = sprintf('uploads/%s/%s/animal-care', date('Y'), date('m'));
        $uploadedPaths = [];

        $storeFile = function ($field) use ($request, $uploadDir, &$uploadedPaths) {
            if (!$request->hasFile($field)) {
                return null;
            }
            $path = $request->file($field)->store($uploadDir, 'public');
            $uploadedPaths[] = $path;
            return $path;
        };

        try {
            $researchAttachmentPath = $storeFile('research_attachment');
            $otherAttachmentPath = $storeFile('other_attachment');
            $licenseAttachPath = (int) $data['is_license_required'] === 1
                ? $storeFile('license_attach')
                : null;
            $fieldworkPermissionPath = (int) $data['received_required_permission_fieldwork'] === 1
                ? $storeFile('fieldwork_permission_attach')
                : null;

            $performEuthanasia = (int) $data['perform_euthanasia'] === 1;
            $isChemical = $performEuthanasia && ($data['euthanasia_method'] ?? null) === 'chemical_method';
            $isPhysical = $performEuthanasia && ($data['euthanasia_method'] ?? null) === 'physical_method';

            DB::transaction(function () use (
                $data,
                $researchAttachmentPath,
                $otherAttachmentPath,
                $licenseAttachPath,
                $fieldworkPermissionPath,
                $performEuthanasia,
                $isChemical,
                $isPhysical
            ) {
                $application = AnimalCareApplication::create([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'affiliation' => $data['affiliation'],
                    'faculty_id' => $data['faculty_id'],
                    'department_id' => $data['department_id'],
                    'university' => $data['university'],
                    'national_id' => $data['national_id'],
                    'email' => $data['email'],
                    'mobile' => $data['mobile'],
                    'research_attachment' => $researchAttachmentPath,
                    'other_attachment' => $otherAttachmentPath,
                    'amount' => $data['amount'],
                ]);

                $supervisors = array_map(function ($supervisor) {
                    return [
                        'name' => $supervisor['name'],
                        'affiliation' => $supervisor['affiliation'],
                        'email' => $supervisor['email'],
                    ];
                }, $data['supervisors']);
                $application->supervisors()->createMany($supervisors);

                $application->researchDetail()->create([
                    'submission_type' => $data['submission_type'],
                    'project_type' => $data['project_type'],
                    'title_en' => $data['title_en'],
                    'title_ar' => $data['title_ar'],
                    'objectives' => $data['objectives'],
                    'experimental_design' => $data['experimental_design'],
                    'scientific_importance' => $data['scientific_importance'],
                    'subject_area' => $data['subject_area'],
                    'is_funded' => $data['is_funded'],
                    'funding_source' => $data['funding_source'] ?? null,
                ]);

                $application->animalInfo()->create([
                    'strain' => $data['strain'],
                    'age' => $data['age'],
                    'gender' => (int) $data['gender'],
                    'female_reproductive_status' => (int) $data['gender'] === 0
                        ? array_values($data['female_reproductive_status'] ?? [])
                        : null,
                    'total_animals_number' => $data['total_animals_number'],
                    'animals_number' => $data['animals_number'],
                    'parameters_calculation' => $data['parameters_calculation'],
                    'software_calculation' => $data['software_calculation'],
                    'minimum_calculation' => $data['minimum_calculation'],
                    'is_rare' => (int) $data['is_rare'],
                    'species' => (int) $data['is_rare'] === 1 ? ($data['species'] ?? null) : null,
                    'is_license_required' => (int) $data['is_license_required'],
                    'license_attach' => $licenseAttachPath,
                    'source' => $data['source'],
                    'experiment_duration' => $data['experiment_duration'],
                ]);

                $application->methodology()->create([
                    'perform_euthanasia' => $performEuthanasia ? 1 : 0,
                    'chemical_method' => $isChemical ? ($data['chemical_method'] ?? null) : null,
                    'other_chemical_method' => $isChemical && ($data['chemical_method'] ?? null) === 'other_method'
                        ? ($data['other_chemical_method'] ?? null)
                        : null,
                    'drug' => $isChemical ? ($data['drug'] ?? null) : null,
                    'dose' => $isChemical ? ($data['dose'] ?? null) : null,
                    'route' => $isChemical ? ($data['route'] ?? null) : null,
                    'physical_method' => $isPhysical ? ($data['physical_method'] ?? null) : null,
                    'physical_method_description' => $isPhysical ? ($data['physical_method_description'] ?? null) : null,
                    'pain_category' => $data['pain_category'],
                    'housing' => $data['housing'],
                    'cage_type' => $data['cage_type'],
                    'bedding' => $data['bedding'],
                    'feeding' => $data['feeding'],
                    'watering' => $data['watering'],
                    'temprature' => $data['temprature'],
                    'other_temprature' => $data['temprature'] === 'other' ? ($data['other_temprature'] ?? null) : null,
                    'humidity' => $data['humidity'],
                    'other_humidity' => $data['humidity'] === 'other' ? ($data['other_humidity'] ?? null) : null,
                    'environment_specification' => $data['environment_specification'] ?? null,
                    'experimental_work_place' => $data['experimental_work_place'],
                    'facilities_available' => (int) $data['facilities_available'],
                    'weekdays_caring_person' => $data['weekdays_caring_person'],
                    'weekdays_holidays_caring_person' => $data['weekdays_holidays_caring_person'],
                    'health_risk' => (int) $data['health_risk'],
                    'method_of_disposal' => $data['method_of_disposal'],
                    'other_method_of_disposal' => $data['method_of_disposal'] === 'other'
                        ? ($data['other_method_of_disposal'] ?? null)
                        : null,
                    'species_name' => $data['species_name'],
                    'species_procedure' => array_values($data['species_procedure']),
                ]);

                $researchRisk = $application->researchRisk()->create([
                    'hazardous_chemicals_used' => (int) $data['hazardous_chemicals_used'],
                    'familiar_with_safety_rules' => (int) $data['familiar_with_safety_rules'],
                    'how_waste_disposed' => $data['how_waste_disposed'],
                    'research_involve_fieldwork' => (int) $data['research_involve_fieldwork'],
                    'where_fieldwork' => (int) $data['research_involve_fieldwork'] === 1
                        ? ($data['where_fieldwork'] ?? null)
                        : null,
                    'received_required_permission_fieldwork' => (int) $data['received_required_permission_fieldwork'],
                    'fieldwork_permission_attach' => $fieldworkPermissionPath,
                ]);

                if ((int) $data['hazardous_chemicals_used'] === 1 && !empty($data['hazardous_chemicals'])) {
                    $chemicals = array_map(function ($chemical) {
                        return [
                            'chemical_name' => $chemical['chemical_name'],
                            'chemical_risk' => $chemical['chemical_risk'],
                            'how_to_deal' => $chemical['how_to_deal'],
                        ];
                    }, $data['hazardous_chemicals']);
                    $researchRisk->chemicals()->createMany($chemicals);
                }
            });

            return redirect()
                ->route('animal-care-application.v2')
                ->with('success', 'Your Animal Care Application has been submitted successfully.');
        } catch (Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            Log::error('Failed to store Animal Care Application', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'An error occurred while saving your application. Please try again.');
        }
    }
}
