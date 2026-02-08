<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chandramohan - Engineering Director</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #e11d2e;
            --dark: #111;
            --muted: #6b7280;
            --bg: #f3f4f6;
            --card: #fff;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: var(--bg);
            display: flex;
            justify-content: center;
        }

        a {
            text-decoration: none;
            color: #333;
        }

        .appBody {
            width: 390px;
            max-width: 390px;
            background: url("<?= base_url() ?>/assets/img/background.png");
            background-size: cover;
            overflow-y: scroll;
            height: 100vh;
            padding: 10px 0;
        }

        .app {
            width: 95%;
            margin: auto;
            border-radius: 10px;
            background: #ffffff54;
            backdrop-filter: blur(5px);
            min-height: 100vh;
            /* border-radius: 22px; */
            overflow: hidden;
            box-shadow: 0 18px 50px rgba(0, 0, 0, .2);
        }

        /* HEADER */
        .header {
            /* height: 160px; */
            /* background:
                linear-gradient(rgba(0, 0, 0, .55), rgba(0, 0, 0, .8)),
                radial-gradient(circle at top, #2563eb, #020617);
            color: #fff; */
            /* padding: 14px; */
            position: relative;
            border-radius: 10px;
            margin: 10px;

        }

        .header .top {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            opacity: .9;
            font-weight: 700;
            color: #fff;
            z-index: 9;
            margin: 4px auto;
            padding: 4px;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
        }

        .header .top a {
            color: #fff;
        }

        .header .top .logo {
            width: 20%;
        }

        .header video {
            width: 100%;
            border-radius: 10px;
        }

        /* PROFILE CARD */
        .profile {
            /* margin-top: -55px; */
            /* background: #fff; */
            border-radius: 26px 26px 0 0;
            padding: 5px 18px;
        }

        /* PROFILE TOP */
        .profile-top {
            display: flex;
            gap: 16px;
            justify-content: center;
        }

        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: url("<?= base_url() ?>/assets/img/chandramohan.jpg") center/cover;
            /* border: 4px solid #fff; */
            position: relative;
        }

        .avatar .wa {
            position: absolute;
            right: -4px;
            bottom: -4px;
            width: 32px;
            height: 32px;
            background: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 16px;
        }

        .profile-info h2 {
            margin: 0;
            font-size: 24px;
        }

        .profile-info .role {
            color: var(--primary);
            font-weight: 600;
            font-size: 14px;
        }

        .profile-info .company {
            font-size: 13px;
            color: #111;
            margin-top: 2px;
        }

        .profile-info .location {
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
        }

        /* ACTION ICONS */
        .actions {
            display: flex;
            justify-content: space-between;
            margin: 18px 0 8px;
        }

        .action {
            text-align: center;
            font-size: 12px;
            cursor: pointer;
        }

        .action img {
            transition: 0.3s ease-in-out;
        }

        .action img:hover {
            transform: translateY(-5px);
        }

        .action img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 6px;
            color: #fff;
        }

        .site {
            background: #0ea5e9
        }

        .call {
            background: #ef4444
        }

        .mail {
            background: #3b82f6
        }

        .channel {
            background: #ff0000
        }

        .profile-ic {
            background: #0a66c2
        }

        .fb {
            background: #1877f2
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group .error {
            color: red;
            font-size: 13px;
            margin-top: 4px;
            /* display: none; */
        }

        .form-footer {
            font-size: 12px;
            margin: -15px auto 0;
        }

        /* TABS */
        .tabs {
            display: flex;
            gap: 22px;
            font-weight: 600;
            margin: 14px 0;
        }

        .tabs .active {
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
        }


        .tab {
            cursor: pointer;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: none;
            border-color: #e11d2e;
        }


        /* SECTION */
        .section {
            margin: 20px 0;
        }

        .section h4 {
            margin-bottom: 8px;
        }

        .card {
            /* background: #f3f4f6; */
            padding: 14px;
            border-radius: 14px;
            font-size: 13px;
            line-height: 1.6;
        }

        /* CHIPS */
        .chips {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .chip {
            padding: 6px 14px;
            border-radius: 20px;
            background: #fff;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .chip:hover {
            background: #da2442;
            color: #fff;
            transform: translateY(-5px);
        }

        .chip.active {
            background: #da2442;
            color: #fff;
        }

        .content-card {
            display: none;
            padding: 15px;
            border-radius: 8px;
            background: #f9f9f9;
            margin-top: 10px;
        }

        .content-card p {
            font-size: 12px;
        }


        /* GRID */
        /* Grid System */
        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            /* Two columns like the image */
            gap: 12px;
            margin-bottom: 20px;
        }

        /* Card Styling */
        .capture-card {
            background: #ffffff;
            border-radius: 15px;
            padding: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .image-wrapper img {
            width: 100%;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
            display: block;
        }

        /* Info & Location Text */
        .info {
            padding: 8px 4px;
        }

        .location-box {
            display: flex;
            align-items: flex-start;
            gap: 4px;
            margin-bottom: 6px;
        }

        .pin-icon {
            font-size: 12px;
        }

        .location-text {
            font-size: 10.5px;
            color: #555;
            line-height: 1.3;
            margin: 0;
            font-weight: 500;
        }

        .date-time {
            font-size: 10px;
            color: #999;
            border-top: 1px solid #f0f0f0;
            padding-top: 5px;
            margin-top: 5px;
        }

        /* The Red Capture Button */
        #captureBtn {
            width: 100%;
            background: #D82D4B;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.3s;
        }

        #captureBtn:hover {
            background: #b5223c;
        }

        #pagination {
            text-align: center;
            margin: 10px;
        }

        .page-link {
            margin: 0 4px;
            padding: 6px 10px;
            background: #eee;
            border-radius: 6px;
            text-decoration: none;
        }

        .page-link.active {
            background: #e63946;
            color: #fff;
        }


        /* TESTIMONIAL */
        .carousel-wrapper {
            max-width: 500px;
            margin: auto;
            overflow: hidden;
            /* Hides the cards that aren't active */
            position: relative;
        }

        .carousel-container {
            display: flex;
            transition: transform 0.5s ease-in-out;
            /* The sliding effect */
        }

        .testimonial-card {
            min-width: 100%;
            /* Each card takes up the full width of the wrapper */
            box-sizing: border-box;
            background-color: #fff;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            font-family: 'Arial', sans-serif;
        }

        .stars {
            color: #ffcc00;
            font-size: 24px;
            /* margin-bottom: 20px; */
        }

        .quote {
            color: #333;
            font-size: 10px;
            line-height: 1.6;
            /* margin-bottom: 30px; */
        }

        .name {
            margin: 0;
            font-size: 12px;
            color: #000;
        }

        .affiliation {
            margin: 5px 0 0 0;
            font-size: 10px;
            color: #555;
        }

        .indicators {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
        }

        .dot {
            width: 12px;
            height: 12px;
            background-color: #fff;
            border-radius: 50%;
            cursor: pointer;
        }

        .dot.active {
            background-color: #e63946;
        }


        /* CTA */
        .action-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-width: 350px;
            margin: 20px;
        }

        .flex-row {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        /* Buttons */
        .btn {
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            font-family: sans-serif;
            transition: 0.3s;
            margin: auto;
        }

        .btn-outline {
            width: 100%;
            font-size: 12px;
            border: 2px solid #d82344;
            color: #d82344;
            background: #ffffff2e;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: #d82344;
            color: white;
            border: none;
            flex-grow: 1;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-round {
            background: #d82344;
            color: white;
            width: 40px !important;
            height: 40px;
            border-radius: 50%;
            border: none;
            padding: 0;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 25px;
            border-radius: 20px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            position: relative;
            font-family: sans-serif;
        }

        .modal-content input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #eee;
            background: #f5f5f5;
        }

        .link-box {
            display: flex;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 5px;
            margin: 15px 0;
        }

        .link-box input {
            border: none;
            background: transparent;
            margin: 0;
        }

        .qr-container {
            background: #fff;
            padding: 15px;
            display: inline-block;
            border-radius: 12px;
            margin: auto;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        #qrcode img {
            margin: 0 auto;
            /* Centers the generated image */
        }

        .social-icons {
            font-size: 30px;
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 15px 0;
        }

        .social-icons .fa-whatsapp {
            color: #25D366;
        }

        .social-icons .fa-facebook {
            color: #1877F2;
        }

        .social-icons .fa-instagram {
            color: #E4405F;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            padding: 18px 0;
        }


        /* AJAX RESPONSE POPUP */
        /* Full screen dimmed background */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        /* The actual modal box */
        .popup-content {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.3s ease-out;
        }

        /* Success vs Error Colors */
        .success-msg {
            color: #27ae60;
        }

        .error-msg {
            color: #e74c3c;
        }

        .btn-close {
            margin-top: 20px;
            padding: 10px 25px;
            background: #da2442;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: .3s ease-in-out;
        }

        .btn-close:hover {
            background: #555;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        /* Capture Model */

        .capture-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.92);
            display: none;
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .capture-modal.show {
            display: flex;
        }

        .modal-content {
            text-align: center;
            max-width: 90%;
            max-height: 90%;
        }

        .modal-content img {
            max-width: 100%;
            max-height: 70vh;
            border-radius: 14px;
        }

        .modal-info {
            color: #333;
            margin-top: 12px;
            font-size: 14px;
        }

        .nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 42px;
            color: #333;
            cursor: pointer;
            padding: 12px;
            z-index: 99;
            user-select: none;
        }

        .nav.prev {
            left: 0px;
        }

        .nav.next {
            right: 0px;
        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 24px;
            font-size: 32px;
            color: #fff;
            cursor: pointer;
        }

        .disclaimer {
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="appBody">
        <div class="app">

            <div class="header">
                <div class="top">
                    <img class="logo" src="<?= base_url() ?>/assets/img/GigHz-Logo.png" alt="logo">
                    <a href="<?= base_url() ?>login">Authorized login</a>
                </div>
                <video src="<?= base_url() ?>assets/video/Website_intro_video_720P.mp4" autoplay loop muted playsinline></video>
            </div>


            <div class="profile">

                <div class="profile-top">
                    <div class="avatar">
                        <!-- <div class="wa"><i class="fab fa-whatsapp"></i></div> -->
                    </div>
                    <div class="profile-info">
                        <h2>Chandra Mohan</h2>
                        <div class="role">Engineering Director</div>
                        <div class="company">GigHz IT Solutions</div>
                        <div class="location">
                            <i class="fas fa-location-dot"></i>
                            Bargur, Krishnagiri – India
                        </div>
                    </div>
                </div>

                <div class="actions">
                    <a href="" class="action"><img src="<?= base_url() ?>assets/img/icons/web-link.png" alt="">Site</a>
                    <a href="" class="action"><img src="<?= base_url() ?>assets/img/icons/phone-call.png" alt="">Call</a>
                    <a href="https://wa.me/919025155783?text=Hello%20I%20want%20to%20know%20more%20about%20you!"
                        class="action" target="_blank">
                        <img src="<?= base_url() ?>/assets/img/icons/whatsapp.png" alt="">WA
                    </a>
                    <a href="" class="action"><img src="<?= base_url() ?>/assets/img/icons/youtube.png" alt="">Channel</a>
                    <a href="" class="action"><img src="<?= base_url() ?>/assets/img/icons/linkedin.png" alt="">Profile</a>
                    <a href="" class="action"><img src="<?= base_url() ?>/assets/img/icons/facebook.png" alt="">Facebook</a>
                </div>

                <div class="tabs">
                    <div class="tab active" id="homeTab">Home</div>
                    <div class="tab" id="contactTab">Contact Me</div>
                </div>

                <div class="section">
                    <div id="homeContent">

                        <div class="section">
                            <h4>About</h4>
                            <div class="card">
                                <strong>GigHz</strong> is a global engineering design services company specializing in
                                <strong>ECAD, MCAD,</strong> and
                                advanced <strong>analysis & simulation for embedded product development</strong> across
                                automotive, medical,
                                aerospace, and telecom sectors. <br><br>
                                With <strong>20+ years of experience</strong> and operations in India, Germany, the UK,
                                and
                                the USA, we
                                deliver custom solutions that enhance product efficiency through WCCA, thermal analysis,
                                and
                                EMI/EMC compliance.

                            </div>
                        </div>

                        <div class="section">
                            <h4>Core Expertise</h4>

                            <div class="chips">
                                <div class="chip" data-target="ecad">ECAD</div>
                                <div class="chip" data-target="mcad">MCAD</div>
                                <div class="chip" data-target="as">Analysis & Simulation</div>
                            </div>

                            <!-- Content Cards -->
                            <div class="expertise-content">

                                <div class="content-card" id="ecad">
                                    <p> • <strong>Component engineering</strong> – Selection and procurement of electronic parts </p>
                                    <p>• <strong>Library services</strong> – Creation and management of verified symbols & footprints</p>
                                    <p>• <strong>Schematic capture</strong> – Electronic circuit diagram creation</p>
                                    <p>• <strong>PCB layout design</strong> – PCB routing and layout</p>
                                    <p>• <strong>EDA file conversion</strong> – Design file format conversion</p>
                                </div>

                                <div class="content-card" id="mcad">
                                    <p> • <strong>3D modeling </strong> – 3D CAD models for products and components </p>
                                    <p>• <strong>Enclosure design </strong> – enclosures and housings</p>
                                    <p>• <strong>Engineering drawings </strong> – 2D manufacturing drawings</p>
                                    <p>• <strong>Reverse engineering </strong> – Design analysis from existing products</p>
                                    <p>• <strong>Value engineering </strong> – Performance and cost optimization</p>
                                </div>

                                <div class="content-card" id="as">
                                    <p> • <strong>Signal integrity </strong> – Signal quality simulations </p>
                                    <p>• <strong>Power integrity </strong> – Stable power delivery analysis</p>
                                    <p>• <strong>WCCA </strong> – Design verification under worst-case conditions</p>
                                    <p>• <strong>EMI/EMC analysis </strong> – Interference and noise compliance</p>
                                    <p>• <strong>Thermal analysis </strong> – Heat dissipation and temperature control</p>
                                </div>

                            </div>
                        </div>


                    </div>

                    <div id="contactContent" style="display:none">

                        <div class="section">
                            <h4>Contact Me</h4>

                            <form class="contact-form" id="contactForm">

                                <div class="form-group">
                                    <input type="text" id="full_name" name="full_name" placeholder="Full Name">
                                    <div class="error" id="error-full_name"></div>
                                </div>

                                <div class="form-group">
                                    <input type="text" id="designation" name="designation" placeholder="Designation">
                                    <div class="error" id="error-designation"></div>
                                </div>

                                <div class="form-group">
                                    <input type="email" id="email" name="email" placeholder="Email Address">
                                    <div class="error" id="error-email"></div>
                                </div>

                                <div class="form-group">
                                    <input type="tel" id="phone" name="phone" placeholder="Phone Number">
                                    <div class="error" id="error-phone"></div>
                                </div>

                                <div class="form-group">
                                    <textarea name="message" id="message" placeholder="Message" rows="4"></textarea>
                                    <div class="error" id="error-message"></div>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    Send Message
                                </button>
                                <p class="form-footer"><sup style="color: red;">*</sup>Make sure to avoid including any sensitive information you don't want to share with this page.
                                </p>

                            </form>


                        </div>

                    </div>

                </div>

                <div class="section">
                    <h4>Field Captures</h4>

                    <!-- Author only -->

                    <div class="grid" id="captureGrid"></div>
                    <div id="pagination"></div>
                    <button id="captureBtn">📷 Capture</button>
                </div>

                <input type="file" id="cameraInput" accept="image/*" capture="environment" hidden>


                <div class="section">
                    <div class="carousel-wrapper">
                        <div class="carousel-container" id="testimonial-slider">

                            <div class="testimonial-card">
                                <div class="stars">★★★★★</div>
                                <p class="quote">“Collaborating with GigHz Technologies was a game-changer. Their ECAD–EMI/EMC capabilities saved us time and resources with innovative solutions.”</p>
                                <div class="author">
                                    <h3 class="name">Research Engineer</h3>
                                    <p class="affiliation">Haystack Research Observatory, MIT, USA</p>
                                </div>
                            </div>

                            <div class="testimonial-card">
                                <div class="stars">★★★★★</div>
                                <p class="quote">“The technical support provided was world-class. They understood our complex requirements and delivered ahead of schedule.”</p>
                                <div class="author">
                                    <h3 class="name">Senior Systems Designer</h3>
                                    <p class="affiliation">TechCore Solutions, Germany</p>
                                </div>
                            </div>

                            <div class="testimonial-card">
                                <div class="stars">★★★★★</div>
                                <p class="quote">“An incredible partner for hardware innovation. Their global reach helped us scale our production across three continents seamlessly.”</p>
                                <div class="author">
                                    <h3 class="name">Product Manager</h3>
                                    <p class="affiliation">Global Dynamics, Singapore</p>
                                </div>
                            </div>

                        </div>

                        <div class="indicators">
                            <span class="dot active" data-index="0"></span>
                            <span class="dot" data-index="1"></span>
                            <span class="dot" data-index="2"></span>
                        </div>
                    </div>
                </div>



                <div class="action-group">
                    <a href="https://calendly.com/" target="_blank" class="btn btn-outline">
                        <i class="fas fa-laptop"></i> Schedule Your Meeting
                    </a>

                    <div class="flex-row">
                        <button id="saveContact" class="btn btn-primary">
                            <i class="fas fa-user-edit"></i> Save Contact
                        </button>
                        <button id="shareBtn" class="btn btn-round">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>

                <div class="footer">
                    © 2026 GigHz. All Rights Reserved.
                </div>

            </div>
        </div>
    </div>

    <div class="overflow"></div>
    <div class="model">

    </div>
    <!-- ---------------- EXCHANGE AND SHARE MODEL------------------ -->
    <div id="contactModal" class="modal-overlay">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h3>Exchange Contact</h3>
            <p>Send you information back to me</p>
            <form id="exchangeForm">
                <input type="text" placeholder="Name" required>
                <input type="email" placeholder="Email" required>
                <input type="tel" placeholder="Phone No" required>
                <button type="submit" class="btn btn-primary">Send</button>
            </form>
            <p class="disclaimer">Make sure to avoid including any sensitive information you don't want to share with this page.</p>
        </div>
    </div>

    <div id="shareModal" class="modal-overlay">
        <div class="modal-content">
            <h3 style="color: #d82344;">Choose an Option to Know About Us</h3>
            <div class="qr-container">
                <div id="qrcode"></div>
            </div>
            <div class="link-box">
                <input type="text" value="https://www.name.gighz.net" readonly id="shareLink">
                <button onclick="copyLink()"><i class="far fa-copy"></i></button>
            </div>
            <div class="social-icons">
                <a href="#" id="shareWhatsApp" class="social-icon whatsapp">
                    <i class="fab fa-whatsapp"></i>
                </a>

                <a href="#" id="shareFacebook" class="social-icon facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>

                <a href="#" id="shareTwitter" class="social-icon twitter">
                    <i class="fab fa-x-twitter"></i>
                </a>
            </div>
            <button class="btn btn-primary share-close-btn">Close</button>
        </div>
    </div>
    <!-- ---------------------------------------------------------------------  -->




    <div id="ajax-overlay" class="popup-overlay" style="display:none;">
        <div class="popup-content">
            <div id="popup-icon"></div>
            <h3 id="popup-title"></h3>
            <p id="popup-message"></p>
            <button id="close-popup" class="btn-close">Close</button>
        </div>
    </div>

    <div id="captureModal" class="capture-modal">
        <span class="close-btn">&times;</span>

        <span class="nav prev">&#10094;</span>
        <span class="nav next">&#10095;</span>

        <div class="modal-content">
            <img id="modalImage">
            <div class="modal-info">
                <div id="modalLocation"></div>
                <div id="modalDate"></div>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        const homeTab = document.getElementById("homeTab");
        const contactTab = document.getElementById("contactTab");

        const homeContent = document.getElementById("homeContent");
        const contactContent = document.getElementById("contactContent");

        homeTab.addEventListener("click", () => {
            homeTab.classList.add("active");
            contactTab.classList.remove("active");

            homeContent.style.display = "block";
            contactContent.style.display = "none";
        });

        contactTab.addEventListener("click", () => {
            contactTab.classList.add("active");
            homeTab.classList.remove("active");

            homeContent.style.display = "none";
            contactContent.style.display = "block";
        });

        // ------- AJAX RESPONSE POPUP --------
        /**
         * Displays the AJAX response popup
         * @param {string} type - 'success' or 'error'
         * @param {string} title - The heading text
         * @param {string} message - The body text
         */
        function showPopup(type, title, message) {
            const $overlay = $('#ajax-overlay');
            const $titleEl = $('#popup-title');
            const $messageEl = $('#popup-message');

            // Update text and apply specific class for color
            $titleEl.text(title)
                .removeClass('success-msg error-msg') // Clear previous state
                .addClass(type === 'success' ? 'success-msg' : 'error-msg');

            $messageEl.text(message);

            // Fade in the popup
            $overlay.css('display', 'flex').hide().fadeIn(200);
        }

        // Handle Close Button Click
        $(document).on('click', '#close-popup', function() {
            $('#ajax-overlay').fadeOut(200);
        });


        // ======= CONTACT SAVE ========
        $(document).ready(function() {
            // showPopup("success", "Success", "Thanks for your message! We’ll be in touch soon 🙂")

            $('#contactForm').on('submit', function(e) {
                e.preventDefault();

                console.log("Form Submitted");

                $('.error').text(""); // clear all errors

                let name = $('#full_name').val().trim();
                let designation = $('#designation').val().trim();
                let email = $('#email').val().trim();
                let phoneNo = $('#phone').val().trim();
                let message = $('#message').val().trim();

                let flag = false;

                if (!name) {
                    $("#error-full_name").text("Enter Full Name");
                    flag = true;
                }
                if (!designation) {
                    $("#error-designation").text("Enter Designation");
                    flag = true;
                }
                if (!email) {
                    $("#error-email").text("Enter Email");
                    flag = true;
                }
                if (!phoneNo) {
                    $("#error-phone").text("Enter Phone No");
                    flag = true;
                } else if (!/^\+?\d[\d\s]*$/.test(phoneNo)) {
                    $("#error-phone").text("Phone number can contain only numbers, spaces, and an optional + at the start");
                    flag = true;
                }
                if (!message) {
                    $("#error-message").text("Write Message");
                    flag = true;
                }


                // ⛔ Stop if any error exists
                if (flag) return;

                // ✅ AJAX only when form is valid
                $.ajax({
                    url: '<?= base_url() ?>contact-me',
                    type: 'POST',
                    data: {
                        name: name,
                        designation: designation,
                        mail: email,
                        phone: phoneNo,
                        message: message
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            showPopup("success", "Success", "Thanks for your message! We’ll be in touch soon 🙂")
                            $('#contactForm')[0].reset();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Server error. Please try again.');
                    }
                });
            });

            $('.chip').on('click', function() {

                const target = $(this).data('target');
                const card = $('#' + target);

                // If same chip clicked again → hide
                if ($(this).hasClass('active')) {
                    $(this).removeClass('active');
                    card.slideUp(200);
                    return;
                }

                // Remove active state & hide all cards
                $('.chip').removeClass('active');
                $('.content-card').slideUp(200);

                // Activate clicked chip & show card
                $(this).addClass('active');
                card.slideDown(200);
            });

        });

        // FEILD CAPTURE

        $(function() {

            let currentPage = 1;

            $('#captureBtn').click(() => $('#cameraInput').click());

            $('#cameraInput').on('change', function() {

                const file = this.files[0];
                if (!file) return;

                navigator.geolocation.getCurrentPosition(function(pos) {

                    const fd = new FormData();
                    fd.append('image', file);
                    fd.append('lat', pos.coords.latitude);
                    fd.append('lng', pos.coords.longitude);

                    $.ajax({
                        url: "<?= base_url('field-capture') ?>",
                        type: "POST",
                        data: fd,
                        processData: false,
                        contentType: false,
                        success: () => loadCaptures(1)
                    });
                });

            });

            function loadCaptures(page = 1) {
                $.get('feild-capture-list', {
                    page: page
                }, function(res) {

                    $('#captureGrid').html(res.html);
                    renderPagination(res.current_page, res.total_pages);

                }, 'json');
            }

            $(document).on('click', '.page-link', function(e) {
                e.preventDefault();
                loadCaptures($(this).data('page'));
            });

            loadCaptures();
        });

        function renderPagination(current, total) {
            let html = '';

            for (let i = 1; i <= total; i++) {

                // Show first, last, current, current ±1
                if (
                    i === 1 ||
                    i === total ||
                    Math.abs(i - current) <= 1
                ) {
                    html += `
                <span class="page page-link ${i === current ? 'active' : ''}"
                      data-page="${i}">
                      ${i}
                </span>
            `;
                }

                // Show dots
                else if (
                    i === current - 2 ||
                    i === current + 2
                ) {
                    html += `<span class="dots">…</span>`;
                }
            }

            $('#pagination').html(html);
        }

        // ----------------------------------------------------------------//
        // field capture Model
        let allCaptures = [];
        let currentIndex = 0;

        $.get('feild-capture-all', function(res) {
            allCaptures = res;
        });

        // Collect all images after AJAX load
        function updateCapturesArray() {
            captures = $('.capture-img').map(function() {
                return {
                    src: $(this).attr('src'),
                    location: $(this).data('location'),
                    date: $(this).data('date')
                };
            }).get();
        }

        // Open modal
        $(document).on('click', '.capture-img', function() {

            let src = $(this).attr('src');

            currentIndex = allCaptures.findIndex(c => c.src === src);

            showModal();
        });

        // Show modal content
        function showModal() {
            let item = allCaptures[currentIndex];

            $('#modalImage').attr('src', item.src);
            $('#modalLocation').text('📍 ' + item.location);
            $('#modalDate').text(item.date);
            $('#captureModal').addClass('show');
        }

        // Navigation
        $('.next').click(() => {
            currentIndex = (currentIndex + 1) % allCaptures.length;
            showModal();
        });

        $('.prev').click(() => {
            currentIndex = (currentIndex - 1 + allCaptures.length) % allCaptures.length;
            showModal();
        });
        // Close
        $('.close-btn, #captureModal').click(function(e) {
            if (e.target !== this) return;
            $('#captureModal').removeClass('show');
        });

        // ESC key
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape') {
                $('#captureModal').removeClass('show');
            }
        });



        // TESTOMONIAL
        $(document).ready(function() {
            const $slider = $('#testimonial-slider');
            const $dots = $('.dot');
            const slideCount = $('.testimonial-card').length;
            let currentIndex = 0;
            let interval;

            // 1. Clone the first slide and append to the end for seamless looping
            const $firstClone = $('.testimonial-card').first().clone();
            $slider.append($firstClone);

            function startTimer() {
                interval = setInterval(nextSlide, 4000);
            }

            function nextSlide() {
                currentIndex++;
                moveSlider();
            }

            function moveSlider() {
                const offset = currentIndex * -100;

                $slider.css({
                    'transition': 'transform 0.5s ease-in-out',
                    'transform': `translateX(${offset}%)`
                });

                // Handle the "Snap Back" for infinite feel
                if (currentIndex === slideCount) {
                    // Update dots to show first one is active
                    updateDots(0);

                    setTimeout(() => {
                        $slider.css({
                            'transition': 'none',
                            'transform': 'translateX(0)'
                        });
                        currentIndex = 0;
                    }, 500); // Matches CSS transition time
                } else {
                    updateDots(currentIndex);
                }
            }

            function updateDots(index) {
                $dots.removeClass('active');
                $dots.eq(index).addClass('active');
            }

            // Dot Click Event
            $dots.on('click', function() {
                clearInterval(interval);
                currentIndex = $(this).data('index');
                moveSlider();
                startTimer();
            });

            startTimer();
        });



        // ------------ EXCHANGE AND SHARE MODEL ---------------------
        $(document).ready(function() {

            // 1. Save Contact Logic
            $('#saveContact').on('click', function() {
                // Create VCF Content
                const vcard = "BEGIN:VCARD\nVERSION:3.0\nFN:Chandramohan GigHz Director\nTEL:1234567890\nEMAIL:info@gighz.net\nEND:VCARD";
                const blob = new Blob([vcard], {
                    type: "text/vcard"
                });
                const url = window.URL.createObjectURL(blob);

                const newLink = document.createElement('a');
                newLink.download = "contact.vcf";
                newLink.href = url;
                newLink.click();

                // Show Exchange Popup after a small delay
                setTimeout(() => {
                    $('#contactModal').css('display', 'flex');
                }, 1000);
            });

            const myUrl = "https://www.name.gighz.net";

            // Initialize the QR code
            new QRCode(document.getElementById("qrcode"), {
                text: myUrl,
                width: 160,
                height: 160,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });


            // 2. Share Button Logic
            $('#shareBtn').on('click', function() {

                $('#shareModal').css('display', 'flex');

                // if (navigator.share) {
                //     // Use native mobile share if available
                //     navigator.share({
                //         title: 'GigHz Technologies',
                //         url: 'https://www.name.gighz.net'
                //     }).catch(console.error);
                // } else {
                //     // Fallback to your custom popup for desktop
                //     $('#shareModal').css('display', 'flex');
                // }
            });

            const shareUrl = encodeURIComponent($('#shareUrl').val());
            const shareText = encodeURIComponent("Check out GigHz Technologies: ");

            // WhatsApp Share
            $('#shareWhatsApp').on('click', function(e) {
                e.preventDefault();
                window.open(`https://api.whatsapp.com/send?text=${shareText}${shareUrl}`, '_blank');
            });

            // Facebook Share
            $('#shareFacebook').on('click', function(e) {
                e.preventDefault();
                window.open(`https://www.facebook.com/sharer/sharer.php?u=${shareUrl}`, '_blank');
            });

            // Twitter / X Share Logic
            $('#shareTwitter').on('click', function(e) {
                e.preventDefault();
                // The "intent/tweet" URL opens the post composer directly
                const twitterUrl = `https://twitter.com/intent/tweet?text=${shareText}&url=${shareUrl}`;
                window.open(twitterUrl, '_blank', 'width=600,height=400');
            });

            // For Instagram
            // Since Instagram doesn't have a "Share Link" URL API like FB/WA,
            // most digital business cards simply link to the company's Instagram profile.

            // Close Modals
            $('.close-modal, .share-close-btn').on('click', function() {
                $('.modal-overlay').hide();
            });
        });

        // Copy Link Function
        function copyLink() {
            var copyText = document.getElementById("shareLink");
            copyText.select();
            document.execCommand("copy");
            alert("Link copied!");
        }
    </script>


</body>

</html>