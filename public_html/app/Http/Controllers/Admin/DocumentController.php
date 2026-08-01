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

class DocumentController extends Controller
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

        // preparing data
        $districts = DB::table('districts AS d')->get();
        $documentTypes = DB::table('documents_types AS d')->get();
        return view('admin.document.document', [
            'screen_type' => 'documents',
            'is_court_order' => false,
            'court_types' => CourtType::get(),
            'case_types' => DB::table('case_types')->select('id', 'case_type_name')->where('is_active', 'Yes')->orderBy('case_type_name', 'ASC')->get(),
            'case_statuses' => DB::table('case_statuses')->select('id', 'case_status_name')->where('is_active', 'Yes')->orderBy('case_status_name', 'ASC')->get(),
            'districts' => $districts,
            'documentTypes' => $documentTypes,
        ]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index_court_orders(Request $request)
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

        // preparing data
        return view('admin.document.document', [
            'screen_type' => 'court_order',
            'is_court_order' => true,
            'court_types' => CourtType::get(),
            'case_types' => DB::table('case_types')->select('id', 'case_type_name')->where('is_active', 'Yes')->orderBy('case_type_name', 'ASC')->get(),
            'case_statuses' => DB::table('case_statuses')->select('id', 'case_status_name')->where('is_active', 'Yes')->orderBy('case_status_name', 'ASC')->get(),
            'districts' => DB::table('districts AS d')->get(),
            'documentTypes' => DB::table('documents_types AS d')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        // preparing data
        $districts = DB::table('districts AS d')->get();
        $documentTypes = DB::table('documents_types AS d')->get();

        $data['is_court_order'] = !empty($request->court_order) && $request->court_order > 0 ? true : false;
        $data['documentTypes'] = $documentTypes;
        $data['districts'] = $districts;
        $data['cases_list'] = CourtCase::get();
        $data['court_types'] = CourtType::get();
        $data['case_types'] = DB::table('case_types')->select('id', 'case_type_name')->where('is_active', 'Yes')->orderBy('case_type_name', 'ASC')->get();
        $data['case_statuses'] = DB::table('case_statuses')->select('id', 'case_status_name')->where('is_active', 'Yes')->orderBy('case_status_name', 'ASC')->get();

        // bulk upload
        if (isset($_GET['bulk'])) {
            return response()->json([
                'html' =>  view('admin.document.upload_bulk', $data)->render()
            ]);
        }
        // normal upload
        else {
            return response()->json([
                'html' =>  view('admin.document.upload', $data)->render()
            ]);
        }
    }

    public function DocumentList(Request $request)
    {
        $user = \Auth::guard('admin')->user();
        $isEdit = $user->user_type == "Admin" ? true : $user->can('case_edit');
        $isDelete = $user->user_type == "Admin" ? true :  $user->can('case_delete');

        // Listing column to show
        $columns = array(
            0 => 'id',
            1 => 'name',
            2 => 'is_active',
        );

        $totalData = Document::count();

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');

        // search params
        $document_type = $request->input('document_type');
        $zone = $request->input('zone');
        $district = $request->input('district');
        $court_type = $request->input('court_type');
        $section = $request->input('section');
        $case_number = $request->input('case_number');
        $property_nature = $request->input('property_nature');
        $case_nature = $request->input('case_nature');
        $document_date = $request->input('document_date');
        $case_title = $request->input('case_title');
        $case_status = $request->input('case_status');
        $present_status = $request->input('present_status');

        // preparing data
        $dataResult = DB::table('documents AS d')
            ->leftJoin('documents_types AS dt', 'd.document_type_id', '=', 'dt.id')
            ->leftJoin('court_cases AS c', 'd.case_number', '=', 'c.case_number')
            ->leftJoin('court_types AS ct', 'c.court_type', '=', 'ct.id')
            ->leftJoin('districts as zone', 'zone.id', '=', 'c.court_zone')
            ->leftJoin('districts as district', 'district.id', '=', 'c.court_district')
            ->leftJoin('case_statuses AS s', 's.id', '=', 'c.case_status')
            // ->where('d.flag_court_order', 0)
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
                'd.present_stage',
                'ct.court_type_name',
                'dt.name as document_type_name',
                'c.case_title',
                'c.case_nature',
                'c.property_nature',
                'c.value_of_property',
                'c.property_full_address',
                'zone.name as court_zone_name',
                'district.name as court_district_name',
                'c.filing_date',
                'c.next_date',
                's.case_status_name',
                DB::raw("DATEDIFF(NOW(), c.filing_date) AS case_age")
            );

        $document_type = $request->input('document_type');
        $zone = $request->input('zone');
        $district = $request->input('district');
        $court_type = $request->input('court_type');
        $section = $request->input('section');
        $case_number = $request->input('case_number');
        $property_nature = $request->input('property_nature');
        $case_nature = $request->input('case_nature');
        $document_date = $request->input('document_date');
        $case_title = $request->input('case_title');
        $case_status = $request->input('case_status');

        // final orders only
        $isCourtOrderView = (!empty($request->court_order) && $request->court_order > 0);
        if (!empty($request->court_order) && $request->court_order > 0) {
            $dataResult->where('d.flag_court_order', 1);
        }

        // document type
        if (!is_null($document_type) && !empty($document_type)) {
            $dataResult->where('d.document_type_id', $document_type);
        }

        // zone
        if (!is_null($zone) && !empty($zone)) {
            $dataResult->where('c.court_zone', $zone);
        }

        // district
        if (!is_null($district) && !empty($district)) {
            $dataResult->where('c.court_district', $district);
        }

        // court type name
        if (!is_null($court_type) && !empty($court_type)) {
            $dataResult->where('c.court_type', $request->court_type);
        }

        // search by section
        if (!empty($section)) {
            $dataResult->where('c.case_types', $section);
        }

        // search by case_number
        if (!empty($case_number)) {
            $dataResult->where('c.case_number', $case_number);
        }

        // search by property_nature
        if (!empty($property_nature)) {
            $dataResult->where('c.property_nature', $property_nature);
        }

        // search by case_nature
        if (!empty($case_nature)) {
            $dataResult->where('c.case_nature', $case_nature);
        }

        // search by document_date
        if (!empty($document_date)) {
            $dataResult->where('c.filing_date', $document_date);
        }

        // search by case_title
        if (!empty($case_title)) {
            $dataResult->where('c.case_title', $case_title);
        }

        // search by case_status
        if (!$isCourtOrderView && !empty($case_status)) {
            $dataResult->where('c.case_status', $case_status);
        }

        // search by case_status
        if ($isCourtOrderView && !empty($present_status)) {
            $dataResult->where('d.present_stage', $present_status);
        }

        $customcollections = $dataResult;
        $totalFiltered = $customcollections->count();
        $customcollections = $customcollections->offset($start)->limit($limit)->orderBy($order, $dir)->get();

        $data = [];
        foreach ($customcollections as $key => $item) {
            // preparing row
            $row = array(
                'id' => $item->id,
                'document_type' => $item->document_type_name,
                'case_number' => $item->case_number,
                'case_title' => $item->case_title,
                'court' => $item->court_type_name,
                'nature_of_case' => $item->case_nature,
                'nature_of_property' => $item->property_nature,
                'value_of_property' => $item->value_of_property,
                'location' => $item->property_full_address,
                'zone' => $item->court_zone_name,
                'district' => $item->court_district_name,
                'filling_date' => $item->filing_date,
                'date_of_order' => $item->document_date,
                'case_age' => $item->case_age . ' days',
                'next_date' => $item->next_date,
                'status' => ($isCourtOrderView ? $item->present_stage : $item->case_status_name),
                'options' => '
                    <a href="' . route('documents.index', array('id' => $item->id, 'view' => 1)) . '" onclick="return view_documents(this);" data-id="' . $item->id . '"><i class="fa fa-eye"></i>&nbsp;&nbsp;view</a>
                    ' . ($isDelete ? ' | <a href="' . route('documents.destroy', $item->id) . '" data-id="' . $item->id . '" class="delete-confrim"><i class="fa fa-trash"></i>&nbsp;&nbsp;delete</a>' : '') . '
                ',
            );
            // <a class="delete-confrim " data-id={{ $delete->get(\'id\') }} href="'..'"><i class="fa fa-trash "></i>&nbsp;&nbsp;Delete</a>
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
            // ->where('d.flag_court_order', 0)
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
            $row->imageURL = route('documents.index', array('id' => $row->id, 'view' => 1));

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
            $document->flag_court_order  = $request->documentType == 10 ? 1 : 0;
            $document->zone_id  = $request->zone;
            $document->district_id  = $request->district;
            $document->document_type_id  = $request->documentType;
            $document->court_type  = $request->court_type;
            $document->court_type  = $request->court_type;
            $document->case_number  = $request->case_number;
            $document->case_title  = $request->case_title;
            $document->document_date  = $request->document_date;
            $document->property_address  = $request->property_address;
            $document->name  = $request->qqfilename;
            $document->path  = $path;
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
        // scope data
        $requestedData = $request->all();

        // loop to all files
        foreach ($requestedData['documents'] as $documentType => $uploadedDocuments) {
            foreach ($uploadedDocuments as $fileIndex => $uploadedDocument) {
                $path = $uploadedDocument->store('documents');

                try {
                    // store a document in the database
                    $document = new Document();
                    $document->flag_court_order  = $documentType == 10 ? 1 : 0;
                    $document->zone_id  = $request->zone;
                    $document->district_id  = $request->district;
                    $document->document_type_id  = $documentType;
                    $document->court_type  = $request->court_type;
                    $document->court_type  = $request->court_type;
                    $document->case_number  = $request->case_number;
                    $document->case_title  = $request->case_title;
                    $document->document_date  = $request->date_of_order;
                    $document->present_stage  = $request->present_status;
                    $document->property_address  = $request->property_address;
                    $document->name  = $uploadedDocument->getClientOriginalName();
                    $document->path  = $path;
                    $document->save();
                }
                // on error
                catch (Exception $e) {
                    echo $e->getMessage();
                    exit;
                }
            }
        }

        // return to documents
        return (isset($request->date_of_order) && !empty($request->date_of_order) ? redirect('admin/court-orders') : redirect('admin/documents'));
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
