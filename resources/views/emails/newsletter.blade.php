<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $campaign->subject }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;color:#222;">
    @if($campaign->preheader)
        <div style="display:none;max-height:0;overflow:hidden;opacity:0;">{{ $campaign->preheader }}</div>
    @endif
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;">
        <tr>
            <td align="center" style="padding:24px 12px;">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:6px;">
                    <tr>
                        <td style="padding:24px 32px;border-bottom:3px solid #c9a24a;">
                            <a href="{{ url('/') }}" style="text-decoration:none;color:#222;font-size:22px;font-weight:bold;">ERABA</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px;font-size:16px;line-height:1.6;">
                            <h1 style="font-size:24px;line-height:1.3;margin:0 0 16px;">{{ $campaign->subject }}</h1>
                            {!! $body !!}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;background:#fafafa;border-top:1px solid #eee;font-size:12px;color:#777;line-height:1.5;border-radius:0 0 6px 6px;">
                            Vous recevez cet e-mail car vous êtes inscrit(e) à la newsletter d'ERABA.<br>
                            <a href="{{ $unsubscribeUrl }}" style="color:#777;">Se désinscrire</a>
                            · <a href="{{ url('/') }}" style="color:#777;">{{ parse_url(url('/'), PHP_URL_HOST) }}</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
