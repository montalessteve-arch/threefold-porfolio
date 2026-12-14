<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Contact — Threefold<?= $this->endSection() ?>
<?= $this->section('styles') ?>
    <style {csp-style-nonce}>
        .page-shell {
            margin: 0 auto;
            max-width: 1160px;
            padding: 62px 32px 88px;
        }

        .contact-layout {
            display: grid;
            gap: 64px;
            grid-template-columns: minmax(0, .8fr) minmax(360px, 1.2fr);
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
            margin: 18px 0 0;
            max-width: 390px;
        }

        .contact-form {
            background: var(--card);
            border: 1px solid var(--line);
            padding: 28px;
        }

        .contact-form label {
            display: block;
            font-size: 12px;
            font-weight: 650;
            margin: 0 0 7px;
        }

        .form-field {
            margin-bottom: 17px;
        }

        .contact-form input,
        .contact-form textarea {
            background: #fbfbf9;
            border: 1px solid #d5d9d2;
            border-radius: 2px;
            color: var(--ink);
            display: block;
            font: inherit;
            font-size: 14px;
            padding: 11px 12px;
            width: 100%;
        }

        .contact-form textarea {
            min-height: 150px;
            resize: vertical;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--accent);
            outline: 2px solid rgba(189, 99, 72, .18);
        }

        .field-error {
            color: #a23832;
            font-size: 12px;
            margin: 5px 0 0;
        }

        .form-success {
            background: #e7f1e8;
            border-left: 3px solid #3c7b4b;
            color: #254c2e;
            font-size: 13px;
            margin: 0 0 18px;
            padding: 12px 15px;
        }

        .submit-button {
            background: var(--ink);
            border: 0;
            border-radius: 999px;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 650;
            padding: 13px 20px;
        }

        .submit-button:hover {
            background: var(--accent-dark);
        }

        .form-note {
            color: var(--muted);
            font-size: 11px;
            margin: 15px 0 0;
        }

        @media (max-width: 760px) {
            .page-shell {
                padding: 45px 21px 65px;
            }

            .contact-layout {
                gap: 32px;
                grid-template-columns: 1fr;
            }

            .contact-form {
                padding: 21px;
            }
        }
    </style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
    <main class="page-shell">
        <div class="contact-layout">
            <div>
                <p class="eyebrow">Say hello</p>
                <h1 class="page-title">Contact us.</h1>
                <p class="page-intro">Send a message to the team. This form validates your details for this demo; it does not save or send submissions.</p>
            </div>

            <form class="contact-form" action="<?= esc(site_url('contact/send')) ?>" method="post">
                <?= csrf_field() ?>

                <?php if ($success !== null): ?>
                    <p class="form-success" role="status"><?= esc($success) ?></p>
                <?php endif; ?>

                <div class="form-field">
                    <label for="name">Name</label>
                    <input id="name" name="name" type="text" maxlength="100" value="<?= esc(old('name')) ?>" autocomplete="name" required>
                    <?php if (isset($errors['name'])): ?>
                        <p class="field-error" role="alert"><?= esc($errors['name']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" maxlength="254" value="<?= esc(old('email')) ?>" autocomplete="email" required>
                    <?php if (isset($errors['email'])): ?>
                        <p class="field-error" role="alert"><?= esc($errors['email']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="subject">Subject</label>
                    <input id="subject" name="subject" type="text" maxlength="150" value="<?= esc(old('subject')) ?>" required>
                    <?php if (isset($errors['subject'])): ?>
                        <p class="field-error" role="alert"><?= esc($errors['subject']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" maxlength="5000" required><?= esc(old('message')) ?></textarea>
                    <?php if (isset($errors['message'])): ?>
                        <p class="field-error" role="alert"><?= esc($errors['message']) ?></p>
                    <?php endif; ?>
                </div>

                <button class="submit-button" type="submit">Validate message</button>
                <p class="form-note">Your submission is not stored in a database or sent to an email address.</p>
            </form>
        </div>
    </main>
<?= $this->endSection() ?>
