<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Baru</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Halo {{ $user->name }},</h2>
    <p>Kami mendeteksi login baru pada akun <b>{{ $user->email }}</b>.</p>
    <table cellpadding="6" style="border-collapse: collapse;">
        <tr>
            <td><b>Waktu login</b></td>
            <td>: {{ $waktuLogin }}</td>
        </tr>
        <tr>
            <td><b>Alamat IP</b></td>
            <td>: {{ $ipAddress ?? 'tidak diketahui' }}</td>
        </tr>
    </table>
    <p>Jika ini bukan Anda, segera periksa keamanan akun Google Anda.</p>
    <br>
    <p>Salam,</p>
    <p><b>Tim {{ config('app.name') }}</b></p>
</body>
</html>
