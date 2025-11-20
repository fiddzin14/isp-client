    
//awal ribuan
var getFloat = function(val) {
    _tmp = parseFloat(val) || 0;
    return _tmp;
}

var getLocaleFloat = function(val) {
    _tmp = getFloat(val).toLocaleString('id-ID', {
        maximumFractionDigits: 2
    });
    return _tmp;
}

var elementRibuan = function(el) {
    $(el).attr('data-number', getFloat($(el).val()));

    $(el).on("blur", function(e) {
        $(this).attr("data-number", getFloat($(this).val()));
        $(this).val(getLocaleFloat($(this).val()));
    });

    $(el).on("focus", function(e) {
        if ($(this).attr('data-number') != undefined) {
            original_number = $(this).attr('data-number');
            $(this).val(original_number);
        }

        this.select();
    });

    $(el).on("input", function(e) {
        $(this).val($(this).val().replace(/[^0-9\,\.]/gi, '').replace(/[\,]/gi, '.'));
    });
}

var setRibuan = function(el, val) {
    $(el).val(val);
    $(el).attr("data-number", getFloat(val));
}

var setRibuanBlur = function(el, val) {
    $(el).val(val);
    $(el).attr("data-number", getFloat(val));
    $(el).trigger("blur");
}

var getRibuan = function(el) {
    return $(el).attr('data-number');
}

var elementRibuanText = function(el, number, prefix = '') {
    $(el).attr('data-number', getFloat(number));

    format = prefix + getLocaleFloat(number);
    $(el).text(format);
}

var convertRibuan = function(number, prefix = '') {
    format = prefix + getLocaleFloat(number);
    return format;
}

var round = function(number, decimal = 2) {
    format = parseFloat(number).toFixed(decimal);
    return format;
}