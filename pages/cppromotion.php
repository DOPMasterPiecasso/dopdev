<?php
// Singapore Company Profile Website Promotion
$waNumber = '6282125189383';
$waBase = 'https://wa.me/' . $waNumber;

function getWaLink($msg, $waBase) {
    return $waBase . '?text=' . rawurlencode($msg);
}

$waConcept = getWaLink("Hi Dopdev, I'd like a free website concept. My business is: ", $waBase);
$waStarter = getWaLink("Hi Dopdev, I'd like to get started with the Starter package (S\$1,270). My business is: ", $waBase);
$waPro = getWaLink("Hi Dopdev, I'd like to choose the Professional package (S\$2,130). My business is: ", $waBase);
$waPremium = getWaLink("Hi Dopdev, I'd like to get a Premium website (S\$3,410). My business is: ", $waBase);
$waRevamp = getWaLink("Hi Dopdev, I'd like a free review of my current website. My website is: ", $waBase);
$waCare = getWaLink("Hi Dopdev, I'd like to ask about your website care plans. My website is: ", $waBase);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOPDEV | A Professional Website That Builds Trust · Singapore Company Profiles</title>
    <meta name="description" content="Fixed-price company profile websites for Singapore businesses. Custom design, mobile-friendly and SEO-ready. Packages from S$1,270, ready in 10–25 business days.">
    <link rel="icon" type="image/webp" href="/logo/logo.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1A1A1A;       /* Monochrome Primary (Black) */
            --primary-hover: #333333;
            --secondary: #1A1A1A;     /* Black / Dark Surface */
            --tertiary: #FFFFFF;      /* White */
            --neutral: #888888;       /* Cool Grey */
            --surface: #1A1A1A;       /* Dark Solid Accent */
            --accent: #F5F5F5;        /* Light Grey Tint */
            --border-line: #E5E5E5;
            --border-dark: #333333;
            --font-swiss: "Helvetica Neue", Helvetica, Arial, sans-serif;
            --font-mono: "JetBrains Mono", monospace;
            --radius: 8px;
            --max-w: 900px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            background: var(--tertiary);
            color: var(--secondary);
            font-family: var(--font-swiss);
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        body {
            line-height: 1.6;
            font-size: 1rem;
            color: var(--secondary);
            background: var(--tertiary);
            overflow-x: hidden;
        }

        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-swiss);
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.15;
            color: var(--secondary);
        }

        .hero-title {
            font-size: clamp(2.35rem, 5.2vw, 4rem);
            font-weight: 700;
            letter-spacing: -0.035em;
            line-height: 1.1;
        }

        .section-title {
            font-size: clamp(1.85rem, 3.6vw, 2.5rem);
            letter-spacing: -0.03em;
            line-height: 1.15;
        }

        .mono {
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .text-accent-red {
            color: var(--secondary);
            text-decoration: underline;
            text-decoration-thickness: 3px;
            text-underline-offset: 6px;
        }

        p {
            max-width: 72ch;
            color: #3d4342;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* Layout Structure */
        .container {
            width: 100%;
            max-width: var(--max-w);
            margin-left: auto;
            margin-right: auto;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        .section-gap {
            padding-top: clamp(4rem, 8vw, 7.5rem);
            padding-bottom: clamp(4rem, 8vw, 7.5rem);
            border-bottom: 1px solid var(--border-line);
        }

        /* Swiss Grid System Utilities */
        .grid-swiss-12 {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 1.5rem;
        }

        /* Navigation */
        .navbar {
            position: relative;
            z-index: 100;
            background: #FFFFFF;
            border-bottom: 1px solid var(--border-line);
            height: 72px;
            display: flex;
            align-items: center;
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .nav-brand img {
            height: 32px;
            width: auto;
            display: block;
        }

        .brand-badge {
            background: var(--secondary);
            color: var(--tertiary);
            padding: 0.2rem 0.5rem;
            font-size: 0.7rem;
            font-family: var(--font-mono);
            border-radius: 4px;
            letter-spacing: 0.08em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
            font-size: 0.9375rem;
            font-weight: 500;
        }

        .nav-links a {
            color: #4a504f;
            transition: color 200ms ease;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        /* Buttons */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background-color: var(--secondary);
            color: var(--tertiary);
            font-family: var(--font-swiss);
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 12px 22px;
            border-radius: var(--radius);
            border: 1px solid var(--secondary);
            cursor: pointer;
            transition: background-color 200ms ease, transform 150ms ease, box-shadow 200ms ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            text-align: center;
        }

        .btn-primary:hover {
            background-color: #333333;
            border-color: #333333;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .btn-primary:active {
            transform: translateY(1px);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background-color: transparent;
            color: var(--secondary);
            font-family: var(--font-swiss);
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 12px 22px;
            border-radius: var(--radius);
            border: 1.5px solid var(--neutral);
            cursor: pointer;
            transition: all 200ms ease;
            text-align: center;
        }

        .btn-secondary:hover {
            background-color: var(--accent);
            border-color: var(--secondary);
            color: var(--secondary);
        }

        .btn-white {
            background-color: var(--tertiary);
            color: var(--secondary);
            border: 1px solid var(--tertiary);
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 12px 22px;
            border-radius: var(--radius);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 200ms ease;
        }

        .btn-white:hover {
            background-color: var(--accent);
            transform: translateY(-1px);
        }

        /* Hero Section */
        .hero-section {
            padding-top: 30px;
            padding-bottom: clamp(3.5rem, 6vw, 5.5rem);
            border-bottom: 1px solid var(--border-line);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            background-color: var(--accent);
            border: 1px solid var(--border-line);
            padding: 0.4rem 0.85rem;
            border-radius: 4px;
            margin-bottom: 1.75rem;
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            color: var(--secondary);
        }

        .hero-badge-dot {
            width: 8px;
            height: 8px;
            background-color: var(--secondary);
            border-radius: 50%;
            display: inline-block;
        }

        .hero-sub {
            font-size: 1.125rem;
            line-height: 1.6;
            color: #434a49;
            margin-top: 1.5rem;
            margin-bottom: 2.25rem;
        }

        .hero-action-group {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            align-items: flex-start;
        }

        .hero-subtext {
            font-size: 0.875rem;
            color: #636b6a;
        }

        .hero-trust-bar {
            margin-top: 2.5rem;
            padding-top: 1.75rem;
            border-top: 1px solid var(--border-line);
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem 2.5rem;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            color: var(--secondary);
            font-weight: 500;
        }

        .trust-item svg {
            color: var(--primary);
            flex-shrink: 0;
        }

        /* Hero Right Data Card */
        .hero-card {
            background-color: var(--secondary);
            color: var(--tertiary);
            border-radius: var(--radius);
            padding: 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid var(--border-dark);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .hero-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background-color: var(--tertiary);
        }

        .hero-card-header {
            border-bottom: 1px solid var(--border-dark);
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .hero-card-metric {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            margin-bottom: 1.5rem;
        }

        .hero-card-metric-num {
            font-family: var(--font-mono);
            font-size: 2.75rem;
            font-weight: 700;
            line-height: 1;
            color: var(--tertiary);
        }

        .hero-card-footer {
            border-top: 1px solid var(--border-dark);
            padding-top: 1.25rem;
            margin-top: 1.5rem;
            font-family: var(--font-mono);
            font-size: 0.75rem;
            color: var(--neutral);
            display: flex;
            justify-content: space-between;
        }

        /* Problem Section */
        .problem-intro {
            font-size: 1.125rem;
            color: #555d5c;
            margin-top: 1rem;
            margin-bottom: 2.5rem;
        }

        .problem-card {
            background: var(--tertiary);
            border: 1px solid var(--border-line);
            border-radius: var(--radius);
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 200ms ease;
        }

        .problem-card:hover {
            border-color: var(--neutral);
        }

        .card-number {
            font-family: var(--font-mono);
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 1.25rem;
        }

        .problem-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
        }

        .problem-outro {
            margin-top: 2.5rem;
            padding: 1.25rem 1.75rem;
            background: var(--accent);
            border-left: 3px solid var(--secondary);
            border-radius: 0 var(--radius) var(--radius) 0;
            font-size: 1rem;
            color: var(--secondary);
            font-weight: 500;
        }

        /* Offer Section (The Enquiry-Ready Landing Page) */
        .offer-box {
            border: 2px solid var(--secondary);
            border-radius: var(--radius);
            background: var(--tertiary);
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .offer-header-banner {
            background: var(--secondary);
            color: var(--tertiary);
            padding: 0.65rem 1.5rem;
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            letter-spacing: 0.08em;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .offer-body {
            padding: clamp(2rem, 4vw, 3rem);
        }

        .price-badge-wrap {
            display: flex;
            align-items: baseline;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .price-current {
            font-family: var(--font-mono);
            font-size: clamp(2.5rem, 4.5vw, 3.5rem);
            font-weight: 700;
            color: var(--secondary);
            letter-spacing: -0.04em;
        }

        .price-old {
            font-family: var(--font-mono);
            font-size: 1.5rem;
            color: var(--neutral);
            text-decoration: line-through;
        }

        .price-sub {
            font-family: var(--font-mono);
            font-size: 0.875rem;
            color: #5d6665;
            margin-bottom: 2.25rem;
        }

        .feature-checklist {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.85rem;
            margin-bottom: 2.25rem;
        }

        .feature-checklist li {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            font-size: 0.9675rem;
            color: #2b3030;
        }

        .feature-checklist li svg {
            color: var(--primary);
            flex-shrink: 0;
            margin-top: 0.2rem;
        }

        .not-included-box {
            padding: 1rem 1.25rem;
            background: var(--accent);
            border-radius: var(--radius);
            font-size: 0.875rem;
            color: #555e5d;
            margin-bottom: 2rem;
            border: 1px solid var(--border-line);
        }

        /* Offer Highlight Cards (Side Cards Stacked) */
        .highlight-cards-stack {
            display: flex;
            flex-direction: column;
            border: 2px solid #1A1A1A;
            border-radius: var(--radius);
            box-shadow: 4px 4px 0px #1A1A1A;
            overflow: hidden;
            background: #FAFAFA;
            height: 100%;
        }

        .highlight-card {
            background: #FAFAFA;
            border: none;
            border-radius: 0;
            padding: 1.75rem;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex: 1 1 50%;
            gap: 1rem;
            box-shadow: none;
            transition: background-color 150ms ease;
        }

        .highlight-card + .highlight-card {
            border-top: 2px solid #1A1A1A;
        }

        .highlight-card:hover {
            background-color: #F4F4F4;
        }

        .highlight-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .highlight-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.3rem 0.65rem;
            border-radius: 4px;
            background: #1A1A1A;
            color: #FFFFFF;
        }

        .highlight-badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #10B981;
        }

        .highlight-card-icon {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            background: #FFFFFF;
            border: 1.5px solid #1A1A1A;
            color: #1A1A1A;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .highlight-card-body {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .highlight-card-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #1A1A1A;
            letter-spacing: -0.03em;
            line-height: 1.15;
        }

        .highlight-card-callout {
            font-size: 1.2rem;
            font-weight: 700;
            color: #111111;
            line-height: 1.35;
        }

        .highlight-card-desc {
            font-size: 1.025rem;
            line-height: 1.55;
            color: #3d4342;
        }

        .highlight-card-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding-top: 0.75rem;
            border-top: 1.5px dashed #D0D0D0;
        }

        .highlight-tag-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: #111111;
            background: #EAEAEA;
            border: 1px solid #D5D5D5;
            padding: 0.3rem 0.6rem;
            border-radius: 4px;
            font-family: var(--font-mono);
        }

        /* Revamp & Care Section */
        .service-card {
            background: var(--tertiary);
            border: 1px solid var(--border-line);
            border-radius: var(--radius);
            padding: clamp(1.75rem, 3vw, 2.5rem);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 200ms ease;
        }

        .service-card:hover {
            border-color: var(--secondary);
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        }

        .service-tag {
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--surface);
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .care-table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin: 1.5rem 0;
            border: 1px solid var(--border-line);
            border-radius: var(--radius);
        }

        .care-table {
            width: 100%;
            min-width: 540px;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        .care-table th, .care-table td {
            padding: 0.85rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-line);
        }

        .care-table th {
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            text-transform: uppercase;
            color: #636c6b;
            background: var(--accent);
        }

        .care-table td:first-child {
            font-weight: 600;
            color: var(--secondary);
        }

        .care-table td:nth-child(2) {
            font-family: var(--font-mono);
            font-weight: 600;
            color: var(--primary);
            white-space: nowrap;
        }

        .services-note {
            font-size: 0.8125rem;
            color: #727c7b;
            margin-top: 1.5rem;
            line-height: 1.5;
        }

        /* Value Section & Comparison Table */
        .comparison-table-wrapper {
            overflow-x: auto;
            border: 1px solid var(--border-line);
            border-radius: var(--radius);
            margin-top: 2rem;
            background: var(--tertiary);
        }

        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 580px;
        }

        .comparison-table th, .comparison-table td {
            padding: 1.1rem 1.25rem;
            border-bottom: 1px solid var(--border-line);
            font-size: 0.9375rem;
        }

        .comparison-table th {
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            text-transform: uppercase;
            background: var(--accent);
            color: var(--secondary);
        }

        .comparison-table th.col-accent,
        .comparison-table td.col-accent {
            background-color: var(--accent);
            color: var(--secondary);
            font-weight: 700;
            border-left: 2px solid var(--secondary);
            border-right: 2px solid var(--secondary);
        }

        .comparison-table th.col-accent {
            background-color: var(--secondary);
            color: var(--tertiary);
            border-left: 2px solid var(--secondary);
            border-right: 2px solid var(--secondary);
        }

        /* Portfolio Section */
        .portfolio-card {
            border: 1px solid var(--border-line);
            border-radius: var(--radius);
            background: var(--tertiary);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 200ms ease, box-shadow 200ms ease, border-color 200ms ease;
        }

        .portfolio-card:hover {
            transform: translateY(-2px);
            border-color: var(--secondary);
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        }

        .portfolio-thumb {
            width: 100%;
            height: 220px;
            background-color: var(--accent);
            overflow: hidden;
            border-bottom: 1px solid var(--border-line);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .portfolio-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top;
            transition: transform 300ms ease;
        }

        .portfolio-card:hover .portfolio-thumb img {
            transform: scale(1.02);
        }

        .portfolio-info {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            justify-content: space-between;
        }

        .portfolio-info h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .portfolio-info p {
            font-size: 0.9375rem;
            color: #586160;
            margin-bottom: 1.25rem;
        }

        .portfolio-link {
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--surface);
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            text-transform: uppercase;
        }

        .portfolio-link:hover {
            color: var(--primary);
        }

        /* How it works */
        .steps-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-top: 2.5rem;
        }

        .step-card {
            border: 1px solid var(--border-line);
            border-radius: var(--radius);
            padding: 1.75rem 1.5rem;
            background: var(--tertiary);
            display: flex;
            flex-direction: column;
        }

        .step-num {
            font-family: var(--font-mono);
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 1.25rem;
        }

        .step-card h3 {
            font-size: 1.15rem;
            margin-bottom: 0.5rem;
        }

        .step-card p {
            font-size: 0.9375rem;
            color: #555d5c;
        }

        /* Promise Section */
        .promise-banner {
            background-color: var(--secondary);
            color: var(--tertiary);
            border-radius: var(--radius);
            padding: clamp(2.5rem, 5vw, 4rem);
            border: 1px solid var(--border-dark);
            position: relative;
        }

        .promise-banner h2 {
            color: var(--tertiary);
            font-size: clamp(1.75rem, 3.5vw, 2.5rem);
            margin-bottom: 1rem;
        }

        .promise-banner p {
            color: #c7d0cf;
            font-size: 1.15rem;
            max-width: 65ch;
        }

        /* FAQ Section */
        .faq-list {
            margin-top: 2rem;
            border-top: 1px solid var(--border-line);
        }

        .faq-item {
            border-bottom: 1px solid var(--border-line);
        }

        .faq-button {
            width: 100%;
            background: none;
            border: none;
            padding: 1.5rem 0;
            text-align: left;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: var(--font-swiss);
            font-weight: 600;
            font-size: 1.125rem;
            color: var(--secondary);
            transition: color 150ms ease;
        }

        .faq-button:hover {
            color: var(--primary);
        }

        .faq-icon {
            font-family: var(--font-mono);
            font-size: 1.25rem;
            transition: transform 200ms ease;
            flex-shrink: 0;
            margin-left: 1rem;
            color: var(--neutral);
        }

        .faq-item.active .faq-icon {
            transform: rotate(45deg);
            color: var(--primary);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 250ms ease, padding-bottom 250ms ease;
            color: #4b5352;
            font-size: 0.9675rem;
            line-height: 1.6;
        }

        .faq-item.active .faq-answer {
            padding-bottom: 1.5rem;
        }

        /* Final CTA Section */
        .cta-box {
            background-color: var(--secondary);
            color: var(--tertiary);
            border-radius: var(--radius);
            padding: clamp(3rem, 6vw, 5rem);
            text-align: left;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 1.5rem;
            border: 1px solid var(--border-dark);
        }

        .cta-box h2 {
            color: var(--tertiary);
            font-size: clamp(2rem, 4vw, 3rem);
        }

        .cta-box p {
            color: #d5d5d5;
            font-size: 1.15rem;
        }

        /* Footer */
        .footer {
            padding: 3rem 0;
            background: var(--tertiary);
            border-top: 1px solid var(--border-line);
            font-size: 0.875rem;
            color: #6d7675;
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .footer-line-1 {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
            font-family: var(--font-mono);
            font-size: 0.8125rem;
            color: var(--secondary);
        }

        .footer-line-2 {
            font-size: 0.8125rem;
            color: #828c8b;
        }

        /* Floating WhatsApp for mobile */
        .wa-float-btn {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 200;
            background-color: var(--secondary);
            color: var(--tertiary);
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
            border: 1px solid var(--border-dark);
            transition: transform 200ms ease, background-color 200ms ease;
        }

        .wa-float-btn:hover {
            transform: scale(1.06);
            background-color: #333333;
        }

        /* Side Sticky Banners */
        .side-banner {
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            z-index: 90;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 200ms ease;
        }

        .side-banner-left {
            right: calc(50% + (var(--max-w) / 2) + 16px);
        }

        .side-banner-right {
            left: calc(50% + (var(--max-w) / 2) + 16px);
        }

        .side-banner img {
            margin-top: 50px;
            width: 190px;
            max-width: 14vw;
            height: auto;
            transition: transform 200ms ease, box-shadow 200ms ease;
            border: 3px solid black;
            border-radius: 10px;
        }

        /* Hide side banners if screen is not wide enough */
        @media (max-width: 1320px) {
            .side-banner {
                display: none;
            }
        }

        /* Bottom Sticky Banner */
        .bottom-banner-wrap {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 190;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 1rem 0.75rem 1rem;
            pointer-events: none;
            transition: transform 300ms cubic-bezier(0.16, 1, 0.3, 1), opacity 300ms ease;
        }

        .bottom-banner-wrap.is-closed {
            transform: translateY(120%);
            opacity: 0;
            pointer-events: none;
        }

        .bottom-banner-inner {
            position: relative;
            max-width: min(620px, 94vw);
            width: fit-content;
            display: flex;
            align-items: center;
            pointer-events: auto;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.22);
            overflow: visible;
        }

        .bottom-banner-link {
            display: block;
            width: auto;
            text-decoration: none;
            line-height: 0;
            border-radius: 12px;
            overflow: hidden;
            border: 1.5px solid #1A1A1A;
            background: #1A1A1A;
        }

        .bottom-banner-link img {
            width: 100%;
            max-width: 620px;
            height: auto;
            display: block;
            object-fit: cover;
            transition: transform 200ms ease;
        }

        .bottom-banner-link:hover img {
            transform: scale(1.01);
        }

        .bottom-banner-close {
            position: absolute;
            top: -12px;
            right: -12px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #1A1A1A;
            color: #FFFFFF;
            border: 2px solid #FFFFFF;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: background 150ms ease, transform 150ms ease;
        }

        .bottom-banner-close:hover {
            background: #333333;
            transform: scale(1.1);
        }

        @media (max-width: 768px) {
            .bottom-banner-wrap {
                padding: 0 0.5rem 0.5rem 0.5rem;
            }
            .bottom-banner-close {
                top: -10px;
                right: -6px;
                width: 28px;
                height: 28px;
            }
            .wa-float-btn {
                bottom: 5.5rem; /* give space so bottom banner doesn't cover WhatsApp button when visible */
            }
        }

        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            .steps-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .grid-swiss-12 {
                grid-template-columns: 1fr;
            }
            .grid-col-8, .grid-col-7, .grid-col-5, .grid-col-4, .grid-col-6,
            .col-span-12, .col-span-8, .col-span-7, .col-span-6, .col-span-5, .col-span-4 {
                grid-column: span 12 !important;
            }
            .highlight-cards-stack {
                height: auto;
            }
            .nav-links {
                display: none;
            }
            .steps-container {
                grid-template-columns: 1fr;
            }
            .hero-card {
                margin-top: 1.5rem;
            }
            .hero-action-group {
                width: 100%;
            }
            .btn-primary:not(.nav-btn-wa), .btn-secondary, .btn-white {
                width: 100%;
            }
            .nav-btn-wa {
                width: auto !important;
                padding: 8px 14px !important;
                font-size: 0.8125rem !important;
            }
        }

        /* Swiss Grid Span Classes */
        .col-span-12 { grid-column: span 12; }
        .col-span-8  { grid-column: span 8; }
        .col-span-7  { grid-column: span 7; }
        .col-span-6  { grid-column: span 6; }
        .col-span-5  { grid-column: span 5; }
        .col-span-4  { grid-column: span 4; }

        /* Company Profile Package Cards */
        .package-card {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .package-card .offer-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .package-card .price-current {
            font-size: 2rem;
        }

        .package-card .price-sub {
            margin-bottom: 1.25rem;
        }

        .package-card .feature-checklist {
            gap: 0.55rem;
            margin-bottom: 1.25rem;
        }

        .package-card .feature-checklist li {
            font-size: 0.85rem;
            line-height: 1.45;
        }

        .package-card .feature-checklist li svg {
            width: 15px;
            height: 15px;
        }

        .package-ready {
            margin-top: auto;
            padding: 0.75rem 0;
            border-top: 1px solid var(--border-line);
            font-family: var(--font-mono);
            font-size: 0.72rem;
            color: #5d6665;
        }

        .package-card .btn-primary {
            width: 100%;
            padding: 11px 14px;
            font-size: 0.875rem;
            margin-top: 1rem;
        }

        .package-card.is-featured {
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.14);
        }

        @media (max-width: 768px) {
            .package-card .price-current {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>

    <!-- Sticky Side Banners -->
    <a href="<?php echo htmlspecialchars($waConcept); ?>" target="_blank" rel="noopener noreferrer" class="side-banner side-banner-right" aria-label="WhatsApp Offer Left Banner">
        <img src="/images/banner/left.webp" alt="DOPDEV Promotion Banner" width="160" height="480">
    </a>
    <a href="<?php echo htmlspecialchars($waConcept); ?>" target="_blank" rel="noopener noreferrer" class="side-banner side-banner-left" aria-label="WhatsApp Offer Right Banner">
        <img src="/images/banner/kanan.webp" alt="DOPDEV Promotion Banner" width="160" height="480">
    </a>

    <!-- 1. Navbar -->
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="/" class="nav-brand">
                <img src="/logo/logodophitam.webp" alt="DOPDEV">
            </a>
            <!-- <nav class="nav-links">
                <a href="#offer">Packages</a>
                <a href="#services">Revamp & Care</a>
                <a href="#what-you-get">What You Get</a>
                <a href="#how-it-works">Process</a>
                <a href="#faq">Questions</a>
            </nav> -->
            <a href="<?php echo htmlspecialchars($waConcept); ?>" target="_blank" rel="noopener noreferrer" class="btn-primary nav-btn-wa" style="padding: 9px 18px; font-size: 0.875rem;">
                WhatsApp Us
            </a>
        </div>
    </header>

    <main>
        <!-- 2. Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="grid-swiss-12" style="align-items: center;">
                    <div class="col-span-7">
                        <div class="hero-badge">
                            <span class="hero-badge-dot"></span>
                            <span>Company profile websites · From S$1,270 · Ready in 14 days</span>
                        </div>
                        <h1 class="hero-title">
                            A Professional Website That <span class="text-accent-red">Builds Trust.</span> Ready in 14 Days.
                        </h1>
                        <p class="hero-sub">
                            Company profile websites for Singapore businesses that want to look professional, build credibility and win more customers. Fixed price. Custom design. No hidden costs.
                        </p>
                        <div class="hero-action-group">
                            <a href="<?php echo htmlspecialchars($waConcept); ?>" target="_blank" rel="noopener noreferrer" class="btn-primary" style="font-size: 1.05rem; padding: 14px 26px;">
                                Get Your Free Website Concept on WhatsApp
                            </a>
                            <span class="hero-subtext">Tell us about your business and we'll show you how your new website could look before you commit.</span>
                        </div>
                        <div class="hero-trust-bar">
                            <div class="trust-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Custom design</span>
                            </div>
                            <div class="trust-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Mobile-friendly</span>
                            </div>
                            <div class="trust-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Hosting + domain setup in Year 1</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-5">
                        <div class="hero-card">
                            <div class="hero-card-header">
                                <div class="mono" style="color: var(--neutral); margin-bottom: 0.25rem;">STANDARDS & SLA</div>
                                <h3 style="color: var(--tertiary); font-size: 1.35rem;">Singapore Standard Spec</h3>
                            </div>
                            <div class="hero-card-metric">
                                <span class="mono" style="color: var(--neutral);">Turnaround</span>
                                <div class="hero-card-metric-num">14 DAYS</div>
                            </div>
                            <div class="hero-card-metric">
                                <span class="mono" style="color: var(--neutral);">Fixed Rate From</span>
                                <div class="hero-card-metric-num" style="color: var(--tertiary);">S$1,270</div>
                            </div>
                            <div class="hero-card-metric" style="margin-bottom: 0;">
                                <span class="mono" style="color: var(--neutral);">Upfront Commitment</span>
                                <div style="font-family: var(--font-mono); font-size: 1.25rem; font-weight: 600; color: #fff;">S$0 (Concept First)</div>
                            </div>
                            <div class="hero-card-footer">
                                <span>VERIFIED SPEC 2026</span>
                                <span>SG COMPANY PROFILE</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Problem Section -->
        <section class="section-gap">
            <div class="container">
                <div class="mono text-accent-red" style="margin-bottom: 0.5rem;">01 / MARKET REALITY</div>
                <h2 class="section-title">
                    When potential customers search for your company online, your website is often the first thing they see.
                </h2>
                <p class="problem-intro">
                    A professional website helps you:
                </p>

                <div class="grid-swiss-12">
                    <div class="col-span-4 problem-card">
                        <div>
                            <div class="card-number">01 / TRUST</div>
                            <h3>Build trust with potential customers</h3>
                            <p>A clean, complete website makes your business look credible from the very first visit.</p>
                        </div>
                    </div>

                    <div class="col-span-4 problem-card">
                        <div>
                            <div class="card-number">02 / EXPERTISE</div>
                            <h3>Showcase your services and expertise</h3>
                            <p>Present what you do clearly so customers understand the value you bring.</p>
                        </div>
                    </div>

                    <div class="col-span-4 problem-card">
                        <div>
                            <div class="card-number">03 / GROWTH</div>
                            <h3>Generate enquiries and stand out</h3>
                            <p>Look more professional than competitors and make it easy for customers to reach you.</p>
                        </div>
                    </div>
                </div>

                <div class="problem-outro">
                    If your website looks outdated, incomplete or difficult to navigate, customers may choose a competitor instead. Your website should work as hard as your business does.
                </div>
            </div>
        </section>

        <!-- 4. Offer Section -->
        <section id="offer" class="section-gap">
            <div class="container">
                <div class="mono text-accent-red" style="margin-bottom: 0.5rem;">02 / THE SOLUTION</div>
                <h2 class="section-title">A Professional Company Website, Without the Agency Price Tag.</h2>
                <p style="margin-top: 0.75rem; margin-bottom: 2.5rem;">
                    We build custom company profile websites designed to make your business look credible, communicate clearly and turn visitors into enquiries. Starting from S$1,270. One-time payment. Clear scope. No surprise add-ons.
                </p>

                <div class="grid-swiss-12">
                    <!-- Starter Package -->
                    <div class="col-span-4">
                        <div class="offer-box package-card">
                            <div class="offer-header-banner" style="font-size: 0.7rem; padding: 0.6rem 1.15rem;">
                                <span>STARTER</span>
                                <span>5 PAGES</span>
                            </div>
                            <div class="offer-body">
                                <div class="price-badge-wrap">
                                    <div class="price-current">S$1,270</div>
                                </div>
                                <div class="price-sub">One-time payment</div>
                                <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">A professional online presence</h3>
                                <p style="font-size: 0.875rem; line-height: 1.5; margin-bottom: 1.25rem;">
                                    Perfect for small businesses looking to establish credibility online.
                                </p>

                                <ul class="feature-checklist">
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Up to 5 website pages</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Custom website design</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Mobile-responsive layout</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Home, About, Services, Contact and one additional page</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>WhatsApp and contact buttons</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Contact enquiry form</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Basic SEO setup</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Google-friendly website structure</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>SSL certificate</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Hosting and domain setup for Year 1</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>2 rounds of revisions</span>
                                    </li>
                                </ul>

                                <div class="package-ready">Ready in 10–14 business days</div>
                                <a href="<?php echo htmlspecialchars($waStarter); ?>" target="_blank" rel="noopener noreferrer" class="btn-primary">
                                    Get Started
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Professional Package -->
                    <div class="col-span-4">
                        <div class="offer-box package-card is-featured">
                            <div class="offer-header-banner" style="font-size: 0.7rem; padding: 0.6rem 1.15rem;">
                                <span>PROFESSIONAL</span>
                                <span>POPULAR</span>
                            </div>
                            <div class="offer-body">
                                <div class="price-badge-wrap">
                                    <div class="price-current">S$2,130</div>
                                </div>
                                <div class="price-sub">One-time payment</div>
                                <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">Everything your business needs to stand out</h3>
                                <p style="font-size: 0.875rem; line-height: 1.5; margin-bottom: 1.25rem;">
                                    Ideal for established businesses that need more space to showcase their services, portfolio and company information.
                                </p>

                                <ul class="feature-checklist">
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Up to 8 website pages</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Custom design tailored to your brand</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Mobile-responsive layout</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Services and detailed service pages</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Company profile and team section</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Portfolio or project showcase</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Testimonials and reviews section</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Contact form and WhatsApp integration</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Google Maps integration</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Basic SEO setup</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>SSL certificate</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Hosting and domain setup for Year 1</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>2 rounds of revisions</span>
                                    </li>
                                </ul>

                                <div class="package-ready">Ready in 14–18 business days</div>
                                <a href="<?php echo htmlspecialchars($waPro); ?>" target="_blank" rel="noopener noreferrer" class="btn-primary">
                                    Choose Professional
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Premium Package -->
                    <div class="col-span-4">
                        <div class="offer-box package-card">
                            <div class="offer-header-banner" style="font-size: 0.7rem; padding: 0.6rem 1.15rem;">
                                <span>PREMIUM</span>
                                <span>12 PAGES</span>
                            </div>
                            <div class="offer-body">
                                <div class="price-badge-wrap">
                                    <div class="price-current">S$3,410</div>
                                </div>
                                <div class="price-sub">One-time payment</div>
                                <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">A complete digital presence</h3>
                                <p style="font-size: 0.875rem; line-height: 1.5; margin-bottom: 1.25rem;">
                                    For companies that need a comprehensive website to showcase their expertise, services, projects and brand identity.
                                </p>

                                <ul class="feature-checklist">
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Up to 12 website pages</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Premium custom website design</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Mobile-responsive layout</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Advanced service pages</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Company profile and team showcase</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Portfolio and project gallery</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Testimonials and client showcase</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Blog or insights section</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Contact forms and WhatsApp integration</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Google Maps integration</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Enhanced SEO structure</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>SSL certificate</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Hosting and domain setup for Year 1</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>2 rounds of revisions</span>
                                    </li>
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span>Priority project support</span>
                                    </li>
                                </ul>

                                <div class="package-ready">Ready in 18–25 business days</div>
                                <a href="<?php echo htmlspecialchars($waPremium); ?>" target="_blank" rel="noopener noreferrer" class="btn-primary">
                                    Get a Premium Website
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid-swiss-12" style="margin-top: 1.5rem;">
                    <div class="col-span-6">
                        <div class="highlight-cards-stack">
                            <div class="highlight-card">
                                <div class="highlight-card-header">
                                    <span class="highlight-badge">
                                        <span class="highlight-badge-dot"></span>
                                        GUARANTEE
                                    </span>
                                    <div class="highlight-card-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                            <polyline points="9 12 11 14 15 10"></polyline>
                                        </svg>
                                    </div>
                                </div>
                                <div class="highlight-card-body">
                                    <h3 class="highlight-card-title">Free Concept First</h3>
                                    <p class="highlight-card-callout">
                                        See your website concept before you pay.
                                    </p>
                                    <p class="highlight-card-desc">
                                        We prepare a design concept so you can see how your website could look before making a commitment. If it's not right, you walk away freely.
                                    </p>
                                </div>
                                <div class="highlight-card-tags">
                                    <span class="highlight-tag-pill">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        S$0 Upfront
                                    </span>
                                    <span class="highlight-tag-pill">Pay only if approved</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-6">
                        <div class="highlight-cards-stack">
                            <div class="highlight-card">
                                <div class="highlight-card-header">
                                    <span class="highlight-badge">
                                        <span class="highlight-badge-dot"></span>
                                        YEAR 1 INCLUDED
                                    </span>
                                    <div class="highlight-card-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect>
                                            <rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect>
                                            <line x1="6" y1="6" x2="6.01" y2="6"></line>
                                            <line x1="6" y1="18" x2="6.01" y2="18"></line>
                                        </svg>
                                    </div>
                                </div>
                                <div class="highlight-card-body">
                                    <h3 class="highlight-card-title">All-Inclusive Setup</h3>
                                    <p class="highlight-card-callout">
                                        Domain, hosting and SSL handled.
                                    </p>
                                    <p class="highlight-card-desc">
                                        Hosting and domain setup for Year 1 are included. We take care of the technical details so you can focus on running your business.
                                    </p>
                                </div>
                                <div class="highlight-card-tags">
                                    <span class="highlight-tag-pill">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        Domain &amp; Hosting
                                    </span>
                                    <span class="highlight-tag-pill">SSL Included</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. Revamp & Care Section -->
        <section id="services" class="section-gap">
            <div class="container">
                <div class="mono text-accent-red" style="margin-bottom: 0.5rem;">03 / EXTENDED SERVICES</div>
                <h2 class="section-title">Already have a website? Or need one looked after?</h2>
                <p style="margin-top: 0.75rem; margin-bottom: 2.5rem;">
                    Two more ways we help Singapore businesses, whether you build with us or not.
                </p>

                <div class="grid-swiss-12">
                    <!-- Card 1: Website Revamp -->
                    <div class="col-span-12 service-card">
                        <div>
                            <div class="service-tag">Website Revamp</div>
                            <h3 style="font-size: 1.65rem; margin-bottom: 0.65rem; line-height: 1.3;">Your business has grown. Your website should too.</h3>
                            <div class="mono" style="font-size: 1.25rem; font-weight: 700; color: var(--primary); margin-bottom: 1.15rem;">
                                From S$450 one-time
                            </div>
                            <p style="font-size: 1.05rem; line-height: 1.6; color: #4c5352; margin-bottom: 1.75rem;">
                                An outdated website can make your business look less professional than it really is. We redesign your existing website to make it more modern, mobile-friendly and easier for customers to navigate.
                            </p>

                            <div class="mono" style="font-size: 0.8125rem; color: #626a69; margin-bottom: 0.85rem; font-weight: 600; letter-spacing: 0.05em;">WHAT IS INCLUDED:</div>
                            <ul class="feature-checklist" style="margin-bottom: 2rem; font-size: 1.05rem;">
                                <li style="font-size: 1.05rem;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>Website review</span>
                                </li>
                                <li style="font-size: 1.05rem;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>Modern design refresh</span>
                                </li>
                                <li style="font-size: 1.05rem;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>Mobile responsiveness improvements</span>
                                </li>
                                <li style="font-size: 1.05rem;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>Improved navigation and layout</span>
                                </li>
                                <li style="font-size: 1.05rem;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>Clear contact and enquiry buttons</span>
                                </li>
                                <li style="font-size: 1.05rem;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>Basic speed improvements</span>
                                </li>
                                <li style="font-size: 1.05rem;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>2 rounds of revisions</span>
                                </li>
                            </ul>
                        </div>
                        <a href="<?php echo htmlspecialchars($waRevamp); ?>" target="_blank" rel="noopener noreferrer" class="btn-secondary" style="font-size: 1rem; padding: 14px 26px;">
                            Get a Free Website Review
                        </a>
                    </div>

                    <!-- Card 2: Website Care -->
                    <div class="col-span-12 service-card">
                        <div>
                            <div class="service-tag">Website Care</div>
                            <h3 style="font-size: 1.65rem; margin-bottom: 0.65rem; line-height: 1.3;">Keep your website running smoothly.</h3>
                            <div class="mono" style="font-size: 1.25rem; font-weight: 700; color: var(--primary); margin-bottom: 0.75rem;">
                                From S$39 per month
                            </div>
                            <p style="font-size: 1.05rem; line-height: 1.6; color: #4c5352; margin-bottom: 1.25rem;">
                                Your website doesn't stop after launch. Choose a maintenance plan to keep it updated, secure and running smoothly. No long-term contracts. Cancel anytime.
                            </p>

                            <div class="care-table-wrapper">
                                <table class="care-table">
                                    <thead>
                                        <tr>
                                            <th>Package</th>
                                            <th>Price</th>
                                            <th>Scope</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Basic</td>
                                            <td>S$39 / mo</td>
                                            <td>Uptime monitoring, backup monitoring, basic security checks and technical support.</td>
                                        </tr>
                                        <tr>
                                            <td>Standard</td>
                                            <td>S$99 / mo</td>
                                            <td>Everything in Basic, plus software and website updates, speed monitoring and 1 hour of content updates per month.</td>
                                        </tr>
                                        <tr>
                                            <td>Premium</td>
                                            <td>S$189 / mo</td>
                                            <td>Everything in Standard, plus 3 hours of content updates per month, a monthly website report and priority support.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <a href="<?php echo htmlspecialchars($waCare); ?>" target="_blank" rel="noopener noreferrer" class="btn-secondary" style="font-size: 1rem; padding: 14px 26px;">
                            Ask About Website Care
                        </a>
                    </div>
                </div>

                <div class="services-note">
                    Prices shown are starting prices. Hosting, domain renewals and third-party services are quoted separately unless included in your proposal. We confirm the final price after reviewing your requirements.
                </div>
            </div>
        </section>

        <!-- 6. Value Section -->
        <section id="why-dopdev" class="section-gap">
            <div class="container">
                <div class="mono text-accent-red" style="margin-bottom: 0.5rem;">04 / WHY DOPDEV</div>
                <h2 class="section-title">Professional website development shouldn't cost thousands more than necessary.</h2>
                <p style="margin-top: 0.75rem; margin-bottom: 2rem;">
                    Here's how a DOPDEV company profile website compares with DIY builders and traditional agencies.
                </p>

                <div class="comparison-table-wrapper">
                    <table class="comparison-table">
                        <thead>
                            <tr>
                                <th>Criteria</th>
                                <th>DIY Website Builder</th>
                                <th>Traditional Agency</th>
                                <th class="col-accent">DOPDEV</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Design</strong></td>
                                <td>Templates</td>
                                <td>Custom</td>
                                <td class="col-accent"><strong>Custom</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Pricing</strong></td>
                                <td>Subscription + extras</td>
                                <td>Higher project cost</td>
                                <td class="col-accent"><strong>Fixed price</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Technical setup</strong></td>
                                <td>You handle it</td>
                                <td>Included</td>
                                <td class="col-accent"><strong>Included</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Mobile-friendly</strong></td>
                                <td>Depends on template</td>
                                <td>Yes</td>
                                <td class="col-accent"><strong>Yes</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Communication</strong></td>
                                <td>Self-service</td>
                                <td>Meetings</td>
                                <td class="col-accent"><strong>WhatsApp &amp; Email</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Project timeline</strong></td>
                                <td>Depends on you</td>
                                <td>Several weeks</td>
                                <td class="col-accent"><strong>10–25 business days</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 7. What You Get Section -->
        <section id="what-you-get" class="section-gap">
            <div class="container">
                <div class="mono text-accent-red" style="margin-bottom: 0.5rem;">05 / WHAT YOU GET</div>
                <h2 class="section-title">Designed around your business.</h2>
                <p style="margin-top: 0.75rem; margin-bottom: 2.5rem;">
                    Not another generic template. Every website is built around your brand, your industry and your customers.
                </p>

                <div class="grid-swiss-12">
                    <div class="col-span-4 problem-card">
                        <div>
                            <div class="card-number">01 / DESIGN</div>
                            <h3>Designed around your business</h3>
                            <p>Not another generic template. Your website is designed around your brand, your industry and your customers.</p>
                        </div>
                    </div>

                    <div class="col-span-4 problem-card">
                        <div>
                            <div class="card-number">02 / MOBILE</div>
                            <h3>Mobile-first design</h3>
                            <p>Your website looks great and works smoothly on mobile phones, tablets and desktops.</p>
                        </div>
                    </div>

                    <div class="col-span-4 problem-card">
                        <div>
                            <div class="card-number">03 / ENQUIRIES</div>
                            <h3>Built to generate enquiries</h3>
                            <p>Easy-to-find contact information, WhatsApp buttons and enquiry forms help customers reach you.</p>
                        </div>
                    </div>

                    <div class="col-span-4 problem-card">
                        <div>
                            <div class="card-number">04 / SEO</div>
                            <h3>Google-friendly foundation</h3>
                            <p>We set up the technical basics to help search engines understand your website.</p>
                        </div>
                    </div>

                    <div class="col-span-4 problem-card">
                        <div>
                            <div class="card-number">05 / SETUP</div>
                            <h3>We handle the technical setup</h3>
                            <p>Domain, hosting configuration, SSL and deployment. We take care of the details so you can focus on your business.</p>
                        </div>
                    </div>

                    <div class="col-span-4 problem-card">
                        <div>
                            <div class="card-number">06 / PRICING</div>
                            <h3>Clear pricing</h3>
                            <p>Know exactly what you're paying for before the project starts. Fixed price with no hidden development fees.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. How it works -->
        <section id="how-it-works" class="section-gap">
            <div class="container">
                <div class="mono text-accent-red" style="margin-bottom: 0.5rem;">06 / WORKFLOW</div>
                <h2 class="section-title">From idea to live website in 4 simple steps.</h2>

                <div class="steps-container">
                    <div class="step-card">
                        <div class="step-num">01</div>
                        <h3>Tell us about your business.</h3>
                        <p>Send us your company name, services and website requirements through WhatsApp.</p>
                    </div>

                    <div class="step-card">
                        <div class="step-num">02</div>
                        <h3>Get your free concept.</h3>
                        <p>We'll prepare a design concept so you can see how your website could look before making a commitment.</p>
                    </div>

                    <div class="step-card">
                        <div class="step-num">03</div>
                        <h3>Approve &amp; start.</h3>
                        <p>Happy with the direction? Confirm your package and pay the 50% deposit to begin development.</p>
                    </div>

                    <div class="step-card">
                        <div class="step-num">04</div>
                        <h3>Launch your website.</h3>
                        <p>We'll complete the website, review everything with you and launch once approved. Pay the remaining 50% before launch.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 9. Promise Section -->
        <section class="section-gap" style="border-bottom: none;">
            <div class="container">
                <div class="promise-banner">
                    <div class="mono" style="color: var(--primary); margin-bottom: 0.5rem;">ZERO FINANCIAL RISK</div>
                    <h2>Our promise</h2>
                    <p>
                        You see the concept before you pay. If the direction isn't right, you walk away and owe nothing. No commitment, no upfront payment for the concept.
                    </p>
                </div>
            </div>
        </section>

        <!-- 10. FAQ Section -->
        <section id="faq" class="section-gap">
            <div class="container">
                <div class="mono text-accent-red" style="margin-bottom: 0.5rem;">07 / TRANSPARENCY</div>
                <h2 class="section-title">Questions</h2>

                <div class="faq-list">
                    <div class="faq-item">
                        <button class="faq-button" type="button">
                            <span>How much does a company profile website cost?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            Our company profile websites start at S$1,270 for up to 5 pages. Larger websites are available at S$2,130 and S$3,410, depending on the package and requirements.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-button" type="button">
                            <span>Is there any hidden cost?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            No hidden development fees. Hosting and domain setup for the first year are included in our packages. Renewal costs and third-party services, if applicable, will be clearly communicated before your project starts.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-button" type="button">
                            <span>Do I need to pay upfront?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            We offer a free website concept before you commit. Once you approve the concept, a 50% deposit is required to begin development. The remaining 50% is payable before launch.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-button" type="button">
                            <span>How long does it take to build my website?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            Most projects are completed within 10–25 business days, depending on the package, content readiness and feedback turnaround.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-button" type="button">
                            <span>Do you provide the content?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            We can guide you on the content required for each page. You can provide your company information, services, photos and existing materials, and we'll help structure them for the website.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-button" type="button">
                            <span>Will my website work on mobile phones?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            Yes. Every website we build is designed to work across mobile phones, tablets and desktop devices.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-button" type="button">
                            <span>Can I update my website after launch?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            Yes. Depending on your website setup, we can provide training or ongoing website maintenance services.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-button" type="button">
                            <span>Will my website rank on Google?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            We provide basic SEO setup and a Google-friendly website structure. However, search rankings depend on multiple factors, and no website developer can guarantee a specific ranking.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 11. Final CTA Section -->
        <section class="section-gap" style="border-bottom: none;">
            <div class="container">
                <div class="cta-box">
                    <div class="mono" style="color: var(--neutral);">LIMITED LAUNCH OFFER</div>
                    <h2>Get your professional company website at a special price.</h2>
                    <p>
                        Starter S$1,270 · Professional S$2,130 · Premium S$3,410. Send us your company name and we'll prepare a free website concept for your business. No commitment. No upfront payment for the concept.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem; align-items: flex-start; width: 100%;">
                        <a href="<?php echo htmlspecialchars($waConcept); ?>" target="_blank" rel="noopener noreferrer" class="btn-white" style="font-size: 1.05rem; padding: 14px 28px;">
                            Get My Free Website Concept on WhatsApp
                        </a>
                        <span style="font-size: 0.8125rem; color: #a3a3a3;">Let's make your business look as professional as it really is.</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- 12. Footer -->
    <footer class="footer">
        <div class="container footer-content">
            <div class="footer-line-1">
                <span>DOPDEV · Web Design &amp; Development Studio · dopdev.com</span>
                <span>SINGAPORE TIME ZONE (UTC+8)</span>
            </div>
            <div class="footer-line-2">
                By messaging us, you consent to us using your details to respond to your enquiry (PDPA).
            </div>
        </div>
    </footer>

    <!-- Bottom Sticky Banner with Close Button -->
    <div class="bottom-banner-wrap" id="bottomBanner">
        <div class="bottom-banner-inner">
            <button type="button" class="bottom-banner-close" id="closeBottomBanner" aria-label="Close Promotion Banner">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
            <a href="<?php echo htmlspecialchars($waConcept); ?>" target="_blank" rel="noopener noreferrer" class="bottom-banner-link" aria-label="Claim Limited Offer on WhatsApp">
                <img src="/images/banner/bottom.webp" alt="Limited Launch Offer Promotion" width="1086" height="159" loading="lazy">
            </a>
        </div>
    </div>

    <!-- WhatsApp Floating Button -->
    <a href="<?php echo htmlspecialchars($waConcept); ?>" target="_blank" rel="noopener noreferrer" class="wa-float-btn" aria-label="Chat on WhatsApp">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
        </svg>
    </a>

    <!-- Minimal Vanilla Script for FAQ & Banner Close -->
    <script>
        // FAQ Accordion
        document.querySelectorAll('.faq-button').forEach(function(button) {
            button.addEventListener('click', function() {
                var item = button.parentElement;
                var answer = item.querySelector('.faq-answer');
                var isOpen = item.classList.contains('active');

                // Close all others
                document.querySelectorAll('.faq-item').forEach(function(otherItem) {
                    otherItem.classList.remove('active');
                    otherItem.querySelector('.faq-answer').style.maxHeight = null;
                });

                if (!isOpen) {
                    item.classList.add('active');
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                }
            });
        });

        // Bottom Banner Close Functionality
        (function() {
            var banner = document.getElementById('bottomBanner');
            var closeBtn = document.getElementById('closeBottomBanner');
            if (banner && closeBtn) {
                closeBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    banner.classList.add('is-closed');
                    setTimeout(function() {
                        banner.style.display = 'none';
                    }, 350);
                });
            }
        })();
    </script>
</body>
</html>