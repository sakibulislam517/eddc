<div class="hidden_data" style="display:none;"></div>



<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="add_modalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content show_data" id="show_data"></div>
  </div>
</div>

<div class="modal fade" id="modal1" tabindex="-1" role="dialog" aria-labelledby="add_modalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content show_data1" id="show_data1"></div>
  </div>
</div>



</div>
</div>
</div>

<script src="<?php echo domain;?>js/popper.min.js"></script>
<script src="<?php echo domain;?>js/bootstrap.min.js"></script>

<!-- <script type="text/javascript" src="js/chosen.js"></script> -->
<script type="text/javascript" src="<?php echo domain;?>js/main.js?v=2"></script>
<script src="<?php echo domain;?>js/jquery.datetimepicker.full.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<!-- DataTables Buttons Extension JS -->
<script src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="<?php echo domain;?>js/pdfmake.min.js"></script>
<script src="<?php echo domain;?>js/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.print.min.js"></script>

<script type="text/javascript">






    document.addEventListener("visibilitychange", function() {
      if (document.visibilityState === "visible") {
        if($('[name="token"]').length){
            $.get('<?php echo domain;?>control.php?csrf_token=1',function(data){
                $('[name="token"]').val(data.trim())
            })
        }
      }
    });
    
    // Keep session alive - Hit control.php every 2 minutes
    setInterval(function() {
      $.get('<?php echo domain;?>control.php?keep_alive=1', function(data) {
        console.log('Session kept alive');
      }).fail(function() {
        console.log('Keep alive request failed');
      });
    }, 120000); // 120000 milliseconds = 2 minutes
    function next_focus (event,cls) {
        if (event.keyCode == 13) {
          setTimeout(function(){
            var $input = $(cls).last();
            $input.focus(); // Focus on the input field
            var length = $input.val().length;
            $input[0].setSelectionRange(length, length);
          },30)
        }
    }
    function go_next(event, next_selector) {
      if (event.keyCode == 13) {
        event.preventDefault(); // stop form from submitting
        setTimeout(function() {
          var $input = next_selector.last();
          if ($input.length) {
            $input.focus(); // Focus on the input field
            var length = $input.val().length;
            if ($input[0].setSelectionRange) {
              $input[0].setSelectionRange(length, length);
            }
          }
        }, 30);
      }
    }

   $(document).on('select2:open', function() {
        let tries = 0;
        let iv = setInterval(function() {
            let input = document.querySelector('.select2-container--open .select2-search__field');
            if (input) {
                input.setAttribute('tabindex', '0');
                input.focus({ preventScroll: true });
                clearInterval(iv);
            }
            if (++tries > 10) clearInterval(iv); // stop after ~500ms
        }, 50);
    });

    function sent_ajax(form) {
        return new Promise(function(resolve, reject) {
            var $form = $(form);
            var formData = new FormData(form);

            $.ajax({
                url: $form.attr('action'),
                type: $form.attr('method') || 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    resolve(response); // resolve the Promise with the data
                },
                error: function(xhr, status, error) {
                    reject({status: 'error', message: error});
                }
            });
        });
    }


    $('.sortable thead th').click(function() {
        var table = $(this).closest('table').find('tbody').eq(0);
        var rows = table.find('tr').toArray().sort(comparer($(this).index()));
        
        this.asc = !this.asc;
        if (!this.asc) rows = rows.reverse();

        $.each(rows, function(i, row) {
            table.append(row);
        });
    });

    function comparer(index) {
        return function(a, b) {
            var valA = getCellValue(a, index).replace(/,/g, '');
            var valB = getCellValue(b, index).replace(/,/g, '');
            if ($.isNumeric(valA) && $.isNumeric(valB)) {
                return parseFloat(valA) - parseFloat(valB);
            } else {
                return valA.toString().localeCompare(valB);
            }
        }
    }

    function getCellValue(row, index) {
        return $(row).children('td').eq(index).text().trim();
    }

    function nf(number, decimals = 2, dec_point = '.', thousands_sep = ',') {
        if (isNaN(number) || number === null) return '0.00';

        const fixed = Number(number).toFixed(decimals);
        const parts = fixed.split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousands_sep);
        return parts.join(dec_point);
    }

    function get_total(selector) {
        amount = 0;
        $(selector).each(function() {
            amount += Number($(this).attr('data-amount'))
        })
        return amount;
    }
    $(document).on('click','.input_image_delete',function(){
        $this = $(this)
        if(confirm('Are you sure?')){
            $file = $(this).attr('data-file')
            $fol = $(this).attr('data-fol')
            $.post('<?php echo domain;?>control.php?delete_image=1',{file:$file,fol:$fol},function(data){
                window.notyf['success'](capitalizeFirstLetterOfEachWord(data));
                $('[src="<?php echo domain;?>image/'+$fol+'/'+$file+'"]').remove()
                $this.remove()
            })
        }
    })
    $(document).ready(function () {
        let pageTitle = $('.d-item-title h3,.page_title').first().text().trim();
        if (pageTitle.length > 0) {
            document.title = pageTitle;
        }
    });
</script>
<?php if (isset($_SESSION['msg'])): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let message = "<?php echo addslashes($_SESSION['msg']); ?>";
        let type = "success";
        message = message.toLowerCase();
        if (message.includes("fail") || message.includes("exit") || message.includes("Oops")) {
            type = "error";
        }
        window.notyf[type](capitalizeFirstLetterOfEachWord(message));
    });
</script>
<?php unset($_SESSION['msg']); endif; ?>

<script>
$(document).on('click', '.confirm', function(e) {
    e.preventDefault(); // prevent default anchor behavior
    $l = $(this)
    $.confirm({
        title: 'Confirmation',
        content: 'Are you sure you want to proceed?',
        buttons: {
            confirm: function () {
                // Action on confirm
                window.location.href = $l.attr('href'); // if you want to redirect
            },
            cancel: function () {
                // Action on cancel
            }
        }
    });
});
function image(selector, filename = 'image.png') {
    // remove no-print temporarily
    const $area = $(selector);
    $area.find('.no-print').removeClass('no-print');

    html2canvas($area[0]).then(canvas => {
        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
}
function isset(obj, key) {
  v = obj.hasOwnProperty(key) && obj[key] !== undefined ? obj[key] : '';
  return v==null?'':v;
}
function print_this(selector = '.print_area') {
    $(selector).printThis({
        importCSS: true,
        loadCSS: "<?php echo domain;?>css/print.css?v=3", // replace with actual path
        removeInline: false,
        printContainer: true,
        pageTitle: "",
        doctypeString: '<!DOCTYPE html><html><head><title></title></head><body>',
    });
}

function printPage(selector = '.print_area', title, css) {
    var contents = $(selector).html();
    var frame1 = $('<iframe />');
    frame1[0].name = "frame1";
    frame1.css({"position": "absolute", "top": "-1000000px"});
    $("body").append(frame1);
    
    var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
    
    frameDoc.document.open();
    frameDoc.document.write('<html><head><title>' + title + '</title>');
    
    // External Styles
    frameDoc.document.write('<link href="<?php echo domain;?>css/print1.css" rel="stylesheet" type="text/css" />');

    // Add A5 Specific CSS inside the iframe
    frameDoc.document.write('<style>@media print { @page { size: auto; } body { width: 100%; } .print_area { width: 100%; } }</style>');
    
    frameDoc.document.write('</head><body>');
    frameDoc.document.write(contents);
    frameDoc.document.write('</body></html>');
    frameDoc.document.close();

    // Increased timeout to 500ms to ensure Bootstrap CSS loads before printing
    setTimeout(function () {
        window.frames["frame1"].focus();
        window.frames["frame1"].print();
        frame1.remove();
    }, 500);
}
function formatDate(dateStr) {
    const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", 
                    "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const d = new Date(dateStr);
    const day = String(d.getDate()).padStart(2, '0');
    const month = months[d.getMonth()];
    const year = d.getFullYear();
    return `${day} ${month}, ${year}`;
}
function set_select2(selectort='.ledger_search',link='ledger_search_select2=1',drop_parent='body') {
  others = '';
  if($('.others_link').length){
      others = $('.others_link').text(); 
  }
  $(selectort).select2({
    ajax: {
        url: '<?php echo $db->domain();?>control.php?'+link+others,
        type: "post",
        dataType: 'json',
        delay: 250,
        data: function (params) {
            return {
                search_text: params.term
            };
        },
        processResults: function (response) {
            return {
                results: response
            };
        },
        cache: true
    },
    dropdownParent: $(drop_parent)
  });
}



<?php  
$head = $db->head('<b>{title}</b><style> @media print {@page {size: auto;margin:20px 30px}</style>');
?>

$(document).ready(function () {

    // --- PREPARE HEADER FOR PRINT ---
    let tfootHtml = $('.datatable tfoot').clone();
    let pg_head = $('.pg_head').html() + '<div style="width:100%;overflow:hidden">';
    if (!pg_head || pg_head.length < 50) {
        pg_head = `<?= ($head); ?><div style="width:100%;overflow:hidden">`;
    }
    pg_head += `
    <style>@media print {
        body { margin:50px }
        @page { size: auto; margin: 20px 20px 20px 40px; }
    }</style>
    `;

    const pageTitle = $('.d-item-title').text() || $('title').text();
    pg_head = String(pg_head).replace('{title}', pageTitle);

    // --- helper: parse numeric robustly ---
    function parseNumber(val) {
        if (val === null || val === undefined) return 0;
        if (typeof val === 'number') return val;
        if (typeof val === 'object' && val.jquery) val = val.text();
        val = String(val).replace(/[^0-9\.\-]/g, '');
        if (val === '' || val === '-' || val === '.' || val === '-.') return 0;
        return parseFloat(val) || 0;
    }

    // --- helper: resolve column indexes from data-sum attr ---
    function resolveSumColumns($table, attr) {
        if (!attr) return [];
        var tokens = String(attr).split(',').map(t => t.trim()).filter(t => t.length);
        var resolved = [];
        tokens.forEach(tok => {
            if (/^\d+$/.test(tok)) { // numeric index
                resolved.push(parseInt(tok, 10));
                return;
            }
            // try class on th
            var thIdx = $table.find('thead th.' + tok).first().index();
            if (thIdx !== -1 && thIdx !== undefined) {
                resolved.push(thIdx);
                return;
            }
            // try data-col attr
            var thIdx2 = $table.find('thead th[data-col="' + tok + '"]').first().index();
            if (thIdx2 !== -1 && thIdx2 !== undefined) {
                resolved.push(thIdx2);
                return;
            }
            // try td class
            var tdIdx = $table.find('tbody tr:first-child td.' + tok).first().index();
            if (tdIdx !== -1 && tdIdx !== undefined) {
                resolved.push(tdIdx);
                return;
            }
        });
        return Array.from(new Set(resolved)).sort((a,b) => a-b);
    }

    // --- INITIALIZE DATATABLE ---
    const table = $('.datatable').DataTable({
        scrollCollapse: true,
        scrollY: '500px',
        <?php if(!$db->is_apps()){?>
        dom: 'lBfrtip',
        buttons: [
            'copy',
            'excel',
            'pdf',
            {
                extend: 'print',
                text: 'Print',
                title: '&nbsp;',
                messageTop: pg_head,
                customize: function (win) {
                    let $body = $(win.document.body);
                    $body.css('font-size', '12px');

                    // Append footer
                    let $table = $body.find('table');
                    if (tfootHtml.length > 0) {
                        $table.append('<tfoot>' + tfootHtml.html() + '</tfoot>');
                    }

                    // Alignment handling
                    let alignments = {
                        right: $('.datatable').data('right'),
                        center: $('.datatable').data('center'),
                        left: $('.datatable').data('left')
                    };

                    Object.entries(alignments).forEach(([align, indexes]) => {
                        if (typeof indexes === 'string') {
                            indexes.split(',').map(i => parseInt(i)).forEach(colIndex => {
                                let nth = colIndex + 1;
                                $table.find('thead th:nth-child(' + nth + ')').css('text-align', align);
                                $table.find('tbody td:nth-child(' + nth + ')').css('text-align', align);
                                $table.find('tfoot td:nth-child(' + nth + ')').css('text-align', align);
                            });
                        }
                    });

                    $body.find('h1:first-child').hide();
                }
            }
        ],<?php }?>
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, 200, 300, 500, -1], [10, 25, 50, 100, 200, 300, 500, "All"]],
        responsive: true,

        // ---------- Footer Summation Logic ----------
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();
            var $table = $(api.table().node());
            var sumAttr = $table.data('sum');
            var sumCols = resolveSumColumns($table, sumAttr);

            if (!sumCols || sumCols.length === 0) return;

            sumCols.forEach(function (colIdx) {
                try {
                    // all rows that match current search (across all pages)
                    var nodesFiltered = api.column(colIdx, { search: 'applied' }).nodes();

                    var total = nodesFiltered.reduce(function (acc, node) {
                        var $n = $(node);
                        var val = $n.data('amount');
                        if (val === undefined) val = $n.text();
                        return acc + parseNumber(val);
                    }, 0);

                    var formatted = total.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                    var $footerCell = $(api.column(colIdx).footer());
                    if ($footerCell.length) {
                        $footerCell.html(formatted);
                    } else {
                        var $tfoot = $table.find('tfoot');
                        if ($tfoot.length === 0) {
                            var colCount = api.columns().count();
                            var cells = '';
                            for (var i = 0; i < colCount; i++) cells += '<th></th>';
                            $table.append('<tfoot><tr>' + cells + '</tr></tfoot>');
                            $tfoot = $table.find('tfoot');
                        }
                        $tfoot.find('tr').first().children().eq(colIdx).html(formatted);
                    }
                } catch (e) {
                    console.warn('Sum column error for index', colIdx, e);
                }
            });
        }
        // ---------- end Footer Summation ----------
    });

    // --- COLUMN & ROW HIGHLIGHT LOGIC ---
    let activeColumns = new Set();

    $('.datatable thead').on('click', 'th', function () {
        const colIndex = $(this).index();
        if (activeColumns.has(colIndex)) activeColumns.delete(colIndex);
        else activeColumns.add(colIndex);
        applyColumnHighlights();
    });

    $('.datatable tbody').on('click', 'tr', function () {
        $(this).toggleClass('active-row');
        updateRowCells($(this));
    });

    table.on('draw', function () {
        applyColumnHighlights();
    });

    // --- Helper Functions ---
    function applyColumnHighlights() {
        $('.datatable th').removeClass('active-col');
        $('.datatable td').removeClass('active-col active-row-cell');

        activeColumns.forEach(idx => {
            $('.datatable thead th').eq(idx).addClass('active-col');
        });

        $('.datatable tbody tr').each(function () {
            const $row = $(this);
            activeColumns.forEach(idx => {
                const $td = $row.find('td').eq(idx);
                $td.addClass('active-col');
                if ($row.hasClass('active-row')) {
                    $td.addClass('active-row-cell');
                }
            });
        });
    }

    function updateRowCells($row) {
        const isActive = $row.hasClass('active-row');
        $row.find('td').each(function (idx) {
            const $td = $(this);
            if (activeColumns.has(idx) && isActive) {
                $td.addClass('active-row-cell');
            } else {
                $td.removeClass('active-row-cell');
            }
        });
    }

});


$(document).ready(function () {

    // Initialize DataTable
    const table = $('.datatableExBt').DataTable({
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "All"]
        ],
        responsive: true,
        columnDefs: [
            { orderable: false, targets: 0 } // Disable sorting on first column
        ]
    });

    // --- Highlight Logic ---
    let activeColumns = new Set();

    // Column click (delegated)
    $('.datatableExBt thead').on('click', 'th', function () {
        const colIndex = $(this).index();

        // Toggle column active state
        if (activeColumns.has(colIndex)) activeColumns.delete(colIndex);
        else activeColumns.add(colIndex);

        applyColumnHighlights();
    });

    // Row click (delegated)
    $('.datatableExBt tbody').on('click', 'tr', function () {
        $(this).toggleClass('active-row');
        updateRowCells($(this));
    });

    // When DataTable redraws (after sort, paginate, or filter)
    table.on('draw', function () {
        applyColumnHighlights();
    });

    // --- Helper functions ---
    function applyColumnHighlights() {
        $('.datatableExBt th').removeClass('active-col');
        $('.datatableExBt td').removeClass('active-col active-row-cell');

        // Highlight headers
        activeColumns.forEach(idx => {
            $('.datatableExBt thead th').eq(idx).addClass('active-col');
        });

        // Highlight visible page cells
        $('.datatableExBt tbody tr').each(function () {
            const $row = $(this);
            activeColumns.forEach(idx => {
                const $td = $row.find('td').eq(idx);
                $td.addClass('active-col');
                if ($row.hasClass('active-row')) {
                    $td.addClass('active-row-cell');
                }
            });
        });
    }

    function updateRowCells($row) {
        const isActive = $row.hasClass('active-row');
        $row.find('td').each(function (idx) {
            const $td = $(this);
            if (activeColumns.has(idx) && isActive) {
                $td.addClass('active-row-cell');
            } else {
                $td.removeClass('active-row-cell');
            }
        });
    }

});


$(document).on('click', '.checked_all', function (event) {
    if (this.checked) {
        $('.ch_item_list').prop('checked',true)
    }else{
        $('.ch_item_list').prop('checked',false)
    }
});

$(document).on('keyup', '.search_input', function (event) {
  var value = $(this).val().toLowerCase();
  $(".searchable_table tr").filter(function() {
    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
  });
});

function mng_content(e,url,data) {
  $('#modal').modal('toggle')
  post_ajax('<?php echo domain;?>control.php'+url,data,'#show_data')
}

/**
 * Generate slug from text with Bangla to English translation
 * Usage: slug = generateSlug("বাংলা নাম");
 */
function generateSlug(text) {
    // Bangla to English mapping
    const banglaToEnglish = {
        'অ': 'o', 'আ': 'a', 'ই': 'i', 'ঈ': 'ee', 'উ': 'u', 'ঊ': 'uu',
        'ঋ': 'ri', 'এ': 'e', 'ঐ': 'oi', 'ও': 'o', 'ঔ': 'ou',
        'ক': 'k', 'খ': 'kh', 'গ': 'g', 'ঘ': 'gh', 'ঙ': 'ng',
        'চ': 'ch', 'ছ': 'chh', 'জ': 'j', 'ঝ': 'jh', 'ঞ': 'ny',
        'ট': 't', 'ঠ': 'th', 'ড': 'd', 'ঢ': 'dh', 'ণ': 'n',
        'ত': 't', 'থ': 'th', 'দ': 'd', 'ধ': 'dh', 'ন': 'n',
        'প': 'p', 'ফ': 'ph', 'ব': 'b', 'ভ': 'bh', 'ম': 'm',
        'য': 'y', 'র': 'r', 'ল': 'l', 'শ': 'sh', 'ষ': 'sh', 'স': 's', 'হ': 'h',
        'ড়': 'd', 'ঢ়': 'dh', 'য়': 'y', 'ৎ': 't',
        'া': 'a', 'ি': 'i', 'ী': 'ee', 'ু': 'u', 'ূ': 'uu',
        'ৃ': 'ri', 'ে': 'e', 'ৈ': 'oi', 'ো': 'o', 'ৌ': 'ou',
        '০': '0', '১': '1', '२': '2', '३': '3', '४': '4',
        '५': '5', '६': '6', '७': '7', '८': '8', '९': '9',
        'ৃ': 'h', 'ং': 'ng', 'ঁ': 'n'
    };
    
    // Convert Bangla to English
    let slug = text;
    for (let bangla in banglaToEnglish) {
        slug = slug.replace(new RegExp(bangla, 'g'), banglaToEnglish[bangla]);
    }
    
    // Convert to lowercase
    slug = slug.toLowerCase();
    
    // Replace spaces with hyphens
    slug = slug.replace(/\s+/g, '-');
    
    // Remove special characters, keep only alphanumeric and hyphens
    slug = slug.replace(/[^a-z0-9\-]/g, '');
    
    // Replace multiple consecutive hyphens with single hyphen
    slug = slug.replace(/-+/g, '-');
    
    // Remove leading and trailing hyphens
    slug = slug.replace(/^-+|-+$/g, '');
    
    return slug;
}

/**
 * Auto-update slug field on keyup
 * Usage: 
 * <input type="text" name="title" class="slug-source">
 * <input type="text" name="slug" class="slug-target">
 */
$(document).on('keyup', '.slug-source', function() {
    const slug = generateSlug($(this).val());
    $('.slug-target').val(slug);
});

/**
 * Manual slug update
 * Usage: updateSlug('.slug-source', '.slug-target')
 */
function updateSlug(sourceSelector, targetSelector) {
    const text = $(sourceSelector).val();
    const slug = generateSlug(text);
    $(targetSelector).val(slug);
}


$('.datepicker').datetimepicker({timepicker:false,format:'Y-m-d'}).attr('autocomplete','off');
$('.datetimepicker').datetimepicker({timepicker:true,format:'Y-m-d H:i:s'}).attr('autocomplete','off');
$('.select2').select2({allowClear:true});
set_select2('.ledger_search','ledger_search_select2=1','body')



function show_modal_ajax(url,json,selector='#show_data',modal_selector='#modal') {
    post_ajax('<?php echo domain;?>control.php?'+url,json,selector)
    $(modal_selector).modal('show')
}



function toast(type,message) {
    window.notyf[type](capitalizeFirstLetterOfEachWord(message));
}

function excel(id, filename, excludeClass = '.no-print') {
    // Clone the table using jQuery
    let $originalTable = $('#' + id);
    let $clonedTable = $originalTable.clone();

    // Remove elements with the specified class
    if (excludeClass) {
        $clonedTable.find(excludeClass).remove();
    }

    // Replace all inputs with their values
    $clonedTable.find('.show_input_text').each(function () {
        let value = $(this).val();
        $(this).replaceWith(document.createTextNode(value));
    });

    // Convert cloned table to a DOM element
    let tableElement = $clonedTable.get(0);

    // Export to Excel
    let wb = XLSX.utils.book_new();
    let ws = XLSX.utils.table_to_sheet(tableElement);
    XLSX.utils.book_append_sheet(wb, ws, 'Sheet1');
    let wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'array' });
    saveAs(new Blob([wbout], { type: "application/octet-stream" }), filename + ".xlsx");
}

function get_date_info(date) {
    let val = date;
    if (val) {
        let [year, month] = val.split('-');
        if (month.length > 2) {
            year = val.slice(0, 4);
            month = val.slice(5, 7);
        }
        let dateStart = `${year}-${month}-01`;
        let monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", 
                          "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
        let formattedMonth = `${monthNames[parseInt(month) - 1]} ${year}`;
        return {
            name: formattedMonth,
            date: dateStart
        };
    }
    return null;
}
function get_un_num(selector) {
    let un = 0;

    $(selector).each(function () {
        let id = parseInt($(this).attr('data-un'), 10);
        if (!isNaN(id) && id > 0) {
            un += id;
        }
    });

    return un + 1;
}
<?php if(isset($_SESSION['app_config'])){?>
json = <?php echo json_encode($_SESSION['app_config']);?>
app.log_info(json.id,json.type,json.data,json.class,json.section,json.branch,json.bus,json.student_type)
<?php unset($_SESSION['app_config']);}?>


<?php
if(isset($_SESSION['show_modal'])){
    echo 'show_modal_ajax(\''.$_SESSION['show_modal'].'\');';
    unset($_SESSION['show_modal']);
}
?>


$(document).ready(function () {

  // 🟢 1️⃣ Row click — toggle active highlight
  $(document).on('click', 'table:not(.dataTable) tbody tr', function () {
    $(this).toggleClass('active-row');
  });

  // 🟢 2️⃣ Column header click — toggle column highlight
  $(document).on('click', 'table:not(.dataTable) thead th', function () {
    const $th = $(this);
    const $table = $th.closest('table'); // ✅ Correct: get the parent table

    // Skip header cells with colspan
    if ($th.attr('colspan')) return;

    const colIndex = $th.index();
    const totalCols = $table.find('thead tr:last-child').children().length;

    // Toggle header highlight
    $th.toggleClass('active-col');

    // Loop through all rows and toggle the same column
    $table.find('tbody tr').each(function () {
      const $tds = $(this).children('td');
      if ($tds.length >= totalCols) {
        const $targetCell = $tds.eq(colIndex);
        $targetCell.toggleClass('active-col');
      }
    });
  });

});


function get_multi_name_value(name) {
	var ids = $('input[name="'+name+'"]:checked').map(function() {
    	return this.value;
	}).get().join(',');
	return ids;
}
</script>


<style>
/* 🌟 Pagination container styling */
.dataTables_wrapper .dataTables_paginate {
  display: flex;
  justify-content: center;
  align-items: center;
  flex-wrap: nowrap;
  gap: 4px;
  margin-top: 12px;
  overflow-x: auto;        /* allows smooth scroll on small screens */
  scrollbar-width: none;   /* hides scrollbar for Firefox */
}

.dataTables_wrapper .dataTables_paginate::-webkit-scrollbar {
  display: none;           /* hides scrollbar for Chrome/Safari */
}

/* 🌟 Pagination buttons */
.dataTables_wrapper .dataTables_paginate .paginate_button {
  background: #ffffff;
  border: 1px solid #d0d0d0;
  padding: 6px 10px;
  border-radius: 8px;
  color: #444 !important;
  font-size: 14px;
  font-weight: 500;
  transition: all 0.25s ease-in-out;
  box-shadow: 0 2px 4px rgba(0,0,0,0.06);
}

/* Hover & active states */
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
  background: #007bff;
  color: #fff !important;
  border-color: #007bff;
  box-shadow: 0 2px 6px rgba(0,123,255,0.3);
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background: #007bff;
  color: #fff !important;
  border-color: #007bff;
  font-weight: 600;
  box-shadow: 0 2px 6px rgba(0,123,255,0.3);
}

/* Disabled buttons (Prev/Next when not usable) */
.dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
  opacity: 0.4;
  cursor: not-allowed;
  background: #f5f5f5;
  border-color: #e0e0e0;
  color: #999 !important;
  box-shadow: none;
}

/* 🌟 Make sure pagination stays in one line even on very small screens */
@media (max-width: 480px) {
  .dataTables_wrapper .dataTables_paginate {
    justify-content: flex-start;
    padding: 4px 6px;
  }

  .dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 5px 8px;
    font-size: 13px;
  }
}

</style>

</body>
</html>