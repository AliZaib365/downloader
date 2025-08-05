@extends('main.layouts.master')

@section('title', 'Contact Us | UniversalDownloader')
@section('meta-description', 'Have questions or need support? Contact UniversalDownloader through our simple and secure contact form.')

@push('css')
<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background-color: #f2f2f2;
  }

  .main {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 5vh 2vw;
    min-height: 80vh;
    width: 100%;
  }

  .contact-form {
    background: #ffffff;
    padding: 3rem 2.5rem;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 900px;
  }

  .contact-form h2 {
    text-align: center;
    margin-bottom: 2rem;
    color: #333;
    font-size: clamp(1.5rem, 2.5vw, 2rem);
  }

  label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
    color: #444;
    font-size: clamp(0.9rem, 1vw, 1rem);
  }

  .required {
    color: red;
    margin-left: 4px;
  }

  input,
  textarea,
  select {
    width: 100%;
    padding: 0.8rem 1rem;
    margin-bottom: 1.2rem;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: clamp(0.95rem, 1vw, 1rem);
    transition: border-color 0.3s ease;
  }

  input:focus,
  textarea:focus,
  select:focus {
    border-color: #741CCC;
    outline: none;
  }

  textarea {
    resize: vertical;
    min-height: 150px;
  }

  button {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(94.22deg, #ffea4e -7.13%, #ff507c 24.76%, #bd40a8 55.89%, #8a45cf 100%);
    border: none;
    border-radius: 8px;
    color: white;
    font-size: clamp(1rem, 1.2vw, 1.1rem);
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  button:hover {
    background: linear-gradient(to right, #FAE01C, #741CCC);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }

  .file-upload {
    position: relative;
    margin-bottom: 1.2rem;
  }
  
  .file-upload input[type="file"] {
    position: absolute;
    left: 0;
    top: 0;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
  }
  
  .file-upload-label {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.8rem 1rem;
    border: 2px dashed #ccc;
    border-radius: 8px;
    background-color: #f9f9f9;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
  }
  
  .file-upload-label:hover {
    border-color: #741CCC;
    background-color: #f0f0f0;
  }
  
  .file-upload-label i {
    margin-right: 8px;
    color: #741CCC;
  }
  
  .file-name {
    margin-top: 4px;
    font-size: 0.85rem;
    color: #666;
  }

  .form-section {
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #eee;
  }
  
  .form-section h3 {
    margin-bottom: 1rem;
    color: #555;
  }

  /* Small screens */
  @media (max-width: 600px) {
    .contact-form {
      padding: 2rem 1.2rem;
    }
  }
</style>
@endpush

@section('main-content')
<body>
  <div class="main">
    <form class="contact-form" enctype="multipart/form-data">
      
      <!-- Centered Logo and App Name -->
      <div class="text-center mb-3">
        <a href="{{ url('/') }}">
          <img loading="lazy" src="{{ asset('assets/img/Frame 1321314860.svg') }}" alt="UniversalDownloader Logo">
        </a>
      </div>

      <h1 class="text-center">Get In Touch</h1>

      <!-- Contact Form Fields -->
      <div class="form-section">
        <h3>Contact Information</h3>
        
        <label for="name">Your Name <span class="required">*</span></label>
        <input type="text" id="name" name="name" required aria-required="true" itemprop="name" />

        <label for="email">Email Address <span class="required">*</span></label>
        <input type="email" id="email" name="email" required aria-required="true" itemprop="email" />

        <label for="subject">Subject <span class="required">*</span></label>
        <select id="subject" name="subject" required>
          <option value="">Select a subject</option>
          <option value="general">General Inquiry</option>
          <option value="support">Technical Support</option>
          <option value="bug">Bug Report</option>
          <option value="feature">Feature Request</option>
          <option value="business">Business Inquiry</option>
        </select>
      </div>

      <!-- Bug Report Section -->
      <div class="form-section" id="bug-report-section" style="display: none;">
        <h3>Bug Report Details</h3>
        
        <label for="bug-description">Bug Description <span class="required">*</span></label>
        <textarea id="bug-description" name="bug_description" placeholder="Please describe the bug in detail..."></textarea>
        
        <label for="steps-to-reproduce">Steps to Reproduce</label>
        <textarea id="steps-to-reproduce" name="steps_to_reproduce" placeholder="1. Step one...&#10;2. Step two...&#10;3. Step three..."></textarea>
        
        <label for="expected-behavior">Expected Behavior</label>
        <textarea id="expected-behavior" name="expected_behavior" placeholder="What you expected to happen..."></textarea>
        
        <label for="actual-behavior">Actual Behavior</label>
        <textarea id="actual-behavior" name="actual_behavior" placeholder="What actually happened..."></textarea>
        
        <label>Attach Screenshots or Files</label>
        <div class="file-upload">
          <label class="file-upload-label" for="bug-files">
            <i class="fas fa-cloud-upload-alt"></i>
            <span>Click to upload files (max 5MB)</span>
          </label>
          <input type="file" id="bug-files" name="bug_files[]" multiple accept="image/*,.pdf,.txt,.log">
          <div class="file-name" id="bug-file-names"></div>
        </div>
      </div>

      <!-- Main Message Section -->
      <div class="form-section">
        <label for="message">Your Message <span class="required">*</span></label>
        <textarea id="message" name="message" required minlength="10" aria-required="true" itemprop="description" placeholder="Please type your message here..."></textarea>
      </div>

      <!-- General File Upload Section -->
      <div class="form-section">
        <label>Attach Files (Optional)</label>
        <div class="file-upload">
          <label class="file-upload-label" for="attachments">
            <i class="fas fa-paperclip"></i>
            <span>Click to upload files (max 10MB)</span>
          </label>
          <input type="file" id="attachments" name="attachments[]" multiple>
          <div class="file-name" id="attachment-names"></div>
        </div>
      </div>

      <button type="submit" aria-label="Send your message to UniversalDownloader">Send Your Message</button>
    </form>
  </div>

  <script>
    // Show/hide bug report section based on subject selection
    document.getElementById('subject').addEventListener('change', function() {
      const bugReportSection = document.getElementById('bug-report-section');
      if (this.value === 'bug') {
        bugReportSection.style.display = 'block';
      } else {
        bugReportSection.style.display = 'none';
      }
    });

    // Display selected file names for bug files
    document.getElementById('bug-files').addEventListener('change', function() {
      const fileNames = Array.from(this.files).map(file => file.name).join(', ');
      document.getElementById('bug-file-names').textContent = 
        fileNames || 'No files selected';
    });

    // Display selected file names for general attachments
    document.getElementById('attachments').addEventListener('change', function() {
      const fileNames = Array.from(this.files).map(file => file.name).join(', ');
      document.getElementById('attachment-names').textContent = 
        fileNames || 'No files selected';
    });
  </script>
</body>
@endsection