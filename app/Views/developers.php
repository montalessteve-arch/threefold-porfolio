<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Developer Info — Threefold<?= $this->endSection() ?>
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

        .page-intro {
            color: var(--muted);
            font-size: 15px;
            margin: 18px 0 18px;
            max-width: 640px;
        }

        .details-note {
            background: #eeece5;
            border-left: 3px solid var(--accent);
            color: #59615d;
            font-size: 12px;
            margin: 0 0 32px;
            padding: 12px 15px;
        }

        .developer-grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .developer-card {
            background: var(--card);
            border: 1px solid var(--line);
            min-width: 0;
            padding: 23px;
        }

        .developer-photo {
            aspect-ratio: 4 / 3;
            border-radius: 3px 55px 3px 3px;
            display: block;
            margin-bottom: 20px;
            object-fit: cover;
            width: 100%;
        }

        .developer-number {
            color: var(--accent-dark);
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .developer-card h2 {
            font-family: var(--serif);
            font-size: 23px;
            font-weight: 400;
            letter-spacing: -.025em;
            line-height: 1.2;
            margin: 9px 0 4px;
        }

        .developer-role {
            color: var(--muted);
            font-size: 11px;
            margin: 0 0 13px;
        }

        .developer-card dl {
            margin: 18px 0 0;
        }

        .developer-card dt {
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .12em;
            padding-top: 10px;
            text-transform: uppercase;
        }

        .developer-card dd {
            font-size: 12px;
            margin: 3px 0 11px;
            overflow-wrap: anywhere;
        }

        .developer-card a {
            text-decoration-color: #b7bdb5;
            text-underline-offset: 3px;
        }

        .skills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            list-style: none;
            margin: 14px 0 0;
            padding: 0;
        }

        .skills li {
            background: #e9eee8;
            border-radius: 999px;
            color: #43584c;
            font-size: 9px;
            padding: 5px 8px;
        }

        @media (max-width: 850px) {
            .developer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 580px) {
            .page-shell {
                padding: 45px 21px 65px;
            }

            .developer-grid {
                grid-template-columns: 1fr;
            }

            .developer-card {
                padding: 20px;
            }
        }
    </style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
    <main class="page-shell">
        <p class="eyebrow">Meet the team</p>
        <h1 class="page-title">Developer information.</h1>
        <p class="page-intro">Individual profiles, contact links, and skills for the three members of this portfolio.</p>
        <p class="details-note">Roles and skills are draft examples. GitHub usernames and student information were not provided, so they are not displayed.</p>

        <div class="developer-grid">
            <?php foreach ($people as $person): ?>
                <article class="developer-card">
                    <?php if (! empty($person['photo'])): ?>
                        <img class="developer-photo" src="<?= esc(base_url($person['photo'])) ?>" alt="Portrait of <?= esc($person['name']) ?>">
                    <?php endif; ?>
                    <span class="developer-number">Member <?= esc($person['number']) ?></span>
                    <h2><?= esc($person['name']) ?></h2>
                    <p class="developer-role">Draft role: <?= esc($person['role']) ?></p>
                    <p class="page-intro"><?= esc($person['bio']) ?></p>
                    <ul class="skills" aria-label="Draft skills">
                        <?php foreach ($person['skills'] as $skill): ?>
                            <li><?= esc($skill) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <dl>
                        <dt>Email</dt>
                        <dd><a href="<?= esc('mailto:' . $person['email']) ?>"><?= esc($person['email']) ?></a></dd>
                        <dt>Phone</dt>
                        <dd><a href="<?= esc('tel:' . preg_replace('/[^0-9+]/', '', $person['phone'])) ?>"><?= esc($person['phone']) ?></a></dd>
                        <dt>Facebook</dt>
                        <dd><?= esc($person['facebook']) ?></dd>
                    </dl>
                </article>
            <?php endforeach; ?>
        </div>
    </main>
<?= $this->endSection() ?>
