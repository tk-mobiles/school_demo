
document.addEventListener("DOMContentLoaded", function () {

    const dobInput = document.querySelector("#dob");

    if (!dobInput || typeof flatpickr === "undefined") {
        return;
    }

    flatpickr(dobInput, {
        dateFormat: "Y-m-d",
        maxDate: "today",
        allowInput: true,
        disableMobile: true,
        monthSelectorType: "dropdown",

        onReady: function (selectedDates, dateStr, instance) {

            const yearInput = instance.currentYearElement;

            // Create year dropdown
            const yearSelect = document.createElement("select");
            yearSelect.className = "flatpickr-year-select";

            const currentYear = new Date().getFullYear();

            // Generate years from current year to 1950
            for (let year = currentYear; year >= 1950; year--) {

                const option = document.createElement("option");

                option.value = year;
                option.textContent = year;

                if (year === instance.currentYear) {
                    option.selected = true;
                }

                yearSelect.appendChild(option);
            }

            // Hide original year input but keep it in Flatpickr
            yearInput.style.display = "none";

            // Insert dropdown beside original input
            yearInput.parentNode.insertBefore(
                yearSelect,
                yearInput.nextSibling
            );

            // Change year
            yearSelect.addEventListener("change", function () {

                const selectedYear = parseInt(this.value, 10);

                instance.changeYear(selectedYear);

            });

            // Sync dropdown when Flatpickr year changes
            instance.config.onYearChange.push(function () {
                yearSelect.value = instance.currentYear;
            });

            // Sync when month changes
            instance.config.onMonthChange.push(function () {
                yearSelect.value = instance.currentYear;
            });

        }
    });

});
