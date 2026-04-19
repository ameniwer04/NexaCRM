<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
    .container { max-width: 580px; margin: 40px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 20px rgba(0,0,0,0.08); }
    .header { background: #4f46e5; padding: 32px; text-align: center; }
    .header h1 { color: #fff; margin: 0; font-size: 24px; }
    .body { padding: 32px; }
    .body p { color: #374151; font-size: 15px; line-height: 1.6; }
    .credentials { background: #f5f3ff; border: 1px solid #c7d2fe; border-radius: 8px; padding: 20px; margin: 24px 0; }
    .credentials p { margin: 8px 0; font-size: 14px; color: #1f2937; }
    .credentials strong { color: #4f46e5; }
    .btn { display: inline-block; background: #4f46e5; color: #fff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-top: 16px; }
    .footer { padding: 20px 32px; background: #f9fafb; text-align: center; font-size: 12px; color: #9ca3af; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>🎉 Bienvenue sur NexaCRM</h1>
    </div>
    <div class="body">
      <p>Bonjour <strong>{{ $client->client_company_name }}</strong>,</p>
      <p>Votre compte client a été créé avec succès. Voici vos identifiants :</p>
      <div class="credentials">
        <p>🌐 <strong>Portail :</strong> http://localhost:5173/client/login</p>
        <p>📧 <strong>Email :</strong> {{ $user->user_email }}</p>
        <p>🔑 <strong>Mot de passe :</strong> {{ $password }}</p>
      </div>
      <p>Nous vous recommandons de changer votre mot de passe après la première connexion.</p>
      <a href="http://localhost:5173/client/login" class="btn">Accéder à mon espace</a>
    </div>
    <div class="footer">
      <p>NexaCRM — Votre espace client sécurisé</p>
    </div>
  </div>
</body>
</html>
