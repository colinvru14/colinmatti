<?php
include 'contact_submit.php';

// The contact form is sent with fetch() so the page never reloads.
// For those requests, reply with JSON instead of the whole page.
if (isset($_POST['ajax'])) {
  header('Content-Type: application/json');
  echo json_encode(['ok' => $ok, 'message' => strip_tags($result)]);
  exit;
}
?>
<!doctype html>
<html lang="en" class="no-js">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Colin Matti — Full Stack Developer</title>
  <meta name="description" content="Colin Matti is a full stack developer at Shopify building with React, TypeScript, Ruby on Rails and GraphQL." />
  <meta name="theme-color" content="#0a0b0f" />
  <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="preload" as="image" href="images/colin-cutout.webp">
  <link rel="stylesheet" href="styles/index.css?v=5">
  <script>document.documentElement.classList.replace('no-js', 'js');</script>
</head>

<body>

  <!-- ===================== NAV ===================== -->
  <nav id="navbar" aria-label="Main">
    <div class="wrap nav-inner">
      <a href="#top" class="logo" aria-label="Colin Matti, back to top">colinmatti<span class="cursor"></span></a>
      <button class="mobile-menu-toggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="nav-menu">
        <span></span><span></span><span></span>
      </button>
      <div class="nav-menu" id="nav-menu">
        <ul class="nav-links">
          <li><a href="#about">About</a></li>
          <li><a href="#work-experience">Experience</a></li>
          <li><a href="#projects">Projects</a></li>
          <li><a href="#connect">Contact</a></li>
        </ul>
        <div class="nav-social">
          <a href="https://www.linkedin.com/in/colin-vrugteman" target="_blank" rel="noopener" class="icon-btn" aria-label="LinkedIn">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452z"/></svg>
          </a>
          <a href="https://github.com/colinvru14" target="_blank" rel="noopener" class="icon-btn" aria-label="GitHub">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
          </a>
          <a href="https://www.instagram.com/colinvru" target="_blank" rel="noopener" class="icon-btn" aria-label="Instagram">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
          </a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ===================== HERO ===================== -->
  <header class="hero grid-bg" id="top">
    <div class="marks" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
    <div class="hero-inner">
      <h1 class="visually-hidden">Colin Matti, Full Stack Developer</h1>

      <div class="hero-name first display" aria-hidden="true">Colin</div>

      <div class="hero-photo-wrap">
        <img src="images/colin-cutout.webp" alt="Portrait of Colin Matti" class="hero-photo" width="900" height="1297" fetchpriority="high">
      </div>

      <div class="hero-intro">
        <div class="status"><span class="dot"></span>Shipping @ Shopify</div>
        <p>Based in Ontario, Canada, I build fast, well-crafted web and mobile products, from checkout flows to the automation tools merchants rely on.</p>
      </div>

      <div class="hero-meta" aria-hidden="true">
        // based&nbsp;&nbsp;&nbsp;<span>Ontario, CA</span><br>
        // role&nbsp;&nbsp;&nbsp;&nbsp;<span>Full Stack Dev</span><br>
        // uptime&nbsp;&nbsp;<span>since grade 6</span>
      </div>

      <div class="hero-last">
        <div class="hero-name last display" aria-hidden="true">Matti</div>
        <div class="hero-cta">
          <p class="hero-role">Full Stack Developer <span class="at">@shopify</span></p>
          <div class="hero-buttons">
            <a href="resume.pdf" class="btn btn-ghost" download="ColinMattiVrugteman_Resume.pdf">Download resume <span class="arrow">↓</span></a>
            <a href="#connect" class="btn btn-primary">Get in touch <span class="arrow">→</span></a>
          </div>
        </div>
      </div>
    </div>

    <div class="ticker" aria-label="Tech stack">
      <div class="ticker-track">
        <ul>
          <li>React</li><li>TypeScript</li><li>Ruby on Rails</li><li>GraphQL</li><li>React Native</li><li>Kotlin</li><li>Swift</li><li>C</li><li>PHP</li><li>MySQL</li><li>WordPress</li>
        </ul>
        <ul aria-hidden="true">
          <li>React</li><li>TypeScript</li><li>Ruby on Rails</li><li>GraphQL</li><li>React Native</li><li>Kotlin</li><li>Swift</li><li>C</li><li>PHP</li><li>MySQL</li><li>WordPress</li>
        </ul>
      </div>
    </div>
  </header>

  <main>
    <!-- ===================== WHAT I DO ===================== -->
    <section class="disciplines light" aria-labelledby="disc-label">
      <div class="wrap disciplines-head">
        <span class="label" id="disc-label"><b>[ 01 ]</b> What I do</span>
        <span class="label">4 disciplines</span>
      </div>

      <div class="disc-list">
        <div class="disc-row">
          <div class="wrap">
            <span class="disc-index">01</span>
            <h2 class="disc-title display">Full Stack</h2>
            <p class="disc-desc">React and TypeScript up front, Ruby on Rails and GraphQL behind it. Currently building Shopify Flow end to end.<span class="mono">react · typescript · rails · graphql</span></p>
          </div>
        </div>
        <div class="disc-row is-active">
          <div class="wrap">
            <span class="disc-index">02</span>
            <h2 class="disc-title display">Frontend</h2>
            <p class="disc-desc">Helped take Shopify's checkout from three pages to one, and slimmed down express checkout bundles for faster loads and better conversion.<span class="mono">react · typescript · performance</span></p>
          </div>
        </div>
        <div class="disc-row">
          <div class="wrap">
            <span class="disc-index">03</span>
            <h2 class="disc-title display">Mobile</h2>
            <p class="disc-desc">Worked on the Shopify mobile app, helping bring the separate iOS and Android apps together into a single app.<span class="mono">react native · kotlin · swift</span></p>
          </div>
        </div>
        <div class="disc-row">
          <div class="wrap">
            <span class="disc-index">04</span>
            <h2 class="disc-title display">Freelance</h2>
            <p class="disc-desc">Through Papaya Tech Solutions I build websites for local businesses, from the first meeting to launch.<span class="mono">html · css · php · mysql · wordpress · seo</span></p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== ABOUT ===================== -->
    <section class="section grid-bg" id="about">
      <div class="marks" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
      <div class="wrap">
        <div class="section-head reveal">
          <div>
            <span class="label"><b>[ 02 ]</b> About</span>
            <h2 class="section-title display">About <span class="accent">me</span></h2>
          </div>
          <p>Developer, musician, concert regular and sports fan. Hoping to visit every country at some point.</p>
        </div>

        <div class="about-grid">
          <div class="collage reveal">
            <figure class="frame f1"><img src="images/collage/DSC08350.webp" alt="Colin with friends at a Green Bay Packers game" loading="lazy"><figcaption>lambeau_field.jpg</figcaption></figure>
            <figure class="frame f2"><img src="images/collage/IMG_0303.webp" alt="Colin on a rooftop at sunset" loading="lazy"><figcaption>rooftop.jpg</figcaption></figure>
            <figure class="frame f3"><img src="images/collage/IMG_1779.webp" alt="Colin smiling in a food hall" loading="lazy"><figcaption>travel.jpg</figcaption></figure>
          </div>

          <div class="about-copy reveal">
            <p>I'm Colin, a full stack developer at Shopify from Ontario, Canada.</p>
            <p>I grew up in Cambridge, Ontario, and spent a couple of years in Meerhout, Belgium. I've been into technology since I was a kid, and my parents noticed early. They signed me up for an online web development bootcamp in grade 6 and I've been hooked ever since. During the COVID-19 pandemic I started my own side business building websites for small and medium-sized businesses in my area.</p>
            <p>I studied Computer Science at Carleton University in Ottawa and was admitted into Shopify's Dev Degree program, working part time as an intern at Shopify for all four years of university. <a href="https://devdegree.ca/" target="_blank" rel="noopener">Learn more about Dev Degree<img src="images/devdegree.avif" class="devdegree-logo" alt=""></a></p>
            <p>Outside of work I play guitar and piano and listen to a lot of rock, classic rock and country. I've been to over 300 concerts, including the Tragically Hip, Foo Fighters and Zach Bryan. I grew up playing soccer and basketball and still play soccer today, and I follow the San Jose Sharks, Green Bay Packers, Manchester United and Dutch soccer.</p>
          </div>
        </div>

        <div class="stats reveal">
          <div class="stat">
            <div class="stat-num">300<span class="accent">+</span></div>
            <div class="stat-label">concerts attended</div>
          </div>
          <div class="stat">
            <div class="stat-num">4<span class="accent">.</span>89</div>
            <div class="stat-label">Flow app rating, up from 3.4</div>
          </div>
          <div class="stat">
            <div class="stat-num">4<span class="accent">×</span></div>
            <div class="stat-label">Dev Degree placements at Shopify</div>
          </div>
          <div class="stat">
            <div class="stat-num">Gr<span class="accent">.</span>6</div>
            <div class="stat-label">when I wrote my first line of code</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== EXPERIENCE ===================== -->
    <section class="section light" id="work-experience">
      <div class="wrap">
        <div class="section-head reveal">
          <div>
            <span class="label"><b>[ 03 ]</b> Experience</span>
            <h2 class="section-title display">Where I've <span class="accent">shipped</span></h2>
          </div>
          <p>Five years at Shopify across checkout, mobile and Flow, plus my own freelance web studio.</p>
        </div>

        <div class="terminal reveal">
          <div class="term-bar">
            <span class="dots" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="title">~/colin — tree work-experience</span>
          </div>
          <div class="term-body">
            <div class="prompt" aria-hidden="true"><span class="user">colin@matti</span>:~$ <span class="cmd">tree work-experience/</span></div>
            <ul class="tree">
              <li>
                <span class="tree-root">work-experience/</span>
                <ul>
                  <li class="job">
                    <div class="job-head"><span class="job-date">2020 – now</span><span class="job-role">Freelance Web Developer <span class="co">@ Papaya Tech Solutions</span></span></div>
                    <ul>
                      <li class="detail">Built websites for local businesses</li>
                      <li class="detail">Reached out to businesses and ran meetings to scope their needs and requirements</li>
                      <li class="detail">HTML, CSS, SEO, PHP, MySQL, WordPress</li>
                    </ul>
                  </li>
                  <li class="job">
                    <div class="job-head"><span class="job-date">2021 – 2025</span><span class="job-role">Dev Degree Intern <span class="co">@ Shopify</span></span></div>
                    <ul>
                      <li class="detail placement">Placement #1 <span class="tag">React, TypeScript</span>
                        <ul>
                          <li class="detail">Helped bring Shopify's checkout from three pages to one</li>
                          <li class="detail">Made sure express checkout options delivered a good user experience</li>
                        </ul>
                      </li>
                      <li class="detail placement">Placement #2 <span class="tag">React Native, Kotlin, Swift, GraphQL</span>
                        <ul>
                          <li class="detail">Worked on Shopify's mobile app</li>
                          <li class="detail">Helped turn the separate iOS and Android apps into a single app</li>
                        </ul>
                      </li>
                      <li class="detail placement">Placement #3 <span class="tag">React, TypeScript, Ruby on Rails, GraphQL</span>
                        <ul>
                          <li class="detail">Back on my first team, this time as a full stack developer</li>
                          <li class="detail">Reduced the package size of our express checkout options for faster loads and better conversion</li>
                        </ul>
                      </li>
                      <li class="detail placement">Placement #4 <span class="tag">React, TypeScript, Ruby on Rails, GraphQL</span>
                        <ul>
                          <li class="detail">Added limits to a number of actions in Shopify Flow for security</li>
                          <li class="detail">Collaborated with the Flow team to improve the app's experience</li>
                        </ul>
                      </li>
                    </ul>
                  </li>
                  <li class="job">
                    <div class="job-head"><span class="job-date">2025 – now</span><span class="job-role">Full Stack Developer <span class="co">@ Shopify</span></span></div>
                    <ul>
                      <li class="detail">Continuing to improve the user experience of Shopify Flow</li>
                      <li class="detail highlight">Flow's app rating went from 3.4 to <strong>4.89 / 5</strong> while I've been on the team</li>
                      <li class="detail">Work with product management and UX to ship features that match designs and mockups</li>
                      <li class="detail"><span class="blinking-cursor" aria-hidden="true"></span></li>
                    </ul>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== PROJECTS ===================== -->
    <section class="section grid-bg" id="projects">
      <div class="marks" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
      <div class="wrap">
        <div class="section-head reveal">
          <div>
            <span class="label"><b>[ 04 ]</b> Projects</span>
            <h2 class="section-title display">Things I've <span class="accent">built</span></h2>
          </div>
          <p>Side projects, research and client work, from concert logs to quantum-secure messaging.</p>
        </div>

        <div class="projects-grid">
          <article class="project reveal">
            <div class="project-bar"><span class="path">~/projects/<b>crowdnote</b></span><span>● live</span></div>
            <div class="project-visual"><div class="chip"><img src="images/crowdnote.png" alt="CrowdNote logo" loading="lazy"></div></div>
            <div class="project-body">
              <h3 class="project-title">CrowdNote</h3>
              <p class="project-desc">A platform for logging the concerts you've been to. See your photos, videos and the setlist from each show, and share your digital memento with others.</p>
              <ul class="tags"><li>web app</li><li>music</li></ul>
              <div class="project-links">
                <a href="https://crowdnote.colinmatti.com/" class="btn btn-primary" target="_blank" rel="noopener">View project <span class="arrow">↗</span></a>
                <a href="https://github.com/colinvru14/tixstubs" class="btn btn-ghost" target="_blank" rel="noopener">GitHub</a>
              </div>
            </div>
          </article>

          <article class="project reveal">
            <div class="project-bar"><span class="path">~/projects/<b>saigon</b></span><span>○ private</span></div>
            <div class="project-visual"><div class="chip dark"><img src="images/saigon.png" alt="Saigon Solutions logo" loading="lazy"></div></div>
            <div class="project-body">
              <h3 class="project-title">Saigon Solutions</h3>
              <p class="project-desc">An enterprise AI chatbot that keeps sensitive data inside a client's network. Each deployment is custom built and hosted on the client's own cloud provider or on-prem.</p>
              <ul class="tags"><li>ai</li><li>self-hosted</li><li>enterprise</li></ul>
              <div class="project-links">
                <span class="btn btn-ghost" aria-disabled="true">Project is private</span>
              </div>
            </div>
          </article>

          <article class="project reveal">
            <div class="project-bar"><span class="path">~/projects/<b>pqc-secure-messaging</b></span><span>◆ research</span></div>
            <div class="project-visual"><div class="chip"><img src="images/carleton-logo.png" alt="Carleton University logo" loading="lazy"></div></div>
            <div class="project-body">
              <h3 class="project-title">PQCSecureMessaging</h3>
              <p class="project-desc">A networked instant messaging app written in C that uses post-quantum encryption to stay quantum-secure. Built for a research course at Carleton University.</p>
              <ul class="tags"><li>c</li><li>cryptography</li><li>networking</li></ul>
              <div class="project-links">
                <a href="https://github.com/colinvru14/PQCSecureMessaging" class="btn btn-ghost" target="_blank" rel="noopener">GitHub <span class="arrow">↗</span></a>
              </div>
            </div>
          </article>

          <article class="project reveal">
            <div class="project-bar"><span class="path">~/projects/<b>following-feed</b></span><span>● open source</span></div>
            <div class="project-visual"><div class="chip"><img class="app-icon" src="images/followingfeed.png" alt="Following app icon" loading="lazy"></div></div>
            <div class="project-body">
              <h3 class="project-title">Following</h3>
              <p class="project-desc">An iOS app that shows Instagram the way it used to be: a chronological feed of just the people you follow. No Reels, Explore, suggested posts or ads, with native transitions and haptics on top of the web.</p>
              <ul class="tags"><li>ios</li><li>swift</li><li>javascript</li></ul>
              <div class="project-links">
                <a href="https://github.com/colinvru14/FollowingFeed" class="btn btn-ghost" target="_blank" rel="noopener">GitHub <span class="arrow">↗</span></a>
              </div>
            </div>
          </article>

          <article class="project reveal">
            <div class="project-bar"><span class="path">~/projects/<b>papaya-tv</b></span><span>○ coming soon</span></div>
            <div class="project-visual"><div class="chip dark tv"><img src="images/papaya-tv.png" alt="Papaya TV app icon: a blue play button on a dark navy background" loading="lazy"></div></div>
            <div class="project-body">
              <h3 class="project-title">Papaya TV</h3>
              <p class="project-desc">An Apple TV app that turns the M3U playlist or server login from your own provider into a home screen worth browsing, with artwork, profiles, parental controls and iCloud sync. Plays almost anything, using three playback engines, including one I built for MKV.</p>
              <ul class="tags"><li>tvos</li><li>swift</li><li>swiftui</li></ul>
              <div class="project-links">
                <a href="/papaya-tv/" class="btn btn-primary">View project <span class="arrow">→</span></a>
              </div>
            </div>
          </article>

          <article class="project reveal">
            <div class="project-bar"><span class="path">~/clients/<b>bgm-financial</b></span><span>● live</span></div>
            <div class="project-visual"><div class="chip"><img src="images/BGM_Logo_RGB.png" alt="BGM Financial logo" loading="lazy"></div></div>
            <div class="project-body">
              <h3 class="project-title">BGM Financial</h3>
              <p class="project-desc">A website for a financial services company in Cambridge, Ontario, built through my freelance business, Papaya Tech Solutions.</p>
              <ul class="tags"><li>freelance</li><li>client site</li></ul>
              <div class="project-links">
                <a href="http://www.bgmfs.com/index.html" class="btn btn-primary" target="_blank" rel="noopener">View site <span class="arrow">↗</span></a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ===================== CONTACT ===================== -->
    <section class="section light" id="connect">
      <div class="wrap contact-grid">
        <div class="reveal">
          <span class="label"><b>[ 05 ]</b> Contact</span>
          <h2 class="section-title display">Let's build <span class="accent">something</span></h2>
          <p class="contact-lede">Have a project, a role or just want to talk shop? Send me a message and I'll get back to you.</p>
          <div class="contact-direct">
            <a href="mailto:colin@colinmatti.com"><span>Email</span><span>colin@colinmatti.com →</span></a>
            <a href="resume.pdf" download="ColinMattiVrugteman_Resume.pdf"><span>Resume</span><span>PDF, 1 page ↓</span></a>
            <a href="https://www.linkedin.com/in/colin-vrugteman" target="_blank" rel="noopener"><span>LinkedIn</span><span>colin-vrugteman ↗</span></a>
            <a href="https://github.com/colinvru14" target="_blank" rel="noopener"><span>GitHub</span><span>colinvru14 ↗</span></a>
            <a href="https://www.instagram.com/colinvru" target="_blank" rel="noopener"><span>Instagram</span><span>@colinvru ↗</span></a>
          </div>
        </div>

        <form class="contact-form reveal" id="contact-form" method="post" action="#connect">
          <div class="form-row">
            <div class="form-group">
              <label for="firstName">First name</label>
              <input type="text" id="firstName" name="firstName" autocomplete="given-name" required>
            </div>
            <div class="form-group">
              <label for="lastName">Last name</label>
              <input type="text" id="lastName" name="lastName" autocomplete="family-name" required>
            </div>
          </div>
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" autocomplete="email" required>
          </div>
          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6" required></textarea>
          </div>
          <div class="form-trap" aria-hidden="true">
            <label for="website">Leave this field empty</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
          </div>
          <div class="form-status" id="form-status" role="status" aria-live="polite"><?php if (!empty($result)) echo $result; ?></div>
          <button type="submit" name="submit" value="1" class="btn btn-primary submit-button">Send message <span class="arrow">→</span></button>
        </form>
      </div>
    </section>
  </main>

  <!-- ===================== FOOTER ===================== -->
  <footer class="footer">
    <div class="wrap">
      <div class="footer-big display" aria-hidden="true">Colin Matti</div>
      <div class="footer-row">
        <span>&copy; <?php echo date('Y'); ?> Colin Matti · <a href="mailto:colin@colinmatti.com">colin@colinmatti.com</a></span>
        <div class="footer-links">
          <a href="#about">About</a>
          <a href="#work-experience">Experience</a>
          <a href="#projects">Projects</a>
          <a href="#connect">Contact</a>
          <a href="resume.pdf" download="ColinMattiVrugteman_Resume.pdf">Resume</a>
          <a href="work-with-me.html">Work with me</a>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // Mobile menu
    const toggle = document.querySelector('.mobile-menu-toggle');
    const menu = document.getElementById('nav-menu');
    const closeMenu = () => {
      toggle.classList.remove('active');
      menu.classList.remove('active');
      toggle.setAttribute('aria-expanded', 'false');
    };
    toggle.addEventListener('click', () => {
      const open = menu.classList.toggle('active');
      toggle.classList.toggle('active', open);
      toggle.setAttribute('aria-expanded', String(open));
    });
    menu.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));
    document.addEventListener('click', e => { if (!e.target.closest('#navbar')) closeMenu(); });

    // Solid nav after scrolling past the top
    const nav = document.getElementById('navbar');
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 24);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Disciplines: the hovered row becomes the active one
    document.querySelectorAll('.disc-row').forEach(row => {
      row.addEventListener('mouseenter', () => {
        document.querySelectorAll('.disc-row').forEach(r => r.classList.toggle('is-active', r === row));
      });
    });

    // Reveal on scroll
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver(entries => {
        entries.forEach(en => {
          if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
      document.querySelectorAll('.reveal').forEach(el => io.observe(el));
    } else {
      document.querySelectorAll('.reveal').forEach(el => el.classList.add('in'));
    }

    // Contact form: send in the background and show the result in place,
    // so the page doesn't reload or jump. Without JS it falls back to a normal POST.
    const form = document.getElementById('contact-form');
    const formStatus = document.getElementById('form-status');
    const showStatus = (ok, message) => {
      const banner = document.createElement('div');
      banner.className = ok ? 'form-success' : 'form-error';
      banner.textContent = message;
      formStatus.replaceChildren(banner);
    };
    form.addEventListener('submit', async e => {
      e.preventDefault();
      const button = form.querySelector('.submit-button');
      const label = button.innerHTML;
      button.disabled = true;
      button.textContent = 'Sending…';
      const data = new FormData(form);
      data.append('submit', '1');
      data.append('ajax', '1');
      try {
        const res = await fetch(window.location.pathname, { method: 'POST', body: data });
        const json = await res.json();
        showStatus(json.ok, json.message);
        if (json.ok) form.reset();
      } catch (err) {
        showStatus(false, 'There was an error sending your message. Please try again.');
      } finally {
        button.disabled = false;
        button.innerHTML = label;
      }
    });
  </script>
</body>

</html>
