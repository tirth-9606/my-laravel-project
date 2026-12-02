@extends('layouts.app')
@section('title', 'Student Record - GMCA Portal')

@section('extra_css')
    .record-table { border-collapse: collapse; margin: 15px auto; width: 80%; background-color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; }
    .record-table td { padding: 10px 14px; border-bottom: 1px solid #eee; }
    .profile-img { width: 180px; height: 220px; object-fit: cover; border: 2px solid #2a5298; border-radius: 6px; }
@endsection

@section('content')
<tr valign="top" height="480px">
    <td colspan="3" style="padding: 30px 20px;" align="center">
        @if($rollId == '101')
            <h2>Student Details: Abhay Kanani (Roll No: 26GMCA31)</h2>
            <table class="record-table">
                <tr>
                    <td width="220" align="center"><img src="/photo/person1.jpeg" class="profile-img"></td>
                    <td>
                        <table cellpadding="6" width="100%">
                            <tr><td width="35%"><b>Full Name:</b></td><td>Abhay D Kanani</td></tr>
                            <tr><td><b>Current Program:</b></td><td>MCA (Pursuing at GMCA)</td></tr>
                            <tr><td><b>Graduation College:</b></td><td>Kamani Science College, Amreli (66.40%)</td></tr>
                            <tr><td><b>Email / Contact:</b></td><td>abhaykanani07@gmail.com | +91 7211173956</td></tr>
                        </table>
                    </td>
                </tr>
            </table>
        @elseif($rollId == '102')
            <h2>Student Details: Tirth Patel (Roll No: 26GMCA24)</h2>
            <table class="record-table">
                <tr>
                    <td width="220" align="center"><img src="/photo/person2.jpeg" class="profile-img"></td>
                    <td>
                        <table cellpadding="6" width="100%">
                            <tr><td width="35%"><b>Full Name:</b></td><td>Patel Tirthkumar Hiteshbhai</td></tr>
                            <tr><td><b>Current Program:</b></td><td>MCA (Pursuing at GMCA)</td></tr>
                            <tr><td><b>Graduation College:</b></td><td>N. V. Patel Science College, Anand (82.00%)</td></tr>
                            <tr><td><b>Email / Contact:</b></td><td>tirthpatel635297@gmail.com | +91 6352978272</td></tr>
                        </table>
                    </td>
                </tr>
            </table>
        @elseif($rollId == '103')
            <h2>Student Details: Vishvjitsinh Gohil (Roll No: 26GMCA28)</h2>
            <table class="record-table">
                <tr>
                    <td width="220" align="center"><img src="/photo/person3.jpeg" class="profile-img"></td>
                    <td>
                        <table cellpadding="6" width="100%">
                            <tr><td width="35%"><b>Full Name:</b></td><td>Vishvjitsinh Gohil</td></tr>
                            <tr><td><b>Current Program:</b></td><td>MCA (Pursuing at GMCA)</td></tr>
                            <tr><td><b>Graduation College:</b></td><td>V.S.Lakhani College of Computer Science (72.50%)</td></tr>
                            <tr><td><b>Email / Contact:</b></td><td>gohilvishvjitsinh02@gmail.com | +91 9023939835</td></tr>
                        </table>
                    </td>
                </tr>
            </table>
        @else
            <div style="max-width:600px; padding:40px; background:#fff; border-radius:8px;">
                <h2>Student Records</h2>
                <p>Please select a student from the <b>AboutUs</b> dropdown in the navigation bar.</p>
            </div>
        @endif
    </td>
</tr>
@endsection