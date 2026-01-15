
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        #result { color: #1e7e34; margin-top: 1rem; font-weight: 700; } /* green */
        #alerts .alert { margin-top: 1rem; }
    </style>
</head>
<body>
<div class="container" style="max-width:600px;margin-top:40px;">
    <h2>Payment</h2>

    <div id="alerts"></div>

    <form id="paymentForm" action="{{ route('payment') }}" method="POST" novalidate>
        @csrf

        <div class="form-group">
            <label for="amount">Amount</label>
            <input name="amount" id="amount" type="number" class="form-control" placeholder="Enter amount (e.g. 100.00)" value="{{ old('amount') }}">
        </div>

        <div class="form-group">
            <label for="discount">Discount</label>
            <input name="discount" id="discount" type="number" class="form-control" placeholder="Enter discount (e.g. 10.00)" value="{{ old('discount') }}">
        </div>

        <div class="form-group">
            <label for="tax">Tax (%)</label>
            <input name="tax" id="tax" type="number" class="form-control" placeholder="Enter tax percent (e.g. 5.5)" value="{{ old('tax') }}">
        </div>

        <button type="submit" id="payBtn" class="btn btn-primary">Pay</button>
    </form>

    <div id="result" aria-live="polite"></div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
(function($){
    'use strict';

    function toFloat(val){
        if (val === undefined || val === null) return null;
        val = String(val).trim();
        if (val === '') return null;
        // allow comma decimal separators
        val = val.replace(/,/g, '.');
        var f = parseFloat(val);
        return isNaN(f) ? null : f;
    }

    function showErrors(messages){
        var html = '<div class="alert alert-danger"><ul>';
        messages.forEach(function(m){ html += '<li>' + m + '</li>'; });
        html += '</ul></div>';
        $('#alerts').html(html);
        $('#result').text('');
        $('html,body').animate({ scrollTop: $('#alerts').offset().top - 20 }, 200);
    }

    function showSuccess(message, resultText){
        var html = '<div class="alert alert-success">' + (message || 'Payment submitted successfully.') + '</div>';
        $('#alerts').html(html);
        $('#result').text(resultText || '');
        $('html,body').animate({ scrollTop: $('#alerts').offset().top - 20 }, 200);
    }

    function formatMoney(num){
        if (num === null || num === undefined || isNaN(num)) return '';
        return Number(num).toFixed(2);
    }

    $(function(){
        $('#paymentForm').on('submit', function(e){
            e.preventDefault();
            $('#alerts').empty();
            $('#result').empty();

            var $form = $(this);
            var $btn = $('#payBtn');
            $btn.prop('disabled', true);

            var amount = toFloat($('#amount').val());
            var discount = toFloat($('#discount').val());
            var tax = toFloat($('#tax').val());

            var clientErrors = [];

            if (amount === null || amount <= 0) clientErrors.push('Amount is required and must be greater than 0.');
            if (discount === null) discount = 0; // treat empty discount as 0
            if (discount < 0) clientErrors.push('Discount must be 0 or greater.');
            if (discount > amount) clientErrors.push('Discount cannot be greater than amount.');
            if (tax === null) clientErrors.push('Tax is required and must be a number.');
            if (tax < 0) clientErrors.push('Tax must be 0 or greater.');
            if (tax > 99.99) clientErrors.push('Tax cannot be greater than 99.99.');

            if (clientErrors.length){
                showErrors(clientErrors);
                $btn.prop('disabled', false);
                return;
            }

            // compute final: (amount - discount) * (1 + tax/100)
            var taxable = (amount - discount);
            if (taxable < 0) taxable = 0;
            var finalAmount = taxable * (1 + (tax / 100));

            // send AJAX as JSON (server should accept JSON or standard form data)
            var payload = {
                _token: $form.find('input[name="_token"]').val(),
                amount: Number(formatMoney(amount)),
                discount: Number(formatMoney(discount)),
                tax: Number(formatMoney(tax))
            };

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                contentType: 'application/json; charset=utf-8',
                data: JSON.stringify(payload),
                dataType: 'json',
                timeout: 15000
            }).done(function(resp){
                var message = (resp && resp.message) ? resp.message : 'Payment submitted successfully.';
                // prefer server-calculated final if returned; otherwise use client calc
                var displayResult = '';
                if (resp && resp.data && (resp.data.final ?? resp.data.total ?? resp.data.amount)) {
                    // try common keys
                    displayResult = resp.data.final ?? resp.data.total ?? resp.data.amount;
                    // ensure formatted
                    displayResult = formatMoney(parseFloat(displayResult));
                } else {
                    displayResult = formatMoney(finalAmount);
                }

                showSuccess(message, displayResult ? 'Result: ' + displayResult : '');
                $form[0].reset();
            }).fail(function(xhr){
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors){
                    var errors = [];
                    $.each(xhr.responseJSON.errors, function(k, v){
                        if (Array.isArray(v)) v.forEach(function(m){ errors.push(m); });
                        else errors.push(v);
                    });
                    showErrors(errors);
                } else if (xhr.responseJSON && xhr.responseJSON.message){
                    showErrors([xhr.responseJSON.message]);
                } else {
                    showErrors(['An unexpected error occurred. Please try again later.']);
                }
            }).always(function(){
                $btn.prop('disabled', false);
            });
        });
    });
})(jQuery);
</script>
</body>
</html>
