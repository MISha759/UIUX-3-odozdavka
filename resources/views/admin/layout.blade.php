<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('css/lessons.css') }}">
    
    <!-- MathJax for math formulas -->
    <script>
        MathJax = {
            tex: {
                inlineMath: [['$', '$']],
                displayMath: [['$$', '$$']],
                processEscapes: true,
                processEnvironments: true
            },
            options: {
                skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code']
            }
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    
    <style>
        /* Admin Layout Styles */
        .admin-layout {
            background-color: #FAFAFA;
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .admin-header {
            background: #FFFFFF;
            border-bottom: 1px solid #E5E5E5;
            padding: 0;
        }

        .admin-header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-logo {
            font-size: 24px;
            font-weight: 600;
            color: #1A1A1A;
            letter-spacing: -0.02em;
        }

        .admin-user-menu {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-logout-btn {
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            color: #6B6B6B;
            background: transparent;
            border: 1px solid #E5E5E5;
            border-radius: 6px;
            cursor: pointer;
            transition: all 150ms ease-in-out;
            font-family: 'Inter', sans-serif;
        }

        .admin-logout-btn:hover {
            background: #F5F5F5;
            color: #1A1A1A;
        }

        .admin-tabs {
            background: #FFFFFF;
            border-bottom: 1px solid #E5E5E5;
        }

        .admin-tabs-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 32px;
            display: flex;
            gap: 8px;
        }

        .admin-tab {
            padding: 16px 24px;
            font-size: 15px;
            font-weight: 500;
            color: #6B6B6B;
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            cursor: pointer;
            transition: all 150ms ease-in-out;
            text-decoration: none;
            display: inline-block;
        }

        .admin-tab:hover {
            color: #1A1A1A;
            background: #F9FAFB;
        }

        .admin-tab.active {
            color: #3B82F6;
            border-bottom-color: #3B82F6;
        }

        .admin-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 48px 32px;
        }

        /* Alert styles matching lessons.css */
        .alert-box {
            padding: 16px 20px;
            border-radius: 6px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .alert-box.success {
            background: #D1FAE5;
            border: 1px solid #6EE7B7;
            color: #065F46;
        }

        .alert-box.error {
            background: #FEE2E2;
            border: 1px solid #FCA5A5;
            color: #991B1B;
        }

        /* Override old styles */
        body {
            margin: 0;
            padding: 0;
        }

        /* Responsive */
        @media (max-width: 767px) {
            .admin-header-content {
                padding: 16px;
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }

            .admin-tabs-content {
                padding: 0 16px;
            }

            .admin-content {
                padding: 24px 16px;
            }

            .admin-tab {
                padding: 12px 16px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body class="admin-layout">
    <!-- Header -->
    <div class="admin-header">
        <div class="admin-header-content">
            <div class="admin-logo">Admin Panel</div>
            <div class="admin-user-menu">
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="admin-logout-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px; vertical-align: middle; margin-right: 6px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Odhlásiť sa
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="admin-tabs">
        <div class="admin-tabs-content">
            <a href="{{ route('admin.lessons.index') }}" class="admin-tab {{ request()->routeIs('admin.lessons.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px; vertical-align: middle; margin-right: 8px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Lekcie
            </a>
            <a href="{{ route('admin.user.dashboard') }}" class="admin-tab {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px; vertical-align: middle; margin-right: 8px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                Admini
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="admin-content">
        @if(session('success'))
            <div class="alert-box success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-box error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>