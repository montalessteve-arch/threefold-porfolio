<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Projects — Threefold<?= $this->endSection() ?>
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
            margin: 17px 0 35px;
            max-width: 600px;
        }

        .project-grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .project-card {
            background: var(--card);
            border: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            min-height: 255px;
            padding: 23px;
        }

        .project-contributor {
            color: var(--accent-dark);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .1em;
            margin: 0;
            text-transform: uppercase;
        }

        .project-card h2 {
            font-family: var(--serif);
            font-size: 25px;
            font-weight: 400;
            letter-spacing: -.03em;
            line-height: 1.15;
            margin: 22px 0 9px;
        }

        .project-description {
            color: var(--muted);
            font-size: 13px;
            margin: 0 0 22px;
        }

        .technology-list {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            list-style: none;
            margin: auto 0 0;
            padding: 0;
        }

        .technology-list li {
            background: #e9eee8;
            border-radius: 999px;
            color: #43584c;
            font-size: 10px;
            padding: 5px 9px;
        }

        .empty-state {
            background: #eeece5;
            border-left: 3px solid var(--accent);
            color: var(--muted);
            padding: 18px 20px;
        }

        .empty-state p {
            margin: 0;
        }

        .empty-state code {
            color: var(--ink);
        }

        @media (max-width: 800px) {
            .project-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 580px) {
            .page-shell {
                padding: 45px 21px 65px;
            }

            .project-grid {
                grid-template-columns: 1fr;
            }

            .project-card {
                min-height: 0;
            }
        }
    </style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
    <main class="page-shell">
        <p class="eyebrow">Our work</p>
        <h1 class="page-title">Projects &amp; practice.</h1>
        <p class="page-intro">Projects are loaded from the database, with each entry showing its contributor and the tools behind it.</p>

        <?php if ($projects === []): ?>
            <div class="empty-state">
                <p>No projects have been added yet. Set up the database, run <code>php spark migrate</code>, then seed examples with <code>php spark db:seed ProjectsSeeder</code>.</p>
            </div>
        <?php else: ?>
            <div class="project-grid">
                <?php foreach ($projects as $project): ?>
                    <article class="project-card">
                        <p class="project-contributor">By <?= esc($project->getContributor()) ?></p>
                        <h2><?= esc($project->getTitle()) ?></h2>
                        <p class="project-description"><?= esc($project->getDescription()) ?></p>
                        <ul class="technology-list" aria-label="Technologies used">
                            <?php foreach ($project->getTechnologies() as $technology): ?>
                                <li><?= esc($technology) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
<?= $this->endSection() ?>
