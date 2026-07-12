$(document).ready(function(){

	// Navigation Slide Toggle
	$('#navbar-slide-toggler').click(function(){
		if (window.innerWidth > 767) {
			var menuSide = $('#menu-side');
			if (menuSide.hasClass('small-navbar')) {
				menuSide.children('.nav-menu').css('display', 'none');
				setTimeout(function(){
					menuSide.children('.nav-menu').fadeIn(250);
				}, 200);
				$('#menu-side').removeClass('small-navbar');
			} else {
				$('#menu-side').addClass('small-navbar');
			}
		} else {
			var menuSide = $('#menu-side');
			if (menuSide.hasClass('small-navbar')) {
				menuSide.removeClass('small-navbar');
				menuSide.children('.nav-menu').fadeOut(150, function(){
					setTimeout(function(){
						menuSide.children('.nav-menu').attr('style', '');
					}, 250);
				});
			} else {
				menuSide.addClass('small-navbar');
				menuSide.children('.nav-menu').css('display', 'none');
				setTimeout(function(){
					menuSide.children('.nav-menu').fadeIn(250, function(){
						menuSide.children('.nav-menu').attr('style', '');
					});
				}, 200);
			}
		}
	}); 

	// Navigation Menu Dropdown
	$('#nav-menus li.active').children('ul').addClass('show');
	$('#nav-menus > li > a').click(function(e){
		if ($(this).next('ul').length > 0) {
			e.preventDefault();
			if ($(this).parent('li').hasClass('active')) {
				$('#nav-menus > li').removeClass('active');
				$('#nav-menus > li > ul').slideUp(300, function(){
					$(this).removeClass('show');
					$(this).attr('style','');
				});
			} else {
				$('#nav-menus > li').removeClass('active');
				$('#nav-menus > li > ul').slideUp(300, function(){
					$(this).removeClass('show');
					$(this).attr('style', '');
				});
				$(this).parent('li').addClass('active');
				$(this).next('ul').slideDown(300, function(){
					$(this).addClass('show');
					$(this).attr('style','');
				});	
			}
		}
	});
	$('#nav-menus > li > ul a').click(function(e){
		if ($(this).next('ul').length > 0) {
			e.preventDefault();
			if ($(this).parent('li').hasClass('active')) {
				$(this).parent('li').removeClass('active');
				$(this).next('ul').slideUp(300, function(){
					$(this).removeClass('show');
					$(this).attr('style','');
				});
			} else {
				$(this).parent('li').addClass('active');
				$(this).next('ul').slideDown(300, function(){
					$(this).addClass('show');
					$(this).attr('style','');
				});
			}
		}
	});
	
});

function numberToWords(num) {
        const belowTwenty = [
            'Zero', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
            'Seventeen', 'Eighteen', 'Nineteen'
        ];
        const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        const thousands = ['', 'Thousand', 'Million', 'Billion'];

        if (num === 0) return 'Zero';

        function helper(n) {
            if (n < 20) return belowTwenty[n];
            else if (n < 100) return tens[Math.floor(n / 10)] + (n % 10 ? ' ' + belowTwenty[n % 10] : '');
            else
                return (
                    belowTwenty[Math.floor(n / 100)] +
                    ' Hundred' +
                    (n % 100 ? ' ' + helper(n % 100) : '')
                );
        }

        let word = '';
        let i = 0;

        while (num > 0) {
            if (num % 1000 !== 0) {
                word = helper(num % 1000) + ' ' + thousands[i] + ' ' + word;
            }
            num = Math.floor(num / 1000);
            i++;
        }

        return word.trim();
    }



    function ca(){
        if(confirm('আপনি কি নিশ্চিত?')){
            return true;
        }else{
            return false;
        }
    }
    function show_bercode(id){
        $('#add_modal1').modal('show')
        post_ajax('show_bercode.php',{show_qr_code:id},'#show_data1')
    }



    function post_ajax(page, json, selector, callback = null,loader="") {
        $(loader).addClass('op-5')
	    $.post(page, json, function (data, status) {
	        $(loader).removeClass('op-5')
	        $(selector).html(data);
	        if (typeof callback === 'function') {
	            callback(data, status);
	        }
	    });
	}

    
   function printPageArea(areaID,css=''){
    var prtContent = document.getElementById(areaID);
    var WinPrint = window.open('', '', 'left=0,top=0,width=1000,height=650,toolbar=0,scrollbars=0,status=0');
    WinPrint.document.write('<html><head>');
    WinPrint.document.write('<link rel="stylesheet" href="css/style.css">');
    content = prtContent.innerHTML;
    WinPrint.document.write('</head><style>.qr_img svg {margin: 0 auto !important;display: block !important;}.hdprint{display:none !important;}'+css+'</style><body onload="print();setTimeout(function(){close();},500)">');
    WinPrint.document.write(content);
    WinPrint.document.write('</body></html>');
    WinPrint.document.close();
    WinPrint.focus();
  } 
  
  var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    name = $('.headtitle').text();
    if (!table.nodeType) table = document.getElementById(table)
    var table = (table.innerHTML).replace(/<img[^>]*>/g,"");
    var table = (table).replace(/<input[^>]*>/g,"");
    var table = (table).replace(/href="[^>]*"/g,"");



    var ctx = {worksheet: name || 'Worksheet', table: table}
    window.location.href = uri + base64(format(template, ctx))
  }
})()

function show_district(div_id,selector,selected_id) {
	post_ajax('control.php?get_district=1',{division_id:div_id,selected_id:selected_id},selector);
}
function show_upazila(dis_id,selector,selected_id) {
	post_ajax('control.php?get_upazila=1',{district_id:dis_id,selected_id:selected_id},selector);
}
function capitalizeFirstLetterOfEachWord(str) {
    return str.replace(/\b\w/g, function(char) {
        return char.toUpperCase();
    });
}

function get_multi_name_value(name) {
	var ids = $('input[name="'+name+'"]:checked').map(function() {
    	return this.value;
	}).get().join(',');
	return ids;
}