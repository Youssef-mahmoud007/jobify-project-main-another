<?php

require_once '../../Controllers/AuthController.php';
$auth = new AuthController();

if(isset($_GET["logout"])) {
  $auth->logout();
  exit();
}

  if (!isset($_SESSION['user_data']) || $_SESSION['user_data']['role'] != 'student') {
    header("Location: ../../Views/Auth/login.php");
    exit();
  }

  $user_data = $_SESSION['user_data'];

?>


<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Applicant Dashboard</title>
<link rel="shortcut icon" href="../materials/logo.png" type="image/x-icon">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../css/studentdashoard.css">
<link rel="stylesheet" href="../css/globaldashboard.css">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
      <h2><a href="../index.php">Jobify</a></h2>

  <nav class="nav">
    <div class="nav-section">Main</div>
    <div class="nav-item active" onclick="show('dashboard')"><i class="fas fa-th-large"></i> Dashboard</div>
    <div class="nav-item" onclick="show('profile')"><i class="fas fa-user-circle"></i> My Profile</div>

    <div class="nav-section">Resume</div>
    <div class="nav-item" onclick="show('cvs')"><i class="fas fa-file-alt"></i> My CVs <span class="badge">3</span></div>
    <div class="nav-item" onclick="show('skills')"><i class="fas fa-star"></i> My Skills</div>

    <div class="nav-section">Jobs</div>
    <div class="nav-item" onclick="show('applied')"><i class="fas fa-paper-plane"></i> Applied Jobs <span class="badge">5</span></div>
    <div class="nav-item" onclick="show('saved')"><i class="fas fa-bookmark"></i> Saved Jobs</div>
    <div class="nav-item" onclick="show('recommended')"><i class="fas fa-magic"></i> Recommended Jobs</div>

    <div class="nav-section">Other</div>
    <div class="nav-item" onclick="show('inbox')"><i class="fas fa-inbox"></i> Inbox <span class="badge">3</span></div>
    <div class="nav-item" onclick="openQR()"><i class="fas fa-qrcode"></i> My QR Code</div>
    <a href="?logout=1" class="nav-item" id="logout"><i class="fas fa-logout"></i> Logout</a>
  </nav>

  <div style="padding: 0 8px 8px">
    <div class="sidebar-user" onclick="show('profile')">
      <div class="avatar"></div>
      <div>
        <strong><?= $user_data['name'] ?></strong>
        <span><?= $user_data['role'] ?> </span>
      </div>
    </div>
  </div>
</aside>

<!-- MAIN -->
<div class="main">

  <!-- TOPBAR -->
  <header class="topbar">
    <div>
      <h1 id="page-title">Dashboard</h1>
      <p id="page-sub">Welcome back, <?= $user_data['name'] ?>!</p>
    </div>
    <div class="topbar-btns">
      <button class="tb-btn" onclick="show('inbox')" title="Inbox">
        <i class="fas fa-inbox"></i><span class="dot"></span>
      </button>
      <button class="tb-btn" onclick="show('profile')" title="Profile" style="background:var(--primary-xlight)">
        <i class="fas fa-user" style="color:var(--primary)"></i>
      </button>
    </div>
  </header>

  <!-- CONTENT -->
  <main class="content">

    <!-- DASHBOARD -->
    <div id="sec-dashboard">
      <div class="stats">
        <div class="stat">
          <div class="stat-icon purple"><i class="fas fa-file-alt"></i></div>
          <div><div class="stat-label">My CVs</div><div class="stat-value">3</div></div>
        </div>
        <div class="stat">
          <div class="stat-icon blue"><i class="fas fa-paper-plane"></i></div>
          <div><div class="stat-label">Applied Jobs</div><div class="stat-value">5</div></div>
        </div>
        <div class="stat">
          <div class="stat-icon green"><i class="fas fa-bookmark"></i></div>
          <div><div class="stat-label">Saved Jobs</div><div class="stat-value">8</div></div>
        </div>
      </div>

      <div class="hero">
        <div class="hero-avatar">AM</div>
        <div>
          <h2><?= $user_data['name'] ?></h2>
          <div class="role"><?= $user_data['role'] ?></div>
          <div class="meta">4th Year · GPA: <?= $user_data['gpa'] ?> / 4.0</div>
          <div class="chips">
            <div class="chip"><i class="fas fa-map-marker-alt"></i> Cairo, Egypt</div>
            <div class="chip"><i class="fas fa-envelope"></i> <?= $user_data['email'] ?></div>
          </div>
        </div>
      </div>

      <div class="grid2">
        <div class="card">
          <div class="card-head">
            <div><div class="card-title">Recent Applications</div><div class="card-sub">Latest applied jobs</div></div>
            <div class="card-link" onclick="show('applied')">View All</div>
          </div>
          <div id="applied-dash"></div>
        </div>

        <div class="card">
          <div class="card-head">
            <div><div class="card-title">My CVs</div><div class="card-sub">Active resumes</div></div>
            <div class="card-link" onclick="show('cvs')">Manage</div>
          </div>
          <table class="table">
            <thead><tr><th>File</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
              <tr>
                <td><i class="fas fa-file-pdf" style="color:#EF4444;margin-right:6px"></i>CV_Main_2025.pdf</td>
                <td><span class="badge2 active">Active</span></td>
                <td><button class="icon-btn"><i class="fas fa-download"></i></button><button class="icon-btn"><i class="fas fa-eye"></i></button></td>
              </tr>
              <tr>
                <td><i class="fas fa-file-pdf" style="color:#EF4444;margin-right:6px"></i>CV_Frontend.pdf</td>
                <td><span class="badge2 draft">Draft</span></td>
                <td><button class="icon-btn"><i class="fas fa-download"></i></button><button class="icon-btn"><i class="fas fa-eye"></i></button></td>
              </tr>
              <tr>
                <td><i class="fas fa-file-pdf" style="color:#EF4444;margin-right:6px"></i>CV_Data.pdf</td>
                <td><span class="badge2 archived">Archived</span></td>
                <td><button class="icon-btn"><i class="fas fa-download"></i></button><button class="icon-btn"><i class="fas fa-eye"></i></button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- PROFILE -->
    <div id="sec-profile" style="display:none">
      <div class="hero" style="margin-bottom:18px">
        <div class="hero-avatar">AM</div>
        <div>
          <h2><?= $user_data['name'] ?></h2>
          <div class="role"><?= $user_data['role'] ?></div>
          <div class="meta">· 4th Year · GPA <?= $user_data['gpa'] ?></div>
          <div class="chips">
            <div class="chip"><i class="fas fa-map-marker-alt"></i> Cairo</div>
            <div class="chip"><i class="fas fa-envelope"></i> <?= $user_data['email'] ?></div>
          </div>
        </div>
      </div>
      <div class="grid2">
        <div class="card">
          <div class="card-head"><div class="card-title">Personal Information</div><div class="card-link"><i class="fas fa-edit"></i> Edit</div></div>
          <div class="info-grid">
            <div class="info-field"><label>Full Name</label><span><?= $user_data['name'] ?></span></div>
            <div class="info-field"><label>Date of Birth</label><span>March 15, 2002</span></div>
            <div class="info-field"><label>Email</label><span><?= $user_data['email'] ?></span></div>
            <div class="info-field"><label>Phone</label><span>+20 100 000 0000</span></div>
            <div class="info-field"><label>Address</label><span>Cairo, Egypt</span></div>
            <div class="info-field"><label>Nationality</label><span>Egyptian</span></div>
            <div class="info-field"><label>GPA</label><span><?= $user_data['gpa'] ?> / 4.0</span></div>
          </div>
        </div>
        <div class="card">
          <div class="card-head"><div class="card-title">About Me</div><div class="card-link"><i class="fas fa-edit"></i> Edit</div></div>
          <p style="font-size:13px;line-height:1.8;color:var(--text);margin-bottom:14px">
            4th year Computer Engineering student passionate about software development and AI. Experienced in building web and mobile apps.
          </p>
          <div class="info-field" style="margin-bottom:10px"><label>Languages</label></div>
          <div class="tags">
            <span class="skill-tag">Arabic — Native</span>
            <span class="skill-tag">English — Advanced</span>
            <span class="skill-tag">French — Beginner</span>
          </div>
        </div>
      </div>
    </div>

    <!-- CVs -->
    <div id="sec-cvs" style="display:none">
      <div class="card">
        <div class="card-head">
          <div><div class="card-title">My CVs</div><div class="card-sub">Manage all your resumes</div></div>
          <div style="display:flex;gap:8px">
            <div class="card-link" onclick="openQR()"><i class="fas fa-qrcode"></i> QR</div>
            <div class="card-link" style="background:var(--primary);color:white;border-color:var(--primary)"><i class="fas fa-plus"></i> Upload</div>
          </div>
        </div>
        <table class="table">
          <thead><tr><th>File Name</th><th>Description</th><th>Status</th><th>Uploaded</th><th>Size</th><th>Actions</th></tr></thead>
          <tbody>
            <tr>
              <td><i class="fas fa-file-pdf" style="color:#EF4444;margin-right:6px"></i>CV_Main_2025.pdf</td>
              <td style="color:var(--muted)">General purpose CV</td>
              <td><span class="badge2 active">Active</span></td>
              <td>Apr 20, 2025</td><td>234 KB</td>
              <td>
                <button class="icon-btn"><i class="fas fa-download"></i></button>
                <button class="icon-btn"><i class="fas fa-eye"></i></button>
                <button class="icon-btn" style="color:#EF4444"><i class="fas fa-trash"></i></button>
              </td>
            </tr>
            <tr>
              <td><i class="fas fa-file-pdf" style="color:#EF4444;margin-right:6px"></i>CV_Frontend.pdf</td>
              <td style="color:var(--muted)">Frontend focused</td>
              <td><span class="badge2 draft">Draft</span></td>
              <td>Mar 10, 2025</td><td>189 KB</td>
              <td>
                <button class="icon-btn"><i class="fas fa-download"></i></button>
                <button class="icon-btn"><i class="fas fa-eye"></i></button>
                <button class="icon-btn" style="color:#EF4444"><i class="fas fa-trash"></i></button>
              </td>
            </tr>
            <tr>
              <td><i class="fas fa-file-pdf" style="color:#EF4444;margin-right:6px"></i>CV_Data_Science.pdf</td>
              <td style="color:var(--muted)">Data science specialist</td>
              <td><span class="badge2 archived">Archived</span></td>
              <td>Jan 5, 2025</td><td>201 KB</td>
              <td>
                <button class="icon-btn"><i class="fas fa-download"></i></button>
                <button class="icon-btn"><i class="fas fa-eye"></i></button>
                <button class="icon-btn" style="color:#EF4444"><i class="fas fa-trash"></i></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- SKILLS -->
    <div id="sec-skills" style="display:none">
      
      <div class="grid2">
        
        <div class="card">
          <div class="card-head"><div class="card-title">Technical Skills</div><div class="card-link"><i class="fas fa-plus"></i> Add</div></div>
          <div class="skill-bar"><div class="skill-bar-top"><span>Python</span><span>90%</span></div><div class="bar"><div class="bar-fill" style="width:90%"></div></div></div>
          <div class="skill-bar"><div class="skill-bar-top"><span>React.js</span><span>80%</span></div><div class="bar"><div class="bar-fill" style="width:80%"></div></div></div>
          <div class="skill-bar"><div class="skill-bar-top"><span>Machine Learning</span><span>75%</span></div><div class="bar"><div class="bar-fill" style="width:75%"></div></div></div>
          <div class="skill-bar"><div class="skill-bar-top"><span>Node.js</span><span>65%</span></div><div class="bar"><div class="bar-fill" style="width:65%"></div></div></div>
          <div class="skill-bar"><div class="skill-bar-top"><span>SQL</span><span>70%</span></div><div class="bar"><div class="bar-fill" style="width:70%"></div></div></div>
        </div>
        <div class="card">
          <div class="card-head"><div class="card-title">Skill Tags</div></div>
          <div style="margin-bottom:14px">
            <div style="font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;margin-bottom:7px">Languages</div>
            <div class="tags"><span class="skill-tag">Python</span><span class="skill-tag">JavaScript</span><span class="skill-tag">Java</span><span class="skill-tag">C++</span></div>
          </div>
          <div style="margin-bottom:14px">
            <div style="font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;margin-bottom:7px">Frameworks</div>
            <div class="tags"><span class="skill-tag">React</span><span class="skill-tag">Node.js</span><span class="skill-tag">Django</span><span class="skill-tag">Flutter</span></div>
          </div>
          <div>
            <div style="font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;margin-bottom:7px">Tools</div>
            <div class="tags"><span class="skill-tag">Git</span><span class="skill-tag">Docker</span><span class="skill-tag">Figma</span><span class="skill-tag">AWS</span></div>
          </div>
        </div>
      </div>
            <div class="card">
        <div class="card-head">
          <div><div class="card-title"><i class="fas fa-certificate" style="color:var(--primary);margin-right:7px"></i>Certifications</div><div class="card-sub">3 certifications earned</div></div>
          <div class="card-link"><i class="fas fa-plus"></i> Add</div>
        </div>
        <table class="table">
          <thead>
            <tr><th>Certificate</th><th>Issuer</th><th>Date</th><th>Status</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div style="font-weight:700;font-size:13px">Machine Learning Specialization</div>
                <div style="font-size:11px;color:var(--muted)">deeplearning.ai</div>
              </td>
              <td><img src="https://www.google.com/s2/favicons?domain=coursera.org&sz=16" style="vertical-align:middle;margin-right:5px">Coursera</td>
              <td>Mar 2025</td>
              <td><span class="badge2 active">Verified</span></td>
              <td>
                <button class="icon-btn" title="View Certificate"><i class="fas fa-eye"></i></button>
                <button class="icon-btn" title="Download"><i class="fas fa-download"></i></button>
                <button class="icon-btn" title="Delete" style="color:#EF4444"><i class="fas fa-trash"></i></button>
              </td>
            </tr>
            <tr>
              <td>
                <div style="font-weight:700;font-size:13px">AWS Cloud Practitioner</div>
                <div style="font-size:11px;color:var(--muted)">Amazon Web Services</div>
              </td>
              <td><img src="https://www.google.com/s2/favicons?domain=aws.amazon.com&sz=16" style="vertical-align:middle;margin-right:5px">AWS</td>
              <td>Jan 2025</td>
              <td><span class="badge2 active">Verified</span></td>
              <td>
                <button class="icon-btn"><i class="fas fa-eye"></i></button>
                <button class="icon-btn"><i class="fas fa-download"></i></button>
                <button class="icon-btn" style="color:#EF4444"><i class="fas fa-trash"></i></button>
              </td>
            </tr>
            <tr>
              <td>
                <div style="font-weight:700;font-size:13px">React Developer Certificate</div>
                <div style="font-size:11px;color:var(--muted)">Meta</div>
              </td>
              <td><img src="https://www.google.com/s2/favicons?domain=meta.com&sz=16" style="vertical-align:middle;margin-right:5px">Meta</td>
              <td>Nov 2024</td>
              <td><span class="badge2 draft">Pending</span></td>
              <td>
                <button class="icon-btn"><i class="fas fa-eye"></i></button>
                <button class="icon-btn"><i class="fas fa-download"></i></button>
                <button class="icon-btn" style="color:#EF4444"><i class="fas fa-trash"></i></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- APPLIED -->
    <div id="sec-applied" style="display:none">
      <div class="card">
        <div class="card-head"><div><div class="card-title">Applied Jobs</div><div class="card-sub">5 total applications</div></div></div>
        <div id="applied-full"></div>
      </div>
    </div>

    <!-- SAVED -->
    <div id="sec-saved" style="display:none">
      <div class="card">
        <div class="card-head"><div><div class="card-title">Saved Jobs</div><div class="card-sub">8 jobs saved</div></div></div>
        <div id="saved-full"></div>
      </div>
    </div>

    <!-- RECOMMENDED -->
    <div id="sec-recommended" style="display:none">
      <div class="card">
        <div class="card-head"><div class="card-title">Recommended For You</div><div class="card-sub">Based on your skills</div></div>
        <div id="rec-full"></div>
      </div>
    </div>

    <!-- INBOX (Messages + Notifications) -->
    <div id="sec-inbox" style="display:none">
      <div class="card">
        <div class="card-head"><div><div class="card-title">Inbox</div><div class="card-sub">Messages & Notifications</div></div></div>

        <div class="inbox-item">
          <div class="inbox-icon"><i class="fas fa-building"></i></div>
          <div style="flex:1">
            <div class="inbox-text"><strong>TechCorp Egypt</strong> — Interview Invitation</div>
            <div class="inbox-sub">Hi Ahmed, we'd like to invite you for an interview on May 5th...</div>
            <div class="inbox-time">2 hours ago · Message</div>
          </div>
          <div class="unread-dot"></div>
        </div>

        <div class="inbox-item">
          <div class="inbox-icon"><i class="fas fa-building"></i></div>
          <div>
            <div class="inbox-text"><strong>Vodafone Egypt</strong> — Application Update</div>
            <div class="inbox-sub">Thank you for applying. Your application is under review...</div>
            <div class="inbox-time">1 day ago · Message</div>
          </div>
        </div>

        <div class="inbox-item">
          <div class="inbox-icon"><i class="fas fa-calendar-check"></i></div>
          <div>
            <div class="inbox-text">Interview scheduled with <strong>TechCorp</strong></div>
            <div class="inbox-time">May 5, 2025 · 10:00 AM · Notification</div>
          </div>
          <div class="unread-dot"></div>
        </div>

        <div class="inbox-item">
          <div class="inbox-icon"><i class="fas fa-star"></i></div>
          <div>
            <div class="inbox-text">New job matching your profile: <strong>Flutter Developer</strong></div>
            <div class="inbox-time">3 days ago · Notification</div>
          </div>
        </div>

      </div>
    </div>

  </main>
</div>


      </div>
    </div>
  </div>
</div>

<script src="../js/studentdashoard.js"></script>
</body>
</html>

