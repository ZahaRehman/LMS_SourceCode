<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\CaseType;
use App\Model\CaseStatus;
use App\Model\CourtCase;
use App\Model\CourtType;
use App\Model\Document;
use App\Model\ExpenseCats;
use App\Model\ExpensesItem;
use App\Model\Judge;
use Validator;
use App\Traits\DatatablTrait;
use Illuminate\Support\Facades\Storage;
use Session;
use DB;
use Exception;

// use App\Helpers\LogActivity;

class CourtOrdersController extends Controller
{
    use DatatablTrait;
    public function __construct()
    {
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        // preparing scope
        $id = $request->id;
        $view = $request->view;
        $download = $request->download;

        // view the document
        if ($view == 1) {
            // get the document from db
            $document = Document::find($id);

            // response the file
            return Storage::response($document->path);
        }

        // download the document
        if ($download == 1) {
            // get the document from db
            $document = Document::find($id);

            // response the file
            return Storage::download($document->path);
        }

        // users
        $user = \Auth::guard('admin')->user();

        // preparing data
        $documentsStatsData = DB::table('documents AS d')
            ->where('d.flag_court_order', 1)
            ->selectRaw('court_type, count(*) AS count')
            ->groupBy('d.court_type')
            ->get();

        // preparing data
        $districts = DB::table('districts AS d')->get();

        // loop to all documents to prepare stats
        $documentsStats = [];
        foreach ($documentsStatsData as $documentsStatsRow) {
            $documentsStats[$documentsStatsRow->court_type] = $documentsStatsRow->count;
        }

        // view
        return view('admin.court_orders.index', [
            'court_types' => CourtType::get(),
            'districts' => $districts,
            'documentsStats' => $documentsStats
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // preparing data
        $districts = DB::table('districts AS d')->get();

        $data['districts'] = $districts;
        $data['cases_list'] = CourtCase::get();
        $data['court_types'] = CourtType::get();

        return response()->json([
            'html' =>  view('admin.court_orders.upload', $data)->render()
        ]);
    }

    public function DocumentList(Request $request)
    {
        // Listing column to show
        $columns = array(
            0 => 'id',
            1 => 'name',
            2 => 'is_active',
        );

        // other params
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        // search params
        $court_type = $request->input('court_type');
        $case_number = $request->input('case_number');
        $document_date = $request->input('document_date');
        $case_title = $request->input('case_title');
        $property_address = $request->input('property_address');

        // preparing data
        $dataResult = DB::table('documents AS d')
            ->leftJoin('court_cases AS cc', 'cc.id', '=', 'd.case_id')
            ->leftJoin('court_types AS ct', 'd.court_type', '=', 'ct.id')
            ->leftJoin('districts AS dd', 'd.district_id', '=', 'dd.id')
            ->where('d.flag_court_order', 1)
            ->select(
                'd.id AS id',
                'd.case_id',
                'd.name',
                'd.path',
                'd.court_type',
                'd.case_number',
                'd.case_title',
                'd.document_date',
                'd.property_address',
                'ct.court_type_name',
                'dd.name as district_name'
            );

        // court type name
        if (!is_null($court_type) && !empty($court_type)) {
            $dataResult->where('d.court_type', $court_type);
        }

        // court type name
        if (!is_null($case_number) && !empty($case_number)) {
            $dataResult->where('d.case_number', 'like', "%{$case_number}%");
        }

        // court type name
        if (!is_null($document_date) && !empty($document_date)) {
            $dataResult->where('d.document_date', $document_date);
        }

        // court type name
        if (!is_null($case_title) && !empty($case_title)) {
            $dataResult->where('d.case_title', 'like', "%{$case_title}%");
        }

        // court type name
        if (!is_null($property_address) && !empty($property_address)) {
            $dataResult->where('d.property_address', 'like', "%{$property_address}%");
        }

        // collection data
        $customcollections = $dataResult;

        // total filtered results
        $totalFiltered = $customcollections->count();

        // getting list of all data
        $customcollections = $customcollections->offset($start)->limit($limit)->orderBy($order, $dir)->get();

        // preparing data set
        $data = [];

        // loop to all the data
        foreach ($customcollections as $key => $item) {
            // preparing row
            $row = array(
                'id' => $item->id,
                'case_number' => $item->case_number,
                'court_name' => $item->court_type_name,
                'district' => $item->district_name,
                'title' => $item->case_title,
                'section' => '-',
                'date_of_filing' => $item->document_date,
                'date_of_order' => date('Y-m-d'),
                // 'property_address' => $item->property_address,
                'copy_of_order' => '
                    <!--<a href="' . url('admin/case-documents/5') . '"><i class="fa fa-eye"></i>&nbsp;&nbsp;View Case</a><br />-->
                    <a href="' . route('court-orders.index', array('id' => $item->id, 'view' => 1)) . '" onclick="return view_documents(this);" data-id="' . $item->id . '"><i class="fa fa-eye"></i>&nbsp;&nbsp;view</a>
                ',
            );

            $data[] = $row;
        }

        // preparing json data
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalFiltered),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        // return the json response
        return response()->json($json_data);
    }

    public function DocumentListImages(Request $request)
    {
        // search params
        $id = $request->input('id');
        $document = DB::table('documents')->where('id', $id)->first();

        // preparing data
        $dataResult = DB::table('documents AS d')
            ->leftJoin('court_cases AS cc', 'cc.id', '=', 'd.case_id')
            ->leftJoin('court_types AS ct', 'd.court_type', '=', 'ct.id')
            ->leftJoin('districts AS dd', 'd.district_id', '=', 'dd.id')
            ->where('d.flag_court_order', 1)
            ->select(
                'd.id AS id',
                'd.case_id',
                'd.name',
                'd.path',
                'd.court_type',
                'd.case_number',
                'd.case_title',
                'd.document_date',
                'd.property_address',
                'ct.court_type_name',
                'dd.name as district_name'
            );

        // court type name
        if (isset($document->case_number)) {
            $dataResult->where('d.case_number', "{$document->case_number}");
        }

        // collection data
        $customcollections = $dataResult;

        // getting list of all data
        $customcollections = $customcollections->get();

        $data = [];
        foreach ($customcollections as $row) {
            // preparing image
            $row->mediaType = strpos($row->path, '.pdf') > 0 ? 'pdf' : 'image';
            $row->imageURL = route('court-orders.index', array('id' => $row->id, 'view' => 1));

            // preparing data
            $data[] = $row;
        }
        // preparing json data
        $json_data = array(
            "data" => $data,
        );

        // return the json response
        return response()->json($json_data);
    }

    public function DocumentUpload(Request $request)
    {
        // store the file and save it
        $path = $request->file('qqfile')->store('documents');

        try {
            // store a document in the database
            $document = new Document();
            $document->flag_court_order  = 1;
            $document->zone_id  = $request->zone;
            $document->district_id  = $request->district;
            $document->document_type_id  = 10;
            $document->court_type  = $request->court_type;
            $document->court_type  = $request->court_type;
            $document->case_number  = $request->case_number;
            $document->case_title  = $request->case_title;
            $document->document_date  = $request->document_date;
            $document->property_address  = $request->property_address;
            $document->name  = $request->qqfilename;
            $document->path  = $path;
            $document->save();
        } catch (Exception $e) {
            echo $e->getMessage();
            exit;
        }

        // file uploaded
        return response()->json([
            'success' => true,
            'message' => 'Expense type added successfully',
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'   => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }

        $casetype = new ExpenseCats();
        $casetype->advocate_id  = "1";
        $casetype->name  = $request->name;
        $casetype->description  = $request->description;
        $casetype->save();

        return response()->json([
            'success' => true,
            'message' => 'Expense type added successfully',
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {


        $data['expense'] = ExpenseCats::findorfail($id);

        return response()->json([
            'html' =>  view('admin.expence.expense_type_edit', $data)->render()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $validator = Validator::make($request->all(), [
            'name'   => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }

        $casetype = ExpenseCats::findorfail($id);
        $casetype->name  = $request->name;
        $casetype->description  = $request->description;
        $casetype->save();



        return response()->json([
            'success' => true,
            'message' => 'Expense type updated successfully',

        ], 200);
    }

    public function destroy($id)
    {
        $row = Document::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Document deleted successfully.'
        ], 200);
    }

    public function DocumentClientList(Request $request)
    {
        $client_id = $request->advocate_client_id;
        $user = \Auth::guard('admin')->user();
        $isEdit = $user->can('expense_type_edit');
        $isDelete = $user->can('expense_type_delete');

        // Listing column to show
        $columns = array(
            0 => 'id',
            1 => 'name',
            2 => 'is_active',
        );

        $totalData = Document::count();
        $totalRec = $totalData;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');

        // preparing data
        $dataResult = DB::table('documents AS d')
            ->leftJoin('court_cases AS cc', 'cc.id', '=', 'd.case_id')
            ->leftJoin('advocate_clients AS ac', 'cc.advo_client_id', '=', 'ac.id')
            ->select(
                'd.id AS id',
                'd.case_id',
                'd.name',
                'd.path',
                'd.created_at',
                'd.updated_at',
                'cc.case_number',
                'ac.id as client_id',
                'ac.first_name',
                'ac.middle_name',
                'ac.last_name'
            )->where('ac.id', '=', $client_id);

        $customcollections = $dataResult;

        // $customcollections = Document::when($search, function ($query, $search) {
        //     return $query->where('name', 'LIKE', "%{$search}%");
        // });

        $totalFiltered = $customcollections->count();

        $customcollections = $customcollections->offset($start)->limit($limit)->orderBy($order, $dir)->get();

        $data = [];

        foreach ($customcollections as $key => $item) {
            // preparing client name
            $client_name = array($item->first_name, $item->middle_name, $item->last_name);
            $client_name = array_filter($client_name);
            $client_name = implode(' ', $client_name);

            // preparing row
            $row = array(
                'id' => $item->id,
                'client' => '<a href="' . route('clients.show', $item->client_id) . '">' . $client_name . '</a>',
                'case' => '<a href="' . url('admin/case-list/' . $item->case_id) . '">' . $item->case_number . '</a>',
                'document_name' => '<a href="' . route('documents.index', array('id' => $item->id, 'view' => 1)) . '" target="_blank">' . $item->name . '</a>',
                'action' => $this->action([
                    'view' => route('documents.index', array('id' => $item->id, 'view' => 1)),
                    'download' => route('documents.index', array('id' => $item->id, 'download' => 1)),
                    'delete_permission' => $isDelete,
                    'delete' => collect([
                        'id' => $item->id,
                        'action' => route('documents.destroy', $item->id),
                    ])
                ])
            );

            $data[] = $row;
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return response()->json($json_data);
    }

    public function DocumentCaseList(Request $request)
    {
        $case_id = $request->case_id;
        $user = \Auth::guard('admin')->user();
        $isEdit = $user->can('expense_type_edit');
        $isDelete = $user->can('expense_type_delete');

        // Listing column to show
        $columns = array(
            0 => 'id',
            1 => 'name',
            2 => 'is_active',
        );

        $totalData = Document::count();
        $totalRec = $totalData;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');

        // preparing data
        $dataResult = DB::table('documents AS d')
            ->leftJoin('court_cases AS cc', 'cc.id', '=', 'd.case_id')
            ->leftJoin('advocate_clients AS ac', 'cc.advo_client_id', '=', 'ac.id')
            ->select(
                'd.id AS id',
                'd.case_id',
                'd.name',
                'd.path',
                'd.created_at',
                'd.updated_at',
                'cc.case_number',
                'ac.id as client_id',
                'ac.first_name',
                'ac.middle_name',
                'ac.last_name'
            )->where('d.case_id', '=', $case_id);

        $customcollections = $dataResult;

        // $customcollections = Document::when($search, function ($query, $search) {
        //     return $query->where('name', 'LIKE', "%{$search}%");
        // });

        $totalFiltered = $customcollections->count();

        $customcollections = $customcollections->offset($start)->limit($limit)->orderBy($order, $dir)->get();

        $data = [];

        foreach ($customcollections as $key => $item) {
            // preparing client name
            $client_name = array($item->first_name, $item->middle_name, $item->last_name);
            $client_name = array_filter($client_name);
            $client_name = implode(' ', $client_name);

            // preparing row
            $row = array(
                'id' => $item->id,
                'client' => '<a href="' . route('clients.show', $item->client_id) . '">' . $client_name . '</a>',
                'case' => '<a href="' . url('admin/case-list/' . $item->case_id) . '">' . $item->case_number . '</a>',
                'document_name' => '<a href="' . route('documents.index', array('id' => $item->id, 'view' => 1)) . '" target="_blank">' . $item->name . '</a>',
                'action' => $this->action([
                    'view' => route('documents.index', array('id' => $item->id, 'view' => 1)),
                    'download' => route('documents.index', array('id' => $item->id, 'download' => 1)),
                    'delete_permission' => $isDelete,
                    'delete' => collect([
                        'id' => $item->id,
                        'action' => route('documents.destroy', $item->id),
                    ])
                ])
            );

            $data[] = $row;
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return response()->json($json_data);
    }
}
