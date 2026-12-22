<?php

namespace App\Http\Controllers\admin\form;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Services\LeadCsvService;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    
    // List all enquiries
    public function index()
    {
        $enquiries = Enquiry::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.enquiry.index', compact('enquiries'));
    }

    // View combined Contact & Career leads CSV in browser as a table
    public function viewCsv()
    {
        $path = LeadCsvService::rebuildFromDatabase();
        $headers = [];
        $rows = [];

        if (($handle = fopen($path, 'r')) !== false) {
            // Strip UTF-8 BOM if present
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF") {
                rewind($handle);
            }

            $headers = fgetcsv($handle, 0, ',', '"', '\\') ?: [];
            while (($row = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                $rows[] = $row;
            }
            fclose($handle);
        }

        return view('admin.enquiry.csv-view', compact('headers', 'rows'));
    }

    // Download or view combined Contact & Career leads CSV
    public function exportCsv(Request $request)
    {
        if ($request->boolean('download')) {
            $path = LeadCsvService::rebuildFromDatabase();

            return response()->download($path, 'all_leads_' . date('Y-m-d') . '.csv', [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        return $this->viewCsv();
    }

    // Delete a specific enquiry
    public function destroy($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();
        return redirect()->route('enquiries.index')->with('msg', 'Enquiry deleted successfully.');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

 
}
