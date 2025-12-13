// dashboard.js
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mainNav = document.getElementById('mainNav');

    // Mobile menu toggle
    if (mobileMenuBtn && mainNav) {
        mobileMenuBtn.addEventListener('click', function() {
            mainNav.classList.toggle('active');
            const icon = mobileMenuBtn.querySelector('i');
            if (mainNav.classList.contains('active')) {
                icon.classList.remove('bx-menu');
                icon.classList.add('bx-x');
            } else {
                icon.classList.remove('bx-x');
                icon.classList.add('bx-menu');
            }
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!mainNav.contains(event.target) && !mobileMenuBtn.contains(event.target)) {
                mainNav.classList.remove('active');
                const icon = mobileMenuBtn.querySelector('i');
                icon.classList.remove('bx-x');
                icon.classList.add('bx-menu');
            }
        });
    }

    // Initialize the map (EXACTLY LIKE RENTAL PAGE)
    function initializeMap() {
        const mapElement = document.getElementById('map');
        if (!mapElement) return;
        
        const properties = window.propertiesData || [];
        
        const propertiesWithCoords = properties.filter(prop => 
            prop.latitude && prop.longitude && 
            prop.latitude !== '' && prop.longitude !== ''
        );
        
        if (propertiesWithCoords.length === 0) {
            console.log("No properties with coordinates found");
            return;
        }
        
        let firstLat = 11.0525; 
        let firstLng = 122.4750;
        
        if (propertiesWithCoords.length > 0) {
            firstLat = parseFloat(propertiesWithCoords[0].latitude);
            firstLng = parseFloat(propertiesWithCoords[0].longitude);
        }

        // EXACT SAME MAP CONFIGURATION AS RENTAL PAGE
        var map = L.map('map', {
            zoomControl: true,
            scrollWheelZoom: false, 
            dragging: false,
            tap: false,
            keyboard: false,
            doubleClickZoom: false,
            boxZoom: false
        }).setView([firstLat, firstLng], 14);

        // Disable scroll wheel zoom by default (same as rental)
        map.scrollWheelZoom.disable();

        // Enable scroll wheel only when focused (same as rental)
        map.on('focus', function() {
            map.scrollWheelZoom.enable();
        });

        map.on('blur', function() {
            map.scrollWheelZoom.disable();
        });

        map.on('keypress', function(e) {
            if (e.originalEvent.ctrlKey) {
                map.scrollWheelZoom.enable();
            } else {
                map.scrollWheelZoom.disable();
            }
        });

        // Add OpenStreetMap tiles (same as rental)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // EXACT SAME ICON AS RENTAL PAGE
        var redIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        var markers = [];

        // EXACT SAME MARKER CREATION LOGIC AS RENTAL PAGE
        propertiesWithCoords.forEach(function(property) {
            var lat = parseFloat(property.latitude);
            var lng = parseFloat(property.longitude);
            
            var marker = L.marker([lat, lng], {
                icon: redIcon,
                riseOnHover: true
            }).addTo(map);

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            // PERMANENT TOOLTIP (same as rental)
            marker.bindTooltip(escapeHtml(property.title), {
                permanent: true,
                direction: 'top',
                offset: [0, -20],
                opacity: 0.9
            }).openTooltip();

            // Helper function to format price (for dashboard only)
            function formatPrice(price) {
                return parseInt(price).toLocaleString('en-US');
            }

            // SIMPLIFIED POPUP CONTENT (similar structure to rental)
            var popupContent = `
                <div class="popup-title">${escapeHtml(property.title)}</div>
                <div class="popup-location">${escapeHtml(property.location)}</div>
                <div class="popup-price">₱${formatPrice(property.price)}/mo</div>
                <a href="inquiry.php?id=${parseInt(property.property_addid)}" class="popup-inquiry-btn">
                    Inquire Now
                </a>
            `;

            // Bind popup (same as rental)
            marker.bindPopup(popupContent);

            markers.push(marker);
        });

        console.log("Markers created:", markers.length);

        // EXACT SAME BOUNDS LOGIC AS RENTAL PAGE
        if (markers.length > 0) {
            var group = new L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.1));
        }
        
        // Set bounds restrictions (same as rental but adjusted for dashboard)
        var maxBounds = L.latLngBounds(
            L.latLng(11.00, 122.40),
            L.latLng(11.10, 122.55)
        );

        map.setMaxBounds(maxBounds);
        map.setMinZoom(12);
        map.setMaxZoom(18);

        map.on('drag', function() {
            map.panInsideBounds(maxBounds, { animate: false });
        });
    }

    // Initialize map if properties are available (same as rental)
    if (window.propertiesData && window.propertiesData.length > 0) {
        initializeMap();
    }

    // Carousel functionality (dashboard specific - keep as is)
    const carousels = document.querySelectorAll('.property-carousel');

    carousels.forEach(carousel => {
        const imagesContainer = carousel.querySelector('.carousel-images');
        const slides = carousel.querySelectorAll('.carousel-slide');
        const prevBtn = carousel.querySelector('.prev-btn');
        const nextBtn = carousel.querySelector('.next-btn');
        const indicators = carousel.querySelectorAll('.carousel-indicator');

        if (!imagesContainer || !prevBtn || !nextBtn) return;

        let currentIndex = 0;
        const totalSlides = slides.length;

        function updateCarousel() {
            imagesContainer.style.transform = `translateX(-${currentIndex * 100}%)`;

            indicators.forEach((indicator, index) => {
                if (index === currentIndex) {
                    indicator.classList.add('active');
                } else {
                    indicator.classList.remove('active');
                }
            });
        }

        nextBtn.addEventListener('click', function() {
            currentIndex = (currentIndex + 1) % totalSlides;
            updateCarousel();
        });

        prevBtn.addEventListener('click', function() {
            currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
            updateCarousel();
        });

        indicators.forEach(indicator => {
            indicator.addEventListener('click', function() {
                currentIndex = parseInt(this.getAttribute('data-index'));
                updateCarousel();
            });
        });

        if (totalSlides > 1) {
            setInterval(() => {
                currentIndex = (currentIndex + 1) % totalSlides;
                updateCarousel();
            }, 5000);
        }
    });

    // Properties grid scrolling (dashboard specific - keep as is)
    const propertiesGrid = document.getElementById('propertiesGrid');
    const prevButton = document.querySelector('.scroll-nav.prev');
    const nextButton = document.querySelector('.scroll-nav.next');

    if (propertiesGrid && propertiesGrid.classList.contains('scrollable') && prevButton && nextButton) {
        prevButton.classList.remove('hidden');
        nextButton.classList.remove('hidden');

        const scrollStep = 330;

        prevButton.addEventListener('click', function() {
            propertiesGrid.scrollBy({
                left: -scrollStep,
                behavior: 'smooth'
            });
        });

        nextButton.addEventListener('click', function() {
            propertiesGrid.scrollBy({
                left: scrollStep,
                behavior: 'smooth'
            });
        });

        propertiesGrid.addEventListener('scroll', function() {
            if (propertiesGrid.scrollLeft <= 10) {
                prevButton.classList.add('hidden');
            } else {
                prevButton.classList.remove('hidden');
            }

            if (propertiesGrid.scrollLeft + propertiesGrid.clientWidth >= propertiesGrid.scrollWidth - 10) {
                nextButton.classList.add('hidden');
            } else {
                nextButton.classList.remove('hidden');
            }
        });

        if (propertiesGrid.scrollLeft <= 10) {
            prevButton.classList.add('hidden');
        }
    }
});