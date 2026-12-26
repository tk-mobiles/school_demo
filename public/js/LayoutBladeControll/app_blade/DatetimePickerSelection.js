(function ($) {
    "use strict";

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE DATE PICKER
    |--------------------------------------------------------------------------
    */

    function initializeDateTimePickerSelection() {
        const dateInputs = $(".datetimepicker");

        if (!dateInputs.length || typeof flatpickr === "undefined") {
            return;
        }

        dateInputs.each(function () {
            const input = $(this);

            // Prevent duplicate initialization
            if (input.data("flatpickr-initialized")) {
                return;
            }

            input.data("flatpickr-initialized", true);

            flatpickr(this, {
                dateFormat: "Y-m-d",
                allowInput: true,
                disableMobile: true,
                monthSelectorType: "dropdown",

                /*
                |--------------------------------------------------------------------------
                | FLATPICKR READY
                |--------------------------------------------------------------------------
                */

                onReady: function (selectedDates, dateStr, instance) {
                    const yearInput = instance.currentYearElement;

                    if (!yearInput) {
                        return;
                    }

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

                    // Hide original year input
                    yearInput.style.display = "none";

                    // Insert dropdown beside original year input
                    yearInput.parentNode.insertBefore(
                        yearSelect,
                        yearInput.nextSibling,
                    );

                    // Change year
                    yearSelect.addEventListener("change", function () {
                        const selectedYear = parseInt(this.value, 10);

                        if (!Number.isNaN(selectedYear)) {
                            instance.changeYear(selectedYear);
                        }
                    });

                    // Sync dropdown when year changes
                    instance.config.onYearChange.push(function () {
                        yearSelect.value = instance.currentYear;
                    });

                    // Sync dropdown when month changes
                    instance.config.onMonthChange.push(function () {
                        yearSelect.value = instance.currentYear;
                    });
                },
            });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | DOCUMENT READY
    |--------------------------------------------------------------------------
    */

    $(document).ready(function () {
        initializeDateTimePickerSelection();
    });

    /*
    |--------------------------------------------------------------------------
    | TURBO DRIVE
    |--------------------------------------------------------------------------
    */

    $(document)
        .off("turbo:load.dateTimePickerSelection")
        .on("turbo:load.dateTimePickerSelection", function () {
            initializeDateTimePickerSelection();
        });
})(jQuery);
