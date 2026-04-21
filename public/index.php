<?php

declare(strict_types=1);
?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Smart Job Scam Detection System</title>
    <meta name="description" content="Protect job seekers with instant scam risk detection, keyword intelligence, and admin-controlled security rules.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top app-nav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">JobGuard</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#how-it-works">How it Works</a></li>
                <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
            <a href="#" class="btn btn-outline-light ms-lg-3">Login</a>
        </div>
    </div>
</nav>

<header class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge rounded-pill badge-soft mb-3">AI-ready Job Scam Intelligence</span>
                <h1 class="display-5 fw-bold mb-3">Detect Fake Job Offers in Seconds</h1>
                <p class="lead text-light-emphasis mb-4">Scan emails and job descriptions with weighted keywords, regex patterns, and domain checks. Get instant risk score, reasons, and highlighted suspicious text.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#" class="btn btn-primary btn-lg px-4">Start Free Scan</a>
                    <a href="#how-it-works" class="btn btn-outline-light btn-lg px-4">See Demo</a>
                </div>
                <div class="d-flex gap-4 mt-4 text-light small">
                    <span>✅ 10K+ scans/month</span>
                    <span>✅ 98% threat recall</span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="glass-card p-3 p-md-4">
                    <img src="assets/images/hero-dashboard.svg" class="img-fluid" alt="Scam detection dashboard preview">
                </div>
            </div>
        </div>
    </div>
</header>

<section id="features" class="py-5 bg-dark-subtle">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Powerful Features for Real Protection</h2>
            <p class="text-secondary mb-0">Everything needed for users and admins to detect and manage job scam risks.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <img src="assets/images/icon-risk.svg" alt="Risk score icon" class="mb-3" width="56" height="56">
                    <h5>Risk Scoring Engine</h5>
                    <p>Classifies each report into Safe, Suspicious, or Scam with a transparent 0–100 risk score.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <img src="assets/images/icon-highlight.svg" alt="Suspicious highlight icon" class="mb-3" width="56" height="56">
                    <h5>Suspicious Text Highlighting</h5>
                    <p>Visually highlights dangerous words and phrases so users immediately understand what triggered risk.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card h-100">
                    <img src="assets/images/icon-admin.svg" alt="Admin control icon" class="mb-3" width="56" height="56">
                    <h5>Admin Rule Control</h5>
                    <p>Manage weighted keywords and view all scam reports through a secure admin analytics dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="how-it-works" class="py-5">
    <div class="container py-4">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <img src="assets/images/workflow.svg" class="img-fluid rounded-4 shadow" alt="Workflow illustration">
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">How the Detection Flow Works</h2>
                <div class="step-item"><span>1</span><p>Paste job content or upload TXT/PDF file.</p></div>
                <div class="step-item"><span>2</span><p>Engine runs keyword weights, regex patterns, and domain/email checks.</p></div>
                <div class="step-item"><span>3</span><p>Get risk meter, reasons list, and highlighted suspicious terms instantly.</p></div>
                <div class="step-item"><span>4</span><p>Save scan history and optionally report confirmed scams for admin review.</p></div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3"><h3 class="fw-bold mb-0 counter" data-target="15000">0</h3><small>Total Scans</small></div>
            <div class="col-6 col-md-3"><h3 class="fw-bold mb-0 counter" data-target="4200">0</h3><small>Scams Flagged</small></div>
            <div class="col-6 col-md-3"><h3 class="fw-bold mb-0 counter" data-target="5300">0</h3><small>Users Protected</small></div>
            <div class="col-6 col-md-3"><h3 class="fw-bold mb-0 counter" data-target="99">0</h3><small>% Uptime</small></div>
        </div>
    </div>
</section>

<section id="pricing" class="py-5 bg-dark-subtle">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Simple Pricing</h2>
            <p class="text-secondary">Start free and scale to enterprise protection.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="price-card">
                    <h5>Starter</h5>
                    <h3>$0<span class="text-secondary fs-6"> /month</span></h3>
                    <ul>
                        <li>100 scans/month</li>
                        <li>Risk score + reasons</li>
                        <li>Basic history</li>
                    </ul>
                    <button class="btn btn-outline-primary w-100">Get Started</button>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="price-card featured">
                    <span class="pill">Most Popular</span>
                    <h5>Pro</h5>
                    <h3>$29<span class="text-secondary fs-6"> /month</span></h3>
                    <ul>
                        <li>5,000 scans/month</li>
                        <li>Admin dashboard</li>
                        <li>Custom keyword rules</li>
                    </ul>
                    <button class="btn btn-primary w-100">Start Pro</button>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="py-5">
    <div class="container">
        <div class="cta-card text-center p-4 p-md-5">
            <h2 class="fw-bold mb-2">Ready to stop job scams at scale?</h2>
            <p class="text-secondary mb-4">Deploy in your organization with secure role-based access and API-ready architecture.</p>
            <a class="btn btn-primary btn-lg px-4" href="#">Book a Demo</a>
        </div>
    </div>
</section>

<footer class="py-4 border-top bg-white">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <small class="text-secondary">© <?php echo date('Y'); ?> JobGuard. All rights reserved.</small>
        <div class="d-flex gap-3 small">
            <a href="#" class="link-secondary">Privacy</a>
            <a href="#" class="link-secondary">Terms</a>
            <a href="#" class="link-secondary">Support</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
