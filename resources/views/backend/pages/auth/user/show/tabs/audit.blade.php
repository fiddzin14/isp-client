@php
        foreach ($user->ledgers()->get()->take(10)->reverse() as $ledger) {
            $metadatas = $ledger->getMetadata();
@endphp



        <table class="table table-condensed table-bordered">
            <tr>
                <th>Event</th>
                <td>{{$metadatas['ledger_event']}}</td>

                <th>Date</th>
                <td>{{$metadatas['ledger_created_at']}}</td>
            </tr>
            <tr>
                <th>IP Address</th>
                <td>{{$metadatas['ledger_ip_address']}}</td>

                <th>URL</th>
                <td>{{$metadatas['ledger_url']}}</td>
            </tr>
            <tr>
                <th>Browser</th>
                <td colspan="3">{{$metadatas['ledger_user_agent']}}</td>
            </tr>
        </table>



        <table class="table table-condensed table-bordered table-striped">
            <tr>
                <th colspan="2" class="text-center">DATA</th>
            </tr>
        @php
        $datas = $ledger->getData();
        foreach ($datas as $key => $value) {
            @endphp
            <tr>
            <th>{{$key}}</th>
        <td>{{$value}}</td>

        </tr>
        @php
        }
        @endphp
</table>

    @php
        }
    @endphp

