<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Login Baru</title></head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Halo {{ $user->name }},</h2>
    <p>Akun Anda baru saja digunakan untuk login ke <b>{{ config('app.name') }}</b>.</p>
    <table cellpadding="6">
        <tr><td><b>Waktu login</b></td><td>: {{ $waktuLogin }}</td></tr>
        <tr><td><b>Alamat IP</b></td><td>: {{ $ipAddress }}</td></tr>
    </table>
    <p>Jika ini bukan Anda, segera amankan akun Anda.</p>
</body>
</html>