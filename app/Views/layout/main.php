<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="A portfolio for three collaborators from City College of Calapan.">
    <meta name="theme-color" content="#f6f5f1">
    <title><?= $this->renderSection('title') ?></title>
    <link rel="shortcut icon" type="image/png" href="<?= esc(base_url('favicon.ico')) ?>">
    <style {csp-style-nonce}>
        :root {
            color-scheme: light;
            --ink: #1d2928;
            --muted: #64706d;
            --paper: #f6f5f1;
            --card: #fff;
            --line: #e2e4de;
            --accent: #bd6348;
            --accent-dark: #914b38;
            --green: #dce8df;
            --serif: Georgia, "Times New Roman", serif;
            --sans: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 6rem;
        }

        body {
            background: var(--paper);
            color: var(--ink);
            font-family: var(--sans);
            font-size: 16px;
            line-height: 1.65;
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
        }

        a:focus-visible {
            border-radius: 4px;
            outline: 3px solid var(--accent);
            outline-offset: 4px;
        }

        .site-header {
            background: var(--paper);
            border-bottom: 1px solid rgba(29, 41, 40, .1);
        }

        .site-nav {
            align-items: center;
            display: flex;
            gap: 30px;
            justify-content: space-between;
            margin: 0 auto;
            max-width: 1220px;
            min-height: 76px;
            padding: 10px 30px;
        }

        .site-brand {
            align-items: center;
            display: inline-flex;
            flex-shrink: 0;
            gap: 11px;
            text-decoration: none;
        }

        .site-brand-mark {
            align-items: center;
            background: var(--ink);
            border-radius: 50%;
            color: #fff;
            display: inline-flex;
            font-family: var(--serif);
            font-size: 17px;
            height: 36px;
            justify-content: center;
            width: 36px;
        }

        .site-brand-name {
            font-size: 11px;
            font-weight: 750;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .site-nav-links {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            justify-content: flex-end;
        }

        .site-nav-links a {
            border-radius: 999px;
            color: var(--muted);
            font-size: 12px;
            padding: 7px 10px;
            text-decoration: none;
            transition: background-color .2s ease, color .2s ease;
        }

        .site-nav-links a:hover,
        .site-nav-links a:focus-visible {
            background: #e9eee8;
            color: var(--ink);
        }

        .site-footer {
            align-items: center;
            border-top: 1px solid var(--line);
            color: var(--muted);
            display: flex;
            font-size: 11px;
            gap: 8px 20px;
            justify-content: space-between;
            margin: 0 auto;
            max-width: 1220px;
            padding: 20px 30px 26px;
        }

        .site-footer p {
            margin: 0;
        }

        @media (max-width: 760px) {
            .site-nav {
                align-items: flex-start;
                flex-direction: column;
                gap: 9px;
                padding: 15px 21px;
            }

            .site-nav-links {
                justify-content: flex-start;
                margin-left: -9px;
            }

            .site-nav-links a {
                font-size: 11px;
                padding: 6px 9px;
            }

            .site-footer {
                align-items: flex-start;
                flex-direction: column;
                padding-left: 21px;
                padding-right: 21px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <header class="site-header">
        <nav class="site-nav" aria-label="Main navigation">
            <a class="site-brand" href="<?= esc(site_url('/')) ?>">
                <span class="site-brand-mark" aria-hidden="true">3</span>
                <span class="site-brand-name">Threefold / Portfolio</span>
            </a>
            <div class="site-nav-links">
                <a href="<?= esc(site_url('/')) ?>">Home</a>
                <a href="<?= esc(site_url('projects')) ?>">Projects</a>
                <a href="<?= esc(site_url('contact')) ?>">Contact</a>
                <a href="<?= esc(site_url('school')) ?>">Our School</a>
                <a href="<?= esc(site_url('developers')) ?>">Developer Info</a>
            </div>
        </nav>
    </header>

    <?= $this->renderSection('content') ?>

    <footer class="site-footer">
        <p>Threefold — a portfolio for Steve, Chartel, and Rosa.</p>
        <p>&copy; <?= date('Y') ?> · City College of Calapan</p>
    </footer>
</body>
</html>
