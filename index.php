<?php
require_once 'includes/functions.php';
$active_page = 'home';
$base = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtArc | Where Stories Find Their Stage</title>
    <meta name="description" content="ArtArc connects visionary creators with production companies and investors. Transform your ideas into cinematic reality.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php require_once 'includes/navbar.php'; ?>

<!-- HERO SECTION (simplified) -->
<section class="hero-section home-hero-slim">
    <div class="container">
        <h1>Where stories find their<br><span>stage</span></h1>
        <p>Connecting visionary creators with production companies and investors. Transform your ideas into cinematic reality.</p>

        <div class="hero-buttons">
            <?php if (is_logged_in()): ?>
                <a href="pages/dashboard.php" class="btn btn-primary">
                    Go to Dashboard
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="pages/showcase.php" class="btn btn-secondary">Browse Showcase</a>
            <?php else: ?>
                <a href="pages/register.php" class="btn btn-primary">
                    Get Started
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="pages/showcase.php" class="btn btn-secondary">Browse Showcase</a>
            <?php endif; ?>
        </div>

        <p class="home-sub-links">
            <a href="pages/monetization.php">How we earn</a>
            <span>·</span>
            <a href="pages/movies.php">Movies</a>
            <span>·</span>
            <a href="pages/trending.php">Trending</a>
        </p>
    </div>
</section>

<!-- CINEMA STRIP — film-reel aesthetic -->
<section class="cinema-strip-section">
    <div class="container" style="text-align:center;margin-bottom:18px;">
        <h2 style="font-size:1.4rem;font-weight:700;letter-spacing:-0.01em;margin:0 0 6px;">Stories in motion</h2>
        <p style="color:var(--text-muted);font-size:0.9rem;margin:0;">A glimpse of the worlds our creators are building.</p>
    </div>
    <div class="film-reel" aria-hidden="true">
        <div class="film-reel-track">
            <?php
            // 10 unique frames + duplicates for seamless loop. Picsum gives stable images by seed.
            $frames = ['cinema-1', 'noir-2', 'desert-3', 'city-4', 'forest-5', 'ocean-6', 'studio-7', 'street-8', 'mountain-9', 'night-10'];
            $sequence = array_merge($frames, $frames); // duplicate for infinite scroll
            foreach ($sequence as $i => $seed): ?>
                <div class="film-frame">
                    <img src="https://picsum.photos/seed/<?= $seed ?>/300/200" alt="" loading="lazy" width="300" height="200">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <p>
            &copy; 2026 ArtArc. All rights reserved.
            &middot; <a href="pages/legal/platform-terms.php" style="color:var(--text-secondary);">Terms</a>
            &middot; <a href="pages/legal/nda.php" style="color:var(--text-secondary);">NDA</a>
            &middot; <a href="docs/copyright_policy.html" target="_blank" rel="noopener" style="color:var(--text-secondary);">Copyright Policy</a>
        </p>
    </div>
</footer>

<style>
.home-hero-slim { padding: 60px 0 56px; }
.home-hero-slim .how-it-works { display: none; }
.home-sub-links {
    margin-top: 28px;
    font-size: 0.88rem;
    color: var(--text-muted);
    text-align: center;
}
.home-sub-links a { color: var(--text-secondary); transition: color 0.15s; }
.home-sub-links a:hover { color: var(--accent); }
.home-sub-links span { margin: 0 10px; color: var(--border); }

/* ---- Cinema strip ---- */
.cinema-strip-section { padding: 16px 0 80px; }
.film-reel {
    position: relative;
    overflow: hidden;
    background: #0a0a0a;
    /* sprocket holes top + bottom */
    padding: 28px 0;
    background-image:
        radial-gradient(circle at 14px 14px, #fff 0 4px, transparent 4.5px),
        radial-gradient(circle at 14px 14px, #fff 0 4px, transparent 4.5px);
    background-position:
        0 0,
        0 calc(100% - 28px);
    background-size: 28px 28px, 28px 28px;
    background-repeat: repeat-x, repeat-x;
    border-top: 4px solid #000;
    border-bottom: 4px solid #000;
    box-shadow: inset 0 0 60px rgba(0, 0, 0, 0.7);
}
.film-reel-track {
    display: flex;
    gap: 14px;
    width: max-content;
    animation: filmscroll 60s linear infinite;
}
.film-reel:hover .film-reel-track { animation-play-state: paused; }
.film-frame {
    width: 300px;
    height: 200px;
    flex-shrink: 0;
    background: #1a1a1a;
    border: 2px solid #000;
    overflow: hidden;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.6);
}
.film-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    filter: contrast(1.05) saturate(0.9);
    transition: filter 0.3s, transform 0.4s;
}
.film-frame:hover img { filter: contrast(1.1) saturate(1.1); transform: scale(1.04); }
@keyframes filmscroll {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
}
@media (max-width: 720px) {
    .film-frame { width: 220px; height: 150px; }
    .film-reel-track { animation-duration: 45s; }
}
@media (prefers-reduced-motion: reduce) {
    .film-reel-track { animation: none; }
}
</style>

<script src="js/scripts.js"></script>
</body>
</html>
