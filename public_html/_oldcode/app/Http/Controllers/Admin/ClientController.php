<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Requests\StoreClient;
use App\Http\Controllers\Controller;
use App\Model\AdvocateClient;
use App\Model\CourtCase;
use App\Model\ClientPartiesInvoive;
use App\Traits\DatatablTrait;
use App\Model\Country;
use App\Model\State;
use App\Admin;
use Illuminate\Support\Facades\Hash;
use App\Model\City;
use DB;
use Session;
use Validator;

class ClientController extends Controller
{
    use DatatablTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('client_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.client.client');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('client_add')) {
            abort(403, 'Unauthorized action.');
        }

        $this->data['country'] = Country::all();
        $this->data['state'] = State::all();
        $this->data['city'] = State::all();
        return view('admin.client.client_create', $this->data);
    }

    public function ClientList(Request $request)
    {
        $user = \Auth::guard('admin')->user();
        $isEdit = $user->can('client_edit');
        $isDelete = $user->can('client_delete');

        $columns = array(
            0 => 'id',
            1 => 'first_name',
            2 => 'mobile',
            3 => 'case',
            4 => 'is_active',
            5 => 'action',
        );

        $totalData = AdvocateClient::count(); // datata table count

        $totalRec = $totalData;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');


        $customcollections = AdvocateClient::when($search, function ($query, $search) {
            return $query->where('first_name', 'LIKE', "%{$search}%");
        });

        $totalFiltered = $customcollections->count();
        $customcollections = $customcollections->offset($start)->limit($limit)->orderBy($order, $dir)->get();
        $data = [];
        foreach ($customcollections as $key => $item) {

            $show = route('clients.show', $item->id);
            $case_list = url('admin/case-list/' . $item->id);

            if (empty($request->input('search.value'))) {
                $final = $totalRec - $start;
                $row['id'] = $final;
                $totalRec--;
            } else {
                $start++;
                $row['id'] = $start;
            }

            $row['first_name'] = '<a class="title text-primary" href="' . $show . '">' . $item->full_name . '</a>';
            $row['mobile'] = $item->mobile;
            $row['case'] = "<a class='title text-primary' href='{$case_list}'>" . $this->getClientCasesTotal($item->id) . "</a>";

            if ($isEdit == "1") {
                $row['is_active'] = $this->status($item->is_active, $item->id, route('clients.status'));
            } else {
                $row['is_active'] = [];
            }
            $row['action'] = $this->action([
                'view' => route('clients.show', $item->id),
                'edit' => route('clients.edit', $item->id),
                'edit_permission' => $isEdit,
                'delete' => collect([
                    'id' => $item->id,
                    'action' => route('clients.destroy', $item->id),
                ]),
                'delete_permission' => $isDelete,

            ]);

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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreClient $request)
    {

        // preparing list of params
        // $CreateUserParams = (object) array(
        //     'id' => -1,
        //     'email' => $request->email,
        //     'password' => $request->password,
        //     'first_name' => $request->f_name,
        //     'middle_name' => $request->m_name,
        //     'last_name' => $request->l_name,
        //     'mobile' => $request->mobile,
        //     'address' => $request->address,
        //     'country' => $request->country,
        //     'state' => $request->state,
        //     'city_id' => $request->city_id,
        // );

        // email cehck
        // $userCreateResponse = $this->_create_user($CreateUserParams, true);

        // on error
        // if (!$userCreateResponse->success) {
        //     // preparing errors
        //     $validator = Validator::make($request->all(), []);
        //     $validator->errors()->add('email', $userCreateResponse->errorMsg);

        //     // go back to add / edit screen
        //     return back()->with('errors', $validator->errors());
        // }

        $AdvocateClient = new AdvocateClient;
        $AdvocateClient->first_name = $request->f_name;
        $AdvocateClient->middle_name = $request->m_name;
        $AdvocateClient->last_name = $request->l_name;
        $AdvocateClient->gender = $request->gender;
        $AdvocateClient->email = $request->email;
        $AdvocateClient->mobile = $request->mobile;
        $AdvocateClient->alternate_no = $request->alternate_no;
        $AdvocateClient->address = $request->address;
        $AdvocateClient->country_id = $request->country;
        $AdvocateClient->state_id = $request->state;
        $AdvocateClient->city_id = $request->city_id;
        $AdvocateClient->client_type = $request->type;
        $AdvocateClient->reference_name = $request->reference_name;
        $AdvocateClient->reference_mobile = $request->reference_mobile;
        $AdvocateClient->save();
        $clientId = $AdvocateClient->id;

        // creating user details
        // $CreateUserParams->id = $clientId;

        // email cehck
        // $userCreateResponse = $this->_create_user($CreateUserParams);

        // on error
        // if (!$userCreateResponse->success) {
        //     // preparing errors
        //     $validator = Validator::make($request->all(), []);
        //     $validator->errors()->add('email', $userCreateResponse->errorMsg);

        //     // go back to add / edit screen
        //     return back()->with('errors', $validator->errors());
        // }

        if ($request->type == "single") {
            if (isset($request['group-a']) && count($request['group-a']) > 0) {
                foreach ($request['group-a'] as $key => $value) {
                    if (!empty($value['firstname'])) {
                        $ClientPartiesInvoive = new ClientPartiesInvoive();
                        $ClientPartiesInvoive->client_id = $clientId;
                        $ClientPartiesInvoive->party_firstname = $value['firstname'];
                        $ClientPartiesInvoive->party_middlename = $value['middlename'];
                        $ClientPartiesInvoive->party_lastname = $value['lastname'];
                        $ClientPartiesInvoive->party_mobile = $value['mobile_client'];
                        $ClientPartiesInvoive->party_address = $value['address_client'];
                        $ClientPartiesInvoive->party_advocate = $value['advocate_name'];
                        $ClientPartiesInvoive->save();
                    }
                }
            }
        } else if ($request->type == "multiple") {
            if (isset($request['group-b']) && count($request['group-b']) > 0) {
                foreach ($request['group-b'] as $key => $value) {
                    if (!empty($value['firstname']) && !empty($value['middlename']) && !empty($value['lastname']) && !empty($value['mobile_client']) && !empty($value['address_client']) && !empty($value['advocate_name'])) {
                        $ClientPartiesInvoive = new ClientPartiesInvoive();
                        $ClientPartiesInvoive->client_id = $clientId;
                        $ClientPartiesInvoive->party_firstname = $value['firstname'];
                        $ClientPartiesInvoive->party_middlename = $value['middlename'];
                        $ClientPartiesInvoive->party_lastname = $value['lastname'];
                        $ClientPartiesInvoive->party_mobile = $value['mobile_client'];
                        $ClientPartiesInvoive->party_address = $value['address_client'];
                        $ClientPartiesInvoive->party_advocate = $value['advocate_name'];
                        $ClientPartiesInvoive->save();
                    }
                }
            }
        }
        return redirect()->route('clients.index')->with('success', "Client added successfully.");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
        $data['single'] = array();
        $data['multiple'] = array();
        $data['client'] = AdvocateClient::find($id);
        $data['single'] = ClientPartiesInvoive::where('client_id', $id)->get();
        $clientName = AdvocateClient::findorfail($id);
        $data['name'] = $clientName->first_name . ' ' . $clientName->middle_name . ' ' . $clientName->last_name;
        return view('admin.client.view.client_detail', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('client_edit')) {
            abort(403, 'Unauthorized action.');
        }

        $data['client'] = AdvocateClient::with('country', 'state', 'city')->find($id);
        $data['user'] = AdvocateClient::with('country', 'state', 'city')->find($id);
        $data['country'] = DB::table('countries')->where('id', 101)->first();
        $data['states'] = DB::table('states')->where('country_id', $data['client']->country_id)->get();
        $data['citys'] = DB::table('cities')->where('state_id', $data['client']->state_id)->get();

        $data['client_parties_invoive'] = ClientPartiesInvoive::where('client_id', $id)->get();
        return view('admin.client.client_edit', $data);
    }

    public function _create_user($Params, $checkOnlyEmail = false)
    {
        // scope variables
        $role = 'Plaintiff / Defendant';
        $isUserType = "STAFF";
        $isActivated = "1";
        $userEntityType = 1;
        $userEntityID = isset($Params->id) ? $Params->id : 0;
        $email = $Params->email;
        $password = $Params->password;

        // email id check
        $emailCheck = DB::table('admins AS a')
            ->select(array('id', 'user_entity_id'))
            ->where('a.email', '=', $email)
            ->first();

        // email check
        if ($emailCheck && $emailCheck->user_entity_id != $userEntityID) {
            return (object) array('success' => false, 'errorMsg' => 'E-mail address is already exists');
        }


        // getting role details
        $roleResult = DB::table('roles AS r')->where('r.slug', '=', $role)->first();
        $userResult = DB::table('admins AS a')
            ->select(array('id', 'password'))
            ->where('a.user_entity_type', '=', $userEntityType)
            ->where('a.user_entity_id', '=', $userEntityID)
            ->first();

        // if user record found
        $client = $userResult ? Admin::find($userResult->id) : new Admin;

        // password is required to create a user
        $userPassword = Hash::make($password);
        if (!$userResult && empty($password)) {
            return (object) array('success' => false, 'errorMsg' => 'Please enter your password');
        }
        // password is required to create a user
        else if ($userResult && empty($password)) {
            $userPassword = $userResult->password;
        }

        // only email check
        if ($checkOnlyEmail) {
            return (object) array('success' => true);
        }

        // preparing details
        $client->is_user_type     = $isUserType;
        $client->is_activated     = $isActivated;
        $client->user_entity_type = $userEntityType;
        $client->user_entity_id   = $userEntityID;
        $client->password         = $userPassword;
        $client->first_name       = $Params->first_name;
        $client->name             = '';
        $client->last_name        = $Params->last_name;
        $client->email            = $email;
        $client->mobile           = $Params->mobile;
        $client->zipcode          = '';
        $client->address          = $Params->address;
        $client->country_id       = $Params->country;
        $client->state_id         = $Params->state;
        $client->city_id          = $Params->city_id;

        // assign the role
        if ($client->save()) {
            // detach old roles
            $client->roles()->detach();

            // sync roles
            $client->roles()->sync($roleResult->id);
        }

        return (object) array('success' => true);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(StoreClient $request, $id)
    {
        // preparing list of params
        // $CreateUserParams = (object) array(
        //     'id' => $id,
        //     'email' => $request->email,
        //     'password' => $request->password,
        //     'first_name' => $request->f_name,
        //     'middle_name' => $request->m_name,
        //     'last_name' => $request->l_name,
        //     'mobile' => $request->mobile,
        //     'address' => $request->address,
        //     'country' => $request->country,
        //     'state' => $request->state,
        //     'city_id' => $request->city_id,
        // );

        // creating user details
        // $userCreateResponse = $this->_create_user($CreateUserParams);

        // on error
        // if (!$userCreateResponse->success) {
        //     // preparing errors
        //     $validator = Validator::make($request->all(), []);
        //     $validator->errors()->add('email', $userCreateResponse->errorMsg);

        //     // go back to add / edit screen
        //     return back()->with('errors', $validator->errors());
        // }

        DB::table('client_parties_invoives')->where('client_id', $id)->delete();
        $AdvocateClient = AdvocateClient::find($id);
        $AdvocateClient->first_name = $request->f_name;
        $AdvocateClient->middle_name = $request->m_name;
        $AdvocateClient->last_name = $request->l_name;
        $AdvocateClient->gender = $request->gender;
        $AdvocateClient->email = $request->email;
        $AdvocateClient->mobile = $request->mobile;
        $AdvocateClient->alternate_no = $request->alternate_no;
        $AdvocateClient->address = $request->address;
        $AdvocateClient->country_id = $request->country;
        $AdvocateClient->state_id = $request->state;
        $AdvocateClient->city_id = $request->city_id;
        $AdvocateClient->client_type = $request->type;
        $AdvocateClient->reference_name = $request->reference_name;
        $AdvocateClient->reference_mobile = $request->reference_mobile;
        $AdvocateClient->save();

        $clientId = $id;
        if ($request->change_court_chk == "Yes") {
            if ($request->type == "single") {
                if (isset($request['group-a']) && count($request['group-a']) > 0) {
                    foreach ($request['group-a'] as $key => $value) {
                        $ClientPartiesInvoive = new ClientPartiesInvoive();
                        $ClientPartiesInvoive->client_id = $clientId;
                        $ClientPartiesInvoive->party_firstname = $value['firstname'];
                        $ClientPartiesInvoive->party_middlename = $value['middlename'];
                        $ClientPartiesInvoive->party_lastname = $value['lastname'];
                        $ClientPartiesInvoive->party_mobile = $value['mobile_client'];
                        $ClientPartiesInvoive->party_address = $value['address_client'];
                        $ClientPartiesInvoive->party_advocate = $value['advocate_name'];
                        $ClientPartiesInvoive->save();
                    }
                }
            } else if ($request->type == "multiple") {

                if (isset($request['group-b']) && count($request['group-b']) > 0) {
                    foreach ($request['group-b'] as $key => $value) {
                        $ClientPartiesInvoive = new ClientPartiesInvoive();
                        $ClientPartiesInvoive->client_id = $clientId;
                        $ClientPartiesInvoive->party_firstname = $value['firstname'];
                        $ClientPartiesInvoive->party_middlename = $value['middlename'];
                        $ClientPartiesInvoive->party_lastname = $value['lastname'];
                        $ClientPartiesInvoive->party_mobile = $value['mobile_client'];
                        $ClientPartiesInvoive->party_address = $value['address_client'];
                        $ClientPartiesInvoive->party_advocate = $value['advocate_name'];
                        $ClientPartiesInvoive->save();
                    }
                }
            }
        }
        return redirect()->route('clients.index')->with('success', "Client Update successfully.");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $appointments = DB::table('appointments')->where('client_id', $id)->count();
        $cases = DB::table('court_cases')->where('advo_client_id', $id)->count();
        if ($appointments > 0 || $cases > 0) {
            Session::flash('error', "Client was used in other module so you can't delete.");
        }
        $AdvocateClient = AdvocateClient::find($id);
        $AdvocateClient->delete();

        ClientPartiesInvoive::where('client_id', $id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Client deleted successfully.'
        ], 200);
    }

    public function changeStatus(Request $request)
    {
        $statuscode = 400;
        $client = AdvocateClient::findOrFail($request->id);
        $client->is_active = $request->status == 'true' ? 'Yes' : 'No';

        if ($client->save()) {
            $statuscode = 200;
        }
        $status = $request->status == 'true' ? 'active' : 'deactivate';
        $message = 'Client status ' . $status . ' successfully.';

        return response()->json([
            'success' => true,
            'message' => $message
        ], $statuscode);
    }

    public function check_client_email_exits(Request $request)
    {
        if ($request->id == "") {
            $count = AdvocateClient::where('email', $request->email)->count();
            if ($count == 0) {
                return 'true';
            } else {
                return 'false';
            }
        } else {
            $count = AdvocateClient::where('email', '=', $request->email)
                ->where('id', '<>', $request->id)
                ->count();
            if ($count == 0) {
                return 'true';
            } else {
                return 'false';
            }
        }
    }

    public function caseDetail($id)
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list')) {
            abort(403, 'Unauthorized action.');
        }
        $totalCourtCase = CourtCase::where('advo_client_id', $id)->count();
        $clientName = AdvocateClient::findorfail($id);
        $name = $clientName->first_name . ' ' . $clientName->middle_name . ' ' . $clientName->last_name;
        $client = AdvocateClient::find($id);


        return view('admin.client.view.cases_view', ['advo_client_id' => $id, 'name' => $name, 'totalCourtCase' => $totalCourtCase, 'client' => $client]);
    }


    public function accountDetail($id)
    {
        //        dd(1);
        $user = \Auth::guard('admin')->user();
        if (!$user->can('invoice_list')) {
            abort(403, 'Unauthorized action.');
        }
        $clientName = AdvocateClient::findorfail($id);
        $name = $clientName->first_name . ' ' . $clientName->middle_name . ' ' . $clientName->last_name;
        $client = AdvocateClient::find($id);
        return view('admin.client.view.client_account', ['advo_client_id' => $id, 'name' => $name, 'client' => $client]);
    }


    public function DocumentDetail($id)
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('invoice_list')) {
            abort(403, 'Unauthorized action.');
        }
        $clientName = AdvocateClient::findorfail($id);
        $name = $clientName->first_name . ' ' . $clientName->middle_name . ' ' . $clientName->last_name;
        $client = AdvocateClient::find($id);
        return view('admin.client.view.client_document', ['advo_client_id' => $id, 'name' => $name, 'client' => $client]);
    }
}
