<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?><?= esc($person['name']) ?> — Threefold<?= $this->endSection() ?>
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
            max-width: 1080px;
            padding: 0 30px;
        }

        .site-header {
            border-bottom: 1px solid rgba(29, 41, 40, .1);
        }

        .nav {
            align-items: center;
            display: flex;
            justify-content: space-between;
            min-height: 78px;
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
            width: 38px;
        }

        .brand-name {
            font-size: 12px;
            font-weight: 750;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .nav a:last-child {
            color: var(--muted);
            font-size: 13px;
            text-decoration-color: #b7bdb5;
            text-underline-offset: 5px;
        }

        main {
            padding-bottom: 80px;
            padding-top: 40px;
        }

        .back-link {
            color: var(--muted);
            font-size: 12px;
            text-decoration-color: #b7bdb5;
            text-underline-offset: 4px;
        }

        .profile {
            align-items: center;
            display: grid;
            gap: 72px;
            grid-template-columns: minmax(240px, .75fr) minmax(0, 1.25fr);
            padding: 58px 0 72px;
        }

        .portrait {
            align-items: center;
            background:
                radial-gradient(circle at 82% 18%, rgba(255, 255, 255, .6) 0 4%, transparent 4.5%),
                linear-gradient(145deg, var(--green), #cbd9ce);
            aspect-ratio: 4 / 5;
            border-radius: 5px 100px 5px 5px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .portrait.has-photo::after {
            display: none;
        }

        .portrait::after {
            border: 1px solid rgba(29, 41, 40, .18);
            border-radius: 50%;
            content: "";
            height: 255px;
            position: absolute;
            right: -52px;
            top: 94px;
            width: 255px;
        }

        .portrait-photo {
            height: 100%;
            inset: 0;
            object-fit: cover;
            position: absolute;
            width: 100%;
        }

        .portrait.has-photo .portrait-number {
            background: rgba(246, 245, 241, .9);
            border-radius: 999px;
            padding: 5px 9px;
        }

        .portrait-number {
            color: #52665a;
            font-size: 10px;
            font-weight: 700;
            left: 25px;
            letter-spacing: .15em;
            position: absolute;
            text-transform: uppercase;
            top: 24px;
        }

        .portrait-initials {
            color: var(--ink);
            font-family: var(--serif);
            font-size: clamp(90px, 15vw, 150px);
            letter-spacing: -.09em;
            line-height: 1;
            position: relative;
            z-index: 1;
        }

        .eyebrow,
        .section-kicker {
            color: var(--accent-dark);
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .16em;
            margin: 0 0 14px;
            text-transform: uppercase;
        }

        h1,
        h2,
        h3 {
            font-family: var(--serif);
            font-weight: 400;
        }

        h1 {
            font-size: clamp(43px, 6vw, 68px);
            letter-spacing: -.055em;
            line-height: 1.02;
            margin: 0;
        }

        .role {
            color: var(--accent-dark);
            font-size: 14px;
            font-weight: 650;
            margin: 14px 0 0;
        }

        .bio {
            color: var(--muted);
            font-size: 16px;
            margin: 24px 0 0;
            max-width: 590px;
        }

        .skills {
            border-top: 1px solid var(--line);
            margin-top: 34px;
            padding-top: 20px;
        }

        .skills h2 {
            font-family: var(--sans);
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .13em;
            margin: 0 0 13px;
            text-transform: uppercase;
        }

        .skill-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .skill-list li {
            background: #e9eee8;
            border-radius: 999px;
            color: #43584c;
            font-size: 11px;
            padding: 7px 12px;
        }

        .sample-note {
            background: #eeece5;
            border-left: 3px solid var(--accent);
            color: #59615d;
            font-size: 12px;
            margin: 0 0 54px;
            padding: 12px 16px;
        }

        .work {
            background: #e9eee8;
            display: grid;
            gap: 44px;
            grid-template-columns: .65fr 1.35fr;
            padding: 38px;
        }

        .work h2 {
            font-size: 35px;
            letter-spacing: -.04em;
            line-height: 1.1;
            margin: 0;
        }

        .work-copy {
            align-self: center;
        }

        .work-copy h3 {
            font-size: 25px;
            margin: 0 0 8px;
        }

        .work-copy p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
            max-width: 550px;
        }

        .work-label {
            color: var(--accent-dark) !important;
            font-size: 10px !important;
            font-weight: 750;
            letter-spacing: .13em;
            margin-bottom: 11px !important;
            text-transform: uppercase;
        }

        .contact-section {
            margin-top: 58px;
        }

        .contact-section h2 {
            font-size: 31px;
            letter-spacing: -.035em;
            margin: 0 0 19px;
        }

        .contact-cards {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .contact-card {
            background: var(--card);
            border: 1px solid var(--line);
            min-width: 0;
            padding: 17px;
        }

        .contact-card a,
        .contact-card p {
            display: flex;
            flex-direction: column;
            gap: 3px;
            margin: 0;
            overflow-wrap: anywhere;
            text-decoration: none;
        }

        .contact-card a:hover {
            color: var(--accent-dark);
        }

        .contact-label {
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .contact-value {
            font-size: 12px;
        }

        .more-people {
            padding-top: 64px;
        }

        .more-people h2 {
            font-size: 31px;
            letter-spacing: -.035em;
            margin: 0 0 20px;
        }

        .people-links {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .people-links a {
            align-items: center;
            background: var(--card);
            border: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            padding: 17px 19px;
            text-decoration: none;
            transition: border-color .2s ease, transform .2s ease;
        }

        .people-links a:hover {
            border-color: #b9c3b9;
            transform: translateY(-2px);
        }

        .people-links span:first-child {
            font-family: var(--serif);
            font-size: 16px;
        }

        .people-links span:last-child {
            color: var(--accent-dark);
            font-size: 12px;
        }

        .footer {
            align-items: center;
            border-top: 1px solid var(--line);
            color: var(--muted);
            display: flex;
            font-size: 11px;
            justify-content: space-between;
            padding-bottom: 24px;
            padding-top: 20px;
        }

        .footer p {
            margin: 0;
        }

        @media (max-width: 700px) {
            .shell {
                padding-left: 21px;
                padding-right: 21px;
            }

            .profile {
                gap: 38px;
                grid-template-columns: 1fr;
                padding: 38px 0 50px;
            }

            .portrait {
                margin: 0 auto;
                max-height: 540px;
                max-width: 430px;
                width: 100%;
            }

            .portrait:not(.has-photo)::after {
                top: 40px;
            }

            .work {
                gap: 18px;
                grid-template-columns: 1fr;
                padding: 26px;
            }

            .contact-cards {
                grid-template-columns: 1fr;
            }

            .more-people {
                padding-top: 48px;
            }
        }

        @media (max-width: 460px) {
            .brand-name {
                font-size: 10px;
            }

            .nav a:last-child {
                font-size: 11px;
            }

            .people-links {
                grid-template-columns: 1fr;
            }

            .footer {
                align-items: start;
                flex-direction: column;
                gap: 7px;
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
    <main class="shell">
        <a class="back-link" href="<?= esc(site_url('/#people')) ?>">&larr; Back to the shared portfolio</a>

        <section class="profile" aria-labelledby="profile-name">
            <div class="portrait<?= ! empty($person['photo']) ? ' has-photo' : '' ?>">
                <span class="portrait-number">Profile <?= esc($person['number']) ?> / 03</span>
                <?php if (! empty($person['photo'])): ?>
                    <img class="portrait-photo" src="<?= esc(base_url($person['photo'])) ?>" alt="Portrait of <?= esc($person['name']) ?>">
                <?php else: ?>
                    <span class="portrait-initials" aria-hidden="true"><?= esc($person['initials']) ?></span>
                <?php endif; ?>
            </div>
            <div>
                <p class="eyebrow">Independent mind / shared craft</p>
                <h1 id="profile-name"><?= esc($person['name']) ?></h1>
                <p class="role"><?= esc($person['role']) ?></p>
                <p class="bio"><?= esc($person['bio']) ?></p>
                <div class="skills">
                    <h2>Skills &amp; focus</h2>
                    <ul class="skill-list">
                        <?php foreach ($person['skills'] as $skill): ?>
                            <li><?= esc($skill) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>

        <p class="sample-note"><strong>Sample profile:</strong> The role, biography, skills, and project below are editable examples. Add this person’s image under <code>public/images/profiles/</code> and set its relative path in <code>app/Controllers/Home.php</code>.</p>

        <section class="work" aria-labelledby="work-heading">
            <div>
                <p class="section-kicker">Selected work</p>
                <h2 id="work-heading">A sample<br>project.</h2>
            </div>
            <div class="work-copy">
                <p class="work-label">Concept / <?= esc($person['number']) ?></p>
                <h3><?= esc($person['project']) ?></h3>
                <p><?= esc($person['description']) ?></p>
            </div>
        </section>

        <section class="contact-section" aria-labelledby="contact-heading">
            <p class="section-kicker">Get in touch</p>
            <h2 id="contact-heading">Contact <?= esc($person['name']) ?>.</h2>
            <div class="contact-cards">
                <article class="contact-card">
                    <a href="<?= esc('mailto:' . $person['email']) ?>">
                        <span class="contact-label">Email</span>
                        <span class="contact-value"><?= esc($person['email']) ?></span>
                    </a>
                </article>
                <article class="contact-card">
                    <a href="<?= esc('tel:' . preg_replace('/[^0-9+]/', '', $person['phone'])) ?>">
                        <span class="contact-label">Phone</span>
                        <span class="contact-value"><?= esc($person['phone']) ?></span>
                    </a>
                </article>
                <article class="contact-card">
                    <p>
                        <span class="contact-label">Facebook</span>
                        <span class="contact-value"><?= esc($person['facebook']) ?></span>
                    </p>
                </article>
            </div>
        </section>

        <section class="more-people" aria-labelledby="more-people-heading">
            <p class="section-kicker">Meet the others</p>
            <h2 id="more-people-heading">Explore the rest of the team.</h2>
            <nav class="people-links" aria-label="Other portfolio profiles">
                <?php foreach ($people as $otherPerson): ?>
                    <?php if ($otherPerson['slug'] !== $person['slug']): ?>
                        <a href="<?= esc(site_url('people/' . $otherPerson['slug'])) ?>">
                            <span><?= esc($otherPerson['name']) ?></span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        </section>
    </main>

<?= $this->endSection() ?>
