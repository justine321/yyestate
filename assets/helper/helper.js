const currentYear = new Date().getFullYear();
document.getElementById("company-year").innerHTML = currentYear;

//DEFUALT ZOOM

function setZoom() {
    const zoom = 80;
    document.body.style.zoom = zoom + "%";
}

//Encryption AND Decryption
function encrypt(text, key) {
    let result = '';
    const keyLen = key.length;
    
    for (let i = 0; i < text.length; i++) {
        const charCode = text.charCodeAt(i);
        const keyCode = key.charCodeAt(i % keyLen);
        result += String.fromCharCode(charCode + keyCode);
    }
    
    return btoa(result);
}

function decrypt(encrypted, key) {
    const decoded = atob(encrypted);
    let result = '';
    const keyLen = key.length;
    
    for (let i = 0; i < decoded.length; i++) {
        const charCode = decoded.charCodeAt(i);
        const keyCode = key.charCodeAt(i % keyLen);
        result += String.fromCharCode(charCode - keyCode);
    }
    
    return result;
}

//FOR SIDEBAR SCRIPT
$(document).on("click", `ul li.submenu > a`, function(e) {
    e.preventDefault();

    const submenu = $(this).next("ul");
    const sameLevel = $(this).parent().siblings(".submenu").find("> ul");
    sameLevel.removeClass("d-block");
    submenu.toggleClass("d-block");
});

$('.monthyearpicker').datetimepicker({
    format: 'MM/YYYY',
    viewMode: 'months',
    allowInputToggle: true
});

$('.yearpicker').datetimepicker({
    format: 'YYYY',
    viewMode: 'years',
    allowInputToggle: true
});

function openDynamicModal(buttonId, formId, modalId){
    const $form = $('form#' + formId);
    $form.trigger('reset');

    $(document).find('#' + buttonId).click(function(){
        $('#' + modalId).modal('show');
    });
}

function closeDynamicModal(buttonIClass, formId, modalId){
    const $form = $('form#' + formId);
    $form.trigger('reset');
    $(document).find('.' + buttonIClass).click(function(){
        $('#' + modalId).modal('hide');
    });
}


function handleSelection(assetArr, $table, $selectAll, itemSelector)
{
    const $tbody = $table.find('tbody');

    // SELECT ALL
    $selectAll.on('change', function () {
        const checked = this.checked;

        const $items = $tbody.find(itemSelector);

        // clear array without losing reference
        assetArr.length = 0;

        $items.prop('checked', checked);

        if (checked) {
            $items.each(function () {
                assetArr.push(this.value);
            });
        }
    });

    // INDIVIDUAL ITEMS (dynamic safe)
    $tbody.on('change', itemSelector, function () {
        const val = this.value;

        if (this.checked) {
            if (assetArr.indexOf(val) === -1) assetArr.push(val);
        } else {
            const i = assetArr.indexOf(val);
            if (i !== -1) assetArr.splice(i, 1);
        }

        // sync select all
        const total = $tbody.find(itemSelector).length;
        const checked = $tbody.find(itemSelector + ':checked').length;

        $selectAll.prop('checked', total > 0 && total === checked);
    });
}


function dynamicModalClosed(className){
    $(document).find('.' + className).click(function(){
        $(this).closest('.modal').modal('hide');
    });
}


function disabledInputTagOnChekced($type, $inputId){

    const $inputTag = $('#' + $type);

    $inputTag.on('change', function () {
        if(this.checked){
            $('#' + $inputId).prop('disabled', false);
        }
        else{
            $('#' + $inputId).prop('disabled', true);
        }
    });
}

// TABLE DRAG AND DROP

function initTable(tableId) {
    const table = $("#" + tableId);

    // ROW DRAG
    table.find("tbody").sortable({
        helper: function(e, tr){
        var originals = tr.children();
        var helper = tr.clone();
        helper.children().each(function(i){
            $(this).width(originals.eq(i).width());
        });
        return helper;
        }
    });

    // COLUMN DRAG
    function makeColumnsDraggable(){
        table.find("thead tr").sortable({
        axis: "x",
        start: function(e, ui){
            ui.item.data("start", ui.item.index());
        },
        stop: function(e, ui){
            var start = ui.item.data("start");
            var end = ui.item.index();

            table.find("tbody tr").each(function(){
            var cell = $(this).children().eq(start).detach();
            if(end === 0){
                $(this).prepend(cell);
            } else {
                $(this).children().eq(end - 1).after(cell);
            }
            });
        }
        });
    }

    makeColumnsDraggable();

    return {
        addColumn: function(field){
        table.find("thead tr").append("<th>"+field+"</th>");
        table.find("tbody tr").each(function(){
            $(this).append("<td>"+field+"</td>");
        });
        makeColumnsDraggable();
        },
        removeColumn: function(field){
        var index;
        table.find("th").each(function(i){
            if($(this).text() === field) index = i;
        });
        table.find("tr").each(function(){
            $(this).children().eq(index).remove();
        });
        },
        
    };
}

function initTableHeader(tableId) {

    const table = $("#" + tableId);

    // ================= ROW DRAG =================
    table.find("tbody").sortable({
        helper: function(e, tr){
            var originals = tr.children();
            var helper = tr.clone();
            helper.children().each(function(i){
                $(this).width(originals.eq(i).width());
            });
            return helper;
        }
    });

    // ================= PUBLIC API =================
    return {

        addColumn: function(field){

            // Append NEW ROW in tbody
            var newRow = `
                <tr data-field="${field}">
                    <td class="label" >${field}</td>
                    <td>Sample</td>
                </tr>
            `;

            table.find("tbody").append(newRow);
        },

        removeColumn: function(field){

            // Remove row based on data attribute
            table.find("tbody tr[data-field='"+field+"']").remove();
        }

    };
}

function saveTable(tableId) {
  var table = $("#" + tableId);
  var data = {};

  // Save headers (column names)
  data.columns = [];
  table.find("thead th").each(function(){
    data.columns.push($(this).text());
  });

  // Save rows
  data.rows = [];
  table.find("tbody tr").each(function(){
    var row = [];
    $(this).children().each(function(){
      row.push($(this).find("input").length ? $(this).find("input").val() : $(this).text());
    });
    data.rows.push(row);
  });

  return JSON.stringify(data, null, 2); // pretty JSON
}

function restoreTable(tableId, jsonData) {
  var table = $("#" + tableId);
  var data = JSON.parse(jsonData);

  // Clear old table
  table.find("thead tr").empty();
  table.find("tbody").empty();

  // Rebuild header
  data.columns.forEach(function(col){
    table.find("thead tr").append("<th>"+col+"</th>");
  });

  // Rebuild rows
  data.rows.forEach(function(row){
    var tr = $("<tr></tr>");
    row.forEach(function(cell){
      if(cell !== null && typeof cell === "string" && cell.startsWith("input:")) {
        tr.append("<td><input type='text' value='"+cell.slice(6)+"'></td>");
      } else {
        tr.append("<td>"+cell+"</td>");
      }
    });
    table.find("tbody").append(tr);
  });
}

function syncCheckboxes(tableId){
  var table = $("#" + tableId);
  var existing = [];

  table.find("thead th").each(function(){
    existing.push($(this).text());
  });

  $("input[data-table='"+tableId+"']").each(function(){
    var field = this.value;
    this.checked = existing.includes(field);
  });
}


function sybcCheckboxesTableSwapping(tableId){

    var table = $("#" + tableId);
    var existing = [];


    table.find("tbody tr").each(function(){
        existing.push($(this).data("field"));
    });

    $("input[data-table='"+tableId+"']").each(function(){
        this.checked = existing.includes(this.value);
    });
}
  
function updateDropState(tableId, wrapperId) {
    const rowCount = $("#" + tableId + " tbody tr").length;

    if (rowCount === 0) {
        $("#" + wrapperId).addClass("yyestate-drophere");
    } else {
        $("#" + wrapperId).removeClass("yyestate-drophere");
    }
}

function enableTableRowSwapping(tableIds) { 


  tableIds.forEach(function(id){
    $("#" + id + " tbody").sortable({
      connectWith: tableIds.map(t => "#" + t + " tbody").join(", "),
      placeholder: "row-placeholder",
      helper: function(e, tr){
        var originals = tr.children();
        var helper = tr.clone();
        helper.children().each(function(i){
          $(this).width(originals.eq(i).width());
        });
        return helper;
      }
    });
  });

}

function saveTableSwapping(tableIds) {

  var result = {};

  tableIds.forEach(function(id){

    result[id] = [];

    $("#" + id + " tbody tr").each(function(){

      result[id].push({
        field: $(this).data("field"),
        cells: $(this).children().map(function(){
          return $(this).text();
        }).get()
      });

    });

  });

  return JSON.stringify(result, null, 2);
}

function loadTableSwapping(json, tableIds){

  var data = JSON.parse(json);

  tableIds.forEach(function(id){

    var tbody = $("#" + id + " tbody");
    tbody.empty();

    if(!data[id]) return;

    data[id].forEach(function(row){

      var tr = $("<tr></tr>").attr("data-field", row.field);

      row.cells.forEach(function(cell){
        tr.append("<td>" + cell + "</td>");
      });

      tbody.append(tr);

    });

  });

}

// DOCUMENT PRINTING
var tableToExcel = (function() {
    var uri = 'data:application/vnd.ms-excel;base64,',
        template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--><meta charset="UTF-8"><style> table, td {border:thin solid black}table {border-collapse:collapse}</style></head><body><table>{table}</table></body></html>',
        base64 = function(s) {
            return window.btoa(unescape(encodeURIComponent(s)))
        },
        format = function(s, c) {
            return s.replace(/{(\w+)}/g, function(m, p) {
                return c[p];
            })
        }
    return function(table, name) {
        if (!table.nodeType) table = document.getElementById(table)
        var ctx = {
            worksheet: name || 'Worksheet',
            table: table.innerHTML
        }
        //window.location.href = uri + base64(format(template, ctx))
        var today = new Date();
        var dd = today.getDate();
        var mm = today.getMonth() + 1;
        var yyyy = today.getFullYear();
        var hour = today.getHours();
        var minute = today.getMinutes();
        var second = today.getSeconds();

        if (dd < 10) {
            dd = '0' + dd
        }

        if (mm < 10) {
            mm = '0' + mm
        }

        today = mm + '/' + dd + '/' + yyyy + ' ' + hour + ':' + minute + ':' + second;
        //var downloadName = "Attendance Report";
        var link = document.createElement("a");
        document.body.appendChild(link);
        link.download = name + " [" + today + "]" + ".xls";
        link.href = uri + base64(format(template, ctx));
        link.click();
    }


})()

function printReport(title, content) {
    var frame1 = $('<iframe />');
    frame1[0].name = "frame1";
    frame1.css({
        "position": "absolute",
        "top": "-1000000px",
        
    });
    $("body").append(frame1);


    var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
    frameDoc.document.open();
    //Create a new HTML document.
    frameDoc.document.write('<html><head><title>Service Charge Report</title>');
    frameDoc.document.write('</head><body>');
    //Append the external CSS file.
    frameDoc.document.write('<link href="/hris/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />');
    //Append the DIV contents.
    frameDoc.document.write(title);
    frameDoc.document.write('</br>');
    frameDoc.document.write(content);
    frameDoc.document.write('</body></html>');
    frameDoc.document.close();
    setTimeout(function() {
        window.frames["frame1"].focus();
        window.frames["frame1"].print();
        frame1.remove();
    }, 500);
}

//LIST OF MONTH OPTION
function listOfMonth(idClassAtrr){

  var monthNames = ["January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
  ];

  var selectBox = $("#" + idClassAtrr);
  $.each(monthNames, function(index, value) {
    selectBox.append("<option value='" + value + "'>" + value + "</option>");
  });

}

function listOfYear(idClassAtrr){
  var currentYear = new Date().getFullYear();
  var selectBox = $("#" + idClassAtrr);
  for (var i = currentYear; i >= 2010; i--) {
    selectBox.append("<option value='" + i + "'>" + i + "</option>");
  }
}


function onCheckDisplay(idAttr, attrValue ) {
    $(`input#${idAttr}`).on('change', function() {
      if (this.checked) {
        $(`div#${attrValue}`).removeClass('d-none');
      } else {
        $(`div#${attrValue}`).addClass('d-none');
      }
    })
}

// TOAST NOTIFCATION

function showSuccessMessage(message) {
  Toast.fire({
    icon: "success",
    title: message
  });
}


// Error toast
function showErrorMessage(message) {
  Toast.fire({
    icon: "error",
    title: message
  });
}

// Info toast (bottom)
function showInfoBottom(message, iconClass, position) {
  Toast.fire({
    icon: iconClass,
    title: message,
    position: position
  });
}






