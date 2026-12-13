document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // WISHLIST HOMEPAGE
    // =====================================

    document.querySelectorAll('.wishlist-button').forEach(function (button) {

        button.addEventListener('click', function () {

            const active = button.classList.toggle('is-active');

            button.setAttribute(
                'aria-pressed',
                active ? 'true' : 'false'
            );

            button.textContent = active ? '♥' : '♡';

        });

    });


    // =====================================
    // WISHLIST CATALOG
    // =====================================

    document.querySelectorAll('.catalog-wishlist').forEach(function (button) {

        button.addEventListener('click', function () {

            const active = button.classList.toggle('is-active');

            button.setAttribute(
                'aria-pressed',
                active ? 'true' : 'false'
            );

            button.textContent = active ? '♥' : '♡';

        });

    });


    // =====================================
    // FILTER CATEGORY
    // =====================================

    const allCategories = document.getElementById('allCategories');

    const categoryCheckboxes = document.querySelectorAll(
        '.category-checkbox'
    );

    if (allCategories) {

        allCategories.addEventListener('change', function () {

            if (this.checked) {

                categoryCheckboxes.forEach(function (checkbox) {
                    checkbox.checked = false;
                });

            }

        });

    }


    categoryCheckboxes.forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            if (this.checked && allCategories) {

                allCategories.checked = false;

            }

            const selected = Array.from(categoryCheckboxes).some(
                function (item) {
                    return item.checked;
                }
            );

            if (!selected && allCategories) {
                allCategories.checked = true;
            }

        });

    });


    // =====================================
    // SORTING PRODUK
    // =====================================

    const sortSelect = document.getElementById('sortProducts');

    const sortValue = document.getElementById('mobileSortValue');

    const filterForm = document.getElementById('catalogFilterForm');

    if (sortSelect && sortValue && filterForm) {

        sortSelect.addEventListener('change', function () {

            sortValue.value = this.value;

            filterForm.submit();

        });

    }


    // =====================================
    // NEWSLETTER
    // =====================================

    document.querySelectorAll('.newsletter-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            const input = form.querySelector('input[type="email"]');

            if (input && input.value.trim() !== '') {

                alert('Terima kasih! Fitur newsletter akan segera tersedia.');

                input.value = '';

            } else if (input) {

                input.focus();

            }

        });

    });

});