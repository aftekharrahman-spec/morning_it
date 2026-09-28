<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $subject ?? 'Morning-IT Update' }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px; color: #1e293b;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        
        <!-- Header -->
        <div style="background-color: #070B19; padding: 28px 24px; text-align: center;">
            <h1 style="color: #FFB800; margin: 0; font-size: 22px; font-weight: 800; letter-spacing: 0.5px;">Morning-IT®</h1>
            <p style="color: #94a3b8; margin: 6px 0 0 0; font-size: 12px;">IT'S NOT OVER TILL IT'S OVER</p>
        </div>

        <!-- Body -->
        <div style="padding: 32px 24px;">
            <h2 style="color: #0f172a; margin-top: 0; font-size: 18px; font-weight: 700;">{{ $subject }}</h2>
            
            <div style="color: #334155; font-size: 14px; line-height: 1.7; white-space: pre-line;">
{!! $content !!}
            </div>

            <div style="text-align: center; margin-top: 32px; padding-top: 24px; border-top: 1px solid #f1f5f9;">
                <a href="{{ url('/') }}" style="display: inline-block; background-color: #E11D74; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 50px; font-size: 13px; font-weight: 700; box-shadow: 0 4px 10px rgba(225, 29, 116, 0.3);">
                    Visit Morning-IT Portal →
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 18px 24px; text-align: center; font-size: 11px; color: #94a3b8;">
            <p style="margin: 0;">Morning-IT Training Institute, Chapainawabganj Sadar, Bangladesh</p>
            <p style="margin: 4px 0 0 0;">You received this broadcast email from Morning-IT Official Desk.</p>
        </div>

    </div>
</body>
</html>
