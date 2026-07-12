function search_data(row) {

    const $searchInput    = row.find('.search-input');
    const $selectedId     = row.find('.selected-id');
    const $searchResults  = row.find('.search-results');
    const $searchDropdown = row.find('.search-dropdown');
    const $clearIcon      = row.find('.clear-icon');
    const $printed_price  = row.find('.printed_price');
    const $price          = row.find('.price');
    const $unit           = row.find('.unit');
    const $invoice_type   = $('.invoice_type').val();

    let selectedItem = null;
    let xhr = null;

    $searchInput.on('input', function () {
        const value = $(this).val().trim();
        $(this).data('activeIndex', -1);
        $clearIcon.toggle(!!value);

        if (!value) {
            reset();
            return;
        }

        if (xhr) xhr.abort();

        xhr = $.getJSON('control.php?p=1', { q: value }, function (res) {
            displayResults(res || []);
        });
    });

    function displayResults(results) {
        $searchResults.empty();

        if (!results.length) {
            $searchResults.append('<li class="no-results">No results</li>');
        } else {
            results.forEach(item => {
                const priceHtml = getDisplayPriceHtml(item);
                $searchResults.append(`
                    <li data-item='${JSON.stringify(item)}'>
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;width:100%;">
                            <div style="min-width:0;">
                                <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    ${highlightMatch(item.text, $searchInput.val())}
                                </div>
                            </div>
                            <span style="white-space:nowrap;font-weight:600;text-align:right;">
                                ${priceHtml}
                            </span>
                        </div>
                    </li>
                `);
            });
        }
        $searchDropdown.show();
    }


    function getDisplayPriceHtml(item) {
        const mainPrice = item.price ?? '';
        const discountPrice = item.discount_price ?? '';
        const purchasePrice = item.purchase_price ?? '';

        if ($invoice_type === 'purchase') {
            return escapeHtml(purchasePrice || mainPrice);
        }

        return escapeHtml(mainPrice);
    }

    /* 🔐 SAFE HIGHLIGHT (no regex crash) */
    function escapeRegExp(str) {
        return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    } 

    function highlightMatch(text, term) {
        if (!term) return text;
        // const safe = escapeRegExp(term);
        // return text.replace(new RegExp(`(${safe})`, 'gi'), '<strong>$1</strong>');
        return text;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    $searchResults.on('mousedown', 'li:not(.no-results)', function (e) {
        e.preventDefault();
        selectedItem = $(this).data('item');
        applySelection();
    });

    $searchInput.on('keydown', function (e) {
        const $items = $searchResults.children('li:not(.no-results)');
        if (!$items.length) return;

        let idx = $(this).data('activeIndex') ?? -1;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            idx = (idx + 1) % $items.length;
        } 
        else if (e.key === 'ArrowUp') {
            e.preventDefault();
            idx = (idx - 1 + $items.length) % $items.length;
        } 
        else if (e.key === 'Enter' && idx >= 0) {
            e.preventDefault();
            selectedItem = $items.eq(idx).data('item');
            applySelection();
            return;
        }

        $(this).data('activeIndex', idx);
        $items.removeClass('active').eq(idx).addClass('active');
    });

    function applySelection() {
        if (!selectedItem) return;

        $searchInput.val(selectedItem.text);
        $selectedId.val(selectedItem.id);
        $printed_price.text(selectedItem.price);
        if($invoice_type == 'purchase'){
            $price.val(selectedItem.purchase_price);
        } else {
            $price.val(selectedItem.discount_price);
        }
        $unit.text(selectedItem.unit);
        row.find('.qty').focus()
        $searchDropdown.hide();
        $clearIcon.show();
        calculation();
    }

    function reset() {
        selectedItem = null;
        $selectedId.val('');
        $printed_price.text('');
        $price.val('');
        $unit.text('');
        $searchDropdown.hide();
    }

    $clearIcon.on('click', function () {
        $searchInput.val('').focus();
        reset();
        $clearIcon.hide();
    });

    $searchInput.on('focusout', function () {
        setTimeout(() => {
            if (!selectedItem) reset();
        }, 200);
    });
}


// Global Enter Key Handler (Moves to next input)
$(document).on('keydown', 'input', function(e) {
    if (e.key === 'Enter') {
        // We don't call preventDefault here immediately so that the 
        // search_data Enter logic has a chance to stop this event if needed.
        const focusable = $('input').filter(':visible:not([readonly]):not([disabled])');
        const index = focusable.index(this);
        
        if (index > -1 && index + 1 < focusable.length) {
            e.preventDefault();
            focusable.eq(index + 1).focus();
        }
    }
});