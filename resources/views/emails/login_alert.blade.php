<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: Arial; background:#f4f4f4; padding:30px;">
    <div style="max-width:600px; margin:auto; background:white; border-radius:10px; padding:30px;">
        <h1 style="color:#f59e0b;">⚠️ Alerta de Inicio de Sesión</h1>
        <p>Hola <strong>{{ $user->name }}</strong>, se detectó un nuevo inicio de sesión en tu cuenta.</p>
        <p><strong>Fecha:</strong> {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Si fuiste tú, puedes ignorar este mensaje. Si no reconoces esta actividad, cambia tu contraseña inmediatamente.</p>
        <a href="{{ url('/dashboard') }}" style="background:#f59e0b; color:white; padding:12px 24px; border-radius:6px; text-decoration:none;">Ir al Dashboard</a>
    </div>
</body>
</html>