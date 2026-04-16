<?php
require_once 'config/database.php';
$allExhibitions = getAllExhibitions($pdo);
$typeFilter = isset($_GET['type']) ? $_GET['type'] : 'all';
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'default';
$filteredExhibitions = $allExhibitions;
if ($typeFilter !== 'all') {
}

if ($sortBy === 'name_asc') {
    usort($filteredExhibitions, function($a, $b) {
        return strcmp($a['exhib_name'], $b['exhib_name']);
    });
} elseif ($sortBy === 'name_desc') {
    usort($filteredExhibitions, function($a, $b) {
        return strcmp($b['exhib_name'], $a['exhib_name']);
    });
}
$_SESSION['lang'] = 'en';
$current_lang = 'en';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exhibitions - Historical Museum</title>
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/sub.css">
    <script type="text/javascript" src="js/jquery.js"></script>
    <script src="js/en.js"></script>
</head>
<body>
    <div class="top-bar">
        <div class="container">
            <div>Historical Museum · Yaroslavl, Dobrohotova, 10</div>
            <a href="#" class="accessibility-link">Accessibility version</a>
            <a href="poster.php" class="language-link">Русский</a>
        </div>
    </div>

    <header class="header-main">
        <div class="container">
            <a href="index-en.php" style="text-decoration: none">
                <div class="logo">
                    <div class="logo-img" style="background: #b87333; width: 50px; height: 50px; border-radius: 50%;">
                        <img src = "images/logo.png">
                    </div>
                    <span>Museum of Great History</span>
                </div>
            </a>
            <div class="search-area">
                <div class="search-form">
                    <input type="text" id="searchInput" placeholder="Search exhibitions...">
                    <button onclick="searchExhibitions()">Search</button>
                </div>
                <a href="checkout-en.php" class="tickets-link">Book tickets</a>
            </div>
        </div>
    </header>

    <nav class="nav-menu">
        <div class="container">
            <ul class="nav-list">
                <li class="nav-item"><a href="index-en.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="#" class="nav-link">About Museum</a>
                    <ul class="submenu">
                        <li><a href="#">History</a></li>
                        <li><a href="#">Building</a></li>
                        <li><a href="#">Mission</a></li>
                        <li><a href="#">Management</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="poster-en.php" class="nav-link" style="background: #5e3a2a;">Exhibitions</a>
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

    <div class="breadcrumbs">
        <div class="container">
            <a href="index-en.php">Home</a> › <span>Exhibitions</span>
        </div>
    </div>

    <div id="exhibitionModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div id="modalContent">
                <div class="modal-loading">Loading...</div>
            </div>
        </div>
    </div>

    <div class="container">
        <h1 class="page-title">All Exhibitions</h1>
        
        <div class="filter-bar">
            <div class="filter-group">
                <label>Sort by:</label>
                <select id="sortSelect" class="filter-select" onchange="applyFilters()">
                    <option value="default" <?php echo $sortBy == 'default' ? 'selected' : ''; ?>>Default</option>
                    <option value="name_asc" <?php echo $sortBy == 'name_asc' ? 'selected' : ''; ?>>Name (A-Z)</option>
                    <option value="name_desc" <?php echo $sortBy == 'name_desc' ? 'selected' : ''; ?>>Name (Z-A)</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Show:</label>
                <select id="perPageSelect" class="filter-select">
                    <option value="6">6 exhibitions</option>
                    <option value="9">9 exhibitions</option>
                    <option value="12">12 exhibitions</option>
                    <option value="all">All exhibitions</option>
                </select>
            </div>
        </div>

        <div id="exhibitionsGrid" class="event-grid">
        </div>
        
        <div id="pagination" class="pagination"></div>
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
                        <div class="social-icon">
                            <a href="#">
                                <img src="images/VK-logo.png" alt="VKontakte">
                            </a>
                        </div>
                        <div class="social-icon">
                            <a href="#">
                                <img src="images/Max_logo_2025.png" alt="MAX">
                            </a>
                        </div>
                        <div class="social-icon">
                            <a href="#">
                                <img src="images/Odnoklassniki.png" alt="Odnoklassniki">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="partners">
                <div class="partner-logo">
                    <a href="#">
                        <img src="images/rio.png" alt="Russian Historical Society">
                    </a>
                </div>
                <div class="partner-logo">
                    <a href="#">
                        <img src="images/edu.png" alt="Ministry of Education of the Russian Federation">
                    </a>
                </div>
                <div class="partner-logo">
                    <a href="#">
                        <img src="images/ivi-ran.png" alt="Institute of World History">
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const exhibitionsData = <?php echo json_encode($filteredExhibitions); ?>;
        let currentPage = 1;
        let itemsPerPage = 9;
        
        function displayExhibitions() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const perPageSelect = document.getElementById('perPageSelect');
            itemsPerPage = perPageSelect.value === 'all' ? exhibitionsData.length : parseInt(perPageSelect.value);
            
            let filteredData = exhibitionsData.filter(exhibition => 
                exhibition.exhib_name.toLowerCase().includes(searchTerm) ||
                exhibition.exhib_description.toLowerCase().includes(searchTerm)
            );
            
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedData = filteredData.slice(startIndex, endIndex);
            
            const grid = document.getElementById('exhibitionsGrid');
            
            if (paginatedData.length === 0) {
                grid.innerHTML = '<div class="no-results">No results found</div>';
                document.getElementById('pagination').innerHTML = '';
                return;
            }
            
            let html = '';
            paginatedData.forEach(exhibition => {
                const shortDesc = exhibition.exhib_description.length > 100 ? 
                    exhibition.exhib_description.substring(0, 100) + '...' : 
                    exhibition.exhib_description;
                
                html += `
                    <div class="event-card" onclick="showExhibitionDetails(${exhibition.exhib_id})">
                        <div class="event-img">
                            <img src="${exhibition.exhib_image_path}" alt="${exhibition.exhib_name}">
                        </div>
                        <div class="event-content">
                            <span class="event-type">Exhibition</span>
                            <h3 class="event-title">${escapeHtml(exhibition.exhib_name)}</h3>
                            <div class="event-description">${escapeHtml(shortDesc)}</div>
                            <button class="btn-buy" onclick="event.stopPropagation(); window.location.href='checkout-en.php?exhib_id=${exhibition.exhib_id}'">
                                Book Tickets
                            </button>
                        </div>
                    </div>
                `;
            });
            
            grid.innerHTML = html;
            
            displayPagination(filteredData.length);
        }
        
        function displayPagination(totalItems) {
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const paginationDiv = document.getElementById('pagination');
            
            if (totalPages <= 1) {
                paginationDiv.innerHTML = '';
                return;
            }
            
            let html = '';
            
            if (currentPage > 1) {
                html += `<a href="#" onclick="changePage(${currentPage - 1}); return false;">« Previous</a>`;
            }
            
            for (let i = 1; i <= totalPages; i++) {
                if (i === currentPage) {
                    html += `<span class="active">${i}</span>`;
                } else {
                    html += `<a href="#" onclick="changePage(${i}); return false;">${i}</a>`;
                }
            }
            
            if (currentPage < totalPages) {
                html += `<a href="#" onclick="changePage(${currentPage + 1}); return false;">Next »</a>`;
            }
            
            paginationDiv.innerHTML = html;
        }
        
        function changePage(page) {
            currentPage = page;
            displayExhibitions();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        function applyFilters() {
            const sortBy = document.getElementById('sortSelect').value;
            const url = new URL(window.location.href);
            url.searchParams.set('sort', sortBy);
            window.location.href = url.toString();
        }
        
        function searchExhibitions() {
            currentPage = 1;
            displayExhibitions();
        }
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

    var modal = document.getElementById('exhibitionModal');
    var modalContent = document.getElementById('modalContent');
    var span = document.getElementsByClassName('close-modal')[0];
        
        function showExhibitionDetails(exhibitionId) {
    modal.style.display = "block";
    modalContent.innerHTML = '<div class="modal-loading">Loading...</div>';
    
    $.ajax({
        url: 'handlers/get_exhibition_details.php',
        type: 'GET',
        data: { 
            id: exhibitionId,
            lang: 'en' 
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
        
        function closeModal() {
            document.getElementById('exhibitionModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('exhibitionModal');
            if (event.target == modal) {
                closeModal();
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const closeBtn = document.querySelector('.close-modal');
            if (closeBtn) {
                closeBtn.onclick = closeModal;
            }
            
            displayExhibitions();
            
            document.getElementById('perPageSelect').addEventListener('change', function() {
                currentPage = 1;
                displayExhibitions();
            });
            
            document.getElementById('searchInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchExhibitions();
                }
            });
        });
    </script>
</body>
</html>