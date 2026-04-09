<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nouveau message de contact</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 20px;">
        <h2 style="color: #2c3e50;">Nouveau message depuis le site Web</h2>
        
        <p><strong>Nom :</strong> {{ $contactMessage->name }}</p>
        <p><strong>E-mail :</strong> <a href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a></p>
        <p><strong>Téléphone :</strong> {{ $contactMessage->phone ?? 'Non renseigné' }}</p>
        <p><strong>Objet :</strong> {{ $contactMessage->subject ?? 'Général' }}</p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <h3 style="color: #2c3e50;">Message :</h3>
        <p style="background: #f9f9f9; padding: 15px; border-radius: 5px;">
            {!! nl2br(e($contactMessage->content)) !!}
        </p>
        
        <p style="font-size: 12px; color: #999; margin-top: 30px;">
            Cet email a été envoyé de manière asynchrone depuis le site Ephod Consulting.
        </p>
    </div>
</body>
</html>
