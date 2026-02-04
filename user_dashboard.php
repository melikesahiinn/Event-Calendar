<?php
require_once 'db.php';
requireLogin();

// User check
if ($_SESSION['role'] !== 'user') {
    // Admin might visit
}

$username = $_SESSION['username'];
$userId = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">
    <title>ChronoSphere | My Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #050510;
            color: #fff;
            font-family: var(--font-body);
            overflow-x: hidden;
            position: relative;
            min-height: 100vh;
        }

        /* Galaxy Background Animation Layers */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            /* Layer 1: Stars (Small white dots) */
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
            /* Layer 2: Nebula Clouds (Deep Purple/Blue/Pink) */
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

        /* Navigation */
        .dashboard-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 243, 255, 0.2);
            position: relative; /* Ensure z-index works */
            z-index: 3000; /* Higher than everything else */
        }

        .nav-brand {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            color: var(--neon-blue);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        /* Dashboard Header */
        .dashboard-header {
            max-width: 1750px; /* Increased width */
            margin: 0 auto;
            padding: 2rem 2rem 1.5rem 1.5rem; /* Reduced left padding to align with grid */
        }

        /* Emoji Picker Scrollbar */
        #emojiPickerContainer::-webkit-scrollbar {
            width: 6px;
        }
        #emojiPickerContainer::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 3px;
        }
        #emojiPickerContainer::-webkit-scrollbar-thumb {
            background: var(--neon-blue);
            border-radius: 3px;
        }
        #emojiPickerContainer {
            scrollbar-width: thin;
            scrollbar-color: var(--neon-blue) rgba(0, 0, 0, 0.3);
        }

        .dashboard-title {
            font-family: var(--font-heading);
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            margin-bottom: 0.3rem;
            color: var(--neon-blue);
        }

        .dashboard-subtitle {
            color: var(--text-muted);
            font-size: 1rem;
        }

        /* Two-Column Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 35% 65%; /* Expanded left column from 32% */
            gap: 1.5rem;
            max-width: 1750px; /* Increased width */
            margin: 0 auto;
            padding: 0 2rem 2rem 0; /* Remove left padding to expand left panel */
            height: calc(100vh - 280px);
        }

        /* LEFT COLUMN - Recommended Events */
        .recommended-section {
            background: rgba(20, 20, 30, 0.6);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 243, 255, 0.3);
            border-radius: 20px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .section-header {
            margin-bottom: 1.5rem;
        }

        .section-header h3 {
            font-family: var(--font-heading);
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--text-main);
        }

        /* Search & Filters */
        .search-bar {
            margin-bottom: 1rem;
        }

        .search-bar input {
            width: 100%;
            padding: 0.8rem;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--border-glow);
            border-radius: 8px;
            color: #fff;
            font-size: 0.9rem;
        }

        .filters {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .filter-btn {
            padding: 0.5rem 1rem;
            background: rgba(0, 243, 255, 0.1);
            border: 1px solid rgba(0, 243, 255, 0.3);
            border-radius: 20px;
            color: var(--neon-blue);
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: rgba(0, 243, 255, 0.2);
            border-color: var(--neon-blue);
        }

        /* Events List */
        .events-list {
            overflow-y: auto;
            overflow-x: hidden; /* Prevent horizontal scroll on hover scale */
            flex: 1;
            padding: 0.5rem 1.5rem 0.5rem 0.5rem; /* More space on right for scrollbar */
        }

        .events-list::-webkit-scrollbar {
            width: 6px;
        }

        .events-list::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
        }

        .events-list::-webkit-scrollbar-thumb {
            background: var(--neon-blue);
            border-radius: 10px;
        }

        /* Draggable Event Card - Enhanced Horizontal Layout */
        .event-card-draggable {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            margin-bottom: 1.5rem;
            cursor: grab;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            display: flex;
            height: 140px;
        }

        .event-card-draggable:hover {
            background: rgba(255,255,255,0.08);
            border-color: var(--neon-blue);
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4), 0 0 30px rgba(0, 243, 255, 0.2);
        }

        .event-card-draggable.dragging {
            opacity: 0.6;
            cursor: grabbing;
            transform: scale(0.95);
        }

        .event-card-draggable.added {
            opacity: 0.5;
            pointer-events: none;
            background: rgba(255,255,255,0.02);
            border-color: rgba(10, 255, 10, 0.3);
        }

        /* Event Image Section */
        .event-card-image {
            width: 140px;
            height: 100%;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }

        .event-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .event-image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.6) 100%);
        }

        .drag-handle {
            position: absolute;
            left: 8px;
            top: 8px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 1.2rem;
            z-index: 2;
            background: rgba(0, 0, 0, 0.5);
            padding: 4px 8px;
            border-radius: 6px;
            backdrop-filter: blur(5px);
        }

        /* Event Content Section */
        /* Event Content Section */
        .event-card-content {
            flex: 1;
            padding: 1rem 1.2rem;
            display: flex;
            flex-direction: column;
            /* justify-content: space-between; Removed for absolute footer */
            position: relative;
        }

        .event-card-title {
            font-family: var(--font-heading);
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: var(--text-main);
            font-weight: 600;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-card-meta {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 0.8rem;
        }

        .event-card-meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .event-card-meta-item svg {
            width: 14px;
            height: 14px;
            color: var(--neon-blue);
        }

        .event-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: absolute;
            bottom: 1rem;
            left: 1.2rem;
            right: 1.2rem;
        }

        .event-category-tag {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .event-category-tag.Concert { background: rgba(188, 19, 254, 0.2); color: var(--neon-purple); border: 1px solid rgba(188, 19, 254, 0.4); }
        .event-category-tag.Workshop { background: rgba(0, 243, 255, 0.2); color: var(--neon-blue); border: 1px solid rgba(0, 243, 255, 0.4); }
        .event-category-tag.Film { background: rgba(10, 255, 10, 0.2); color: var(--neon-green); border: 1px solid rgba(10, 255, 10, 0.4); }
        .event-category-tag.Exhibition { background: rgba(255, 0, 60, 0.2); color: var(--neon-red); border: 1px solid rgba(255, 0, 60, 0.4); }
        .event-category-tag.Custom { background: rgba(255, 170, 0, 0.2); color: #ffaa00; border: 1px solid rgba(255, 170, 0, 0.4); }

        .event-status {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-left: auto;
        }

        .event-status.added {
            color: var(--neon-green);
        }

        .event-status svg {
            width: 14px;
            height: 14px;
        }

        /* RIGHT COLUMN - Personal Calendar */
        .calendar-section {
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 243, 255, 0.2);
            border-radius: 20px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            height: 100%;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .calendar-title {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            color: var(--text-main);
        }

        .calendar-nav {
            display: flex;
            gap: 0.5rem;
        }

        .calendar-nav button {
            padding: 0.5rem 1rem;
            background: transparent;
            border: 1px solid var(--neon-blue);
            color: var(--neon-blue);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .calendar-nav button:hover {
            background: var(--neon-blue);
            color: #000;
        }

        /* Weekly Calendar Grid */
        .weekly-calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1rem;
            flex: 1;
            overflow-y: auto;
            align-content: start;
        }

        .calendar-day {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 1.2rem;
            min-height: 280px;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        .calendar-day.drag-over {
            background: rgba(0, 243, 255, 0.08);
            border-color: var(--neon-blue);
            transform: scale(1.02);
        }

        .calendar-day.today {
            border-color: var(--neon-blue);
            background: rgba(0, 243, 255, 0.05);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.2);
        }

        .day-header {
            font-size: 0.7rem;
            color: var(--neon-blue);
            margin-bottom: 0.3rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .day-number {
            font-size: 1.3rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 1rem;
        }

        .calendar-day.today .day-number {
            color: var(--neon-green);
        }

        .day-events {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            flex: 1;
            overflow-y: auto; /* Enable vertical scrolling */
            max-height: 500px; /* Increased to fit ~4 events before scrolling */
            padding-right: 4px; /* Space for scrollbar */
        }

        /* Day Events Scrollbar styling */
        .day-events::-webkit-scrollbar {
            width: 4px;
        }
        .day-events::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 2px;
        }
        .day-events::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
        }
        .day-events::-webkit-scrollbar-thumb:hover {
            background: var(--neon-blue);
        }

        /* Enhanced Scheduled Event Cards - Compact */
        .scheduled-event {
            background: rgba(255, 255, 255, 0.08);
            border-left: 3px solid; /* Slightly thinner border */
            border-radius: 8px;
            padding: 0.6rem 0.6rem 0.6rem 0.8rem; /* Reduced padding */
            padding-right: 2rem; /* Keep space for remove button */
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 0.2rem; /* Reduced gap */
            flex-shrink: 0; /* Prevent squashing */
        }

        .scheduled-event:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(4px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
        }

        .event-time {
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0.4rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .event-title {
            font-size: 0.85rem;
            color: #fff;
            margin-bottom: 0.4rem;
            font-weight: 500;
            line-height: 1.3;
            word-wrap: break-word; /* Allow wrapping */
        }

        .event-category {
            font-size: 0.65rem;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            display: inline-block;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* Remove Button */
        .event-remove-btn {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            z-index: 10;
            background: rgba(255, 0, 60, 0.3);
            border: 1px solid rgba(255, 0, 60, 0.5);
            color: var(--neon-red);
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.1rem;
            line-height: 1;
            opacity: 0;
            transition: all 0.2s;
            font-weight: bold;
            padding: 0;
            margin: 0;
        }

        .scheduled-event:hover .event-remove-btn {
            opacity: 1;
        }

        .event-remove-btn:hover {
            background: rgba(255, 0, 60, 0.6);
            border-color: var(--neon-red);
            transform: scale(1.2);
        }

        /* Add Event Placeholder */
        .add-event-placeholder {
            border: 2px dashed rgba(0, 243, 255, 0.3);
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            color: rgba(0, 243, 255, 0.6);
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: auto;
            background: rgba(0, 243, 255, 0.02);
        }

        .add-event-placeholder:hover {
            border-color: var(--neon-blue);
            background: rgba(0, 243, 255, 0.08);
            color: var(--neon-blue);
            transform: scale(1.02);
        }

        .add-event-placeholder.drag-over {
            border-color: var(--neon-green);
            background: rgba(10, 255, 10, 0.1);
            color: var(--neon-green);
        }

        /* Category color indicators */
        .scheduled-event.Concert { border-left-color: #00f3ff; }
        .scheduled-event.Workshop { border-left-color: #0aff0a; }
        .scheduled-event.Film { border-left-color: #bc13fe; }
        .scheduled-event.Exhibition { border-left-color: #ff003c; }
        .scheduled-event.Custom { border-left-color: #ffaa00; }

        .day-header {
            text-align: center;
            font-family: var(--font-heading);
            color: var(--neon-blue);
            font-size: 0.9rem;
            padding: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .calendar-cell {
            min-height: 120px;
            background: rgba(255,255,255,0.02);
            border: 2px dashed rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 0.5rem;
            transition: all 0.3s;
            position: relative;
        }

        .calendar-cell.drag-over {
            border-color: var(--neon-blue);
            background: rgba(0, 243, 255, 0.1);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.3);
        }

        .calendar-cell.today {
            background: rgba(0, 243, 255, 0.05);
            border-color: var(--neon-blue);
            border-style: solid;
        }

        .day-number {
            font-size: 0.9rem;
            font-weight: bold;
            color: rgba(255,255,255,0.5);
            margin-bottom: 0.5rem;
        }

        .today .day-number {
            color: var(--neon-blue);
        }

        /* Scheduled Event in Calendar */
        .scheduled-event {
            background: rgba(188, 19, 254, 0.3);
            border-left: 3px solid var(--neon-purple);
            border-radius: 6px;
            padding: 0.4rem;
            margin-bottom: 0.4rem;
            font-size: 0.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .scheduled-event:hover {
            background: rgba(188, 19, 254, 0.5);
            transform: scale(1.02);
        }

        .scheduled-event.type-Concert { border-color: var(--neon-purple); background: rgba(188, 19, 254, 0.2); }
        .scheduled-event.type-Workshop { border-color: var(--neon-blue); background: rgba(0, 243, 255, 0.2); }
        .scheduled-event.type-Film { border-color: var(--neon-green); background: rgba(10, 255, 10, 0.2); }
        .scheduled-event.type-Exhibition { border-color: var(--neon-red); background: rgba(255, 0, 60, 0.2); }

        .remove-btn {
            background: rgba(255, 0, 60, 0.3);
            border: none;
            color: var(--neon-red);
            width: 18px;
            height: 18px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .remove-btn:hover {
            background: var(--neon-red);
            color: #fff;
        }

        .empty-calendar {
            text-align: center;
            padding: 2rem;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .recommended-section {
                max-height: 400px;
            }
        }

        /* Modal Overlay */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: rgba(20, 20, 30, 0.95);
            border: 1px solid var(--neon-blue);
            border-radius: 20px;
            padding: 1.5rem;
            max-width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .modal-content::-webkit-scrollbar {
            width: 8px;
        }

        .modal-content::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .modal-content::-webkit-scrollbar-thumb {
            background: var(--neon-blue);
            border-radius: 10px;
        }

        .modal-content::-webkit-scrollbar-thumb:hover {
            background: var(--neon-purple);
        }

        /* Calendar Controls */
        .calendar-controls {
            position: relative;
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .mini-calendar {
            position: absolute;
            top: 45px;
            left: 0;
            z-index: 100;
            background: rgba(20, 20, 30, 0.98);
            border: 1px solid rgba(0, 243, 255, 0.3);
            border-radius: 12px;
            padding: 1rem;
            width: 100%;
            max-width: 320px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        }

        .mini-calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }

        .mini-calendar-month {
            color: var(--neon-blue);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .mini-calendar-nav {
            display: flex;
            gap: 0.3rem;
        }

        .mini-calendar-nav button {
            background: transparent;
            border: 1px solid rgba(0, 243, 255, 0.3);
            color: var(--neon-blue);
            width: 24px;
            height: 24px;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            font-size: 1.2rem;
            padding: 0;
        }

        .mini-calendar-nav button:hover {
            background: rgba(0, 243, 255, 0.1);
            border-color: var(--neon-blue);
        }

        .mini-calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }

        .mini-calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .mini-calendar-day.header {
            color: var(--neon-blue);
            font-weight: 600;
            cursor: default;
            font-size: 0.7rem;
        }

        .mini-calendar-day.other-month {
            opacity: 0.3;
        }

        .mini-calendar-day.today {
            background: rgba(0, 243, 255, 0.2);
            color: var(--neon-blue);
            font-weight: 600;
        }

        .mini-calendar-day.selected {
            background: var(--neon-blue);
            color: #000;
            font-weight: 600;
        }

        .mini-calendar-day:not(.header):not(.other-month):hover {
            background: rgba(0, 243, 255, 0.1);
            color: #fff;
        }

        .week-navigation {
            display: flex;
            gap: 0.5rem;
            flex: 1;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .week-nav-btn {
            background: rgba(0, 243, 255, 0.1);
            border: 1px solid rgba(0, 243, 255, 0.3);
            color: var(--neon-blue);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .week-nav-btn:hover {
            background: rgba(0, 243, 255, 0.2);
            border-color: var(--neon-blue);
            transform: translateY(-1px);
        }

        .week-nav-btn.today {
            background: rgba(10, 255, 10, 0.1);
            border-color: rgba(10, 255, 10, 0.3);
            color: var(--neon-green);
        }

        .week-nav-btn.today:hover {
            background: rgba(10, 255, 10, 0.2);
            border-color: var(--neon-green);
        }
        /* --- SOCIAL FEATURES --- */
        .social-btn {
            position: relative;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 243, 255, 0.2);
            color: var(--neon-blue);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .social-btn:hover {
            background: rgba(0, 243, 255, 0.1);
            border-color: var(--neon-blue);
            box-shadow: 0 0 10px rgba(0, 243, 255, 0.3);
        }
        .social-btn .badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background: var(--neon-red);
            color: white;
            font-size: 0.6rem;
            padding: 2px 5px;
            border-radius: 10px;
            font-weight: bold;
            display: none; /* Show when count > 0 */
        }

        #inviteInbox {
            position: absolute;
            top: 70px;
            right: 2rem;
            width: 320px;
            max-height: 450px;
            background: rgba(10, 10, 25, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid var(--border-glow);
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8);
            z-index: 2000; /* Higher than calendar sections */
            display: none;
            flex-direction: column;
            overflow: hidden;
            animation: slideInDown 0.3s ease-out;
        }
        #inviteInbox.active { display: flex; }

        @keyframes slideInDown {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .inbox-header {
            padding: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.03);
        }
        .inbox-header h4 {
            margin: 0;
            font-family: var(--font-heading);
            font-size: 0.9rem;
            color: var(--neon-purple);
            letter-spacing: 1px;
        }

        .inbox-search {
            padding: 0.8rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .inbox-search input {
            width: 100%;
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 0.5rem 0.8rem;
            color: #fff;
            font-size: 0.85rem;
        }
        .inbox-search input:focus {
            border-color: var(--neon-blue);
            outline: none;
        }

        .inbox-list {
            flex: 1;
            overflow-y: auto;
            padding: 0.5rem;
        }
        .invite-item {
            background: rgba(255,255,255,0.03);
            border-radius: 10px;
            padding: 0.8rem;
            margin-bottom: 0.5rem;
            border: 1px solid transparent;
            transition: all 0.2s;
        }
        .invite-item:hover {
            background: rgba(255,255,255,0.06);
            border-color: rgba(0, 243, 255, 0.2);
        }
        .invite-user {
            font-weight: 600;
            color: var(--neon-blue);
            font-size: 0.9rem;
            margin-bottom: 0.2rem;
        }
        .invite-event {
            font-size: 0.8rem;
            color: #eee;
            margin-bottom: 0.4rem;
        }
        .invite-msg {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-style: italic;
            margin-bottom: 0.6rem;
        }
        .invite-actions {
            display: flex;
            gap: 0.5rem;
        }
        .invite-actions button {
            flex: 1;
            padding: 0.3rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-approve {
            background: rgba(10, 255, 10, 0.1);
            border: 1px solid var(--neon-green);
            color: var(--neon-green);
        }
        .btn-approve:hover { background: var(--neon-green); color: #000; }
        .btn-decline {
            background: rgba(255, 0, 60, 0.1);
            border: 1px solid var(--neon-red);
            color: var(--neon-red);
        }
        .btn-decline:hover { background: var(--neon-red); color: #fff; }

        .search-results {
            position: absolute;
            top: 100%;
            left: 0.8rem;
            right: 0.8rem;
            background: #0a0a1a;
            border: 1px solid var(--neon-blue);
            border-radius: 8px;
            z-index: 1001;
            max-height: 200px;
            overflow-y: auto;
            display: none;
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
        }
        .search-item {
            padding: 0.6rem 0.8rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            transition: background 0.2s;
        }
        .search-item:hover { background: rgba(0, 243, 255, 0.1); }
        .search-item .avatar {
            width: 24px;
            height: 24px;
            background: var(--neon-purple);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            color: #fff;
        }

        /* --- Social Badge on Event Cards --- */
        .event-social-badge {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.75rem;
            color: var(--neon-purple);
            margin-top: 0.3rem;
            font-weight: 600;
        }
        .event-social-badge svg {
            width: 12px;
            height: 12px;
        }

        /* --- Custom Inline Invite UI --- */
        .inline-invite-panel {
            position: absolute;
            top: 1rem;
            left: 1rem;
            right: 1rem;
            background: rgba(10, 10, 25, 0.98);
            backdrop-filter: blur(10px);
            border: 1px solid var(--neon-blue);
            border-radius: 12px;
            padding: 1rem;
            z-index: 100;
            display: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
            animation: fadeInScale 0.2s ease-out;
        }
        .inline-invite-panel.active { display: block; }

        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .inline-invite-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }
        .inline-invite-header h5 {
            margin: 0;
            font-size: 0.8rem;
            color: var(--neon-blue);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .inline-invite-input-container {
            position: relative;
        }
        .inline-invite-input {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 0.6rem 0.8rem;
            color: #fff;
            font-size: 0.85rem;
        }
        .inline-invite-input:focus {
            border-color: var(--neon-blue);
            outline: none;
            background: rgba(0, 243, 255, 0.05);
        }
        .inline-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #0a0a1a;
            border: 1px solid var(--border-glow);
            border-top: none;
            border-radius: 0 0 8px 8px;
            max-height: 150px;
            overflow-y: auto;
            z-index: 101;
            display: none;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="dashboard-nav">
        <div class="nav-brand">
            <span style="font-size: 1.8rem;">🌌</span>
            CHRONOSPHERE
        </div>
        
        <div class="nav-actions" style="display: flex; align-items: center; gap: 1.5rem;">
            <!-- Social Friend Icon -->
            <div class="social-btn" id="socialNavBtn" title="Social & Invites">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M9 21v-2a4 4 0 0 0-3-3.87"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <div class="badge" id="inviteBadge">3</div>
            </div>

            <div style="color: var(--neon-blue); font-weight: 500;">Welcome, <?php echo htmlspecialchars($username); ?></div>
            <form action="auth_action.php" method="POST" style="margin:0;">
                <input type="hidden" name="action" value="logout">
                <button class="btn-neon danger" style="padding: 0.5rem 1rem; font-size: 0.8rem;">Logout</button>
            </form>
        </div>

        <!-- Invite Inbox Dropdown -->
        <div id="inviteInbox">
            <div class="inbox-header">
                <h4>SOCIAL PANEL</h4>
                <button onclick="toggleInbox()" style="background:none; border:none; color:#666; cursor:pointer; font-size:1.2rem;">×</button>
            </div>
            <div class="inbox-search">
                <input type="text" id="userSearchInput" placeholder="Search username @..." onkeyup="handleUserSearch(event)">
                <div id="userSearchResults" class="search-results"></div>
            </div>
            <div class="inbox-list" id="inviteList">
                <div style="text-align:center; padding: 2rem; color: #555;">
                    <div style="font-size: 1.5rem; margin-bottom: 0.5rem;">📫</div>
                    NO NEW INVITES
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1 class="dashboard-title">My Dashboard</h1>
        <p class="dashboard-subtitle">Plan your week by adding events to your personal calendar</p>
    </div>

    <!-- Two-Column Layout -->
    <div class="dashboard-grid">
        
        <!-- LEFT COLUMN - Recommended Events -->
        <div class="recommended-section">
            <div class="section-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h3>Recommended Events</h3>
                <button class="btn-neon" onclick="openCreateEventModal()" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
                    <span style="font-size: 1rem;">+</span> Create
                </button>
            </div>

            <!-- Search Bar -->
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="🔍 Search events..." onkeyup="filterRecommended()">
            </div>

            <!-- Filters -->
            <div class="filters">
                <button class="filter-btn active" data-filter="all" onclick="setFilter('all')">All</button>
                <button class="filter-btn" data-filter="Concert" onclick="setFilter('Concert')">Concert</button>
                <button class="filter-btn" data-filter="Workshop" onclick="setFilter('Workshop')">Workshop</button>
                <button class="filter-btn" data-filter="Film" onclick="setFilter('Film')">Film</button>
                <button class="filter-btn" data-filter="Exhibition" onclick="setFilter('Exhibition')">Exhibition</button>
                <button class="filter-btn" data-filter="Custom" onclick="setFilter('Custom')">Custom</button>
            </div>

            <!-- Events List -->
            <div class="events-list" id="recommendedEvents">
                <!-- Dynamically populated -->
            </div>
        </div>

        <!-- RIGHT COLUMN - Personal Calendar -->
        <div class="calendar-section">
            <!-- Calendar Controls: Week Navigation -->
            <div class="calendar-controls">
                <!-- Week Navigation -->
                <div class="week-navigation">
                    <button class="week-nav-btn" onclick="toggleMiniCalendar()" id="calendarToggleBtn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        Pick Date
                    </button>
                    
                    <div style="display: flex; gap: 0.5rem;">
                        <button class="week-nav-btn today" onclick="goToToday()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            Today
                        </button>
                        <button class="week-nav-btn" onclick="changeWeek(-1)">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                            Prev Week
                        </button>
                        <button class="week-nav-btn" onclick="changeWeek(1)">
                            Next Week
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mini Calendar (Hidden by default) -->
            <div class="mini-calendar" id="miniCalendar" style="display: none;">
                <div class="mini-calendar-header">
                    <span class="mini-calendar-month" id="miniCalendarMonth">December 2025</span>
                    <div class="mini-calendar-nav">
                        <button onclick="changeMiniMonth(-1)">‹</button>
                        <button onclick="changeMiniMonth(1)">›</button>
                    </div>
                </div>
                <div class="mini-calendar-grid" id="miniCalendarGrid">
                    <!-- Populated by JavaScript -->
                </div>
            </div>

            <!-- Week Header -->
            <div class="calendar-header">
                <h3 class="calendar-title" id="calendarTitle">Week of Jan 15-21, 2026</h3>
            </div>

            <!-- Weekly Calendar Grid -->
            <div class="weekly-calendar" id="weeklyCalendar">
                <!-- Dynamically populated -->
            </div>
        </div>

    </div>

    <!-- Event Details Modal -->
    <div id="eventDetailsModal" class="modal-overlay">
        <div class="modal-content glass-panel" style="max-width: 700px;">
            <div id="eventDetailsContent">
                <!-- Populated by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Create Event Modal -->
    <div id="createEventModal" class="modal-overlay">
        <div class="modal-content glass-panel" style="max-width: 700px;">
            <h2 class="neon-text-blue" style="margin-bottom: 1.5rem; font-family: var(--font-heading);" id="modalTitle">Create New Event</h2>
            <form id="createEventForm" onsubmit="handleCreateEvent(event)">
                <input type="hidden" id="editEventId" value="">
                
                <div style="margin-bottom: 1rem;">
                    <label style="color: var(--neon-blue); font-size: 0.8rem; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Event Title</label>
                    <input type="text" id="newEventTitle" required placeholder="Event Name" style="width: 100%; padding: 0.8rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); border-radius: 8px; color: #fff;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="color: var(--neon-blue); font-size: 0.8rem; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Category</label>
                        <select id="newEventType" required style="width: 100%; padding: 0.8rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); border-radius: 8px; color: #fff;">
                            <option value="1">Concert</option>
                            <option value="2">Workshop</option>
                            <option value="3">Film</option>
                            <option value="4">Exhibition</option>
                            <option value="5" selected>Custom</option>
                        </select>
                    </div>
                    <div style="position: relative;">
                        <label style="color: var(--neon-blue); font-size: 0.8rem; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Icon</label>
                        <button type="button" class="btn-neon" style="width: 100%; text-align: center; padding: 10px; font-size: 1.5rem;" id="emojiPickerBtn" onclick="toggleEmojiPicker()">📅</button>
                        <input type="hidden" id="newEventEmoji" value="📅">
                        
                        <!-- Emoji Picker Dropdown -->
                        <div id="emojiPickerContainer" style="display: none; position: absolute; top: calc(100% + 10px); left: 0; width: 100%; z-index: 1000; background: rgba(20, 20, 30, 0.98); border: 1px solid var(--neon-blue); border-radius: 12px; padding: 1rem; max-height: 250px; overflow-y: auto; overflow-x: hidden; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.9); backdrop-filter: blur(10px);">
                            <div style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 8px; justify-items: center;">
                                <!-- Populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="color: var(--neon-blue); font-size: 0.8rem; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Date</label>
                        <input type="date" id="newEventDate" required style="width: 100%; padding: 0.8rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); border-radius: 8px; color: #fff;">
                    </div>
                    <div>
                        <label style="color: var(--neon-blue); font-size: 0.8rem; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Start Time</label>
                        <input type="time" id="newEventTime" required style="width: 100%; padding: 0.8rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); border-radius: 8px; color: #fff;">
                    </div>
                    <div>
                        <label style="color: var(--neon-blue); font-size: 0.8rem; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">End Time</label>
                        <input type="time" id="newEventEndTime" style="width: 100%; padding: 0.8rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); border-radius: 8px; color: #fff;">
                    </div>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="color: var(--text-muted); font-size: 0.8rem; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Description</label>
                    <textarea id="newEventDesc" rows="2" placeholder="Event description..." style="width: 100%; padding: 0.8rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); border-radius: 8px; color: #fff; resize: vertical;"></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">

                    <div>
                        <label style="color: var(--neon-blue); font-size: 0.8rem; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Venue</label>
                        <input type="text" id="newEventVenue" placeholder="Optional" style="width: 100%; padding: 0.8rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); border-radius: 8px; color: #fff;">
                    </div>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="color: var(--neon-blue); font-size: 0.8rem; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Address</label>
                    <input type="text" id="newEventAddress" placeholder="Optional" style="width: 100%; padding: 0.8rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); border-radius: 8px; color: #fff;">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="color: var(--neon-blue); font-size: 0.8rem; letter-spacing: 1px; display: block; margin-bottom: 0.5rem;">Event Mode</label>
                    <select id="newEventMode" style="width: 100%; padding: 0.8rem; background: rgba(0,0,0,0.3); border: 1px solid var(--border-glow); border-radius: 8px; color: #fff;">
                        <option value="in-person">In-Person</option>
                        <option value="online">Online</option>
                        <option value="hybrid">Hybrid</option>
                    </select>
                </div>



                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" class="btn-neon" onclick="closeCreateEventModal()" style="border-color: #555; color: #aaa;">Cancel</button>
                    <button type="submit" class="btn-neon secondary" id="submitBtn">Create Event</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/emojis.js?v=<?php echo time(); ?>"></script>
    <script src="js/calendar-enhancements.js?v=<?php echo time(); ?>"></script>
    <script>
        const userId = <?php echo $userId; ?>;
        let recommendedEvents = [];
        let calendarEvents = [];
        let currentFilter = 'all';
        let currentWeekStart = new Date();
        
        // Set to Monday of current week
        currentWeekStart.setDate(currentWeekStart.getDate() - currentWeekStart.getDay() + 1);

        document.addEventListener('DOMContentLoaded', () => {
            fetchRecommendedEvents();
            fetchCalendarEvents();
            initEmojiPicker();
            renderMiniCalendar();
            renderEnhancedCalendar();
            
            // Social Features
            initSocialFeatures();
        });

        function initSocialFeatures() {
            document.getElementById('socialNavBtn').onclick = toggleInbox;
            fetchInvites();
            // Refresh invites every 30s
            setInterval(fetchInvites, 30000);
        }

        // Fetch recommended events
        async function fetchRecommendedEvents() {
            const res = await fetch(`api/events.php?action=recommended&user_id=${userId}`);
            const data = await res.json();
            if (data.success) {
                recommendedEvents = data.events;
                renderRecommendedEvents();
            }
        }

        // Fetch user's calendar events
        async function fetchCalendarEvents() {
            const start = formatDate(currentWeekStart);
            const end = formatDate(new Date(currentWeekStart.getTime() + 6 * 24 * 60 * 60 * 1000));
            
            const res = await fetch(`api/events.php?action=my_calendar&user_id=${userId}&start=${start}&end=${end}`);
            const data = await res.json();
            if (data.success) {
                calendarEvents = data.events;
                // renderCalendar(); // Removed legacy call
                renderEnhancedCalendar();
            }
        }

        // Inline Enhanced Calendar Rendering Functions to fix caching
        function renderEnhancedCalendar() {
            const container = document.getElementById('weeklyCalendar');
            if (!container) return;

            const days = ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'];
            const today = new Date();

            let html = '';

            for (let i = 0; i < 7; i++) {
                const currentDay = new Date(currentWeekStart);
                currentDay.setDate(currentWeekStart.getDate() + i);

                const isToday = currentDay.toDateString() === today.toDateString();
                const dateStr = formatDate(currentDay);

                // Get events for this day and sort by time
                const dayEvents = calendarEvents
                    .filter(e => e.scheduled_date === dateStr)
                    .sort((a, b) => {
                        const timeA = a.start_time || '00:00:00';
                        const timeB = b.start_time || '00:00:00';
                        return timeA.localeCompare(timeB);
                    });

                html += `
                    <div class="calendar-day ${isToday ? 'today' : ''}" 
                         data-date="${dateStr}"
                         ondrop="handleDrop(event)" 
                         ondragover="handleDragOver(event)"
                         ondragleave="handleDragLeave(event)">
                        
                        <div class="day-header">${days[i]}</div>
                        <div class="day-number">${currentDay.getDate()}</div>
                        
                        <div class="day-events">
                            ${dayEvents.map(event => `
                                <div class="scheduled-event ${event.type_name}" 
                                     onclick="showEventDetails(${event.id})"
                                     data-event-id="${event.id}">
                                    
                                    <button class="event-remove-btn" onclick="removeEventFromCalendar(event, ${event.id})">×</button>
                                    
                                    <div class="event-time">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                        ${event.start_time.substr(0, 5)}${event.end_time ? ' - ' + event.end_time.substr(0, 5) : ''}
                                    </div>
                                    
                                    <div class="event-title">${event.emoji} ${event.title}</div>
                                    ${event.invited_by_name ? `
                                        <div class="event-social-badge" style="margin-left: 0.8rem; margin-bottom: 0.4rem;">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px; height:12px; vertical-align:middle; margin-right:3px;"><path d="M17 21v-2a4 4 0 0 0-3-3.87"></path><path d="M9 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                            <span style="font-size: 0.7rem; color: var(--neon-purple);">with @${event.invited_by_name}</span>
                                        </div>
                                    ` : ''}
                                    
                                    <div class="event-category" style="background: ${getCategoryColor(event.type_name)}20; color: ${getCategoryColor(event.type_name)};">
                                        ${event.type_name}
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                        
                        <div class="add-event-placeholder" 
                             onclick="createEventForDay('${dateStr}')"
                             ondrop="handleDrop(event)" 
                             ondragover="handleDragOver(event)"
                             ondragleave="handleDragLeave(event)">
                            + Add event
                        </div>
                    </div>
                `;
            }

            container.innerHTML = html;
            updateCalendarTitle();
        }

        // Get category color
        function getCategoryColor(category) {
            const colors = {
                'Concert': '#00f3ff',
                'Workshop': '#0aff0a',
                'Film': '#bc13fe',
                'Exhibition': '#ff003c',
                'Custom': '#ffaa00'
            };
            return colors[category] || '#00f3ff';
        }

        // Update calendar title
        function updateCalendarTitle() {
            const endDate = new Date(currentWeekStart);
            endDate.setDate(endDate.getDate() + 6);

            const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const startMonth = monthNames[currentWeekStart.getMonth()];
            const endMonth = monthNames[endDate.getMonth()];

            const title = `Week of ${startMonth} ${currentWeekStart.getDate()} - ${endMonth} ${endDate.getDate()}`;
            document.getElementById('calendarTitle').textContent = title;
        }

        // Remove event from calendar
        async function removeEventFromCalendar(e, eventId) {
            e.stopPropagation();

            const formData = new FormData();
            formData.append('action', 'remove_from_calendar');
            formData.append('event_id', eventId);
            formData.append('user_id', userId);

            const res = await fetch('api/events.php', { method: 'POST', body: formData });
            const data = await res.json();

            if (data.success) {
                await fetchCalendarEvents();
                await fetchRecommendedEvents();
            } else {
                alert(data.message || 'Failed to remove event');
            }
        }

        // Create event for specific day
        function createEventForDay(dateStr) {
            document.getElementById('newEventDate').value = dateStr;
            openCreateEventModal();
        }

        // Drag and drop handlers
        function handleDragOver(e) {
            e.preventDefault();
            e.currentTarget.classList.add('drag-over');
        }

        function handleDragLeave(e) {
            e.currentTarget.classList.remove('drag-over');
        }

        function handleDrop(e) {
            e.preventDefault();
            e.currentTarget.classList.remove('drag-over');

            const eventId = e.dataTransfer.getData('eventId');
            const targetDate = e.currentTarget.closest('.calendar-day')?.dataset.date;

            if (eventId && targetDate) {
                addEventToCalendar(eventId, targetDate);
            }
        }

        // Add event to calendar
        async function addEventToCalendar(eventId, date) {
            const formData = new FormData();
            formData.append('action', 'add_to_calendar');
            formData.append('event_id', eventId);
            formData.append('user_id', userId);
            formData.append('scheduled_date', date);

            const res = await fetch('api/events.php', { method: 'POST', body: formData });
            const data = await res.json();

            if (data.success) {
                await fetchCalendarEvents();
                await fetchRecommendedEvents();
            } else {
                alert(data.message || 'Failed to add event');
            }
        }

        // Render recommended events
        function renderRecommendedEvents() {
            const container = document.getElementById('recommendedEvents');
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            
            let filtered = recommendedEvents.filter(e => {
                const matchesFilter = currentFilter === 'all' || e.type_name === currentFilter;
                const matchesSearch = e.title.toLowerCase().includes(searchTerm) || 
                                     e.description?.toLowerCase().includes(searchTerm);
                return matchesFilter && matchesSearch;
            });

            if (filtered.length === 0) {
                container.innerHTML = '<div class="empty-calendar">No events found</div>';
                return;
            }

            container.innerHTML = filtered.map(event => {
                const isAdded = calendarEvents.some(ce => ce.id === event.id);
                const imageUrl = getEventImage(event);
                
                return `
                    <div class="event-card-draggable ${isAdded ? 'added' : ''}" 
                         draggable="${!isAdded}" 
                         data-event-id="${event.id}"
                         data-event-date="${event.event_date}"
                         ondragstart="handleDragStart(event)"
                         ondragend="handleDragEnd(event)"
                         onclick="showEventDetails(${event.id})"
                         style="cursor: pointer;">
                        
                        <!-- Event Image -->
                        <div class="event-card-image">
                            <img src="${imageUrl}" alt="${event.type_name}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?w=400&h=300&fit=crop';">
                            <div class="event-image-overlay"></div>
                            <div class="drag-handle">⋮⋮</div>
                        </div>
                        
                        <!-- Event Content -->
                        <div class="event-card-content">
                            <div>
                                <div class="event-card-title">${event.emoji} ${event.title}</div>
                                <div class="event-card-meta">
                                    <div class="event-card-meta-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        <span>${formatEventDate(event.event_date)}</span>
                                    </div>
                                    <div class="event-card-meta-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                        <span>${event.start_time.substr(0,5)}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="event-card-footer">
                                <span class="event-category-tag ${event.type_name}">${event.type_name}</span>
                                ${isAdded ? 
                                    `<span class="event-status added">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                        Added
                                    </span>` : 
                                    `<span class="event-status">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M5 12h14M12 5l7 7-7 7"/>
                                        </svg>
                                        Drag to calendar
                                    </span>`
                                }
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Get event image based on type and title
        function getEventImage(event) {
            const title = (event.title || '').toLowerCase();
            const type = event.type_name || 'Generic';
            const emoji = (event.emoji || '').trim();

            // 0. Emoji Mapping (Highest Priority for Custom Events)
            const emojiLibrary = {
                // Activities
                '🧘': 'https://images.unsplash.com/photo-1544367563-12123d8965cd?w=800&q=80', // Yoga/Meditation
                '💻': 'https://images.unsplash.com/photo-1587620962725-abab7fe55159?w=800&q=80', // Coding
                '🎨': 'https://images.unsplash.com/photo-1460661611711-211152786b5b?w=800&q=80', // Art
                '📷': 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800&q=80', // Photography
                '📚': 'https://images.unsplash.com/photo-1506880018603-83d5b814b5a6?w=800&q=80', // Reading
                '✍️': 'https://images.unsplash.com/photo-1455390582262-044cdead277a?w=800&q=80', // Writing
                
                // Food & Drink
                '☕': 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&q=80', // Coffee
                '🍔': 'https://images.unsplash.com/photo-1550547660-d9450f859349?w=800&q=80', // Burger
                '🍕': 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=800&q=80', // Pizza
                '🍻': 'https://images.unsplash.com/photo-1514933651103-005eec06c04b?w=800&q=80', // Drinks
                
                // Sports
                '⚽': 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=800&q=80', // Soccer
                '🏀': 'https://images.unsplash.com/photo-1546519638-68e109498ee2?w=800&q=80', // Basketball
                '🏋️': 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=800&q=80', // Gym
                
                // Misc
                '✈️': 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=800&q=80', // Travel
                '🎵': 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=800&q=80', // Music
                '🎉': 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&q=80', // Party
                '📅': 'https://images.unsplash.com/photo-1506784365847-bbad939e9335?w=800&q=80'  // Calendar/Default
            };

            if (emoji && emojiLibrary[emoji]) {
                return emojiLibrary[emoji];
            }

            // 1. Specific Keyword Mapping (Higher Priority)
            // Maps keywords in title to specific high-quality Unsplash images
            const keywordLibrary = {
                // Music / Concerts
                'jazz': 'https://images.unsplash.com/photo-1511192336575-5a79af67a629?w=800&q=80',
                'rock': 'https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?w=800&q=80',
                'classical': 'https://images.unsplash.com/photo-1507838153414-b4b713384ebd?w=800&q=80',
                'orchestra': 'https://images.unsplash.com/photo-1465847899078-b413929f7120?w=800&q=80',
                'electronic': 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=800&q=80',
                'piano': 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?w=800&q=80',
                
                // Tech / Workshops
                'code': 'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=800&q=80',
                'hackathon': 'https://images.unsplash.com/photo-1504384308090-c54be3855462?w=800&q=80',
                'digital': 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&q=80',
                'robot': 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=800&q=80',
                'design': 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=800&q=80',
                'writing': 'https://images.unsplash.com/photo-1455390582262-044cdead277a?w=800&q=80',
                
                // Art / Exhibitions
                'sculpture': 'https://images.unsplash.com/photo-1544531586-fde5298cdd40?w=800&q=80',
                'painting': 'https://images.unsplash.com/photo-1460661611711-211152786b5b?w=800&q=80',
                'gallery': 'https://images.unsplash.com/photo-1518998053901-5348d3969105?w=800&q=80',
                'museum': 'https://images.unsplash.com/photo-1565060169194-1927d62aeb1d?w=800&q=80',
                'modern': 'https://images.unsplash.com/photo-1545989253-02cc26577f88?w=800&q=80',
                
                // Film / Cinema
                'sci-fi': 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=800&q=80',
                'horror': 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?w=800&q=80',
                'comedy': 'https://images.unsplash.com/photo-1517604931442-7105376f2611?w=800&q=80',
                'documentary': 'https://images.unsplash.com/photo-1478720568477-152d9b164e63?w=800&q=80',
                
                // Wellness / Misc
                'yoga': 'https://images.unsplash.com/photo-1544367563-12123d8965cd?w=800&q=80',
                'meditation': 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&q=80',
                'food': 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80',
                'coffee': 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&q=80'
            };

            for (const key in keywordLibrary) {
                if (title.includes(key)) {
                    return keywordLibrary[key];
                }
            }

            // 2. Category Fallback Collections
            const images = {
                'Concert': [
                    'https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?w=800&q=80',
                    'https://images.unsplash.com/photo-1501612766622-27883714c809?w=800&q=80',
                    'https://images.unsplash.com/photo-1459749411177-d4a414c55cca?w=800&q=80',
                    'https://images.unsplash.com/photo-1493225255756-d9584f8606e9?w=800&q=80'
                ],
                'Workshop': [
                    'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&q=80', // Team
                    'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&q=80', // Presentation
                    'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800&q=80'  // Classroom
                ],
                'Film': [
                    'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=800&q=80', // Camera
                    'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=800&q=80', // Projector
                    'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=800&q=80'  // Cinema
                ],
                'Exhibition': [
                    'https://images.unsplash.com/photo-1531058020387-3be344556be6?w=800&q=80', // Gallery
                    'https://images.unsplash.com/photo-1518998053901-5348d3969105?w=800&q=80', // Art
                    'https://images.unsplash.com/photo-1563089145-599997674d42?w=800&q=80'  // Light installation
                ],
                'Custom': [
                    'https://images.unsplash.com/photo-1516541196182-6bdb0516ed27?w=800&q=80', // Meditation/Calm
                    'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&q=80', // Yoga/Peace
                    'https://images.unsplash.com/photo-1517021897933-0e0319cfbc28?w=800&q=80'  // Journaling/Personal
                ]
            };
            
            const defaults = [
               'https://images.unsplash.com/photo-1514525253440-b393452e8d26?w=800&q=80', // City night
               'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&q=80', // Crowd
               'https://images.unsplash.com/photo-1505236858219-8359eb29e329?w=800&q=80'  // Lights
            ];
            
            const collection = images[type] || defaults;
            const id = event.id || Math.floor(Math.random() * 100); 
            const index = id % collection.length;
            
            return collection[index];
        }

        // Format event date
        function formatEventDate(dateStr) {
            const date = new Date(dateStr);
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            
            if (dateStr === formatDate(today)) return 'Today';
            if (dateStr === formatDate(tomorrow)) return 'Tomorrow';
            
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        }

        // Render weekly calendar
        function renderCalendar() {
            const container = document.getElementById('weeklyCalendar');
            const days = ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'];
            
            // Update title
            const endDate = new Date(currentWeekStart.getTime() + 6 * 24 * 60 * 60 * 1000);
            document.getElementById('calendarTitle').textContent = 
                `Week of ${formatDisplayDate(currentWeekStart)} - ${formatDisplayDate(endDate)}`;
            
            let html = '';
            
            // Day headers
            days.forEach(day => {
                html += `<div class="day-header">${day}</div>`;
            });
            
            // Day cells
            for (let i = 0; i < 7; i++) {
                const date = new Date(currentWeekStart.getTime() + i * 24 * 60 * 60 * 1000);
                const dateStr = formatDate(date);
                const isToday = dateStr === formatDate(new Date());
                
                const dayEvents = calendarEvents.filter(e => e.scheduled_date === dateStr);
                
                html += `
                    <div class="calendar-cell ${isToday ? 'today' : ''}" 
                         data-date="${dateStr}"
                         ondragover="handleDragOver(event)"
                         ondragleave="handleDragLeave(event)"
                         ondrop="handleDrop(event)">
                        <div class="day-number">${date.getDate()}</div>
                        ${dayEvents.map(e => `
                            <div class="scheduled-event type-${e.type_name}" title="${e.title}">
                                <span>${e.emoji} ${e.title.substr(0, 15)}${e.title.length > 15 ? '...' : ''}</span>
                                <button class="remove-btn" onclick="removeFromCalendar(${e.id}, event)">×</button>
                            </div>
                        `).join('')}
                    </div>
                `;
            }
            
            container.innerHTML = html;
        }

        // Drag and Drop Handlers
        let draggedEventId = null;

        function handleDragStart(e) {
            draggedEventId = e.target.dataset.eventId;
            // Get the event's required date
            const eventDate = e.target.dataset.eventDate;
            e.dataTransfer.setData('eventId', draggedEventId);
            if (eventDate) {
                e.dataTransfer.setData('eventDate', eventDate);
            }
            
            e.target.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
        }

        function handleDragEnd(e) {
            e.target.classList.remove('dragging');
            // Remove any feedback classes
            document.querySelectorAll('.calendar-day').forEach(day => {
                day.classList.remove('drag-over', 'drag-valid', 'drag-invalid');
            });
        }

        function handleDragOver(e) {
            e.preventDefault();
            
            const targetDay = e.currentTarget;
            const targetDate = targetDay.dataset.date;
            
            // We can't access dataTransfer data during dragover (security restriction),
            // So we rely on the global draggedEventId and look up the element if needed,
            // or we just optimistically check if we have a target date.
            
            // However, to provide visual feedback, we need to know the dragged event's date.
            // Since dataTransfer is protected, we can cheat slightly by checking the .dragging element
            const draggingEl = document.querySelector('.dragging');
            if (draggingEl) {
                const requiredDate = draggingEl.dataset.eventDate;
                
                if (requiredDate && requiredDate !== targetDate) {
                   e.dataTransfer.dropEffect = 'none';
                   targetDay.classList.add('drag-invalid');
                   targetDay.classList.remove('drag-valid');
                } else {
                   e.dataTransfer.dropEffect = 'move';
                   targetDay.classList.add('drag-valid');
                   targetDay.classList.remove('drag-invalid');
                }
            }
            
            targetDay.classList.add('drag-over');
        }

        function handleDragLeave(e) {
            e.currentTarget.classList.remove('drag-over', 'drag-valid', 'drag-invalid');
        }

        async function handleDrop(e) {
            e.preventDefault();
            e.currentTarget.classList.remove('drag-over', 'drag-valid', 'drag-invalid');
            
            const eventId = e.dataTransfer.getData('eventId');
            const requiredDate = e.dataTransfer.getData('eventDate');
            const targetDate = e.currentTarget.dataset.date;
            
            if (!eventId || !targetDate) return;
            
            // Enforce Date Restriction
            if (requiredDate && requiredDate !== targetDate) {
                // Shake animation or error feedback could go here
                alert(`This event is scheduled for ${formatEventDate(requiredDate)} and cannot be moved to ${formatEventDate(targetDate)}.`);
                return;
            }
            
            // Add to calendar
            const formData = new FormData();
            formData.append('action', 'add_to_calendar');
            formData.append('user_id', userId);
            formData.append('event_id', draggedEventId);
            formData.append('scheduled_date', targetDate);
            
            const res = await fetch('api/events.php', { method: 'POST', body: formData });
            const data = await res.json();
            
            if (data.success) {
                await fetchCalendarEvents();
                renderRecommendedEvents(); // Update to show as added
            } else {
                alert(data.message || 'Failed to add event');
            }
            
            draggedEventId = null;
        }

        // Remove from calendar
        async function removeFromCalendar(eventId, e) {
            e.stopPropagation();
            
            if (!confirm('Remove this event from your calendar?')) return;
            
            const formData = new FormData();
            formData.append('action', 'remove_from_calendar');
            formData.append('user_id', userId);
            formData.append('event_id', eventId);
            
            const res = await fetch('api/events.php', { method: 'POST', body: formData });
            const data = await res.json();
            
            if (data.success) {
                await fetchCalendarEvents();
                renderRecommendedEvents();
            }
        }

        // Filter functions
        function setFilter(filter) {
            currentFilter = filter;
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.filter === filter);
            });
            renderRecommendedEvents();
        }

        function filterRecommended() {
            renderRecommendedEvents();
        }

        // Week navigation
        function changeWeek(delta) {
            currentWeekStart.setDate(currentWeekStart.getDate() + (delta * 7));
            fetchCalendarEvents();
        }

        // Utility functions
        function formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function formatDisplayDate(date) {
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        }

        // Create Event Modal Functions
        function openCreateEventModal() {
            document.getElementById('modalTitle').textContent = 'Create New Event';
            document.getElementById('submitBtn').textContent = 'Create Event';
            document.getElementById('editEventId').value = '';
            document.getElementById('createEventForm').reset();
            document.getElementById('emojiPickerBtn').textContent = '📅';
            document.getElementById('newEventEmoji').value = '📅';
            document.getElementById('createEventModal').classList.add('active');
            // Set default date to today
            document.getElementById('newEventDate').value = formatDate(new Date());
            document.getElementById('newEventTime').value = '09:00';
        }

        function closeCreateEventModal() {
            document.getElementById('createEventModal').classList.remove('active');
            document.getElementById('createEventForm').reset();
        }

        async function handleCreateEvent(e) {
            e.preventDefault();
            
            const eventId = document.getElementById('editEventId').value;
            const formData = new FormData();
            formData.append('action', eventId ? 'update' : 'save');
            if (eventId) formData.append('id', eventId);
            formData.append('user_id', userId);
            formData.append('title', document.getElementById('newEventTitle').value);
            formData.append('type_id', document.getElementById('newEventType').value);
            formData.append('emoji', document.getElementById('newEventEmoji').value);
            formData.append('date', document.getElementById('newEventDate').value);
            formData.append('start_time', document.getElementById('newEventTime').value);
            formData.append('end_time', document.getElementById('newEventEndTime').value || '');
            formData.append('description', document.getElementById('newEventDesc').value);
            formData.append('venue', document.getElementById('newEventVenue').value);
            formData.append('address', document.getElementById('newEventAddress').value);
            formData.append('event_mode', document.getElementById('newEventMode').value);
            
            const res = await fetch('api/events.php', { method: 'POST', body: formData });
            const data = await res.json();
            
            if (data.success) {
                closeCreateEventModal();
                await fetchRecommendedEvents();
                await fetchCalendarEvents();
                alert(eventId ? 'Event updated successfully! 🎉' : 'Event created successfully! 🎉');
            } else {
                alert(data.message || 'Failed to save event');
            }
        }

        // GLOBAL VARIABLE to track current event in modal
        // This solves the issue of array lookups failing or ID mismatches
        var currentDetailEvent = null;

        // Edit Event Function
        function editEvent() {
            try {
                console.log("editEvent called");
                // DIRECT REFERENCE: Use the global variable. No lookup needed.
                const event = currentDetailEvent;
                
                if (!event) {
                    alert("Error: No event loaded. Please close and reopen the event details.");
                    return;
                }

            console.log("Editing Event:", event);

            // ALLOW editing only if:
            // 1. I am the owner (user_id == userId)
            if (event.user_id != userId) {
                alert('You can only edit your own personal events!');
                return;
            }

            // Populate form
            document.getElementById('modalTitle').textContent = 'Edit Event';
            document.getElementById('submitBtn').textContent = 'Update Event';
            document.getElementById('editEventId').value = event.id;
            document.getElementById('newEventTitle').value = event.title;
            document.getElementById('newEventType').value = event.type_id;
            document.getElementById('newEventEmoji').value = event.emoji;
            document.getElementById('emojiPickerBtn').textContent = event.emoji;
            document.getElementById('newEventDate').value = event.event_date;
            document.getElementById('newEventTime').value = event.start_time;
            document.getElementById('newEventEndTime').value = event.end_time || '';
            document.getElementById('newEventDesc').value = event.description || '';
            document.getElementById('newEventVenue').value = event.venue || '';
            document.getElementById('newEventAddress').value = event.address || '';
            document.getElementById('newEventMode').value = event.event_mode || 'in-person';
            
            closeEventDetails();
            document.getElementById('createEventModal').classList.add('active');
        } catch (e) {
            console.error("Edit Event Failed:", e);
            alert("Unable to open edit form. Please refresh the page.");
        }
    }

        // Delete Event Function
        async function deleteEvent() {
            // DIRECT REFERENCE: Use the global variable. No lookup needed.
            const event = currentDetailEvent;
            
            if (!event) return;
            
            if (event.user_id != userId) {
                alert('You can only delete your own personal events!');
                return;
            }

            if (!confirm(`Are you sure you want to delete "${event.title}"?`)) {
                return;
            }

            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', event.id);

            const res = await fetch('api/events.php', { method: 'POST', body: formData });
            const data = await res.json();

            if (data.success) {
                closeEventDetails();
                await fetchRecommendedEvents();
                await fetchCalendarEvents();
                alert('Event deleted successfully!');
            } else {
                alert(data.message || 'Failed to delete event');
            }
        }

        // Emoji Picker Functions
        function initEmojiPicker() {
            const container = document.getElementById('emojiPickerContainer').querySelector('div');
            if (!container || typeof EMOJI_DATA === 'undefined') return;

            let html = '';
            for (const [category, emojis] of Object.entries(EMOJI_DATA)) {

                emojis.forEach(emoji => {
                    html += `<span style="font-size: 1.5rem; cursor: pointer; padding: 5px; border-radius: 4px; text-align: center; transition: all 0.2s;" 
                                   onmouseover="this.style.background='rgba(0,243,255,0.2)'" 
                                   onmouseout="this.style.background='transparent'"
                                   onclick="pickEmoji('${emoji}')">${emoji}</span>`;
                });
            }
            container.innerHTML = html;
        }

        function toggleEmojiPicker() {
            const picker = document.getElementById('emojiPickerContainer');
            picker.style.display = picker.style.display === 'none' ? 'block' : 'none';
        }

        function pickEmoji(emoji) {
            document.getElementById('newEventEmoji').value = emoji;
            document.getElementById('emojiPickerBtn').textContent = emoji;
            document.getElementById('emojiPickerContainer').style.display = 'none';
        }

        function getEventVideo(event) {
            // Specific mapping based on event title keywords to ensure relevance
            const title = event.title.toLowerCase();
            const type = event.type_name;

            // EXPLICIT BLOCK: No videos for these specific types/titles as requested
            if (title.includes('meditation') || type === 'Custom' || title.includes('custom') || event.type_id == 5) {
                return null;
            }

            // LOCAL ASSETS for Zero Buffering & Reliability
            const library = {
                // Concerts
                'neon': 'assets/videos/neon.mp4',
                'jazz': 'assets/videos/jazz_real.mp4', // If this file fails (403), we need to manually place it
                'rock': 'assets/videos/rock.mp4',

                // Workshops
                'digital art': 'assets/videos/digital_art.mp4',
                'photography': 'assets/videos/photography.mp4',
                'writing': 'assets/videos/writing_fix.mp4', // NEW: Pen writing on paper

                // Films
                'sci-fi': 'assets/videos/scifi_fix.mp4', // NEW: Space/Stars
                'classic': 'assets/videos/classic.mp4',
                'documentary': 'assets/videos/documentary.mp4',

                // Exhibitions
                'future': 'assets/videos/future.mp4',
                'sculpture': 'assets/videos/sculpture.mp4',
                'urban': 'assets/videos/urban.mp4'
            };

            // 1. Check for specific keyword matches
            for (const key in library) {
                if (title.includes(key)) return library[key];
            }

            // 2. Fallback to generic category video if no specific match
            const defaults = {
                'Concert': 'assets/videos/concert.mp4',
                'Workshop': 'assets/videos/workshop.mp4',
                'Film': 'assets/videos/film.mp4',
                'Exhibition': 'assets/videos/exhibition.mp4'
            };

            return defaults[type] || null;
        }

        // Event Details Modal Functions
        function showEventDetails(eventId) {
            // Try to find in recommended events first
            let event = recommendedEvents.find(e => e.id === eventId);
            
            // If not found, check the main calendar events
            if (!event) {
                // calendarEvents is the global array storing current calendar items
                event = calendarEvents.find(e => e.id === eventId);
            }

            if (!event) return;
            
            // GLOBAL VARIABLE SETTER
            // Store the found event globally so edit/delete functions can access it without lookup
            currentDetailEvent = event;
            console.log("Details Opened For:", currentDetailEvent.title, "(ID: " + currentDetailEvent.id + ")");
            
            const isAdded = typeof calendarEvents !== 'undefined' ? calendarEvents.some(ce => ce.id === event.id) : false;
            const imageUrl = getEventImage(event);
            
            // Check if it's an official event (Created by Admin, ID 1)
            // AND ensure it is NOT a Custom event (Admin can create personal custom events too)
            const isOfficial = event.user_id == 1 && event.type_name !== 'Custom'; 
            const videoUrl = isOfficial ? getEventVideo(event) : null;
            
            // Fallback handler: If video fails (e.g. file missing), hide video and show image
            const videoOnError = "this.style.display='none'; this.nextElementSibling.style.display='block';";
            // Image Error Handler: Fallback to a nice gradient if image fails
            const imgOnError = "this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxsaW5lYXJHcmFkaWVudCBpZD0iZyIgeDE9IjAlIiB5MT0iMCUiIHgyPSIwJSIgeTI9IjEwMCUiPjxzdG9wIG9mZnNldD0iMCUiIHN0b3AtY29sb3I9IiMwNTA1MTAiLz48c3RvcCBvZmZzZXQ9IjEwMCUiIHN0b3AtY29sb3I9IiMxYTFhMmUiLz48L2xpbmVhckdyYWRpZW50PjwvZGVmcz48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI2cpIi8+PC9zdmc+';";

            const headerContent = videoUrl ? 
                `<video autoplay muted loop playsinline preload="auto" poster="${imageUrl}" 
                        style="width: 100%; height: 100%; object-fit: cover; display: block;" 
                        onerror="console.log('Video failed to load:', this.src); this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <source src="${videoUrl}" type="video/mp4">
                    <!-- Fallback image inside video tag is for legacy browsers -->
                 </video>
                 <img src="${imageUrl}" alt="${event.type_name}" 
                      onerror="${imgOnError}"
                      style="display: none; width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;">` :
                `<img src="${imageUrl}" alt="${event.type_name}" 
                      onerror="${imgOnError}"
                      style="width: 100%; height: 100%; object-fit: cover;">`;

            const html = `
                <div style="position: relative; display: flex; flex-direction: column; height: 100%;">
                    <!-- Close Button (Fixed on top of everything) -->
                    <button onclick="closeEventDetails()" style="position: absolute; top: 1rem; right: 1rem; z-index: 20; background: rgba(0, 0, 0, 0.6); border: 1px solid var(--border-color); color: #fff; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; transition: all 0.3s; backdrop-filter: blur(4px);">
                        ×
                    </button>
                    
                    <!-- Event Image/Video Header (Flexible Height) -->
                    <div class="event-media-header">
                        ${headerContent}
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(180deg, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.9) 100%); pointer-events: none;"></div>
                        <div style="position: absolute; bottom: 1.5rem; left: 1.5rem; right: 1.5rem; pointer-events: none;">
                            <div style="font-size: 2.5rem; margin-bottom: 0.5rem; text-shadow: 0 4px 10px rgba(0,0,0,0.5);">${event.emoji}</div>
                            <h2 style="font-family: var(--font-heading); font-size: 2rem; color: #fff; margin: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.8); line-height: 1.1;">${event.title}</h2>
                            <div style="display: flex; align-items: center; gap: 0.8rem; margin-top: 1rem;">
                                <span class="event-category-tag ${event.type_name}" style="display: inline-block; box-shadow: 0 4px 15px rgba(0,0,0,0.3); pointer-events: auto;">${event.type_name}</span>
                                <button onclick="openInviteOverlay(event, ${event.id})" title="Invite a friend" style="pointer-events: auto; background: rgba(0, 243, 255, 0.15); border: 1px solid var(--neon-blue); color: var(--neon-blue); width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                                </button>
                            </div>
                        </div>

                        <!-- NEW: Inline Invite Panel -->
                        <div id="inlineInvitePanel" class="inline-invite-panel">
                            <div class="inline-invite-header">
                                <h5>Invite Friends</h5>
                                <button onclick="closeInviteOverlay(event)" style="background:none; border:none; color:#666; cursor:pointer; font-size:1.2rem;">×</button>
                            </div>
                            <div class="inline-invite-input-container">
                                <input type="text" class="inline-invite-input" id="inlineSearchInput" placeholder="Search user @..." onkeyup="handleInlineSearch(event)">
                                <div id="inlineSearchResults" class="inline-results"></div>
                            </div>
                        </div>
                    </div>
                    </div>

                    <!-- Scrollable Body -->
                    <div class="modal-scrollable-body">
                        <!-- Event Details -->
                        <div style="margin-bottom: 2rem;">
                            <h3 style="font-family: var(--font-heading); color: var(--neon-blue); margin-bottom: 0.8rem; font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                About This Event
                            </h3>
                            <p style="color: rgba(255,255,255,0.85); line-height: 1.6; font-size: 1rem;">${event.description || 'No description available.'}</p>
                        </div>

                        <!-- Event Mode Badge -->
                        ${event.event_mode ? `
                        <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                            <div style="background: ${event.event_mode === 'online' ? 'rgba(0, 243, 255, 0.15)' : event.event_mode === 'hybrid' ? 'rgba(188, 19, 254, 0.15)' : 'rgba(10, 255, 10, 0.15)'}; 
                                        padding: 0.5rem 1rem; border-radius: 20px; 
                                        border: 1px solid ${event.event_mode === 'online' ? 'var(--neon-blue)' : event.event_mode === 'hybrid' ? 'var(--neon-purple)' : 'var(--neon-green)'};
                                        display: inline-flex; align-items: center; gap: 0.5rem;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="${event.event_mode === 'online' ? 'var(--neon-blue)' : event.event_mode === 'hybrid' ? 'var(--neon-purple)' : 'var(--neon-green)'}" stroke-width="2">
                                    ${event.event_mode === 'online' ? 
                                        '<rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line>' :
                                        event.event_mode === 'hybrid' ?
                                        '<circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>' :
                                        '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline>'
                                    }
                                </svg>
                                <span style="color: ${event.event_mode === 'online' ? 'var(--neon-blue)' : event.event_mode === 'hybrid' ? 'var(--neon-purple)' : 'var(--neon-green)'}; font-weight: 600; text-transform: uppercase; font-size: 0.85rem;">
                                    ${event.event_mode === 'online' ? '💻 Online Event' : event.event_mode === 'hybrid' ? '🌐 Hybrid Event' : '📍 In-Person Event'}
                                </span>
                            </div>
                        </div>
                        ` : ''}

                        <!-- Event Info Grid -->
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1.5rem;">
                            <div style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                                <div style="color: var(--neon-blue); font-size: 0.8rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    DATE
                                </div>
                                <div style="color: #fff; font-size: 1.1rem; font-weight: 600;">${formatEventDate(event.event_date)}</div>
                                <div style="color: var(--text-muted); font-size: 0.85rem;">${event.event_date}</div>
                            </div>

                            <div style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                                <div style="color: var(--neon-blue); font-size: 0.8rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    TIME
                                </div>
                                <div style="color: #fff; font-size: 1.1rem; font-weight: 600;">${event.start_time.substr(0,5)}${event.end_time ? ' - ' + event.end_time.substr(0,5) : ''}</div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">${event.end_time ? 'Duration: ' + calculateDuration(event.start_time, event.end_time) : 'No end time'}</div>
                            </div>

                            ${event.instructor ? `
                            <div style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                                <div style="color: var(--neon-blue); font-size: 0.8rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    INSTRUCTOR
                                </div>
                                <div style="color: #fff; font-size: 1rem; font-weight: 600;">${event.instructor}</div>
                            </div>
                            ` : ''}

                            ${event.venue ? `
                            <div style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                                <div style="color: var(--neon-blue); font-size: 0.8rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                    </svg>
                                    VENUE
                                </div>
                                <div style="color: #fff; font-size: 1rem; font-weight: 600;">${event.venue}</div>
                            </div>
                            ` : ''}

                            ${event.address ? `
                            <div style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); grid-column: 1 / -1;">
                                <div style="color: var(--neon-blue); font-size: 0.8rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    ADDRESS
                                </div>
                                <div style="color: #fff; font-size: 1rem;">${event.address}</div>
                            </div>
                            ` : ''}

                            ${event.capacity ? `
                            <div style="background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); grid-column: 1 / -1;">
                                <div style="color: var(--neon-blue); font-size: 0.8rem; margin-bottom: 0.8rem; display: flex; align-items: center; gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    REGISTRATION & CAPACITY
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                                    <div>
                                        <div style="color: rgba(255,255,255,0.9); font-size: 1.3rem; font-weight: 700;">
                                            ${event.registered_count || 0} <span style="color: rgba(255,255,255,0.5); font-size: 1rem; font-weight: 400;">/ ${event.capacity}</span>
                                        </div>
                                        <div style="color: rgba(255,255,255,0.6); font-size: 0.85rem; margin-top: 0.2rem;">
                                            ${event.capacity - (event.registered_count || 0)} spots remaining
                                        </div>
                                    </div>
                                    <div style="background: ${((event.registered_count || 0) / event.capacity) > 0.8 ? 'rgba(255, 0, 60, 0.2)' : 'rgba(10, 255, 10, 0.2)'}; 
                                                color: ${((event.registered_count || 0) / event.capacity) > 0.8 ? 'var(--neon-red)' : 'var(--neon-green)'}; 
                                                padding: 0.4rem 0.8rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600;
                                                border: 1px solid ${((event.registered_count || 0) / event.capacity) > 0.8 ? 'var(--neon-red)' : 'var(--neon-green)'};">
                                        ${((event.registered_count || 0) / event.capacity) > 0.8 ? '🔥 Almost Full' : '✅ Available'}
                                    </div>
                                </div>
                                <!-- Progress Bar -->
                                <div style="width: 100%; height: 8px; background: rgba(255,255,255,0.1); border-radius: 10px; overflow: hidden;">
                                    <div style="width: ${Math.min(((event.registered_count || 0) / event.capacity) * 100, 100)}%; 
                                                height: 100%; 
                                                background: linear-gradient(90deg, var(--neon-blue) 0%, var(--neon-purple) 100%);
                                                transition: width 0.3s ease;"></div>
                                </div>
                            </div>
                            ` : ''}
                        </div>

                        <!-- Action Buttons -->
                        <div style="display: flex; gap: 1rem; justify-content: space-between; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1);">
                            <div style="display: flex; gap: 1rem;">
                                ${event.user_id == userId && (event.user_id !== 1 || event.type_name === 'Custom') ? `
                                    <button class="btn-neon" onclick="editEvent()" style="border-color: var(--neon-purple); color: var(--neon-purple);">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline; vertical-align: middle; margin-right: 0.5rem;">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                        Edit Event
                                    </button>
                                    <button class="btn-neon danger" onclick="deleteEvent()">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline; vertical-align: middle; margin-right: 0.5rem;">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                        Delete
                                    </button>
                                ` : `
                                    <button class="btn-neon" onclick="closeEventDetails()" style="border-color: #555; color: #aaa;">
                                        Close
                                    </button>
                                `}
                            </div>
                            <div>
                                ${!isAdded && event.user_id === 1 ? `
                                    <button class="btn-neon secondary" onclick="addEventFromDetails()">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline; vertical-align: middle; margin-right: 0.5rem;">
                                            <line x1="12" y1="5" x2="12" y2="19"></line>
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                        </svg>
                                        Add to Calendar
                                    </button>
                                ` : isAdded ? `
                                    <button class="btn-neon" style="border-color: var(--neon-green); color: var(--neon-green); cursor: not-allowed;" disabled>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline; vertical-align: middle; margin-right: 0.5rem;">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                        Already Added
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('eventDetailsContent').innerHTML = html;
            document.getElementById('eventDetailsModal').classList.add('active');
        }

        function calculateDuration(startTime, endTime) {
            if (!endTime) return '';
            const start = new Date('2000-01-01 ' + startTime);
            const end = new Date('2000-01-01 ' + endTime);
            const diff = (end - start) / 1000 / 60; // minutes
            const hours = Math.floor(diff / 60);
            const mins = diff % 60;
            if (hours > 0 && mins > 0) return `${hours}h ${mins}m`;
            if (hours > 0) return `${hours}h`;
            return `${mins}m`;
        }

        function closeEventDetails() {
            document.getElementById('eventDetailsModal').classList.remove('active');
        }

        async function addEventFromDetails() {
            // DIRECT REFERENCE: Use the global variable.
            const event = currentDetailEvent;
            if (!event) return;

            // Use the event's actual date, not today's date
            const eventDate = event.event_date;
            
            const formData = new FormData();
            formData.append('action', 'add_to_calendar');
            formData.append('user_id', userId);
            formData.append('event_id', event.id);
            formData.append('scheduled_date', eventDate);
            
            const res = await fetch('api/events.php', { method: 'POST', body: formData });
            const data = await res.json();
            
            if (data.success) {
                closeEventDetails();
                await fetchCalendarEvents();
                renderRecommendedEvents();
            } else {
                alert(data.message || 'Failed to add event');
            }
        }

        /* --- SOCIAL FEATURE FUNCTIONS --- */
        function toggleInbox() {
            document.getElementById('inviteInbox').classList.toggle('active');
        }

        async function fetchInvites() {
            const res = await fetch('api/social.php?action=get_invites');
            const data = await res.json();
            if (data.success) {
                renderInvites(data.invites);
                const badge = document.getElementById('inviteBadge');
                if (data.invites.length > 0) {
                    badge.textContent = data.invites.length;
                    badge.style.display = 'block';
                } else {
                    badge.style.display = 'none';
                }
            }
        }

        function renderInvites(invites) {
            const container = document.getElementById('inviteList');
            if (invites.length === 0) {
                container.innerHTML = `<div style="text-align:center; padding: 2rem; color: #555;"><div style="font-size: 1.5rem; margin-bottom: 0.5rem;">📫</div>NO NEW INVITES</div>`;
                return;
            }
            container.innerHTML = invites.map(i => `
                <div class="invite-item">
                    <div class="invite-user">@${i.sender_name} invited you</div>
                    <div class="invite-event">${i.emoji} ${i.event_title}</div>
                    <div class="invite-msg">"${i.message}"</div>
                    <div class="invite-actions">
                        <button class="btn-approve" onclick="respondInvite(${i.id}, 'approved')">Approve</button>
                        <button class="btn-decline" onclick="respondInvite(${i.id}, 'declined')">Decline</button>
                    </div>
                </div>
            `).join('');
        }

        async function respondInvite(inviteId, status) {
            const formData = new FormData();
            formData.append('action', 'respond_invite');
            formData.append('invite_id', inviteId);
            formData.append('status', status);

            const res = await fetch('api/social.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.success) {
                fetchInvites();
                fetchCalendarEvents();
                alert(data.message);
            }
        }

        async function handleUserSearch(e) {
            const query = e.target.value;
            const results = document.getElementById('userSearchResults');
            if (query.length < 2) {
                results.style.display = 'none';
                return;
            }

            const res = await fetch(`api/social.php?action=search_users&query=${encodeURIComponent(query)}`);
            const data = await res.json();
            if (data.success && data.users.length > 0) {
                results.innerHTML = data.users.map(u => `
                    <div class="search-item" onclick="sendInviteFromSearch('${u.username}')">
                        <div class="avatar">${u.username[0].toUpperCase()}</div>
                        <div>@${u.username}</div>
                    </div>
                `).join('');
                results.style.display = 'block';
            } else {
                results.style.display = 'none';
            }
        }

        async function sendInviteFromSearch(username) {
            document.getElementById('userSearchInput').value = '';
            document.getElementById('userSearchResults').style.display = 'none';
            
            if (currentDetailEvent) {
                sendInvite(username, currentDetailEvent.id);
            } else {
                alert("Select an event first to invite @"+username);
            }
        }

        async function sendInvite(username, eventId) {
            const formData = new FormData();
            formData.append('action', 'send_invite');
            formData.append('username', username);
            formData.append('event_id', eventId);
            formData.append('message', "Let's go together?");

            const res = await fetch('api/social.php', { method: 'POST', body: formData });
            const data = await res.json();
            alert(data.message);
        }

        function openInviteOverlay(e, eventId) {
            e.stopPropagation();
            document.getElementById('inlineInvitePanel').classList.add('active');
            document.getElementById('inlineSearchInput').focus();
        }

        function closeInviteOverlay(e) {
            if (e) e.stopPropagation();
            document.getElementById('inlineInvitePanel').classList.remove('active');
        }

        async function handleInlineSearch(e) {
            const query = e.target.value;
            const results = document.getElementById('inlineSearchResults');
            if (query.length < 2) {
                results.style.display = 'none';
                return;
            }

            const res = await fetch(`api/social.php?action=search_users&query=${encodeURIComponent(query)}`);
            const data = await res.json();
            if (data.success && data.users.length > 0) {
                results.innerHTML = data.users.map(u => `
                    <div class="search-item" style="padding: 0.5rem; border-bottom: 1px solid rgba(255,255,255,0.05);" onclick="sendInviteFromInline('${u.username}')">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <div class="avatar" style="width:20px; height:20px; font-size:0.6rem;">${u.username[0].toUpperCase()}</div>
                            <div style="font-size:0.8rem;">@${u.username}</div>
                        </div>
                    </div>
                `).join('');
                results.style.display = 'block';
            } else {
                results.style.display = 'none';
            }
        }

        function sendInviteFromInline(username) {
            const eventId = currentDetailEvent.id;
            sendInvite(username, eventId);
            closeInviteOverlay();
        }
    </script>
</body>
</html>
