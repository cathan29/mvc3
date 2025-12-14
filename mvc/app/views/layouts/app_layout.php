<?php
// Global Variables for the layout
$userName = 'Administrator'; 
$initial = 'A';
$base_url = '/mvc/public/'; // Base path para sa assets

// Get current view for active menu highlighting
$view = $_GET['view'] ?? 'dashboard';

// Helper function para sa 'active' class sa sidebar
function isActive($v, $current) { 
    return $v === $current ? 'active' : ''; 
}
?>
<!doctype html>
<html lang="en"> <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Academy System</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  
  <style>
    /* --- PROFESSIONAL COLOR PALETTE --- */
    :root {
        --ink: #414C45;       /* Sidebar & Text */
        --primary: #4F6257;   /* Primary Buttons/Accents */
        --mint: #748C82;      /* Hover States */
        --paper: #F3F4E9;     /* Main Background */
        --muted: #5f6e65;     /* Secondary Text */
        --line: #d6dccf;      /* Borders */
        --white: #ffffff;     /* Cards */
    }

    /* Global Typography */
    body { 
        background-color: var(--paper);
        color: var(--ink);
        font-family: 'Inter', sans-serif; /* Clean Font */
        overflow: hidden; 
        height: 100vh;
    }

    /* --- SIDEBAR DESIGN --- */
    #sidebar-wrapper { 
        min-height: 100vh; 
        width: 260px; 
        background-color: var(--ink); /* Dark Green Professional */
        border-right: 1px solid var(--primary); 
        display: flex; 
        flex-direction: column; 
    }
    
    .sidebar-heading { 
        padding: 1.5rem; 
        font-weight: 700; 
        color: var(--paper); 
        border-bottom: 1px solid rgba(255,255,255,0.1); 
        font-size: 1.1rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    
    .list-group-item { 
        background: transparent; 
        color: #d6dccf; /* Light gray text */
        border: none; 
        padding: 14px 24px; 
        text-decoration: none; 
        display: flex;
        align-items: center;
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        border-left: 4px solid transparent;
    }
    
    .list-group-item:hover { 
        background: rgba(255,255,255,0.05); 
        color: var(--white); 
        padding-left: 28px; 
    }
    
    .list-group-item.active { 
        background-color: var(--paper); /* Inverted Active State */
        color: var(--ink); 
        border-left: 4px solid var(--mint);
        font-weight: 600;
    }
    
    .list-group-item i { margin-right: 12px; font-size: 1.1rem; }
    
    /* --- MAIN CONTENT AREA --- */
    #page-content-wrapper { 
        width: 100%; 
        background-color: var(--paper); /* Cream Background */
        display: flex; 
        flex-direction: column; 
        overflow: hidden; 
    }

    /* Top Navbar */
    .top-navbar { 
        background-color: var(--white); 
        border-bottom: 1px solid var(--line); 
        padding: 0 2rem;
        height: 70px;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    
    /* Scrollable Container */
    .scrollable-content { 
        flex-grow: 1; 
        overflow-y: auto; 
        padding: 2rem; /* More breathing room */
        padding-bottom: 80px; 
    }
    
    /* User Profile */
    .user-box { 
        display: flex; align-items: center; gap: 12px; 
    }
    .avatar { 
        width: 40px; height: 40px; 
        background-color: var(--primary); 
        color: var(--white);
        border-radius: 50%; display: grid; place-items: center; 
        font-weight: 600; 
    }

    /* --- OVERRIDES (Para gumanda ang existing Views mo) --- */
    
    /* Gawing Clean White Card ang mga "Glass Cards" */
    .glass-card {
        background: var(--white) !important;
        border: 1px solid var(--line) !important;
        box-shadow: 0 4px 6px rgba(0,0,0,0.03) !important;
        border-radius: 8px !important;
        backdrop-filter: none !important;
        padding: 1.5rem !important;
    }

    /* Ayusin ang Tables para maging Light Theme */
    .table {
        --bs-table-bg: var(--white);
        --bs-table-color: var(--ink);
        --bs-table-border-color: var(--line);
        --bs-table-hover-bg: #f8f9fa;
        color: var(--ink) !important;
        border-color: var(--line) !important;
    }
    .table thead th {
        background-color: var(--paper);
        color: var(--muted);
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        border-bottom: 2px solid var(--line);
        padding: 12px;
    }
    .table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        border-bottom: 1px solid var(--line);
    }
    /* Baguhin ang kulay ng text sa table rows */
    .text-white { color: var(--ink) !important; }
    
    /* Forms & Inputs */
    .form-control, .form-select {
        background-color: var(--white);
        border: 1px solid var(--line);
        color: var(--ink);
        border-radius: 6px;
        padding: 10px;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--mint);
        box-shadow: 0 0 0 3px rgba(116, 140, 130, 0.2);
    }
    label {
        font-weight: 600;
        color: var(--muted);
        font-size: 0.85rem;
        margin-bottom: 5px;
    }

    /* Modals */
    .modal-content {
        background-color: var(--white);
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border-radius: 12px;
    }
    .modal-header { border-bottom: 1px solid var(--line); }
    .modal-footer { border-top: 1px solid var(--line); background-color: #fafbf8; }
    .modal-title { color: var(--ink); font-weight: 700; }
    .btn-close-white { filter: none !important; } /* Make close button dark */

    /* Buttons */
    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
    }
    .btn-primary:hover {
        background-color: var(--ink);
        border-color: var(--ink);
    }
    .shadow-button { box-shadow: none !important; }

  </style>
</head>
<body class="d-flex">

  <div id="sidebar-wrapper">
    <div class="sidebar-heading">
        <i class="bi bi-building-fill me-2"></i> ACADEMY
    </div>
    
    <div class="list-group list-group-flush mt-4">
      
      <a href="dashboard" class="list-group-item <?= isActive('dashboard', $view) ?>">
        <i class="bi bi-grid-fill"></i> Dashboard
      </a>

      <a href="students" class="list-group-item <?= isActive('students', $view) ?>">
        <i class="bi bi-people-fill"></i> Students
      </a>
      
      <a href="courses" class="list-group-item <?= isActive('courses', $view) ?>">
        <i class="bi bi-book-half"></i> Courses
      </a>
      
      <a href="curriculum" class="list-group-item <?= isActive('curriculum', $view) ?>">
        <i class="bi bi-diagram-3-fill"></i> Curriculum
      </a>

      <a href="enrollment" class="list-group-item <?= isActive('enrollment', $view) ?>">
        <i class="bi bi-pencil-square"></i> Enrollment
      </a>

    </div>
    
    <div class="mt-auto p-4">
        <small style="color: #8fa196; font-size: 0.7rem; letter-spacing: 1px;">ADMIN CONSOLE v3.0</small>
    </div>
  </div>

  <div id="page-content-wrapper">
    
    <nav class="top-navbar justify-content-between">
        <div style="font-weight: 700; font-size: 1.2rem; color: var(--ink);">
            <?= htmlspecialchars(strtoupper($view)) ?>
        </div>

        <div class="user-box">
            <div class="text-end me-2" style="line-height: 1.2;">
                <div style="font-size: 0.9rem; font-weight: 700; color: var(--ink);"><?= $userName ?></div>
                <div style="font-size: 0.75rem; color: var(--muted); text-transform: uppercase;">System Admin</div>
            </div>
            <div class="avatar"><?= $initial ?></div>
        </div>
    </nav>

    <div class="container-fluid p-0 scrollable-content">
        <?php 
            if (file_exists($viewPath)) {
                require_once $viewPath;
            } else {
                echo "
                <div class='d-flex flex-column justify-content-center align-items-center h-100' style='color: var(--muted);'>
                    <i class='bi bi-cone-striped display-1 mb-3 opacity-25'></i>
                    <h4>Page Not Found</h4>
                    <p>The requested module '$view' does not exist.</p>
                </div>";
            }
        ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>