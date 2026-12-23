<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use App\Models\CareerJob;
use App\Models\SEO;
use App\Services\LeadCsvService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class CareerController extends Controller
{
    /**
     * Display the careers listing page (or general application form if no active jobs).
     */
    public function index()
    {
        $currentRoute = request()->path();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $jobs = CareerJob::active()->orderBy('sort_order')->orderBy('id', 'desc')->get();

        return view('frontend.career', compact('seo', 'jobs'));
    }

    /**
     * Display a specific job posting with its overview and application form.
     */
    public function show(string $slug)
    {
        $job = CareerJob::active()->where('slug', $slug)->firstOrFail();
        $currentRoute = request()->path();
        $seo = SEO::where('page_url', $currentRoute)->first();

        return view('frontend.career-detail', compact('job', 'seo'));
    }

    /**
     * Handle career application submission, Monday.com CRM sync, file uploads, CSV, and email notification.
     */
    public function store(Request $request)
    {
        $isJson = $request->expectsJson() || $request->ajax();

        // Honeypot check: silently succeed if bot fills hidden field
        if (!empty($request->input('website_url'))) {
            if ($isJson) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Your application has been submitted successfully!',
                ]);
            }

            return redirect()->back()->with('success', 'Your application has been submitted successfully!');
        }

        $validator = Validator::make($request->all(), [
            'career_job_id' => 'nullable|exists:career_jobs,id',
            'full_name' => 'required|string|max:150',
            'phone_country_code' => ['required', 'string', 'max:10', 'regex:/^\+?[0-9]+$/'],
            'phone_country_iso' => 'nullable|string|max:10',
            'phone' => ['required', 'string', 'min:6', 'max:20', 'regex:/^[0-9\s\-()]+$/'],
            'email' => 'required|email|max:150',
            'gender' => 'required|in:Male,Female,Other,Prefer not to say',
            'nationality' => 'nullable|string|max:100',
            'nationality_code' => 'nullable|string|max:10',
            'resume' => 'required|file|mimes:doc,pdf,docx,rtf,odt|max:10240',
            'additional_documents' => 'nullable|file|mimes:doc,pdf,docx,rtf,odt,jpg,jpeg,png,webp,zip|max:10240',
            'date_of_birth' => 'nullable|date|before:today',
            'experience_years' => 'nullable|integer|min:0|max:60',
            'experience_months' => 'nullable|integer|min:0|max:11',
            'current_salary' => 'nullable|numeric|min:0',
            'expected_salary' => 'nullable|numeric|min:0',
            'available_to_join_days' => 'nullable|integer|min:0|max:365',
            'current_location' => 'nullable|string|max:150',
            'experience_details' => 'nullable|string|max:5000',
            'education_details' => 'nullable|string|max:5000',
            'skills' => 'nullable|string|max:5000',
        ], [
            'resume.max' => 'Resume file size must not exceed 10MB.',
            'additional_documents.max' => 'Additional documents file size must not exceed 10MB.',
            'phone.regex' => 'Please enter a valid mobile phone number.',
            'date_of_birth.before' => 'Date of birth must be in the past.',
        ]);

        if ($validator->fails()) {
            if ($isJson) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $job = $request->filled('career_job_id') ? CareerJob::find($request->career_job_id) : null;
        $jobTitle = $job ? $job->title : ($request->input('position') ?: 'General Application');

        // Store uploaded files locally
        $resumeFile = $request->file('resume');
        $additionalFile = $request->file('additional_documents');

        $resumePath = $resumeFile ? $resumeFile->store('careers/resumes', 'local') : null;
        $additionalPath = $additionalFile ? $additionalFile->store('careers/documents', 'local') : null;

        $expYears = $request->filled('experience_years') ? (int) $request->experience_years : null;
        $expMonths = $request->filled('experience_months') ? (int) $request->experience_months : null;
        $expSummary = trim(($expYears !== null ? $expYears . ' yrs ' : '') . ($expMonths !== null ? $expMonths . ' mos' : ''));

        // Save application in database
        $application = null;
        try {
            $application = CareerApplication::create([
                'career_job_id' => $job?->id,
                'full_name' => trim($request->full_name),
                'email' => trim($request->email),
                'gender' => $request->gender,
                'phone_country_code' => trim($request->phone_country_code),
                'phone_country_iso' => strtoupper(trim($request->input('phone_country_iso', 'IN'))),
                'phone' => trim($request->phone),
                'nationality' => $request->nationality,
                'nationality_code' => $request->nationality_code ? strtoupper(trim($request->nationality_code)) : null,
                'date_of_birth' => $request->date_of_birth ?: null,
                'position' => $jobTitle,
                'experience' => $expSummary ?: null,
                'experience_years' => $expYears,
                'experience_months' => $expMonths,
                'current_salary' => $request->filled('current_salary') ? $request->current_salary : null,
                'expected_salary' => $request->filled('expected_salary') ? $request->expected_salary : null,
                'available_to_join_days' => $request->filled('available_to_join_days') ? (int) $request->available_to_join_days : null,
                'current_location' => $request->current_location,
                'experience_details' => $request->experience_details,
                'education_details' => $request->education_details,
                'skills' => $request->skills,
                'resume_path' => $resumePath,
                'additional_documents_path' => $additionalPath,
                'page_url' => $request->page_url,
                'monday_sync_status' => 'pending',
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to save career application in DB: ' . $e->getMessage());
        }

        // Sync lead and files to Monday.com CRM
        $mondayItemId = $this->sendToMonday($request, $jobTitle, $resumeFile, $additionalFile);
        $syncStatus = !empty($mondayItemId) ? 'synced' : 'failed';

        if ($application) {
            try {
                $application->update([
                    'monday_item_id' => $mondayItemId,
                    'monday_sync_status' => $syncStatus,
                ]);
            } catch (\Throwable $e) {
                Log::error('Failed to update career monday_item_id: ' . $e->getMessage());
            }
        }

        // Send email notification independently so mail errors never block CRM capture
        $this->sendEmailNotification($request, $jobTitle, $resumeFile, $mondayItemId);

        // Append lead to combined Contact + Career CSV
        LeadCsvService::appendLead([
            'lead_type' => 'Career',
            'name' => trim($request->full_name),
            'email' => trim($request->email),
            'phone' => trim($request->phone_country_code . ' ' . $request->phone),
            'program_or_position' => $jobTitle,
            'experience' => $expSummary,
            'nationality' => $request->nationality ?? '',
            'message' => $request->experience_details ?? $request->skills ?? '',
            'page_url' => $request->page_url,
            'monday_item_id' => $mondayItemId,
        ]);

        if ($isJson) {
            return response()->json([
                'status' => 'success',
                'message' => 'Your career application has been submitted successfully!',
            ]);
        }

        return redirect()->back()->with('success', 'Your career application has been submitted successfully!');
    }

    /**
     * Create item in Monday.com Career Board and upload attached files.
     */
    protected function sendToMonday(Request $request, string $jobTitle, ?UploadedFile $resumeFile, ?UploadedFile $additionalFile): ?string
    {
        $apiToken = config('services.monday_career.api_token') ?: config('services.monday.api_token');
        $boardId = config('services.monday_career.board_id', '5033026510');
        $groupId = config('services.monday_career.group_id', 'topics');

        if (empty($apiToken) || empty($boardId)) {
            Log::warning('Monday.com Career API token or Board ID is not configured.');
            return null;
        }

        // Format phone strictly (no spaces/dashes; default 10-digit Indian numbers starting 6-9 to +91 / IN)
        $rawDigits = preg_replace('/[^0-9]/', '', (string) $request->phone);
        $countryCodeDigits = preg_replace('/[^0-9]/', '', (string) $request->phone_country_code);
        $countryIso = strtoupper(trim((string) $request->input('phone_country_iso', 'IN')));

        if (preg_match('/^[6-9]\d{9}$/', $rawDigits) && (empty($countryCodeDigits) || $countryCodeDigits === '91')) {
            $formattedPhone = '+91' . $rawDigits;
            $countryIso = 'IN';
        } elseif (!empty($countryCodeDigits)) {
            $formattedPhone = '+' . $countryCodeDigits . $rawDigits;
        } else {
            $formattedPhone = '+' . $rawDigits;
        }

        $columnValues = [
            'phone_mm9xppjj' => [
                'phone' => $formattedPhone,
                'countryShortName' => $countryIso ?: 'IN',
            ],
            'email_mm9x1ww7' => [
                'email' => trim($request->email),
                'text' => trim($request->email),
            ],
            'dropdown_mm9x48sr' => [
                'labels' => [$request->gender],
            ],
            'color_mm9x62a3' => [
                'label' => 'New',
            ],
        ];

        if (!empty($request->nationality) && !empty($request->nationality_code)) {
            $columnValues['country_mm9xyw0g'] = [
                'countryCode' => strtoupper(trim($request->nationality_code)),
                'countryName' => trim($request->nationality),
            ];
        }

        if (!empty($request->date_of_birth)) {
            $columnValues['date_mm9xxqht'] = [
                'date' => date('Y-m-d', strtotime($request->date_of_birth)),
            ];
        }

        if ($request->filled('experience_years')) {
            $columnValues['numeric_mm9xm3tg'] = (int) $request->experience_years;
        }

        if ($request->filled('experience_months')) {
            $columnValues['numeric_mm9xhxr9'] = (int) $request->experience_months;
        }

        if ($request->filled('current_salary')) {
            $columnValues['numeric_mm9x1xqh'] = (float) $request->current_salary;
        }

        if ($request->filled('expected_salary')) {
            $columnValues['numeric_mm9x7ntz'] = (float) $request->expected_salary;
        }

        if ($request->filled('available_to_join_days')) {
            $columnValues['numeric_mm9xt2hn'] = (int) $request->available_to_join_days;
        }

        if (!empty($request->current_location)) {
            $columnValues['text_mm9x8b5b'] = trim($request->current_location);
        }

        $expText = "Applied For: {$jobTitle}";
        if (!empty($request->experience_details)) {
            $expText .= "\n\n" . trim($request->experience_details);
        }
        $columnValues['long_text_mm9x2bmr'] = ['text' => $expText];

        if (!empty($request->education_details)) {
            $columnValues['long_text_mm9x6nfq'] = ['text' => trim($request->education_details)];
        }

        if (!empty($request->skills)) {
            $columnValues['long_text_mm9x3nyx'] = ['text' => trim($request->skills)];
        }

        $mutation = 'mutation ($boardId: ID!, $groupId: String!, $itemName: String!, $columnValues: JSON!) {
            create_item (
                board_id: $boardId,
                group_id: $groupId,
                item_name: $itemName,
                column_values: $columnValues
            ) {
                id
            }
        }';

        $variables = [
            'boardId' => (string) $boardId,
            'groupId' => (string) ($groupId ?: 'topics'),
            'itemName' => trim($request->full_name),
            'columnValues' => json_encode($columnValues, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => $apiToken,
                'API-Version' => '2024-10',
            ])->timeout(15)->post('https://api.monday.com/v2', [
                'query' => $mutation,
                'variables' => $variables,
            ]);

            $result = $response->json();

            if (!empty($result['errors'])) {
                Log::error('Monday.com Career GraphQL Error:', ['errors' => $result['errors']]);
                return null;
            }

            $itemId = $result['data']['create_item']['id'] ?? null;
            if (!$itemId) {
                return null;
            }

            $itemId = (string) $itemId;
            Log::info("Monday.com Career Item Created Successfully: ID {$itemId}");

            if ($resumeFile) {
                $this->uploadFileToMonday($apiToken, $itemId, 'file_mm9xm9bt', $resumeFile);
            }

            if ($additionalFile) {
                $this->uploadFileToMonday($apiToken, $itemId, 'file_mm9xpfbr', $additionalFile);
            }

            return $itemId;
        } catch (\Throwable $e) {
            Log::error('Monday.com Career Request Failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Upload a file to a Monday.com item file column.
     */
    protected function uploadFileToMonday(string $apiToken, string $itemId, string $columnId, UploadedFile $file): void
    {
        $query = 'mutation ($file: File!) { add_file_to_column (item_id: ' . $itemId . ', column_id: "' . $columnId . '", file: $file) { id } }';

        try {
            $response = Http::withHeaders([
                'Authorization' => $apiToken,
                'API-Version' => '2024-10',
            ])->timeout(30)->attach(
                'variables[file]',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )->post('https://api.monday.com/v2/file', [
                'query' => $query,
            ]);

            $result = $response->json();
            if (!empty($result['errors'])) {
                Log::error('Monday.com File Upload Error:', [
                    'item_id' => $itemId,
                    'column_id' => $columnId,
                    'errors' => $result['errors'],
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Monday.com File Upload Exception: ' . $e->getMessage());
        }
    }

    /**
     * Send email notification independently of Monday.com sync.
     */
    protected function sendEmailNotification(Request $request, string $jobTitle, ?UploadedFile $resumeFile = null, ?string $mondayItemId = null): void
    {
        $to = config('services.lead_notifications.to', config('services.monday_career.notify_email'));
        $cc = config('services.lead_notifications.cc', []);

        if (empty($to)) {
            return;
        }

        try {
            $expStr = ($request->filled('experience_years') ? $request->experience_years . ' yrs ' : '')
                . ($request->filled('experience_months') ? $request->experience_months . ' mos' : '');

            $body = "New Career Application Received\n\n"
                . "Applied For: {$jobTitle}\n"
                . "Full Name: {$request->full_name}\n"
                . "Email: {$request->email}\n"
                . "Mobile Phone: {$request->phone_country_code} {$request->phone}\n"
                . "Gender: {$request->gender}\n"
                . "Nationality: " . ($request->nationality ?: 'N/A') . "\n"
                . "Date of Birth: " . ($request->date_of_birth ?: 'N/A') . "\n"
                . "Experience: " . (trim($expStr) ?: 'N/A') . "\n"
                . "Current Salary (INR): " . ($request->current_salary ?: 'N/A') . "\n"
                . "Expected Salary (INR): " . ($request->expected_salary ?: 'N/A') . "\n"
                . "Available To Join (days): " . ($request->available_to_join_days ?: 'N/A') . "\n"
                . "Current Location: " . ($request->current_location ?: 'N/A') . "\n"
                . "Monday CRM ID: " . ($mondayItemId ?: 'Not Synced') . "\n\n"
                . "Experience Details:\n" . ($request->experience_details ?: 'N/A') . "\n\n"
                . "Education Details:\n" . ($request->education_details ?: 'N/A') . "\n\n"
                . "Skills:\n" . ($request->skills ?: 'N/A');

            Mail::raw($body, function ($message) use ($to, $cc, $request, $jobTitle, $resumeFile) {
                $message->to($to)
                    ->subject('New Career Application: ' . $request->full_name . ' - ' . $jobTitle);

                if (!empty($cc)) {
                    $message->cc($cc);
                }

                if (!empty($request->email)) {
                    $message->replyTo($request->email, $request->full_name);
                }

                if ($resumeFile && $resumeFile->isValid()) {
                    $message->attach($resumeFile->getRealPath(), [
                        'as' => $resumeFile->getClientOriginalName(),
                        'mime' => $resumeFile->getMimeType(),
                    ]);
                }
            });
        } catch (\Throwable $e) {
            Log::error('Career notification email failed: ' . $e->getMessage());
        }
    }
}
