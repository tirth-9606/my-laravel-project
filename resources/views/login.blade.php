@extends('layouts.app')
@section('title', 'Login - GMCA Portal')

@section('extra_css')
    .card-container { width: 360px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; text-align:left; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold; }
    .form-group input { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
    .btn-submit { width: 100%; background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; padding: 11px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
@endsection

@section('content')
<tr valign="top" height="480px">
    <td colspan="3" align="center" style="padding: 20px;">
        <div class="card-container">
            <h2 style="text-align:center; color:#1e3c72; margin-top:0;">Portal Login</h2>
            <p style="text-align:center; color:#64748b; font-size:13px;">Members & HR Managers (Admins) Login</p>

            <form id="loginForm">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" id="loginUsername" placeholder="e.g. tirth_111 or hr_manager1" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="loginPassword" placeholder="password123" required>
                </div>
                <button type="submit" class="btn-submit">Login</button>
                <div id="loginMsg" style="margin-top:12px; padding:8px; display:none; text-align:center; font-weight:bold; font-size:13px;"></div>
                <p style="text-align:center; margin-top:15px; font-size:13px;">
                    Don't have an account? <a href="{{ route('register') }}" style="color:#2a5298; font-weight:bold;">Register here</a>
                </p>
            </form>
        </div>
    </td>
</tr>
@endsection

@section('body_scripts')
<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const msg = document.getElementById('loginMsg');
    const res = await fetch("{{ route('login.post') }}", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ username: document.getElementById('loginUsername').value.trim(), password: document.getElementById('loginPassword').value })
    });
    const data = await res.json();
    msg.style.display = 'block';
    if (res.ok && data.status === 'success') {
        msg.style.background = '#ecfdf5'; msg.style.color = '#065f46'; msg.textContent = data.message;
        setTimeout(() => window.location.href = "{{ route('applications.view') }}", 700);
    } else {
        msg.style.background = '#fef2f2'; msg.style.color = '#991b1b'; msg.textContent = data.message;
    }
});
</script>
@endsection