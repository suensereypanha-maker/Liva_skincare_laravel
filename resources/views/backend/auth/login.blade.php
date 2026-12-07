<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'en') }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — LIVA</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            color: #1f2937;
            background: #ffffff;
        }

        .login-split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        /* Left Showcase Panel */
        .login-showcase {
            background: #f5f3ee;
            padding: 36px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .showcase-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .showcase-brand img {
            height: 34px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .showcase-brand-tag {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #6b655c;
            border-left: 1px solid #d8d2c7;
            padding-left: 12px;
        }

        .showcase-center {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 0;
        }

        .showcase-product-frame {
            width: 100%;
            max-width: 440px;
            border-radius: 22px;
            overflow: hidden;
            border: none;
            box-shadow: none;
        }

        .showcase-product-frame img {
            width: 100%;
            height: 380px;
            object-fit: contain;
            padding: 16px;
            display: block;
        }

        .showcase-caption {
            margin-top: 20px;
            text-align: center;
            color: #6b655c;
            font-size: 13px;
        }

        .showcase-caption strong {
            color: #3b352e;
            font-weight: 600;
        }

        /* Right Form Panel */
        .login-form-panel {
            background: #ffffff;
            padding: 48px 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-form-box {
            width: 100%;
            max-width: 400px;
        }

        .login-mobile-logo {
            display: none;
            margin-bottom: 24px;
        }

        .login-mobile-logo img {
            height: 30px;
            width: auto;
        }

        .login-title {
            font-size: 26px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 8px 0;
        }

        .login-subtitle {
            font-size: 14px;
            color: #6b7280;
            margin: 0 0 28px 0;
        }

        .field-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .field-wrap {
            position: relative;
            margin-bottom: 18px;
        }

        .input-with-icon {
            position: relative;
        }

        .field-input {
            width: 100%;
            height: 44px;
            padding: 10px 14px;
            font-size: 14px;
            color: #111827;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }

        .field-input:focus {
            border-color: #1f3e2b;
            box-shadow: 0 0 0 3px rgba(31, 62, 43, 0.12);
        }

        .field-input.has-toggle {
            padding-right: 42px;
        }

        .password-eye-btn {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #9ca3af;
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
        }

        .password-eye-btn:hover {
            color: #374151;
        }

        .login-options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .keep-signed-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #374151;
            cursor: pointer;
            user-select: none;
        }

        .keep-signed-label input {
            width: 15px;
            height: 15px;
            accent-color: #1f3e2b;
            cursor: pointer;
        }

        .forgot-link {
            color: #1f3e2b;
            text-decoration: underline;
            font-weight: 500;
        }

        .forgot-link:hover {
            color: #142a1d;
        }

        .login-helper-row {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .login-helper-row a {
            color: #1f3e2b;
            text-decoration: underline;
            font-weight: 500;
        }

        .btn-signin {
            width: 100%;
            height: 44px;
            border: 0;
            border-radius: 6px;
            background: #1f3e2b;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.18s ease, transform 0.1s ease;
        }

        .btn-signin:hover {
            background: #173021;
        }

        .btn-signin:active {
            transform: scale(0.99);
        }

        @media (max-width: 900px) {
            .login-split {
                grid-template-columns: 1fr;
            }

            .login-showcase {
                display: none;
            }

            .login-mobile-logo {
                display: block;
            }

            .login-form-panel {
                padding: 36px 22px;
            }
        }
    </style>
</head>

<body>
    <div class="login-split">
        <!-- Left Panel: LIVA Product Showcase -->
        <aside class="login-showcase">
            <a href="{{ route('home') }}" class="showcase-brand">
                <img src="{{ asset('img/logo.webp') }}" alt="LIVA">
                <span class="showcase-brand-tag">Admin</span>
            </a>

            <div class="showcase-center">
                <div class="showcase-product-frame">
                    <img src="{{ asset('assets/admin-login-duo.png') }}" alt="LIVA Shampoo and Conditioner">
                </div>
                <p class="showcase-caption">
                    <strong>LIVA Botanicals</strong> — Care is personal. Manage products, orders & rituals.
                </p>
            </div>

            <div class="text-muted small">
                &copy; {{ date('Y') }} LIVA Skincare. All rights reserved.
            </div>
        </aside>

        <!-- Right Panel: Login Form -->
        <main class="login-form-panel">
            <div class="login-form-box">
                <div class="login-mobile-logo">
                    <img src="{{ asset('img/logo.webp') }}" alt="LIVA">
                </div>

                <h1 class="login-title">Welcome to Admin LIVA Dashboard</h1>
                <p class="login-subtitle">LIVA Skincare &amp; Store Management Platform</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf

                    <!-- Username Field -->
                    <div class="field-wrap">
                        <label for="adminUsername" class="field-label">Username or Email</label>
                        <input type="text" id="adminUsername" name="username"
                            class="field-input @error('username') is-invalid @enderror"
                            value="{{ old('username') }}" placeholder="Enter your username or email"
                            autocomplete="username" required>
                    </div>

                    <!-- Password Field -->
                    <div class="field-wrap">
                        <label for="adminPassword" class="field-label">Password</label>
                        <div class="input-with-icon">
                            <input type="password" id="adminPassword" name="password" class="field-input has-toggle"
                                placeholder="Enter your password" autocomplete="current-password" required>
                            <button type="button" class="password-eye-btn" id="toggleAdminPassword"
                                aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="login-options-row">
                        <label class="keep-signed-label">
                            <input type="checkbox" name="remember" checked>
                            <span>Keep me signed in</span>
                        </label>
                        <a href="#" class="forgot-link" onclick="event.preventDefault();">Forgot password?</a>
                    </div>

                    <div class="login-helper-row">
                        Want to return? <a href="{{ route('home') }}">Back to Storefront</a>
                    </div>

                    <button type="submit" class="btn-signin">Sign in</button>
                </form>
            </div>
        </main>
    </div>

    <script>
        const toggleBtn = document.getElementById('toggleAdminPassword');
        const passwordInput = document.getElementById('adminPassword');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function() {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                this.innerHTML = isPassword ?
                    '<i class="bi bi-eye-slash"></i>' :
                    '<i class="bi bi-eye"></i>';
                this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        }
    </script>
</body>

</html>
