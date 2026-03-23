<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: Arial; background:#f4f4f4; padding:30px;">
    <div style="max-width:600px; margin:auto; background:white; border-radius:10px; padding:30px;">
        <h1 style="color:#6366f1;">¡Bienvenido, {{ $user->name }}! 🎉</h1>
        <p>Tu cuenta ha sido creada exitosamente en <strong>Activity 9</strong>.</p>
        <p>Ya puedes iniciar sesión y acceder a tu dashboard.</p>
        <a href="{{ url('/login') }}" style="background:#6366f1; color:white; padding:12px 24px; border-radius:6px; text-decoration:none;">Iniciar Sesión</a>
        <p style="margin-top:30px; color:#999; font-size:12px;">Si no creaste esta cuenta, ignora este correo.</p>
    </div>
</body>
</html>