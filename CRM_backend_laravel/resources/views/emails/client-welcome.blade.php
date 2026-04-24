<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Bienvenue chez NexaCRM</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { background: #f4f4f7; font-family: 'Segoe UI', Arial, sans-serif; color: #333; }
    .wrapper { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
    .header { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); padding: 40px 32px; text-align: center; }
    .header h1 { color: #fff; font-size: 26px; font-weight: 700; letter-spacing: -0.5px; }
    .header p  { color: rgba(255,255,255,0.85); font-size: 14px; margin-top: 8px; }
    .body { padding: 36px 32px; }
    .greeting { font-size: 18px; font-weight: 600; color: #111827; margin-bottom: 16px; }
    .intro { font-size: 14px; color: #4b5563; line-height: 1.7; margin-bottom: 28px; }
    .credentials { background: #f5f3ff; border: 1px solid #c4b5fd; border-radius: 10px; padding: 24px; margin-bottom: 28px; }
    .credentials h3 { font-size: 13px; text-transform: uppercase; letter-spacing: 0.08em; color: #7c3aed; margin-bottom: 16px; font-weight: 600; }
    .cred-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #ede9fe; }
    .cred-row:last-child { border-bottom: none; }
    .cred-label { font-size: 13px; color: #6b7280; }
    .cred-value { font-size: 13px; font-weight: 600; color: #111827; font-family: monospace; background: #fff; padding: 4px 10px; border-radius: 6px; border: 1px solid #ddd6fe; }
    .btn-wrap { text-align: center; margin-bottom: 28px; }
    .btn { display: inline-block; background: #4f46e5; color: #fff !important; text-decoration: none; padding: 14px 36px; border-radius: 8px; font-size: 15px; font-weight: 600; letter-spacing: 0.02em; }
    .notice { background: #fefce8; border: 1px solid #fde68a; border-radius: 8px; padding: 14px 18px; font-size: 13px; color: #92400e; margin-bottom: 28px; }
    .notice strong { color: #78350f; }
    .footer { border-top: 1px solid #f3f4f6; padding: 24px 32px; text-align: center; color: #9ca3af; font-size: 12px; line-height: 1.6; background: #fafafa; }
  </style>
</head>
<body>
<div class="wrapper">

  <!-- Header -->
  <div class="header">
    <h1>🎉 Bienvenue sur NexaCRM</h1>
    <p>Votre demande a été acceptée — voici vos accès</p>
  </div>

  <!-- Body -->
  <div class="body">
    <p class="greeting">Bonjour {{ $clientName }},</p>
    <p class="intro">
      Nous avons le plaisir de vous confirmer que votre dossier a été <strong>validé</strong>
      et que vous êtes désormais enregistré(e) en tant que client chez <strong>NexaCRM</strong>.
      @if($company)
        <br/>Entreprise : <strong>{{ $company }}</strong>.
      @endif
      <br/><br/>
      Vous pouvez dès maintenant accéder à votre espace client avec les identifiants ci-dessous.
    </p>

    <!-- Credentials Box -->
    <div class="credentials">
      <h3>🔐 Vos identifiants de connexion</h3>
      <div class="cred-row">
        <span class="cred-label">Adresse e-mail</span>
        <span class="cred-value">{{ $email }}</span>
      </div>
      <div class="cred-row">
        <span class="cred-label">Mot de passe temporaire</span>
        <span class="cred-value">{{ $password }}</span>
      </div>
      <div class="cred-row">
        <span class="cred-label">Lien du portail</span>
        <span class="cred-value">{{ $portalUrl }}</span>
      </div>
    </div>

    <!-- CTA -->
    <div class="btn-wrap">
      <a href="{{ $portalUrl }}" class="btn">Accéder à mon espace client →</a>
    </div>

    <!-- Security notice -->
    <div class="notice">
      <strong>⚠️ Important :</strong> Pour des raisons de sécurité, veuillez changer votre mot de passe
      dès votre première connexion. Ne partagez jamais ces informations avec un tiers.
    </div>

    <p style="font-size:14px; color:#4b5563; line-height:1.7;">
      Si vous avez des questions, n'hésitez pas à contacter notre équipe.<br/>
      Nous sommes ravis de vous compter parmi nos clients.
    </p>
  </div>

  <!-- Footer -->
  <div class="footer">
    <p>© {{ date('Y') }} NexaCRM — Tous droits réservés</p>
    <p style="margin-top:6px;">Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
  </div>

</div>
</body>
</html>