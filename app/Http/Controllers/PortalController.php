<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyPosition;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalController extends Controller
{
    public function home()
    {
        if (Auth::check() && Auth::user()->role === 'hr_manager') {
            return redirect()->route('applications.view');
        }

        $latestApp = Auth::check()
            ? JobApplication::with('company')->where('user_id', Auth::id())->latest()->first()
            : null;

        return view('practical1', compact('latestApp'));
    }

    public function aboutUs(Request $request)
    {
        if (Auth::check() && Auth::user()->role === 'hr_manager') {
            return redirect()->route('applications.view');
        }

        $rollId = $request->get('id');
        return view('practical2', compact('rollId'));
    }

    public function calculator()
    {
        if (Auth::check() && Auth::user()->role === 'hr_manager') {
            return redirect()->route('applications.view');
        }

        return view('practical4');
    }

    public function applicationForm(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role === 'hr_manager') {
            return redirect()->route('applications.view');
        }

        $editApp = null;
        if ($request->has('edit_id')) {
            $editApp = JobApplication::where('id', $request->edit_id)
                ->where('user_id', Auth::id())
                ->first();
        }

        // Load companies and filter positions that still have remaining vacancies (> 0)
        $companies = Company::with(['positions' => function ($q) {
            $q->orderBy('title');
        }])->get()->map(function ($company) use ($editApp) {
            $filtered = $company->positions->filter(function ($pos) use ($company, $editApp) {
                $isCurrentEditPos = $editApp && $editApp->company_id == $company->id && $editApp->position === $pos->title;
                return $pos->remaining_vacancies > 0 || $isCurrentEditPos;
            })->values();

            $company->setRelation('positions', $filtered);
            return $company;
        });

        return view('practical3', compact('companies', 'editApp'));
    }

    public function saveApplication(Request $request)
    {
        if (!Auth::check() || Auth::user()->role === 'hr_manager') {
            return response()->json(['status' => 'error', 'message' => 'Only candidates can submit applications.'], 403);
        }

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'fullName' => 'required|string|min:3',
            'dob' => 'required|date',
            'gender' => 'required',
            'email' => 'required|email',
            'mobile' => 'required|digits:10',
            'city' => 'required',
            'address' => 'required|min:10',
            'qualification' => 'required',
            'passingYear' => 'required|integer',
            'college' => 'required',
            'percentage' => 'required|numeric',
            'position' => 'required|string',
            'experience' => 'required|numeric',
            'expectedSalary' => 'required|numeric',
            'skills' => 'required',
            'coverLetter' => 'required|min:50',
            'resume' => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        $appId = $request->input('app_id');
        $app = $appId ? JobApplication::where('id', $appId)->where('user_id', Auth::id())->first() : new JobApplication();

        $resumePath = $app->resume_path ?? '';
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $filename = 'resume_' . Auth::id() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/resumes'), $filename);
            $resumePath = 'uploads/resumes/' . $filename;
        } elseif (empty($resumePath)) {
            return response()->json(['status' => 'error', 'message' => 'Resume file is required.'], 422);
        }

        $app->fill([
            'user_id' => Auth::id(),
            'company_id' => $request->company_id,
            'full_name' => $request->fullName,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'city' => $request->city,
            'address' => $request->address,
            'qualification' => $request->qualification,
            'passing_year' => $request->passingYear,
            'college' => $request->college,
            'percentage' => $request->percentage,
            'position' => $request->position,
            'experience' => $request->experience,
            'expected_salary' => $request->expectedSalary,
            'skills' => $request->skills,
            'cover_letter' => $request->coverLetter,
            'resume_path' => $resumePath,
        ]);
        $app->save();

        return response()->json([
            'status' => 'success',
            'message' => $appId ? 'Application updated successfully!' : 'Application submitted successfully!'
        ]);
    }

    public function viewApplications(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $companies = Company::with('hrManager')->get();
        $selectedCompanyId = $request->get('company_id');
        $statusFilter = $request->get('status');
        $selectedStatuses = (array) $request->input('statuses', []);
        $positionFilter = $request->get('position');
        $searchQuery = trim($request->get('search', ''));

        $baseQuery = JobApplication::query();
        $companyPositions = collect();

        if ($user->role === 'hr_manager') {
            $baseQuery->where('company_id', $user->company_id);
            $activeCompany = Company::with('hrManager')->find($user->company_id);
            $companyPositions = CompanyPosition::where('company_id', $user->company_id)->orderBy('title')->get();
            $positionsList = $companyPositions->pluck('title')->toArray();
        } else {
            $baseQuery->where('user_id', $user->id);
            $activeCompany = $selectedCompanyId ? Company::with('hrManager')->find($selectedCompanyId) : null;
            $positionsList = CompanyPosition::distinct()->pluck('title')->toArray();
        }

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->whereIn('status', ['Submitted', 'Under Review'])->count(),
            'shortlisted' => (clone $baseQuery)->where('status', 'Shortlisted for Interview')->count(),
            'selected' => (clone $baseQuery)->where('status', 'Selected')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'Rejected')->count(),
        ];

        $query = (clone $baseQuery)->with(['company.hrManager', 'user'])->latest();

        if ($user->role !== 'hr_manager' && $selectedCompanyId) {
            $query->where('company_id', $selectedCompanyId);
        }

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        } elseif (!empty($selectedStatuses)) {
            $query->whereIn('status', $selectedStatuses);
        }

        if ($positionFilter) {
            $query->where('position', $positionFilter);
        }

        if ($searchQuery !== '') {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('full_name', 'like', "%{$searchQuery}%")
                  ->orWhere('email', 'like', "%{$searchQuery}%")
                  ->orWhere('skills', 'like', "%{$searchQuery}%")
                  ->orWhere('city', 'like', "%{$searchQuery}%");
            });
        }

        $applications = $query->paginate(10)->withQueryString();

        return view('view_application', compact(
            'applications', 'companies', 'selectedCompanyId', 'activeCompany',
            'statusFilter', 'selectedStatuses', 'positionFilter', 'searchQuery',
            'stats', 'positionsList', 'companyPositions'
        ));
    }

    public function updateApplicationStatus(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->role !== 'hr_manager') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'status' => 'required|in:Submitted,Under Review,Shortlisted for Interview,Selected,Rejected'
        ]);

        $app = JobApplication::where('id', $id)
            ->where('company_id', $user->company_id)
            ->firstOrFail();

        // Check remaining vacancies before marking a candidate as Selected
        if ($request->status === 'Selected' && $app->status !== 'Selected') {
            $positionObj = CompanyPosition::where('company_id', $user->company_id)
                ->where('title', $app->position)
                ->first();

            if ($positionObj && $positionObj->remaining_vacancies <= 0) {
                return redirect()->back()->with('error', "Cannot select {$app->full_name}: 0 remaining vacancies left for '{$app->position}'. Increase total vacancies first.");
            }
        }

        $app->status = $request->status;
        $app->save();

        return redirect()->back()->with('success', "Application #{$app->id} ({$app->full_name}) status updated to '{$app->status}'.");
    }

    public function deleteApplication($id)
    {
        $user = Auth::user();
        $query = JobApplication::where('id', $id);

        if ($user->role === 'hr_manager') {
            $query->where('company_id', $user->company_id);
        } else {
            $query->where('user_id', $user->id);
        }

        $query->firstOrFail()->delete();

        return redirect()->route('applications.view')->with('success', 'Application deleted successfully.');
    }

    // ================= HR POSITION, VACANCY & REQUIRED SKILLS CRUD =================

    public function storePosition(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'hr_manager') {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:100',
            'vacancies' => 'required|integer|min:1|max:500',
            'required_skills' => 'required|string|max:255',
        ]);

        CompanyPosition::create([
            'company_id' => $user->company_id,
            'title' => trim($request->title),
            'vacancies' => (int) $request->vacancies,
            'required_skills' => trim($request->required_skills),
        ]);

        return redirect()->back()->with('success', "Position '{$request->title}' ({$request->vacancies} vacancies) added!");
    }

    public function updatePosition(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->role !== 'hr_manager') {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:100',
            'vacancies' => 'required|integer|min:0|max:500',
            'required_skills' => 'required|string|max:255',
        ]);

        $pos = CompanyPosition::where('id', $id)
            ->where('company_id', $user->company_id)
            ->firstOrFail();

        $pos->update([
            'title' => trim($request->title),
            'vacancies' => (int) $request->vacancies,
            'required_skills' => trim($request->required_skills),
        ]);

        return redirect()->back()->with('success', "Position '{$pos->title}' updated!");
    }

    public function deletePosition($id)
    {
        $user = Auth::user();
        if ($user->role !== 'hr_manager') {
            abort(403);
        }

        $pos = CompanyPosition::where('id', $id)
            ->where('company_id', $user->company_id)
            ->firstOrFail();

        $title = $pos->title;
        $pos->delete();

        return redirect()->back()->with('success', "Position '{$title}' deleted.");
    }
}