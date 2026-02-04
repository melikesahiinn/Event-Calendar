<?php
require_once 'db.php';
requireLogin();

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ChronoSphere | God Mode</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Galaxy Background (matching user dashboard) */
        body {
            background-color: #050510;
            position: relative;
            min-height: 100vh;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            background-image: 
                radial-gradient(1px 1px at 10% 10%, #fff, transparent),
                radial-gradient(1px 1px at 20% 20%, #fff, transparent),
                radial-gradient(1px 1px at 30% 30%, #fff, transparent),
                radial-gradient(2px 2px at 40% 40%, #fff, transparent),
                radial-gradient(1px 1px at 50% 50%, #fff, transparent),
                radial-gradient(2px 2px at 60% 60%, #fff, transparent),
                radial-gradient(1px 1px at 70% 70%, #fff, transparent),
                radial-gradient(2px 2px at 80% 80%, #fff, transparent),
                radial-gradient(1px 1px at 90% 90%, #fff, transparent),
                radial-gradient(1px 1px at 15% 85%, #fff, transparent),
                radial-gradient(2px 2px at 85% 15%, #fff, transparent),
                radial-gradient(1px 1px at 55% 45%, #fff, transparent);
            background-size: 500px 500px;
            animation: starsMove 100s linear infinite;
            opacity: 0.6;
        }

        body::after {
            content: "";
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            pointer-events: none;
            z-index: -2;
            background: 
                radial-gradient(circle at 50% 50%, rgba(76, 29, 149, 0.15), transparent 50%),
                radial-gradient(circle at 10% 10%, rgba(56, 189, 248, 0.1), transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(236, 72, 153, 0.1), transparent 40%),
                linear-gradient(180deg, #050510 0%, #0a0a1a 100%);
            animation: galaxyRotate 120s linear infinite;
        }

        @keyframes starsMove {
            0% { transform: translateY(0); }
            100% { transform: translateY(-500px); }
        }

        @keyframes galaxyRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .admin-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: rgba(5, 5, 16, 0.95);
            border-right: 1px solid var(--border-glow);
            display: flex;
            flex-direction: column;
            padding: 1.5rem;
        }
        .nav-item {
            padding: 1rem;
            color: var(--text-muted);
            font-family: var(--font-heading);
            cursor: pointer;
            border-left: 2px solid transparent;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }
        .nav-item:hover, .nav-item.active {
            color: var(--neon-purple);
            background: rgba(188, 19, 254, 0.05);
            border-left-color: var(--neon-purple);
            box-shadow: 0 0 15px rgba(188, 19, 254, 0.1);
        }
        
        .main-content {
            padding: 2rem;
            overflow-y: auto;
            position: relative;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .kpi-card {
            background: var(--bg-panel);
            border: 1px solid var(--border-glow);
            padding: 1.5rem;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 243, 255, 0.1), transparent);
            transition: left 0.5s;
        }
        .kpi-card:hover::before {
            left: 100%;
        }
        .kpi-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 243, 255, 0.3);
            border-color: var(--neon-blue);
        }
        .kpi-value {
            animation: countUp 0.5s ease-out;
        }
        @keyframes countUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .table-container {
            background: rgba(0,0,0,0.2);
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.05);
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            padding: 1rem;
            background: rgba(255,255,255,0.03);
            color: var(--text-muted);
            font-family: var(--font-heading);
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        td {
            padding: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.02);
            color: #eee;
        }
        tr:hover td {
            background: rgba(255,255,255,0.02);
        }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: bold;
        }
        .badge.active { background: rgba(10, 255, 10, 0.15); color: var(--neon-green); border: 1px solid var(--neon-green); }
        .badge.inactive { background: rgba(255, 0, 60, 0.15); color: var(--neon-red); border: 1px solid var(--neon-red); }
        .badge.admin { background: rgba(188, 19, 254, 0.15); color: var(--neon-purple); border: 1px solid var(--neon-purple); }
        .badge.user { background: rgba(0, 243, 255, 0.15); color: var(--neon-blue); border: 1px solid var(--neon-blue); }

        .action-btn {
            background: none;
            border: 1px solid var(--text-muted);
            color: var(--text-muted);
            padding: 4px 8px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-right: 4px;
            transition: all 0.2s;
        }
        .action-btn:hover { border-color: #fff; color: #fff; }
        .action-btn.edit:hover { border-color: var(--neon-blue); color: var(--neon-blue); }
        .action-btn.delete:hover { border-color: var(--neon-red); color: var(--neon-red); }
        
        /* Toast Notifications */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .toast {
            background: rgba(5, 5, 16, 0.95);
            border: 1px solid var(--border-glow);
            border-radius: 8px;
            padding: 1rem 1.5rem;
            min-width: 300px;
            backdrop-filter: blur(10px);
            animation: slideIn 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        .toast.success { border-left: 3px solid var(--neon-green); }
        .toast.error { border-left: 3px solid var(--neon-red); }
        .toast.info { border-left: 3px solid var(--neon-blue); }
        @keyframes slideIn {
            from { transform: translateX(400px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(400px); opacity: 0; }
        }

        /* Loading State */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-top: 3px solid var(--neon-blue);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Enhanced Table */
        tr {
            transition: all 0.2s;
        }
        tr:hover td {
            background: rgba(0, 243, 255, 0.05);
            transform: scale(1.01);
        }

        /* Confirmation Modal */
        .confirm-modal {
            max-width: 450px;
        }
        .confirm-modal .modal-content {
            text-align: center;
        }

        /* Modal Transitions handled in style.css */
        
        /* Modal Hierarchy (Z-Index) */
        #userModal, #typeModal, #userEventsListModal { z-index: 1000; }
        #adminEventModal { z-index: 1100; } /* Editor on top of lists */
        #confirmModal { z-index: 1200; }    /* Confirmations on very top */
        #loadingOverlay { z-index: 1300; }

        /* Emoji Picker Styling */
        #adminEmojiPicker {
            scrollbar-width: thin;
            scrollbar-color: var(--neon-blue) rgba(0, 0, 0, 0.3);
        }
        #adminEmojiPicker::-webkit-scrollbar {
            width: 6px;
        }
        #adminEmojiPicker::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 3px;
        }
        #adminEmojiPicker::-webkit-scrollbar-thumb {
            background: var(--neon-blue);
            border-radius: 3px;
        }
    </style>
</head>
<body>

<div class="admin-layout">
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <div style="margin-bottom: 2rem;">
            <h1 class="neon-text-blue" style="font-family: var(--font-heading); font-size: 1.4rem;">CHRONOSPHERE</h1>
            <div style="font-size: 0.8rem; color: var(--neon-purple); letter-spacing: 2px;">GOD MODE</div>
        </div>

        <div class="nav-item active" data-tab="dashboard">Dashboard</div>
        <div class="nav-item" data-tab="users">Users</div>
        <div class="nav-item" data-tab="events">Global Events</div>
        <div class="nav-item" data-tab="types">Event Types</div>

        <div style="margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
            <div style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">
                Logged in as: <strong style="color: #fff;"><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            </div>
            <form action="auth_action.php" method="POST">
                <input type="hidden" name="action" value="logout">
                <button class="btn-neon danger" style="width: 100%; font-size: 0.8rem; padding: 0.5rem;">Terminate Session</button>
            </form>
        </div>
    </aside>

    <!-- Content -->
    <main class="main-content">
        
        <!-- DASHBOARD TAB -->
        <section id="tab-dashboard" class="tab-section">
            <h2 class="neon-text-blue" style="font-family: var(--font-heading); margin-bottom: 1.5rem;">System Overview</h2>
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div style="color: var(--text-muted); font-size: 0.8rem;">TOTAL USERS</div>
                    <div class="kpi-value" style="font-size: 2.5rem; color: #fff;" id="kpi-users">-</div>
                </div>
                <div class="kpi-card">
                    <div style="color: var(--text-muted); font-size: 0.8rem;">ACTIVE USERS</div>
                    <div class="kpi-value" style="font-size: 2.5rem; color: var(--neon-green);" id="kpi-active">-</div>
                </div>
                <div class="kpi-card">
                    <div style="color: var(--text-muted); font-size: 0.8rem;">TOTAL EVENTS</div>
                    <div class="kpi-value" style="font-size: 2.5rem; color: var(--neon-purple);" id="kpi-events">-</div>
                </div>
                <div class="kpi-card">
                    <div style="color: var(--text-muted); font-size: 0.8rem;">EVENTS TODAY</div>
                    <div class="kpi-value" style="font-size: 2.5rem; color: var(--neon-blue);" id="kpi-today">-</div>
                </div>
            </div>
        </section>

        <!-- USERS TAB -->
        <section id="tab-users" class="tab-section" style="display: none;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 class="neon-text-blue" style="font-family: var(--font-heading);">User Management</h2>
                <div style="display: flex; gap: 1rem;">
                    <input type="text" id="userSearch" placeholder="Search Users..." style="width: 200px; padding: 0.5rem; background: rgba(0,0,0,0.3);">
                    <button class="btn-neon" onclick="openUserModal()">+ Add User</button>
                </div>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody"></tbody>
                </table>
            </div>
        </section>

        <!-- GLOBAL EVENTS TAB -->
        <section id="tab-events" class="tab-section" style="display: none;">
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; gap: 1rem;">
                <h2 class="neon-text-blue" style="font-family: var(--font-heading);">System Events (Official)</h2>
                <div style="display: flex; gap: 1rem; align-items: center;">
                     <select id="filterType" style="width: 150px; padding: 0.5rem;"><option value="">All Types</option></select>
                    <input type="date" id="filterDate" style="width: 140px; padding: 0.5rem;">
                </div>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>User</th>
                            <th>Type</th>
                            <th>Date / Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="globalEventsTableBody"></tbody>
                </table>
            </div>
        </section>

        <!-- EVENT TYPES TAB -->
        <section id="tab-types" class="tab-section" style="display: none;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 class="neon-text-blue" style="font-family: var(--font-heading);">Event Types</h2>
                <button class="btn-neon" onclick="openTypeModal()">+ Add Type</button>
            </div>
             <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Color Tag</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="typesTableBody"></tbody>
                </table>
            </div>
        </section>

    </main>
</div>

<!-- MODALS -->

<!-- User Modal -->
<div id="userModal" class="modal-overlay">
    <div class="modal-content glass-panel" style="max-width: 550px; padding: 1.5rem;">
        <h2 id="userModalTitle" class="neon-text-blue" style="margin-bottom: 1.2rem; font-family: var(--font-heading); font-size: 1.5rem;">Manage Entity</h2>
        <form onsubmit="handleUserSubmit(event)">
            <input type="hidden" id="userId">
            
            <div style="margin-bottom: 1rem;">
                <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem; letter-spacing: 1px;">USERNAME</label>
                <input type="text" id="username" required placeholder="Enter username..." style="width: 100%; padding: 0.6rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff; border-radius: 6px;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="color: var(--neon-purple); font-size: 0.7rem; display: block; margin-bottom: 0.2rem; letter-spacing: 1px;">ROLE</label>
                    <select id="role" style="width: 100%; padding: 0.6rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff; border-radius: 6px;">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label style="color: var(--neon-green); font-size: 0.7rem; display: block; margin-bottom: 0.2rem; letter-spacing: 1px;">STATUS</label>
                    <select id="status" style="width: 100%; padding: 0.6rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff; border-radius: 6px;">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div style="border-top: 1px dashed rgba(255,255,255,0.1); margin-top: 1.2rem; padding-top: 1rem;">
                <label style="color: var(--neon-red); font-size: 0.7rem; display: block; margin-bottom: 0.5rem; letter-spacing: 1px;">SECURITY (Leave blank to keep current)</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <input type="password" id="password" placeholder="New Password" style="width: 100%; padding: 0.6rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff; border-radius: 6px;">
                    <input type="password" id="confirmPassword" placeholder="Confirm Password" style="width: 100%; padding: 0.6rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff; border-radius: 6px;">
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" class="btn-neon" onclick="closeModal('userModal')" style="border-color: #555; color: #aaa; padding: 0.6rem 1.2rem;">CANCEL</button>
                <button type="submit" class="btn-neon secondary" style="padding: 0.6rem 1.2rem;">SAVE CHANGES</button>
            </div>
        </form>
    </div>
</div>

<!-- Type Modal -->
<div id="typeModal" class="modal-overlay">
    <div class="modal-content glass-panel" style="max-width: 450px; padding: 1.5rem;">
        <h2 id="typeModalTitle" class="neon-text-blue" style="margin-bottom: 1.2rem; font-family: var(--font-heading); font-size: 1.5rem;">Manage Event Type</h2>
        <form onsubmit="handleTypeSubmit(event)">
            <input type="hidden" id="typeId">
            <div style="margin-bottom: 1rem;">
                <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem; letter-spacing: 1px;">TYPE NAME</label>
                <input type="text" id="typeName" required placeholder="e.g. Workshop, Concert..." style="width: 100%; padding: 0.6rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff; border-radius: 6px;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="color: var(--neon-purple); font-size: 0.7rem; display: block; margin-bottom: 0.2rem; letter-spacing: 1px;">BRAND COLOR (HEX)</label>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <input type="color" id="typeColor" style="width: 60px; height: 42px; padding: 4px; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); border-radius: 6px; cursor: pointer;">
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Choose a neon color that represents this category.</div>
                </div>
            </div>
            <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" class="btn-neon" onclick="closeModal('typeModal')" style="border-color: #555; color: #aaa; padding: 0.6rem 1.2rem;">CANCEL</button>
                <button type="submit" class="btn-neon secondary" style="padding: 0.6rem 1.2rem;">SAVE TYPE</button>
            </div>
        </form>
    </div>
</div>

<!-- Event Modal (Admin Version - Full Featured) -->
<div id="adminEventModal" class="modal-overlay">
    <div class="modal-content glass-panel" style="max-width: 900px; max-height: 95vh; overflow-y: auto; padding: 1.5rem;">
        <h2 id="eventModalTitle" class="neon-text-blue" style="margin-bottom: 1.2rem; font-size: 1.5rem;">Manage Event</h2>
        <form onsubmit="handleEventSubmit(event)">
            <input type="hidden" id="eventId">
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 0.8rem;">
                <!-- Target User -->
                <div>
                    <label style="color: var(--neon-purple); font-size: 0.7rem; display: block; margin-bottom: 0.2rem; letter-spacing: 1px;">TARGET USER</label>
                    <select id="eventTargetUser" required style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;"></select>
                </div>
                <!-- Emoji Section -->
                <div style="position: relative;">
                    <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">EMOJI</label>
                    <button type="button" class="btn-neon" style="width: 100%; text-align: center; padding: 4px; font-size: 1.2rem; min-height: 38px;" id="adminEmojiBtn" onclick="toggleAdminEmojiPicker()">📅</button>
                    <input type="hidden" id="eventEmoji" value="📅">
                    <div id="adminEmojiPicker" style="display: none; position: absolute; top: calc(100% + 5px); right: 0; width: 300px; z-index: 1000; background: rgba(10, 10, 20, 0.98); border: 1px solid var(--neon-blue); border-radius: 8px; padding: 0.8rem; box-shadow: 0 10px 30px rgba(0,0,0,0.8); backdrop-filter: blur(15px); overflow-y: auto; max-height: 250px;">
                        <div style="display: grid; grid-template-columns: repeat(8, 1fr); gap: 5px; justify-items: center;"></div>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 0.8rem;">
                <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">EVENT TITLE</label>
                <input type="text" id="eventTitle" required placeholder="Event Name" style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;">
            </div>

            <!-- Row 2: Type, Date, Mode -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 0.8rem;">
                <div>
                    <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">TYPE</label>
                    <select id="eventType" required style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;"></select>
                </div>
                <div>
                    <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">DATE</label>
                    <input type="date" id="eventDate" required style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;">
                </div>
                <div>
                    <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">MODE</label>
                    <select id="eventMode" style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;">
                        <option value="in-person">In-Person</option>
                        <option value="online">Online</option>
                        <option value="hybrid">Hybrid</option>
                    </select>
                </div>
            </div>

            <!-- Row 3: Start Time, End Time, Capacity -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 0.8rem;">
                <div>
                    <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">START TIME</label>
                    <input type="time" id="eventStart" required style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;">
                </div>
                <div>
                    <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">END TIME</label>
                    <input type="time" id="eventEnd" style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;">
                </div>
                <div>
                    <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">CAPACITY</label>
                    <input type="number" id="eventCapacity" placeholder="Unlimited" style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;">
                </div>
            </div>

            <!-- Row 4: Instructor, Venue -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0.8rem;">
                <div>
                    <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">INSTRUCTOR / HOST</label>
                    <input type="text" id="eventInstructor" placeholder="Optional" style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;">
                </div>
                <div>
                    <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">VENUE NAME</label>
                    <input type="text" id="eventVenue" placeholder="Location name" style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;">
                </div>
            </div>

            <!-- Full Width: Address -->
            <div style="margin-bottom: 0.8rem;">
                <label style="color: var(--neon-blue); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">FULL ADDRESS</label>
                <input type="text" id="eventAddress" placeholder="Street, City, Country" style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff;">
            </div>

            <!-- Full Width: Description -->
            <div style="margin-bottom: 0.8rem;">
                <label style="color: var(--text-muted); font-size: 0.7rem; display: block; margin-bottom: 0.2rem;">DESCRIPTION</label>
                <textarea id="eventDescription" rows="2" placeholder="Tell more about this..." style="width: 100%; padding: 0.5rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #fff; resize: vertical; font-family: inherit; font-size: 0.85rem;"></textarea>
            </div>

            <!-- Media Section (Consolidated) -->
            <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 0.8rem; margin-bottom: 1rem;">
                <div style="color: var(--neon-purple); font-size: 0.75rem; margin-bottom: 0.6rem; display: flex; align-items: center; gap: 0.4rem;">
                    <span>📷</span> MEDIA & LINKS (Optional)
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.65rem; display: block; margin-bottom: 0.1rem;">IMAGE URL</label>
                        <input type="url" id="eventImageUrl" placeholder="https://..." style="width: 100%; padding: 0.4rem; font-size: 0.75rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #ccc;">
                    </div>
                    <div>
                        <label style="color: var(--text-muted); font-size: 0.65rem; display: block; margin-bottom: 0.1rem;">VIDEO URL (MP4)</label>
                        <input type="url" id="eventVideoUrl" placeholder="assets/..." style="width: 100%; padding: 0.4rem; font-size: 0.75rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); color: #ccc;">
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 1rem; text-align: right; display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" class="btn-neon" onclick="closeModal('adminEventModal')" style="border-color: #444; color: #888; padding: 0.5rem 1.2rem; font-size: 0.85rem;">Cancel</button>
                <button type="submit" class="btn-neon secondary" style="padding: 0.5rem 1.5rem; font-size: 0.85rem;">Commit Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- Toast Notification Container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay" style="display: none;">
    <div class="spinner"></div>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" class="modal-overlay">
    <div class="modal-content glass-panel confirm-modal">
        <div style="font-size: 3rem; margin-bottom: 1rem;">⚠️</div>
        <h2 class="neon-text-blue" style="margin-bottom: 1rem;" id="confirmTitle">Confirm Action</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem;" id="confirmMessage">Are you sure?</p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <button class="btn-neon" onclick="closeModal('confirmModal')" style="border-color: #555; color: #aaa;">Cancel</button>
            <button class="btn-neon danger" id="confirmButton">Confirm</button>
        </div>
    </div>
</div>

<!-- User Events List Modal -->
<div id="userEventsListModal" class="modal-overlay">
    <div class="modal-content glass-panel" style="max-width: 900px; max-height: 85vh; overflow-y: auto; padding: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1rem;">
            <div>
                <h2 id="userEventsTitle" class="neon-text-purple" style="font-size: 1.4rem; margin: 0;">User Events Management</h2>
                <p style="color: var(--text-muted); font-size: 0.8rem; margin: 5px 0 0 0;">Manage scheduling and presence for this specific user.</p>
            </div>
            <button type="button" class="btn-neon" onclick="closeModal('userEventsListModal')" style="border-color: #444; color: #888; padding: 6px 15px; font-size: 0.8rem;">Close</button>
        </div>
        
        <div class="table-container" style="background: rgba(0,0,0,0.2); border-radius: 8px;">
            <table>
                <thead style="background: rgba(188, 19, 254, 0.05);">
                    <tr>
                        <th style="padding: 12px;">Event Name</th>
                        <th style="padding: 12px;">Category</th>
                        <th style="padding: 12px;">Schedule</th>
                        <th style="padding: 12px; text-align: right;">Management</th>
                    </tr>
                </thead>
                <tbody id="userEventsTableBody">
                    <!-- Events will be populated here -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Context storage for dynamic reloads
    window.adminContext = {
        currentViewingUserId: null
    };
</script>


<script src="js/emojis.js"></script>
<script src="js/admin_ui.js?v=<?php echo time(); ?>"></script>
</body>
</html>
