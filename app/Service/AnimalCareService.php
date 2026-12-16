<?php

namespace App\Service;

use App\AnimalCareApplication;
use App\Department;
use App\Faculty;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AnimalCareService
{
    /**
     * Get all faculties for the application form.
     *
     * @return Collection
     */
    public function getFaculties(): Collection
    {
        return Faculty::all();
    }

    /**
     * Get active departments belonging to a faculty.
     *
     * @param Faculty $faculty
     * @return Collection
     */
    public function getDepartmentsByFaculty(Faculty $faculty): Collection
    {
        return Department::where('faculty_id', $faculty->id)
            ->whereNull('deleted_at')
            ->get(['id', 'name_english', 'name_arabic']);
    }

    /**
     * Store a complete Animal Care application and all related records atomically.
     *
     * @param array $data Validated application data
     * @param array<string, UploadedFile|null> $files Uploaded files keyed by input name
     * @return AnimalCareApplication
     *
     * @throws Throwable
     */
    public function storeApplication(array $data, array $files = []): AnimalCareApplication
    {
        $uploaded = $this->storeUploadedFiles($data, $files);

        try {
            return DB::transaction(function () use ($data, $uploaded) {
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
                    'research_attachment' => $uploaded['paths']['research_attachment'],
                    'previous_agreement_attachment' => $uploaded['paths']['previous_agreement_attachment'],
                    'outside_asu_agreement_attachment' => $uploaded['paths']['outside_asu_agreement_attachment'],
                    'agreement_attachment' => $uploaded['paths']['agreement_attachment'],
                    'animal_house_agreement' => $uploaded['paths']['animal_house_agreement'],
                    'renewal_request_attachment' => $uploaded['paths']['renewal_request_attachment'],
                    'conflict_interest_attachment' => $uploaded['paths']['conflict_interest_attachment'],
                    'amount' => $data['amount'],
                ]);

                $this->createSupervisors($application, $data['supervisors']);
                $this->createResearchDetail($application, $data);
                $this->createAnimalInfo($application, $data, $uploaded['paths']['license_attach']);
                $this->createMethodology($application, $data);
                $this->createResearchRisk($application, $data, $uploaded['paths']['fieldwork_permission_attach']);

                return $application;
            });
        } catch (Throwable $e) {
            $this->deleteUploadedFiles($uploaded['all']);
            throw $e;
        }
    }

    /**
     * Persist uploaded files on the public disk.
     *
     * @param array $data
     * @param array<string, UploadedFile|null> $files
     * @return array{paths: array<string, string|null>, all: array<int, string>}
     */
    private function storeUploadedFiles(array $data, array $files): array
    {
        $uploadDir = sprintf('uploads/%s/%s/animal-care', date('Y'), date('m'));
        $storedAll = [];

        $save = function (string $key, bool $condition = true) use ($files, $uploadDir, &$storedAll): ?string {
            if (!$condition || empty($files[$key]) || !($files[$key] instanceof UploadedFile)) {
                return null;
            }

            $path = $files[$key]->store($uploadDir, 'public');
            $storedAll[] = $path;

            return $path;
        };

        $isThesis = ($data['project_type'] ?? null) === 'thesis';

        return [
            'paths' => [
                'research_attachment' => $save('research_attachment'),
                'previous_agreement_attachment' => $save('previous_agreement_attachment'),
                'outside_asu_agreement_attachment' => $save('outside_asu_agreement_attachment'),
                'agreement_attachment' => $save('agreement_attachment', $isThesis),
                'animal_house_agreement' => $save('animal_house_agreement'),
                'renewal_request_attachment' => $save('renewal_request_attachment'),
                'conflict_interest_attachment' => $save('conflict_interest_attachment'),
                'license_attach' => $save('license_attach', (int) $data['is_license_required'] === 1),
                'fieldwork_permission_attach' => $save(
                    'fieldwork_permission_attach',
                    (int) $data['received_required_permission_fieldwork'] === 1
                ),
            ],
            'all' => $storedAll,
        ];
    }

    /**
     * Clean up stored files if saving fails.
     *
     * @param array<int, string> $paths
     * @return void
     */
    private function deleteUploadedFiles(array $paths): void
    {
        foreach ($paths as $path) {
            Storage::disk('public')->delete($path);
        }
    }

    private function createSupervisors(AnimalCareApplication $application, array $supervisors): void
    {
        $records = array_map(function (array $supervisor) {
            return [
                'name' => $supervisor['name'],
                'affiliation' => $supervisor['affiliation'],
                'email' => $supervisor['email'],
            ];
        }, $supervisors);

        $application->supervisors()->createMany($records);
    }

    private function createResearchDetail(AnimalCareApplication $application, array $data): void
    {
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
    }

    private function createAnimalInfo(AnimalCareApplication $application, array $data, ?string $licenseAttachPath): void
    {
        $isFemale = (int) $data['gender'] === 0;
        $isRare = (int) $data['is_rare'] === 1;

        $application->animalInfo()->create([
            'strain' => $data['strain'],
            'age' => $data['age'],
            'gender' => (int) $data['gender'],
            'female_reproductive_status' => $isFemale
                ? array_values($data['female_reproductive_status'] ?? [])
                : null,
            'total_animals_number' => $data['total_animals_number'],
            'animals_number' => $data['animals_number'],
            'parameters_calculation' => $data['parameters_calculation'],
            'software_calculation' => $data['software_calculation'],
            'minimum_calculation' => $data['minimum_calculation'],
            'is_rare' => $isRare ? 1 : 0,
            'species' => $isRare ? ($data['species'] ?? null) : null,
            'is_license_required' => (int) $data['is_license_required'],
            'license_attach' => $licenseAttachPath,
            'source' => $data['source'],
            'experiment_duration' => $data['experiment_duration'],
        ]);
    }

    private function createMethodology(AnimalCareApplication $application, array $data): void
    {
        $performEuthanasia = (int) $data['perform_euthanasia'] === 1;
        $isChemical = $performEuthanasia && ($data['euthanasia_method'] ?? null) === 'chemical_method';
        $isPhysical = $performEuthanasia && ($data['euthanasia_method'] ?? null) === 'physical_method';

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
    }

    private function createResearchRisk(
        AnimalCareApplication $application,
        array $data,
        ?string $fieldworkPermissionPath
    ): void {
        $usesChemicals = (int) $data['hazardous_chemicals_used'] === 1;
        $hasFieldwork = (int) $data['research_involve_fieldwork'] === 1;

        $researchRisk = $application->researchRisk()->create([
            'hazardous_chemicals_used' => $usesChemicals ? 1 : 0,
            'familiar_with_safety_rules' => (int) $data['familiar_with_safety_rules'],
            'how_waste_disposed' => $data['how_waste_disposed'],
            'research_involve_fieldwork' => $hasFieldwork ? 1 : 0,
            'where_fieldwork' => $hasFieldwork ? ($data['where_fieldwork'] ?? null) : null,
            'received_required_permission_fieldwork' => (int) $data['received_required_permission_fieldwork'],
            'fieldwork_permission_attach' => $fieldworkPermissionPath,
        ]);

        if ($usesChemicals && !empty($data['hazardous_chemicals'])) {
            $chemicals = array_map(function (array $chemical) {
                return [
                    'chemical_name' => $chemical['chemical_name'],
                    'chemical_risk' => $chemical['chemical_risk'],
                    'how_to_deal' => $chemical['how_to_deal'],
                ];
            }, $data['hazardous_chemicals']);

            $researchRisk->chemicals()->createMany($chemicals);
        }
    }
}
