<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get user information
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Altiora - Find Your Flight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="landing.css">
</head>
 <body style="background-image: url('images/backgrounds/landing-bg.svg'); background-size: cover; background-position: center;">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="landing.php">
                <img src="images/altiora-logo-blue.png" alt="Altiora Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="landing.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Flights</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Destinations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Deals</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="user-welcome">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
                    <div class="dropdown ms-2">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                            <li><a class="dropdown-item" href="#">My Bookings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Discover Your Next Adventure</h1>
            <p>Find and book flights to your dream destinations with Altiora</p>
        </div>
    </section>

    <!-- Flight Search Form -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="flight-search">
                    <form id="flightSearchForm" action="search_flights.php" method="GET">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="departureAirport" class="form-label">From</label>
                                <select class="form-select" id="departureAirport" name="departure" required>
                                    <option value="" selected disabled>Select departure airport</option>
                                    <option value="JFK">New York (JFK)</option>
                                    <option value="LAX">Los Angeles (LAX)</option>
                                    <option value="ORD">Chicago (ORD)</option>
                                    <option value="MIA">Miami (MIA)</option>
                                    <option value="DFW">Dallas (DFW)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="arrivalAirport" class="form-label">To</label>
                                <select class="form-select" id="arrivalAirport" name="arrival" required>
                                    <option value="" selected disabled>Select arrival airport</option>
                                    <option value="JFK">New York (JFK)</option>
                                    <option value="LAX">Los Angeles (LAX)</option>
                                    <option value="ORD">Chicago (ORD)</option>
                                    <option value="MIA">Miami (MIA)</option>
                                    <option value="DFW">Dallas (DFW)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="departureDate" class="form-label">Departure Date</label>
                                <input type="date" class="form-control" id="departureDate" name="departure_date" required>
                            </div>
                            <div class="col-md-4">
                                <label for="returnDate" class="form-label">Return Date</label>
                                <input type="date" class="form-control" id="returnDate" name="return_date">
                            </div>
                            <div class="col-md-4">
                                <label for="passengers" class="form-label">Passengers</label>
                                <select class="form-select" id="passengers" name="passengers">
                                    <option value="1">1 Passenger</option>
                                    <option value="2">2 Passengers</option>
                                    <option value="3">3 Passengers</option>
                                    <option value="4">4 Passengers</option>
                                    <option value="5">5+ Passengers</option>
                                </select>
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Search Flights</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Destinations -->
    <section class="featured-destinations">
        <div class="container">
            <div class="section-title">
                <h2>Popular Destinations</h2>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="destination-card">
                        <img src="https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="New York">
                        <div class="card-body">
                            <h5 class="card-title">New York</h5>
                            <p class="card-text">Experience the vibrant culture and iconic landmarks of the Big Apple.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">From $299</span>
                                <a href="#" class="btn btn-primary btn-sm">Explore</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="destination-card">
                        <img src="https://images.unsplash.com/photo-1501464295968-7ffb32d2b4e1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Los Angeles">
                        <div class="card-body">
                            <h5 class="card-title">Los Angeles</h5>
                            <p class="card-text">Discover the glamour of Hollywood and beautiful beaches of LA.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">From $349</span>
                                <a href="#" class="btn btn-primary btn-sm">Explore</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="destination-card">
                        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Miami">
                        <div class="card-body">
                            <h5 class="card-title">Miami</h5>
                            <p class="card-text">Enjoy the sunshine, vibrant nightlife, and beautiful beaches of Miami.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">From $279</span>
                                <a href="#" class="btn btn-primary btn-sm">Explore</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Altiora Airways</h5>
                    <p>We don't just fly. We lift stories into the sky.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Destinations</a></li>
                        <li><a href="#">Flight Schedule</a></li>
                        <li><a href="#">Travel Guides</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Support</h5>
                    <ul>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Contact</h5>
                    <ul>
                        <li><i class="fas fa-map-marker-alt me-2"></i> 123 Airport Road, Skyville</li>
                        <li><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope me-2"></i> info@altiora.com</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2024 Altiora Airways. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Set minimum date for departure and return date inputs
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('departureDate').setAttribute('min', today);
            document.getElementById('returnDate').setAttribute('min', today);
            
            // Update return date min value when departure date changes
            document.getElementById('departureDate').addEventListener('change', function() {
                document.getElementById('returnDate').setAttribute('min', this.value);
            });
            
            // Prevent selecting same airport for departure and arrival
            document.getElementById('departureAirport').addEventListener('change', function() {
                const arrivalSelect = document.getElementById('arrivalAirport');
                const options = arrivalSelect.options;
                
                for (let i = 0; i < options.length; i++) {
                    if (options[i].value === this.value) {
                        options[i].disabled = true;
                    } else {
                        options[i].disabled = false;
                    }
                }
            });
        });
    </script>
</body>
</html>