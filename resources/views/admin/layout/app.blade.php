<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel' }} - Om Megashree</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --admin-sidebar-w: 260px;
            --admin-header-h: 64px;
            --color-primary: #B3305A;
            --color-secondary: #1E4D63;
            --color-tertiary: #2C6580;
            --color-accent: #F8D5E0;
            --color-bg: #FAF8F9;
            --color-card: #FFFFFF;
            --color-text: #252329;
            --color-muted: #77717A;
            --color-border: #EAE5E8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', system-ui, sans-serif; background: var(--color-bg); color: var(--color-text); min-height: 100vh; }
        h1,h2,h3,h4,h5,h6 { font-family: 'Sora', system-ui, sans-serif; }

        .admin-wrapper { display: flex; min-height: 100vh; }

        /* Sidebar */
        .admin-sidebar {
            width: var(--admin-sidebar-w);
            background: var(--color-card);
            border-right: 1px solid var(--color-border);
            height: 100vh;
            position: fixed;
            left: 0; top: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform .3s ease;
        }
        .admin-sidebar-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--color-border);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .admin-sidebar-header img { height: 36px; }
        .admin-sidebar-header span { font-family: 'Sora'; font-weight: 700; font-size: 16px; color: var(--color-primary); }
        .admin-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .admin-nav-section { margin-bottom: 24px; }
        .admin-nav-section-title { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: var(--color-muted); padding: 0 12px 8px; }
        .admin-nav-link {
            display: flex; align-items: center; gap: 12px;
            padding: 12px; border-radius: 10px;
            color: var(--color-text); text-decoration: none;
            font-size: 14px; font-weight: 500;
            transition: all .2s ease;
        }
        .admin-nav-link:hover, .admin-nav-link.active {
            background: var(--color-primary);
            color: #fff;
        }
        .admin-nav-link svg { width: 20px; height: 20px; flex-shrink: 0; }
        .admin-nav-link .badge {
            margin-left: auto;
            background: var(--color-accent);
            color: var(--color-primary);
            font-size: 11px; font-weight: 600;
            padding: 2px 8px; border-radius: 100px;
        }
        .admin-nav-link.active .badge { background: rgba(255,255,255,.2); color: #fff; }

        .admin-sidebar-footer {
            padding: 16px; border-top: 1px solid var(--color-border);
            font-size: 12px; color: var(--color-muted);
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: var(--admin-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .admin-header {
            height: var(--admin-header-h);
            background: var(--color-card);
            border-bottom: 1px solid var(--color-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .admin-header-left { display: flex; align-items: center; gap: 16px; }
        .admin-header-title { font-family: 'Sora'; font-size: 20px; font-weight: 600; color: var(--color-text); }
        .admin-breadcrumb { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--color-muted); }
        .admin-breadcrumb a { color: var(--color-primary); text-decoration: none; }
        .admin-breadcrumb a:hover { text-decoration: underline; }
        .admin-breadcrumb .sep { color: var(--color-border); }

        .admin-header-right { display: flex; align-items: center; gap: 16px; }
        .admin-user { display: flex; align-items: center; gap: 10px; padding: 8px 12px; border-radius: 10px; background: var(--color-bg); }
        .admin-user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--color-primary), var(--color-tertiary));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 600; font-size: 14px;
        }
        .admin-user-name { font-weight: 500; font-size: 14px; }
        .admin-user-role { font-size: 11px; color: var(--color-muted); text-transform: capitalize; }
        .btn-logout {
            padding: 8px 16px; border-radius: 8px;
            background: transparent; border: 1px solid var(--color-border);
            color: var(--color-text); font-size: 13px; font-weight: 500;
            cursor: pointer; transition: all .2s;
        }
        .btn-logout:hover { background: var(--color-bg); border-color: var(--color-primary); color: var(--color-primary); }

        /* Content Area */
        .admin-content {
            flex: 1;
            padding: 32px;
        }

        /* Page Header */
        .admin-page-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px; flex-wrap: wrap; gap: 16px;
        }
        .admin-page-title { font-family: 'Sora'; font-size: 28px; font-weight: 600; color: var(--color-text); }
        .admin-page-subtitle { font-size: 14px; color: var(--color-muted); margin-top: 4px; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 500;
            border: none; cursor: pointer; transition: all .2s; text-decoration: none;
        }
        .btn-primary { background: var(--color-primary); color: #fff; }
        .btn-primary:hover { background: #9a284d; }
        .btn-secondary { background: var(--color-secondary); color: #fff; }
        .btn-secondary:hover { background: #183d51; }
        .btn-outline { background: transparent; border: 1px solid var(--color-border); color: var(--color-text); }
        .btn-outline:hover { background: var(--color-bg); border-color: var(--color-primary); color: var(--color-primary); }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }

        /* Table */
        .admin-table-wrap { background: var(--color-card); border: 1px solid var(--color-border); border-radius: 12px; overflow: hidden; }
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th, .admin-table td {
            padding: 14px 16px; text-align: left; border-bottom: 1px solid var(--color-border);
            font-size: 14px;
        }
        .admin-table th {
            background: var(--color-bg); font-weight: 600; color: var(--color-text);
            font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table tr:hover td { background: var(--color-bg); }
        .admin-table .actions { display: flex; gap: 8px; }
        .btn-icon {
            width: 36px; height: 36px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid var(--color-border); background: transparent;
            color: var(--color-muted); cursor: pointer; transition: all .2s;
        }
        .btn-icon:hover { background: var(--color-bg); border-color: var(--color-primary); color: var(--color-primary); }
        .btn-icon.delete:hover { background: #fef2f2; border-color: #dc2626; color: #dc2626; }

        .status-badge {
            display: inline-flex; align-items: center; padding: 4px 10px;
            border-radius: 100px; font-size: 12px; font-weight: 600;
        }
        .status-active { background: #dcfce7; color: #166534; }
        .status-inactive { background: #f3f4f6; color: #374151; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-in_progress { background: #dbeafe; color: #1e40af; }
        .status-resolved { background: #dcfce7; color: #166534; }
        .status-closed { background: #f3f4f6; color: #374151; }
        .status-new { background: #fef3c7; color: #92400e; }
        .status-featured { background: #fce7f3; color: #9d174d; }

        /* Forms */
        .admin-form { background: var(--color-card); border: 1px solid var(--color-border); border-radius: 12px; padding: 24px; }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px; color: var(--color-text); }
        .form-label .required { color: var(--color-primary); }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 10px 14px; border: 1px solid var(--color-border);
            border-radius: 8px; font-size: 14px; font-family: inherit;
            background: #fff; color: var(--color-text); transition: all .2s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none; border-color: var(--color-primary); box-shadow: 0 0 0 3px rgba(179,48,90,.1);
        }
        .form-textarea { min-height: 120px; resize: vertical; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; }
        .form-help { font-size: 12px; color: var(--color-muted); margin-top: 6px; }
        .form-checkbox { display: flex; align-items: center; gap: 8px; }
        .form-checkbox input { width: 18px; height: 18px; accent-color: var(--color-primary); }
        .form-actions { display: flex; gap: 12px; padding-top: 16px; border-top: 1px solid var(--color-border); margin-top: 8px; }

        /* Image Preview */
        .image-preview { width: 100%; max-width: 200px; border-radius: 8px; border: 1px solid var(--color-border); object-fit: cover; }

        /* Empty State */
        .empty-state { text-align: center; padding: 60px 20px; color: var(--color-muted); }
        .empty-state svg { width: 64px; height: 64px; margin-bottom: 16px; opacity: 0.5; }
        .empty-state h3 { font-family: 'Sora'; font-size: 18px; color: var(--color-text); margin-bottom: 8px; }

        /* Modal */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,.5);
            display: flex; align-items: center; justify-content: center;
            z-index: 1000; opacity: 0; visibility: hidden; transition: all .2s;
        }
        .modal-overlay.open { opacity: 1; visibility: visible; }
        .modal { background: var(--color-card); border-radius: 16px; padding: 24px; width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto; transform: scale(0.95); transition: transform .2s; }
        .modal-overlay.open .modal { transform: scale(1); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-title { font-family: 'Sora'; font-size: 18px; font-weight: 600; }
        .modal-close { width: 32px; height: 32px; border-radius: 8px; border: 1px solid var(--color-border); background: transparent; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--color-muted); transition: all .2s; }
        .modal-close:hover { background: var(--color-bg); color: var(--color-text); }

        /* Search & Filter */
        .admin-toolbar { display: flex; gap: 16px; margin-bottom: 20px; flex-wrap: wrap; align-items: center; }
        .search-box { position: relative; flex: 1; min-width: 240px; }
        .search-box input { width: 100%; padding: 10px 14px 10px 44px; border: 1px solid var(--color-border); border-radius: 8px; font-size: 14px; }
        .search-box svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: var(--color-muted); }

        /* Responsive */
        @media (max-width: 1024px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .admin-header { padding: 0 20px; }
            .admin-content { padding: 20px; }
        }
        @media (max-width: 768px) {
            .admin-table-wrap { overflow-x: auto; }
            .admin-table { min-width: 700px; }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--color-border); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--color-muted); }

        /* Mobile menu toggle */
        .mobile-menu-toggle { display: none; width: 40px; height: 40px; border-radius: 8px; border: 1px solid var(--color-border); background: transparent; align-items: center; justify-content: center; cursor: pointer; }
        @media (max-width: 1024px) { .mobile-menu-toggle { display: flex; } }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            <img src="/images/logo om.png" alt="Om Megashree" onerror="this.src='/images/logo om.png'">
            <span>Admin Panel</span>
        </div>
        <nav class="admin-nav">
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Content</div>
                <a href="/admin/dashboard" class="admin-nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    Dashboard
                </a>
                <a href="/admin/pages" class="admin-nav-link {{ request()->is('admin/pages*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Pages (About)
                </a>
                <a href="/admin/board-members" class="admin-nav-link {{ request()->is('admin/board-members*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Board Members
                </a>
                <a href="/admin/milestones" class="admin-nav-link {{ request()->is('admin/milestones*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Milestones
                </a>
                <a href="/admin/highlights" class="admin-nav-link {{ request()->is('admin/highlights*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    Highlights (Expertise)
                </a>
            </div>
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Products</div>
                <a href="/admin/categories" class="admin-nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
                    Categories
                </a>
                <a href="/admin/products" class="admin-nav-link {{ request()->is('admin/products*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    Products
                </a>
            </div>
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Departments</div>
                <a href="/admin/departments" class="admin-nav-link {{ request()->is('admin/departments*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Departments
                </a>
            </div>
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Career</div>
                <a href="/admin/jobs" class="admin-nav-link {{ request()->is('admin/jobs*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Jobs
                </a>
                <a href="/admin/applications" class="admin-nav-link {{ request()->is('admin/applications*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    Applications
                </a>
            </div>
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Investment Relationship</div>
                <a href="/admin/posts" class="admin-nav-link {{ request()->is('admin/posts*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    Blog / News / Notices
                </a>
                <a href="/admin/downloads" class="admin-nav-link {{ request()->is('admin/downloads*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Downloads
                </a>
            </div>
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Gallery</div>
                <a href="/admin/gallery-albums" class="admin-nav-link {{ request()->is('admin/gallery-albums*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>
                    Albums
                </a>
            </div>
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Inquiries</div>
                <a href="/admin/inquiries" class="admin-nav-link {{ request()->is('admin/inquiries*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    All Inquiries
                </a>
            </div>
            <div class="admin-nav-section">
                <div class="admin-nav-section-title">Settings</div>
                <a href="/admin/settings" class="admin-nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    Site Settings
                </a>
            </div>
        </nav>
        <div class="admin-sidebar-footer">
            Om Megashree Pharmaceuticals &copy; {{ date('Y') }}
        </div>
    </aside>

    <!-- Overlay for mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:99;"></div>

    <!-- Main -->
    <main class="admin-main">
        <!-- Header -->
        <header class="admin-header">
            <div class="admin-header-left">
                <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <h1 class="admin-header-title">{{ $pageTitle ?? 'Dashboard' }}</h1>
                <nav class="admin-breadcrumb" aria-label="Breadcrumb">
                    <a href="/admin/dashboard">Admin</a>
                    <span class="sep">/</span>
                    <span>{{ $pageTitle ?? 'Dashboard' }}</span>
                </nav>
            </div>
            <div class="admin-header-right">
                @if(auth()->check())
                <div class="admin-user">
                    <div class="admin-user-avatar">{{ strtoupper(auth()->user()->name[0] ?? 'A') }}</div>
                    <div>
                        <div class="admin-user-name">{{ auth()->user()->name }}</div>
                        <div class="admin-user-role">{{ auth()->user()->role }}</div>
                    </div>
                </div>
                <form action="/admin/logout" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
                @else
                <a href="/admin/login" class="btn btn-primary" style="padding:8px 16px;">Sign In</a>
                @endif
            </div>
        </header>

        <!-- Content -->
        <div class="admin-content">
            @yield('content')
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('mobileMenuToggle');

    toggle?.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
    });

    overlay?.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.style.display = 'none';
    });

    // Close sidebar on link click (mobile)
    document.querySelectorAll('.admin-nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 1024) {
                sidebar.classList.remove('open');
                overlay.style.display = 'none';
            }
        });
    });
});
</script>
</body>
</html>