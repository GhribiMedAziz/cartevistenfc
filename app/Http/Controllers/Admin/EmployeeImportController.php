<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportEmployeesRequest;
use App\Services\EmployeeCsvImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class EmployeeImportController extends Controller
{
    public function __construct(
        private readonly EmployeeCsvImportService $importService,
    ) {}

    public function showForm(): View
    {
        return view('admin.employees.import');
    }

    public function import(ImportEmployeesRequest $request): RedirectResponse
    {
        $report = $this->importService->import(
            $request->user()->company,
            $request->file('csv_file'),
            $request->boolean('create_accounts')
        );

        return back()->with('import_report', $report);
    }

    public function downloadTemplate(): Response
    {
        $csv = $this->importService->generateTemplateCsv();

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="modele-import-employes.csv"',
        ]);
    }
}
