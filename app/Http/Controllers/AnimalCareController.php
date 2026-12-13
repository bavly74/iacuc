<?php

namespace App\Http\Controllers;

use App\Faculty;
use App\Http\Requests\StoreAnimalCareApplicationRequest;
use App\Service\AnimalCareService;
use Illuminate\Support\Facades\Log;
use Throwable;

class AnimalCareController extends Controller
{
    /**
     * @var AnimalCareService
     */
    private $animalCareService;

    public function __construct(AnimalCareService $animalCareService)
    {
        $this->animalCareService = $animalCareService;
    }

    public function index()
    {
        $faculties = $this->animalCareService->getFaculties();

        $view = request()->routeIs('animal-care-application.v2')
            ? 'animal-care-form.index-v2'
            : 'animal-care-form.index';

        return view($view, [
            'faculties' => $faculties,
        ]);
    }

    public function getDepartments(Faculty $faculty)
    {
        $departments = $this->animalCareService->getDepartmentsByFaculty($faculty);

        return response()->json($departments, 200);
    }

    public function store(StoreAnimalCareApplicationRequest $request)
    {
        try {
            $this->animalCareService->storeApplication(
                $request->validated(),
                $request->allFiles()
            );

            return redirect()
                ->route('animal-care-application.v2')
                ->with('success', 'Your Animal Care Application has been submitted successfully.');
        } catch (Throwable $e) {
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
