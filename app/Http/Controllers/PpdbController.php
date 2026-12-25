<?php

namespace App\Http\Controllers;

use App\Models\PpdbDraft;
use App\Models\Registration;
use App\Models\School;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PpdbController extends Controller
{
    /** Halaman informasi + poster (publik). */
    public function index(School $school)
    {
        return view('site.ppdb', ['school' => $school, 'open' => $school->ppdbIsOpen()]);
    }

    /** Halaman formulir (wajib login). Memuat draf otomatis bila tersedia agar bisa lanjut dari langkah terakhir. */
    public function form(Request $request, School $school)
    {
        if (! $school->ppdbIsOpen()) {
            return redirect()->route('ppdb', $school)->with('error', 'Pendaftaran sedang ditutup.');
        }

        $myRegistrations = $this->myRegistrations($request, $school);
        $schema = $school->getFormSchema();
        $totalPages = count($schema['pages'] ?? []);

        $draft = PpdbDraft::where('school_id', $school->id)
            ->where('user_id', $request->user()->id)
            ->first();

        $draftFiles = [];
        if ($draft && is_array($draft->files)) {
            $validFiles = [];
            $changed = false;
            foreach ($draft->files as $fId => $meta) {
                $path = is_array($meta) ? ($meta['path'] ?? null) : null;
                if ($path && Storage::disk('local')->exists($path)) {
                    $validFiles[$fId] = $meta;
                    $draftFiles[$fId] = [
                        'name' => (string) ($meta['name'] ?? basename($path)),
                        'size' => (int) ($meta['size'] ?? 0),
                    ];
                } else {
                    $changed = true;
                }
            }
            if ($changed) {
                $draft->update(['files' => $validFiles ?: null]);
            }
        }

        $draftStep = $draft ? min(max((int) $draft->current_step, 0), max($totalPages - 1, 0)) : 0;
        $latestSubmittedAt = $myRegistrations->max('created_at')?->getTimestampMs() ?? 0;

        return view('site.ppdb-form', [
            'school' => $school,
            'schema' => $schema,
            'myRegistrations' => $myRegistrations,
            'draft' => $draft,
            'draftData' => is_array($draft?->data) ? $draft->data : [],
            'draftFiles' => $draftFiles,
            'draftStep' => $draftStep,
            'draftUpdatedAt' => $draft?->updated_at?->getTimestampMs() ?? 0,
            'latestSubmittedAt' => $latestSubmittedAt,
        ]);
    }

    /** Simpan draf formulir otomatis ke server (dipanggil di latar belakang saat mengetik / pindah langkah). */
    public function saveDraft(Request $request, School $school): JsonResponse
    {
        if (! $school->ppdbIsOpen()) {
            return response()->json(['ok' => false, 'message' => 'Pendaftaran sedang ditutup.'], 403);
        }

        $schema = $school->getFormSchema();
        $pages = $schema['pages'] ?? [];
        $maxStep = max(count($pages) - 1, 0);

        $step = min(max((int) $request->input('current_step', 0), 0), $maxStep);
        $rawData = $request->input('data');
        $rawData = is_array($rawData) ? $rawData : [];

        $cleanData = [];
        foreach ($pages as $page) {
            foreach ($page['fields'] ?? [] as $field) {
                $type = $field['type'] ?? 'text';
                if (in_array($type, ['section', 'file'], true)) {
                    continue;
                }

                $fId = $field['id'] ?? null;
                if (! $fId || ! array_key_exists($fId, $rawData)) {
                    continue;
                }

                $val = $rawData[$fId];

                if ($type === 'checkbox') {
                    if (is_array($val)) {
                        $items = [];
                        foreach (array_slice($val, 0, 30) as $v) {
                            if (is_scalar($v) && trim((string) $v) !== '') {
                                $items[] = mb_substr(trim((string) $v), 0, 255);
                            }
                        }
                        if ($items !== []) {
                            $cleanData[$fId] = array_values(array_unique($items));
                        }
                    }
                } elseif ($type === 'region') {
                    if (is_array($val)) {
                        $parts = [];
                        foreach (['provinsi', 'kabupaten', 'kecamatan', 'desa', 'detail'] as $k) {
                            $v = isset($val[$k]) && is_scalar($val[$k]) ? trim((string) $val[$k]) : '';
                            if ($v !== '') {
                                $parts[$k] = mb_substr($v, 0, $k === 'detail' ? 255 : 120);
                            }
                        }
                        if ($parts !== []) {
                            $cleanData[$fId] = $parts;
                        }
                    }
                } elseif (is_scalar($val)) {
                    $str = trim((string) $val);
                    if ($str !== '') {
                        $limit = $type === 'paragraph' ? 2500 : 255;
                        $cleanData[$fId] = mb_substr($str, 0, $limit);
                    }
                }
            }
        }

        $draft = PpdbDraft::firstOrNew([
            'school_id' => $school->id,
            'user_id' => $request->user()->id,
        ]);
        $draft->current_step = $step;
        $draft->data = $cleanData ?: null;
        $draft->updated_at = now();
        $draft->save();

        return response()->json([
            'ok' => true,
            'current_step' => $draft->current_step,
            'updated_at' => $draft->updated_at->getTimestampMs(),
            'saved_time' => $draft->updated_at->timezone(config('school.timezone', 'Asia/Makassar'))->format('H:i'),
        ]);
    }

    /** Unggah berkas dokumen ke draf sementara agar tidak perlu unggah ulang jika halaman ter-refresh. */
    public function uploadDraftFile(Request $request, School $school): JsonResponse
    {
        if (! $school->ppdbIsOpen()) {
            return response()->json(['ok' => false, 'message' => 'Pendaftaran sedang ditutup.'], 403);
        }

        $schema = $school->getFormSchema();
        $fileFieldIds = [];
        foreach ($schema['pages'] ?? [] as $page) {
            foreach ($page['fields'] ?? [] as $field) {
                if (($field['type'] ?? '') === 'file' && ! empty($field['id'])) {
                    $fileFieldIds[] = $field['id'];
                }
            }
        }

        $validated = $request->validate([
            'field_id' => ['required', 'string', Rule::in($fileFieldIds)],
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'file.mimes' => 'Berkas harus berupa file JPG, PNG, atau PDF.',
            'file.max' => 'Ukuran berkas maksimal 2 MB.',
        ], [
            'field_id' => 'kolom berkas',
            'file' => 'berkas',
        ]);

        $fieldId = $validated['field_id'];
        $uploaded = $request->file('file');

        $draft = PpdbDraft::firstOrNew([
            'school_id' => $school->id,
            'user_id' => $request->user()->id,
        ]);

        $files = is_array($draft->files) ? $draft->files : [];
        if (! empty($files[$fieldId]['path'])) {
            Storage::disk('local')->delete($files[$fieldId]['path']);
        }

        $path = $uploaded->store('ppdb-drafts/'.$school->id.'/'.$request->user()->id, 'local');
        $files[$fieldId] = [
            'path' => $path,
            'name' => mb_substr($uploaded->getClientOriginalName(), 0, 120),
            'size' => (int) $uploaded->getSize(),
        ];

        $draft->files = $files;
        $draft->updated_at = now();
        $draft->save();

        return response()->json([
            'ok' => true,
            'field_id' => $fieldId,
            'name' => $files[$fieldId]['name'],
            'size' => $files[$fieldId]['size'],
            'updated_at' => $draft->updated_at->getTimestampMs(),
            'saved_time' => $draft->updated_at->timezone(config('school.timezone', 'Asia/Makassar'))->format('H:i'),
        ]);
    }

    /** Hapus satu berkas yang tersimpan di draf sementara. */
    public function deleteDraftFile(Request $request, School $school): JsonResponse
    {
        $fieldId = trim((string) $request->input('field_id', ''));
        if ($fieldId === '') {
            return response()->json(['ok' => false], 422);
        }

        $draft = PpdbDraft::where('school_id', $school->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($draft && is_array($draft->files) && isset($draft->files[$fieldId])) {
            $files = $draft->files;
            if (! empty($files[$fieldId]['path'])) {
                Storage::disk('local')->delete($files[$fieldId]['path']);
            }
            unset($files[$fieldId]);
            $draft->files = $files ?: null;
            $draft->updated_at = now();
            $draft->save();
        }

        return response()->json(['ok' => true, 'field_id' => $fieldId]);
    }

    /** Hapus seluruh draf formulir untuk mulai mengisi dari awal. */
    public function resetDraft(Request $request, School $school)
    {
        $draft = PpdbDraft::where('school_id', $school->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($draft) {
            $draft->purgeFilesAndDelete();
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('ppdb.form', $school)
            ->with('status', 'Draf formulir berhasil dihapus. Anda dapat mengisi dari awal.')
            ->with('ppdb_draft_cleared', true);
    }

    public function store(Request $request, School $school)
    {
        if (! $school->ppdbIsOpen()) {
            return redirect()->route('ppdb', $school)->with('error', 'Pendaftaran sedang ditutup.');
        }

        $schema = $school->getFormSchema();
        $draft = PpdbDraft::where('school_id', $school->id)
            ->where('user_id', $request->user()->id)
            ->first();

        $existingDraftFiles = [];
        if ($draft && is_array($draft->files)) {
            foreach ($draft->files as $dfId => $meta) {
                $path = is_array($meta) ? ($meta['path'] ?? null) : null;
                if ($path && Storage::disk('local')->exists($path)) {
                    $existingDraftFiles[$dfId] = $path;
                }
            }
        }

        $rules = [
            'website' => 'prohibited', // kolom jebakan bot
        ];
        $messages = [];
        $attributes = [];
        $normalize = []; // id pertanyaan => format (nik/phone/digits), dirapikan sebelum divalidasi

        $allFields = [];
        foreach ($schema['pages'] ?? [] as $page) {
            // Judul bagian aktif. Dicatat pada tiap jawaban supaya "Nama Lengkap" milik Ayah dan Ibu tidak tertukar di tampilan admin.
            $section = null;

            foreach ($page['fields'] ?? [] as $field) {
                if (($field['type'] ?? '') === 'section') {
                    $section = $field['label'] ?? null;

                    continue;
                }

                $fId = $field['id'];
                $field['_section'] = $section;
                $allFields[$fId] = $field;

                $req = ! empty($field['required']) ? 'required' : 'nullable';
                $messages[$fId.'.required'] = ':attribute wajib diisi.';

                if ($field['type'] === 'file') {
                    $fileReq = (! empty($field['required']) && ! isset($existingDraftFiles[$fId])) ? 'required' : 'nullable';
                    $rules[$fId] = $fileReq.'|file|mimes:jpg,jpeg,png,pdf|max:2048';
                    $messages[$fId.'.mimes'] = ':attribute harus berupa file JPG, PNG, atau PDF.';
                    $messages[$fId.'.max'] = 'Ukuran :attribute maksimal 2 MB.';
                } elseif ($field['type'] === 'checkbox') {
                    $rules[$fId] = $req.'|array';
                    $opts = array_values(array_filter(array_map('strval', $field['options'] ?? [])));
                    $rules[$fId.'.*'] = ! empty($opts) ? ['string', 'max:255', Rule::in($opts)] : ['string', 'max:255'];
                } elseif (in_array($field['type'], ['select', 'radio'], true)) {
                    $opts = array_values(array_filter(array_map('strval', $field['options'] ?? [])));
                    $rules[$fId] = ! empty($opts) ? [$req, 'string', 'max:255', Rule::in($opts)] : [$req, 'string', 'max:255'];
                } elseif ($field['type'] === 'region') {
                    // Alamat bertingkat: Provinsi, Kabupaten/Kota, Kecamatan, Desa/Kelurahan + nama jalan.
                    $rules[$fId] = $req.'|array';
                    foreach (['provinsi', 'kabupaten', 'kecamatan', 'desa'] as $part) {
                        $rules[$fId.'.'.$part] = $req.'|string|max:120';
                        $attributes[$fId.'.'.$part] = $part === 'desa' ? 'desa/kelurahan' : $part;
                        $messages[$fId.'.'.$part.'.required'] = ':attribute wajib diisi.';
                    }
                    $rules[$fId.'.detail'] = $req.'|string|max:255';
                    $attributes[$fId.'.detail'] = 'nama jalan / RT / RW';
                    $messages[$fId.'.detail.required'] = ':attribute wajib diisi.';
                } elseif ($field['type'] === 'paragraph') {
                    $rules[$fId] = $req.'|string|max:2500';
                } elseif ($field['type'] === 'number') {
                    $format = $this->resolveFormat($field);
                    if ($format === 'nik') {
                        $normalize[$fId] = 'nik';
                        $rules[$fId] = [$req, 'digits:16'];
                        $messages[$fId.'.digits'] = ':attribute harus tepat 16 digit angka (tidak boleh kurang atau lebih).';
                    } elseif ($format === 'phone') {
                        $normalize[$fId] = 'phone';
                        $rules[$fId] = [$req, 'regex:/^08[0-9]{8,12}$/'];
                        $messages[$fId.'.regex'] = ':attribute harus berupa nomor HP Indonesia yang valid (10 sampai 14 digit angka).';
                    } else {
                        $rules[$fId] = $req.'|numeric';
                        $messages[$fId.'.numeric'] = ':attribute harus berupa angka.';
                    }
                } elseif ($field['type'] === 'date') {
                    $rules[$fId] = $req.'|date';
                    $messages[$fId.'.date'] = 'Format :attribute tidak valid.';
                } else {
                    // Jawaban singkat (teks): bisa punya aturan format, panjang minimal dan maksimal.
                    $format = $this->resolveFormat($field);
                    if (in_array($format, ['nik', 'phone', 'digits'], true)) {
                        $normalize[$fId] = $format;
                    }

                    [$extra, $msg] = $this->textRules($field, $format);
                    $rules[$fId] = array_merge([$req, 'string'], $extra);
                    $messages += $msg;
                }

                $attributes[$fId] = mb_strtolower($field['label']);
            }
        }

        // Rapikan NIK / nomor HP sebelum divalidasi: buang spasi, strip, titik, dan ubah +62 / 62 menjadi 0.
        foreach ($normalize as $fId => $format) {
            $v = $request->input($fId);
            if (! is_string($v)) {
                continue;
            }

            $v = preg_replace('/[\s\-().]/', '', trim($v));
            if ($format === 'phone') {
                $v = preg_replace('/^(\+62|62)/', '0', $v);
            }

            $request->merge([$fId => $v]);
        }

        $validated = $request->validate($rules, $messages, $attributes);

        // Petakan hasil isian ke data registrasi (core column & custom_fields)
        $registrationData = [];
        $customResponses = [];

        foreach ($allFields as $fId => $field) {
            $val = $validated[$fId] ?? null;
            $mapping = $field['mapping'] ?? null;
            $parts = null;

            if ($field['type'] === 'region' && is_array($val)) {
                $parts = $this->cleanRegionParts($val);
                $val = $this->composeAddress($parts);
            }

            if ($field['type'] === 'file') {
                $filePath = null;
                if ($request->hasFile($fId)) {
                    $filePath = $request->file($fId)->store('ppdb/'.$school->id, 'local');
                } elseif (isset($existingDraftFiles[$fId])) {
                    $src = $existingDraftFiles[$fId];
                    $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
                    $dest = 'ppdb/'.$school->id.'/'.Str::uuid()->toString().($ext ? '.'.$ext : '');
                    if (Storage::disk('local')->copy($src, $dest)) {
                        $filePath = $dest;
                    }
                }

                if ($filePath) {
                    if ($mapping && in_array($mapping, array_keys(Registration::DOCS), true)) {
                        $registrationData[$mapping] = $filePath;
                    }
                    $customResponses[$fId] = [
                        'label' => $field['label'],
                        'section' => $field['_section'],
                        'type' => 'file',
                        'value' => $filePath,
                    ];
                }
            } else {
                if ($val !== null && $val !== '') {
                    if ($mapping && in_array($mapping, [
                        'student_name', 'nik', 'gender', 'birth_place', 'birth_date', 'religion',
                        'address', 'previous_school', 'parent_name', 'parent_phone', 'parent_email',
                        'parent_job',
                    ], true)) {
                        $registrationData[$mapping] = $val;
                    }

                    $customResponses[$fId] = [
                        'label' => $field['label'],
                        'section' => $field['_section'],
                        'type' => $field['type'],
                        'value' => is_array($val) ? array_values(array_filter($val)) : $val,
                    ] + ($parts ? ['parts' => $parts] : []);
                }
            }
        }

        // Kolom gender di database hanya 1 huruf (L/P), sedangkan formulir memakai pilihan "Laki-laki" / "Perempuan".
        if (isset($registrationData['gender'])) {
            $registrationData['gender'] = str_starts_with(mb_strtolower((string) $registrationData['gender']), 'p') ? 'P' : 'L';
        }

        // Nilai fallback untuk core column di tabel registrations jika admin menamai field secara custom
        $studentNameFallback = $registrationData['student_name']
            ?? (collect($customResponses)->first(fn ($c) => str_contains(mb_strtolower($c['label']), 'nama'))['value'] ?? 'Calon Siswa');

        $prevSchoolFallback = $registrationData['previous_school']
            ?? (collect($customResponses)->first(fn ($c) => (str_contains(mb_strtolower($c['label']), 'asal sekolah') || (str_contains(mb_strtolower($c['label']), 'nama sekolah') && str_contains(mb_strtolower($c['section'] ?? ''), 'pendidikan'))))['value'] ?? null);

        $registrationData['student_name'] = (string) $studentNameFallback;
        $registrationData['previous_school'] = $prevSchoolFallback ? (string) $prevSchoolFallback : null;
        $registrationData['gender'] = $registrationData['gender'] ?? 'L';
        $registrationData['birth_place'] = $registrationData['birth_place'] ?? '-';
        $registrationData['birth_date'] = $registrationData['birth_date'] ?? now()->subYears(7)->toDateString();
        $registrationData['address'] = $registrationData['address'] ?? '-';
        $registrationData['parent_name'] = $registrationData['parent_name'] ?? $request->user()->name;
        $registrationData['parent_phone'] = $registrationData['parent_phone'] ?? '-';

        $registrationData['custom_fields'] = ! empty($customResponses) ? $customResponses : null;

        $userId = $request->user()->id;

        $registration = DB::transaction(function () use ($school, $registrationData, $userId) {
            // Kunci baris sekolah agar nomor pendaftaran unik & berurutan
            School::whereKey($school->id)->lockForUpdate()->first();

            $year = $school->ppdbYear();
            $seq = (int) Registration::where('school_id', $school->id)->where('year', $year)->max('seq') + 1;

            return Registration::create($registrationData + [
                'school_id' => $school->id,
                'user_id' => $userId,
                'year' => $year,
                'seq' => $seq,
                'reg_number' => sprintf('PPDB-%d-%s-%04d', $year, strtoupper($school->slug), $seq),
                'stage' => 1,
                'status' => 'diproses',
            ]);
        });

        if ($draft) {
            $draft->purgeFilesAndDelete();
        }

        return redirect()->route('ppdb.success', $school)->with('reg', [
            'number' => $registration->reg_number,
            'name' => $registration->student_name,
        ]);
    }

    public function success(School $school)
    {
        $reg = session('reg');

        if (! $reg) {
            return redirect()->route('ppdb', $school);
        }

        return view('site.ppdb-success', ['school' => $school, 'reg' => $reg]);
    }

    /**
     * Halaman cetak / simpan PDF bukti pendaftaran PPDB.
     */
    public function printProof(Request $request, School $school, Registration $registration)
    {
        if ($redirect = $this->authorizeRegistrationPrint($request, $school, $registration, 'Silakan masuk terlebih dahulu untuk mengunduh bukti pendaftaran.')) {
            return $redirect;
        }

        // Susun isian formulir untuk dicetak
        $items = [];
        if (! empty($registration->custom_fields) && is_array($registration->custom_fields)) {
            foreach ($registration->custom_fields as $cf) {
                $type = $cf['type'] ?? 'text';
                $value = $cf['value'] ?? null;
                $items[] = [
                    'section' => $cf['section'] ?? null,
                    'label' => $cf['label'] ?? 'Pertanyaan',
                    'type' => $type,
                    'value' => $value,
                ];
            }
        } else {
            $legacy = [
                ['Data calon siswa', 'Nama Lengkap Siswa', $registration->student_name],
                ['Data calon siswa', 'NIK', $registration->nik],
                ['Data calon siswa', 'Jenis Kelamin', $registration->gender === 'L' ? 'Laki-laki' : ($registration->gender === 'P' ? 'Perempuan' : '-')],
                ['Data calon siswa', 'Tempat, Tanggal Lahir', $registration->birth_place.', '.optional($registration->birth_date)->format('d/m/Y')],
                ['Data calon siswa', 'Agama', $registration->religion],
                ['Data calon siswa', 'Alamat', $registration->address],
                ['Data calon siswa', 'Asal Sekolah', $registration->previous_school],
                ['Data Orang Tua / Wali', 'Nama Orang Tua / Wali', $registration->parent_name],
                ['Data Orang Tua / Wali', 'Nomor HP / WhatsApp', $registration->parent_phone],
                ['Data Orang Tua / Wali', 'Email', $registration->parent_email],
                ['Data Orang Tua / Wali', 'Pekerjaan', $registration->parent_job],
            ];
            foreach ($legacy as [$sec, $label, $value]) {
                $items[] = ['section' => $sec, 'label' => $label, 'type' => 'text', 'value' => $value];
            }
        }

        return response()
            ->view('site.ppdb-print', [
                'school' => $school,
                'r' => $registration,
                'items' => $items,
            ])
            ->header('Cache-Control', 'private, no-store, no-cache, must-revalidate');
    }

    /**
     * Halaman cetak / simpan PDF Kartu Bukti Ujian / Tes Seleksi PPDB.
     */
    public function printExamCard(Request $request, School $school, Registration $registration)
    {
        if ($redirect = $this->authorizeRegistrationPrint($request, $school, $registration, 'Silakan masuk terlebih dahulu untuk mengunduh kartu peserta tes seleksi.')) {
            return $redirect;
        }

        $user = $request->user();
        $isSchoolManager = $user && ($user->isSuperAdmin() || ($user->role === 'admin' && (int) $user->school_id === (int) $school->id));

        if (! $isSchoolManager && ((int) ($registration->stage ?: 1) < 2 || $registration->status === 'ditolak')) {
            abort(403, 'Kartu peserta tes seleksi baru tersedia setelah pendaftar lolos Tahap 1.');
        }

        return response()
            ->view('site.ppdb-exam-card', [
                'school' => $school,
                'r' => $registration,
            ])
            ->header('Cache-Control', 'private, no-store, no-cache, must-revalidate');
    }

    /**
     * Menyajikan pas foto calon siswa dari disk privat (local) untuk kartu peserta tes seleksi.
     */
    public function printPhoto(Request $request, School $school, Registration $registration)
    {
        if ($redirect = $this->authorizeRegistrationPrint($request, $school, $registration, 'Silakan masuk terlebih dahulu untuk mengakses foto peserta.')) {
            return $redirect;
        }

        $path = $registration->photoPath();
        abort_unless($path, 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path, null, [
                    'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }

        abort(404);
    }

    /**
     * Memastikan akses dokumen PPDB hanya untuk super admin, admin sekolah terkait,
     * orang tua pemilik pendaftaran, atau tamu yang sudah terverifikasi lewat sesi/Cek Status.
     */
    private function authorizeRegistrationPrint(Request $request, School $school, Registration $registration, string $loginMessage)
    {
        if ($registration->school_id !== $school->id) {
            abort(404);
        }

        $user = $request->user();

        if ($user) {
            $allowed = $user->isSuperAdmin()
                || ($user->role === 'admin' && (int) $user->school_id === (int) $school->id)
                || ($registration->user_id !== null && (int) $registration->user_id === (int) $user->id);

            if (! $allowed) {
                abort(403, 'Anda tidak memiliki hak akses untuk dokumen pendaftaran ini.');
            }

            return null;
        }

        $regSession = session('reg');
        $justRegistered = is_array($regSession) && ($regSession['number'] ?? '') === $registration->reg_number;
        $verifiedRegs = (array) session('ppdb_verified_regs.'.$school->id, []);
        $verifiedInCheck = in_array($registration->reg_number, $verifiedRegs, true);

        if (! $justRegistered && ! $verifiedInCheck) {
            return redirect()->route('ppdb.login', $school)->with('status', $loginMessage);
        }

        return null;
    }

    public function status(Request $request, School $school)
    {
        return view('site.ppdb-status', [
            'school' => $school,
            'result' => null,
            'mine' => $this->myRegistrations($request, $school),
        ]);
    }

    public function check(Request $request, School $school)
    {
        $data = $request->validate([
            'reg_number' => 'required|string|max:50',
            'birth_date' => 'required|date',
        ]);

        // Nomor pendaftaran + tanggal lahir harus cocok, supaya data orang lain tidak bisa ditebak.
        $result = Registration::with('school')
            ->where('school_id', $school->id)
            ->where('reg_number', strtoupper(trim($data['reg_number'])))
            ->whereDate('birth_date', $data['birth_date'])
            ->first();

        if ($result) {
            $key = 'ppdb_verified_regs.'.$school->id;
            $verified = (array) session($key, []);
            $verified[] = $result->reg_number;
            session([$key => array_values(array_unique($verified))]);
        }

        return view('site.ppdb-status', [
            'school' => $school,
            'result' => $result,
            'searched' => true,
            'mine' => $this->myRegistrations($request, $school),
        ]);
    }

    /** Pendaftaran milik akun orang tua yang sedang login (kosong bila tamu/admin). */
    private function myRegistrations(Request $request, School $school)
    {
        $user = $request->user();

        if (! $user || ! $user->isParent()) {
            return collect();
        }

        return Registration::with('school')
            ->where('school_id', $school->id)
            ->where('user_id', $user->id)
            ->latest()
            ->get();
    }

    /**
     * Format aturan isian sebuah pertanyaan teks.
     * Jika admin belum memilih, deteksi otomatis berdasarkan mapping atau label pertanyaan (NIK, No. HP/WA, Email).
     */
    private function resolveFormat(array $field): string
    {
        $format = $field['format'] ?? '';

        if ($format !== '') {
            return $format;
        }

        $mapping = $field['mapping'] ?? null;
        if ($mapping === 'nik') {
            return 'nik';
        }
        if ($mapping === 'parent_phone') {
            return 'phone';
        }
        if ($mapping === 'parent_email') {
            return 'email';
        }

        $label = mb_strtolower(trim($field['label'] ?? ''));
        if (preg_match('/\bnik\b/u', $label)) {
            return 'nik';
        }
        if (preg_match('/(nomor|no\.?)\s*(hp|wa|whatsapp|ponsel|telepon|handphone)|(\bhp\b|\bwa\b|\bwhatsapp\b)/u', $label)) {
            return 'phone';
        }
        if (preg_match('/\b(email|surel)\b/u', $label)) {
            return 'email';
        }

        return '';
    }

    /** Aturan validasi untuk pertanyaan teks singkat. Mengembalikan [daftar aturan, pesan error]. */
    private function textRules(array $field, string $format): array
    {
        $id = $field['id'];
        $min = ! empty($field['min']) ? (int) $field['min'] : null;
        $max = ! empty($field['max']) ? min((int) $field['max'], 255) : 255;
        $rules = [];
        $msg = [];

        switch ($format) {
            case 'nik':
                $rules[] = 'digits:16';
                $msg["$id.digits"] = ':attribute harus tepat 16 digit angka (tidak boleh kurang atau lebih).';
                break;

            case 'phone':
                // 08xxxxxxxxxx (total 10-14 digit). Awalan +62 / 62 sudah diubah menjadi 0 sebelum validasi.
                $rules[] = 'regex:/^08[0-9]{8,12}$/';
                $msg["$id.regex"] = ':attribute harus berupa nomor HP Indonesia yang valid (10 sampai 14 digit angka).';
                break;

            case 'digits':
                $rules[] = 'regex:/^[0-9]+$/';
                $msg["$id.regex"] = ':attribute hanya boleh berisi angka.';
                break;

            case 'email':
                $rules[] = 'email';
                $msg["$id.email"] = 'Format :attribute tidak valid.';
                break;
        }

        // NIK sudah dikunci tepat 16 angka, jadi min/max tidak dipakai.
        if ($format !== 'nik') {
            if ($min) {
                $rules[] = 'min:'.$min;
                $msg["$id.min"] = ':attribute minimal :min karakter.';
            }
            $rules[] = 'max:'.$max;
            $msg["$id.max"] = ':attribute maksimal :max karakter.';
        }

        return [$rules, $msg];
    }

    /** Rapikan bagian alamat bertingkat: hanya kunci yang dikenal, spasi ganda dibuang, bagian kosong dihapus. */
    private function cleanRegionParts(array $val): array
    {
        $parts = [];

        foreach (['detail', 'desa', 'kecamatan', 'kabupaten', 'provinsi'] as $key) {
            $text = trim((string) preg_replace('/\s+/u', ' ', (string) ($val[$key] ?? '')));
            if ($text !== '') {
                $parts[$key] = $text;
            }
        }

        return $parts;
    }

    /** Contoh: "Jl. Mawar No. 5 RT 02, Desa Segumbang, Kecamatan Batu Licin, Kabupaten Tanah Bumbu, Kalimantan Selatan". */
    private function composeAddress(array $parts): string
    {
        if (isset($parts['kecamatan'])) {
            $parts['kecamatan'] = 'Kecamatan '.$parts['kecamatan'];
        }

        return implode(', ', array_filter([
            $parts['detail'] ?? null,
            $parts['desa'] ?? null,
            $parts['kecamatan'] ?? null,
            $parts['kabupaten'] ?? null,
            $parts['provinsi'] ?? null,
        ]));
    }
}