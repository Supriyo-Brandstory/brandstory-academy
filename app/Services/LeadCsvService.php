<?php

namespace App\Services;

use App\Models\CareerApplication;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Log;

class LeadCsvService
{
    public const HEADERS = [
        'Lead Type',
        'Name',
        'Email',
        'Phone',
        'Program / Position',
        'Experience',
        'Nationality',
        'Message / Cover Letter',
        'Page URL',
        'Monday CRM Status',
        'Monday CRM Item ID',
        'Submitted At',
    ];

    /**
     * Get the absolute path to the single combined CSV file.
     */
    public static function filePath(): string
    {
        return storage_path('app/leads/all_leads.csv');
    }

    /**
     * Append a single lead row (Contact or Career) to the combined CSV file.
     */
    public static function appendLead(array $data): void
    {
        try {
            $path = self::filePath();
            $dir = dirname($path);

            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }

            $isNewFile = !file_exists($path) || filesize($path) === 0;
            $handle = fopen($path, 'a');

            if ($handle === false) {
                Log::error('LeadCsvService: Unable to open CSV file for writing: ' . $path);
                return;
            }

            if (flock($handle, LOCK_EX)) {
                if ($isNewFile) {
                    // UTF-8 BOM for proper Excel compatibility
                    fwrite($handle, "\xEF\xBB\xBF");
                    fputcsv($handle, self::HEADERS, ',', '"', '\\');
                }

                $mondayItemId = !empty($data['monday_item_id']) ? (string) $data['monday_item_id'] : '';
                $mondayStatus = $mondayItemId !== '' ? 'Synced' : 'Not Synced';

                fputcsv($handle, [
                    $data['lead_type'] ?? 'Contact',
                    $data['name'] ?? '',
                    $data['email'] ?? '',
                    $data['phone'] ?? '',
                    $data['program_or_position'] ?? '',
                    $data['experience'] ?? '',
                    $data['nationality'] ?? '',
                    $data['message'] ?? '',
                    $data['page_url'] ?? '',
                    $mondayStatus,
                    $mondayItemId !== '' ? $mondayItemId : '-',
                    $data['submitted_at'] ?? now()->format('Y-m-d H:i:s'),
                ], ',', '"', '\\');

                flock($handle, LOCK_UN);
            }

            fclose($handle);
        } catch (\Throwable $e) {
            Log::error('LeadCsvService appendLead failed: ' . $e->getMessage());
        }
    }

    /**
     * Rebuild the combined CSV file from all Contact and Career database records.
     */
    public static function rebuildFromDatabase(): string
    {
        $path = self::filePath();
        $dir = dirname($path);

        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $rows = [];

        foreach (Enquiry::orderBy('created_at', 'desc')->get() as $enquiry) {
            $itemId = !empty($enquiry->monday_item_id) ? (string) $enquiry->monday_item_id : '';
            $rows[] = [
                'sort_time' => $enquiry->created_at ? $enquiry->created_at->timestamp : 0,
                'row' => [
                    'Contact',
                    $enquiry->name ?? '',
                    $enquiry->email ?? '',
                    $enquiry->phone ?? '',
                    $enquiry->program ?? '',
                    '',
                    '',
                    $enquiry->message ?? '',
                    $enquiry->page_url ?? '',
                    $itemId !== '' ? 'Synced' : 'Not Synced',
                    $itemId !== '' ? $itemId : '-',
                    $enquiry->created_at ? $enquiry->created_at->format('Y-m-d H:i:s') : '',
                ],
            ];
        }

        foreach (CareerApplication::orderBy('created_at', 'desc')->get() as $career) {
            $itemId = !empty($career->monday_item_id) ? (string) $career->monday_item_id : '';
            $rows[] = [
                'sort_time' => $career->created_at ? $career->created_at->timestamp : 0,
                'row' => [
                    'Career',
                    $career->full_name ?? '',
                    $career->email ?? '',
                    trim(($career->phone_country_code ?? '') . ' ' . ($career->phone ?? '')),
                    $career->position ?? '',
                    $career->experience ?? '',
                    $career->nationality ?? '',
                    $career->cover_letter ?? '',
                    $career->page_url ?? '',
                    $itemId !== '' ? 'Synced' : 'Not Synced',
                    $itemId !== '' ? $itemId : '-',
                    $career->created_at ? $career->created_at->format('Y-m-d H:i:s') : '',
                ],
            ];
        }

        usort($rows, fn ($a, $b) => $b['sort_time'] <=> $a['sort_time']);

        $handle = fopen($path, 'w');
        if ($handle !== false) {
            if (flock($handle, LOCK_EX)) {
                fwrite($handle, "\xEF\xBB\xBF");
                fputcsv($handle, self::HEADERS, ',', '"', '\\');
                foreach ($rows as $item) {
                    fputcsv($handle, $item['row'], ',', '"', '\\');
                }
                flock($handle, LOCK_UN);
            }
            fclose($handle);
        }

        return $path;
    }
}
