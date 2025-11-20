<h1 class="page-header d-print-none">{{ trans('payment-type.singular') }}
</h1>

<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-condensed table-striped">
                        <tbody>
                            <tr>
                                <th>{{ trans('payment-type.payment_type_code') }}</th>
                                <td>{{ $paymenttype->payment_type_code }}</td>
                            </tr>
                            <tr>
                                <th> {{ trans('payment-type.payment_type_name') }} </th>
                                <td> {{ $paymenttype->payment_type_name }} </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
