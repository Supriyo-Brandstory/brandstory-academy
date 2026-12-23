<?php

namespace App\Services;

use App\Models\CareerApplication;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class LeadCsvService
{
    public const CONTACT_HEADERS = [
        'Lead Type',
        'Name',
        'Email',
        'Phone',
        'Program',
        'Message',
        'Page URL',
        'Monday CRM Status',
        'Monday CRM Item ID',
        'Submitted At',
    ];

    public const CAREER_HEADERS = [
        'Lead Type',
        'Name',
        'Email',
        'Phone',
        'Applied For',
        'Gender',
        'Experience',
        'Nationality',
        'Current Location',
        'Current Salary (INR)',
        'Expected Salary (INR)',
        'Available To Join (Days)',
        'Skills',
        'Experience Details',
        'Page URL',
        'Monday CRM Status',
        'Monday CRM Item ID',
        'Submitted At',
    ];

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
     * Rebuild the combined CSV file from all Contact and Career database records (newest first).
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

        foreach (CareerApplication::with('job')->orderBy('created_at', 'desc')->get() as $career) {
            $itemId = !empty($career->monday_item_id) ? (string) $career->monday_item_id : '';
            $expSummary = trim(
                ($career->experience_years !== null ? $career->experience_years . ' yrs ' : '')
                . ($career->experience_months !== null ? $career->experience_months . ' mos' : '')
            ) ?: ($career->experience ?? '');

            $rows[] = [
                'sort_time' => $career->created_at ? $career->created_at->timestamp : 0,
                'row' => [
                    'Career',
                    $career->full_name ?? '',
                    $career->email ?? '',
                    trim(($career->phone_country_code ?? '') . ' ' . ($career->phone ?? '')),
                    $career->job->title ?? ($career->position ?? ''),
                    $expSummary,
                    $career->nationality ?? '',
                    $career->experience_details ?? ($career->cover_letter ?? ''),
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

    /**
     * Read all leads from the database grouped into contact, career, and all (newest first),
     * with dedicated headers for Contact Us and Career tabs.
     */
    public static function readGrouped(): array
    {
        self::rebuildFromDatabase();

        $contact = [];
        foreach (Enquiry::orderBy('created_at', 'desc')->get() as $enquiry) {
            $itemId = !empty($enquiry->monday_item_id) ? (string) $enquiry->monday_item_id : '';
            $contact[] = [
                'sort_time' => $enquiry->created_at ? $enquiry->created_at->timestamp : 0,
                'row' => [
                    'Contact',
                    $enquiry->name ?? '',
                    $enquiry->email ?? '',
                    $enquiry->phone ?? '',
                    $enquiry->program ?? '',
                    $enquiry->message ?? '',
                    $enquiry->page_url ?? '',
                    $itemId !== '' ? 'Synced' : 'Not Synced',
                    $itemId !== '' ? $itemId : '-',
                    $enquiry->created_at ? $enquiry->created_at->format('Y-m-d H:i:s') : '',
                ],
            ];
        }

        $career = [];
        foreach (CareerApplication::with('job')->orderBy('created_at', 'desc')->get() as $app) {
            $itemId = !empty($app->monday_item_id) ? (string) $app->monday_item_id : '';
            $expSummary = trim(
                ($app->experience_years !== null ? $app->experience_years . ' yrs ' : '')
                . ($app->experience_months !== null ? $app->experience_months . ' mos' : '')
            ) ?: ($app->experience ?? '');

            $career[] = [
                'sort_time' => $app->created_at ? $app->created_at->timestamp : 0,
                'row' => [
                    'Career',
                    $app->full_name ?? '',
                    $app->email ?? '',
                    trim(($app->phone_country_code ?? '') . ' ' . ($app->phone ?? '')),
                    $app->job->title ?? ($app->position ?? ''),
                    $app->gender ?? '',
                    $expSummary,
                    $app->nationality ?? '',
                    $app->current_location ?? '',
                    $app->current_salary !== null ? (string) $app->current_salary : '',
                    $app->expected_salary !== null ? (string) $app->expected_salary : '',
                    $app->available_to_join_days !== null ? (string) $app->available_to_join_days : '',
                    $app->skills ?? '',
                    $app->experience_details ?? ($app->cover_letter ?? ''),
                    $app->page_url ?? '',
                    $itemId !== '' ? 'Synced' : 'Not Synced',
                    $itemId !== '' ? $itemId : '-',
                    $app->created_at ? $app->created_at->format('Y-m-d H:i:s') : '',
                ],
            ];
        }

        $contactRows = array_column($contact, 'row');
        $careerRows = array_column($career, 'row');

        $all = [];
        if (($handle = fopen(self::filePath(), 'r')) !== false) {
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF") {
                rewind($handle);
            }
            fgetcsv($handle, 0, ',', '"', '\\');
            while (($row = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                $all[] = $row;
            }
            fclose($handle);
        }

        return [
            'headers' => self::HEADERS,
            'contact_headers' => self::CONTACT_HEADERS,
            'career_headers' => self::CAREER_HEADERS,
            'contact' => $contactRows,
            'career' => $careerRows,
            'all' => $all,
        ];
    }

    /**
     * Generate a CSV file filtered by type (contact, career, or all) and return its path.
     */
    public static function generateFilteredCsv(string $type = 'all'): string
    {
        $grouped = self::readGrouped();
        $type = in_array($type, ['contact', 'career', 'all'], true) ? $type : 'all';

        if ($type === 'all') {
            return self::filePath();
        }

        $path = storage_path('app/leads/leads_' . $type . '.csv');
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $headers = $type === 'contact' ? $grouped['contact_headers'] : $grouped['career_headers'];

        $handle = fopen($path, 'w');
        if ($handle !== false) {
            if (flock($handle, LOCK_EX)) {
                fwrite($handle, "\xEF\xBB\xBF");
                fputcsv($handle, $headers, ',', '"', '\\');
                foreach ($grouped[$type] as $row) {
                    fputcsv($handle, $row, ',', '"', '\\');
                }
                flock($handle, LOCK_UN);
            }
            fclose($handle);
        }

        return $path;
    }

    /**
     * Generate a multi-tab .xlsx workbook with Sheet 1: "Contact Us" and Sheet 2: "Career".
     */
    public static function generateTabbedXlsx(): string
    {
        $grouped = self::readGrouped();
        $path = storage_path('app/leads/all_leads.xlsx');
        $dir = dirname($path);

        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        if (file_exists($path)) {
            @unlink($path);
        }

        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create XLSX file at ' . $path);
        }

        $sheet1Xml = self::buildWorksheetXml($grouped['contact_headers'], $grouped['contact']);
        $sheet2Xml = self::buildWorksheetXml($grouped['career_headers'], $grouped['career']);

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::rootRelsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1Xml);
        $zip->addFromString('xl/worksheets/sheet2.xml', $sheet2Xml);
        $zip->close();

        return $path;
    }

    protected static function buildWorksheetXml(array $headers, array $rows): string
    {
        $allRows = array_merge([$headers], $rows);
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>';

        foreach ($allRows as $rowIndex => $row) {
            $excelRow = $rowIndex + 1;
            $styleAttr = $rowIndex === 0 ? ' s="1"' : '';
            $xml .= '<row r="' . $excelRow . '">';

            foreach (array_values($row) as $colIndex => $value) {
                $cellRef = self::columnLetter($colIndex) . $excelRow;
                $escaped = htmlspecialchars((string) $value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $xml .= '<c r="' . $cellRef . '" t="inlineStr"' . $styleAttr . '>'
                    . '<is><t xml:space="preserve">' . $escaped . '</t></is>'
                    . '</c>';
            }

            $xml .= '</row>';
        }

        $xml .= '</sheetData></worksheet>';

        return $xml;
    }

    protected static function columnLetter(int $index): string
    {
        $letter = '';
        while ($index >= 0) {
            $letter = chr(65 + ($index % 26)) . $letter;
            $index = intdiv($index, 26) - 1;
        }
        return $letter;
    }

    protected static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    protected static function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    protected static function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Contact Us" sheetId="1" r:id="rId1"/>'
            . '<sheet name="Career" sheetId="2" r:id="rId2"/>'
            . '</sheets>'
            . '</workbook>';
    }

    protected static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    protected static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1F2937"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';
    }
}
