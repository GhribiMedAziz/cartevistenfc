<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBrandingRequest;
use App\Services\ColorContrastService;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandingController extends Controller
{
    public function __construct(
        private readonly ColorContrastService $contrastService,
        private readonly ImageUploadService $imageUploadService,
    ) {}

    public function edit(Request $request): View
    {
        $company = $request->user()->company;
        $audit = $this->contrastService->auditCompanyPalette($company);

        return view('admin.branding.edit', compact('company', 'audit'));
    }

    public function update(UpdateBrandingRequest $request): RedirectResponse
    {
        $company = $request->user()->company;
        $data = $request->validated();

        $logoPath = $company->logo_path;
        if ($request->hasFile('logo')) {
            $logoPath = $this->imageUploadService->upload(
                $request->file('logo'),
                'logos',
                512,
                $company->logo_path
            );
        }

        $company->update([
            'name' => $data['name'],
            'logo_path' => $logoPath,
            'primary_color' => strtoupper($data['primary_color']),
            'accent_color' => strtoupper($data['accent_color']),
            'dark_color' => strtoupper($data['dark_color']),
            'light_color' => strtoupper($data['light_color']),
            'website' => $data['website'] ?? null,
            'address' => $data['address'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'social_links' => array_filter([
                'linkedin' => $data['linkedin'] ?? null,
                'facebook' => $data['facebook'] ?? null,
                'instagram' => $data['instagram'] ?? null,
            ]),
        ]);

        return back()->with('status', 'Identité visuelle et coordonnées mises à jour.');
    }
}
