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

    // View combined Contact & Career leads sheet in browser with tabs
    public function viewCsv()
    {
        $grouped = LeadCsvService::readGrouped();

        return view('admin.enquiry.csv-view', [
            'headers' => $grouped['headers'],
            'contactHeaders' => $grouped['contact_headers'],
            'careerHeaders' => $grouped['career_headers'],
            'contactRows' => $grouped['contact'],
            'careerRows' => $grouped['career'],
            'allRows' => $grouped['all'],
        ]);
    }

    // View tabbed leads sheet (default) or download .xlsx / .csv
    public function exportCsv(Request $request)
    {
        $download = $request->query('download');

        if ($download === 'xlsx') {
            $path = LeadCsvService::generateTabbedXlsx();

            return response()->download($path, 'all_leads_' . date('Y-m-d') . '.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        if ($download === 'csv' || $request->boolean('download')) {
            $type = $request->query('type', 'all');
            $path = LeadCsvService::generateFilteredCsv($type);
            $filename = ($type === 'all' ? 'all_leads_' : 'leads_' . $type . '_') . date('Y-m-d') . '.csv';

            return response()->download($path, $filename, [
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
