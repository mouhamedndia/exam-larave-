<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Inscription Citoyenne — PermisGov</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Syne:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;background:#f8fafc;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 20px}
        .container{width:100%;max-width:640px}
        .header{text-align:center;margin-bottom:32px}
        .logo{display:inline-flex;align-items:center;gap:12px;margin-bottom:16px}
        .logo-icon{width:52px;height:52px;background:linear-gradient(135deg,#c9a84c,#e8c97a);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:800;color:#0f1f3d}
        .logo h1{font-family:'Syne',sans-serif;font-size:26px;color:#0f1f3d}
        .badge-citoyen{display:inline-flex;align-items:center;gap:6px;padding:6px 16px;background:linear-gradient(135deg,rgba(201,168,76,.15),rgba(232,201,122,.1));border:1px solid rgba(201,168,76,.3);border-radius:20px;font-size:12px;font-weight:700;color:#b45309;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px}
        h2{font-family:'Syne',sans-serif;font-size:28px;color:#0f1f3d;margin-bottom:6px}
        .subtitle{color:#64748b;font-size:14px}
        .card{background:white;border-radius:20px;border:1px solid #e2e8f0;box-shadow:0 4px 24px rgba(0,0,0,.06);padding:36px}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .form-group{margin-bottom:18px}
        label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
        .input-wrap{position:relative}
        .input-wrap i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:14px;pointer-events:none}
        input:not([type=checkbox]),select,textarea{width:100%;padding:10px 13px 10px 40px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;font-family:'Inter',sans-serif;color:#1e293b;background:white;transition:border-color .15s,box-shadow .15s;outline:none}
        input:focus,select:focus,textarea:focus{border-color:#0f1f3d;box-shadow:0 0 0 3px rgba(15,31,61,.08)}
        input.error{border-color:#ef4444}
        .no-icon{padding-left:13px!important}
        .password-wrap{position:relative}
        .toggle-pw{position:absolute;right:13px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#9ca3af;font-size:14px;padding:0}
        .strength-bar{height:4px;border-radius:2px;background:#e2e8f0;margin-top:6px;overflow:hidden}
        .strength-fill{height:100%;border-radius:2px;transition:width .3s,background .3s;width:0}
        .strength-text{font-size:11px;font-weight:600;margin-top:4px}
        .cgu-row{display:flex;align-items:flex-start;gap:10px;padding:14px;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0}
        .cgu-row input[type=checkbox]{width:18px;height:18px;margin-top:2px;flex-shrink:0;accent-color:#0f1f3d;cursor:pointer}
        .cgu-row label{font-size:13px;color:#475569;font-weight:400;margin:0;cursor:pointer}
        .cgu-row a{color:#0f1f3d;font-weight:600}
        .btn-submit{width:100%;padding:14px;background:linear-gradient(135deg,#0f1f3d,#162447);color:white;border:none;border-radius:12px;font-size:15px;font-weight:700;font-family:'Inter',sans-serif;cursor:pointer;transition:all .15s;display:flex;align-items:center;justify-content:center;gap:10px;margin-top:8px}
        .btn-submit:hover{box-shadow:0 6px 20px rgba(15,31,61,.35);transform:translateY(-1px)}
        .login-link{text-align:center;margin-top:20px;font-size:14px;color:#64748b}
        .login-link a{color:#0f1f3d;font-weight:700;text-decoration:none}
        .alert-danger{background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:12px 16px;font-size:13px;color:#dc2626;margin-bottom:20px}
        .steps{display:flex;align-items:center;justify-content:center;gap:0;margin-bottom:28px}
        .step{display:flex;align-items:center;gap:8px;padding:8px 16px;border-radius:20px;font-size:12px;font-weight:600}
        .step.active{background:rgba(15,31,61,.08);color:#0f1f3d}
        .step.done{color:#10b981}
        .step-num{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700}
        .step.active .step-num{background:#0f1f3d;color:white}
        .step.done .step-num{background:#10b981;color:white}
        .step-line{width:32px;height:2px;background:#e2e8f0}
        @media(max-width:600px){.form-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="logo">
            <div class="logo-icon">P</div>
            <h1>PermisGov</h1>
        </div>
        <div class="badge-citoyen"><i class="fas fa-star"></i> Inscription Citoyenne</div>
        <h2>Créer votre compte</h2>
        <p class="subtitle">Accédez à tous les services de demande de permis en ligne</p>
    </div>

    @if($errors->any())
    <div class="alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
    @endif

    <div class="card">
        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Prénom <span style="color:#ef4444">*</span></label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" name="prenom" value="{{ old('prenom') }}" placeholder="Mamadou" required autofocus class="{{ $errors->has('prenom') ? 'error' : '' }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Nom <span style="color:#ef4444">*</span></label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" name="nom" value="{{ old('nom') }}" placeholder="Sow" required class="{{ $errors->has('nom') ? 'error' : '' }}">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Adresse email <span style="color:#ef4444">*</span></label>
                <div class="input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="mamadou@exemple.sn" required class="{{ $errors->has('email') ? 'error' : '' }}">
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Téléphone <span style="color:#ef4444">*</span></label>
                    <div class="input-wrap">
                        <i class="fas fa-phone"></i>
                        <input type="tel" name="telephone" value="{{ old('telephone') }}" placeholder="+221 77 XXX XX XX" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Adresse <span style="color:#ef4444">*</span></label>
                    <div class="input-wrap">
                        <i class="fas fa-map-marker-alt"></i>
                        <input type="text" name="adresse" value="{{ old('adresse') }}" placeholder="Dakar, Almadies" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Mot de passe <span style="color:#ef4444">*</span></label>
                <div class="input-wrap password-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Minimum 8 caractères" required oninput="checkStrength(this.value)">
                    <button type="button" class="toggle-pw" onclick="togglePw('password',this)"><i class="fas fa-eye"></i></button>
                </div>
                <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
                <div class="strength-text" id="strength-text" style="color:#9ca3af">Saisissez un mot de passe</div>
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe <span style="color:#ef4444">*</span></label>
                <div class="input-wrap password-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Répétez votre mot de passe" required>
                    <button type="button" class="toggle-pw" onclick="togglePw('password_confirmation',this)"><i class="fas fa-eye"></i></button>
                </div>
            </div>

            <div class="form-group">
                <div class="cgu-row">
                    <input type="checkbox" name="cgu" id="cgu" value="1" {{ old('cgu') ? 'checked' : '' }} required>
                    <label for="cgu">J'accepte les <a href="#">conditions d'utilisation</a> et la <a href="#">politique de confidentialité</a> de PermisGov</label>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus"></i> Créer mon compte citoyen
            </button>
        </form>
    </div>

    <p class="login-link">Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p>
</div>

<script>
function togglePw(id, btn) {
    const inp = document.getElementById(id);
    inp.type = inp.type === 'password' ? 'text' : 'password';
    btn.querySelector('i').className = inp.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}

function checkStrength(pw) {
    let score = 0;
    if (pw.length >= 8)  score++;
    if (/[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;
    const fill = document.getElementById('strength-fill');
    const text = document.getElementById('strength-text');
    const configs = [
        {w:'0%',   bg:'transparent', t:'Saisissez un mot de passe', c:'#9ca3af'},
        {w:'25%',  bg:'#ef4444',     t:'Très faible', c:'#ef4444'},
        {w:'50%',  bg:'#f59e0b',     t:'Faible', c:'#f59e0b'},
        {w:'75%',  bg:'#3b82f6',     t:'Moyen', c:'#3b82f6'},
        {w:'100%', bg:'#10b981',     t:'Fort — Excellent !', c:'#10b981'},
    ];
    const c = configs[pw.length === 0 ? 0 : score];
    fill.style.width = c.w; fill.style.background = c.bg;
    text.textContent = c.t; text.style.color = c.c;
}
</script>
</body>
</html>
