<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Learn how CI/CD works, from a Git commit to a live site, with a GitHub Actions example and a video lesson.">
    <title>What is CI/CD? A Beginner's Guide</title>
    <style>
        :root {
            color-scheme: dark;
            --background: #0d1522;
            --surface: #172333;
            --border: #304156;
            --muted: #bcc9da;
            --accent: #82ebc5;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: #f5f8fc;
            font: 1rem/1.65 system-ui, sans-serif;
        }

        .container {
            width: min(69rem, calc(100% - 2.5rem));
            margin-inline: auto;
        }

        header, .banner, .section-divider { border-bottom: 1px solid var(--border); }

        header .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            min-height: 4.5rem;
        }

        a { color: inherit; text-underline-offset: .25em; }
        a:hover, .brand { color: var(--accent); }
        a:focus-visible { outline: 2px solid var(--accent); outline-offset: .3rem; }
        .brand { font-weight: 750; text-decoration: none; }
        nav { display: flex; flex-wrap: wrap; gap: .4rem 1.2rem; }

        .banner {
            padding-block: clamp(3rem, 9vw, 7rem);
            background: radial-gradient(ellipse at top right, #194344, transparent 70%);
        }

        .banner .container {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            align-items: center;
            gap: 2rem;
        }

        h1, h2, h3 { margin: 0; line-height: 1.15; }
        h1 { font-size: clamp(2.6rem, 7vw, 5.5rem); letter-spacing: -.06em; }
        h2 { font-size: clamp(1.9rem, 4vw, 3rem); letter-spacing: -.04em; }
        h3 { font-size: 1.2rem; }
        p { margin: .8rem 0 0; color: var(--muted); }
        .banner p { max-width: 39ch; font-size: 1.15rem; }

        .pipeline {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: .4rem;
            margin: 0;
            padding: .65rem;
            border: 1px solid var(--border);
            border-radius: .8rem;
            background: var(--background);
            list-style: none;
        }

        .pipeline li {
            padding: .65rem .15rem;
            border: 1px solid var(--border);
            border-radius: .45rem;
            background: var(--surface);
            text-align: center;
            font: 600 .8rem/1.4 ui-monospace, monospace;
        }

        .pipeline li:last-child { border-color: var(--accent); color: var(--accent); }

        .about { padding-block: clamp(3rem, 7vw, 5rem); }
        .about > p { max-width: 65ch; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem 1.25rem; margin-top: 1.5rem; }
        .button {
            display: inline-block;
            padding: .55rem 1rem;
            border-radius: .45rem;
            background: var(--accent);
            color: var(--background);
            font-weight: 700;
            text-decoration: none;
        }
        .button:hover { background: #a7f5da; color: var(--background); }

        .topics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 1.75rem;
        }

        .topics article, .panel {
            padding: 1.4rem;
            border: 1px solid var(--border);
            border-radius: .8rem;
            background: var(--surface);
        }

        .steps { padding-left: 1.5rem; margin: 1.75rem 0 0; }
        .steps li { padding-left: .35rem; }
        .steps li + li { margin-top: 1rem; }
        .steps li::marker { color: var(--accent); font-weight: 700; }
        .steps p { margin-top: .2rem; }
        .split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: start;
            gap: 1.5rem;
            margin-top: 1.75rem;
        }
        .panel ul { margin-bottom: 0; padding-left: 1.25rem; color: var(--muted); }
        .panel li + li { margin-top: .5rem; }
        code { color: var(--accent); overflow-wrap: anywhere; }
        iframe { display: block; width: 100%; aspect-ratio: 16 / 9; border: 1px solid var(--border); border-radius: .8rem; }
        details { border-bottom: 1px solid var(--border); padding-block: .9rem; }
        details:first-of-type { margin-top: .9rem; }
        summary { cursor: pointer; font-weight: 650; }
        summary:focus-visible { outline: 2px solid var(--accent); outline-offset: .2rem; }
        footer { border-top: 1px solid var(--border); padding-block: 1.35rem; color: var(--muted); }

        @media (max-width: 48rem) {
            .banner .container, .topics, .split { grid-template-columns: 1fr; }
            .pipeline { width: min(100%, 28rem); }
        }

        @media (max-width: 32rem) {
            header .container { flex-direction: column; align-items: flex-start; gap: .35rem; padding-block: .85rem; }
        }
    </style>
</head>
<body>
    <header id="top">
        <div class="container">
            <a class="brand" href="#top">CI/CD Guide</a>
            <nav aria-label="Main navigation">
                <a href="#about">About CI/CD</a>
                <a href="#stages">Pipeline</a>
                <a href="#example">Example</a>
                <a href="#lesson">Video</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="banner" aria-label="Introduction">
            <div class="container">
                <div>
                    <h1>What is CI/CD?</h1>
                    <p>CI/CD automates how teams build, test, and release software so they can ship small changes with confidence.</p>
                    <div class="actions">
                        <a class="button" href="#stages">Explore the pipeline</a>
                        <a href="#lesson">Watch the lesson</a>
                    </div>
                </div>
                <ol class="pipeline" role="list" aria-label="Example CI/CD pipeline">
                    <li>Commit</li>
                    <li>Build</li>
                    <li>Test</li>
                    <li>Deploy</li>
                </ol>
            </div>
        </section>

        <section id="about" class="about container section-divider" aria-labelledby="about-title">
            <h2 id="about-title">About CI/CD</h2>
            <p>A CI/CD pipeline runs a series of automated steps when code changes. It helps teams catch bugs earlier and makes releases repeatable.</p>
            <div class="topics">
                <article>
                    <h3>Continuous integration</h3>
                    <p>Developers merge small changes frequently. Automated builds and tests check each change and surface problems quickly.</p>
                </article>
                <article>
                    <h3>Continuous delivery</h3>
                    <p>Changes that pass the pipeline are kept ready for production. The team decides when to release them.</p>
                </article>
                <article>
                    <h3>Continuous deployment</h3>
                    <p>Every change that passes the required checks is deployed to production automatically.</p>
                </article>
            </div>
        </section>

        <section id="stages" class="about container section-divider" aria-labelledby="stages-title">
            <h2 id="stages-title">How a pipeline works</h2>
            <p>Follow one change from a developer's machine to the live site.</p>
            <ol class="steps">
                <li><strong>Commit and push</strong><p>A developer commits a change in Git and pushes it. A push or pull request can trigger the pipeline.</p></li>
                <li><strong>Build</strong><p>The runner prepares the environment and produces a version of the software that can be tested or published.</p></li>
                <li><strong>Check</strong><p>Automated checks look for problems. If a required check fails, the workflow reports the error and stops the release.</p></li>
                <li><strong>Deploy</strong><p>The checked build is published to an environment. Depending on the team's release policy, this happens automatically or after approval.</p></li>
            </ol>
        </section>

        <section id="example" class="about container section-divider" aria-labelledby="example-title">
            <h2 id="example-title">How this website gets published</h2>
            <p>This project uses GitHub Actions to check its PHP homepage and GitHub Pages to serve the generated HTML.</p>
            <div class="split">
                <article class="panel">
                    <h3>On a pull request to main</h3>
                    <ul>
                        <li>Check PHP syntax with <code>php -l index.php</code>.</li>
                        <li>Render the homepage to <code>public/index.html</code>.</li>
                        <li>Confirm the generated page contains a heading.</li>
                    </ul>
                </article>
                <article class="panel">
                    <h3>On a push to main</h3>
                    <p>After the same checks pass, the workflow uploads the generated site and deploys it to GitHub Pages. Pull request runs provide feedback before a merge.</p>
                </article>
            </div>
        </section>
        
        <section class="about container" aria-labelledby="faq-title">
            <h2 id="faq-title">Common questions</h2>
            <details>
                <summary>What happens if a check fails?</summary>
                <p>The pipeline records the failure. In this project, the deployment job depends on the check job passing, so the last published page stays live.</p>
            </details>
            <details>
                <summary>How do delivery and deployment differ?</summary>
                <p>Continuous delivery keeps a verified build ready for release. Continuous deployment also publishes each change that passes the required checks automatically.</p>
            </details>
            <details>
                <summary>Why run checks on every change?</summary>
                <p>Checking small changes makes problems easier to trace and gives developers feedback while the change is still fresh.</p>
            </details>
        </section>
    </main>

    <footer>
        <div class="container"><a href="#top">Back to top</a></div>
    </footer>
</body>
</html>
