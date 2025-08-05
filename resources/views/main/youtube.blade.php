@extends('main.layouts.master')
@section('main-content')

    <div class="container text-center py-5">
        <h1 class="mb-4 fw-bold">Download Instagram Videos and Reels</h1>

        <!-- Input and Download Button -->
        <form>
            <div class="container input-container mt-3">
                <span class="icon">
                    <img loading="lazy" src="{{ asset('assets/img/link.svg') }}" alt="Link Icon">
                </span>
                <input id="video_link_input" type="text" placeholder="Paste your video link here">
                <input id="blob_link_input" value="none" type="hidden">
                <input id="platform_input" value="youtube" type="hidden">
                <button class="Subscribe-btn" id="past_btn" type="button" onclick="paste_btn()">
                    Paste
                </button>
            </div>

            <div class="mt-3 d-flex justify-content-center" id="captcha-outer">
                <div id="captcha-container" class="captcha-container">

                </div>
            </div>
        </form>
        <!-- Instagram Features -->
        <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
            <a class="platform-card">
                <img src="{{ asset('assets/img/youtube_2.webp') }}" alt="Stories" class="platform-icon1">
                <span class="icon-text1">YouTube Mp4</span>
            </a>
            <a class="platform-card">
                <img src="{{ asset('assets/img/social.webp') }}" alt="Downloader" class="platform-icon1">
                <span class="icon-text1">YouTube</span>
            </a>
            <a  class="platform-card">
                <img src="{{ asset('assets/img/youtube-kids.webp') }}" alt="Reels" class="platform-icon1">
                <span class="icon-text1">YouTube Shorts</span>
            </a>
        </div>

            <div class="container" id="img_id" style="display: none;">
        <div class="row justify-content-center">
            <div class="img-container">
                <img class="img_thumbnail" id="img" src=""></img>
                <div id="progress-overlay"
                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; color: white; font-size: 20px; z-index: 1;">
                    <span id="progress-text">0%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container" id="vid_id" style="display: none;">
        <div class="toast error-toast">
            <div class="toast-content">
                <i class="uil uil-times-circle toast-check"></i>
                <div class="message">
                    <span class="message-text text-1">Error</span>
                    <span class="message-text text-2">Failed to process your request.</span>
                </div>
            </div>
            <i class="uil uil-multiply toast-close"></i>
            <div class="progress"></div>
        </div>

       <div class="row justify-content-center">
    <div class="video-container" id="video-container">
    <video class="video-thumbnail" id="video-player" src="" poster=""></vide
    <div class="overlay-play-btn" id="overlayPlay" onclick="togglePlay()">
        <i class="fa fa-play"></i>
    </div>
    <div class="custom-controls" id="customControls">
        <button id="play-pause" onclick="togglePlay()" title="Play/Pause">
            <i class="fa fa-play"></i>
        </button>
        <div class="progress-container">
            <div id="progress-bar"></div>
        </div>
        <button id="mute-btn" onclick="toggleMute()" title="Mute/Unmute">
            <i class="fa fa-volume-up"></i>
        </button>
        <input id="volume-slider" type="range" min="0" max="1" step="0.01" value="1" onchange="changeVolume(this.value)">
        <button id="fullscreen-btn" onclick="toggleFullscreen()" title="Fullscreen">
            <i class="fa fa-expand"></i>
        </button>
    </div>
</div>
</div>
    </div>

        <div class="container down-section">
            <div class="download-section">
                <a id="download-link">
                    <button id="down-btn" class="btn btn-download btn-primary" disabled>
                        <span>
                            <img loading="lazy" src="{{ asset('assets/img/arrow_downward_alt.svg') }}" alt="Download arrow">
                            &nbsp;Download
                        </span>
                    </button>
                </a>
            </div>
        </div>


        <!-- Paragraph -->
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-center mt-5 gap-4 px-3">
            <div style="max-width: 600px;" class="text-start text-secondary">
                <p class="mb-0">
                    Save your favorite Instagram videos, reels, and stories in just one click.
                    Copy the post link, paste it into our downloader, and get your video right away.
                    No need to sign up or install anything.
                    <br><br>
                    It’s fast, free, and works great on mobile and desktop.
                    Use this Instagram video downloader to keep the content you love.
                    Perfect for viewing later or sharing with friends.
                </p>
            </div>
            <div>
                <img src="{{ asset('assets/img/youtube.webp') }}" alt="Instagram Logo" style="width: 200px;">
            </div>
        </div>



        <!-- Supported Resources -->
        <h2 class="mt-5 fw-bold">Supported resources</h2>
        <div class="platform-buttons d-flex flex-wrap gap-3 justify-content-center mt-3">
            <a href="{{ url('downloader/youtube') }}" class="platform-card">
                <img src="{{ asset('assets/img/youtube_1.webp') }}" alt="Youtube" class="platform-icon">
                youtube.com
            </a>

            <a href="{{ url('downloader/instagram') }}" class="platform-card">
                <img src="{{ asset('assets/img/instagram-new.webp') }}" alt="Instagram" class="platform-icon">
                instagram.com
            </a>
            <a href="{{ url('downloader/tiktok') }}" class="platform-card">
                <img src="{{ asset('assets/img/tiktok--v1_1.webp') }}" alt="Tiktok" class="platform-icon">
                tiktok.com
            </a>
            <a href="{{ url('downloader/facebook') }}" class="platform-card">
                <img src="{{ asset('assets/img/facebook.webp') }}" alt="Facebook" class="platform-icon">
                facebook.com
            </a>
            <a href="{{ url('downloader/twitter') }}" class="platform-card">
                <img src="{{ asset('assets/img/twitter-main.webp') }}" alt="Twitter" class="platform-icon">
                twitter.com
            </a>

        </div>
        <section style="margin-top: 50px" class="section bg-gray" id="faq">
            <div class="container">
                <div class="section-title text-center">
                    <h2 class="animate slide-down" style="margin-bottom: 30px">Frequently Asked Questions</h2>
                    <p class="animate slide-down delay-1">Find answers about downloading from YouTube, Instagram, TikTok,
                        and Facebook</p>
                </div>

                <div class="faq-container">
                    <div class="faq-item animate slide-up delay-1">
                        <div class="faq-question">
                            <h3>Is UniversalDownloader.net free to use?</h3>
                            <span class="faq-toggle">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>Yes! UniversalDownloader.net is 100% free to use. No sign-up or registration is required.</p>
                        </div>
                    </div>

                    <div class="faq-item animate slide-up delay-2">
                        <div class="faq-question">
                            <h3>Which platforms are supported?</h3>
                            <span class="faq-toggle">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>We support downloading videos from YouTube, Instagram, TikTok, and Facebook. Shorts, reels,
                                stories, and MP4 videos are all supported.</p>
                        </div>
                    </div>

                    <div class="faq-item animate slide-up delay-3">
                        <div class="faq-question">
                            <h3>How do I download a video?</h3>
                            <span class="faq-toggle">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>Simply copy the video link from the platform (YouTube, TikTok, etc.), paste it in the input
                                box, and click the <strong>Download</strong> button. We'll handle the rest!</p>
                        </div>
                    </div>

                    <div class="faq-item animate slide-up delay-4">
                        <div class="faq-question">
                            <h3>Can I use this tool on mobile?</h3>
                            <span class="faq-toggle">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, UniversalDownloader.net is optimized for both desktop and mobile browsers. Download
                                videos on the go with ease.</p>
                        </div>
                    </div>

                    <div class="faq-item animate slide-up delay-5">
                        <div class="faq-question">
                            <h3>Is it safe to use UniversalDownloader.net?</h3>
                            <span class="faq-toggle">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>Yes! We do not store any data or require logins. All downloads are processed securely in your
                                browser.</p>
                        </div>
                    </div>

                    <div class="faq-item animate slide-up delay-6">
                        <div class="faq-question">
                            <h3>Does it work for private or live videos?</h3>
                            <span class="faq-toggle">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>No, we only support publicly accessible video links. Private, expired, or live content may
                                not be downloadable.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>



    </div>
@endsection
