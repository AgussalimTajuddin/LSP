<?php

namespace Tests\Fakes;

use App\Services\FirestoreService;

class FakeAdminFirestoreService extends FirestoreService
{
    public array $updatedStatuses;

    public array $applicants;

    public function __construct()
    {
        $this->updatedStatuses = [];
        $this->applicants = [[
            'registration_number' => 'REG-LSP2K-2026-0001',
            'nisn' => '0123456789',
            'name' => 'Asesi Contoh',
            'class' => 'XII TSM',
            'phone' => '081234567890',
            'email' => 'asesi@example.com',
            'scheme' => 'Teknik Sepeda Motor',
            'status' => 'Berkas diajukan',
            'created_at' => '2026-12-20T08:00:00+00:00',
        ]];
    }

    public function countApplicants(): int
    {
        return 1;
    }

    public function countApplicantsByStatus(string $status): int
    {
        return $status === 'Berkas diajukan' ? 1 : 0;
    }

    public function listApplicants(int $pageSize = 25, ?string $pageToken = null): array
    {
        return [
            'applicants' => $this->applicants,
            'next_page_token' => null,
        ];
    }

    public function updateApplicantStatus(string $registrationNumber, string $status): void
    {
        $this->updatedStatuses[$registrationNumber] = $status;
    }
}
