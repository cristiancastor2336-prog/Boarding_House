document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mainNav = document.getElementById('mainNav');

    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            mainNav.classList.toggle('active');
        });
    }

    document.addEventListener('click', function(event) {
        if (mainNav && !mainNav.contains(event.target) && !mobileMenuBtn.contains(event.target)) {
            mainNav.classList.remove('active');
        }
    });

    function initializeMap() {
        const mapElement = document.getElementById('map');
        if (!mapElement) return;
        
        const properties = window.propertiesData || [];
        const tenantBalance = window.tenantBalance || 0;
        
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

        var map = L.map('map', {
            zoomControl: true,
            scrollWheelZoom: false, 
            dragging: false,
            tap: false,
            keyboard: false,
            doubleClickZoom: false,
            boxZoom: false
        }).setView([firstLat, firstLng], 14);

        map.scrollWheelZoom.disable();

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

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var redIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        var markers = [];

        propertiesWithCoords.forEach(function(prop) {
            var lat = parseFloat(prop.latitude);
            var lng = parseFloat(prop.longitude);
            
            var propertyBalance = parseFloat(prop.property_balance || 0);
            var totalBalance = parseFloat(prop.total_balance || 0);
            var canPay = (totalBalance >= 1.00 && propertyBalance > 0);
            
            var marker = L.marker([lat, lng], {
                icon: redIcon,
                riseOnHover: true
            }).addTo(map);

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            marker.bindTooltip(escapeHtml(prop.title), {
                permanent: true,
                direction: 'top',
                offset: [0, -20],
                opacity: 0.9
            }).openTooltip();

            // // Create popup content
            // const popupContent = `
            //     <div class="popup-title">${escapeHtml(prop.title)}</div>
            //     <div class="popup-location">${escapeHtml(prop.location || '')}</div>
            //     <div class="popup-price">₱${parseInt(prop.price || 0).toLocaleString('en-US')}/mo</div>
            //     <div class="popup-balance">
            //         <strong>Balance:</strong> ₱${propertyBalance.toFixed(2)}
            //     </div>
            //     ${canPay ? `
            //         <button class="popup-pay-btn" 
            //                 data-id="${prop.property_addid || ''}" 
            //                 data-title="${escapeHtml(prop.title)}" 
            //                 data-balance="${propertyBalance}">
            //             Pay Now
            //         </button>
            //     ` : ''}
            //     <a href="inquiry.php?id=${prop.property_addid || ''}" class="popup-inquiry-btn">
            //         View Details
            //     </a>
            // `;

            // // Bind popup
            // marker.bindPopup(popupContent);

            // // Add click event for payment button in popup
            // marker.on('popupopen', function() {
            //     const popup = marker.getPopup();
            //     const popupElement = popup.getElement();
            //     const payBtn = popupElement.querySelector('.popup-pay-btn');
                
            //     if (payBtn) {
            //         payBtn.addEventListener('click', function() {
            //             const roomStatusId = this.getAttribute('data-id');
            //             const title = this.getAttribute('data-title');
            //             const balance = parseFloat(this.getAttribute('data-balance'));
                        
            //             // Open payment modal
            //             openPaymentModal(roomStatusId, title, balance);
            //         });
            //     }
            // });

            // markers.push(marker);
        });

        if (markers.length > 0) {
            var group = new L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.1));
        }
    }

    if (window.propertiesData && window.propertiesData.length > 0) {
        initializeMap();
    }

    const feedbackModal = document.getElementById('feedbackModal');
    const closeFeedbackBtn = document.getElementById('closeModal');
    const feedbackForm = document.getElementById('feedbackForm');

    document.querySelectorAll('.open-feedback-modal').forEach(button => {
        button.addEventListener('click', function() {
            const propertyId = this.getAttribute('data-property-id');
            const landlordId = this.getAttribute('data-landlord-id');

            document.getElementById('modalPropertyId').value = propertyId;
            document.getElementById('modalLandlordId').value = landlordId;

            feedbackModal.style.display = 'block';
        });
    });

    if (closeFeedbackBtn) {
        closeFeedbackBtn.addEventListener('click', function() {
            feedbackModal.style.display = 'none';
        });
    }

    window.addEventListener('click', function(event) {
        if (event.target === feedbackModal) {
            feedbackModal.style.display = 'none';
        }
    });

    const paymentModal = document.getElementById('paymentModal');
    const closePaymentBtn = document.getElementById('closePaymentModal');
    const paymentAmountInput = document.getElementById('paymentAmount');
    const btnPayFull = document.getElementById('btnPayFull');
    const btnPayMinimum = document.getElementById('btnPayMinimum');
    const btnPayHalf = document.getElementById('btnPayHalf');
    const dueDateWarning = document.getElementById('dueDateWarning');
    const partialPaymentNote = document.getElementById('partialPaymentNote');

    let currentPropertyBalance = 0;
    let isDueDate = false;

    function openPaymentModal(roomStatusId, title, balance) {
        currentPropertyBalance = balance;
        isDueDate = false;

        document.getElementById('paymentRoomStatusId').value = roomStatusId;
        document.getElementById('paymentPropertyTitle').textContent = title;
        document.getElementById('paymentPropertyBalance').textContent =
            '₱' + currentPropertyBalance.toFixed(2);

        paymentAmountInput.max = currentPropertyBalance;
        paymentAmountInput.value = '';

        dueDateWarning.style.display = 'none';
        partialPaymentNote.style.display = 'block';
        paymentAmountInput.readOnly = false;
        paymentAmountInput.min = 1.00;

        paymentModal.style.display = 'block';
    }

    if (closePaymentBtn) {
        closePaymentBtn.addEventListener('click', function() {
            paymentModal.style.display = 'none';
        });
    }

    window.addEventListener('click', function(event) {
        if (event.target === paymentModal) {
            paymentModal.style.display = 'none';
        }
    });

    document.querySelectorAll('.pay-btn:not(.disabled)').forEach(button => {
        button.addEventListener('click', function() {
            const data = this.dataset;
            currentPropertyBalance = parseFloat(data.balance);
            isDueDate = data.isDueDate === '1';

            document.getElementById('paymentRoomStatusId').value = data.id;
            document.getElementById('paymentPropertyTitle').textContent = data.title;
            document.getElementById('paymentPropertyBalance').textContent =
                '₱' + currentPropertyBalance.toFixed(2);

            paymentAmountInput.max = currentPropertyBalance;
            paymentAmountInput.value = '';

            if (isDueDate) {
                dueDateWarning.style.display = 'block';
                partialPaymentNote.style.display = 'none';
                paymentAmountInput.value = currentPropertyBalance.toFixed(2);
                paymentAmountInput.readOnly = true;
                paymentAmountInput.min = currentPropertyBalance;
            } else {
                dueDateWarning.style.display = 'none';
                partialPaymentNote.style.display = 'block';
                paymentAmountInput.readOnly = false;
                paymentAmountInput.min = 1.00;
            }

            paymentModal.style.display = 'block';
        });
    });

    if (btnPayFull) {
        btnPayFull.addEventListener('click', function() {
            if (!isDueDate) {
                paymentAmountInput.value = currentPropertyBalance.toFixed(2);
            }
        });
    }

    if (btnPayMinimum) {
        btnPayMinimum.addEventListener('click', function() {
            if (!isDueDate) {
                const minAmount = Math.min(1.00, currentPropertyBalance);
                paymentAmountInput.value = minAmount.toFixed(2);
            }
        });
    }

    if (btnPayHalf) {
        btnPayHalf.addEventListener('click', function() {
            if (!isDueDate) {
                const halfAmount = currentPropertyBalance / 2;
                paymentAmountInput.value = halfAmount.toFixed(2);
            }
        });
    }

    if (document.getElementById('paymentForm')) {
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            const paymentAmount = parseFloat(paymentAmountInput.value);
            const totalBalance = window.tenantBalance || 0;

            if (paymentAmount <= 0) {
                e.preventDefault();
                alert('Payment amount must be greater than zero.');
                return;
            }

            if (paymentAmount > currentPropertyBalance) {
                e.preventDefault();
                alert('Payment amount cannot exceed your remaining balance for this property.');
                return;
            }

            if (paymentAmount > totalBalance) {
                e.preventDefault();
                alert('Payment amount exceeds your available total balance.');
                return;
            }

            if (isDueDate && Math.abs(paymentAmount - currentPropertyBalance) > 0.01) {
                e.preventDefault();
                alert('Full payment is required as the due date has been reached.');
                return;
            }

            if (!isDueDate && paymentAmount < 1.00) {
                e.preventDefault();
                alert('Minimum payment amount is ₱1.00.');
                return;
            }
        });
    }
});

// ang perfect nga map sa dalom

// document.addEventListener('DOMContentLoaded', function() {
//     // Mobile menu toggle
//     const mobileMenuBtn = document.getElementById('mobileMenuBtn');
//     const mainNav = document.getElementById('mainNav');

//     if (mobileMenuBtn) {
//         mobileMenuBtn.addEventListener('click', function() {
//             mainNav.classList.toggle('active');
//         });
//     }

//     // Close mobile menu when clicking outside
//     document.addEventListener('click', function(event) {
//         if (mainNav && !mainNav.contains(event.target) && !mobileMenuBtn.contains(event.target)) {
//             mainNav.classList.remove('active');
//         }
//     });

//     // Initialize Map - Now using data from window object
//     function initializeMap() {
//         const mapElement = document.getElementById('map');
//         if (!mapElement) return;
        
//         // Get properties data from global variable
//         const properties = window.propertiesData || [];
//         const tenantBalance = window.tenantBalance || 0;
        
//         // Filter properties with coordinates
//         const propertiesWithCoords = properties.filter(prop => 
//             prop.latitude && prop.longitude && 
//             prop.latitude !== '' && prop.longitude !== ''
//         );
        
//         if (propertiesWithCoords.length === 0) {
//             console.log("No properties with coordinates found");
//             return;
//         }
        
//         // Create map centered on first property or default location
//         let firstLat = 11.0525; // Default to Lambunao
//         let firstLng = 122.4750;
        
//         if (propertiesWithCoords.length > 0) {
//             firstLat = parseFloat(propertiesWithCoords[0].latitude);
//             firstLng = parseFloat(propertiesWithCoords[0].longitude);
//         }

//         var map = L.map('map', {
//             zoomControl: true,
//             scrollWheelZoom: false, // Disable scroll wheel zoom
//             dragging: true,
//             tap: true,
//             keyboard: true,
//             doubleClickZoom: true,
//             boxZoom: true
//         }).setView([firstLat, firstLng], 14);

//         // Enable zoom only with Ctrl key
//         map.scrollWheelZoom.disable();

//         map.on('focus', function() {
//             map.scrollWheelZoom.enable();
//         });

//         map.on('blur', function() {
//             map.scrollWheelZoom.disable();
//         });

//         // Re-enable zoom with Ctrl key
//         map.on('keypress', function(e) {
//             if (e.originalEvent.ctrlKey) {
//                 map.scrollWheelZoom.enable();
//             } else {
//                 map.scrollWheelZoom.disable();
//             }
//         });

//         // Add OpenStreetMap tiles
//         L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
//             attribution: '&copy; OpenStreetMap contributors'
//         }).addTo(map);

//         // Custom RED icon for all properties
//         var redIcon = L.icon({
//             iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
//             shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
//             iconSize: [25, 41],
//             iconAnchor: [12, 41],
//             popupAnchor: [1, -34],
//             shadowSize: [41, 41]
//         });

//         // Store markers
//         var markers = [];

//         // Add markers for each property with coordinates
//         propertiesWithCoords.forEach(function(prop) {
//             var lat = parseFloat(prop.latitude);
//             var lng = parseFloat(prop.longitude);
            
//             var propertyBalance = parseFloat(prop.property_balance || 0);
//             var totalBalance = parseFloat(prop.total_balance || 0);
//             var canPay = (totalBalance >= 1.00 && propertyBalance > 0);
            
//             // Create marker with RED icon only
//             var marker = L.marker([lat, lng], {
//                 icon: redIcon,
//                 riseOnHover: true
//             }).addTo(map);

//             // Escape HTML for tooltip
//             function escapeHtml(text) {
//                 const div = document.createElement('div');
//                 div.textContent = text;
//                 return div.innerHTML;
//             }

//             // Add tooltip with property title
//             marker.bindTooltip(escapeHtml(prop.title), {
//                 permanent: true,
//                 direction: 'top',
//                 offset: [0, -20],
//                 opacity: 0.9
//             }).openTooltip();

//             // Create popup content
//             const popupContent = `
//                 <div class="popup-title">${escapeHtml(prop.title)}</div>
//                 <div class="popup-location">${escapeHtml(prop.location || '')}</div>
//                 <div class="popup-price">₱${parseInt(prop.price || 0).toLocaleString('en-US')}/mo</div>
//                 <div class="popup-balance">
//                     <strong>Balance:</strong> ₱${propertyBalance.toFixed(2)}
//                 </div>
//                 ${canPay ? `
//                     <button class="popup-pay-btn" 
//                             data-id="${prop.property_addid || ''}" 
//                             data-title="${escapeHtml(prop.title)}" 
//                             data-balance="${propertyBalance}">
//                         Pay Now
//                     </button>
//                 ` : ''}
//                 <a href="inquiry.php?id=${prop.property_addid || ''}" class="popup-inquiry-btn">
//                     View Details
//                 </a>
//             `;

//             // Bind popup
//             marker.bindPopup(popupContent);

//             // Add click event for payment button in popup
//             marker.on('popupopen', function() {
//                 const popup = marker.getPopup();
//                 const popupElement = popup.getElement();
//                 const payBtn = popupElement.querySelector('.popup-pay-btn');
                
//                 if (payBtn) {
//                     payBtn.addEventListener('click', function() {
//                         const roomStatusId = this.getAttribute('data-id');
//                         const title = this.getAttribute('data-title');
//                         const balance = parseFloat(this.getAttribute('data-balance'));
                        
//                         // Open payment modal
//                         openPaymentModal(roomStatusId, title, balance);
//                     });
//                 }
//             });

//             markers.push(marker);
//         });

//         // Fit bounds to show all markers
//         if (markers.length > 0) {
//             var group = new L.featureGroup(markers);
//             map.fitBounds(group.getBounds().pad(0.1));
//         }
//     }

//     // Initialize map if properties are available
//     if (window.propertiesData && window.propertiesData.length > 0) {
//         initializeMap();
//     }

//     // Feedback Modal
//     const feedbackModal = document.getElementById('feedbackModal');
//     const closeFeedbackBtn = document.getElementById('closeModal');
//     const feedbackForm = document.getElementById('feedbackForm');

//     // Handle all feedback buttons
//     document.querySelectorAll('.open-feedback-modal').forEach(button => {
//         button.addEventListener('click', function() {
//             const propertyId = this.getAttribute('data-property-id');
//             const landlordId = this.getAttribute('data-landlord-id');

//             // Set the property and landlord IDs in the form
//             document.getElementById('modalPropertyId').value = propertyId;
//             document.getElementById('modalLandlordId').value = landlordId;

//             // Show the modal
//             feedbackModal.style.display = 'block';
//         });
//     });

//     // Close Feedback Modal
//     if (closeFeedbackBtn) {
//         closeFeedbackBtn.addEventListener('click', function() {
//             feedbackModal.style.display = 'none';
//         });
//     }

//     // Close feedback modal when clicking outside
//     window.addEventListener('click', function(event) {
//         if (event.target === feedbackModal) {
//             feedbackModal.style.display = 'none';
//         }
//     });

//     // Payment Modal
//     const paymentModal = document.getElementById('paymentModal');
//     const closePaymentBtn = document.getElementById('closePaymentModal');
//     const paymentAmountInput = document.getElementById('paymentAmount');
//     const btnPayFull = document.getElementById('btnPayFull');
//     const btnPayMinimum = document.getElementById('btnPayMinimum');
//     const btnPayHalf = document.getElementById('btnPayHalf');
//     const dueDateWarning = document.getElementById('dueDateWarning');
//     const partialPaymentNote = document.getElementById('partialPaymentNote');

//     let currentPropertyBalance = 0;
//     let isDueDate = false;

//     // Function to open payment modal
//     function openPaymentModal(roomStatusId, title, balance) {
//         currentPropertyBalance = balance;
//         // For map, we don't have due date info, so default to false
//         isDueDate = false;

//         // Set modal values
//         document.getElementById('paymentRoomStatusId').value = roomStatusId;
//         document.getElementById('paymentPropertyTitle').textContent = title;
//         document.getElementById('paymentPropertyBalance').textContent =
//             '₱' + currentPropertyBalance.toFixed(2);

//         // Set max value for input
//         paymentAmountInput.max = currentPropertyBalance;
//         paymentAmountInput.value = '';

//         // Show/hide due date warning
//         dueDateWarning.style.display = 'none';
//         partialPaymentNote.style.display = 'block';
//         paymentAmountInput.readOnly = false;
//         paymentAmountInput.min = 1.00;

//         paymentModal.style.display = 'block';
//     }

//     // Close Payment Modal
//     if (closePaymentBtn) {
//         closePaymentBtn.addEventListener('click', function() {
//             paymentModal.style.display = 'none';
//         });
//     }

//     // Close modal when clicking outside
//     window.addEventListener('click', function(event) {
//         if (event.target === paymentModal) {
//             paymentModal.style.display = 'none';
//         }
//     });

//     // Pay Now button click (from table)
//     document.querySelectorAll('.pay-btn:not(.disabled)').forEach(button => {
//         button.addEventListener('click', function() {
//             const data = this.dataset;
//             currentPropertyBalance = parseFloat(data.balance);
//             isDueDate = data.isDueDate === '1';

//             // Set modal values
//             document.getElementById('paymentRoomStatusId').value = data.id;
//             document.getElementById('paymentPropertyTitle').textContent = data.title;
//             document.getElementById('paymentPropertyBalance').textContent =
//                 '₱' + currentPropertyBalance.toFixed(2);

//             // Set max value for input
//             paymentAmountInput.max = currentPropertyBalance;
//             paymentAmountInput.value = '';

//             // Show/hide due date warning
//             if (isDueDate) {
//                 dueDateWarning.style.display = 'block';
//                 partialPaymentNote.style.display = 'none';
//                 paymentAmountInput.value = currentPropertyBalance.toFixed(2);
//                 paymentAmountInput.readOnly = true;
//                 paymentAmountInput.min = currentPropertyBalance;
//             } else {
//                 dueDateWarning.style.display = 'none';
//                 partialPaymentNote.style.display = 'block';
//                 paymentAmountInput.readOnly = false;
//                 paymentAmountInput.min = 1.00;
//             }

//             paymentModal.style.display = 'block';
//         });
//     });

//     // Pay Full Amount button
//     if (btnPayFull) {
//         btnPayFull.addEventListener('click', function() {
//             if (!isDueDate) {
//                 paymentAmountInput.value = currentPropertyBalance.toFixed(2);
//             }
//         });
//     }

//     // Pay Minimum (₱1.00) button
//     if (btnPayMinimum) {
//         btnPayMinimum.addEventListener('click', function() {
//             if (!isDueDate) {
//                 const minAmount = Math.min(1.00, currentPropertyBalance);
//                 paymentAmountInput.value = minAmount.toFixed(2);
//             }
//         });
//     }

//     // Pay Half button
//     if (btnPayHalf) {
//         btnPayHalf.addEventListener('click', function() {
//             if (!isDueDate) {
//                 const halfAmount = currentPropertyBalance / 2;
//                 paymentAmountInput.value = halfAmount.toFixed(2);
//             }
//         });
//     }

//     // Validate payment amount on form submit
//     if (document.getElementById('paymentForm')) {
//         document.getElementById('paymentForm').addEventListener('submit', function(e) {
//             const paymentAmount = parseFloat(paymentAmountInput.value);
//             const totalBalance = window.tenantBalance || 0;

//             if (paymentAmount <= 0) {
//                 e.preventDefault();
//                 alert('Payment amount must be greater than zero.');
//                 return;
//             }

//             if (paymentAmount > currentPropertyBalance) {
//                 e.preventDefault();
//                 alert('Payment amount cannot exceed your remaining balance for this property.');
//                 return;
//             }

//             if (paymentAmount > totalBalance) {
//                 e.preventDefault();
//                 alert('Payment amount exceeds your available total balance.');
//                 return;
//             }

//             // If it's due date, require full payment
//             if (isDueDate && Math.abs(paymentAmount - currentPropertyBalance) > 0.01) {
//                 e.preventDefault();
//                 alert('Full payment is required as the due date has been reached.');
//                 return;
//             }

//             // Minimum payment is ₱1.00 for non-due dates
//             if (!isDueDate && paymentAmount < 1.00) {
//                 e.preventDefault();
//                 alert('Minimum payment amount is ₱1.00.');
//                 return;
//             }
//         });
//     }
// });



