<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no" />
    <title>Download Instagram, Facebook, and TikTok Videos - Universaldownloader.net </title>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <link rel="canonical" href="https://universaldownloader.net" />
    <!-- Basic Meta Tags -->
    <meta name="description"
        content="Download Instagram, Facebook, and TikTok videos, photos, Reels, IGTV, and stories easily with our free online tool. Compatible with all devices, including mobile phones, tablets, and computers.">
    <meta name="keywords"
        content="Instagram video downloader, Download Instagram photos and videos, Instagram Reels downloader, IGTV video downloader, Carousel album downloader, Instagram story saver, Facebook video downloader, Download Facebook Reels, TikTok video downloader, Online video downloader for Instagram, Facebook, and TikTok, How to download Instagram videos, Save Instagram and Facebook Reels, Download multiple Instagram photos carousel, Download TikTok videos online, Download IGTV videos, Best tool to download Instagram Reels, Free online Instagram downloader, Save Facebook videos to device, Download TikTok videos without watermark, Download high-quality Instagram videos, Download Instagram content for free, Multi-platform video downloader Instagram Facebook TikTok, Instagram Reels video download tool, TikTok to device video downloader, How to save Instagram stories">
    <script>
        const loadCSS = (href) => {
            let link = document.createElement("link");
            link.rel = "stylesheet";
            link.href = href;
            document.head.appendChild(link);
        };
        loadCSS("https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css");
        // loadCSS("https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css");
    </script>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/favicon/apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="MyWebSite" />
    <link rel="manifest" href="{{ asset('assets/img/favicon/site.webmanifest') }}" />
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" /> -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- <link rel="stylesheet" href="https://reelbuckets.nyc3.cdn.digitaloceanspaces.com/universaldownloader/style.css"> -->
    <!-- <link rel="preload" href="{{ asset('assets/css/style.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'"> -->
    <!-- <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" as="font" type="font/woff2" crossorigin> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* --- Full CSS from your previous code --- */
        body {
            font-family: Arial, sans-serif;
        }

        .nav-container {
            position: relative;
            z-index: 1000;
        }

        .custom-heade {
            background: linear-gradient(to right, #FBBB32, #ff416c, #9933ff);
            color: #fff;
            padding: 10px 20px;
            position: relative;
            z-index: 1000;
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-container img {
            max-width: 150px;
            height: auto;
        }

        .mobile-toggle {
            font-size: 26px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            display: none;
        }

        .nav-drawer {
            display: none;
            flex-direction: column;
            width: 100%;
            background-color: transparent;

            padding: 15px 20px;
            animation: slideDown 0.6s ease forwards;
        }


        .nav-drawer a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 0;
        }

        .nav-drawer.show {
            display: flex;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (min-width: 769px) {
            .mobile-toggle {
                display: none;
            }

            .nav-drawer {
                display: none !important;
            }

            .nav-links {
                display: flex;
                gap: 25px;
                justify-content: center;
                flex-grow: 1;
            }

            .nav-links a {
                color: #fff;
                text-decoration: none;
                font-weight: 500;
            }

            .nav-links a:hover {
                color: #f3f3f3;
            }
        }

        @media (max-width: 768px) {
            .mobile-toggle {
                display: block;
            }

            .nav-links {
                display: none;
            }
        }

        .input-container {
            display: flex;
            max-width: 700px;
            border: 3px solid #ff3c7e;
            border-radius: 6px;
            overflow: hidden;
            background-color: white;
        }

        .input-container input[type="text"]::-webkit-input-placeholder {
            color: #e5cefd;
            opacity: 1;
        }

        .input-container button.Subscribe-btn {
            background: linear-gradient(90deg, #ffb347 0%, #ff7e5f 35%, #ff3c7e 65%, #a838f4 100%);
            color: rgb(240, 240, 240);
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.3s ease;
            border: none;
            padding: 7px 14px;
            border-radius: 5px;


        }

        .guide_card {
            border-radius: 10px;
            background-color: #F0F2F4;
            border: none;
            font-weight: 500;
            font-size: 13px;
            line-height: 18px;
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-container img {
            max-width: 150px;
            height: auto;
        }

        .mobile-toggle {
            font-size: 26px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            display: none;
        }

        .nav-drawer {
            display: none;
            flex-direction: column;
            width: 100%;
            background-color: transparent;
            padding: 15px 20px;
            animation: slideDown 0.6s ease forwards;
        }

        .nav-drawer a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 0;
        }

        .nav-drawer.show {
            display: flex;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (min-width: 769px) {
            .mobile-toggle {
                display: none;
            }

            .nav-drawer {
                display: none !important;
            }

            .nav-links {
                display: flex;
                gap: 25px;
                justify-content: center;
                flex-grow: 1;
            }

            .nav-links a {
                font-size: 18px;
                color: #fff;
                text-decoration: none;
                font-weight: 500;
            }

            .nav-links a:hover {
                color: #f3f3f3;
            }
        }

        @media (max-width: 768px) {
            .mobile-toggle {
                display: block;
            }

            .nav-links {
                display: none;
            }
        }

        /* Loader Styles */
        .loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .spinner {
            border: 5px solid #f3f3f3;
            border-top: 5px solid #4a90e2;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .hidden {
            display: none;
        }

        .container.text-center.py-5 {
            text-align: center;
            padding-top: 3rem;
            padding-bottom: 3rem;
        }

        .input-container {
            display: flex;
            align-items: center;
            height: 56px;
            width: 100%;
            max-width: 567px;
            background-color: #F0F2F4;
            border-radius: 15px;
            margin: 0 auto;
            padding: 10px;
            gap: 10px;
        }

        .input-container .icon img {
            width: 20px;
            height: 20px;
        }

        .input-container input {
            flex-grow: 1;
            border: none;
            outline: none;
            font-size: 16px;
            background-color: transparent;
        }



        /* Platform Buttons */
        .platform-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 3px;
            justify-content: center;
            margin-top: 15px;
        }

        .platform-card {
            display: flex;
            align-items: center;
            gap: 5px;
            background-color: #fbf4ff;
            border-radius: 8px;
            padding: 6px 24px;
            text-decoration: none;
            color: #000;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .platform-card:hover {
            background-color: #f6ebfc;
        }

        .platform-icon {
            width: 40px;
            height: 40px;
        }

        .icon-text {
            display: inline;
        }

        @media (max-width: 768px) {
            .icon-text {
                display: none;
            }

            .platform-icon {
                width: 30px;
                height: 30px;
            }

            .platform-card {
                padding: 3px;
            }
        }

        .img-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 20%;
            max-width: 600px;
            background-color: transparent;
            overflow: hidden;
            border-radius: 10px;
            position: relative;
            margin: 0 auto;
        }

        .img_thumbnail {
            height: 20px;
            max-height: 30vh;
            background-color: transparent;
            width: 50%;
            border-radius: 10px;
        }

        .video-container {
            position: relative;
            width: 100%;
            max-width: 540px;
            margin: 35px auto 25px auto;
            box-shadow: 0 6px 24px 0 rgba(36, 36, 62, 0.18), 0 1.5px 8px rgba(0, 0, 0, 0.07);
            border-radius: 18px;
            background: #fff;
            overflow: hidden;
            aspect-ratio: 16/9;
            background: #000;
        }

        .video-thumbnail {
            width: 100%;
            height: 100%;
            min-width: 100%;
            min-height: 100%;
            max-width: 100%;
            max-height: 100%;
            display: block;
            border-radius: 18px;
            object-fit: contain;
            /* ensures full video is visible, may add black bars */
            background: #000;
            outline: none;
            position: absolute;
            top: 0;
            left: 0;
        }

        .video-container.fullscreen,
        .video-container.fullscreen .video-thumbnail {
            border-radius: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            min-height: 100vh !important;
            max-height: 100vh !important;
            background: #000 !important;
        }

        .overlay-play-btn {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #ab3fdd;
            color: #fff;
            border-radius: 50%;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 3px 12px rgba(123, 65, 255, 0.18);
            cursor: pointer;
            transition: background 0.23s, color 0.23s, box-shadow 0.23s;
            z-index: 2;
            border: 4px solid #fff;
        }

        .overlay-play-btn:hover {
            background: #ff416c;
            color: #fff;
            box-shadow: 0 2px 10px #ff416c42;
        }

        /* ---- Custom Controls Bar ---- */
        .custom-controls {
            display: none;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 12px 18px 10px 18px;
            align-items: center;
            gap: 18px;
            border-bottom-left-radius: 18px;
            border-bottom-right-radius: 18px;
            background: linear-gradient(90deg, #ffa730 0%, #ff416c 50%, #9933ff 100%);
            box-shadow: 0 2px 14px #9933ff1a;
            z-index: 9;
        }

        .video-container:hover .custom-controls,
        .video-container:focus-within .custom-controls,
        .video-container.fullscreen .custom-controls {
            display: flex;
            opacity: 1;
            pointer-events: auto;
        }

        .custom-controls button {
            background: none;
            border: none;
            color: #fff;
            font-size: 22px;
            cursor: pointer;
            outline: none;
            margin: 0 3px;
            border-radius: 6px;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            padding: 5px 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .custom-controls button:hover,
        .custom-controls button:focus {
            background: rgba(255, 255, 255, 0.16);
            color: #ff416c;
        }

        /* ---- Progress Bar Matching Theme ---- */
        .progress-container {
            flex: 1;
            height: 7px;
            background: rgba(255, 255, 255, 0.23);
            border-radius: 4px;
            cursor: pointer;
            margin: 0 12px;
            position: relative;
            overflow: hidden;
        }

        #progress-bar {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #9933ff 0%, #ff416c 60%, #ffa730 100%);
            border-radius: 4px;
            transition: width 0.2s;
        }

        /* ---- Beautiful Volume Slider ---- */
        #volume-slider {
            width: 110px;
            height: 5px;
            margin: 0 10px 0 7px;
            accent-color: #39c6f5;
            background: transparent;
            border-radius: 6px;
            outline: none;
            box-shadow: none;
            transition: accent-color 0.3s;
        }

        #volume-slider::-webkit-slider-runnable-track {
            height: 5px;
            background: linear-gradient(90deg, #39c6f5 0%, #9933ff 100%);
            border-radius: 6px;
        }

        #volume-slider::-webkit-slider-thumb {
            appearance: none;
            width: 18px;
            height: 18px;
            background: #fff;
            border: 2px solid #39c6f5;
            border-radius: 50%;
            box-shadow: 0 2px 6px #39c6f550;
            cursor: pointer;
            transition: background 0.3s, border 0.3s;
            margin-top: -7px;
        }

        #volume-slider:focus::-webkit-slider-thumb {
            border-color: #ff416c;
        }

        #volume-slider::-moz-range-thumb {
            width: 18px;
            height: 18px;
            background: #fff;
            border: 2px solid #39c6f5;
            border-radius: 50%;
            box-shadow: 0 2px 6px #39c6f550;
            cursor: pointer;
            transition: background 0.3s, border 0.3s;
        }

        #volume-slider:focus::-moz-range-thumb {
            border-color: #ff416c;
        }

        #volume-slider::-ms-thumb {
            width: 18px;
            height: 18px;
            background: #fff;
            border: 2px solid #39c6f5;
            border-radius: 50%;
            box-shadow: 0 2px 6px #39c6f550;
            cursor: pointer;
            transition: background 0.3s, border 0.3s;
        }

        #volume-slider:focus::-ms-thumb {
            border-color: #ff416c;
        }

        #volume-slider:focus {
            outline: none;
            box-shadow: 0 0 0 2px #ff416c55;
        }

        #volume-slider::-ms-fill-lower {
            background: #39c6f5;
            border-radius: 6px;
        }

        #volume-slider::-ms-fill-upper {
            background: #9933ff;
            border-radius: 6px;
        }

        /* ---- Fullscreen Button Modern Theme ---- */
        #fullscreen-btn {
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
            border-radius: 7px;
            font-size: 22px;
            width: 38px;
            height: 38px;
            padding: 0;
            margin-left: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.18s, border 0.18s, color 0.18s, box-shadow 0.18s;
            box-shadow: 0 2px 8px #9933ff22;
            cursor: pointer;
        }

        #fullscreen-btn:hover,
        #fullscreen-btn:focus {
            background: #9933ff;
            color: #fff;
            border-color: #ff416c;
            box-shadow: 0 4px 12px #ff416c2a;
        }

        @media (max-width: 700px) {
            .video-container {
                max-width: 98vw;
                min-height: 180px;
                border-radius: 12px;
            }

            .video-thumbnail {
                border-radius: 12px;
                min-height: 150px;
                max-height: 250px;
            }

            .video-container.fullscreen .video-thumbnail {
                border-radius: 0 !important;
                min-height: 100vh !important;
                max-height: 100vh !important;
            }

            .custom-controls {
                border-radius: 0 0 12px 12px;
                padding: 10px 8px 8px 8px;
                gap: 10px;
            }

            .overlay-play-btn {
                width: 54px;
                height: 54px;
                font-size: 29px;
            }

            #volume-slider {
                width: 75px;
            }
        }

        @media (max-width: 440px) {
            .custom-controls {
                flex-direction: column;
                align-items: stretch;
                gap: 7px;
            }

            .progress-container {
                margin: 7px 0;
            }

            #volume-slider {
                top: 20px;
            }
        }


        /* Download Button */
        .btn-download {
            background: #1980E6;
            width: 300px;
            height: 48px;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .btn-download {
                width: 100%;
                max-width: 90%;
            }
        }

        .download-section {
            margin-top: 30px;
        }

        .supported-platform {
            font-size: 18px;
            font-weight: 300;
            line-height: 21.09px;
            text-align: center;
            color: #293038;
            margin-top: 15px;
        }

        .btn-download {
            background: #1980E6;
            width: 300px;
            height: 48px;
            top: 350px;
            left: 442px;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .btn-download {
                width: 100%;
                max-width: 90%;
                height: 42px;
                font-size: 14px;
            }
        }

        /* Custom Cards (Features Section) */
        .custom-card,
        .custom-card-left {
            display: flex;
            background-color: #007bff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            color: white;
        }

        .card-text:last-child {
            font-size: 14px;
        }

        .card-left,
        .card-right {
            padding: 20px;
            margin: auto;
        }

        .card-image,
        .card-image-left {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .card-image-left {
            display: flex;
            justify-content: flex-start;
            align-items: center;
        }


        .card-title {
            font-size: 1rem;
            font-weight: 600;
        }

        @media (max-width: 686px) {
            .custom-card {
                flex-direction: column-reverse;
            }

            .custom-card-left {
                flex-direction: column;
            }

            .card-image,
            .card-image-left {
                width: 100%;
            }
        }

        /* FAQ Section */
        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background: white;
            border-radius: 12px;
            margin-bottom: 16px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }

        .faq-item:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-color: #FD7B60;
        }

        .faq-question {
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .faq-question h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #131212;
            margin: 0;
            transition: color 0.3s;
        }

        .faq-item:hover .faq-question h3 {
            color: #EA3E8A;
        }

        .faq-toggle {
            font-size: 1.5rem;
            font-weight: 300;
            color: #ff8e77;
            transition: all 0.3s;
        }

        .faq-item.active .faq-toggle {
            transform: rotate(45deg);
            color: #ff3c7e;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transform: translateY(-10px);
            padding: 0 25px;
            border-top: 1px solid transparent;
            transition:
                max-height 0.7s cubic-bezier(0.25, 1, 0.5, 1),
                opacity 0.6s ease,
                transform 0.6s ease;
            will-change: max-height, opacity, transform;
        }

        .faq-item.active .faq-answer {
            border-top: 1px solid #f3f4f6;
            padding: 0 25px 20px;
        }

        .faq-answer p {
            color: #4b5563;
            line-height: 1.6;
            margin-top: 15px;
            margin-bottom: 0;
            transition: color 0.3s;
        }


        .faq-answer ul {
            margin-top: 10px;
            padding-left: 20px;
        }

        .faq-answer ul li {
            margin-bottom: 8px;
            color: #4b5563;
        }


        .luxury-footer {
            background: linear-gradient(to right, #FBBB32, #ff416c, #9933ff);
            color: #ffffff;
            padding: 60px 0 30px;
            font-family: 'Montserrat', sans-serif;
            position: relative;
            overflow: hidden;
            animation: fadeInFooter 1s ease-in;
        }

        @keyframes fadeInFooter {
            0% {
                opacity: 0;
                transform: translateY(40px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .luxury-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
            position: relative;
            z-index: 1;
        }

        .footer-main {
            display: flex;
            flex-wrap: wrap;
            gap: 50px;
        }

        .footer-brand {
            flex: 1 1 300px;
            text-align: left;
        }

        .footer-logo-link {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            text-decoration: none;
            flex-wrap: wrap;
        }

        .footer-logo {
            max-width: 150px;
            height: auto;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
            color: white;
            letter-spacing: 0.5px;
        }

        .footer-logo:hover {
            transform: rotate(-5deg) scale(1.1);
        }

        .footer-tagline {
            color: rgb(255, 255, 255);
            margin-bottom: 25px;
            line-height: 1.7;
            font-size: 16px;
            font-weight: 300;
            max-width: 300px;
        }

        .footer-links-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            flex: 2 1 700px;
        }

        .footer-link-group {
            flex: 1 1 180px;
        }

        .link-group-title {
            color: #ffffff;
            font-size: 20px;
            margin-bottom: 25px;
            font-weight: 600;
            position: relative;
            padding-bottom: 12px;
            font-family: 'Playfair Display', serif;
        }

        .link-group-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background: white;
        }

        .footer-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            margin-bottom: 15px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 15px;
            font-weight: 400;
        }

        .footer-link i {
            font-size: 14px;
            width: 20px;
            text-align: center;
        }

        .footer-link:hover {
            color: #ffffffdc;
            transform: translateX(5px);
        }

        .download-guide {
            flex: 1 1 250px;
        }

        .download-steps {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .step {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .step-number {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 30px;
            background: white;
            color: #24243e;
            border-radius: 50%;
            font-size: 14px;
            font-weight: 700;
        }

        .step-content {
            flex: 1;
        }

        .step-title {
            color: white;
            font-size: 16px;
            font-weight: 500;
        }

        .step-description {
            color: rgba(255, 255, 255, 0.856);
        }

        .footer-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        }

        .footer-bottom {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .footer-legal {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .legal-link {
            color: rgba(255, 255, 255, 0.856);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .legal-link:hover {
            color: #ffffff;
        }

        .link-divider {
            color: rgb(255, 255, 255);
        }

        @media (max-width: 1024px) {
            .footer-links-grid {
                gap: 30px;
            }

            .card-left,
            .card-right {
                align-items: center;
                font-size: 12px;
                padding: 10px;
                margin: auto;
            }

            .card-text:last-child {
                font-size: 10px;
            }
        }

        @media (max-width: 880px) {
            .footer-main {
                flex-direction: row;
                align-items: center;
                gap: 40px;
            }

            .footer-brand {
                flex: 1 1 100%;
                text-align: center;
            }

            .footer-tagline {
                max-width: 100%;
            }
        }

        @media (max-width: 768px) {

            .footer-main,
            .footer-links-grid,
            .footer-link-group,
            .download-steps,
            .footer-bottom {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .luxury-footer {
                padding: 0px 0 0px;
            }

            .download-steps {
                margin-bottom: -10px;
            }

            .link-group-title::after {
                left: 50%;
                transform: translateX(-50%);
            }

            .footer-brand,
            .footer-link-group,
            .step {
                align-items: center;
                text-align: center;
            }

            .step {
                flex-direction: column;
                gap: 0px;
                margin-bottom: -10px;
            }

            .footer-link {
                justify-content: center;
            }

            .footer-logo-link {
                justify-content: center;
                flex-direction: column;
                align-items: center;
                gap: 8px;
            }

            .footer-tagline {
                max-width: 100%;
                margin-bottom: -30px;
            }

            .footer-links-grid {
                align-items: center;
            }

            .footer-bottom {
                justify-content: center;
                gap: 10px;
            }

            .footer-legal {
                justify-content: center;
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .footer-container {
                padding: 0 20px;
            }

            .footer-logo-link {
                flex-direction: row;
                align-items: center;
                gap: 10px;
            }

            .logo-text {
                font-size: 22px;
            }

            .footer-link {
                font-size: 14px;
            }

            .link-group-title {
                font-size: 18px;
                margin-bottom: 5px;
            }

            .faq-question h3 {
                font-size: 13px;
            }

            .faq-answer p {
                font-size: 12px;
            }

            .custom-controls {
                flex-direction: row;
                height: 40px;
            }

            #fullscreen-btn {
                height: 25px;
                width: 25px;
            }

            .luxury-footer {
                padding: 0px 0 0px;
            }
        }

        @media (max-width: 360px) {
            .footer-legal {
                justify-content: center;
            }

            .luxury-footer {
                padding: 0px 0 0px;
            }

            .input-container button.Subscribe-btn {
                padding: 5px 10px;
                font-size: 14px;
            }
        }

        .as {
            text-align: start;
        }

        /* Text Styles */
        .ig_insta {
            color: #000000;
            font-weight: 500;
        }

        .text-primary {
            color: #007bff;
        }
    </style>
    <noscript>
        <link rel="stylesheet" href="style.css">
    </noscript>
    @stack('css')


</head>

<body>
    <!-- Loader -->
    <div class="loader" id="loader">
        <div class="spinner"></div>
    </div>
    @include('main.layouts.header')

    <div class="main mb-5">
        @yield('main-content')
    </div>



    @include('main.layouts.footer')
    @stack('JS')
    <!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js " defer
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous" defe></script> -->
    @if (app()->environment('production'))
        <script id="main_script" data-assets-path="{{asset('/')}}" src="{{ asset('assets/js/script.js') }}" defer></script>
    @else
        <script id="main_script" data-assets-path="{{asset('/')}}" data-mode="dev" src="{{ asset('assets/js/script.js') }}"
            defer></script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>

    <script>
        window.onload = function () {
            const loader = document.getElementById("loader");
            loader.classList.add("hidden");
        };
    </script>
</body>

</html>