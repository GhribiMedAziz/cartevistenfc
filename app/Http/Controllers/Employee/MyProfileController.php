<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\Employee\UpdateMyProfileRequest;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyProfileController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService,
    ) {}

    public function edit(Request $request): View
    {
        $profile = $request->user()->profile()->with('company')->firstOrFail();

        return view('employee.profile', compact('profile'));
    }

    public function update(UpdateMyProfileRequest $request): RedirectResponse
    {
        $profile = $request->user()->profile()->firstOrFail();
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $this->imageUploadService->upload(
                $request->file('photo'),
                'photos',
                600,
                $profile->photo_path
            );
        }

        $profile->update([
            'phone' => $data['phone'] ?? null,
            'mobile' => $data['mobile'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'email' => $data['email'] ?? null,
            'photo_path' => $data['photo_path'] ?? $profile->photo_path,
            'bio' => $data['bio'] ?? null,
            'linkedin' => $data['linkedin'] ?? null,
            'facebook' => $data['facebook'] ?? null,
            'instagram' => $data['instagram'] ?? null,
            'website' => $data['website'] ?? null,
            'language' => $data['language'],
        ]);

        return back()->with('status', 'Votre carte digitale a été mise à jour.');
    }
}
