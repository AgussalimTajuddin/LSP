<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FirestoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    private const STATUSES = [
        'Berkas diajukan',
        'Sedang diverifikasi',
        'Menunggu jadwal asesmen',
        'Asesmen dijadwalkan',
        'Asesmen selesai',
        'Kompeten',
        'Belum kompeten',
        'Sertifikat diterbitkan',
    ];

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'pageToken' => ['nullable', 'string', 'max:2048'],
        ]);
        $firestore = app(FirestoreService::class);
        $page = $firestore->listApplicants(25, $validated['pageToken'] ?? null);

        return view('admin.dashboard', [
            'applicants' => $page['applicants'],
            'nextPageToken' => $page['next_page_token'],
            'totalApplicants' => $firestore->countApplicants(),
            'pendingApplicants' => $firestore->countApplicantsByStatus('Berkas diajukan'),
            'statuses' => self::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, string $registrationNumber): RedirectResponse
    {
        abort_unless(
            preg_match('/^REG-LSP2K-\d{4}-\d{4,}$/', $registrationNumber) === 1,
            404,
        );

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
        ]);

        app(FirestoreService::class)->updateApplicantStatus(
            $registrationNumber,
            $validated['status'],
        );

        return redirect()->route('admin.dashboard')
            ->with('success', 'Status pendaftar berhasil diperbarui.');
    }
}
