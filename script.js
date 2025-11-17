// Mengambil elemen header
const header = document.querySelector('[data-header]');

// Fungsi untuk mengubah warna header saat di-scroll
window.addEventListener('scroll', function() {
    // Jika halaman di-scroll lebih dari 50px
    if (window.scrollY > 50) {
        header.classList.add('active'); // Tambahkan class 'active'
    } else {
        header.classList.remove('active'); // Hapus class 'active' jika scroll ke atas
    }
});

// Product quantity functionality
const quantityControls = document.querySelectorAll('.quantity-controls');

quantityControls.forEach(control => {
  const minusBtn = control.querySelector('.minus');
  const plusBtn = control.querySelector('.plus');
  const quantitySpan = control.querySelector('.quantity');
  const cartBadge = document.querySelector('.cart-badge');
  
  let quantity = parseInt(quantitySpan.textContent) || 0;

  minusBtn.addEventListener('click', () => {
    if (quantity > 0) {
      quantity--;
      quantitySpan.textContent = quantity;
      
      // Update cart badge
      let currentCartCount = parseInt(cartBadge.textContent) || 0;
      if (currentCartCount > 0) {
        cartBadge.textContent = currentCartCount - 1;
      }
    }
  });

  plusBtn.addEventListener('click', () => {
    quantity++;
    quantitySpan.textContent = quantity;
    
    // Update cart badge
    let currentCartCount = parseInt(cartBadge.textContent) || 0;
    cartBadge.textContent = currentCartCount + 1;
  });
});

// Update cart count in navbar
function updateCartCount(change) {
  const cartCount = document.querySelector('.cart-badge');
  let currentCount = parseInt(cartCount.textContent) || 0;
  currentCount += change;
  cartCount.textContent = currentCount;
  
  // Save cart count to localStorage
  localStorage.setItem('cartCount', currentCount);
}

// Load cart count from localStorage on page load
document.addEventListener('DOMContentLoaded', () => {
  const cartCount = document.querySelector('.cart-badge');
  const savedCount = localStorage.getItem('cartCount');
  if (savedCount) {
    cartCount.textContent = savedCount;
  }
});

// Notification function
function showNotification(message, type = 'success') {
  const notification = document.createElement('div');
  notification.className = `notification ${type}`;
  notification.textContent = message;
  
  document.body.appendChild(notification);
  
  // Add styles for notification
  const style = document.createElement('style');
  style.textContent = `
    .notification {
      position: fixed;
      bottom: 20px;
      right: 20px;
      padding: 15px 25px;
      border-radius: 5px;
      color: white;
      font-weight: 500;
      z-index: 1000;
      animation: slideIn 0.3s ease-out;
    }
    
    .notification.success {
      background: #4CAF50;
    }
    
    .notification.error {
      background: #f44336;
    }
    
    @keyframes slideIn {
      from {
        transform: translateX(100%);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }
  `;
  document.head.appendChild(style);
  
  // Remove notification after 3 seconds
  setTimeout(() => {
    notification.remove();
  }, 3000);
}

// Add CSS for quantity animation
const style = document.createElement('style');
style.textContent = `
  .quantity.bump {
    animation: bump 300ms ease-out;
  }
  
  @keyframes bump {
    0% {
      transform: scale(1);
    }
    10% {
      transform: scale(0.9);
    }
    30% {
      transform: scale(1.1);
    }
    50% {
      transform: scale(1.15);
    }
    100% {
      transform: scale(1);
    }
  }
`;
document.head.appendChild(style);

// Category navigation functionality
const categoriesContainer = document.querySelector('.categories-container');
const leftArrow = document.querySelector('.left-arrow');
const rightArrow = document.querySelector('.right-arrow');

// Calculate the width to scroll (width of one category card)
const scrollAmount = categoriesContainer.querySelector('.category-card').offsetWidth;

// Handle left arrow click
leftArrow.addEventListener('click', () => {
  categoriesContainer.scrollBy({
    left: -scrollAmount,
    behavior: 'smooth'
  });
});

// Handle right arrow click
rightArrow.addEventListener('click', () => {
  categoriesContainer.scrollBy({
    left: scrollAmount,
    behavior: 'smooth'
  });
});

// Update arrow visibility based on scroll position
categoriesContainer.addEventListener('scroll', () => {
  const maxScroll = categoriesContainer.scrollWidth - categoriesContainer.clientWidth;
  
  // Show/hide left arrow
  if (categoriesContainer.scrollLeft > 0) {
    leftArrow.style.opacity = '1';
  } else {
    leftArrow.style.opacity = '0.5';
  }
  
  // Show/hide right arrow
  if (categoriesContainer.scrollLeft < maxScroll) {
    rightArrow.style.opacity = '1';
  } else {
    rightArrow.style.opacity = '0.5';
  }
});

// Load Modal Content
async function loadModalContent() {
    try {
        const response = await fetch('booking-modal.html');
        const html = await response.text();
        document.getElementById('modalContainer').innerHTML = html;
        initializeBookingModal();
    } catch (error) {
        console.error('Error loading modal content:', error);
    }
}

// Update Cart Count
function updateCartCount() {
    const cartBadge = document.querySelector('.cart-badge');
    let currentCount = parseInt(cartBadge.textContent) || 0;
    cartBadge.textContent = currentCount + 1;
    
    // Add animation
    cartBadge.classList.add('animate__animated', 'animate__bounceIn');
    setTimeout(() => {
        cartBadge.classList.remove('animate__animated', 'animate__bounceIn');
    }, 1000);
}

// Initialize Booking Modal
function initializeBookingModal() {
    const bookingModal = document.getElementById('bookingModal');
    const serviceNameInput = document.getElementById('serviceName');
    const submitBookingBtn = document.getElementById('submitBooking');
    const dateInput = document.getElementById('bookingDate');

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    dateInput.min = today;

    // Set service name when booking button is clicked
    document.querySelectorAll('[data-bs-target="#bookingModal"]').forEach(button => {
        button.addEventListener('click', function() {
            const serviceName = this.getAttribute('data-service');
            serviceNameInput.value = serviceName;
        });
    });

    // Handle form submission
    submitBookingBtn.addEventListener('click', async function() {
        const form = document.getElementById('bookingForm');
        if (form.checkValidity()) {
            // Get form data
            const formData = {
                service: serviceNameInput.value,
                petName: document.getElementById('petName').value,
                petType: document.getElementById('petType').value,
                date: document.getElementById('bookingDate').value,
                time: document.getElementById('bookingTime').value,
                notes: document.getElementById('notes').value
            };

            try {
                // 1. Get service_id from server
                const serviceIdRes = await fetch('get_service_id.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name: formData.service })
                });
                const serviceIdData = await serviceIdRes.json();
                if (!serviceIdData.success) {
                    alert('Service not found!');
                    return;
                }
                const service_id = serviceIdData.service_id;

                // 2. Simpan booking ke tabel bookings
                const bookingRes = await fetch('save_booking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        service_id: service_id,
                        petName: formData.petName,
                        petType: formData.petType,
                        date: formData.date,
                        time: formData.time,
                        notes: formData.notes
                    })
                });
                const bookingData = await bookingRes.json();
                if (!bookingData.success) {
                    alert('Gagal menyimpan booking: ' + (bookingData.message || 'Unknown error'));
                    return;
                }

                // 3. Tambahkan service ke cart (quantity 1)
                const cartRes = await fetch('update_cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `service_id=${encodeURIComponent(service_id)}&quantity=1`
                });
                const cartData = await cartRes.json();
                if (cartData.success) {
                    // Update cart badge
                    const cartBadge = document.querySelector('.cart-badge');
                    if (cartBadge && cartData.cart_count !== undefined) {
                        cartBadge.textContent = cartData.cart_count;
                    }
                    alert('Booking berhasil! Layanan masuk ke cart dan data booking tersimpan.');
                    // Close modal and reset form
                    const modal = bootstrap.Modal.getInstance(bookingModal);
                    modal.hide();
                    form.reset();
                } else {
                    alert('Booking tersimpan, tapi gagal menambah ke cart: ' + (cartData.message || 'Unknown error'));
                }
            } catch (err) {
                alert('Error processing booking: ' + err);
            }
        } else {
            // Trigger HTML5 validation
            form.reportValidity();
        }
    });

    // Time slot validation
    const timeInput = document.getElementById('bookingTime');
    timeInput.addEventListener('change', function() {
        const selectedTime = this.value;
        const [hours, minutes] = selectedTime.split(':');
        const selectedDate = new Date();
        selectedDate.setHours(hours, minutes);

        const businessStart = new Date();
        businessStart.setHours(9, 0); // 9:00 AM

        const businessEnd = new Date();
        businessEnd.setHours(17, 0); // 5:00 PM

        if (selectedDate < businessStart || selectedDate > businessEnd) {
            alert('Please select a time between 9:00 AM and 5:00 PM');
            this.value = '';
        }
    });
}

// Load modal content when the page loads
document.addEventListener('DOMContentLoaded', loadModalContent);

// Testimonial Swipe Functionality
document.addEventListener('DOMContentLoaded', function() {
  const testimonialContainer = document.querySelector('.testimonial-container');
  const leftArrow = document.querySelector('.enam .left-arrow');
  const rightArrow = document.querySelector('.enam .right-arrow');

  if (testimonialContainer && leftArrow && rightArrow) {
    const scrollAmount = 300; // Adjust this value based on your card width

    leftArrow.addEventListener('click', () => {
      testimonialContainer.scrollBy({
        left: -scrollAmount,
        behavior: 'smooth'
      });
    });

    rightArrow.addEventListener('click', () => {
      testimonialContainer.scrollBy({
        left: scrollAmount,
        behavior: 'smooth'
      });
    });

    // Optional: Hide arrows when reaching the start/end
    testimonialContainer.addEventListener('scroll', () => {
      const isAtStart = testimonialContainer.scrollLeft === 0;
      const isAtEnd = testimonialContainer.scrollLeft + testimonialContainer.clientWidth >= testimonialContainer.scrollWidth;

      leftArrow.style.opacity = isAtStart ? '0.5' : '1';
      rightArrow.style.opacity = isAtEnd ? '0.5' : '1';
    });
  }
});

// Cart functionality
// let cart = [];
// const cartBtn = document.querySelector('.cart-btn');
// const cartDropdown = document.querySelector('.cart-dropdown');
// const cartItems = document.querySelector('.cart-items');
// const cartBadge = document.querySelector('.cart-badge');
// const totalAmount = document.querySelector('.total-amount');

// Toggle cart dropdown
// if (cartBtn && cartDropdown) {
//   cartBtn.addEventListener('click', () => {
//     cartDropdown.classList.toggle('active');
//   });
// }

// Close cart when clicking outside
// document.addEventListener('click', (e) => {
//   if (cartBtn && cartDropdown && !cartBtn.contains(e.target) && !cartDropdown.contains(e.target)) {
//     cartDropdown.classList.remove('active');
//   }
// });

// Add to cart function
// function addToCart(product) {
//   const existingItem = cart.find(item => item.id === product.id);
//   if (existingItem) {
//     existingItem.quantity++;
//   } else {
//     cart.push({
//       id: product.id,
//       name: product.name,
//       price: product.price,
//       image: product.image,
//       quantity: 1
//     });
//   }
//   updateCart();
// }

// Remove from cart function
// function removeFromCart(productId) {
//   const existingItem = cart.find(item => item.id === productId);
//   if (existingItem) {
//     if (existingItem.quantity > 1) {
//       existingItem.quantity--;
//     } else {
//       cart = cart.filter(item => item.id !== productId);
//     }
//   }
//   updateCart();
// }

// Update cart display
// function updateCart() {
//   // Update cart items
//   if (cartItems) {
//     cartItems.innerHTML = cart.map(item => `
//       <div class="cart-item">
//         <img src="${item.image}" alt="${item.name}">
//         <div class="cart-item-details">
//           <div class="cart-item-title">${item.name}</div>
//           <div class="cart-item-price">Rp ${item.price.toLocaleString()}</div>
//           <div class="cart-item-quantity">
//             <button onclick="removeFromCart(${item.id})">-</button>
//             <span>${item.quantity}</span>
//             <button onclick="addToCart(${JSON.stringify(item)})">+</button>
//           </div>
//         </div>
//       </div>
//     `).join('');
//   }
//   // Update cart badge
//   if (cartBadge) {
//     const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
//     cartBadge.textContent = totalItems;
//   }
//   // Update total amount
//   if (totalAmount) {
//     const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
//     totalAmount.textContent = `Rp ${total.toLocaleString()}`;
//   }
// }

// Add click event listeners to all add to cart buttons
// document.querySelectorAll('.add-to-cart-btn').forEach(button => {
//   button.addEventListener('click', (e) => {
//     const productCard = e.target.closest('.product-card');
//     const product = {
//       id: productCard.dataset.id,
//       name: productCard.querySelector('.card-title').textContent,
//       price: parseFloat(productCard.dataset.price),
//       image: productCard.querySelector('.card-banner img').src
//     };
//     addToCart(product);
//   });
// });

// Quantity control functionality
document.querySelectorAll('.quantity-btn').forEach(button => {
  button.addEventListener('click', function() {
    const quantityElement = this.parentElement.querySelector('.quantity');
    const currentQuantity = parseInt(quantityElement.textContent);
    const cartBadge = document.querySelector('.cart-badge');
    const currentCartCount = parseInt(cartBadge.textContent);

    if (this.classList.contains('decrease')) {
      if (currentQuantity > 1) {
        quantityElement.textContent = currentQuantity - 1;
        // Decrease cart badge
        cartBadge.textContent = Math.max(0, currentCartCount - 1);
      }
    } else if (this.classList.contains('increase')) {
      quantityElement.textContent = currentQuantity + 1;
      // Increase cart badge
      cartBadge.textContent = currentCartCount + 1;
    }
  });
});
