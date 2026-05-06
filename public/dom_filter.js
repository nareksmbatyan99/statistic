/**
 * Task 2: DOM filtering script
 * Target URL: http://test.amopoint-dev.ru/testzz/testlist.html
 * 
 * Logic: Depending on the selected value of the "Type" field, show a different set of fields.
 * Only fields that have the selected list item's value in their name attribute should be displayed.
 */

(function() {
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.querySelector('select[name="type_val"]');
        if (!typeSelect) return;

        function filterFields() {
            const selectedValue = typeSelect.value;
            
            // Get all input elements (excluding the select itself)
            const inputs = document.querySelectorAll('input');
            
            inputs.forEach(input => {
                // Determine if we should show or hide based on whether the name contains the selected value
                const shouldShow = input.name && input.name.includes(selectedValue);
                
                // Assuming the structure is <p>Поле X <input ... /></p> as per the provided HTML
                const parentParagraph = input.closest('p');
                if (parentParagraph) {
                    parentParagraph.style.display = shouldShow ? '' : 'none';
                } else {
                    input.style.display = shouldShow ? '' : 'none';
                }
            });
        }

        // Run on initial load
        filterFields();

        // Run on change
        typeSelect.addEventListener('change', filterFields);
    });
})();
