<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eLabCare</title>
    <link rel="stylesheet" href="sty.css">
</head>
<body>
    <header>
        <div class="top-bar">
            <div class="contact-info">
                <span>+1-123-556-5523</span>
                <span>support@example.com</span>
            </div>
            <div class="social-icons">
                <a href="#">Facebook</a>
                <a href="#">Twitter</a>
                <a href="#">Pinterest</a>
            </div>
        </div>
        <nav class="navbar">
            <div class="logo">eLab<span>Care</span></div>
            <ul class="nav-links">
                <li><a href="#">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="doclog.php">Doctors</a></li>
                <li><a href="#">Services</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Pages</a></li>
            </ul>
        </nav>
    </header>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="main-heading">eLabCare</h1>
            <h2>Your Partner in Health and Wellness</h2>
            <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
            
            <!-- Search Bar with Speech-to-Text -->
            <div class="search-container">
                <input type="text" id="search-bar" placeholder="Search for tests or services...">
                <button id="microphone-btn">
                    <img src="microphone-icon.png" alt="Microphone Icon">
                </button>
            </div>
        </div>
    </section>

    <!-- Lab Tests Section -->
    <section class="lab-tests">
        <h2>Our Lab Tests</h2>
        <p>Explore a variety of diagnostic tests tailored for your health needs.</p>
        <div class="tests-grid">
            <!-- Test 1 -->
            <div class="test-card">
                <img src="blood-test.jpg" alt="Blood Test">
                <div class="test-content">
                    <h3>Blood Test</h3>
                    <p>Price: $50</p>
                    <a href="#" class="btn-secondary">Book Test</a>
                    <a href="blood-test-video.mp4" target="_blank" class="btn-video">Watch Video</a>
                     <button class="btn" onclick="window.location.href='test.php?test=urine'">Urine Test - $50</button>
                </div>
            </div>

            <!-- Test 2 -->
            <div class="test-card">
                <img src="xray.jpg" alt="X-Ray">
                <div class="test-content">
                    <h3>X-Ray</h3>
                    <p>Price: $100</p>
                    <a href="#" class="btn-secondary">Book Test</a>
                    <a href="xray-video.mp4" target="_blank" class="btn-video">Watch Video</a>
                </div>
            </div>

            <!-- Test 3 -->
            <div class="test-card">
                <img src="mri.jpg" alt="MRI">
                <div class="test-content">
                    <h3>MRI</h3>
                    <p>Price: $300</p>
                    <a href="#" class="btn-secondary">Book Test</a>
                    <a href="mri-video.mp4" target="_blank" class="btn-video">Watch Video</a>
                </div>
            </div>

            <!-- Test 4 -->
            <div class="test-card">
                <img src="covid-test.jpg" alt="COVID-19 Test">
                <div class="test-content">
                    <h3>COVID-19 Test</h3>
                    <p>Price: $75</p>
                    <a href="#" class="btn-secondary">Book Test</a>
                    <a href="covid-test-video.mp4" target="_blank" class="btn-video">Watch Video</a>
                </div>
            </div>
        </div>
    </section>
    
    <script src="script.js"></script>
</body>
</html>
