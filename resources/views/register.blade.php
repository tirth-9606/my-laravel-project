@extends('layouts.app')
@section('title', 'Register - GMCA Portal')

@section('extra_css')
    .card-container { width: 380px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; text-align:left; }
    .form-group { margin-bottom: 14px; }
    .form-group label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold; }
    .form-group input { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
    .btn-submit { width: 100%; background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; padding: 11px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
@endsection

@section('content')
<tr valign="top" height="480px">
    <td colspan="3" align="center" style="padding: 20px;">
        <div class="card-container">
            <h2 style="text-align:center; color:#1e3c72; margin-top:0;">Create Account</h2>
            <form id="registerForm">
                <div class="form-group"><label>Full Name</label><input type="text" id="regName" required></div>
                <div class="form-group"><label>Email Address</label><input type="email" id="regEmail" required></div>
                <div class="form-group"><label>Username</label><input type="text" id="regUsername" required></div>
                <div class="form-group"><label>Password (min 6 chars)</label><input type="password" id="regPassword" minlength="6" required></div>
                <button type="submit" class="btn-submit">Register Now</button>
                <div id="regMsg" style="margin-top:12px; padding:8px; display:none; text-align:center; font-weight:bold; font-size:13px;"></div>
            </form>
        </div>
    </td>
</tr>
@endsection

@section('body_scripts')
<script>
document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const msg = document.getElementById('regMsg');
    const res = await fetch("{{ route('register.post') }}", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({
            full_name: document.getElementById('regName').value.trim(),
            email: document.getElementById('regEmail').value.trim(),
            username: document.getElementById('regUsername').value.trim(),
            password: document.getElementById('regPassword').value
        })
    });
    const data = await res.json();
    msg.style.display = 'block';
    if (res.ok && data.status === 'success') {
        msg.style.background = '#ecfdf5'; msg.style.color = '#065f46'; msg.textContent = data.message;
        setTimeout(() => window.location.href = "{{ route('login') }}", 1200);
    } else {
        msg.style.background = '#fef2f2'; msg.style.color = '#991b1b'; msg.textContent = data.message || 'Registration failed.';
    }
});
</script>
@endsection