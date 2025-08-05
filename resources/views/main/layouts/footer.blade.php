


<footer class="luxury-footer">
    <div class="footer-container">
        <div class="footer-main">
            <div class="footer-brand">
                <a href="{{ url('/') }}" class="footer-logo-link">
                    <img loading="lazy" src="{{ asset('assets/img/logo.svg') }}" alt="UniversalDownloader Logo" class="footer-logo">
                    <span class="logo-text">UniversalDownloader</span>
                </a>
                <p class="footer-tagline">Your premium video downloading experience</p>
            </div>

            <div class="footer-links-grid">
                <div class="footer-link-group download-guide">
                    <h3 class="link-group-title">Download Guide</h3>
                    <div class="download-steps">
                        <div class="step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4 class="step-title">Paste URL</h4>
                                <p class="step-description">Copy and paste any video link</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h4 class="step-title">Process</h4>
                                <p class="step-description">Our system analyzes the video</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h4 class="step-title">Download</h4>
                                <p class="step-description">Get your high-quality video</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="footer-link-group">
                    <h3 class="link-group-title">Platforms</h3>
                    @foreach (getPageNames() as $pageName)
                        <a href="{{ url('downloader/' . $pageName) }}" class="footer-link">
                            <i class="fab fa-{{ strtolower($pageName) }}"></i> {{ ucfirst($pageName) }} Videos
                        </a>
                    @endforeach
                </div>

                <div class="footer-link-group">
                    <h3 class="link-group-title">Formats</h3>
                    <a href="{{ url('#') }}" class="footer-link">MP4 Videos</a>
                    <a href="{{ url('#') }}" class="footer-link">HD Quality</a>
                    <a href="{{ url('#') }}" class="footer-link">4K Resolution</a>
                    <a href="{{ url('#') }}" class="footer-link">Video Only</a>
                </div>
            </div>
        </div>

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            <div class="footer-copyright">
                &copy; 2025 UniversalDownloader. All rights reserved.
            </div>
            <div class="footer-legal">
                <a href="{{ url('downloader/term-condition') }}" class="legal-link">Terms</a>
                <span class="link-divider">|</span>
                <a href="{{ url('downloader/privacy-policy') }}" class="legal-link">Privacy</a>
                <span class="link-divider">|</span>
                <a href="{{ url('downloader/contact-us') }}" class="legal-link">Contact</a>
            </div>
        </div>
    </div>
</footer>

