<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\CaseType;
use App\Model\PropertySizeType;
use App\Model\CourtCase;
use Validator;
use App\Traits\DatatablTrait;
use Session;
use DB;
// use App\Helpers\LogActivity;

class PropertySizeTypesController extends Controller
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
    public function index()
    {

        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_status_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.settings.property-size-types.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return response()->json([
            'html' =>  view('admin.settings.property-size-types.create')->render()
        ]);
    }

    public function propertySizeTypeList(Request $request)
    {

        $user = \Auth::guard('admin')->user();
        $isEdit = $user->can('case_status_edit');
        $isDelete = $user->can('case_status_delete');

        // Listing column to show
        $columns = array(
            0 => 'id',
            1 => 'property_size_name',
            2 => 'is_active',
        );


        $totalData = PropertySizeType::count();
        $totalRec = $totalData;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');


        $customcollections = PropertySizeType::when($search, function ($query, $search) {
            return $query->where('property_size_name', 'LIKE', "%{$search}%");
        });

        $totalFiltered = $customcollections->count();

        $customcollections = $customcollections->offset($start)->limit($limit)->orderBy($order, $dir)->get();

        $data = [];

        foreach ($customcollections as $key => $item) {

            // $row['id'] = $item->id;

            if (empty($request->input('search.value'))) {
                $final = $totalRec - $start;
                $row['id'] = $final;
                $totalRec--;
            } else {
                $start++;
                $row['id'] = $start;
            }

            $row['property_size_name'] =  $item->property_size_name;

            if ($isEdit == "1") {

                $row['is_active'] = $this->status($item->is_active, $item->id, route('property.size.types'));
            } else {
                $row['is_active'] = [];
            }



            if ($isEdit == "1" || $isDelete == "1") {
                $row['action'] = $this->action([
                    'edit_modal' => collect([
                        'id' => $item->id,
                        'action' => route('property-size-types.edit', $item->id),
                        'target' => '#addtag'
                    ]),
                    'edit_permission' => $isEdit,
                    'delete' => collect([
                        'id' => $item->id,
                        'action' => route('property-size-types.destroy', $item->id),
                    ]),
                    'delete_permission' => $isDelete,
                ]);
            } else {
                $row['action'] = [];
            }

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


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'property_size'   => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }

        $casetype = new PropertySizeType();
        $casetype->property_size_name  = $request->property_size;
        $casetype->save();

        return response()->json([
            'success' => true,
            'message' => 'Property Size Type added successfully',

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

        $data['PropertySizeType'] = PropertySizeType::findorfail($id);

        return response()->json([
            'html' =>  view('admin.settings.property-size-types.edit', $data)->render()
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
            'property_size'   => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }

        $casetype = PropertySizeType::findorfail($id);
        $casetype->property_size_name  = $request->property_size;
        $casetype->save();


        return response()->json([
            'success' => true,
            'message' => 'Case Status updated successfully',

        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function changeStatus(Request $request)
    {
        // dd($request->all());

        $statuscode = 400;
        $data = PropertySizeType::findOrFail($request->id);
        $data->is_active  = $request->status == 'true' ? 'Yes' : 'No';

        if ($data->save()) {
            $statuscode = 200;
        }
        $status = $request->status == 'Yes' ? 'Yes' : 'No';
        $message = 'Property Size Type changed successfully.';

        return response()->json([
            'success' => true,
            'message' => $message
        ], $statuscode);
    }

    public function destroy($id)
    {


        // $count = 0;
        // $count += PropertySizeType::where('property_size_types', $id)->count();

        // if ($count == 0) {
        //     $row = PropertySizeType::destroy($id);

        //     return response()->json([
        //         'success' => true,
        //         'message' => 'Case Status deleted successfully.'
        //     ], 200);
        // } else {

        //     return response()->json([
        //         'error' => true,
        //         'errormessage' => 'You cant delete Case Status because it is use in other module.'
        //     ], 400);
        // }
    }
}
