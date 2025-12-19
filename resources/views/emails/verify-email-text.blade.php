Vérification de votre adresse email

Bonjour {{ $user->name }},

Merci de vous être inscrit sur notre plateforme. Pour finaliser votre inscription, veuillez vérifier votre adresse email en cliquant sur le lien ci-dessous ou en le copiant dans votre navigateur :

{{ $verificationUrl }}

⏰ Ce lien de vérification expirera dans {{ $expirationMinutes }} minutes.

Si vous n'avez pas créé de compte, vous pouvez ignorer cet email.

Cordialement,
{{ config('app.name') }}


