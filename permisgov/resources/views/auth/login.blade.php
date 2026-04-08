<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Connexion — PermisGov</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Syne:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;min-height:100vh;display:grid;grid-template-columns:1fr 1fr}
        .left{background:linear-gradient(145deg,#0f1f3d 0%,#162447 60%,#1a2f5e 100%);display:flex;flex-direction:column;justify-content:center;align-items:center;padding:60px;position:relative;overflow:hidden}
        .left::before{content:'';position:absolute;top:-100px;right:-100px;width:400px;height:400px;border-radius:50%;background:rgba(201,168,76,.06);pointer-events:none}
        .left::after{content:'';position:absolute;bottom:-80px;left:-80px;width:300px;height:300px;border-radius:50%;background:rgba(201,168,76,.04);pointer-events:none}
        .brand{text-align:center;margin-bottom:48px;position:relative;z-index:1}
        .brand-icon{width:80px;height:80px;background:linear-gradient(135deg,#c9a84c,#e8c97a);border-radius:22px;display:flex;align-items:center;justify-content:center;font-size:36px;font-weight:800;color:#0f1f3d;margin:0 auto 20px}
        .brand h1{font-family:'Syne',sans-serif;font-size:36px;color:white;letter-spacing:-1px}
        .brand p{color:rgba(255,255,255,.5);font-size:15px;margin-top:6px}
        .features{position:relative;z-index:1;width:100%;max-width:380px}
        .feature{display:flex;align-items:center;gap:16px;padding:16px 20px;border-radius:14px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);margin-bottom:12px}
        .feature-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
        .feature-icon.blue{background:rgba(59,130,246,.2);color:#93c5fd}
        .feature-icon.red{background:rgba(239,68,68,.2);color:#fca5a5}
        .feature-icon.amber{background:rgba(245,158,11,.2);color:#fcd34d}
        .feature-icon.green{background:rgba(16,185,129,.2);color:#6ee7b7}
        .feature-text h4{color:white;font-size:14px;font-weight:600}
        .feature-text p{color:rgba(255,255,255,.4);font-size:12px;margin-top:2px}
        .right{display:flex;align-items:center;justify-content:center;background:#f8fafc;padding:40px}
        .login-box{width:100%;max-width:420px}
        .login-box h2{font-family:'Syne',sans-serif;font-size:28px;font-weight:700;color:#0f1f3d;margin-bottom:6px}
        .login-box p{color:#64748b;font-size:14px;margin-bottom:32px}
        .form-group{margin-bottom:20px}
        label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
        .input-wrap{position:relative}
        .input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:15px}
        input{width:100%;padding:11px 14px 11px 42px;border:1.5px solid #e2e8f0;border-radius:12px;font-size:14px;font-family:'Inter',sans-serif;color:#1e293b;background:white;transition:border-color .15s,box-shadow .15s;outline:none}
        input:focus{border-color:#0f1f3d;box-shadow:0 0 0 3px rgba(15,31,61,.08)}
        .check-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px}
        .check-row label{font-size:13px;color:#64748b;display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:400}
        .btn-login{width:100%;padding:13px;background:linear-gradient(135deg,#0f1f3d,#162447);color:white;border:none;border-radius:12px;font-size:15px;font-weight:700;font-family:'Inter',sans-serif;cursor:pointer;transition:all .15s}
        .btn-login:hover{box-shadow:0 6px 20px rgba(15,31,61,.35);transform:translateY(-1px)}
        .divider{display:flex;align-items:center;gap:12px;margin:24px 0;color:#94a3b8;font-size:13px}
        .divider::before,.divider::after{content:'';flex:1;height:1px;background:#e2e8f0}
        .register-link{text-align:center;font-size:14px;color:#64748b}
        .register-link a{color:#0f1f3d;font-weight:700;text-decoration:none}
        .register-link a:hover{color:#c9a84c}
        .alert-danger{background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:12px 16px;font-size:13px;color:#dc2626;margin-bottom:20px}
        .roles-info{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:28px}
        .role-chip{padding:8px 12px;border-radius:10px;font-size:12px;font-weight:500;text-align:center}
        .role-chip.admin{background:#fef9ec;color:#b45309;border:1px solid #fde68a}
        .role-chip.police{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe}
        .role-chip.urban{background:#fffbeb;color:#b45309;border:1px solid #fde68a}
        .role-chip.commerce{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
        @media(max-width:768px){body{grid-template-columns:1fr}.left{display:none}}
    </style>
</head>
<body>
<div class="left">
    <div class="brand">
        <div class="brand-icon">P</div>
        <h1>PermisGov</h1>
        <p>Système National de Gestion des Permis</p>
    </div>
    <div class="features">
        <div class="feature">
            <div class="feature-icon blue"><i class="fas fa-car"></i></div>
            <div class="feature-text">
                <h4>Permis de Conduire</h4>
                <p>Géré par la Brigade de Contrôle Routier</p>
            </div>
        </div>
        <div class="feature">
            <div class="feature-icon red"><i class="fas fa-shield-halved"></i></div>
            <div class="feature-text">
                <h4>Port d'Arme</h4>
                <p>Géré par la Brigade de Contrôle Armement</p>
            </div>
        </div>
        <div class="feature">
            <div class="feature-icon amber"><i class="fas fa-building"></i></div>
            <div class="feature-text">
                <h4>Permis de Construire</h4>
                <p>Direction de l'Urbanisme</p>
            </div>
        </div>
        <div class="feature">
            <div class="feature-icon green"><i class="fas fa-store"></i></div>
            <div class="feature-text">
                <h4>Licence Commerciale</h4>
                <p>Direction du Commerce Intérieur</p>
            </div>
        </div>
    </div>
</div>
<div class="right">
    <div class="login-box">
        <h2>Connexion</h2>
        <p>Accédez à votre espace PermisGov</p>

        @if($errors->any())
        <div class="alert-danger"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Adresse email</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="votre@email.sn" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <div class="input-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>
            <div class="check-row">
                <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Se connecter</button>
        </form>

        <div class="divider">ou</div>
        <div class="register-link">
            Pas encore de compte citoyen ?
            <a href="{{ route('register') }}">Créer un compte</a>
        </div>

        <div style="margin-top:32px;padding:16px;background:#f1f5f9;border-radius:12px;font-size:12px;color:#64748b">
            <strong style="color:#374151;display:block;margin-bottom:8px">Comptes de démonstration :</strong>
            <div><strong>Admin :</strong> admin@permisgov.sn / password</div>
            <div><strong>Policier :</strong> i.diallo@police.sn / password</div>
            <div><strong>Urbanisme :</strong> m.ndiaye@urbanisme.sn / password</div>
            <div><strong>Demandeur :</strong> m.sow@gmail.com / password</div>
        </div>
    </div>
</div>
</body>
</html>
