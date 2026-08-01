@extends('admin.layout.app')
@section('title','Plaintiff / Defendant Documents')
@section('content')
<div class="page-title">
    <div class="title_left">
        <h4>Plaintiff / Defendant Name : {{$name}} </h4>
    </div>


</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="" role="tabpanel" data-example-id="togglable-tabs">
                <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                    <li role="presentation" class="{{ request()->is('admin/clients/*') ? 'active' : '' }}"><a href="{{ route('clients.show', [$client->id]) }}">Plaintiff / Defendant Detail</a>
                    </li>

                    @if($adminHasPermition->can(['case_list']) =="1")
                    <li class="{{ request()->is('admin/client/case-list/*') ? 'active' : '' }}" role="presentation"><a href="{{route('clients.case-list',[$client->id])}}">Cases</a>
                    </li>
                    @endif


                    @if(false && $adminHasPermition->can(['invoice_list']) =="1")
                    <li class="{{ request()->is('admin/client/account-list/*') ? 'active' : '' }}" role="presentation"><a href="{{route('clients.account-list',[$client->id])}}">Account</a>
                    </li>
                    @endif

                    @if($adminHasPermition->can(['invoice_list']) =="1")
                    <li class="{{ request()->is('admin/client/document-list/*') ? 'active' : '' }}" role="presentation"><a href="{{route('clients.document-list',[$client->id])}}">Documents</a>
                    </li>
                    @endif
                </ul>


            </div>

            <div class="x_content">

                <table id="clientAccountlistDatatable" class="table" data-url="{{ route('document-list-client') }}">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Plaintiff / Defendant</th>
                            <th>Case</th>
                            <th>Document</th>
                            <th data-orderable="false" class="text-center">Action</th>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>

</div>
<div id="load-modal"></div>

<input type="hidden" name="advo_client_id" id="advo_client_id" value="{{$advo_client_id}}">

<input type="hidden" name="token-value" id="token-value" value="{{csrf_token()}}">

@endsection
@push('js')
<script src="{{asset('assets/js/document/client-document-datatable.js')}}"></script>
@endpush