<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'PublikNet Customer Portal')
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        :root {
            --portal-primary: #2563eb;
            --portal-primary-dark: #1d4ed8;
            --portal-sidebar: #0f172a;
            --portal-sidebar-soft: #172033;
            --portal-background: #f4f7fb;
            --portal-surface: #ffffff;
            --portal-text: #0f172a;
            --portal-muted: #64748b;
            --portal-border: #e6ebf2;
            --portal-shadow: 0 10px 30px rgba(15, 23, 42, .06);
            --portal-sidebar-width: 250px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            background: var(--portal-background);
            color: var(--portal-text);
            font-family:
                Inter,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;
        }

        .portal-shell {
            min-height: 100vh;
        }

        .portal-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            width: var(--portal-sidebar-width);
            height: 100vh;
            padding: 22px 18px;
            overflow-y: auto;
            background:
                linear-gradient(
                    180deg,
                    var(--portal-sidebar),
                    var(--portal-sidebar-soft)
                );
            border-right: 1px solid rgba(255, 255, 255, .06);
            box-shadow: 12px 0 34px rgba(15, 23, 42, .08);
            transition: transform .22s ease;
        }

        .portal-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 66px;
            margin-bottom: 22px;
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 16px;
            background: rgba(255, 255, 255, .05);
        }

        .portal-logo {
            width: 180px;
            max-width: 100%;
            height: auto;
        }

        .portal-menu-label {
            margin: 0 10px 10px;
            color: rgba(255, 255, 255, .38);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .11em;
            text-transform: uppercase;
        }

        .portal-menu {
            display: grid;
            gap: 7px;
        }

        .portal-menu-link,
        .portal-logout {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-height: 44px;
            padding: 0 13px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: rgba(255, 255, 255, .68);
            font-size: 13px;
            font-weight: 700;
            text-align: left;
            text-decoration: none;
            transition:
                background-color .18s ease,
                color .18s ease,
                transform .18s ease;
        }

        .portal-menu-link i,
        .portal-logout i {
            width: 20px;
            font-size: 16px;
            text-align: center;
        }

        .portal-menu-link:hover,
        .portal-logout:hover {
            background: rgba(255, 255, 255, .07);
            color: #ffffff;
            transform: translateX(2px);
        }

        .portal-menu-link.active {
            background:
                linear-gradient(
                    135deg,
                    var(--portal-primary),
                    var(--portal-primary-dark)
                );
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(37, 99, 235, .26);
        }

        .portal-sidebar-footer {
            margin-top: auto;
            padding-top: 20px;
        }

        .portal-logout-form {
            margin: 0;
        }

        .portal-main {
            min-height: 100vh;
            margin-left: var(--portal-sidebar-width);
        }

        .portal-topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 76px;
            padding: 14px 26px;
            border-bottom: 1px solid rgba(230, 235, 242, .92);
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(14px);
        }

        .portal-topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .portal-mobile-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 40px;
            min-width: 40px;
            height: 40px;
            padding: 0;
            border: 1px solid var(--portal-border);
            border-radius: 11px;
            background: #ffffff;
            color: #334155;
        }

        .portal-topbar-title {
            margin: 0 0 3px;
            color: var(--portal-text);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .portal-topbar-subtitle {
            margin: 0;
            color: var(--portal-muted);
            font-size: 11px;
        }

        .portal-customer-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 7px 10px 7px 8px;
            border: 1px solid var(--portal-border);
            border-radius: 13px;
            background: #ffffff;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .04);
        }

        .portal-customer-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            min-width: 38px;
            height: 38px;
            border-radius: 11px;
            background:
                linear-gradient(
                    135deg,
                    var(--portal-primary),
                    #7c3aed
                );
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
        }

        .portal-customer-meta {
            min-width: 0;
        }

        .portal-customer-name {
            overflow: hidden;
            max-width: 180px;
            color: var(--portal-text);
            font-size: 12px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .portal-customer-role {
            color: #94a3b8;
            font-size: 10px;
            font-weight: 600;
        }

        .portal-content {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 24px 26px 34px;
        }

        .portal-overlay {
            position: fixed;
            inset: 0;
            z-index: 1035;
            display: none;
            background: rgba(15, 23, 42, .48);
            backdrop-filter: blur(2px);
        }

        .portal-overlay.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            .portal-sidebar {
                transform: translateX(-100%);
            }

            .portal-sidebar.show {
                transform: translateX(0);
            }

            .portal-main {
                margin-left: 0;
            }

            .portal-mobile-toggle {
                display: inline-flex;
            }

            .portal-topbar {
                padding: 12px 18px;
            }

            .portal-content {
                padding: 20px 18px 28px;
            }
        }

        @media (max-width: 575.98px) {
            .portal-topbar {
                min-height: 68px;
            }

            .portal-topbar-title {
                font-size: 16px;
            }

            .portal-topbar-subtitle,
            .portal-customer-role {
                display: none;
            }

            .portal-customer-name {
                max-width: 110px;
            }

            .portal-content {
                padding: 16px 14px 24px;
            }
        }
    </style>

    @stack('styles')

</head>

<body>

    @php
        $portalCustomer = auth('customer')->user();

        $portalInitial = $portalCustomer
            ? strtoupper(
                mb_substr(
                    trim($portalCustomer->full_name),
                    0,
                    1
                )
            )
            : 'C';
    @endphp

    <div class="portal-shell">

        <aside
            class="portal-sidebar"
            id="portalSidebar"
        >

            <a
                href="/portal/dashboard"
                class="portal-brand"
            >
                <img
                    src="/logo-2.png"
                    class="portal-logo"
                    alt="PublikNet"
                >
            </a>

            <div class="portal-menu-label">
                Customer Portal
            </div>

            <nav class="portal-menu">

                <a
                    href="/portal/dashboard"
                    class="portal-menu-link {{
                        request()->is('portal/dashboard')
                            ? 'active'
                            : ''
                    }}"
                >
                    <i class="bi bi-grid-fill"></i>
                    Dashboard
                </a>

                <a
                    href="{{ route('portal.invoices.index') }}"
                    class="portal-menu-link {{
                        request()->is('portal/invoices*')
                            ? 'active'
                            : ''
                    }}"
                >
                    <i class="bi bi-receipt"></i>
                    Invoice
                </a>

                <a
                    href="{{ route('tickets.index') }}"
                    class="portal-menu-link {{
                        request()->is('portal/tickets*')
                            ? 'active'
                            : ''
                    }}"
                >
                    <i class="bi bi-headset"></i>
                    Ticketing
                </a>

                <a
                    href="#"
                    class="portal-menu-link"
                >
                    <i class="bi bi-person-circle"></i>
                    Profile
                </a>

            </nav>

            <div class="portal-sidebar-footer">

                <form
                    method="POST"
                    action="{{ route('portal.logout') }}"
                    class="portal-logout-form"
                >
                    @csrf

                    <button
                        type="submit"
                        class="portal-logout"
                    >
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        <div
            class="portal-overlay"
            id="portalOverlay"
        ></div>

        <main class="portal-main">

            <header class="portal-topbar">

                <div class="portal-topbar-left">

                    <button
                        type="button"
                        class="portal-mobile-toggle"
                        id="portalSidebarToggle"
                        aria-label="Open sidebar"
                    >
                        <i class="bi bi-list"></i>
                    </button>

                    <div>

                        <h1 class="portal-topbar-title">
                            Customer Portal
                        </h1>

                        <p class="portal-topbar-subtitle">
                            Manage your internet service easily
                        </p>

                    </div>

                </div>

                <div class="portal-customer-chip">

                    <div class="portal-customer-avatar">
                        {{ $portalInitial }}
                    </div>

                    <div class="portal-customer-meta">

                        <div class="portal-customer-name">
                            {{ $portalCustomer?->full_name ?? 'Customer' }}
                        </div>

                        <div class="portal-customer-role">
                            CUST-{{
                                str_pad(
                                    $portalCustomer?->id ?? 0,
                                    4,
                                    '0',
                                    STR_PAD_LEFT
                                )
                            }}
                        </div>

                    </div>

                </div>

            </header>

            <section class="portal-content">
                @yield('content')
            </section>

        </main>

    </div>

    <script>
        const portalSidebar =
            document.getElementById('portalSidebar');

        const portalOverlay =
            document.getElementById('portalOverlay');

        const portalSidebarToggle =
            document.getElementById('portalSidebarToggle');

        function closePortalSidebar() {
            portalSidebar?.classList.remove('show');
            portalOverlay?.classList.remove('show');
        }

        portalSidebarToggle?.addEventListener(
            'click',
            function () {
                portalSidebar?.classList.toggle('show');
                portalOverlay?.classList.toggle('show');
            }
        );

        portalOverlay?.addEventListener(
            'click',
            closePortalSidebar
        );

        window.addEventListener(
            'resize',
            function () {
                if (window.innerWidth >= 992) {
                    closePortalSidebar();
                }
            }
        );
    </script>

    @stack('scripts')

</body>

</html>