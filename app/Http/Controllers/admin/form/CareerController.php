<?php

namespace App\Http\Controllers\admin\form;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use App\Models\CareerJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CareerController extends Controller
{
    /**
     * List all job postings.
     */
    public function index()
    {
        $jobs = CareerJob::withCount('applications')
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.career.jobs.index', compact('jobs'));
    }

    /**
     * Show create job form.
     */
    public function create()
    {
        return view('admin.career.jobs.create');
    }

    /**
     * Store a new job posting.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220|unique:career_jobs,slug',
            'department' => 'nullable|string|max:120',
            'location' => 'nullable|string|max:150',
            'employment_type' => 'nullable|string|max:80',
            'experience_required' => 'nullable|string|max:100',
            'salary_range' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        CareerJob::create($validated);

        return redirect()->route('careers.index')->with('msg', 'Job posting created successfully.');
    }

    /**
     * Show edit job form.
     */
    public function edit($id)
    {
        $job = CareerJob::findOrFail($id);

        return view('admin.career.jobs.edit', compact('job'));
    }

    /**
     * Update a job posting.
     */
    public function update(Request $request, $id)
    {
        $job = CareerJob::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220|unique:career_jobs,slug,' . $job->id,
            'department' => 'nullable|string|max:120',
            'location' => 'nullable|string|max:150',
            'employment_type' => 'nullable|string|max:80',
            'experience_required' => 'nullable|string|max:100',
            'salary_range' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $job->update($validated);

        return redirect()->route('careers.index')->with('msg', 'Job posting updated successfully.');
    }

    /**
     * Delete a job posting.
     */
    public function destroy($id)
    {
        $job = CareerJob::findOrFail($id);
        $job->delete();

        return redirect()->route('careers.index')->with('msg', 'Job posting deleted successfully.');
    }

    /**
     * List all career applications.
     */
    public function applications()
    {
        $applications = CareerApplication::with('job')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.career.index', compact('applications'));
    }

    /**
     * Download stored Resume or Additional Documents.
     */
    public function download($id, string $type)
    {
        $application = CareerApplication::findOrFail($id);
        $path = $type === 'additional' ? $application->additional_documents_path : $application->resume_path;

        if (empty($path) || !Storage::disk('local')->exists($path)) {
            return redirect()->back()->with('msg', 'Requested file not found.');
        }

        return Storage::disk('local')->download($path);
    }

    /**
     * Delete a career application and its stored files.
     */
    public function destroyApplication($id)
    {
        $application = CareerApplication::findOrFail($id);

        if ($application->resume_path && Storage::disk('local')->exists($application->resume_path)) {
            Storage::disk('local')->delete($application->resume_path);
        }

        if ($application->additional_documents_path && Storage::disk('local')->exists($application->additional_documents_path)) {
            Storage::disk('local')->delete($application->additional_documents_path);
        }

        $application->delete();

        return redirect()->route('admin.careers.applications')->with('msg', 'Career application deleted successfully.');
    }
}
