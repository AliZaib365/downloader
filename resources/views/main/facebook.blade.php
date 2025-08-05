@extends('main.layouts.master')
@section('main-content')
    <div class="container text-center py-5">
        <h1 class="mb-4 fw-bold">Download Facebook Videos</h1>

        <!-- Input and Download Button -->
        <form>
            <div class="container input-container mt-3">
                <span class="icon">
                    <img loading="lazy" src="{{ asset('assets/img/link.svg') }}" alt="Link Icon">
                </span>
                <input id="video_link_input" type="text" placeholder="Paste your video link here">
                <input id="platform_input" value="facebook" type="hidden">
                <input id="blob_link_input" value="none" type="hidden">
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
                <img src="{{ asset('assets/img/facebook.webp') }}" alt="Stories" class="platform-icon1">
                <span class="icon-text1">stories</span>
            </a>
            <a class="platform-card">
                <img src="{{ asset('assets/img/facebook-1.webp') }}" alt="Downloader" class="platform-icon1">
                <span class="icon-text1">Videos</span>
            </a>
            <a class="platform-card">
                <img src="{{ asset('assets/img/facebook-3.webp') }}" alt="Reels" class="platform-icon1">
                <span class="icon-text1">Reels</span>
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
                    <video class="video-thumbnail" id="video-player" src="your-video.mp4" poster="your-poster.jpg"></video>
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
                        <input id="volume-slider" type="range" min="0" max="1" step="0.01" value="1"
                            onchange="changeVolume(this.value)">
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
                            <img loading="lazy" src="{{ asset('assets/img/arrow_downward_alt.svg') }}"
                                alt="Download arrow">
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
                    Want to save videos from Facebook fast and easily?
                    Just copy the link and paste it here—our free tool lets you download any Facebook video in MP4 format.
                    You can save reels, stories, or full videos from public pages and groups.
                    <br><br>
                    No login, no app, and no signup needed.
                    It works on all devices and gives you clear, high-quality videos.
                    Use our Facebook video downloader to keep your favorite moments offline.
                </p>
            </div>
            <div>
                <img src="{{ asset('assets/img/facebook-2.webp') }}" alt="Instagram Logo" style="width: 200px;">
            </div>
        </div>



        <!-- Supported Resources -->
        <h2 class="mt-5 fw-bold">Supported resources</h2>
        <div class="platform-buttons d-flex flex-wrap gap-3 justify-content-center mt-3">
            @foreach (getPageNames() as $pageName)
                <a href="{{ url('downloader/' . $pageName) }}" class="platform-card">
                    <img src="{{ asset('assets/img/' . getImageName($pageName)) }}" alt="{{ ucfirst($pageName) }}"
                        class="platform-icon">
                    <span class="icon-text"> {{ ucfirst($pageName) }}.com</span>
                </a>
            @endforeach
        </div>
    </div>
    {{-- FAQ Section --}}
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
@endsection
