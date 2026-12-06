<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar contraseña - FeriApp</title>
</head>
<body style="margin:0; padding:0; background-color:#f5f7f4; font-family: Arial, Helvetica, sans-serif; color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" style="max-width: 520px; background:#ffffff; border-radius:12px; border:1px solid #e2e8f0; overflow:hidden;">
                    <tr>
                        <td style="background:#15803d; padding:24px; text-align:center; color:#ffffff;">
                            <h1 style="margin:0; font-size:22px; letter-spacing:0.5px;">FeriApp</h1>
                            <p style="margin:6px 0 0; font-size:13px; opacity:0.9;">Plazas de Mercado Digitales</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 24px;">
                            <p style="margin:0 0 14px; font-size:16px;">Hola, <strong>{{ $usuario->nombres }}</strong>:</p>
                            <p style="margin:0 0 20px; font-size:14px; line-height:1.6; color:#475569;">
                                Recibimos una solicitud para restablecer la contraseña de tu cuenta en FeriApp. Haz clic en el siguiente botón para crear una nueva clave:
                            </p>
                            <div style="text-align:center; margin:28px 0;">
                                <a href="{{ $url }}" style="background:#15803d; color:#ffffff; text-decoration:none; padding:12px 26px; border-radius:8px; font-weight:bold; font-size:14px; display:inline-block;">
                                    Restablecer mi contraseña
                                </a>
                            </div>
                            <p style="margin:0 0 12px; font-size:13px; color:#64748b; line-height:1.5;">
                                Este enlace vencerá en <strong>60 minutos</strong>. Si no solicitaste este cambio, puedes ignorar este mensaje y tu contraseña seguirá siendo la misma.
                            </p>
                            <hr style="border:none; border-top:1px solid #e2e8f0; margin:20px 0;">
                            <p style="margin:0; font-size:12px; color:#94a3b8; word-break:break-all;">
                                Si el botón no funciona, copia y pega este enlace en tu navegador:<br>
                                <a href="{{ $url }}" style="color:#15803d;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>