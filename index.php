<?php
// Fetch public events from database
require_once 'db.php';

$db = new Database();
$conn = $db->connect();

// Get all future events
$sql = "SELECT e.*, et.name as type_name, et.color as type_color 
        FROM events e 
        JOIN event_types et ON e.type_id = et.id 
        WHERE e.event_date >= CURDATE() 
        AND e.user_id = 1 
        AND et.name != 'Custom'
        ORDER BY e.event_date ASC, e.start_time ASC
        LIMIT 50";

$result = $conn->query($sql);
$allEvents = [];
while($row = $result->fetch_assoc()) {
    $allEvents[] = $row;
}
$conn->close();

// Convert to JSON for JavaScript
$eventsJSON = json_encode($allEvents);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">
    <title>ChronoSphere - Discover Experiences That Matter</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="homepage.css">
</head>
<body>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-background-overlay"></div>
        <div class="hero-content">
            <div class="hero-badge">✨ Your Event Universe Awaits</div>
            <h1 class="hero-title">Discover Experiences<br><span class="neon-text-blue">That Matter</span></h1>
            <p class="hero-subtitle">Immerse yourself in concerts, workshops, film screenings, and exhibitions.<br>Choose what inspires you and create unforgettable memories.</p>
            <div class="hero-cta">
                <button class="btn-neon btn-primary" onclick="scrollToCategories()">
                    <span>Explore Events</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
                <a href="login.php" class="btn-neon secondary">
                    <span>Sign In</span>
                </a>
            </div>
        </div>
        <div class="hero-decoration"></div>
        <div class="hero-particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
    </section>

    <!-- Event Categories Section -->
    <section class="categories-section" id="categories">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Choose Your <span class="neon-text-blue">Experience</span></h2>
                <p class="section-subtitle">Select a category to explore curated events tailored for you</p>
            </div>
            
            <div class="category-grid">
                <div class="category-card" data-category="concerts" onclick="filterEvents('concerts')">
                    <div class="category-glow"></div>
                    <div class="category-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 18V5l12-2v13"></path>
                            <circle cx="6" cy="18" r="3"></circle>
                            <circle cx="18" cy="16" r="3"></circle>
                        </svg>
                    </div>
                    <h3>Concerts</h3>
                    <p>Live music experiences</p>
                    <div class="category-count">3 Events</div>
                </div>

                <div class="category-card" data-category="workshops" onclick="filterEvents('workshops')">
                    <div class="category-glow"></div>
                    <div class="category-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                    </div>
                    <h3>Workshops</h3>
                    <p>Learn and create together</p>
                    <div class="category-count">3 Events</div>
                </div>

                <div class="category-card" data-category="film" onclick="filterEvents('film')">
                    <div class="category-glow"></div>
                    <div class="category-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"></rect>
                            <line x1="7" y1="2" x2="7" y2="22"></line>
                            <line x1="17" y1="2" x2="17" y2="22"></line>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <line x1="2" y1="7" x2="7" y2="7"></line>
                            <line x1="2" y1="17" x2="7" y2="17"></line>
                            <line x1="17" y1="17" x2="22" y2="17"></line>
                            <line x1="17" y1="7" x2="22" y2="7"></line>
                        </svg>
                    </div>
                    <h3>Film Screenings</h3>
                    <p>Cinema and storytelling</p>
                    <div class="category-count">3 Events</div>
                </div>

                <div class="category-card" data-category="exhibitions" onclick="filterEvents('exhibitions')">
                    <div class="category-glow"></div>
                    <div class="category-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                    </div>
                    <h3>Exhibitions</h3>
                    <p>Art and culture showcases</p>
                    <div class="category-count">3 Events</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Events Section -->
    <section class="featured-events-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Featured <span class="neon-text-blue">Events</span></h2>
                <p class="section-subtitle" id="categoryLabel">Showing all events</p>
            </div>
            
            <div class="featured-events-grid" id="eventsGrid">
                <!-- Events will be dynamically inserted here -->
            </div>
        </div>
    </section>

    <!-- Why Attend Section -->
    <section class="why-attend-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Why Attend <span class="neon-text-blue">Events?</span></h2>
                <p class="section-subtitle">Discover the benefits of joining our community</p>
            </div>
            
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon-wrapper">
                        <div class="benefit-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                    </div>
                    <h3>Social Experience</h3>
                    <p>Connect with like-minded people and build meaningful relationships through shared experiences</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon-wrapper">
                        <div class="benefit-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg>
                        </div>
                    </div>
                    <h3>Learn & Grow</h3>
                    <p>Expand your knowledge and develop new skills through hands-on workshops and experiences</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon-wrapper">
                        <div class="benefit-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                            </svg>
                        </div>
                    </div>
                    <h3>Entertainment</h3>
                    <p>Enjoy unique moments and create lasting memories with every unforgettable experience</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="homepage-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <p class="neon-text-blue" style="font-family: var(--font-heading); font-size: 1.8rem; margin-bottom: 0.5rem;">ChronoSphere</p>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Bend time to your will.</p>
                </div>
                <div class="footer-links">
                    <a href="login.php" class="footer-link">Sign In</a>
                    <span class="footer-divider">•</span>
                    <a href="signup.php" class="footer-link">Register</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2026 ChronoSphere. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Real event data from database
        const allEvents = <?php echo $eventsJSON; ?>;
        
        // Transform events to match expected format
        const sampleEvents = allEvents.map(event => {
            const eventDate = new Date(event.event_date);
            const categoryMap = {
                'Concert': 'concerts',
                'Workshop': 'workshops',
                'Film': 'film',
                'Exhibition': 'exhibitions'
            };
            
            return {
                id: event.id,
                title: event.title,
                date: eventDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),
                location: event.description || 'TBA',
                category: categoryMap[event.type_name] || 'concerts',
                type_name: event.type_name,
                image: getEventImage(event),
                description: event.description || event.title,
                emoji: event.emoji,
                event_date: event.event_date,
                start_time: event.start_time
            };
        });
        
        function getEventImage(event) {
            // Curated high-quality aesthetic images
            const images = {
                'Concert': [
                    'https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?w=800&q=80', // Crowd lights
                    'https://images.unsplash.com/photo-1501612766622-27883714c809?w=800&q=80', // Guitarist
                    'https://images.unsplash.com/photo-1493225255756-d9584f8606e9?w=800&q=80', // Surfing crowd
                    'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?w=800&q=80', // Club neon
                    'https://images.unsplash.com/photo-1459749411177-d4a414c55cca?w=800&q=80'  // Acoustic
                ],
                'Workshop': [
                    'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&q=80', // Team working
                    'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&q=80', // Conference
                    'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800&q=80', // Class
                    'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&q=80', // Modern workspace
                    'https://images.unsplash.com/photo-1544531586-fde5298cdd40?w=800&q=80'  // Art workshop
                ],
                'Film': [
                    'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=800&q=80', // Theater seats
                    'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=800&q=80', // Projector
                    'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=800&q=80', // Movie reel
                    'https://images.unsplash.com/photo-1517604931442-7105376f2611?w=800&q=80', // Popcorn
                    'https://images.unsplash.com/photo-1478720568477-152d9b164e63?w=800&q=80'  // Film strip
                ],
                'Exhibition': [
                    'https://images.unsplash.com/photo-1531058020387-3be344556be6?w=800&q=80', // Abstract art
                    'https://images.unsplash.com/photo-1518998053901-5348d3969105?w=800&q=80', // Gallery
                    'https://images.unsplash.com/photo-1563089145-599997674d42?w=800&q=80', // Neon art
                    'https://images.unsplash.com/photo-1545989253-02cc26577f88?w=800&q=80', // Museum
                    'https://images.unsplash.com/photo-1507608869274-2c33013d7bfa?w=800&q=80'  // Modern art
                ]
            };
            
            // Fallback for Custom or unknown types
            const defaults = [
               'https://images.unsplash.com/photo-1514525253440-b393452e8d26?w=800&q=80',
               'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&q=80',
               'https://images.unsplash.com/photo-1505236858219-8359eb29e329?w=800&q=80'
            ];
            
            const type = event.type_name;
            const collection = images[type] || defaults;
            
            // Deterministic selection based on ID
            // If ID is available use it, otherwise use random
            const id = event.id || Math.floor(Math.random() * 100); 
            const index = id % collection.length;
            
            return collection[index];
        }

        let currentCategory = 'all';

        // Initialize events on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCategoryCounts();
            renderEvents('all');
        });

        // Update category counts dynamically
        function updateCategoryCounts() {
            const counts = {
                'concerts': sampleEvents.filter(e => e.category === 'concerts').length,
                'workshops': sampleEvents.filter(e => e.category === 'workshops').length,
                'film': sampleEvents.filter(e => e.category === 'film').length,
                'exhibitions': sampleEvents.filter(e => e.category === 'exhibitions').length
            };

            document.querySelectorAll('.category-card').forEach(card => {
                const category = card.dataset.category;
                const countEl = card.querySelector('.category-count');
                if (countEl && counts[category] !== undefined) {
                    countEl.textContent = `${counts[category]} Events`;
                }
            });
        }

        function scrollToCategories() {
            document.getElementById('categories').scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        }

        function filterEvents(category) {
            currentCategory = category;
            
            // Update active state on category cards
            document.querySelectorAll('.category-card').forEach(card => {
                card.classList.remove('active');
            });
            document.querySelector(`[data-category="${category}"]`).classList.add('active');
            
            // Update label
            const categoryNames = {
                'concerts': 'Concerts',
                'workshops': 'Workshops',
                'film': 'Film Screenings',
                'exhibitions': 'Exhibitions'
            };
            document.getElementById('categoryLabel').textContent = `Showing ${categoryNames[category]}`;
            
            // Render filtered events with animation
            renderEvents(category);
        }

        function renderEvents(category) {
            const grid = document.getElementById('eventsGrid');
            
            // Fade out
            grid.style.opacity = '0';
            
            setTimeout(() => {
                // Filter events
                const filteredEvents = category === 'all' 
                    ? sampleEvents 
                    : sampleEvents.filter(event => event.category === category);
                
                // Generate HTML
                grid.innerHTML = filteredEvents.map(event => {
                    const isGradient = event.image.startsWith('linear-gradient');
                    
                    let imageContent;
                    if (isGradient) {
                        imageContent = `<div class="event-image" style="background: ${event.image};">`;
                    } else {
                        imageContent = `
                        <div class="event-image" style="background-color: #1a1a2e;">
                            <img src="${event.image}" 
                                 alt="${event.title}" 
                                 style="width: 100%; height: 100%; object-fit: cover; position: absolute; top:0; left:0; z-index: 0;"
                                 onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?w=800&q=80';">
                        `;
                    }
                    
                    return `
                    <div class="event-card-home" data-category="${event.category}">
                        ${imageContent}
                            <div class="event-overlay" style="z-index: 1;"></div>
                            <span class="category-tag ${event.category}" style="z-index: 2;">${getCategoryLabel(event.category)}</span>
                        </div>
                        <div class="event-info">
                            <h3 class="event-title">${event.title}</h3>
                            <p class="event-description">${event.description}</p>
                            <div class="event-meta">
                                <span class="event-date">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    ${event.date}
                                </span>
                                <span class="event-location">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    ${event.location}
                                </span>
                            </div>
                            <button class="btn-neon btn-small" onclick="window.location.href='login.php'">
                                <span>View Details</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </button>
                        </div>
                    </div>
                `}).join('');
                
                // Fade in
                setTimeout(() => {
                    grid.style.opacity = '1';
                }, 50);
            }, 300);
        }

        function getCategoryLabel(category) {
            const labels = {
                'concerts': 'Concert',
                'workshops': 'Workshop',
                'film': 'Film',
                'exhibitions': 'Exhibition'
            };
            return labels[category] || category;
        }
    </script>
</body>
</html>
