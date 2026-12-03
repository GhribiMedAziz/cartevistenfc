<?php

namespace App\Services;

use App\Models\Profile;
use Illuminate\Support\Facades\Storage;

class VCardService
{
    /**
     * Génère le contenu d'un fichier vCard 3.0 conforme pour iOS et Android.
     */
    public function generate(Profile $profile): string
    {
        $profile->loadMissing('company');
        $company = $profile->company;

        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            'PRODID:-//CarteVisiteNFC//SaaS//FR',
            'N:'.$this->escape($profile->last_name).';'.$this->escape($profile->first_name).';;;',
            'FN:'.$this->escape($profile->full_name),
        ];

        if ($company) {
            $org = $this->escape($company->name);
            if ($profile->department) {
                $org .= ';'.$this->escape($profile->department);
            }
            $lines[] = 'ORG:'.$org;
        }

        if ($profile->job_title) {
            $lines[] = 'TITLE:'.$this->escape($profile->job_title);
        }

        if ($profile->phone) {
            $lines[] = 'TEL;TYPE=WORK,VOICE:'.$this->cleanPhone($profile->phone);
        }

        if ($profile->mobile) {
            $lines[] = 'TEL;TYPE=CELL,VOICE:'.$this->cleanPhone($profile->mobile);
        }

        if ($profile->email) {
            $lines[] = 'EMAIL;TYPE=INTERNET,WORK:'.$this->escape($profile->email);
        }

        $website = $profile->website ?: $company?->website;
        if ($website) {
            $lines[] = 'URL:'.$this->escape($website);
        }

        $lines[] = 'URL;TYPE=PROFILE:'.$this->escape(route('public.profile', ['slug' => $profile->slug]));

        if ($company?->address) {
            $lines[] = 'ADR;TYPE=WORK:;;'.$this->escape($company->address).';;;;';
        }

        if ($profile->bio) {
            $lines[] = 'NOTE:'.$this->escape($profile->bio);
        }

        $photoLine = $this->encodePhoto($profile);
        if ($photoLine !== null) {
            $lines[] = $photoLine;
        }

        $lines[] = 'REV:'.now()->utc()->format('Ymd\THis\Z');
        $lines[] = 'END:VCARD';

        return implode("\r\n", $lines)."\r\n";
    }

    private function escape(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        return str_replace(
            ['\\', ';', ',', "\r\n", "\n", "\r"],
            ['\\\\', '\;', '\,', '\n', '\n', '\n'],
            trim($value)
        );
    }

    private function cleanPhone(string $phone): string
    {
        return preg_replace('/[^0-9+]/', '', $phone) ?? $phone;
    }

    private function encodePhoto(Profile $profile): ?string
    {
        if (! $profile->photo_path || ! Storage::disk('public')->exists($profile->photo_path)) {
            return null;
        }

        $contents = Storage::disk('public')->get($profile->photo_path);
        if (! $contents || strlen($contents) > 512 * 1024) {
            return null;
        }

        $mime = Storage::disk('public')->mimeType($profile->photo_path) ?: 'image/jpeg';
        $type = str_contains($mime, 'png') ? 'PNG' : 'JPEG';

        $encoded = base64_encode($contents);

        return "PHOTO;ENCODING=b;TYPE={$type}:{$encoded}";
    }
}
