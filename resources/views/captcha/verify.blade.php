<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify you’re not a robot | Verify CAPTCHA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        :root {
            --bg-dark: #18181b;
            --container-dark: #23232a;
            --text-light: #f3f4f6;
            --text-dark: #111827;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --error: #dc2626;
            --border: #2d2d34;
            --shadow: 0 4px 24px rgba(0,0,0,0.25);
        }

        body {
            background: var(--bg-dark);
            color: var(--text-light);
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .captcha-container {
            background: var(--container-dark);
            padding: 2.5rem 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow);
            max-width: 380px;
            width: 100%;
            color: var(--text-light);
            text-align: center;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .captcha-container::before {
            content: "";
            position: absolute;
            top: -60px;
            left: -60px;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, #2563eb33 0%, transparent 70%);
            z-index: 0;
        }

        .captcha-container h2 {
            margin-bottom: 1.5rem;
            color: var(--text-light);
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            z-index: 1;
            position: relative;
        }

        .cf-turnstile {
            margin-bottom: 1.5rem;
            z-index: 1;
            position: relative;
        }

        button[type="submit"] {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(37,99,235,0.15);
            z-index: 1;
            position: relative;
        }

        button[type="submit"]:hover {
            background: var(--primary-hover);
            box-shadow: 0 4px 16px rgba(37,99,235,0.25);
        }

        .error {
            color: var(--error);
            font-size: 1rem;
            margin-bottom: 1rem;
            background: #2d2d34;
            border-radius: 6px;
            padding: 0.5rem 1rem;
            z-index: 1;
            position: relative;
        }

        @media (max-width: 480px) {
            .captcha-container {
                padding: 1.5rem 0.5rem;
                max-width: 98vw;
            }
            .captcha-container h2 {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <div class="captcha-container">
        <h2>Verify you’re not a robot</h2>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first('captcha') }}
            </div>
        @endif

        <form method="POST" action="{{ route('captcha.verify') }}">
            @csrf
            <div class="cf-turnstile"
                 data-sitekey="{{ env('CF_TURNSTILE_SITE_KEY') }}"
                 data-callback="onCaptchaSuccess">
            </div>

            <input type="hidden" name="cf-turnstile-response" id="turnstile-token">
            <input type="hidden" name="endpoint" value="{{ $endpoint }}">

            <button type="submit">Verify</button>
        </form>
    </div>

    <script>
        function onCaptchaSuccess(token) {
            document.getElementById('turnstile-token').value = token;
        }
    </script>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</body>
</html>
