document.getElementById('bookingDate').addEventListener('change', function() {
            if (this.value === 'datepicker') {
                // Create a date input element
                const dateInput = document.createElement('input');
                dateInput.type = 'date';
                dateInput.style.padding = '8px';
                dateInput.style.fontSize = '16px';
                dateInput.style.borderRadius = '4px';
                dateInput.style.border = '1px solid #E6E8EB';
                
                // Replace the select with date input
                const selectContainer = this.parentNode;
                selectContainer.innerHTML = '';
                selectContainer.appendChild(dateInput);
                
                // Focus on the date input
                dateInput.focus();
                
                // When date is selected, you can handle it here
                dateInput.addEventListener('change', function() {
                    alert('You selected: ' + this.value);
                    // You can replace this with your own logic
                });
            }
        });