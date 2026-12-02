@extends('layouts.app')

@section('title', 'Job Application - GMCA Portal')
@section('header_title', 'Job Portal Management System')

@section('extra_css')
    .form-table { border-collapse: collapse; margin: 15px auto; width: 80%; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; }
    .form-table td { padding: 8px 12px; }
    .section-header { background: #f1f5f9; font-weight: bold; color: #1e3c72; padding: 8px 12px; border-left: 4px solid #2a5298; }
    .btn-style { padding: 7px 18px; font-weight: bold; cursor: pointer; }
    .skill-pill { display: inline-flex; align-items: center; gap: 5px; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 4px; padding: 4px 10px; margin: 3px 5px 3px 0; font-size: 13px; cursor: pointer; }
@endsection

@section('content')
<tr valign="top">
    <td colspan="3" style="padding: 25px 20px;">
        <div align="center">
            <h2>{{ $editApp ? 'Update Job Application' : 'Career Application Form' }}</h2>
            <p style="color: #555;">Applying as: <b>{{ auth()->user()->username }}</b></p>
        </div>

        <form id="jobApplicationForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="app_id" value="{{ $editApp->id ?? '' }}">

            <table class="form-table">
                <tr><td colspan="2" class="section-header">0. Select Target Company</td></tr>
                <tr>
                    <td width="30%">Company / Portal Branch:</td>
                    <td>
                        <select name="company_id" id="companySelect" onchange="updatePositionsDropdown()" required style="padding:6px; width:340px;">
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}" {{ ($editApp && $editApp->company_id == $comp->id) ? 'selected' : '' }}>
                                    {{ $comp->name }} ({{ $comp->location }})
                                </option>
                            @endforeach
                        </select>
                    </td>
                </tr>

                <tr><td colspan="2" class="section-header">1. Personal Information</td></tr>
                <tr><td>Full Name:</td><td><input type="text" name="fullName" size="35" value="{{ $editApp->full_name ?? auth()->user()->full_name }}" required></td></tr>
                <tr><td>Date of Birth:</td><td><input type="date" name="dob" value="{{ $editApp->dob ?? '' }}" required></td></tr>
                <tr>
                    <td>Gender:</td>
                    <td>
                        <select name="gender" required>
                            <option value="male" {{ ($editApp && $editApp->gender == 'male') ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ ($editApp && $editApp->gender == 'female') ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ ($editApp && $editApp->gender == 'other') ? 'selected' : '' }}>Other</option>
                        </select>
                    </td>
                </tr>

                <tr><td colspan="2" class="section-header">2. Contact Information</td></tr>
                <tr><td>Email Address:</td><td><input type="email" name="email" size="35" value="{{ $editApp->email ?? auth()->user()->email }}" required></td></tr>
                <tr><td>Mobile Number:</td><td><input type="tel" name="mobile" maxlength="10" value="{{ $editApp->mobile ?? '' }}" required></td></tr>
                <tr><td>City:</td><td><input type="text" name="city" size="35" value="{{ $editApp->city ?? '' }}" required></td></tr>
                <tr><td>Full Address:</td><td><textarea name="address" rows="3" cols="36" required>{{ $editApp->address ?? '' }}</textarea></td></tr>

                <tr><td colspan="2" class="section-header">3. Educational Details</td></tr>
                <tr>
                    <td>Highest Qualification:</td>
                    <td>
                        <select name="qualification" required>
                            @foreach(['12th','diploma','bca','bsc','btech','mca','other'] as $q)
                                <option value="{{ $q }}" {{ ($editApp && $editApp->qualification == $q) ? 'selected' : '' }}>{{ strtoupper($q) }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr><td>Passing Year:</td><td><input type="number" name="passingYear" value="{{ $editApp->passing_year ?? 2026 }}" required></td></tr>
                <tr><td>College / University:</td><td><input type="text" name="college" size="35" value="{{ $editApp->college ?? 'Government MCA College, Maninagar' }}" required></td></tr>
                <tr><td>Percentage / CGPA:</td><td><input type="number" name="percentage" step="0.01" value="{{ $editApp->percentage ?? '' }}" required></td></tr>

                <tr><td colspan="2" class="section-header">4. Job Preferences (Live Company Positions &amp; Remaining Vacancies)</td></tr>
                <tr>
                    <td>Position Applying For:</td>
                    <td>
                        <select name="position" id="positionSelect" onchange="updateSkillsForPosition()" required style="padding:6px; width:340px;"></select>
                        <div id="vacancyBadge" style="margin-top: 5px; font-size: 12.5px; color: #059669; font-weight: bold;"></div>
                    </td>
                </tr>
                <tr><td>Experience (Years):</td><td><input type="number" name="experience" step="0.1" value="{{ $editApp->experience ?? 0 }}" required></td></tr>
                <tr><td>Expected Salary (₹/year):</td><td><input type="number" name="expectedSalary" value="{{ $editApp->expected_salary ?? '' }}" required></td></tr>

                <tr><td colspan="2" class="section-header">5. Technical Skills (According to Selected Position) &amp; Documents</td></tr>
                <tr>
                    <td>Required Skills for Role:</td>
                    <td>
                        <div id="dynamicSkillsContainer"></div>
                        <small style="color: #64748b; display: block; margin-top: 4px;">Select the skills you possess for this position.</small>
                    </td>
                </tr>
                <tr><td>Cover Letter (min 50 chars):</td><td><textarea name="coverLetter" rows="4" cols="36" required>{{ $editApp->cover_letter ?? '' }}</textarea></td></tr>
                <tr><td>Upload Resume (PDF/DOC):</td><td><input type="file" name="resume" accept=".pdf,.doc,.docx"></td></tr>

                <tr align="center">
                    <td colspan="2" style="padding-top: 15px;">
                        <input type="reset" value="Reset Form" class="btn-style"> &nbsp;&nbsp;
                        <input type="submit" id="submitBtn" value="{{ $editApp ? 'Update Application' : 'Submit Application' }}" class="btn-style">
                    </td>
                </tr>
            </table>
        </form>
        <div id="formMessage" style="margin:15px auto; width:80%; padding:10px; font-weight:bold; text-align:center; display:none;"></div>
    </td>
</tr>
@endsection

@section('body_scripts')
@php
    $savedSkillsArray = $editApp ? array_map('trim', explode(',', $editApp->skills)) : [];
@endphp
<script>
const companiesData = @json($companies);
const savedPosition = @json($editApp->position ?? '');
const savedSkills = @json($savedSkillsArray);

function updatePositionsDropdown() {
    const compId = Number(document.getElementById('companySelect').value);
    const posSelect = document.getElementById('positionSelect');
    const company = companiesData.find(c => Number(c.id) === compId);

    posSelect.innerHTML = '';

    if (company && company.positions && company.positions.length > 0) {
        company.positions.forEach(p => {
            const remVac = Number(p.remaining_vacancies ?? p.vacancies);
            const opt = document.createElement('option');
            opt.value = p.title;
            opt.dataset.vacancies = remVac;
            opt.dataset.totalVacancies = p.vacancies;
            opt.dataset.skills = p.required_skills || 'HTML, CSS, JavaScript, SQL';
            opt.textContent = `${p.title} (${remVac} Remaining Vacancies)`;
            if (savedPosition && savedPosition === p.title) {
                opt.selected = true;
            }
            posSelect.appendChild(opt);
        });
    } else {
        const opt = document.createElement('option');
        opt.value = '';
        opt.textContent = 'No open positions currently';
        posSelect.appendChild(opt);
    }

    updateSkillsForPosition();
}

function updateSkillsForPosition() {
    const posSelect = document.getElementById('positionSelect');
    const selected = posSelect.options[posSelect.selectedIndex];
    const badge = document.getElementById('vacancyBadge');
    const skillsBox = document.getElementById('dynamicSkillsContainer');

    skillsBox.innerHTML = '';

    if (selected && selected.value) {
        const vac = Number(selected.dataset.vacancies || 0);
        const tot = Number(selected.dataset.totalVacancies || vac);
        badge.textContent = `✓ Live Availability: ${vac} of ${tot} Vacanc${vac === 1 ? 'y' : 'ies'} remaining for ${selected.value}`;

        const skillsArr = (selected.dataset.skills || '').split(',').map(s => s.trim()).filter(Boolean);
        skillsArr.forEach(sk => {
            const isChecked = savedSkills.includes(sk) ? 'checked' : '';
            const label = document.createElement('label');
            label.className = 'skill-pill';
            label.innerHTML = `<input type="checkbox" name="skill_cb" value="${sk}" ${isChecked}> ${sk}`;
            skillsBox.appendChild(label);
        });
    } else {
        badge.textContent = '';
        skillsBox.innerHTML = '<span style="color:#dc2626; font-size:13px;">No skills available.</span>';
    }
}

window.addEventListener('DOMContentLoaded', updatePositionsDropdown);

document.getElementById('jobApplicationForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const msg = document.getElementById('formMessage');
    const skills = Array.from(document.querySelectorAll("input[name='skill_cb']:checked")).map(c => c.value).join(', ');

    if (!skills) {
        msg.style.display = 'block';
        msg.style.background = '#fef2f2';
        msg.style.color = '#991b1b';
        msg.textContent = 'Please select at least one required technical skill.';
        return;
    }

    const formData = new FormData(this);
    formData.set('skills', skills);

    const res = await fetch("{{ route('application.save') }}", {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
        body: formData
    });
    const data = await res.json();
    msg.style.display = 'block';
    if (res.ok && data.status === 'success') {
        msg.style.background = '#ecfdf5'; msg.style.color = '#065f46';
        msg.textContent = data.message;
        setTimeout(() => window.location.href = "{{ route('applications.view') }}", 1000);
    } else {
        msg.style.background = '#fef2f2'; msg.style.color = '#991b1b';
        msg.textContent = data.message || 'Please check all fields (Cover letter min 50 chars, 10-digit mobile, resume required).';
    }
});
</script>
@endsection