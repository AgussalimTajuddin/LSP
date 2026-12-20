<?php

namespace App\Http\Controllers;

use App\Services\FirestoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class CertificationController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function profil()
    {
        return view('pages.profil');
    }

    public function skema()
    {
        return view('pages.skema');
    }

    public function alur()
    {
        return view('pages.alur');
    }

    public function layanan()
    {
        return view('pages.layanan');
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn' => ['required', 'digits:10'],
            'name' => ['required', 'string', 'max:120'],
            'class' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{10,20}$/'],
            'email' => ['required', 'email', 'max:150'],
            'assessment_purpose' => ['required', 'string', 'max:100'],
            'scheme' => ['required', 'string', 'max:100'],
            'documents' => ['required', 'accepted'],
        ], [
            'nisn.digits' => 'NISN harus terdiri dari 10 digit.',
            'documents.accepted' => 'Konfirmasi kelengkapan dokumen wajib dipilih.',
        ]);

        $year = Carbon::now()->year;
        $firestore = new FirestoreService();
        $sequence = $firestore->countApplicants() + 1;
        $registrationNumber = 'REG-LSP2K-' . $year . '-' . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);

        $applicant = [
            ...collect($validated)->except('documents')->all(),
            'registration_number' => $registrationNumber,
            'status' => 'Berkas diajukan',
            'created_at' => Carbon::now()->toIso8601String(),
        ];

        $firestore->saveApplicant($applicant);

        return redirect()->route('layanan')
            ->with('success', 'Pendaftaran berhasil disimpan.')
            ->with('registration', (object) $applicant);
    }

    public function track(Request $request)
    {
        $request->validate([
            'query' => ['required', 'string', 'max:30'],
        ], [
            'query.required' => 'Masukkan NISN atau nomor registrasi.',
        ]);

        $query = trim($request->string('query')->toString());

        $applicant = (new FirestoreService())->findApplicant($query);
        $applicant = $applicant ? (object) $applicant : null;

        return redirect()->route('layanan', ['track' => $query])
            ->with('track_result', $applicant)
            ->with('track_query', $query);
    }
}
