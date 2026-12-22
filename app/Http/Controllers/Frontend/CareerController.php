<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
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
     * Display the career application page.
     */
    public function index()
    {
        $currentRoute = request()->path();
        $seo = SEO::where('page_url', $currentRoute)->first();

        return view('frontend.career', compact('seo'));
    }

    /**
     * Handle career application submission, Monday.com CRM sync, file uploads, and email notification.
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
            'full_name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone_country_code' => ['required', 'string', 'max:10', 'regex:/^\+?[0-9]+$/'],
            'phone' => ['required', 'string', 'min:6', 'max:20', 'regex:/^[0-9\s\-()]+$/'],
            'nationality' => 'required|string|max:100',
            'position' => 'required|string|max:150',
            'experience' => 'required|string|max:100',
            'current_company' => 'nullable|string|max:150',
            'notice_period' => 'nullable|string|max:100',
            'portfolio_url' => 'nullable|url|max:255',
            'cover_letter' => 'nullable|string|max:5000',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'additional_documents' => 'nullable|file|mimes:pdf,doc,docx,zip|max:10240',
        ], [
            'resume.max' => 'Resume file size must not exceed 10MB.',
            'additional_documents.max' => 'Additional documents file size must not exceed 10MB.',
            'phone.regex' => 'Please enter a valid phone number.',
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

        // Store uploaded files locally
        $resumeFile = $request->file('resume');
        $additionalFile = $request->file('additional_documents');

        $resumePath = $resumeFile ? $resumeFile->store('careers/resumes', 'local') : null;
        $additionalPath = $additionalFile ? $additionalFile->store('careers/documents', 'local') : null;

        // Save application in database
        $application = null;
        try {
            $application = CareerApplication::create([
                'full_name' => trim($request->full_name),
                'email' => trim($request->email),
                'phone_country_code' => trim($request->phone_country_code),
                'phone' => trim($request->phone),
                'nationality' => $request->nationality,
                'position' => $request->position,
                'experience' => $request->experience,
                'current_company' => $request->current_company,
                'notice_period' => $request->notice_period,
                'portfolio_url' => $request->portfolio_url,
                'cover_letter' => $request->cover_letter,
                'resume_path' => $resumePath,
                'additional_documents_path' => $additionalPath,
                'page_url' => $request->page_url,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to save career application in DB: ' . $e->getMessage());
        }

        // Sync lead and files to Monday.com CRM
        $mondayItemId = $this->sendToMonday($request, $resumeFile, $additionalFile);

        if ($application && !empty($mondayItemId)) {
            try {
                $application->update(['monday_item_id' => $mondayItemId]);
            } catch (\Throwable $e) {
                Log::error('Failed to update career monday_item_id: ' . $e->getMessage());
            }
        }

        // Send email notification independently so mail errors never block CRM capture
        $this->sendEmailNotification($request, $resumeFile, $mondayItemId);

        // Append lead to combined Contact + Career CSV
        LeadCsvService::appendLead([
            'lead_type' => 'Career',
            'name' => trim($request->full_name),
            'email' => trim($request->email),
            'phone' => trim($request->phone_country_code . ' ' . $request->phone),
            'program_or_position' => $request->position,
            'experience' => $request->experience,
            'nationality' => $request->nationality,
            'message' => $request->cover_letter,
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
    protected function sendToMonday(Request $request, ?UploadedFile $resumeFile, ?UploadedFile $additionalFile): ?string
    {
        $apiToken = config('services.monday_career.api_token') ?: config('services.monday.api_token');
        $boardId = config('services.monday_career.board_id');
        $groupId = config('services.monday_career.group_id');
        $cols = config('services.monday_career.columns', []);

        if (empty($apiToken) || empty($boardId)) {
            Log::info('Monday.com Career Board ID is not configured yet; skipping CRM sync.');
            return null;
        }

        $columnValues = [];

        if (!empty($cols['status'])) {
            $columnValues[$cols['status']] = ['label' => 'New'];
        }

        if (!empty($cols['email'])) {
            $columnValues[$cols['email']] = [
                'email' => trim($request->email),
                'text' => trim($request->email),
            ];
        }

        if (!empty($cols['phone'])) {
            $cleanPhone = preg_replace('/[^0-9+]/', '', $request->phone_country_code . $request->phone);
            if (!empty($cleanPhone)) {
                $columnValues[$cols['phone']] = ['phone' => $cleanPhone];
            }
        }

        if (!empty($cols['nationality']) && !empty($request->nationality)) {
            $columnValues[$cols['nationality']] = $request->nationality;
        }

        if (!empty($cols['position']) && !empty($request->position)) {
            $columnValues[$cols['position']] = $request->position;
        }

        if (!empty($cols['experience']) && !empty($request->experience)) {
            $columnValues[$cols['experience']] = $request->experience;
        }

        if (!empty($cols['current_company']) && !empty($request->current_company)) {
            $columnValues[$cols['current_company']] = $request->current_company;
        }

        if (!empty($cols['notice_period']) && !empty($request->notice_period)) {
            $columnValues[$cols['notice_period']] = $request->notice_period;
        }

        if (!empty($cols['portfolio_url']) && !empty($request->portfolio_url)) {
            $columnValues[$cols['portfolio_url']] = [
                'url' => $request->portfolio_url,
                'text' => $request->portfolio_url,
            ];
        }

        if (!empty($cols['cover_letter']) && !empty($request->cover_letter)) {
            $columnValues[$cols['cover_letter']] = $request->cover_letter;
        }

        if (!empty($cols['applied_date'])) {
            $columnValues[$cols['applied_date']] = ['date' => date('Y-m-d')];
        }

        $hasGroup = !empty($groupId);
        $mutation = $hasGroup
            ? 'mutation ($boardId: ID!, $groupId: String!, $itemName: String!, $columnValues: JSON!) {
                create_item (board_id: $boardId, group_id: $groupId, item_name: $itemName, column_values: $columnValues) { id }
            }'
            : 'mutation ($boardId: ID!, $itemName: String!, $columnValues: JSON!) {
                create_item (board_id: $boardId, item_name: $itemName, column_values: $columnValues) { id }
            }';

        $variables = [
            'boardId' => (string) $boardId,
            'itemName' => trim($request->full_name),
            'columnValues' => json_encode($columnValues, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];

        if ($hasGroup) {
            $variables['groupId'] = (string) $groupId;
        }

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

            if ($resumeFile && !empty($cols['resume_file'])) {
                $this->uploadFileToMonday($apiToken, $itemId, $cols['resume_file'], $resumeFile);
            }

            if ($additionalFile && !empty($cols['additional_file'])) {
                $this->uploadFileToMonday($apiToken, $itemId, $cols['additional_file'], $additionalFile);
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
    protected function sendEmailNotification(Request $request, ?UploadedFile $resumeFile = null, ?string $mondayItemId = null): void
    {
        $to = config('services.lead_notifications.to', config('services.monday_career.notify_email'));
        $cc = config('services.lead_notifications.cc', []);

        if (empty($to)) {
            return;
        }

        try {
            $body = "New Career Application Received\n\n"
                . "Name: {$request->full_name}\n"
                . "Email: {$request->email}\n"
                . "Phone: {$request->phone_country_code} {$request->phone}\n"
                . "Nationality: {$request->nationality}\n"
                . "Position: {$request->position}\n"
                . "Experience: {$request->experience}\n"
                . "Current Company: " . ($request->current_company ?: 'N/A') . "\n"
                . "Notice Period: " . ($request->notice_period ?: 'N/A') . "\n"
                . "Portfolio/LinkedIn: " . ($request->portfolio_url ?: 'N/A') . "\n"
                . "Monday CRM ID: " . ($mondayItemId ?: 'Not Synced') . "\n"
                . "Cover Letter:\n" . ($request->cover_letter ?: 'N/A');

            Mail::raw($body, function ($message) use ($to, $cc, $request, $resumeFile) {
                $message->to($to)
                    ->subject('New Career Application: ' . $request->full_name . ' - ' . $request->position);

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
