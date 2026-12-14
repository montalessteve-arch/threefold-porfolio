<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Threefold — A shared portfolio<?= $this->endSection() ?>
<?= $this->section('styles') ?>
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

        .shell {
            margin: 0 auto;
            max-width: 1160px;
            padding: 0 32px;
        }

        .site-header {
            border-bottom: 1px solid rgba(29, 41, 40, .1);
        }

        .nav {
            align-items: center;
            display: flex;
            justify-content: space-between;
            min-height: 82px;
        }

        .brand {
            align-items: center;
            display: inline-flex;
            gap: 12px;
            text-decoration: none;
        }

        .brand-mark {
            align-items: center;
            background: var(--ink);
            border-radius: 50%;
            color: #fff;
            display: inline-flex;
            font-family: var(--serif);
            font-size: 17px;
            height: 38px;
            justify-content: center;
            letter-spacing: -.08em;
            width: 38px;
        }

        .brand-name {
            font-size: 12px;
            font-weight: 750;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .nav-links {
            align-items: center;
            display: flex;
            gap: 34px;
        }

        .nav-links a {
            color: var(--muted);
            font-size: 13px;
            text-decoration: none;
            transition: color .2s ease;
        }

        .nav-links a:hover {
            color: var(--accent-dark);
        }

        .nav-links .nav-contact {
            border: 1px solid #c9cdc5;
            border-radius: 999px;
            color: var(--ink);
            padding: 9px 16px;
        }

        .hero {
            align-items: center;
            display: grid;
            gap: 64px;
            grid-template-columns: minmax(0, 1.3fr) minmax(260px, .7fr);
            min-height: 570px;
            padding-bottom: 76px;
            padding-top: 76px;
        }

        .eyebrow {
            align-items: center;
            color: var(--accent-dark);
            display: flex;
            font-size: 11px;
            font-weight: 700;
            gap: 10px;
            letter-spacing: .16em;
            margin: 0 0 24px;
            text-transform: uppercase;
        }

        .eyebrow::before {
            background: var(--accent);
            border-radius: 50%;
            content: "";
            height: 7px;
            width: 7px;
        }

        .hero h1 {
            font-family: var(--serif);
            font-size: clamp(52px, 7vw, 88px);
            font-weight: 400;
            letter-spacing: -.065em;
            line-height: .99;
            margin: 0;
            max-width: 720px;
        }

        .hero h1 em {
            color: var(--accent);
            font-weight: 400;
        }

        .hero-copy {
            color: var(--muted);
            font-size: 17px;
            margin: 27px 0 0;
            max-width: 520px;
        }

        .hero-actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 34px;
        }

        .button {
            align-items: center;
            background: var(--ink);
            border: 1px solid var(--ink);
            border-radius: 999px;
            color: #fff;
            display: inline-flex;
            font-size: 13px;
            font-weight: 650;
            gap: 12px;
            justify-content: center;
            padding: 13px 20px;
            text-decoration: none;
            transition: background .2s ease, transform .2s ease;
        }

        .button:hover {
            background: var(--accent-dark);
            border-color: var(--accent-dark);
            transform: translateY(-2px);
        }

        .text-link {
            color: var(--ink);
            font-size: 13px;
            font-weight: 650;
            text-decoration-color: #b7bdb5;
            text-underline-offset: 5px;
        }

        .hero-aside {
            background:
                radial-gradient(circle at 82% 18%, rgba(255, 255, 255, .7) 0 4%, transparent 4.5%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, .45) 0 14%, transparent 14.5%),
                linear-gradient(145deg, #dce8df 0%, #cbd9ce 100%);
            border-radius: 5px 100px 5px 5px;
            min-height: 335px;
            overflow: hidden;
            padding: 34px;
            position: relative;
        }

        .hero-aside::after {
            border: 1px solid rgba(29, 41, 40, .16);
            border-radius: 50%;
            content: "";
            height: 220px;
            position: absolute;
            right: -44px;
            top: 114px;
            width: 220px;
        }

        .aside-label {
            color: #4f6257;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .aside-count {
            font-family: var(--serif);
            font-size: 102px;
            letter-spacing: -.09em;
            line-height: 1;
            margin: 35px 0 5px;
            position: relative;
            z-index: 1;
        }

        .aside-caption {
            font-family: var(--serif);
            font-size: 21px;
            line-height: 1.35;
            margin: 0;
            max-width: 190px;
            position: relative;
            z-index: 1;
        }

        .aside-foot {
            bottom: 28px;
            color: #4f6257;
            font-size: 11px;
            letter-spacing: .1em;
            position: absolute;
            right: 30px;
            text-transform: uppercase;
            z-index: 1;
        }

        .notice {
            background: #eeece5;
            border-left: 3px solid var(--accent);
            color: #59615d;
            font-size: 13px;
            margin: 0 0 80px;
            padding: 15px 19px;
        }

        .section {
            padding: 0 0 112px;
        }

        .section-heading {
            align-items: end;
            display: flex;
            justify-content: space-between;
            margin-bottom: 35px;
        }

        .section-kicker {
            color: var(--accent-dark);
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .16em;
            margin: 0 0 11px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-family: var(--serif);
            font-size: clamp(34px, 4vw, 49px);
            font-weight: 400;
            letter-spacing: -.045em;
            line-height: 1.08;
            margin: 0;
        }

        .section-intro {
            color: var(--muted);
            font-size: 14px;
            margin: 0 0 5px;
            max-width: 350px;
        }

        .people-grid {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .person-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 4px;
            display: flex;
            flex-direction: column;
            min-height: 100%;
            padding: 25px;
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .person-card:hover {
            box-shadow: 0 18px 48px rgba(29, 41, 40, .08);
            transform: translateY(-4px);
        }

        .person-topline {
            align-items: center;
            color: #8a928b;
            display: flex;
            font-size: 10px;
            justify-content: space-between;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .avatar {
            align-items: center;
            background: #e9eee8;
            border-radius: 50%;
            color: #43584c;
            display: flex;
            font-family: var(--serif);
            font-size: 24px;
            height: 72px;
            justify-content: center;
            margin: 28px 0 20px;
            width: 72px;
        }

        .avatar-photo {
            border-radius: 50%;
            height: 72px;
            margin: 28px 0 20px;
            object-fit: cover;
            width: 72px;
        }

        .person-card:nth-child(2) .avatar {
            background: #f2e5dc;
            color: #8a5140;
        }

        .person-card:nth-child(3) .avatar {
            background: #e5e5ee;
            color: #53546e;
        }

        .person-card h3 {
            font-family: var(--serif);
            font-size: 23px;
            font-weight: 400;
            letter-spacing: -.025em;
            line-height: 1.2;
            margin: 0 0 5px;
        }

        .profile-link {
            color: var(--accent-dark);
            display: inline-block;
            font-size: 12px;
            font-weight: 650;
            margin: 0 0 22px;
            text-decoration-color: #d3b1a5;
            text-underline-offset: 4px;
        }

        .person-role {
            color: var(--accent-dark);
            font-size: 12px;
            font-weight: 650;
            margin: 0;
        }

        .person-bio {
            color: var(--muted);
            font-size: 13px;
            margin: 17px 0 23px;
        }

        .skill-list {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            list-style: none;
            margin: auto 0 0;
            padding: 0;
        }

        .skill-list li {
            background: #f2f2ee;
            border-radius: 999px;
            color: #535e59;
            font-size: 10px;
            padding: 5px 10px;
        }

        .work-section {
            background: #e9eee8;
            padding: 86px 0 94px;
        }

        .work-section .section-heading {
            margin-bottom: 30px;
        }

        .work-grid {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .work-card {
            background: rgba(255, 255, 255, .68);
            border: 1px solid rgba(29, 41, 40, .1);
            min-height: 205px;
            padding: 25px;
        }

        .work-number {
            color: var(--accent-dark);
            font-family: var(--serif);
            font-size: 15px;
        }

        .work-card h3 {
            font-family: var(--serif);
            font-size: 23px;
            font-weight: 400;
            margin: 24px 0 7px;
        }

        .work-card p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .work-byline {
            border-top: 1px solid rgba(29, 41, 40, .12);
            color: #54645b !important;
            font-size: 10px !important;
            letter-spacing: .08em;
            margin-top: 22px !important;
            padding-top: 12px;
            text-transform: uppercase;
        }

        .approach {
            align-items: center;
            display: grid;
            gap: 68px;
            grid-template-columns: .8fr 1.2fr;
            padding-top: 104px;
        }

        .approach h2 {
            font-family: var(--serif);
            font-size: clamp(34px, 4vw, 48px);
            font-weight: 400;
            letter-spacing: -.045em;
            line-height: 1.1;
            margin: 0;
        }

        .approach-copy {
            border-left: 1px solid #c9cdc5;
            color: var(--muted);
            font-size: 15px;
            padding-left: 30px;
        }

        .approach-copy p {
            margin: 0;
        }

        .approach-values {
            color: var(--ink);
            display: flex;
            flex-wrap: wrap;
            font-size: 11px;
            font-weight: 700;
            gap: 10px 24px;
            letter-spacing: .08em;
            margin-top: 21px;
            text-transform: uppercase;
        }

        .contact {
            background: var(--ink);
            color: #fff;
            display: block;
            margin-bottom: 64px;
            padding: 46px 52px;
        }

        .contact .section-kicker {
            color: #e4a38d;
        }

        .contact h2 {
            font-family: var(--serif);
            font-size: clamp(32px, 4vw, 45px);
            font-weight: 400;
            letter-spacing: -.04em;
            line-height: 1.1;
            margin: 0;
            max-width: 500px;
        }

        .contact-note {
            color: #bdc5c1;
            font-size: 12px;
            margin: 13px 0 0;
            max-width: 460px;
        }

        .contact-grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin-top: 28px;
        }

        .contact-person {
            border: 1px solid rgba(255, 255, 255, .2);
            min-width: 0;
            padding: 17px;
        }

        .contact-person h3 {
            font-family: var(--serif);
            font-size: 19px;
            font-weight: 400;
            line-height: 1.25;
            margin: 0 0 12px;
        }

        .contact-person a,
        .contact-person p {
            border-top: 1px solid rgba(255, 255, 255, .16);
            display: flex;
            flex-direction: column;
            gap: 2px;
            margin: 0;
            overflow-wrap: anywhere;
            padding: 9px 0;
            text-decoration: none;
        }

        .contact-person a:hover {
            color: #e4a38d;
        }

        .contact-label {
            color: #bdc5c1;
            font-size: 9px;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .contact-value {
            font-size: 12px;
        }

        .footer {
            align-items: center;
            border-top: 1px solid var(--line);
            color: var(--muted);
            display: flex;
            font-size: 11px;
            justify-content: space-between;
            padding-bottom: 26px;
            padding-top: 21px;
        }

        .footer p {
            margin: 0;
        }

        @media (max-width: 900px) {
            .hero {
                gap: 36px;
                grid-template-columns: minmax(0, 1.15fr) minmax(220px, .85fr);
            }

            .people-grid,
            .work-grid {
                gap: 12px;
            }

            .person-card,
            .work-card {
                padding: 20px;
            }

            .approach {
                gap: 38px;
            }
        }

        @media (max-width: 680px) {
            .shell {
                padding-left: 21px;
                padding-right: 21px;
            }

            .nav {
                min-height: 70px;
            }

            .nav-links {
                gap: 16px;
            }

            .nav-links a {
                font-size: 11px;
            }

            .nav-links .nav-contact {
                padding: 7px 11px;
            }

            .hero {
                gap: 38px;
                grid-template-columns: 1fr;
                min-height: auto;
                padding-bottom: 58px;
                padding-top: 66px;
            }

            .hero h1 {
                font-size: clamp(52px, 13vw, 76px);
            }

            .hero-aside {
                min-height: 250px;
            }

            .aside-count {
                font-size: 82px;
                margin-top: 22px;
            }

            .notice {
                margin-bottom: 64px;
            }

            .section {
                padding-bottom: 76px;
            }

            .section-heading {
                align-items: start;
                flex-direction: column;
                gap: 15px;
            }

            .people-grid,
            .work-grid {
                grid-template-columns: 1fr;
            }

            .person-card {
                min-height: 0;
                padding: 24px;
            }

            .work-section {
                padding: 68px 0 72px;
            }

            .work-card {
                min-height: 0;
            }

            .approach {
                gap: 24px;
                grid-template-columns: 1fr;
                padding-bottom: 76px;
                padding-top: 74px;
            }

            .approach-copy {
                padding-left: 19px;
            }

            .contact-grid {
                grid-template-columns: 1fr;
            }

            .contact {
                margin-bottom: 40px;
                padding: 32px 25px;
            }

            .footer {
                align-items: start;
                flex-direction: column;
                gap: 7px;
            }
        }

        @media (max-width: 390px) {
            .brand-name {
                font-size: 10px;
            }

            .nav-links {
                gap: 11px;
            }

            .nav-links a {
                font-size: 10px;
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
<?= $this->endSection() ?>
<?= $this->section('content') ?>
    <main id="top">
        <section class="hero shell" aria-labelledby="hero-title">
            <div>
                <p class="eyebrow">A shared creative portfolio</p>
                <h1 id="hero-title">Three perspectives.<br><em>One thoughtful</em><br>way forward.</h1>
                <p class="hero-copy">A home for three collaborators who bring different strengths to the same table: making digital experiences clearer, more useful, and more human.</p>
                <div class="hero-actions">
                    <a class="button" href="#people">Meet the people <span aria-hidden="true">&rarr;</span></a>
                    <a class="text-link" href="#work">Explore selected work</a>
                </div>
            </div>
            <aside class="hero-aside" aria-label="Three collaborators, one shared vision">
                <span class="aside-label">Different strengths</span>
                <p class="aside-count">03</p>
                <p class="aside-caption">people, one shared point of view.</p>
                <span class="aside-foot">Independent minds / shared craft</span>
            </aside>
        </section>

        <div class="shell">
            <p class="notice"><strong>Sample content:</strong> The names below are yours; roles, biographies, skills, and projects are editable examples. Add profile photos under <code>public/images/profiles/</code> and set each photo path in <code>app/Controllers/Home.php</code>.</p>
        </div>

        <section class="section shell" id="people" aria-labelledby="people-title">
            <div class="section-heading">
                <div>
                    <p class="section-kicker">The people</p>
                    <h2 id="people-title">Good work starts<br>with good people.</h2>
                </div>
                <p class="section-intro">Three individual perspectives, with room for each person’s story, craft, and strengths.</p>
            </div>

            <div class="people-grid">
                <?php foreach ($people as $person): ?>
                    <article class="person-card">
                        <div class="person-topline">
                            <span>Portfolio profile</span>
                            <span><?= esc($person['number']) ?></span>
                        </div>
                        <?php if (! empty($person['photo'])): ?>
                            <img class="avatar-photo" src="<?= esc(base_url($person['photo'])) ?>" alt="Portrait of <?= esc($person['name']) ?>">
                        <?php else: ?>
                            <div class="avatar" aria-hidden="true"><?= esc($person['initials']) ?></div>
                        <?php endif; ?>
                        <h3><?= esc($person['name']) ?></h3>
                        <p class="person-role"><?= esc($person['role']) ?></p>
                        <p class="person-bio"><?= esc($person['bio']) ?></p>
                        <a class="profile-link" href="<?= esc(site_url('people/' . $person['slug'])) ?>">View full profile <span aria-hidden="true">&rarr;</span></a>
                        <ul class="skill-list" aria-label="Sample skills">
                            <?php foreach ($person['skills'] as $skill): ?>
                                <li><?= esc($skill) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="work-section" id="work" aria-labelledby="work-title">
            <div class="shell">
                <div class="section-heading">
                    <div>
                        <p class="section-kicker">Selected work</p>
                        <h2 id="work-title">Ideas, made tangible.</h2>
                    </div>
                    <p class="section-intro">A few sample concepts to show how each profile could feature a project.</p>
                </div>

                <div class="work-grid">
                    <?php foreach ($people as $person): ?>
                        <article class="work-card">
                            <span class="work-number"><?= esc($person['number']) ?> / Concept</span>
                            <h3><?= esc($person['project']) ?></h3>
                            <p><?= esc($person['description']) ?></p>
                            <p class="work-byline">A sample by <?= esc($person['name']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="approach shell" aria-labelledby="approach-title">
            <div>
                <p class="section-kicker">How we work</p>
                <h2 id="approach-title">Thoughtful by design.<br>Better together.</h2>
            </div>
            <div class="approach-copy">
                <p>This shared portfolio is a starting point: bring each person’s experience into focus, show the work behind it, and make it easy for visitors to understand how your strengths complement one another.</p>
                <div class="approach-values" aria-label="Team values">
                    <span>Curiosity</span>
                    <span>Clarity</span>
                    <span>Care</span>
                </div>
            </div>
        </section>

        <section class="contact shell" id="contact" aria-labelledby="contact-title">
            <div>
                <p class="section-kicker">Get in touch</p>
                <h2 id="contact-title">Contact the team.</h2>
                <p class="contact-note">Reach out to any of us by email or phone. Facebook account names are listed as provided.</p>
            </div>
            <div class="contact-grid">
                <?php foreach ($people as $person): ?>
                    <article class="contact-person">
                        <h3><?= esc($person['name']) ?></h3>
                        <a href="<?= esc('mailto:' . $person['email']) ?>">
                            <span class="contact-label">Email</span>
                            <span class="contact-value"><?= esc($person['email']) ?></span>
                        </a>
                        <a href="<?= esc('tel:' . preg_replace('/[^0-9+]/', '', $person['phone'])) ?>">
                            <span class="contact-label">Phone</span>
                            <span class="contact-value"><?= esc($person['phone']) ?></span>
                        </a>
                        <p>
                            <span class="contact-label">Facebook</span>
                            <span class="contact-value"><?= esc($person['facebook']) ?></span>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

<?= $this->endSection() ?>
