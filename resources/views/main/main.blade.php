@extends('main.layouts.master')

@section('main-content')
<div class="container text-center py-5">
    <h1 class="mb-4 fw-bold">Free Online Video Downloader</h1>
    <form>
        <div class="container input-container mt-3">
            <span class="icon">
                <img loading="lazy" src="{{ asset('assets/img/link.svg') }}" alt="Link Icon">
            </span>
            <input id="video_link_input" type="text" placeholder="Paste your video link here">
            <input id="blob_link_input" value="none" type="hidden">
            <input id="platform_input" value="universal" type="hidden">
            <button class="Subscribe-btn" id="past_btn" type="button" onclick="paste_btn()">Paste</button>
        </div>
        <div class="mt-3 d-flex justify-content-center" id="captcha-outer">
            <div id="captcha-container" class="captcha-container"></div>
        </div>
    </form>
    <div class="platform-buttons d-flex flex-wrap gap-3 justify-content-center mt-3">
        @foreach (getPageNames() as $pageName)
            <a href="{{ url('downloader/' . $pageName) }}" class="platform-card">
                <img loading="lazy" src="{{ asset('assets/img/' . getImageName($pageName)) }}" alt="{{ ucfirst($pageName) }}" class="platform-icon">
                <span class="icon-text">{{ ucfirst($pageName) }}.com</span>
            </a>
        @endforeach
    </div>
</div>

<!-- Media Preview Section -->
<div class="container media-preview-section">
    <!-- Image Preview -->
    <div class="row justify-content-center" id="img_id" style="display: none;">
        <div class="img-container">
            <a class="img_thumbnail" id="img" src="">
                <div id="progress-overlay" class="progress-overlay">
                    <!-- Progress indicator will appear here -->
                </div>
            </a>
        </div>
    </div>

    <!-- Video Preview -->
    <div class="row justify-content-center" id="vid_id" style="display: none;">
        <div class="toast error-toast" style="display:none;">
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
        
        <div class="video-container" id="video-container">
            <video class="video-thumbnail" id="video-player" src="" poster=""></video>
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

<!-- Download Button Section -->
<div class="container down-section text-center">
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

<!-- Feature Highlight Section -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="custom-card">
                <div class="card-left">
                    <h4 class="card-title mb-1">Instagram Videos Download</h4>
                    <p class="card-text">
                        This is an online web tool that helps you download Instagram Videos,
                        Reels, and IGTV. It is designed to be easy to use on any
                        device, such as a mobile phone, tablet, or computer.
                    </p>
                </div>
                <div class="card-image">
                    <img loading="lazy" class="icon-img" src="{{ asset('assets/img/Group 26088727.svg') }}" alt="Icon">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- How It Works Section -->
<div class="container mt-5">
    <h2 class="text text-primary text-center">How to Download Videos Using Universaldownloader.net</h2>
    <p class="ig_insta mt-3 text-center">Follow these three easy steps to download videos, reels, and photos from various platforms.</p>
    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4 mt-3">
        <div class="col mt-2">
            <div class="card guide_card">
                <div class="bg-image hover-overlay ripple">
                    <img loading="lazy" src="{{ asset('assets/img/Group 26088735.webp') }}" class="img-fluid" style="width: 100%;">
                </div>
                <div class="card-body">
                    <h3 class="card-title font-weight-bold text-center">Copy the link</h3>
                    <hr class="my-4" />
                    <p class="card-text text-center mb-3">
                        Copy the URL of the video or reel from platforms like Facebook, TikTok, or Instagram.
                    </p>
                </div>
            </div>
        </div>
        <div class="col mt-2">
            <div class="card guide_card">
                <div class="bg-image hover-overlay ripple">
                    <img loading="lazy" src="{{ asset('assets/img/Group 26088734.webp') }}" class="img-fluid" style="width: 100%;">
                </div>
                <div class="card-body">
                    <h4 class="card-title font-weight-bold text-center">Paste the link</h4>
                    <hr class="my-4" />
                    <p class="card-text text-center mb-3">
                        Paste the link into Universal Downloader and click "Download" to proceed.
                    </p>
                </div>
            </div>
        </div>
        <div class="col mt-2">
            <div class="card guide_card">
                <div class="bg-image hover-overlay ripple">
                    <img loading="lazy" src="{{ asset('assets/img/Group 26088733.webp') }}" class="img-fluid" style="width: 100%;">
                </div>
                <div class="card-body">
                    <h3 class="card-title font-weight-bold text-center">Download</h3>
                    <hr class="my-4" />
                    <p class="card-text text-center mb-3">
                        Get your download quickly with multiple resolution options available.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container mt-5 text-center">
    <h2 class="text text-primary">Features</h2>
    <p class="ig_insta mt-3">
        Download content from Facebook, Instagram, TikTok and other platforms with our all-in-one web app.
    </p>
</div>

<!-- Feature Cards -->
<div class="container mt-5">
    @foreach([
        [
            'title' => 'Video Downloader',
            'description' => 'Download Instagram, Facebook, and TikTok videos, including carousel content. Easily download videos directly from profiles.',
            'image' => 'Group 260887284.webp',
            'position' => 'right'
        ],
        [
            'title' => 'Photos Downloader',
            'description' => 'Save images from Instagram posts. Download single post images or multiple Instagram photos (carousel).',
            'image' => 'Group 26088729.webp',
            'position' => 'left'
        ],
        [
            'title' => 'Reels Downloader',
            'description' => 'Download Instagram, TikTok, and Facebook Reels. Save your favorite Reels videos with one click.',
            'image' => 'Group 260887307.webp',
            'position' => 'right'
        ],
        [
            'title' => 'IGTV Downloader',
            'description' => 'Download IGTV videos to watch later offline in case they get removed from the platform.',
            'image' => 'Group 26088731.webp',
            'position' => 'left'
        ],
        [
            'title' => 'Carousel / Album Downloader',
            'description' => 'Download multiple images, videos, or mixed content from carousel posts with our gallery tool.',
            'image' => 'Group88732.webp',
            'position' => 'right'
        ]
    ] as $feature)
        <div class="row justify-content-center mt-4">
            <div class="col-md-8">
                <div class="custom-card{{ $feature['position'] == 'left' ? '-left' : '' }}">
                    @if($feature['position'] == 'left')
                        <div class="card-image-left as">
                            <img loading="lazy" style="height: 172px;" class="icon-img" src="{{ asset('assets/img/' . $feature['image']) }}" alt="Icon">
                        </div>
                    @endif
                    <div class="{{ $feature['position'] == 'left' ? 'card-right' : 'card-left' }}">
                        <h4 class="card-title mb-1">{{ $feature['title'] }}</h4>
                        <p class="card-text">{{ $feature['description'] }}</p>
                    </div>
                    @if($feature['position'] == 'right')
                        <div class="card-image">
                            <img loading="lazy" style="height: 172px;" class="icon-img" src="{{ asset('assets/img/' . $feature['image']) }}" alt="Icon">
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- FAQ Section -->
<section class="section bg-gray mt-5" id="faq">
    <div class="container">
        <div class="section-title text-center">
            <h2 style="margin-bottom: 30px">Frequently Asked Questions</h2>
            <p>
                Find answers about downloading from {{ arrayToString() }}
            </p>
        </div>
        <div class="faq-container">
            @foreach([
                [
                    'question' => 'Is UniversalDownloader.net free to use?',
                    'answer' => 'Yes! UniversalDownloader.net is 100% free to use. No sign-up or registration is required.'
                ],
                [
                    'question' => 'Which platforms are supported?',
                    'answer' => 'We support downloading videos from YouTube, Instagram, TikTok, and Facebook. Shorts, reels, stories, and MP4 videos are all supported.'
                ],
                [
                    'question' => 'How do I download a video?',
                    'answer' => 'Simply copy the video link from the platform (YouTube, TikTok, etc.), paste it in the input box, and click the <strong>Download</strong> button. We\'ll handle the rest!'
                ],
                [
                    'question' => 'Can I use this tool on mobile?',
                    'answer' => 'Yes, UniversalDownloader.net is optimized for both desktop and mobile browsers. Download videos on the go with ease.'
                ],
                [
                    'question' => 'Is it safe to use UniversalDownloader.net?',
                    'answer' => 'Yes! We do not store any data or require logins. All downloads are processed securely in your browser.'
                ],
                [
                    'question' => 'Does it work for private or live videos?',
                    'answer' => 'No, we only support publicly accessible video links. Private, expired, or live content may not be downloadable.'
                ]
            ] as $index => $faq)
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>{{ $faq['question'] }}</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>{!! $faq['answer'] !!}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection