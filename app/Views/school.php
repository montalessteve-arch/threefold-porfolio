<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Our School — City College of Calapan<?= $this->endSection() ?>
<?= $this->section('styles') ?>
    <style {csp-style-nonce}>
        .page-shell {
            margin: 0 auto;
            max-width: 1160px;
            padding: 62px 32px 88px;
        }

        .eyebrow {
            color: var(--accent-dark);
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .16em;
            margin: 0 0 13px;
            text-transform: uppercase;
        }

        .page-title {
            font-family: var(--serif);
            font-size: clamp(42px, 6vw, 68px);
            font-weight: 400;
            letter-spacing: -.055em;
            line-height: 1;
            margin: 0;
        }

        .school-intro {
            color: var(--muted);
            font-size: 15px;
            margin: 18px 0 40px;
            max-width: 690px;
        }

        .school-grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .school-card {
            background: var(--card);
            border: 1px solid var(--line);
            padding: 27px;
        }

        .school-card h2 {
            font-family: var(--serif);
            font-size: 29px;
            font-weight: 400;
            letter-spacing: -.035em;
            margin: 0 0 14px;
        }

        .school-card p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .vision-card {
            background: #e9eee8;
            border-color: #e9eee8;
        }

        .vision-card p {
            color: var(--ink);
            font-family: var(--serif);
            font-size: 21px;
            line-height: 1.45;
        }

        .mission-card {
            grid-row: span 2;
        }

        .mission-intro {
            margin-bottom: 17px !important;
        }

        .mission-list {
            counter-reset: mission;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .mission-list li {
            border-top: 1px solid var(--line);
            color: var(--muted);
            counter-increment: mission;
            font-size: 13px;
            padding: 11px 0 11px 31px;
            position: relative;
        }

        .mission-list li::before {
            color: var(--accent-dark);
            content: counter(mission, upper-alpha) ".";
            font-size: 11px;
            font-weight: 700;
            left: 0;
            position: absolute;
            top: 12px;
        }

        .values-card {
            background: var(--ink);
            color: #fff;
        }

        .values-card h2 {
            color: #fff;
        }

        .values-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .values-list li {
            border: 1px solid rgba(255, 255, 255, .26);
            border-radius: 999px;
            color: #edf1ed;
            font-size: 11px;
            padding: 7px 12px;
        }

        @media (max-width: 700px) {
            .page-shell {
                padding: 45px 21px 65px;
            }

            .school-grid {
                grid-template-columns: 1fr;
            }

            .mission-card {
                grid-row: auto;
            }

            .school-card {
                padding: 22px;
            }
        }
    </style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
    <main class="page-shell">
        <p class="eyebrow">Our school</p>
        <h1 class="page-title">City College of Calapan</h1>
        <p class="school-intro">The following Vision, Mission, Philosophy, and Core Values were supplied for this portfolio.</p>

        <div class="school-grid">
            <section class="school-card vision-card" aria-labelledby="vision-title">
                <p class="eyebrow">Vision</p>
                <h2 id="vision-title">A center of inclusive education.</h2>
                <p>Center of Inclusive Education in Building Discipline and Good Character for God and Humanity</p>
            </section>

            <section class="school-card mission-card" aria-labelledby="mission-title">
                <p class="eyebrow">Mission</p>
                <h2 id="mission-title">Whole-person development.</h2>
                <p class="mission-intro">In the pursuit of the vision of the City College of Calapan as an educational institution subscribing to the total development of the youth, the following are the mission statements of the City College of Calapan:</p>
                <ol class="mission-list">
                    <li>To foster the intellectual, moral, social, and creative life of its students through quality, accessible and affordable education.</li>
                    <li>To provide for a general education that will develop the whole human personality and seek to create a cultural environment that will prepare him to be professionally competent for life.</li>
                    <li>To foster awareness of the socio-economic situation, a commitment to its improvement, the development of Civil and Social Responsibility and Discipline.</li>
                    <li>To provide training and experiences in the sciences and professions.</li>
                    <li>To enhance the promotion of our cultural values and foster social awareness and responsiveness towards the upliftment of the youths of Calapan.</li>
                </ol>
            </section>

            <section class="school-card" aria-labelledby="philosophy-title">
                <p class="eyebrow">Philosophy</p>
                <h2 id="philosophy-title">Learning for life.</h2>
                <p>We create possibilities for lifelong learning.</p>
            </section>

            <section class="school-card values-card" aria-labelledby="values-title">
                <p class="eyebrow">Core values</p>
                <h2 id="values-title">What guides us.</h2>
                <ul class="values-list">
                    <li>Discipline</li>
                    <li>Literacy</li>
                    <li>Competency</li>
                </ul>
            </section>
        </div>
    </main>
<?= $this->endSection() ?>
