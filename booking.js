document.addEventListener('DOMContentLoaded', function() {
    // Service selection functionality
    const serviceOptions = document.querySelectorAll('.service-option');
    const serviceNameInput = document.getElementById('serviceName');
    const bookingForm = document.getElementById('bookingForm');
    const dateInput = document.getElementById('bookingDate');

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    dateInput.min = today;

    // Handle service selection
    serviceOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove active class from all options
            serviceOptions.forEach(opt => opt.classList.remove('active'));
            // Add active class to clicked option
            this.classList.add('active');
            // Update service name in form
            serviceNameInput.value = this.getAttribute('data-service');
        });
    });

    // Set initial service if one is active
    const activeService = document.querySelector('.service-option.active');
    if (activeService) {
        serviceNameInput.value = activeService.getAttribute('data-service');
    }

    // Handle form submission
    bookingForm.addEventListener('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity()) {
            // Get form data
            const formData = {
                service: serviceNameInput.value,
                petName: document.getElementById('petName').value,
                petType: document.getElementById('petType').value,
                date: document.getElementById('bookingDate').value,
                time: document.getElementById('bookingTime').value,
                notes: document.getElementById('notes').value,
                
            };

            // Here you would typically send this data to your server
            console.log('Booking submitted:', formData);
            
            // Show success message
            alert('Booking submitted successfully! We will contact you shortly.');
            
            // Reset form
            this.reset();
            // Reset service selection
            serviceOptions.forEach(opt => opt.classList.remove('active'));
            serviceNameInput.value = '';
        } else {
            // Trigger HTML5 validation
            this.reportValidity();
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
}); 