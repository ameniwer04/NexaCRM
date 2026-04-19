<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:Arial,sans-serif;background:#f4f4f4;padding:20px">
  <div style="max-width:580px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden">
    <div style="background:#4f46e5;padding:32px;text-align:center">
      <h1 style="color:#fff;margin:0">Bienvenue sur NexaCRM</h1>
    </div>
    <div style="padding:32px">
      <p>Bonjour <strong>{{ $client->client_company_name }}</strong>,</p>
      <p>Votre compte client a été créé. Voici vos identifiants :</p>
      <div style="background:#f5f3ff;border:1px solid #c7d2fe;border-radius:8px;padding:20px;margin:24px 0">
        <p>📧 <strong>Email :</strong> {{ $user->email }}</p>
        <p>🔑 <strong>Mot de passe :</strong> {{ $password }}</p>
        <p>🌐 <strong>Portail :</strong> http://localhost:5173/client/login</p>
      </div>
    </div>
  </div>
</body>
</html>
