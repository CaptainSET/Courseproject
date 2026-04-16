<?php
require_once 'config/database.php';

// Устанавливаем язык
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
} else {
    $_SESSION['lang'] = 'en';
}
$current_lang = $_SESSION['lang'];

$sliderExhibitions = getSliderExhibitions($pdo, $current_lang);
$popularExhibitions = getPopularExhibitions($pdo, $current_lang);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Historical Museum</title>
    <link rel="stylesheet" href="styles/main.css">
    <script type="text/javascript" src="js/jquery.js"></script>
    <style>
        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <div class="container">
            <div>Historical Museum · Yaroslavl, Dobrohotova, 10</div>
            <a href="#" class="accessibility-link">Accessibility version</a>
            <a href="index.php" class="language-link">Русский</a>
        </div>
    </div>

    <header class="header-main">
        <div class="container">
            <a href="index-en.php" style="text-decoration: none">
                <div class="logo">
                    <div class="logo-img" style="background: #b87333; width: 50px; height: 50px; border-radius: 50%;">
                        <img src="images/logo.png">
                    </div>
                    <span>Museum of Great History</span>
                </div>
            </a>
            <div class="search-area">
                <div class="search-form">
                    <input type="text" placeholder="Search website">
                    <button>Search</button>
                </div>
                <a href="checkout-en.php" class="tickets-link">Book tickets</a>
            </div>
        </div>
    </header>

    <nav class="nav-menu">
        <div class="container">
            <ul class="nav-list">
                <li class="nav-item"><a href="#" class="nav-link">About Museum</a>
                    <ul class="submenu">
                        <li><a href="#">History</a></li>
                        <li><a href="#">Building</a></li>
                        <li><a href="#">Mission</a></li>
                        <li><a href="#">Management</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="poster-en.php" class="nav-link">Exhibitions</a>
                    <ul class="submenu">
                        <li><a href="poster-en.php">All Exhibitions</a></li>
                        <li><a href="#">Permanent</a></li>
                        <li><a href="#">Temporary</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="#" class="nav-link">Collections</a>
                    <ul class="submenu">
                        <li><a href="#">Catalog</a></li>
                        <li><a href="#">Filter by Era</a></li>
                        <li><a href="#">Materials</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="#" class="nav-link">Visitors</a>
                    <ul class="submenu">
                        <li><a href="checkout-en.php">Tickets</a></li>
                        <li><a href="#">Hours</a></li>
                        <li><a href="#">Rules</a></li>
                        <li><a href="#">Map</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="#" class="nav-link">Science & Education</a>
                    <ul class="submenu">
                        <li><a href="#">Lectures</a></li>
                        <li><a href="#">Competitions</a></li>
                        <li><a href="#">Publications</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div id="exhibitionModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div id="modalContent">
                <div class="modal-loading">Loading...</div>
            </div>
        </div>
    </div>

    <section class="slider">
        <div class="container">
            <h2 style="margin-bottom: 24px; color: #3e2b1b;">Featured Exhibitions & Events</h2>
            <div class="slider-grid">
                <?php if (!empty($sliderExhibitions)): ?>
                    <?php foreach ($sliderExhibitions as $exhibition): ?>
                    <div class="slide" onclick="showExhibitionDetails(<?php echo $exhibition['exhib_id']; ?>)">
                        <div class="slide-img">
                            <img src="<?php echo htmlspecialchars($exhibition['exhib_image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($exhibition['exhib_name']); ?>">
                        </div>
                        <h3><?php echo htmlspecialchars($exhibition['exhib_name']); ?></h3>
                        <p><?php echo htmlspecialchars($exhibition['exhib_description']); ?></p>
                        <button class="btn-ticket" onclick="event.stopPropagation(); window.location.href='checkout-en.php?exhib_id=<?php echo $exhibition['exhib_id']; ?>'">
                            Book Ticket
                        </button>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No exhibitions available</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div class="container two-columns">
        <div class="visitors-block">
            <h2>Visitor Information</h2>
            <p><strong>Opening Hours:</strong> Daily 10:00 AM – 7:00 PM, Thu 11:00 AM – 9:00 PM</p>
            <p><strong>Ticket Office</strong> closes 1 hour before closing.</p>
            <p><strong>Ticket Prices:</strong> from 300 RUB, discounted categories available.</p>
            <p><strong>Rules:</strong> Free luggage storage, no flash photography.</p>
            <div class="info-row">
                <a href="#" class="btn-ticket" style="background: #5e2e1c;">Book Guided Tour</a>
                <a href="#" style="color: #8b1e1e; margin-left: 20px; align-self: center;">Map & Directions</a>
            </div>
        </div>
        <div class="news-block">
            <h2 style="color: #5e2e1c;">News</h2>
            <ul class="news-list">
                <li><strong>March 15</strong> — Exhibition "The Romanovs" Opening</li>
                <li><strong>March 10</strong> — Lecture "Archaeology of Moscow Region"</li>
                <li><strong>March 5</strong> — Young Historians Competition</li>
                <li><strong>February 28</strong> — New Acquisitions to Collections</li>
            </ul>
            <a href="#" class="all-news-link">All News →</a>
        </div>
    </div>

    <div class="container">
        <h2 style="margin: 30px 0 20px; color: #3e2b1b;">Popular Exhibitions</h2>
        <div class="exhibitions-grid">
            <?php if (!empty($popularExhibitions)): ?>
                <?php foreach ($popularExhibitions as $exhibition): ?>
                <div class="exhibition-card" onclick="showExhibitionDetails(<?php echo $exhibition['exhib_id']; ?>)">
                    <div class="exhibition-img">
                        <img src="<?php echo htmlspecialchars($exhibition['exhib_image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($exhibition['exhib_name']); ?>">
                    </div>
                    <div class="exhibition-info">
                        <h4><?php echo htmlspecialchars($exhibition['exhib_name']); ?></h4>
                        <p><?php echo htmlspecialchars($exhibition['exhib_description']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No exhibitions available</p>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div>
                    <h4 style="color: #e0b081;">Historical Museum</h4>
                    <p>© 2026, all rights reserved</p>
                    <a href="#" class="map-link">Sitemap</a>
                </div>
                <div>
                    <h4>Newsletter</h4>
                    <div class="subscribe-form">
                        <input type="email" placeholder="Your email">
                        <button>Subscribe</button>
                    </div>
                </div>
                <div>
                    <h4>Follow Us</h4>
                    <div class="social-icons">
                        <div class="social-icon"><a href="#"><img src="images/VK-logo.png" alt="VKontakte"></a></div>
                        <div class="social-icon"><a href="#"><img src="images/Max_logo_2025.png" alt="MAX"></a></div>
                        <div class="social-icon"><a href="#"><img src="images/Odnoklassniki.png" alt="Odnoklassniki"></a></div>
                    </div>
                </div>
            </div>
            <div class="partners">
                <div class="partner-logo"><a href="#"><img src="images/rio.png" alt="Russian Historical Society"></a></div>
                <div class="partner-logo"><a href="#"><img src="images/edu.png" alt="Ministry of Education"></a></div>
                <div class="partner-logo"><a href="#"><img src="images/ivi-ran.png" alt="Institute of World History"></a></div>
            </div>
        </div>
    </footer>

    <script>
    var modal = document.getElementById("exhibitionModal");
    var modalContent = document.getElementById("modalContent");
    var span = document.getElementsByClassName("close-modal")[0];
    
    span.onclick = function() {
        modal.style.display = "none";
    }
    
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
    
    function closeModal() {
        modal.style.display = "none";
    }
    
    function showExhibitionDetails(exhibitionId) {
        var currentLang = 'en';
        
        modal.style.display = "block";
        modalContent.innerHTML = '<div class="modal-loading">Loading...</div>';
        
        $.ajax({
            url: 'handlers/get_exhibition_details.php',
            type: 'GET',
            data: { 
                id: exhibitionId,
                lang: currentLang 
            },
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    var html = '<img src="' + data.image_path + '" alt="' + data.name + '" class="modal-image">';
                    html += '<h2 class="modal-title">' + data.name + '</h2>';
                    html += '<div class="modal-description">' + data.description_long + '</div>';
                    html += '<div class="modal-buttons">';
                    html += '<a href="checkout-en.php?exhib_id=' + data.id + '" class="modal-btn modal-btn-buy">Book Tickets</a>';
                    html += '<button class="modal-btn modal-btn-close" onclick="closeModal()">Close</button>';
                    html += '</div>';
                    modalContent.innerHTML = html;
                } else {
                    modalContent.innerHTML = '<div class="modal-loading">Error loading data</div>';
                }
            },
            error: function() {
                modalContent.innerHTML = '<div class="modal-loading">Error loading data</div>';
            }
        });
    }
    
    $(document).on('click', '.btn-ticket', function(event) {
        event.stopPropagation();
    });
    </script>
</body>
</html>