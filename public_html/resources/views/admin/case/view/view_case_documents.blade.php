@extends('admin.layout.app')
@section('title', 'Case Transfer')
@section('content')

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">

                <div class="x_content">
                    @include('admin.case.view.card_header2')
                    <!-- <div class="x_title">
                                                                                                                                    <h2> Case</h2>
                                                                                                                                    <ul class="nav navbar-right panel_toolbox">
                                                                                                                                        <li>

                                                                                                                                            <a class="card-header-color " href="{{ url('admin/case-running-download/' . $case_id . '/download') }}" title="Download case file"><i class="fa fa-download fa-2x"></i></a>
                                                                                                                                        </li>
                                                                                                                                        <li>
                                                                                                                                            <a class="card-header-color " href="{{ url('admin/case-running-download/' . $case_id . '/print') }}" title="Print case file" target="_blank"><i class="fa fa-print fa-2x"></i></a>
                                                                                                                                        </li>

                                                                                                                                    </ul>
                                                                                                                                    <div class="clearfix"></div>
                                                                                                                                </div> -->

                    <!-- <br>
                                                                                                                                <div class="" role="tabpanel" data-example-id="togglable-tabs">
                                                                                                                                    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                                                                                                                                        <li role="presentation" class="@if (Request::segment(2) == 'case-running') active @ else @endif"><a href="{{ route('case-running.show', $case_id) }}">Detail</a>
                                                                                                                                        </li>
                                                                                                                                        <li role="presentation" class="@if (Request::segment(2) == 'case-history') active @ else @endif"><a href="{{ url('admin/case-history/' . $case_id) }}">History</a>

                                                                                                                                        </li>
                                                                                                                                        <li role="presentation" class="@if (Request::segment(2) == 'case-transfer') active @ else @endif"><a href="{{ url('admin/case-transfer/' . $case_id) }}">Transfer</a>
                                                                                                                                        </li>
                                                                                                                                        <li role="presentation" class="@if (Request::segment(2) == 'case-documents') active @ else @endif"><a href="{{ url('admin/case-documents/' . $case_id) }}">Documents</a>
                                                                                                                                        </li>
                                                                                                                                    </ul>

                                                                                                                                </div> -->
                    <style>
                        .cc-round-box {
                            display: inline-block;
                            width: 100%;
                            padding: 40px 0;
                            text-align: center;
                            font-weight: bold;
                            border-radius: 8px;
                            margin-bottom: 8px;
                        }
                    </style>
                    <div class="row">
                        <?php foreach ($documentTypes as $index => $documentType) : ?>
                        <div class="col-md-4">
                            <a href="javascript:void();"
                                onclick="jQuery('.documents-sections').hide(); jQuery('.documents-{{ $documentType->id }}').show();">
                                <span class="bg-primary cc-round-box">{{ $index + 1 }}. {{ $documentType->name }}</span>
                            </a>
                        </div>
                        <?php endforeach; ?>

                    </div>
                    <div class="row">
                        <?php
                        $documentsDataData = [
                            'index' => [
                                'SUMMARY',
                                'NOTING SHEET',
                                'NOTING SHEET',
                                'NOTING SHEET',
                                'INTERIM ORDER PG 1',
                                'INTERIM ORDER PG 2',
                                'Letter',
                                'REFERENCE PG 1',
                                'REFERENCE PG 2',
                                'REFERENCE PG 3',
                                'REFERENCE PG 1',
                                'REFERENCE PG 2',
                                'NEWS PAPER CUTTING',
                                'NEWS PAPER CUTTING',
                                'NEWS PAPER CUTTING',
                                'NEWS PAPER CUTTING',
                                'NEWS PAPER CUTTING',
                                'NEWS PAPER CUTTING',
                                'MANUSCRIPT BOARD P1',
                                'MANUSCRIPT BOARD P2',
                                'MANUSCRIPT BOARD P3',
                                'PICTURE',
                                'SURVEY FORM',
                                'JAMA BANDI',
                                'JAMA BANDI',
                                'JAMA BANDI',
                                'JAMA BANDI',
                                'JAMA BANDI',
                                'MAP',
                                'JAMA BANDI',
                                'MAP',
                                'MAP',
                                'JAMA BANDI',
                                'MAP',
                                'MAP',
                                'ASZ Letter to DA Legal 08-01-2018',
                                'Forwarding Letter DA Legal to AA(HYD) 11-09-2018',
                                'Notice 01-10-2020',
                                'Letter',
                                'Vakalatnama',
                                'Notice 31-12-2020',
                                'Notice 15-10-2020',
                                'Forwarding Letter DA(L) to DA(Hyd)',
                                'Noting Sheet',
                                'Notice 19-02-2021',
                                'Notice 31-12-2020',
                                'Mukhtiarkar Letter 30-09-2020 DA(Hyd)',
                                'noting sheet',
                                'survey form',
                                'Application For Adjournment 18-02-2021',
                                'order',
                                'respondent pg 1',
                                'respondent pg 2',
                                'respondent pg 3',
                                'respondent pg 4',
                                'respondent pg 5',
                                'respondent pg 6',
                                'notice 20-10-2020',
                                'map',
                                'Jama bandi',
                                'survey form',
                                'manuscript board',
                                'Application',
                                'Affidavit From Defendant',
                                'Affidavit From Defendant',
                                'Notice 19-02-2021',
                                'Notice 02-06-2022',
                                'Notice 02-06-2022',
                                'Noting sheet',
                                'Notice 18-08-2022',
                            ],
                            'PETITIONER DOC' => ['PETITION', 'LIST OF DOCMENTS', 'AMENDED PETITION', 'EVIDENCE & CROSS', 'MIS. APPLICATION', 'ANY OTHER DOCUMENTS'],
                            'REVENUE RECORD' => ['JAMABANDI/Khasra Girdawari', 'FRC', 'DEATH CERTIFICATE'],
                            'BRIEF' => ['PREVIOUS INTERIM ORDERS SCANNED', 'NEW INTERIM ORDERS', 'ATTENANCE OF PARTIES'],
                            'RESPONDENT DOC' => ['REPLY ', 'ADDITIONAL REPLY', 'EVIDENCE & CROSS ', 'MIS. APPLICATION', 'ANY OTHER DOCUMENTS'],
                            'RELEVANT LAWS' => ['Evacuee Trust Property Act 1975 ', 'Scheme For Management & Disposal XIII of 1975', 'CPC'],
                            'INTERIM' => ['PREVIOUS INTERIM ORDERS SCANNED', 'NEW INTERIM ORDERS', 'ATTENANCE OF PARTIES'],
                            'NEW RESPONDENT DOC' => ['REPLY ', 'ADDITIONAL REPLY', 'EVIDENCE & CROSS', 'MIS. APPLICATION', 'ANY OTHER DOCUMENTS'],
                            'PREVIOUS ORDERS' => ['Supreme Court of Pakistan', 'High Court', 'Civil Court', 'Federal Secretary, MoRA', 'Chairman, ETPB', 'Administrator', 'Assistant Administrator '],
                        ];
                        ?>
                        <?php foreach ($documents as $documentTypeID => $documentsData) : ?>
                        <div class="documents-sections documents-{{ $documentTypeID }}" <?php print $documentTypeID > 1 ? 'style="display: none;"' : ''; ?>>
                            <div class="col-md-4">
                                <ul>
                                    <?php foreach ($documentsData as $document) : ?>
                                    <?php $url = url('admin/court-orders') . '?id=' . $document->id . '&view=1'; ?>
                                    <li><a href="<?php print $url; ?>" target="_blank"><?php print $document->name; ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <div class="col-md-8">
                                <?php foreach ($documentsData as $document) : ?>
                                <?php $url = url('admin/court-orders') . '?id=' . $document->id . '&view=1'; ?>
                                <a href="<?php print $url; ?>" target="_blank">
                                    <img src="<?php print $url; ?>" class="image" width="48" height="48"
                                        style="border: 1px solid #000000; max-width: 100%; margin-bottom: 12px;" />
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach;?>
                    </div>
                </div>
            </div>
        </div>
    </div>


    </div>

    <div id="load-modal"></div>
    <input type="hidden" name="token-value" id="token-value" value="{{ csrf_token() }}">
    <input type="hidden" name="case_ids" id="case_ids" value="{{ $case_id }}">
    <input type="hidden" name="documents_case_url" id="documents_case_url" value="{{ route('document-list-case') }}">

@endsection
@push('js')
    <!-- <script src="{{ asset('assets/js/document/case-document-datatable.js') }}"></script> -->
@endpush
