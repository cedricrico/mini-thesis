<?php
session_start();
require_once 'config/database.php';
require_once 'classes/Flight.php';
require_once 'classes/Airport.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get user information
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User';

// Initialize variables
$flights = [];
$error_message = '';
$search_performed = false;

// Process search form
if (isset($_GET['departure']) && isset($_GET['arrival']) && isset($_GET['departure_date'])) {
    $search_performed = true;
    
    // Get search parameters
    $departure_airport = $_GET['departure'];
    $arrival_airport = $_GET['arrival'];
    $departure_date = $_GET['departure_date'];
    $passengers = isset($_GET['passengers']) ? (int)$_GET['passengers'] : 1;
    
    // Validate inputs
    if ($departure_airport === $arrival_airport) {
        $error_message = 'Departure and arrival airports cannot be the same.';
    } else {
        // Use Flight class to search for flights
        $flight = new Flight();
        $flights = $flight->searchFlights($departure_airport, $arrival_airport, $departure_date, $passengers);
        
        if (count($flights) === 0) {
            $error_message = 'No flights found matching your search criteria.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Altiora - Flight Search Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="search_flights.css">
</head>
<body style="background-image: url('images/backgrounds/search-flights-bg.svg'); background-size: cover; background-position: center;">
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
                        <a class="nav-link" href="landing.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Flights</a>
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
                    <a href="logout.php" class="btn btn-outline-primary">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Search Results Section -->
    <section class="search-results">
        <div class="container">
            <?php if ($search_performed): ?>
                <div class="search-header">
                    <h2>Flight Search Results</h2>
                    <div class="search-details">
                        <div class="search-detail">
                            <i class="fas fa-plane-departure"></i>
                            <span>From: <?php echo htmlspecialchars($_GET['departure']); ?></span>
                        </div>
                        <div class="search-detail">
                            <i class="fas fa-plane-arrival"></i>
                            <span>To: <?php echo htmlspecialchars($_GET['arrival']); ?></span>
                        </div>
                        <div class="search-detail">
                            <i class="far fa-calendar-alt"></i>
                            <span>Date: <?php echo htmlspecialchars($_GET['departure_date']); ?></span>
                        </div>
                        <div class="search-detail">
                            <i class="fas fa-user"></i>
                            <span>Passengers: <?php echo htmlspecialchars(isset($_GET['passengers']) ? $_GET['passengers'] : '1'); ?></span>
                        </div>
                    </div>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div class="no-results">
                        <i class="fas fa-search"></i>
                        <h3><?php echo $error_message; ?></h3>
                        <p>Please try different search criteria or dates.</p>
                        <div class="back-to-search">
                            <a href="landing.php" class="btn btn-primary">Back to Search</a>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($flights as $flight): ?>
                        <div class="flight-card">
                            <div class="flight-header">
                                <div class="airline-info">
                                    <div class="airline-logo">
                                        <i class="fas fa-plane"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0"><?php echo htmlspecialchars($flight['airline_name']); ?></h5>
                                        <small class="text-muted"><?php echo htmlspecialchars($flight['flight_number']); ?></small>
                                    </div>
                                </div>
                                <div class="flight-price">
                                    <div class="price-amount">$<?php echo htmlspecialchars(number_format($flight['price'], 2)); ?></div>
                                    <div class="price-text">per passenger</div>
                                </div>
                            </div>
                            <div class="flight-details">
                                <div class="flight-route">
                                    <div class="text-center">
                                        <div class="airport-code"><?php echo htmlspecialchars($flight['departure_code']); ?></div>
                                        <div class="city-name"><?php echo htmlspecialchars($flight['departure_city']); ?></div>
                                        <div class="flight-time">
                                            <div class="flight-time-value"><?php echo htmlspecialchars(date('H:i', strtotime($flight['departure_time']))); ?></div>
                                            <div class="flight-date"><?php echo htmlspecialchars(date('M d, Y', strtotime($flight['departure_date']))); ?></div>
                                        </div>
                                    </div>
                                    <div class="flight-line"></div>
                                    <div class="text-center">
                                        <div class="airport-code"><?php echo htmlspecialchars($flight['arrival_code']); ?></div>
                                        <div class="city-name"><?php echo htmlspecialchars($flight['arrival_city']); ?></div>
                                        <div class="flight-time">
                                            <div class="flight-time-value"><?php echo htmlspecialchars(date('H:i', strtotime($flight['arrival_time']))); ?></div>
                                            <div class="flight-date"><?php echo htmlspecialchars(date('M d, Y', strtotime($flight['arrival_date']))); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                // Calculate flight duration
                                $departure = new DateTime($flight['departure_date'] . ' ' . $flight['departure_time']);
                                $arrival = new DateTime($flight['arrival_date'] . ' ' . $flight['arrival_time']);
                                $duration = $departure->diff($arrival);
                                $duration_text = '';
                                
                                if ($duration->h > 0) {
                                    $duration_text .= $duration->h . 'h ';
                                }
                                if ($duration->i > 0) {
                                    $duration_text .= $duration->i . 'm';
                                }
                            ?>
                            <div class="flight-duration">
                                <i class="far fa-clock"></i> Duration: <?php echo $duration_text; ?>
                            </div>
                            <div class="flight-actions">
                                <div class="flight-info">
                                    <div class="info-item">
                                        <i class="fas fa-plane"></i>
                                        <span><?php echo htmlspecialchars($flight['aircraft_type']); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-chair"></i>
                                        <span><?php echo htmlspecialchars($flight['available_seats']); ?> seats available</span>
                                    </div>
                                </div>
                                <a href="#" class="btn btn-primary btn-book">Book Now</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>No Search Performed</h3>
                    <p>Please go back to the home page and search for flights.</p>
                    <div class="back-to-search">
                        <a href="landing.php" class="btn btn-primary">Back to Search</a>
                    </div>
                </div>
            <?php endif; ?>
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
</body>
</html>