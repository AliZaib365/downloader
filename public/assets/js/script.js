// ==== Complete Video Downloader with Enhanced Platform Detection ====

// ----------- VARIABLE INITIALIZATION -----------
const pasteInput = document.querySelector('#video_link_input');
const platformInput = document.querySelector('#platform_input');
const pasteButton = document.querySelector('#past_btn');
const downloadLink = document.getElementById("download-link");
const downloadbtn = document.getElementById("down-btn");
const bloblinkinput = document.getElementById("blob_link_input");
const progressOverlay = document.getElementById('progress-overlay');
const progressText = document.getElementById('progress-text');
const video = document.getElementById('video-player');
const playPauseBtn = document.getElementById('play-pause');
const muteBtn = document.getElementById('mute-btn');
const progressBar = document.getElementById('progress-bar');
const overlayPlayBtn = document.querySelector('.overlay-play-btn');
const volumeSlider = document.getElementById('volume-slider');
const fullscreenBtn = document.getElementById('fullscreen-btn');
const videoContainer = document.getElementById('video-container') || video.parentElement;

const mode = document.getElementById('main_script')?.getAttribute('data-mode') === 'dev';
let assetsPath = document.getElementById('main_script')?.getAttribute('data-assets-path') || '/downloader/public/assets/';
// console.log(mode);

let baseurl = '';
if (mode) {
    console.log("Running in development mode");
    baseurl = window.location.origin + '/downloader/';
} else {
    console.log("Running in production mode");
}
let loader = `<img  src="${assetsPath}/assets/img/loader.gif" alt="Loading..." style="width:20px;">`;
let close = `<img  src="${assetsPath}/assets/img/close.svg" alt="Close Icon">`;

const currentDate = new Date();
function makeid(length) {
    let result = '';
    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    const charactersLength = characters.length;
    let counter = 0;
    while (counter < length) {
        result += characters.charAt(Math.floor(Math.random() * charactersLength));
        counter += 1;
    }
    return result;
}
const formattedDate = makeid(5);
setInterval(() => localStorage.removeItem("history"), 3600000);

// ----------- ENHANCED ERROR HANDLING -----------
function setCaptchaError(message, isHtml = false) {
    const captchaContainer = document.getElementById('captcha-container');
    captchaContainer.classList.add('captcha-error-border');

    // Remove existing error messages
    let prevError = captchaContainer.querySelector('.captcha-error-msg');
    if (prevError) prevError.remove();

    // Create new error message
    const errorMsg = document.createElement('div');
    errorMsg.className = 'captcha-error-msg';

    if (isHtml) {
        errorMsg.innerHTML = message;
    } else {
        errorMsg.innerText = message;
    }
    captchaContainer.appendChild(errorMsg);

    // ✅ Clear input box
    if (pasteInput) pasteInput.value = '';

    // ✅ Hide loader (if any is showing)
    if (progressOverlay) progressOverlay.style.display = "none";

    // ✅ Reset paste button
    if (pasteButton) pasteButton.innerHTML = 'Paste';

    // ✅ Disable download button just in case
    if (downloadbtn) downloadbtn.disabled = true;
}


function setCaptchaErrorWithRedirect(message, redirectUrl, platformName) {

    const errorHtml = `
        <div style="margin-bottom: 10px;">${message}</div>
          <a href="${redirectUrl}" 
                class="platform-redirect-btn">
            Go to ${platformName} Downloader
        </a>
    `;
    setCaptchaError(errorHtml, true);
}

function clearCaptchaError() {
    const captchaContainer = document.getElementById('captcha-container');
    captchaContainer.classList.remove('captcha-error-border');
    let prevError = captchaContainer.querySelector('.captcha-error-msg');
    if (prevError) prevError.remove();
}

// ----------- PLATFORM DETECTION -----------
function detectPlatform(url) {
    if (!url) return null;

    const platformPatterns = {
        tiktok: ['tiktok.com', 'vt.tiktok.com'],
        instagram: ['instagram.com'],
        youtube: ['youtube.com', 'youtu.be'],
        facebook: ['facebook.com', 'fb.watch'],
        twitter: ['twitter.com', 'x.com']
    };

    for (const [platform, patterns] of Object.entries(platformPatterns)) {
        if (patterns.some(pattern => url.includes(pattern))) {
            return platform;
        }
    }
    return null;
}

// ----------- MAIN INPUT HANDLER -----------
document.querySelector('#video_link_input').addEventListener('input', async function (e) {
    document.getElementById("vid_id").style.display = "none";
    document.getElementById("video-player").setAttribute('src', '');
    e.preventDefault();

    const text = pasteInput.value.trim();
    clearCaptchaError();

    // Check for wrong platform first
    const currentPlatform = platformInput.value;
    const detectedPlatform = detectPlatform(text);

    if (detectedPlatform && detectedPlatform !== currentPlatform && currentPlatform !== 'universal') {
        const platformNames = {
            tiktok: 'TikTok',
            instagram: 'Instagram',
            youtube: 'YouTube',
            facebook: 'Facebook',
            twitter: 'Twitter'
        };


        const redirectUrls = {
            tiktok: `${baseurl}downloader/tiktok`,
            instagram: `${baseurl}downloader/instagram`,
            youtube: `${baseurl}downloader/youtube`,
            facebook: `${baseurl}downloader/facebook`,
            twitter: `${baseurl}downloader/twitter`

        };

        setCaptchaErrorWithRedirect(
            `You entered a ${platformNames[detectedPlatform]} link.`,
            redirectUrls[detectedPlatform],
            platformNames[detectedPlatform]
        );

        pasteButton.innerHTML = 'Paste';
        pasteInput.value = '';
        downloadbtn.disabled = true;
        return;
    }

    // Platform-specific validation
    if (platformInput.value === "instagram") {
        if (!text.startsWith("https://www.instagram.com")) {
            setCaptchaError('Please enter a valid Instagram video URL');
            return;
        }
    } else if (platformInput.value === "tiktok") {
        if (!text.startsWith("https://vt.tiktok.com") && !text.startsWith("https://www.tiktok.com")) {
            setCaptchaError('Please enter a valid TikTok video URL');
            return;
        }
    } else if (platformInput.value === "facebook") {
        if (!text.startsWith("https://www.facebook.com") && !text.startsWith("https://fb.watch")) {
            setCaptchaError('Please enter a valid Facebook video URL');
            return;
        }
    } else if (platformInput.value === "youtube") {
        if (!text.startsWith("https://www.youtube.com") && !text.startsWith("https://youtu.be")) {
            setCaptchaError('Please enter a valid YouTube video URL');
            return;
        }
    } else if (platformInput.value === "twitter") {
        if (!text.startsWith("https://twitter.com") && !text.startsWith("https://x.com")) {
            setCaptchaError('Please enter a valid Twitter video URL');
            return;
        }
    } else if (platformInput.value === "universal") {
        if (!(
            text.startsWith("https://twitter.com") ||
            text.startsWith("https://x.com") ||
            text.startsWith("https://www.youtube.com") ||
            text.startsWith("https://youtu.be") ||
            text.startsWith("https://www.instagram.com") ||
            text.startsWith("https://vt.tiktok.com") ||
            text.startsWith("https://www.tiktok.com") ||
            text.startsWith("https://www.facebook.com") ||
            text.startsWith("https://fb.watch")
        )) {
            setCaptchaError('Please enter a valid video URL from supported platforms');
            return;
        }
    }

    try {
        if (text) {
            await processVideoDownload(text);
        }
    } catch (error) {
        setCaptchaError('Failed to process video');
    }
});

// ----------- VIDEO PROCESSING FUNCTIONS -----------
// ==========================
// PURE JAVASCRIPT VERSION
// ==========================

// ----------- GET CSRF TOKEN WITHOUT JQUERY -----------
async function getSecureToken() {
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const response = await fetch(baseurl + 'get-secure-token', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) throw new Error('Network response was not ok');
        const data = await response.json();
        return data.token;
    } catch (error) {
        console.error('Error fetching secure token:', error);
        return null;
    }
}

// ----------- PROCESS VIDEO DOWNLOAD WITHOUT JQUERY -----------
async function processVideoDownload(url) {
    const validationToken = await getSecureToken();
    if (!validationToken) {
        setCaptchaError('Invalid request. Please try again.');
        return;
    }

    clearCaptchaError();

    let history = JSON.parse(localStorage.getItem('history'));
    if (history && history.og_url === url) {
        displayVideo(history.data.media);
        return;
    }

    const platform = platformInput.value;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    try {
        const formData = new URLSearchParams();
        formData.append("url", url);
        formData.append("secure_token", validationToken);

        const response = await fetch(baseurl + `downloader/${platform}-downloader`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': csrfToken
            },
            body: formData.toString()
        });

        const result = await response.json();
        const videoData = result?.data?.data?.media;
        const hdvideoData = result?.data?.data?.media_hd;
        const image = result?.data?.data?.image;

        document.getElementById("img_id").style.display = "block";
        document.getElementById("img").setAttribute('src', image);
        progressOverlay.style.display = "flex";
        progressOverlay.style.display = "flex";

        // Ensure progress text element exists
        let progressText = document.getElementById('progress-text');
        if (!progressText) {
             progressText = document.createElement("div");
            progressText.id = "progress-text";
            progressText.textContent = "0%";
            progressText.style.color = "white";
            progressText.style.textAlign = "center";
            progressText.style.width = "100%";
            progressText.style.fontWeight = "bold";
            progressText.style.marginBottom = "10px";

            progressOverlay.appendChild(progressText);

        }

        progressText.textContent = "0%";


        if (videoData || hdvideoData) {
            localStorage.setItem('history', JSON.stringify({ ...result.data, og_url: url }));
            displayVideo(hdvideoData ? hdvideoData : videoData);
        } else {
            document.getElementById("img_id").style.display = "none";
            pasteButton.innerHTML = 'Paste';
        }

    } catch (error) {
        console.error("Download error:", error);
        document.getElementById("img_id").style.display = "none";
        pasteButton.innerHTML = 'Paste';
    }
}


async function displayVideo(videoData) {
    // Display the progress overlay with the styled progress bar.
    progressOverlay.style.display = "flex";
    progressOverlay.innerHTML = `
        <div id="progress-container" style="
            width: 300px;
            height: 20px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
        ">
            <div id="download-progress" style="
                width: 0%;
                height: 100%;
    background: linear-gradient(90deg, #ffb347 0%, #ff7e5f 35%, #ff3c7e 65%, #a838f4 100%);;
                transition: width 0.2s ease;
            "></div>
        </div>
    `;

    let videoResponse = await fetch(videoData);
    const reader = videoResponse.body.getReader();
    const contentLength = +videoResponse.headers.get('Content-Length');
    let receivedLength = 0;
    let chunks = [];

    // Get a reference to the progress div
    const progressDiv = document.getElementById("download-progress");

    while (true) {
        const { done, value } = await reader.read();
        if (done) break;
        chunks.push(value);
        receivedLength += value.length;
        const percentage = Math.floor((receivedLength / contentLength) * 100);
        if (progressDiv) progressDiv.style.width = `${percentage}%`;
    }

    const blob = new Blob(chunks);
    const fileURL = URL.createObjectURL(blob);

    if (bloblinkinput.value !== "none") {
        URL.revokeObjectURL(bloblinkinput.value);
    }

    bloblinkinput.value = fileURL;
    downloadbtn.disabled = false;

    // Change paste button to show the close icon after completion.
    pasteButton.innerHTML = close;

    // Hide the progress overlay.
    progressOverlay.style.display = "none";

    document.getElementById("img_id").style.display = "none";
    document.getElementById("vid_id").style.display = "block";
    document.getElementById("video-player").setAttribute('src', fileURL);
    downloadLink.setAttribute('href', fileURL);
    downloadLink.setAttribute('download', `${formattedDate}.mp4`);
}

// ----------- PASTE BUTTON FUNCTIONALITY -----------
async function paste_btn() {
    // Immediately change the button UI
    pasteButton.innerHTML = loader;

    // Defer the rest of the execution so the loader appears immediately.
    setTimeout(async () => {
        const videoContainerElement = document.getElementById("vid_id");

        // If video is currently visible, then treat the button as a "close" action.
        if (videoContainerElement && videoContainerElement.style.display === "block") {
            // Hide video container and reset video element.
            videoContainerElement.style.display = "none";
            video.setAttribute('src', '');
            pasteButton.innerHTML = 'Paste';
            downloadbtn.disabled = true;
            pasteInput.value = '';  // Clear the input box as well.
            return;
        }

        // If video is not visible, proceed with the paste action.
        try {
            clearCaptchaError();
            // It's possible that reading from the clipboard could be a bit slow.
            const text = await navigator.clipboard.readText();
            pasteInput.value = text;

            // Trigger the input event to process the pasted URL.
            const event = new Event('input', {
                bubbles: true,
                cancelable: true,
            });
            pasteInput.dispatchEvent(event);
        } catch (error) {
            setCaptchaError(`Failed to read clipboard: ${error}`);
            pasteInput.value = '';
            pasteButton.innerHTML = 'Paste';
        }
    }, 0);
}

// ----------- VIDEO PLAYER CONTROLS -----------
function togglePlay() {
    if (video.paused) {
        video.play();
        playPauseBtn.innerHTML = '<i class="fa fa-pause"></i>';
        overlayPlayBtn.style.display = 'none';
    } else {
        video.pause();
        playPauseBtn.innerHTML = '<i class="fa fa-play"></i>';
        overlayPlayBtn.style.display = 'flex';
    }
}

function toggleMute() {
    video.muted = !video.muted;
    muteBtn.innerHTML = video.muted
        ? '<i class="fa fa-volume-mute"></i>'
        : '<i class="fa fa-volume-up"></i>';
    if (volumeSlider) volumeSlider.value = video.muted ? 0 : video.volume;
}

if (volumeSlider) {
    volumeSlider.addEventListener('input', function () {
        video.volume = this.value;
        video.muted = this.value == 0;
        muteBtn.innerHTML = video.muted
            ? '<i class="fa fa-volume-mute"></i>'
            : '<i class="fa fa-volume-up"></i>';
    });
}

video.addEventListener('timeupdate', () => {
    progressBar.style.width = `${(video.currentTime / video.duration) * 100}%`;
});

const progressContainer = document.querySelector('.progress-container');
if (progressContainer) {
    progressContainer.addEventListener('click', function (e) {
        const pos = (e.clientX - this.getBoundingClientRect().left) / this.offsetWidth;
        video.currentTime = pos * video.duration;
    });
}

function toggleFullscreen() {
    if (!document.fullscreenElement) {
        videoContainer.requestFullscreen?.() ||
            videoContainer.webkitRequestFullscreen?.() ||
            videoContainer.msRequestFullscreen?.();
    } else {
        document.exitFullscreen?.() ||
            document.webkitExitFullscreen?.() ||
            document.msExitFullscreen?.();
    }
}
if (fullscreenBtn) fullscreenBtn.addEventListener('click', toggleFullscreen);

document.addEventListener('fullscreenchange', () => {
    videoContainer.classList.toggle('fullscreen', !!document.fullscreenElement);
});

// ----------- EVENT LISTENERS -----------
video.addEventListener('play', () => {
    overlayPlayBtn.style.display = 'none';
    playPauseBtn.innerHTML = '<i class="fa fa-pause"></i>';
});
video.addEventListener('pause', () => {
    overlayPlayBtn.style.display = 'flex';
    playPauseBtn.innerHTML = '<i class="fa fa-play"></i>';
});
video.addEventListener('ended', () => {
    overlayPlayBtn.style.display = 'flex';
    playPauseBtn.innerHTML = '<i class="fa fa-play"></i>';
});
document.addEventListener('visibilitychange', () => {
    if (document.hidden) video.pause();
});

// ----------- STYLES -----------
const style = document.createElement('style');
style.textContent = `
.platform-redirect-btn {
    background: linear-gradient(90deg, #ffb347 0%, #ff7e5f 35%, #ff3c7e 65%, #a838f4 100%);;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    margin-top: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
    width: 100%;
    text-align: center;
    text-decoration: none;
}

.platform-redirect-btn:hover {
    background: linear-gradient(90deg, #feb47b, #ff7e5f);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.captcha-error-msg {
    padding: 15px;
    background: #fff8f8;
    border-radius: 8px;
    margin: 10px 0;
    color: #d32f2f;
    border-left: 4px solid #d32f2f;
}

#progress-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    display: none;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    color: white;
    z-index: 10;
}
`;
document.head.appendChild(style);

// ----------- INITIALIZATION -----------
downloadbtn.disabled = true;
bloblinkinput.value = "none";
//  ----------- FAQ -----------

document.addEventListener('DOMContentLoaded', () => {
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');

        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');

            // Close all others smoothly
            faqItems.forEach(i => {
                const a = i.querySelector('.faq-answer');
                if (i !== item) {
                    i.classList.remove('active');
                    a.style.maxHeight = '0px';
                    a.style.opacity = '0';
                    a.style.transform = 'translateY(-10px)';
                }
            });

            // Toggle clicked item
            if (!isActive) {
                item.classList.add('active');
                answer.style.maxHeight = answer.scrollHeight + 'px';
                answer.style.opacity = '1';
                answer.style.transform = 'translateY(0)';
            } else {
                item.classList.remove('active');
                answer.style.maxHeight = '0px';
                answer.style.opacity = '0';
                answer.style.transform = 'translateY(-10px)';
            }
        });
    });
});





// // ----------- FEEDBACK POPUP HANDLER (START) -----------

// // Create popup HTML and style (only once)
// function createFeedbackPopup() {
//     if (document.getElementById('feedback-popup')) return;

//     const popup = document.createElement('div');
//     popup.id = 'feedback-popup';
//     popup.innerHTML = `
//         <div class="feedback-popup-content">
//             <span class="feedback-popup-close" id="feedback-popup-close">&times;</span>
//             <h3>We'd love your feedback!</h3>
//             <p>Your opinion helps us improve. Would you like to share your thoughts?</p>
// <a href="${baseurl}downloader/contact-us" class="feedback-btn" target="_blank">Give Feedback</a>        </div>
//     `;
//     document.body.appendChild(popup);

//     // CSS for the popup
//     const style = document.createElement('style');
//     style.textContent = `
//         #feedback-popup {
//             position: fixed;
//             z-index: 10001;
//             left: 0; top: 0; right: 0; bottom: 0;
//             background: rgba(0,0,0,0.5);
//             display: flex; align-items: center; justify-content: center;
//         }
//         .feedback-popup-content {
//             background: #fff;
//             padding: 30px 20px 20px 20px;
//             border-radius: 12px;
//             text-align: center;
//             box-shadow: 0 8px 32px rgba(0,0,0,0.12);
//             position: relative;
//             min-width: 300px;
//         }
//         .feedback-popup-close {
//             position: absolute;
//             top: 10px; right: 15px;
//             font-size: 20px;
//             cursor: pointer;
//             color: #888;
//         }
//         .feedback-btn {
//             display: inline-block;
//             margin-top: 18px;
//             padding: 10px 24px;
//             background: linear-gradient(90deg, #ffb347 0%, #ff7e5f 35%, #ff3c7e 65%, #a838f4 100%);
//             color: #fff;
//             border: none;
//             border-radius: 8px;
//             text-decoration: none;
//             font-weight: bold;
//             transition: background 0.2s, box-shadow 0.2s;
//         }
//         .feedback-btn:hover {
//             background: linear-gradient(90deg, #feb47b, #ff7e5f);
//             box-shadow: 0 2px 10px rgba(0,0,0,0.08);
//         }
//     `;
//     document.head.appendChild(style);

//     // Close handler
//     document.getElementById('feedback-popup-close').onclick = () => {
//         popup.remove();
//     };
// }

// // Show popup if first time
// function showFeedbackPopupIfFirstTime() {
//     const feedbackFlag = localStorage.getItem('feedback_popup_shown');
//     if (!feedbackFlag) {
//         createFeedbackPopup();
//         localStorage.setItem('feedback_popup_shown', '1');
//     }
// }

// // ----------- FEEDBACK POPUP HANDLER (END) -----------

// // ----------- Add event listener to your download button with 5s timer -----------
// if (downloadbtn) {
//     downloadbtn.addEventListener('click', function(e) {
//         setTimeout(showFeedbackPopupIfFirstTime, 5000); // 5000 ms = 5 seconds
//         // (Your normal download logic runs as usual; popup appears after 5 seconds)
//     });
// }
// ----------- FEEDBACK POPUP HANDLER (START) -----------

// Create popup HTML and style (only once)
function createFeedbackPopup() {
    if (document.getElementById('feedback-popup')) return;

    const popup = document.createElement('div');
    popup.id = 'feedback-popup';
    popup.innerHTML = `
        <div class="feedback-popup-content">
            <span class="feedback-popup-close" id="feedback-popup-close">&times;</span>
            <h3>We'd love your feedback!</h3>
            <p>Your opinion helps us improve. Would you like to share your thoughts?</p>
            <a id="give-feedback-btn" href="${baseurl}downloader/contact-us" class="feedback-btn" target="_blank">Give Feedback</a>
        </div>
    `;
    document.body.appendChild(popup);

    // CSS for the popup
    const style = document.createElement('style');
    style.textContent = `
        #feedback-popup {
            position: fixed;
            z-index: 10001;
            left: 0; top: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex; align-items: center; justify-content: center;
        }
        .feedback-popup-content {
            background: #fff;
            padding: 30px 20px 20px 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            position: relative;
            min-width: 300px;
        }
        .feedback-popup-close {
            position: absolute;
            top: 10px; right: 15px;
            font-size: 20px;
            cursor: pointer;
            color: #888;
        }
        .feedback-btn {
            display: inline-block;
            margin-top: 18px;
            padding: 10px 24px;
            background: linear-gradient(90deg, #ffb347 0%, #ff7e5f 35%, #ff3c7e 65%, #a838f4 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s, box-shadow 0.2s;
        }
        .feedback-btn:hover {
            background: linear-gradient(90deg, #feb47b, #ff7e5f);
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
    `;
    document.head.appendChild(style);

    // Close handler
    document.getElementById('feedback-popup-close').onclick = () => {
        popup.remove();
    };

    // Feedback button handler: mark as given and never show again
    document.getElementById('give-feedback-btn').addEventListener('click', function () {
        localStorage.setItem('feedback_given', '1');
        popup.remove();
    });
}

// Show popup if first time or after every 5 downloads (if feedback not given)
function showFeedbackPopupIfNeeded() {
    // If given feedback, never show popup again
    if (localStorage.getItem('feedback_given') === '1') return;

    // Show for first ever time
    if (!localStorage.getItem('feedback_popup_shown')) {
        createFeedbackPopup();
        localStorage.setItem('feedback_popup_shown', '1');
        localStorage.setItem('download_count', '1');
        return;
    }

    // Otherwise: count downloads
    let count = parseInt(localStorage.getItem('download_count') || '1', 10);
    count++;
    localStorage.setItem('download_count', count);

    // Show every 5 downloads (5, 10, 15, ...)
    if (count % 5 === 0) {
        createFeedbackPopup();
    }
}

// ----------- FEEDBACK POPUP HANDLER (END) -----------

// ----------- Add event listener to your download button with 5s timer -----------
if (downloadbtn) {
    downloadbtn.addEventListener('click', function (e) {
        setTimeout(showFeedbackPopupIfNeeded, 5000); // shows popup after 5 seconds if needed
        // (Your normal download logic runs as usual)
    });
}
 function toggleDrawer() {
        const drawer = document.getElementById('navDrawer');
        drawer.classList.toggle('show');
    }

    // Optional: Hide drawer on outside click
    document.addEventListener('click', function (e) {
        const drawer = document.getElementById('navDrawer');
        const toggleBtn = document.querySelector('.mobile-toggle');
        if (!drawer.contains(e.target) && !toggleBtn.contains(e.target)) {
            drawer.classList.remove('show');
        }
    });