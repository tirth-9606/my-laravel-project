@extends('layouts.app')

@section('title', auth()->user()->role === 'hr_manager' ? 'HR Recruitment Panel - GMCA Portal' : 'My Applications - GMCA Portal')

@section('extra_css')
    /* Shared & User Styles */
    .application-card { margin: 18px auto; width: 92%; max-width: 1120px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 3px 9px rgba(0,0,0,0.08); padding: 20px; text-align: left; }
    .card-heading { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; align-items: center; border-bottom: 2px solid #2a5298; padding-bottom: 10px; }
    .card-heading h2 { margin: 0; color: #1e3c72; font-size: 20px; }

    .user-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    .user-table th, .user-table td { padding: 10px 14px; border-bottom: 1px solid #e2e8f0; text-align: left; vertical-align: middle; font-size: 14px; }
    .user-table th { background: #f1f5f9; color: #1e3c72; font-weight: bold; }
    .user-table tr:hover { background-color: #f8fafc; }

    .detail-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    .detail-table th, .detail-table td { padding: 10px 14px; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 14px; }
    .detail-table th { background: #f1f5f9; color: #1e3c72; width: 28%; font-weight: bold; }

    .btn-sm { border: 0; border-radius: 4px; padding: 6px 10px; cursor: pointer; font-weight: bold; margin: 2px; text-decoration: none; display: inline-block; font-size: 12px; }
    .btn-view { background: #2a5298; color: white; }
    .btn-edit { background: #0284c7; color: white; }
    .btn-save { background: #059669; color: white; }
    .btn-del { background: #dc2626; color: white; }
    .btn-back { background: #64748b; color: white; }
    .action-btn { background: #2a5298; color: #fff; padding: 8px 18px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block; margin: 6px; cursor: pointer; border: 0; font-size: 14px; }
    .new-btn { background: #059669; }

    .status-cb-group { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; background: #f8fafc; padding: 5px 10px; border: 1px solid #cbd5e1; border-radius: 4px; }
    .status-cb-label { font-size: 12.5px; color: #1e293b; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; margin: 0; font-weight: 600; }

    .badge-status { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; display: inline-block; color: #fff; background: #059669; }
    .st-Submitted { background: #059669; }
    .st-UnderReview { background: #d97706; }
    .st-ShortlistedforInterview { background: #0284c7; }
    .st-Selected { background: #16a34a; }
    .st-Rejected { background: #dc2626; }

    /* HR Admin Specific Styles */
    .portal-card { margin: 16px auto; width: 95%; max-width: 1220px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 3px 10px rgba(0,0,0,0.07); padding: 18px 20px; }
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(185px, 1fr)); gap: 14px; width: 95%; max-width: 1220px; margin: 16px auto; }
    .stat-box { background: #ffffff; border-radius: 8px; padding: 14px 16px; border: 1px solid #e2e8f0; border-top: 4px solid #2a5298; box-shadow: 0 2px 6px rgba(0,0,0,0.06); text-decoration: none; display: block; transition: transform 0.15s ease; }
    .stat-box:hover { transform: translateY(-2px); }
    .stat-title { font-size: 12px; font-weight: bold; color: #64748b; text-transform: uppercase; }
    .stat-num { font-size: 26px; font-weight: bold; color: #1e3c72; margin-top: 4px; }
    .stat-sub { font-size: 11px; color: #475569; margin-top: 2px; }
    .filter-bar { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; justify-content: space-between; }
    .filter-input { padding: 6px 10px; border: 1px solid #94a3b8; border-radius: 4px; font-size: 13px; }
    .btn-filter { background: #1e3c72; color: #fff; border: none; padding: 6px 14px; border-radius: 4px; font-weight: bold; font-size: 13px; cursor: pointer; }
    .btn-reset { background: #e2e8f0; color: #1e293b; text-decoration: none; padding: 6px 12px; border-radius: 4px; font-weight: bold; font-size: 13px; }
    .admin-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    .admin-table th, .admin-table td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 13px; vertical-align: middle; }
    .admin-table th { background: #1e3c72; color: #ffffff; font-weight: bold; }
    .admin-table tr:hover { background-color: #f8fafc; }
    .pos-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    .pos-table th, .pos-table td { padding: 8px 10px; border: 1px solid #cbd5e1; font-size: 13px; }
    .pos-table th { background: #f1f5f9; color: #1e3c72; }
    .pill-count { display: inline-block; padding: 4px 10px; border-radius: 12px; font-weight: bold; font-size: 12.5px; }
@endsection

@section('content')
@php
    $isHr = auth()->user()->role === 'hr_manager';
    $statusOptions = ['Under Review', 'Shortlisted for Interview', 'Selected', 'Rejected'];
    $allStatusCheckboxes = ['Submitted', 'Under Review', 'Shortlisted for Interview', 'Selected', 'Rejected'];
@endphp

<tr valign="top">
    <td colspan="3" align="center" style="padding: 15px 10px;">
        @if(session('success'))
            <div style="padding: 12px; background: #dcfce7; border: 1px solid #86efac; color: #166534; border-radius: 6px; width: 95%; max-width: 1220px; margin-bottom: 15px; font-weight: bold;">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="padding: 12px; background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; border-radius: 6px; width: 95%; max-width: 1220px; margin-bottom: 15px; font-weight: bold;">
                ⚠ {{ session('error') }}
            </div>
        @endif

        <!-- SHARED DETAIL VIEW SECTION -->
        <div id="detailSection" class="application-card" style="display: none;">
            <div class="card-heading">
                <h2>Application Details</h2>
                <button type="button" onclick="closeDossier()" class="btn-sm btn-back">← Back to List</button>
            </div>
            <table class="detail-table" id="dossierTable"></table>
            <div style="text-align: center; margin-top: 16px;">
                <button type="button" onclick="closeDossier()" class="action-btn btn-back">← Back to List</button>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- 1. HR MANAGER (ADMIN) VIEW                                -->
        <!-- ========================================================= -->
        @if($isHr)
        <div id="listSection">
            <div class="portal-card" style="background: linear-gradient(to right, #fff7ed, #eff6ff); border-left: 5px solid orange; text-align: left; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px;">
                <div>
                    <h2 style="margin: 0; color: #1e3c72; font-size: 22px;">
                        {{ ($activeCompany->name ?? 'Company') }} — HR Recruitment Control Panel
                    </h2>
                    <p style="margin: 4px 0 0 0; color: #475569; font-size: 13px;">
                        <b>Company Location:</b> {{ $activeCompany->location ?? '-' }} |
                        <b>Industry:</b> {{ $activeCompany->industry ?? '-' }} |
                        <b>HR Admin:</b> {{ auth()->user()->full_name }}
                    </p>
                </div>
                <button type="button" onclick="togglePositionsBox()" class="action-btn" style="background: #1e3c72; margin: 0;">
                    ⚙ Manage Positions, Vacancies &amp; Skills ({{ $companyPositions->count() }})
                </button>
            </div>

            <!-- HR POSITION, VACANCY & REQUIRED SKILLS MANAGEMENT CARD -->
            <div id="positionsManagerCard" class="portal-card" style="text-align: left; border-top: 4px solid #0284c7; display: none;">
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">
                    <div>
                        <h3 style="margin: 0; color: #1e3c72; font-size: 18px;">Open Job Positions, Vacancies &amp; Required Skills ({{ $activeCompany->name }})</h3>
                        <small style="color: #64748b;">Selecting a candidate automatically reduces Remaining Vacancies and updates the Candidate Application Form live.</small>
                    </div>
                    <button type="button" onclick="togglePositionsBox()" class="btn-sm btn-back">Hide ✕</button>
                </div>

                <!-- Add New Position Form -->
                <form action="{{ route('positions.store') }}" method="POST" style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 14px; background: #eff6ff; padding: 10px 14px; border-radius: 6px; border: 1px solid #bfdbfe;">
                    @csrf
                    <b style="color: #1e3c72; font-size: 13px;">+ Add New Position:</b>
                    <input type="text" name="title" placeholder="Position Title (e.g. Laravel Developer)" required class="filter-input" style="width: 220px;">
                    <input type="number" name="vacancies" placeholder="Vacancies" min="1" max="500" required class="filter-input" style="width: 110px;">
                    <input type="text" name="required_skills" placeholder="Required Skills (e.g. PHP, Laravel, MySQL, Git)" required class="filter-input" style="width: 340px;">
                    <button type="submit" class="btn-sm btn-save" style="padding: 7px 14px; font-size: 13px;">Add Position</button>
                </form>

                <!-- Existing Positions Table with Selected & Remaining Vacancies -->
                <div style="overflow-x: auto;">
                    <table class="pos-table">
                        <thead>
                            <tr>
                                <th style="width: 21%;">Position Title</th>
                                <th style="width: 10%; text-align: center;">Total Vacancies</th>
                                <th style="width: 12%; text-align: center;">Selected Candidates</th>
                                <th style="width: 12%; text-align: center;">Remaining Vacancies</th>
                                <th style="width: 32%;">Required Technical Skills (Comma Separated)</th>
                                <th style="width: 13%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($companyPositions as $pos)
                                <tr>
                                    <form action="{{ route('positions.update', $pos->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <td>
                                            <input type="text" name="title" value="{{ $pos->title }}" required style="width: 100%; padding: 5px 8px; border: 1px solid #cbd5e1; border-radius: 4px; font-weight: bold; color: #1e3c72;">
                                        </td>
                                        <td style="text-align: center;">
                                            <input type="number" name="vacancies" value="{{ $pos->vacancies }}" min="0" max="500" required style="width: 72px; padding: 5px 6px; border: 1px solid #cbd5e1; border-radius: 4px; text-align: center; font-weight: bold;">
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="pill-count" style="background: #dbeafe; color: #1e40af;">
                                                {{ $pos->selected_count }}
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            @if($pos->remaining_vacancies > 0)
                                                <span class="pill-count" style="background: #dcfce7; color: #166534;">
                                                    {{ $pos->remaining_vacancies }} Left
                                                </span>
                                            @else
                                                <span class="pill-count" style="background: #fee2e2; color: #991b1b;">
                                                    0 (Full)
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <input type="text" name="required_skills" value="{{ $pos->required_skills }}" required style="width: 100%; padding: 5px 8px; border: 1px solid #cbd5e1; border-radius: 4px;">
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <button type="submit" class="btn-sm btn-edit">Save</button>
                                    </form>
                                            <form action="{{ route('positions.delete', $pos->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete position {{ $pos->title }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn-sm btn-del">Delete</button>
                                            </form>
                                        </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Interactive Summary Cards -->
            <div class="stats-grid">
                <a href="{{ route('applications.view') }}" class="stat-box" style="border-top-color: #1e3c72;">
                    <div class="stat-title">Total Applications</div>
                    <div class="stat-num">{{ $stats['total'] }}</div>
                    <div class="stat-sub">Click to view all</div>
                </a>
                <a href="{{ route('applications.view', ['status' => 'Under Review']) }}" class="stat-box" style="border-top-color: #f59e0b;">
                    <div class="stat-title">Under Review</div>
                    <div class="stat-num" style="color: #d97706;">{{ $stats['pending'] }}</div>
                    <div class="stat-sub">Submitted &amp; Under Review</div>
                </a>
                <a href="{{ route('applications.view', ['status' => 'Shortlisted for Interview']) }}" class="stat-box" style="border-top-color: #0284c7;">
                    <div class="stat-title">Shortlisted for Interview</div>
                    <div class="stat-num" style="color: #0284c7;">{{ $stats['shortlisted'] }}</div>
                    <div class="stat-sub">Interview round</div>
                </a>
                <a href="{{ route('applications.view', ['status' => 'Selected']) }}" class="stat-box" style="border-top-color: #059669;">
                    <div class="stat-title">Selected Candidates</div>
                    <div class="stat-num" style="color: #059669;">{{ $stats['selected'] }}</div>
                    <div class="stat-sub">Offer stage</div>
                </a>
                <a href="{{ route('applications.view', ['status' => 'Rejected']) }}" class="stat-box" style="border-top-color: #dc2626;">
                    <div class="stat-title">Rejected</div>
                    <div class="stat-num" style="color: #dc2626;">{{ $stats['rejected'] }}</div>
                    <div class="stat-sub">Closed applications</div>
                </a>
            </div>

            <!-- Search & Filter Bar -->
            <div class="portal-card" style="background: #f1f5f9; text-align: left;">
                <form method="GET" action="{{ route('applications.view') }}" class="filter-bar">
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                        <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search candidate, skill, city..." class="filter-input" style="width: 220px;">

                        <select name="position" class="filter-input">
                            <option value="">-- All Company Positions --</option>
                            @foreach($positionsList as $pos)
                                <option value="{{ $pos }}" {{ $positionFilter == $pos ? 'selected' : '' }}>{{ $pos }}</option>
                            @endforeach
                        </select>

                        <select name="status" class="filter-input">
                            <option value="">-- All Statuses --</option>
                            @foreach($allStatusCheckboxes as $st)
                                <option value="{{ $st }}" {{ $statusFilter == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn-filter">Search / Filter</button>
                        <a href="{{ route('applications.view') }}" class="btn-reset">Reset</a>
                    </div>

                    <div style="font-size: 13px; color: #1e3c72; font-weight: bold;">
                        Showing {{ $applications->firstItem() ?? 0 }}–{{ $applications->lastItem() ?? 0 }} of {{ $applications->total() }} records
                    </div>
                </form>
            </div>

            <div class="portal-card">
                <div style="overflow-x: auto;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Candidate Details</th>
                                <th>Applied Position</th>
                                <th>Qualification &amp; Exp</th>
                                <th>Skills</th>
                                <th>Expected CTC</th>
                                <th>HR Actions</th>
                                <th>Status by Recruitment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $index => $app)
                                <tr>
                                    <td><b>{{ $applications->firstItem() + $index }}</b></td>
                                    <td>
                                        <b>{{ $app->full_name }}</b><br>
                                        <small style="color: #475569;">{{ $app->email }} | {{ $app->mobile }}</small><br>
                                        <small style="color: #64748b;">City: {{ $app->city }}</small>
                                    </td>
                                    <td><b style="color: #0369a1;">{{ $app->position }}</b></td>
                                    <td>
                                        {{ strtoupper($app->qualification) }} ({{ $app->percentage }}%)<br>
                                        <small style="color: #475569;">Exp: {{ $app->experience }} Yr(s)</small>
                                    </td>
                                    <td><small>{{ $app->skills }}</small></td>
                                    <td><b>₹{{ number_format($app->expected_salary) }}</b></td>
                                    <td style="white-space: nowrap;">
                                        <form action="{{ route('application.status', $app->id) }}" method="POST" style="display:inline-block; margin-right: 4px;">
                                            @csrf @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" style="padding: 4px 7px; font-size: 12px; border-radius: 4px; border: 1px solid #0284c7; font-weight: bold; color: #1e3c72;">
                                                <option value="" disabled {{ !in_array($app->status, $statusOptions) ? 'selected' : '' }}>-- Change Status --</option>
                                                @foreach($statusOptions as $st)
                                                    <option value="{{ $st }}" {{ $app->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                                @endforeach
                                            </select>
                                        </form>

                                        <button type="button" class="btn-sm btn-view" onclick='openDossier(@json($app))'>View</button>

                                        <form action="{{ route('application.delete', $app->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this application permanently?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-sm btn-del">Delete</button>
                                        </form>
                                    </td>
                                    <td>
                                        @php $stClass = 'st-' . str_replace(' ', '', $app->status); @endphp
                                        <span class="badge-status {{ $stClass }}">{{ $app->status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" align="center" style="padding: 25px; color: #64748b;">No matching applications found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 20px; display: flex; justify-content: center;">
                    {{ $applications->links() }}
                </div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- 2. CANDIDATE / MEMBER VIEW                                -->
        <!-- ========================================================= -->
        @else
        <div id="listSection">
            <div style="text-align: center; margin: 10px auto 20px;">
                <h2 style="margin-bottom: 6px; color: #1e3c72;">My Job Applications</h2>
                <p style="color: #555; margin-top: 0;">All your submitted job applications are listed below in table format.</p>
                <a href="{{ route('application.form') }}" class="action-btn new-btn">+ Apply for Another Job</a>
            </div>

            <div class="application-card">
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0;">
                    <form method="GET" action="{{ route('applications.view') }}" style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin: 0;">
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <label style="font-size: 13px; font-weight: bold; color: #1e3c72;">Filter by Company:</label>
                            <select name="company_id" onchange="this.form.submit()" style="padding: 5px 10px; border-radius: 4px; border: 1px solid #cbd5e1; font-size: 13px;">
                                <option value="">All Companies ({{ $stats['total'] }})</option>
                                @foreach($companies as $comp)
                                    <option value="{{ $comp->id }}" {{ $selectedCompanyId == $comp->id ? 'selected' : '' }}>
                                        {{ $comp->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="status-cb-group">
                            @foreach($allStatusCheckboxes as $st)
                                <label class="status-cb-label">
                                    <input type="checkbox" name="statuses[]" value="{{ $st }}" onchange="this.form.submit()" {{ in_array($st, $selectedStatuses) ? 'checked' : '' }}>
                                    {{ $st }}
                                </label>
                            @endforeach
                        </div>

                        @if($selectedCompanyId || !empty($selectedStatuses))
                            <a href="{{ route('applications.view') }}" style="font-size: 12px; color: #dc2626; font-weight: bold; text-decoration: underline;">Clear Filters</a>
                        @endif
                    </form>

                    <span style="font-size: 13px; color: #64748b;">
                        Showing: <b>{{ $applications->total() }}</b>
                    </span>
                </div>

                <div style="overflow-x: auto;">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 22%;">Company</th>
                                <th style="width: 19%;">Position</th>
                                <th style="width: 13%;">Expected Salary</th>
                                <th style="width: 13%;">Submitted On</th>
                                <th style="width: 14%;">Actions</th>
                                <th style="width: 14%;">Status by Recruitment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $index => $app)
                                <tr>
                                    <td><b>{{ $applications->firstItem() + $index }}</b></td>
                                    <td><b>{{ $app->company->name ?? '—' }}</b></td>
                                    <td><b>{{ $app->position }}</b></td>
                                    <td>₹{{ number_format($app->expected_salary) }}</td>
                                    <td>{{ $app->created_at->format('d M Y') }}</td>
                                    <td style="white-space: nowrap;">
                                        <button type="button" class="btn-sm btn-view" onclick='openDossier(@json($app))'>View</button>
                                        <a href="{{ route('application.form', ['edit_id' => $app->id]) }}" class="btn-sm btn-edit">Update</a>
                                        <form action="{{ route('application.delete', $app->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this application?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-sm btn-del">Delete</button>
                                        </form>
                                    </td>
                                    <td>
                                        @php $stClass = 'st-' . str_replace(' ', '', $app->status); @endphp
                                        <span class="badge-status {{ $stClass }}">{{ $app->status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" align="center" style="padding: 25px; color: #64748b;">
                                        No job applications found matching your filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 20px; display: flex; justify-content: center;">
                    {{ $applications->links() }}
                </div>
            </div>
        </div>
        @endif
    </td>
</tr>
@endsection

@section('body_scripts')
<script>
function togglePositionsBox() {
    const box = document.getElementById('positionsManagerCard');
    box.style.display = (box.style.display === 'none' || box.style.display === '') ? 'block' : 'none';
}

function openDossier(app) {
    const detailSection = document.getElementById('detailSection');
    const listSection = document.getElementById('listSection');
    const table = document.getElementById('dossierTable');

    table.innerHTML = `
        <tr><th>Application ID</th><td>#${app.id}</td></tr>
        <tr><th>Company</th><td><b>${app.company ? app.company.name : '—'}</b></td></tr>
        <tr><th>Full Name</th><td>${app.full_name}</td></tr>
        <tr><th>Position Applied</th><td><b>${app.position}</b></td></tr>
        <tr><th>Status by Recruitment</th><td><b>${app.status}</b></td></tr>
        <tr><th>Email Address</th><td>${app.email}</td></tr>
        <tr><th>Mobile Number</th><td>${app.mobile}</td></tr>
        <tr><th>Date of Birth</th><td>${app.dob}</td></tr>
        <tr><th>Gender</th><td>${String(app.gender).toUpperCase()}</td></tr>
        <tr><th>City</th><td>${app.city}</td></tr>
        <tr><th>Address</th><td>${app.address}</td></tr>
        <tr><th>Qualification</th><td>${String(app.qualification).toUpperCase()} (${app.passing_year}) — ${app.percentage}%</td></tr>
        <tr><th>College / University</th><td>${app.college}</td></tr>
        <tr><th>Experience</th><td>${app.experience} Year(s)</td></tr>
        <tr><th>Expected Salary</th><td>₹${Number(app.expected_salary).toLocaleString('en-IN')}</td></tr>
        <tr><th>Skills</th><td>${app.skills}</td></tr>
        <tr><th>Cover Letter</th><td style="white-space: pre-wrap;">${app.cover_letter}</td></tr>
        <tr><th>Resume File</th><td><a href="/${app.resume_path}" target="_blank" class="action-btn" style="padding: 4px 10px; font-size: 12px; margin: 0;">📄 View Resume</a></td></tr>
    `;

    listSection.style.display = 'none';
    detailSection.style.display = 'block';
    detailSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function closeDossier() {
    document.getElementById('detailSection').style.display = 'none';
    document.getElementById('listSection').style.display = 'block';
}
</script>
@endsection