@props(['title' => 'Abruzzo Macchine SRL'])
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:0;background:#f3f4f2;color:#1a1a1a;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f2;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="background:#1D503D;padding:28px 32px;text-align:center;">
                            <img src="{{ asset('assets/images/logo/logo-abruzzo-light.png') }}" alt="Abruzzo Macchine SRL" width="220" style="display:block;margin:0 auto;border:0;width:220px;max-width:100%;height:auto;">
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 32px 28px;font-size:15px;line-height:24px;color:#1a1a1a;">
                            {{ $slot }}
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#1D503D;padding:18px 32px;text-align:center;color:#ffffff;font-size:12px;line-height:18px;">
                            Abruzzo Macchine SRL<br>
                            Professionelle Maschinen für Forstwirtschaft, Holzverarbeitung und Industrie.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
