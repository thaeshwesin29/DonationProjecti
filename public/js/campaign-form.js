document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');

    function updateEndDateMin() {
        const startDateValue = startDateInput.value;
        if (startDateValue) {
            // Set the min attribute of end date to the selected start date
            endDateInput.min = startDateValue;

            // If current end date is before the new min, reset it
            if (endDateInput.value && endDateInput.value < startDateValue) {
                endDateInput.value = startDateValue;
            }
        } else {
            // If no start date selected, set min to today
            endDateInput.min = document.body.dataset.today;
        }
    }

    // Initial update on page load
    updateEndDateMin();

    // Update min whenever start date changes
    startDateInput.addEventListener('change', updateEndDateMin);
});
