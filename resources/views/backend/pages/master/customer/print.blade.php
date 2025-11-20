<h1 class="page-header d-print-none">{{ trans('customer.singular') }}
</h1>

<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-condensed table-striped">
                        <tbody>
                            <tr>
                                <th>{{ trans('customer.cust_code') }}</th>
                                <td>{{ $customer->cust_code }}</td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.cust_name') }} </th>
                                <td> {{ $customer->cust_name }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.contact') }} </th>
                                <td> {{ $customer->contact }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.email') }} </th>
                                <td> {{ $customer->email }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.address') }} </th>
                                <td> {{ $customer->address }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.province') }} </th>
                                <td> {{ $customer->province }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.city') }} </th>
                                <td> {{ $customer->city }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.kecamatan') }} </th>
                                <td> {{ $customer->kecamatan }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.kelurahan') }} </th>
                                <td> {{ $customer->kelurahan }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.kode_pos') }} </th>
                                <td> {{ $customer->kode_pos }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.longitude') }} </th>
                                <td> {{ $customer->longitude }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.latitude') }} </th>
                                <td> {{ $customer->latitude }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.description') }} </th>
                                <td> {{ $customer->description }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.reff_code') }} </th>
                                <td> {{ $customer->reff_code }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.foto') }} </th>
                                <td> {{ $customer->foto }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('customer.is_active') }} </th>
                                <td>{!! $customer->status_label !!} </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
