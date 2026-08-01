<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\CaseType;
use App\Model\CaseStatus;
use App\Model\CourtType;
use App\Model\Judge;
use App\Model\CourtCase;
use App\Model\Court;
use App\Model\CaseLog;
use App\Model\CaseTransfer;
use App\Model\AdvocateClient;
use App\Model\CaseMember;
use App\Model\CasePartiesInvolves;
use App\Model\ClientPartiesInvoive;
use App\Model\GeneralSettings;
use App\Admin;
use Validator;
use DB;
use Auth;
// use pdf;
use PDF;
use App\Traits\DatatablTrait;
use App\Helpers\LogActivity;
use App\Model\Document;
use App\Model\PropertyType;
use App\Model\PropertySizeType;
use App\Model\Vendor;

class CaseRunningController extends Controller
{
    use DatatablTrait;

    public function __construct()
    {
    }

    public function select2Case(Request $request)
    {
        $search = $request->get('search');
        $data = DB::table('court_cases AS case')
            ->leftJoin('advocate_clients AS ac', 'ac.id', '=', 'case.advo_client_id')
            ->leftJoin('case_types AS ct', 'ct.id', '=', 'case.case_types')
            ->leftJoin('case_types AS cst', 'cst.id', '=', 'case.case_sub_type')
            ->leftJoin('case_statuses AS s', 's.id', '=', 'case.case_status')
            ->leftJoin('court_types AS t', 't.id', '=', 'case.court_type')
            ->leftJoin('courts AS c', 'c.id', '=', 'case.court')
            ->leftJoin('judges AS j', 'j.id', '=', 'case.judge_type')
            ->select(
                'case.id AS id',
                'case.registration_number AS case_number',
                'case.act',
                'case.priority',
                'case.court_no',
                's.case_status_name',
                'ac.first_name',
                'ac.middle_name',
                'ac.last_name',
                'case.updated_by',
                'ac.id AS advo_client_id',
                'case.is_nb',
                'case.is_active'
            )
            // ->where('case.is_active','Yes')
            ->where('ac.first_name', 'like', '%' . $search . '%')
            ->orWhere('ac.middle_name', 'like', '%' . $search . '%')
            ->orWhere('ac.last_name', 'like', '%' . $search . '%')
            // ->orWhere('ac.registration_number', 'like', '%' . $search . '%')
            ->get();

        return response()->json(['items' => $data->toArray(), 'pagination' => false]);
    }


    public function index()
    {

        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        // getting list of case types
        return view('admin.case.running', [
            'screen_type' => 'pending',
            'court_types' => CourtType::get(),
            'districts' => DB::table('districts AS d')->get(),
            'case_types' => DB::table('case_types')->select('id', 'case_type_name')->where('is_active', 'Yes')->orderBy('case_type_name', 'ASC')->get(),
            'case_statuses' => DB::table('case_statuses')->select('id', 'case_status_name')->where('is_active', 'Yes')->orderBy('case_status_name', 'ASC')->get()
        ]);
    }

    public function caseDetails(Request $request)
    {
        // getting case details
        $caseDetails = DB::table('court_cases')->where('case_number', $request->case_number)->first();

        // preparing response
        $response = [
            'success' => isset($caseDetails->id),
            'data' => $caseDetails,
            'errorMsg' => 'Case details not found'
        ];

        // send the response
        echo json_encode($response);
    }


    public function decided()
    {

        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.case.running', [
            'screen_type' => 'decided',
            'court_types' => CourtType::get(),
            'districts' => DB::table('districts AS d')->get(),
            'case_types' => DB::table('case_types')->select('id', 'case_type_name')->where('is_active', 'Yes')->orderBy('case_type_name', 'ASC')->get(),
            'case_statuses' => DB::table('case_statuses')->select('id', 'case_status_name')->where('is_active', 'Yes')->orderBy('case_status_name', 'ASC')->get(),
            'decidedCases' => true,
        ]);
    }

    public function stayorder()
    {

        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.case.running', [
            'screen_type' => 'stayorder',
            'court_types' => CourtType::get(),
            'districts' => DB::table('districts AS d')->get(),
            'case_types' => DB::table('case_types')->select('id', 'case_type_name')->where('is_active', 'Yes')->orderBy('case_type_name', 'ASC')->get(),
            'case_statuses' => DB::table('case_statuses')->select('id', 'case_status_name')->where('is_active', 'Yes')->orderBy('case_status_name', 'ASC')->get(),
            'stayorderCases' => true,
        ]);
    }

    public function caseImportant()
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.case.important_cases');
    }

    public function caseNB()
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.case.nb-cases');
    }

    public function caseArchived()
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.case.archived');
    }

    public function caseOneYear()
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.case.1year_cases');
    }

    public function caseThreeYear()
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.case.3year_cases');
    }

    public function caseFiveYear()
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.case.5year_cases');
    }

    public function caseTenYear()
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.case.10year_cases');
    }

    public function caseListByClientId($id)
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list')) {
            abort(403, 'Unauthorized action.');
        }

        $totalCourtCase = CourtCase::where('advo_client_id', $id)->count();
        $clientName = AdvocateClient::findorfail($id);
        $name = $clientName->first_name . ' ' . $clientName->middle_name . ' ' . $clientName->last_name;
        return view('admin.case.client_case_list', ['advo_client_id' => $id, 'name' => $name, 'totalCourtCase' => $totalCourtCase]);
    }

    public function client_case_list(Request $request)
    {


        $user = \Auth::guard('admin')->user();
        $isEdit = $user->can('case_edit');
        $isDelete = $user->can('case_delete');
        /*
          |----------------
          | Listing colomns
          |----------------
         */

        $columns = array(
            0 => 'case_id',
            1 => 'first_name',
            5 => 'last_login_at',
            6 => 'is_active'
        );

        $advocate_id = 1;
        $cond = array('case.advo_client_id' => $request->advocate_client_id);
        $totalData = DB::table('court_cases AS case')
            ->leftJoin('advocate_clients AS ac', 'ac.id', '=', 'case.advo_client_id')
            ->leftJoin('case_types AS ct', 'ct.id', '=', 'case.case_types')
            ->leftJoin('case_types AS cst', 'cst.id', '=', 'case.case_sub_type')
            ->leftJoin('case_statuses AS s', 's.id', '=', 'case.case_status')
            ->leftJoin('court_types AS t', 't.id', '=', 'case.court_type')
            ->leftJoin('courts AS c', 'c.id', '=', 'case.court')
            ->leftJoin('judges AS j', 'j.id', '=', 'case.judge_type')
            ->select(
                'case.id AS case_id',
                'case.next_date',
                'case.client_position',
                'case.party_name',
                'case.party_lawyer',
                'case.registration_number AS case_number',
                'case.act',
                'case.priority',
                'case.court_no',
                'case.judge_name',
                'ct.case_type_name AS caseType',
                'cst.case_type_name AS caseSubType',
                's.case_status_name',
                't.court_type_name',
                'c.court_name',
                'j.judge_name',
                'ac.first_name',
                'ac.middle_name',
                'ac.last_name',
                'case.updated_by',
                'ac.id AS advo_client_id'
            )
            ->where($cond)
            ->count();

        $totalFiltered = $totalData;
        $totalRec = $totalData;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if (empty($request->input('search.value'))) {
            $cases = DB::table('court_cases AS case')
                ->leftJoin('advocate_clients AS ac', 'ac.id', '=', 'case.advo_client_id')
                ->leftJoin('case_types AS ct', 'ct.id', '=', 'case.case_types')
                ->leftJoin('case_types AS cst', 'cst.id', '=', 'case.case_sub_type')
                ->leftJoin('case_statuses AS s', 's.id', '=', 'case.case_status')
                ->leftJoin('court_types AS t', 't.id', '=', 'case.court_type')
                ->leftJoin('courts AS c', 'c.id', '=', 'case.court')
                ->leftJoin('judges AS j', 'j.id', '=', 'case.judge_type')
                ->select(
                    'case.id AS case_id',
                    'case.next_date',
                    'case.client_position',
                    'case.party_name',
                    'case.party_lawyer',
                    'case.registration_number AS case_number',
                    'case.act',
                    'case.priority',
                    'case.court_no',
                    'case.judge_name',
                    'ct.case_type_name AS caseType',
                    'cst.case_type_name AS caseSubType',
                    's.case_status_name',
                    't.court_type_name',
                    'c.court_name',
                    'j.judge_name',
                    'ac.first_name',
                    'ac.middle_name',
                    'ac.last_name',
                    'case.updated_by',
                    'ac.id AS advo_client_id'
                )
                ->where($cond)
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            /*
              |--------------------------------------------
              | For table search filterfrom frontend site.
              |--------------------------------------------
             */
            $search = $request->input('search.value');


            $cases = DB::table('court_cases AS case')
                ->leftJoin('advocate_clients AS ac', 'ac.id', '=', 'case.advo_client_id')
                ->leftJoin('case_types AS ct', 'ct.id', '=', 'case.case_types')
                ->leftJoin('case_types AS cst', 'cst.id', '=', 'case.case_sub_type')
                ->leftJoin('case_statuses AS s', 's.id', '=', 'case.case_status')
                ->leftJoin('court_types AS t', 't.id', '=', 'case.court_type')
                ->leftJoin('courts AS c', 'c.id', '=', 'case.court')
                ->leftJoin('judges AS j', 'j.id', '=', 'case.judge_type')
                ->select(
                    'case.id AS case_id',
                    'case.next_date',
                    'case.client_position',
                    'case.party_name',
                    'case.party_lawyer',
                    'case.registration_number AS case_number',
                    'case.act',
                    'case.priority',
                    'case.court_no',
                    'case.judge_name',
                    'ct.case_type_name AS caseType',
                    'cst.case_type_name AS caseSubType',
                    's.case_status_name',
                    't.court_type_name',
                    'c.court_name',
                    'j.judge_name',
                    'ac.first_name',
                    'ac.middle_name',
                    'ac.last_name',
                    'case.updated_by',
                    'ac.id AS advo_client_id'
                )
                // ->where('case.advocate_id',$advocate_id)
                ->where($cond)
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = DB::table('court_cases AS case')
                ->leftJoin('advocate_clients AS ac', 'ac.id', '=', 'case.advo_client_id')
                ->leftJoin('case_types AS ct', 'ct.id', '=', 'case.case_types')
                ->leftJoin('case_types AS cst', 'cst.id', '=', 'case.case_sub_type')
                ->leftJoin('case_statuses AS s', 's.id', '=', 'case.case_status')
                ->leftJoin('court_types AS t', 't.id', '=', 'case.court_type')
                ->leftJoin('courts AS c', 'c.id', '=', 'case.court')
                ->leftJoin('judges AS j', 'j.id', '=', 'case.judge_type')
                ->select(
                    'case.id AS case_id',
                    'case.id',
                    'case.next_date',
                    'case.party_name',
                    'case.party_lawyer',
                    'case.registration_number AS case_number',
                    'case.act',
                    'case.priority',
                    'case.court_no',
                    'case.judge_name',
                    'ct.case_type_name AS caseType',
                    'cst.case_type_name AS caseSubType',
                    's.case_status_name',
                    't.court_type_name',
                    'c.court_name',
                    'j.judge_name',
                    'ac.first_name',
                    'ac.middle_name',
                    'ac.last_name',
                    'case.updated_by',
                    'ac.id AS advo_client_id'
                )
                ->where($cond)
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->count();
        }
        /*
          |----------------------------------------------------------------------------------------------------------------------------------
          | Creating json array with all records based on input from front end site like all,searcheded,pagination record (i.e 10,20,50,100).
          |----------------------------------------------------------------------------------------------------------------------------------
         */
        $data = array();
        if (!empty($cases)) {
            foreach ($cases as $key => $case) {
                /**
                 * For HTMl action option like edit and delete
                 */

                $show = route('case-running.show', $case->case_id);


                $case_list = url('admin/case-list/' . $case->advo_client_id);
                /**
                 * -/End
                 */
                if ($case->client_position == 'Petitioner') {
                    $first = $case->first_name . '&nbsp;' . $case->middle_name . '&nbsp;' . $case->last_name;
                    $second = $case->party_name;
                } else {
                    $first = $case->party_name;
                    $second = $case->first_name . '&nbsp;' . $case->middle_name . '&nbsp;' . $case->last_name;
                }
                $class = ($case->priority == 'High') ? 'fa fa-star' : (($case->priority == 'Medium') ? 'fa fa-star-half-o' : 'fa fa-star-o');

                if (empty($request->input('search.value'))) {
                    $final = $totalRec - $start;
                    $nestedData['id'] = $final;
                    $totalRec--;
                } else {
                    $start++;
                    $nestedData['id'] = $start;
                }

                if ($isEdit == "1") {
                    $nestedData['name'] = '<div style="font-size:15px;" class="clinthead text-primary">
                       <a  class="text-primary" href="javascript:void(0);" onclick="change_case_important(' . $case->case_id . ')"><i class="text-primary ' . $class . '" aria-hidden="true"></i></a>'
                        . '&nbsp;<a  class="text-primary" href="' . $show . '">' . $case->case_number . '</a></div>
                                        <p class="clinttittle">Case: <b>' . $case->caseType . '</b></p>';
                } else {
                    $nestedData['name'] = '<div style="font-size:15px;"  class="clinthead text-primary"><a class="text-primary" href="javascript:void(0);" ><i class="text-primary ' . $class . '" aria-hidden="true"></i></a>'
                        . '&nbsp;<a  class="text-primary" href="' . $show . '">' . $case->case_number . '</a></div>
                                        <p class="clinttittle">Case: <b>' . $case->caseType . '</b></p>';
                }


                $nestedData['court'] = '<p class="currenttittle">Court :<b> ' . $case->court_name . '</b></p>
                                        <p class="currenttittle">No:<b> ' . $case->court_no . '</b></p>
                                        <p class="currenttittle">Magistrate :<b> ' . $case->judge_name . '</b></p>';

                $nestedData['case'] = '<p class="currenttittle">' . $first . ' <br/><b>VS</b> <br/> ' . $second . '<p>';

                $nestedData['next_date'] = '<p class="currenttittle">' . date(LogActivity::commonDateFromatType(), strtotime(LogActivity::commonDateFromat($case->next_date))) . '<p><small class="currenttittle">' . $this->getLoginUserNameById($case->updated_by) . '</small>';
                $nestedData['status'] = $case->case_status_name;


                if ($isEdit == "1" || $isDelete == "1") {
                    $nestedData['options'] = $this->action([
                        'view' => route('case-running.show', $case->case_id),
                        'edit' => route('case-running.edit', $case->case_id),
                        'next_date_case' => collect([
                            'id' => $case->case_id,
                            'action' => url('admin/addNextDate/' . $case->case_id),
                            'target' => '#addtag'
                        ]),
                        'case_transfer' => collect([
                            'id' => $case->case_id,
                            'action' => url('admin/addNextDate/' . $case->case_id),
                            'target' => '#addtag'
                        ]),
                        'edit_permission' => $isEdit,
                        'delete_permission' => $isDelete,


                    ]);
                } else {
                    $nestedData['options'] = $this->action([
                        'view' => route('case-running.show', $case->case_id),
                        'edit_permission' => $isEdit,
                        'delete_permission' => $isDelete,


                    ]);
                }

                $data[] = $nestedData;
            }
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        );

        echo json_encode($json_data);
    }

    public function getLoginUserNameById($id)
    {

        if ($id != '') {
            $name = DB::table('admins')->where('id', $id)->first();
            if (!empty($name)) {
                $fullname = $name->first_name . ' ' . $name->last_name;
                return $fullname;
            } else {
                return 'N/A';
            }
        } else {
            return 'N/A';
        }
    }

    public function allCaseList(Request $request)
    {
        $user = \Auth::guard('admin')->user();
        $isEdit = $user->user_type == "Admin" ? true : $user->can('case_edit');
        $isDelete = $user->user_type == "Admin" ? true :  $user->can('case_delete');


        $checkTask = LogActivity::CheckuserType();

        // Listing column to show
        $columns = array(
            0 => 'case_id',
            1 => 'first_name',
            2 => 'last_login_at',
            3 => 'is_active'
        );


        $archived_case = '';
        if ($request->case_listing == 'running') {
            $cond = array('case.is_active' => 'Yes', 'case.is_nb' => 'No');
        } elseif ($request->case_listing == 'NB') {
            $cond = array('case.is_nb' => 'Yes', 'case.is_active' => 'Yes');
        } elseif ($request->case_listing == 'important') {
            $cond = array('case.is_active' => 'Yes', 'case.is_nb' => 'No', 'priority' => 'High');
        } else {
            $cond = array('case.is_active' => 'No');
            $archived_case .= 'Yes';
        }

        $condDecidedPending = true; //$request->decided > 0 ? array('case.case_status' => '12') : 'case.case_status != 12';//array('case.case_status', '12', '!=');

        $totalData = DB::table('court_cases AS case')
            ->leftJoin('advocate_clients AS ac', 'ac.id', '=', 'case.advo_client_id')
            ->leftJoin('case_types AS ct', 'ct.id', '=', 'case.case_types')
            ->leftJoin('case_types AS cst', 'cst.id', '=', 'case.case_sub_type')
            ->leftJoin('case_statuses AS s', 's.id', '=', 'case.case_status')
            ->leftJoin('court_types AS t', 't.id', '=', 'case.court_type')
            ->leftJoin('courts AS c', 'c.id', '=', 'case.court')
            ->leftJoin('judges AS j', 'j.id', '=', 'case.judge_type')
            ->select(
                'case.id AS case_id',
                'case.next_date',
                'case.client_position',
                'case.party_name',
                'case.party_lawyer',
                'case.registration_number AS case_number',
                'case.act',
                'case.priority',
                'case.court_no',
                'case.judge_name',
                'ct.case_type_name AS caseType',
                'cst.case_type_name AS caseSubType',
                's.case_status_name',
                't.court_type_name',
                'c.court_name',
                'j.judge_name',
                'ac.first_name',
                'ac.middle_name',
                'ac.last_name',
                'case.updated_by',
                'ac.id AS advo_client_id',
                'case.is_active'
            )
            ->where($cond)
            ->when($condDecidedPending, function ($query) use ($request) {
                // for decided cases
                if ($request->decided > 0) {
                    $query->where('case.case_status', 12);
                }
                // for stayorder
                else if ($request->stayorder > 0) {
                    $query->where('case.case_status', 13);
                }
                // for all others
                else {
                    $query->where('case.case_status', '!=', 12);
                }

                // return the query
                return $query;
            })
            ->when($checkTask['type'] == "User", function ($query) use ($checkTask) {
                // for PD cases
                if ($checkTask['user_entity_type'] == 1) {
                    $query->where('case.advo_client_id', $checkTask['user_entity_id']);
                }
                // default option
                else {
                    $query->leftJoin('case_members AS cm', 'cm.case_id', '=', 'case.id');
                    $query->where('cm.employee_id', $checkTask['id']);
                }

                // return the query
                return $query;
            })
            ->count();

        $totalRec = $totalData;


        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');
        if (!empty($request->keyword)) {
            $search = $request->keyword;
        }

        $customcollections = DB::table('court_cases AS case')
            ->leftJoin('advocate_clients AS ac', 'ac.id', '=', 'case.advo_client_id')
            ->leftJoin('case_types AS ct', 'ct.id', '=', 'case.case_types')
            ->leftJoin('case_types AS cst', 'cst.id', '=', 'case.case_sub_type')
            ->leftJoin('case_statuses AS s', 's.id', '=', 'case.case_status')
            ->leftJoin('court_types AS t', 't.id', '=', 'case.court_type')
            ->leftJoin('courts AS c', 'c.id', '=', 'case.court')
            ->leftJoin('judges AS j', 'j.id', '=', 'case.judge_type')
            ->leftJoin('districts as zone', 'zone.id', '=', 'case.court_zone')
            ->leftJoin('districts as district', 'district.id', '=', 'case.court_district')
            ->select(
                'case.id AS case_id',
                'case.next_date',
                'case.registration_date',
                DB::raw("DATEDIFF(NOW(), case.filing_date) AS case_age"),
                'case.client_position',
                'case.party_name',
                'case.party_lawyer',
                'case.case_number AS case_number',
                'case.act',
                'case.priority',
                'case.court_no',
                'case.judge_name',
                'case.case_nature',
                'case.property_nature',
                'case.value_of_property',
                'case.demand_number',
                'case.filing_date',
                'case.property_full_address',
                'case.case_title',
                'ct.case_type_name AS caseType',
                'cst.case_type_name AS caseSubType',
                's.case_status_name',
                't.court_type_name',
                'c.court_name',
                'j.judge_name',
                'ac.first_name',
                'ac.middle_name',
                'ac.last_name',
                'case.updated_by',
                'ac.id AS advo_client_id',
                'case.is_nb',
                'case.is_active',
                'zone.name as court_zone_name',
                'district.name as court_district_name'
            )
            ->where($cond)
            ->when($condDecidedPending, function ($query) use ($request) {
                // for decided cases
                if ($request->decided > 0) {
                    $query->where('case.case_status', 12);
                }
                // for stayorder
                else if ($request->stayorder > 0) {
                    $query->where('case.case_status', 13);
                }
                // for all others
                else {
                    $query->where('case.case_status', '!=', 12);
                }

                // return the query
                return $query;
            })
            ->when($search, function ($query, $search) {
                return $query->where('case.advo_client_id', 'LIKE', "%{$search}%")
                    ->orWhere('case.party_name', 'LIKE', "%{$search}%")
                    ->orWhere('case.case_number', 'LIKE', "%{$search}%")
                    ->orWhere('case.case_year', 'LIKE', "%{$search}%")
                    ->orWhere('case.act', 'LIKE', "%{$search}%")
                    ->orWhere('case.filing_date', 'LIKE', "%{$search}%")
                    ->orWhere('case.property_nature', 'LIKE', "%{$search}%")
                    ->orWhere('case.value_of_property', 'LIKE', "%{$search}%")
                    ->orWhere('case.demand_number', 'LIKE', "%{$search}%")
                    ->orWhere('case.property_full_address', 'LIKE', "%{$search}%")
                    ->orWhere('case.property_number', 'LIKE', "%{$search}%")
                    ->orWhere('case.property_size', 'LIKE', "%{$search}%")
                    ->orWhere('case.property_size_type', 'LIKE', "%{$search}%")
                    ->orWhere('case.khasra_number', 'LIKE', "%{$search}%")
                    ->orWhere('case.khatuni_number', 'LIKE', "%{$search}%")
                    ->orWhere('case.property_type', 'LIKE', "%{$search}%")
                    ->orWhere('case.taluka', 'LIKE', "%{$search}%")
                    ->orWhere('case.block_sector', 'LIKE', "%{$search}%")
                    ->orWhere('case.village', 'LIKE', "%{$search}%")
                    ->orWhere('case.city', 'LIKE', "%{$search}%")
                    ->orWhere('case.province', 'LIKE', "%{$search}%")
                    ->orWhere('case.case_title', 'LIKE', "%{$search}%")
                    ->orWhere('case.case_nature', 'LIKE', "%{$search}%")
                    ->orWhere('zone.name', 'LIKE', "%{$search}%")
                    ->orWhere('district.name', 'LIKE', "%{$search}%");
            });

        // search by zone
        if (!empty($request->zone)) {
            $customcollections->where('case.court_zone', $request->zone);
        }

        // search by zone
        if (!empty($request->district)) {
            $customcollections->where('case.court_district', $request->district);
        }

        // search by zone
        if (!empty($request->court_type)) {
            $customcollections->where('case.court_type', $request->court_type);
        }

        // search by zone
        if (!empty($request->section)) {
            $customcollections->where('case.case_types', $request->section);
        }

        // search by zone
        if (!empty($request->case_number)) {
            $customcollections->where('case.case_number', $request->case_number);
        }

        // search by zone
        if (!empty($request->property_nature)) {
            $customcollections->where('case.property_nature', $request->property_nature);
        }

        // search by zone
        if (!empty($request->case_nature)) {
            $customcollections->where('case.case_nature', $request->case_nature);
        }

        // search by zone
        if (!empty($request->document_date)) {
            $customcollections->where('case.filing_date', $request->document_date);
        }

        // search by zone
        if (!empty($request->case_title)) {
            $customcollections->where('case.case_title', $request->case_title);
        }

        // search by zone
        if (!empty($request->case_status)) {
            $customcollections->where('case.case_status', $request->case_status);
        }

        $totalFiltered = $customcollections->count();
        $customcollections = $customcollections->offset($start)->limit($limit)->orderBy($order, $dir)->get();

        $data = [];

        foreach ($customcollections as $key => $case) {
            $row['case_number'] = $case->case_number;
            $row['case_title'] = $case->case_title;
            $row['court'] = $case->court_type_name;
            $row['nature_of_case'] = $case->case_nature;
            $row['nature_of_property'] = $case->property_nature;
            $row['value_of_property'] = $case->value_of_property;
            $row['demand_number'] = $case->demand_number;
            $row['location'] = $case->property_full_address;
            $row['zone'] = $case->court_zone_name;
            $row['district'] = $case->court_district_name;
            $row['filling_date'] = date(LogActivity::commonDateFromatType(), strtotime($case->filing_date));
            $row['case_age'] = $case->case_age;
            $row['next_date'] = date(LogActivity::commonDateFromatType(), strtotime($case->next_date));
            $row['status'] = $case->case_status_name;

            $case_list = url('admin/case-list/' . $case->advo_client_id);

            // check list
            if ($checkTask['type'] == "User") {
                $case_list = route('case-running.show', $case->case_id);
            }

            if ($case->client_position == 'Petitioner') {
                $first = $case->first_name . '&nbsp;' . $case->middle_name . '&nbsp;' . $case->last_name;
                $second = $case->party_name;
            } else {
                $first = $case->party_name;
                $second = $case->first_name . '&nbsp;' . $case->middle_name . '&nbsp;' . $case->last_name;
            }

            $class = ($case->priority == 'High') ? 'fa fa-star' : (($case->priority == 'Medium') ? 'fa fa-star-half-o' : 'fa fa-star-o');


            // if ($isEdit == "1") {

            //     if ($case->is_nb == 'Yes' || $case->is_active == 'No') {
            //         $priorityModal = '<a class="title text-primary" href="javascript:void(0);"></a>';
            //     } else {
            //         $priorityModal = '<a  class="title text-primary" href="javascript:void(0);" onclick="change_case_important(' . $case->case_id . ')"><i class="' . $class . '" aria-hidden="true"></i></a>';
            //     }
            // } else {

            //     if ($case->is_nb == 'Yes' || $case->is_active == 'No') {
            //         $priorityModal = '<a class="title text-primary" href="javascript:void(0);"></a>';
            //     } else {
            //         $priorityModal = '<a class="title text-primary" href="javascript:void(0);"><i class="' . $class . '" aria-hidden="true"></i></a>';
            //     }
            // }


            if (empty($request->input('search.value'))) {
                $final = $totalRec - $start;
                $row['id'] = $final;
                $totalRec--;
            } else {
                $start++;
                $row['id'] = $start;
            }


            $members = $this->getMembers($case->case_id);
            // dd(  $members);

            $row['name'] = '<div style="font-size:15px;"  class="clinthead text-primary">'
                . '&nbsp;<a class="title text-primary"  href="' . $case_list . '">' . $case->first_name . '&nbsp;' . $case->middle_name . '&nbsp;' . $case->last_name . '</a></div>
                                        <p class="clinttittle">No :<b>' . $case->case_number . '</b></p>
                                        <p class="clinttittle">Case: <b>' . $case->caseType . '</b></p>
                                        <p class="clinttittle"><b>Assign To</b></p>
                                        ' . $members;

            $row['case'] = '<p class="currenttittle">' . $first . ' <br/><b>VS</b> <br/>' . $second . '<p>';
            $row['registration_date'] = '<p class="currenttittle">' . date(LogActivity::commonDateFromatType(), strtotime($case->registration_date)) . '</p>';
            $row['case_age'] = '<p class="currenttittle">' . $case->case_age . ' days</p>';
            // $row['next_date'] = '<p class="currenttittle">' . date(LogActivity::commonDateFromatType(), strtotime($case->next_date)) . '</p><small class="currenttittle">' . $this->getLoginUserNameById($case->updated_by) . '</small>';



            if ($isEdit == "1" || $isDelete == "1") {
                $row['options'] = $this->action([
                    'view' => route('case-running.show', $case->case_id),
                    'edit' => route('case-running.edit', $case->case_id),
                    'delete' => collect([
                        'id' => $case->case_id,
                        'action' => route('case-running.destroy', $case->case_id),
                    ]),
                    'next_date_case' => collect([
                        'id' => $case->case_id,
                        'action' => url('admin/addNextDate/' . $case->case_id),
                        'target' => '#addtag'
                    ]),
                    // 'case_transfer' => collect([
                    //     'id' => $case->case_id,
                    //     'action' => url('admin/addNextDate/' . $case->case_id),
                    //     'target' => '#addtag'
                    // ]),
                    'delete_permission' => $isDelete,
                    'edit_permission' => $isEdit,
                ]);
            } else {
                $row['options'] = $this->action([
                    'view' => url('admin/case-documents/' . $case->case_id), //('case-running.show', $case->case_id),

                ]);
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

    public function getMembers($id)
    {

        $getTaskMemberArr = CaseMember::where('case_id', $id)->pluck('employee_id');
        $getmulti = Admin::whereIn('id', $getTaskMemberArr)->get();
        $con = "<div style='display: flex;''>";
        foreach ($getmulti as $key => $value) {
            $con .= '<div title="' . $value->first_name . ' ' . $value->last_name . '" data-letters="' . ucfirst(substr($value->first_name, 0, 1)) . '"> </div>';
        }
        $con .= "</div>";

        return $con;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_add')) {
            abort(403, 'Unauthorized action.');
        }

        //Get case type
        $data['caseTypes'] = CaseType::where('parent_id', 0)
            ->where('is_active', 'Yes')
            ->orderBy('case_type_name', 'asc')
            ->get();
        //Get case status
        $data['caseStatuses'] = CaseStatus::where('is_active', 'Yes')
            ->orderBy('case_status_name', 'asc')
            ->get();

        //Get court type
        $data['courtTypes'] = CourtType::where('is_active', 'Yes')
            ->orderBy('court_type_name', 'asc')
            ->get();

        //Get judge type
        $data['judges'] = Judge::where('is_active', 'Yes')
            ->orderBy('judge_name', 'asc')
            ->get();

        //Get judge type all by added superadmin + added by advocate
        $data['propertyTypes'] = PropertyType::where('is_active', 'Yes')
            ->orderBy('property_type_name', 'asc')
            ->get();

        //Get judge type all by added superadmin + added by advocate
        $data['propertySizeTypes'] = PropertySizeType::where('is_active', 'Yes')
            ->orderBy('property_size_name', 'asc')
            ->get();

        $data['client_list'] = AdvocateClient::where('is_active', 'Yes')->orderBy('first_name', 'asc')->get();
        // dd(   $data['client_list']);

        $data['users'] = Admin::where('user_type', '=', "User")->where('is_active', 'Yes')->get();

        // list of all vendors
        $data['vendors_list'] = Vendor::get();

        // preparing data
        $districts = DB::table('districts AS d')->get();
        $districtsByZones = [];
        foreach ($districts as $districtsRow) {
            // zones records
            if ($districtsRow->parent_id == 0) {
                $districtsByZones['zones'][$districtsRow->id] = $districtsRow;
            }

            // arrange districts by zones
            if ($districtsRow->parent_id > 0) {
                $districtsByZones['districts'][$districtsRow->parent_id][] = $districtsRow;
            }
        }

        // preparing views data
        $data['districts'] = $districts;
        $data['districtsByZones'] = $districtsByZones;

        // return the view
        return view('admin.case.add_case', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //Apply validation
        $input = $request->all();
        // dd( $input);

        $validatedData = $this->validator_case($input);
        $index = 0;
        if ($validatedData->passes()) {

            $case = new CourtCase();

            $case->advocate_id = "1";
            $case->advo_client_id = $request->client_name;
            $case->client_position = $request->position;
            $case->party_name = ''; //$request->input('parties_detail.' . $index . '.party_name');
            $case->party_lawyer = ''; //$request->input('parties_detail.' . $index . '.party_advocate');
            $case->petitioner_lawyer = $request->petitioner_lawyer_new;
            $case->respondent_lawyer = $request->respondent_lawyer_new;
            $case->case_number = $request->case_no;
            $case->case_year = $request->cc_case_year;
            $case->case_types = $request->case_type;
            $case->case_sub_type = $request->case_sub_type;
            $case->case_status = $request->case_status;
            $case->act = $request->act;
            $case->priority = $request->priority;
            $case->court_no = 0; //$request->court_no;
            $case->court_type = $request->court_type;
            $case->court = 0; //$request->court_name;
            $case->judge_type = $request->judge_type;
            $case->judge_name = 0; //$request->judge_name;
            $case->filing_number = 0; //$request->filing_number;
            $case->filing_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->filing_date)));
            $case->registration_number = 0; //$request->registration_number;
            $case->registration_date = 0; //date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->registration_date)));
            $case->case_title = $request->case_title;
            $case->case_nature = $request->case_nature;
            $case->court_zone = $request->court_zone;
            $case->court_district = $request->court_district;

            // property details
            $case->property_nature      = $request->property_nature;
            $case->value_of_property = $request->value_of_property;
            $case->demand_number = $request->demand_number;
            $case->property_full_address      = $request->property_full_address;
            $case->property_number      = $request->property_number;
            $case->property_size        = $request->property_size;
            $case->property_size_type   = $request->property_size_type;
            $case->khasra_number        = $request->khasra_number;
            $case->khatuni_number       = $request->khatuni_number;
            $case->property_type        = $request->property_type;
            $case->taluka               = $request->taluka;
            $case->block_sector         = $request->block_sector;
            $case->village              = $request->village;
            $case->district             = $request->district;
            $case->city                 = $request->city;
            $case->province             = $request->province;

            if ($request->next_date != '') {
                $case->first_hearing_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));
                $case->next_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));
            }
            $case->cnr_number = $request->cnr_number;
            $case->remark = $request->remarks;
            $case->description = $request->description;
            $case->police_station = $request->police_station;
            $case->fir_number = $request->fir_number;
            $case->fir_date = ($request->fir_date != '') ? date('Y-m-d', strtotime(LogActivity::commonDateFromat($request->fir_date))) : null;
            // $case->updated_by           = "1";
            $case->updated_by = Auth::guard('admin')->user()->id;
            $case->save();


            if (isset($request->assigned_to) && count($request->assigned_to)) {
                foreach ($request->assigned_to as $key => $value) {
                    # Arrary in assigne employee...
                    $taskMember = new CaseMember();
                    $taskMember->case_id = $case->id;
                    $taskMember->employee_id = $value;
                    $taskMember->save();
                }
            }


            if ($case->id) {
                //Add records to parties table for multiple records or single.
                if (!empty($request->parties_detail)) {
                    foreach ($request->parties_detail as $key => $val) {
                        //echo  $request->input('parties_detail.'.$key.'.party_name').'=>'.'<br/>';
                        $party = new CasePartiesInvolves();
                        $party->court_case_id = $case->id;
                        $party->position = $case->client_position;
                        $party->party_name = $request->input('parties_detail.' . $key . '.party_name');
                        $party->party_advocate = $request->input('parties_detail.' . $key . '.party_advocate');
                        $party->save();
                    }
                }
                $caseLog = new CaseLog();

                $caseLog->advocate_id = "1";
                $caseLog->court_case_id = $case->id;
                $caseLog->judge_type = $request->judge_type;
                $caseLog->case_status = $request->case_status;
                $caseLog->court_no = $request->court_no;
                $caseLog->judge_name = $request->judge_name;
                $caseLog->bussiness_on_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));
                // $caseLog->updated_by           = "1";
                $caseLog->updated_by = Auth::guard('admin')->user()->id;
                $caseLog->save();
            }

            return redirect()->route('case-running.index')->with('success', "Case added successfully.");
        }
        return back()->with('errors', $validatedData->errors());
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    protected function validator_case(array $data)
    {
        return Validator::make($data, [
            'client_name' => 'required',
            'position' => 'required',
            'case_no' => 'required|max:190',
            'case_type' => 'required',

            'case_status' => 'required',
            'act' => 'required',
            'priority' => 'required',

            // 'court_no' => 'required',
            // 'court_type' => 'required',
            // 'court_name' => 'required',
            // 'judge_type' => 'required',

            // 'filing_number' => 'required|max:190',
            'filing_date' => 'required',
            // 'registration_number' => 'required',
            // 'registration_date' => 'required',

        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $user = \Auth::guard('admin')->user();
        if (!$user->can('case_list') && !$user->can('pd_oc_list') && !$user->can('lawyer_oc_list')) {
            abort(403, 'Unauthorized action.');
        }

        $case = DB::table('court_cases AS case')
            ->leftJoin('advocate_clients AS ac', 'ac.id', '=', 'case.advo_client_id')
            ->leftJoin('case_types AS ct', 'ct.id', '=', 'case.case_types')
            ->leftJoin('case_types AS cst', 'cst.id', '=', 'case.case_sub_type')
            ->leftJoin('case_statuses AS s', 's.id', '=', 'case.case_status')
            ->leftJoin('court_types AS t', 't.id', '=', 'case.court_type')
            ->leftJoin('courts AS c', 'c.id', '=', 'case.court')
            ->leftJoin('judges AS j', 'j.id', '=', 'case.judge_type')
            ->leftJoin('property_types AS pt', 'pt.id', '=', 'case.property_type')
            ->leftJoin('property_size_types AS pst', 'pst.id', '=', 'case.property_size_type')
            ->select(
                'case.id AS case_id',
                'case.advo_client_id AS client_id',
                'case.next_date',
                'case.decision_date',
                'case.nature_disposal',
                'case.client_position',
                'case.party_name',
                'case.party_lawyer',
                'case.case_number',
                'case.act',
                'case.priority',
                'case.court_no',
                'case.judge_name',
                'case.case_title',
                'case.case_nature',
                'case.description',
                'case.property_nature',
                'case.property_full_address',
                'case.property_number',
                'case.property_size',
                'ct.case_type_name AS caseType',
                'cst.case_type_name AS caseSubType',
                's.case_status_name',
                't.court_type_name',
                'c.court_name',
                'j.judge_name',
                DB::raw('CONCAT(ac.first_name, " ", ac.middle_name, " " ,ac.last_name) AS full_name'),
                'case.filing_number',
                'case.filing_date',
                'case.registration_number',
                'case.registration_date',
                'case.remark',
                'case.description',
                'case.cnr_number',
                'case.first_hearing_date',
                'case.case_number',

                'case.property_number',
                'case.property_size',
                'case.property_size_type',
                'pst.property_size_name',
                'case.khasra_number',
                'case.khatuni_number',
                'case.property_type',
                'pt.property_type_name',
                'case.taluka',
                'case.block_sector',
                'case.village',
                'case.district',
                'case.city',
                'case.province',
                'case.petitioner_lawyer',
                'case.respondent_lawyer'
            )
            ->where('case.id', $id)
            ->first();

        $data = [];//$this->getRespon($case->client_id, $case->case_id, $case->client_position);
        $data['petitioner_and_advocate'][0] = ['party_name' => $case->client_id, 'party_advocate' => $case->petitioner_lawyer];
        $data['respondent_and_advocate'][0] = ['party_name' => $case->party_name, 'party_advocate' => $case->respondent_lawyer];

        $data['case'] = $case;

        return view('admin.case.view.view_case_details', $data);
    }

    public function getRespon($client_id, $court_case_id, $client_position)
    {

        //for petitioner and respondent
        $client_single_name = AdvocateClient::select('first_name', 'middle_name', 'last_name')->find($client_id);
        $client_single = isset($client_single_name->first_name) ? ($client_single_name->first_name . ' ' . $client_single_name->middle_name . ' ' . $client_single_name->last_name) : '';
        $admin = Admin::find(1);


        $clientPar = array();
        $clientPartiesInvoive = ClientPartiesInvoive::where('client_id', $client_id)->get();
        if (count($clientPartiesInvoive) && !empty($clientPartiesInvoive)) {
            foreach ($clientPartiesInvoive as $key => $value) {
                $clientPar[$key]['party_name'] = $value['party_firstname'] . ' ' . $value['party_middlename'] . ' ' . $value['party_lastname'];
                if (empty($value['party_advocate'])) {
                    $clientPar[$key]['party_advocate'] = $admin->first_name . ' ' . $admin->last_name;
                } else {
                    $clientPar[$key]['party_advocate'] = $value['party_advocate'];
                }
            }
        }


        $mearge = array();
        $cli[0]['party_name'] = $client_single;
        $cli[0]['party_advocate'] = $admin->first_name . ' ' . $admin->last_name;

        if (!empty($clientPar) && count($clientPar) > 0) {
            $mearge = array_merge($cli, $clientPar);
        } else {
            $mearge = $cli;
        }

        $respondent = CasePartiesInvolves::select("party_name", "party_advocate")->where('court_case_id', $court_case_id)->get();
        if (count($respondent) && !empty($respondent)) {
            $second = collect($respondent)->toArray();
        }
        // $result=collect($case)->toArray();

        $PetitiAndRespo = array();
        if ($client_position == "Petitioner") {
            $result['petitioner_and_advocate'] = $mearge;
            $result['respondent_and_advocate'] = $second;
        } else {
            $result['petitioner_and_advocate'] = $second;
            $result['respondent_and_advocate'] = $mearge;
        }
        return $result;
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
        if (!$user->can('case_edit')) {
            abort(403, 'Unauthorized action.');
        }

        $checkTask = LogActivity::CheckuserType();

        if ($checkTask['type'] == "User") {
            $check = CaseMember::where('case_id', $id)->where('employee_id', $checkTask['id'])->count();
            if ($check == 0) {
                abort(403, 'Unauthorized action.');
            }
        }


        //Get case type all by added superadmin + added by advocate
        $data['caseTypes'] = CaseType::where('parent_id', 0)
            ->where('is_active', 'Yes')
            ->orderBy('case_type_name', 'asc')
            ->get();
        //Get case status all by added superadmin + added by advocate
        $data['caseStatuses'] = CaseStatus::where('is_active', 'Yes')
            ->orderBy('case_status_name', 'asc')
            ->get();

        //Get court type all by added superadmin + added by advocate
        $data['courtTypes'] = CourtType::where('is_active', 'Yes')
            ->orderBy('court_type_name', 'asc')
            ->get();

        //Get judge type all by added superadmin + added by advocate
        $data['judges'] = Judge::where('is_active', 'Yes')
            ->orderBy('judge_name', 'asc')
            ->get();

        //Get judge type all by added superadmin + added by advocate
        $data['propertyTypes'] = PropertyType::where('is_active', 'Yes')
            ->orderBy('property_type_name', 'asc')
            ->get();

        //Get judge type all by added superadmin + added by advocate
        $data['propertySizeTypes'] = PropertySizeType::where('is_active', 'Yes')
            ->orderBy('property_size_name', 'asc')
            ->get();

        $data['case'] = CourtCase::findorfail($id);

        $data['caseSubTypes'] = CaseType::where('parent_id', $data['case']->case_types)->where('is_active', 'Yes')->orderBy('created_at', 'desc')->get();

        $data['courts'] = Court::where('court_type_id', $data['case']->court_type)->where('is_active', 'Yes')->orderBy('created_at', 'desc')->get();

        $data['client_list'] = AdvocateClient::orderBy('first_name', 'asc')->get();

        $data['parties'] = CasePartiesInvolves::where('court_case_id', $id)->get();

        $data['users'] = Admin::where('user_type', '=', "User")->get();


        $data['user_ids'] = array();

        $data['user_ids'] = CaseMember::where('case_id', $id)->pluck('employee_id')->toArray();

        // list of all vendors
        $data['vendors_list'] = Vendor::get();

        // preparing data
        $districts = DB::table('districts AS d')->get();
        $districtsByZones = [];
        foreach ($districts as $districtsRow) {
            // zones records
            if ($districtsRow->parent_id == 0) {
                $districtsByZones['zones'][$districtsRow->id] = $districtsRow;
            }

            // arrange districts by zones
            if ($districtsRow->parent_id > 0) {
                $districtsByZones['districts'][$districtsRow->parent_id][] = $districtsRow;
            }
        }

        // preparing views data
        $data['districts'] = $districts;
        $data['districtsByZones'] = $districtsByZones;

        return view('admin.case.edit_case', $data);
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();

        $validatedData = $this->validator_case($input);
        $index = '0';
        if ($validatedData->passes()) {
            // $advocate_id = $this->getLoginUserId();
            $case = CourtCase::findorfail($id);

            $case->advocate_id = '1';
            $case->advo_client_id = $request->client_name;
            $case->client_position = $request->position;
            $case->party_name = $request->party_name; //$request->input('parties_detail.' . $index . '.party_name');
            $case->party_lawyer = $request->input('parties_detail.' . $index . '.party_advocate');
            $case->petitioner_lawyer = $request->petitioner_lawyer_new;
            $case->respondent_lawyer = $request->respondent_lawyer_new;
            $case->case_number = $request->case_no;
            $case->case_year = $request->cc_case_year;
            $case->case_types = $request->case_type;
            $case->case_sub_type = $request->case_sub_type;
            $case->case_status = $request->case_status;
            $case->act = $request->act;
            $case->priority = $request->priority;
            $case->court_no = '0'; //$request->court_no;
            $case->court_type = $request->court_type;
            $case->court = 0; //$request->court_name;
            $case->judge_type = $request->judge_type;
            $case->judge_name = 0; //$request->judge_name;
            $case->filing_number = 0; //$request->filing_number;
            $case->filing_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->filing_date)));
            $case->registration_number = 0; //$request->registration_number;
            $case->registration_date = 0; //date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->registration_date)));
            $case->case_title = $request->case_title;
            $case->case_nature = $request->case_nature;
            $case->court_zone = $request->court_zone;
            $case->court_district = $request->court_district;

            // property details
            $case->property_nature      = $request->property_nature;
            $case->value_of_property = $request->value_of_property;
            $case->demand_number = $request->demand_number;
            $case->property_full_address      = $request->property_full_address;
            $case->property_number      = $request->property_number;
            $case->property_size        = $request->property_size;
            $case->property_size_type   = $request->property_size_type;
            $case->khasra_number        = $request->khasra_number;
            $case->khatuni_number       = $request->khatuni_number;
            $case->property_type        = $request->property_type;
            $case->taluka               = $request->taluka;
            $case->block_sector         = $request->block_sector;
            $case->village              = $request->village;
            $case->district             = $request->district;
            $case->city                 = $request->city;
            $case->province             = $request->province;

            if ($request->next_date != '') {
                //Update case log table with old bussines date to update bussiness dat eith next date of case update form
                $caseLogCount = CaseLog::where('court_case_id', $id)->count();
                //dd($caseLogCount);
                $caseLog = CaseLog::Where('court_case_id', $id)->where('bussiness_on_date', $case->next_date)->first();

                $caseLogHearingDate = CaseLog::where('court_case_id', $id)->where('hearing_date', $case->next_date)->first();
                //dd($caseLogHearingDate);
                if (!empty($caseLog)) {
                    $caseLogUpdate = CaseLog::findorfail($caseLog->id);

                    $caseLogUpdate->judge_type = $request->judge_type;
                    $caseLogUpdate->case_status = $request->case_status;
                    $caseLogUpdate->court_no = $request->court_no;
                    $caseLogUpdate->judge_name = $request->judge_name;
                    $caseLogUpdate->bussiness_on_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));
                    if (!empty($caseLogHearingDate->hearing_date)) {
                        $caseLogUpdateHearingDate = CaseLog::findorfail($caseLogHearingDate->id);

                        $caseLogUpdateHearingDate->hearing_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));

                        $caseLogUpdateHearingDate->updated_by = Auth::guard('admin')->user()->id;
                        $caseLogUpdateHearingDate->save();
                    }


                    $caseLogUpdate->updated_by = Auth::guard('admin')->user()->id;

                    $caseLogUpdate->save();
                    //End of updateion on case log table
                    if ($caseLogCount == 1) {
                        $case->first_hearing_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));
                    }
                    if (date('Y-m-d', strtotime($case->next_date)) == date('Y-m-d', strtotime(LogActivity::commonDateFromat($request->next_date)))) {
                        $case->next_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));
                    } else {
                        $case->next_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));
                        $case->updated_by = Auth::guard('admin')->user()->id;
                        // $case->updated_by           = "1";
                    }
                }
            }
            $case->cnr_number = $request->cnr_number;
            $case->remark = $request->remarks;
            $case->description = $request->description;
            $case->police_station = $request->police_station;
            $case->fir_number = $request->fir_number;
            $case->fir_date = ($request->fir_date != '') ? date('Y-m-d', strtotime(LogActivity::commonDateFromat($request->fir_date))) : null;;

            if ($request->decision_date != '') {
                $case->decision_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->decision_date)));

                $case->nature_disposal = $request->nature_disposal;
                $case->is_active = 'No';
            }

            $case->save();


            //assign user
            $getCaseMember = CaseMember::where('case_id', $id)->delete();
            if (isset($request->assigned_to) && count($request->assigned_to)) {

                foreach ($request->assigned_to as $key => $value) {
                    # Arrary in assigne employee...
                    $taskMember = new CaseMember();
                    $taskMember->case_id = $case->id;
                    $taskMember->employee_id = $value;
                    $taskMember->save();
                }
            }

            if ($case->id) {

                //Update records to parties table for multiple records or single.
                if (!empty($request->parties_detail)) {
                    $delete = CasePartiesInvolves::where('court_case_id', $id)->delete();
                    foreach ($request->parties_detail as $key => $val) {

                        $party = new CasePartiesInvolves();
                        $party->court_case_id = $case->id;
                        $party->position = $case->client_position;
                        $party->party_name = $request->input('parties_detail.' . $key . '.party_name');
                        $party->party_advocate = $request->input('parties_detail.' . $key . '.party_advocate');
                        $party->save();
                    }
                }
            }


            return redirect()->route('case-running.index')->with('success', "Case updated successfully.");
        }
        return back()->with('errors', $validatedData->errors());
    }

    public function getNextDateModal($case_id)
    {
        $caseStatuses = CaseStatus::where('is_active', 'Yes')->orderBy('case_status_name', 'asc')->get();

        $judges = Judge::where('is_active', 'Yes')->orderBy('judge_name', 'asc')->get();
        $case = CourtCase::findorfail($case_id);
        return view('admin.case.modal_next_date', ['caseStatuses' => $caseStatuses, 'case' => $case, 'judges' => $judges]);
    }

    public function getChangeCourtModal($case_id)
    {

        $caseStatuses = CaseStatus::where('is_active', 'Yes')->orderBy('case_status_name', 'asc')->get();
        $judges = Judge::where('is_active', 'Yes')->orderBy('judge_name', 'asc')->get();
        $case = CourtCase::findorfail($case_id);
        return view('admin.case.modal_change_court', ['caseStatuses' => $caseStatuses, 'case' => $case, 'judges' => $judges]);
    }

    //Function for change case priority

    public function addNextDate($case_id)
    {
        $caseStatuses = CaseStatus::where('is_active', 'Yes')->orderBy('created_at', 'desc')->get();
        $judges = Judge::where('is_active', 'Yes')->orderBy('created_at', 'desc')->get();
        $case = CourtCase::findorfail($case_id);
        return view('admin.case.modal_next_date', ['caseStatuses' => $caseStatuses, 'case' => $case, 'judges' => $judges]);
    }

    public function getCaseImportantModal($case_id)
    {
        $case = CourtCase::findorfail($case_id);
        return view('admin.case.modal_change_priority', ['case' => $case]);
    }

    public function changeCasePriority(Request $request)
    {
        // dd($request->all());
        $case = CourtCase::findorfail($request->id);

        //activity logs
        $redirect_url = url('admin/case-running');
        $activity = 'Case priority ' . $case->priority . ' to ' . $request->priority . ' Registration no :&nbsp;' . $case->case_number;


        $case->priority = $request->priority;
        $case->save();

        echo 'success';
    }

    public function restoreCase($case_id, Request $request)
    {
        $case = CourtCase::findorfail($case_id);
        $case->is_active = 'Yes';

        $case->update();

        $redirect_url = url('admin/case-running/' . $case_id);
        $activity = '#case no&nbsp;' . $case->registration_number;
        LogActivity::addToLog('Restore case', $activity, $redirect_url);
        return redirect()->to('admin/case-archived')->with('success', "Case no# " . $case->registration_number . "  restore successfully.");
    }

    public function caseNextDate(Request $request)
    {

        $validatedData = Validator::make($request->all(), [
            //'judgeType'     => 'required',
            'case_status' => 'required',
            'next_date' => 'sometimes',
        ]);

        if ($validatedData->passes()) {

            //Update caourt case table with latest status and next date
            $CourtCase = CourtCase::findorfail($request->case_id);

            //Update next date with bussiness on date

            $caseLog = CaseLog::where('court_case_id', $request->case_id)->where('bussiness_on_date', $CourtCase->next_date)->first();

            if ($request->next_date == '') {

                $caseLogUpdate = CaseLog::findorfail($caseLog->id);

                $caseLogUpdate->judge_type = $CourtCase->judge_type;

                $caseLogUpdate->court_no = $CourtCase->court_no;
                $caseLogUpdate->judge_name = $CourtCase->judge_name;
                $caseLogUpdate->updated_by = Auth::guard('admin')->user()->id;
                $caseLogUpdate->remark = $request->remarks;


                if ($request->decision_date != '') {

                    $CourtCase->decision_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->decision_date)));

                    $CourtCase->nature_disposal = $request->nature_disposal;
                    $CourtCase->is_active = 'No';

                    //Insert next date on bussines on date
                    $caseLogUpdate->hearing_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->decision_date)));
                    $caseLogInsert = new CaseLog();

                    $caseLogInsert->advocate_id = "1";
                    $caseLogInsert->court_case_id = $request->case_id;
                    $caseLogInsert->judge_type = $CourtCase->judge_type;
                    $caseLogInsert->case_status = $request->case_status;
                    $caseLogInsert->court_no = $CourtCase->court_no;
                    $caseLogInsert->judge_name = $CourtCase->judge_name;
                    $caseLogInsert->bussiness_on_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->decision_date)));
                    $caseLogInsert->updated_by = Auth::guard('admin')->user()->id;

                    $caseLogInsert->save();

                    $CourtCase->next_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->decision_date)));

                    if ($CourtCase->is_nb == 'Yes') {
                        $activity_msg = 'Case status change from No Board to Archived. ';
                    } else {
                        $activity_msg = 'Case status change from Running to Archived. ';
                    }
                } else {
                    $caseLogUpdate->case_status = $request->case_status;
                }
                $caseLogUpdate->save();

                $CourtCase->case_status = $request->case_status;


                $CourtCase->updated_by = "1";


                if ($request->is_nb == 'Yes') {

                    $CourtCase->is_nb = 'Yes';
                    $CourtCase->priority = 'Low';
                    $CourtCase->is_active = 'Yes';
                }

                $CourtCase->update();
            } else {

                $caseLogUpdate = CaseLog::findorfail($caseLog->id);

                $caseLogUpdate->judge_type = $CourtCase->judge_type;

                $caseLogUpdate->court_no = $CourtCase->court_no;
                $caseLogUpdate->judge_name = $CourtCase->judge_name;
                $caseLogUpdate->hearing_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));
                $caseLogUpdate->updated_by = Auth::guard('admin')->user()->id;


                $caseLogUpdate->remark = $request->remarks;
                $caseLogUpdate->save();

                //Insert next date on bussines on date

                $caseLogInsert = new CaseLog();

                $caseLogInsert->advocate_id = "1";
                $caseLogInsert->court_case_id = $request->case_id;
                $caseLogInsert->judge_type = $CourtCase->judge_type;
                $caseLogInsert->case_status = $request->case_status;
                $caseLogInsert->court_no = $CourtCase->court_no;
                $caseLogInsert->judge_name = $CourtCase->judge_name;
                $caseLogInsert->bussiness_on_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));
                $caseLogInsert->updated_by = Auth::guard('admin')->user()->id;
                $caseLogInsert->save();


                if ($CourtCase->decision_date != '' && $CourtCase->is_active = 'No' && ($request->case_status != 'Disposed' || $request->case_status != 'Closed')) {
                    $CourtCase->decision_date = NULL;

                    $CourtCase->nature_disposal = NULL;
                    $CourtCase->is_active = 'Yes';
                } else {
                    if ($CourtCase->is_nb == 'No') {
                        $activity_msg = 'Add next date of ';
                    } else {
                        $activity_msg = 'Case status change from No Board to Running.';
                    }
                }
                $CourtCase->case_status = $request->case_status;
                $CourtCase->updated_by = "1";
                $CourtCase->next_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->next_date)));
                $CourtCase->is_nb = 'No';
                $CourtCase->update();
            }
            echo 'success';
        }
    }

    public function caseHistory($case_id)
    {
        return view('admin.case.view.view_case_history', ['case_id' => $case_id]);
    }

    public function allCaseHistoryList(Request $request)
    {
        // Listing column to show
        $columns = array(
            0 => 'registration_number',
            // 1 => 'judge',
            2 => 'business_on_date',
            3 => 'hearing_date',
            4 => 'purpose_of_hearing'
        );

        $case_id = $request->case_id;

        $case = DB::table('court_cases AS case')
            ->leftJoin('advocate_clients AS ac', 'ac.id', '=', 'case.advo_client_id')
            ->leftJoin('case_types AS ct', 'ct.id', '=', 'case.case_types')
            ->leftJoin('case_types AS cst', 'cst.id', '=', 'case.case_sub_type')
            ->leftJoin('case_statuses AS s', 's.id', '=', 'case.case_status')
            ->leftJoin('court_types AS t', 't.id', '=', 'case.court_type')
            ->leftJoin('courts AS c', 'c.id', '=', 'case.court')
            ->leftJoin('judges AS j', 'j.id', '=', 'case.judge_type')
            ->leftJoin('property_types AS pt', 'pt.id', '=', 'case.property_type')
            ->leftJoin('property_size_types AS pst', 'pst.id', '=', 'case.property_size_type')
            ->select(
                'case.id AS case_id',
                'case.advo_client_id AS client_id',
                'case.next_date',
                'case.decision_date',
                'case.nature_disposal',
                'case.client_position',
                'case.party_name',
                'case.party_lawyer',
                'case.case_number',
                'case.act',
                'case.priority',
                'case.court_no',
                'case.judge_name',
                'ct.case_type_name AS caseType',
                'cst.case_type_name AS caseSubType',
                's.case_status_name',
                't.court_type_name',
                'c.court_name',
                'j.judge_name',
                DB::raw('CONCAT(ac.first_name, " ", ac.middle_name, " " ,ac.last_name) AS full_name'),
                'case.filing_number',
                'case.filing_date',
                'case.registration_number',
                'case.registration_date',
                'case.remark',
                'case.description',
                'case.cnr_number',
                'case.first_hearing_date',
                'case.case_number',

                'case.property_number',
                'case.property_size',
                'case.property_size_type',
                'pst.property_size_name',
                'case.khasra_number',
                'case.khatuni_number',
                'case.property_type',
                'pt.property_type_name',
                'case.taluka',
                'case.block_sector',
                'case.village',
                'case.district',
                'case.city',
                'case.province'
            )
            ->where('case.id', $case_id)
            ->first();
        // echo '<pre>';
        // print_r($case);
        // exit;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');


        $customcollections = DB::table('case_logs AS cl')
            ->join('court_cases AS cc', 'cl.court_case_id', '=', 'cc.id')
            ->join('case_statuses AS s', 'cl.case_status', '=', 's.id')
            ->select('cl.id AS case_log_id', 'cl.remark', 'cl.bussiness_on_date', 'cl.hearing_date', 's.case_status_name', 'cc.registration_number', 'cc.case_number')
            ->where('cl.court_case_id', $case_id)
            ->when($search, function ($query, $search) {
                $query->where('cc.case_number', 'LIKE', "%{$search}%")
                    ->orWhere('s.case_status_name', 'LIKE', "%{$search}%");
            });


        $customcollections = $customcollections->offset($start)->limit($limit)->orderBy('bussiness_on_date', 'DESC')->get();

        $data = [];

        foreach ($customcollections as $key => $log) {
            // case details
            // if (($key + 1) == sizeof($customcollections)) {
            //     // description
            //     $data[] = [
            //         's_no' => (sizeof($data) + 1),
            //         'date' => date('Y-m-d', strtotime($log->bussiness_on_date)),
            //         'diary' => $case->description,
            //     ];
            // }
            // // diary details
            // else {
            // description
            $data[] = [
                's_no' => (sizeof($data) + 1),
                'date' => date('Y-m-d', strtotime($log->bussiness_on_date)),
                'diary' => $log->remark,
            ];
            // }
        }

        // description
        $data[] = [
            's_no' => (sizeof($data) + 1),
            'date' => date('Y-m-d', strtotime($log->bussiness_on_date)),
            'diary' => $case->description,
        ];

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => sizeof($data),
            "recordsFiltered" => sizeof($data),
            "data" => $data,
        );

        return response()->json($json_data);
    }

    public function caseTransfer($case_id)
    {
        return view('admin.case.view.view_case_transfer', ['case_id' => $case_id]);
    }

    public function caseDocuments($case_id)
    {
        // getting requried data
        $case = CourtCase::find($case_id);
        $documentTypes = DB::table('documents_types')->orderBy('weight', 'ASC')->get();
        $documents = Document::where('case_number', $case->case_number)->get();

        // preparing list of documents
        $documentsData = [];
        foreach ($documents as $document) {
            $documentsData[$document->document_type_id][] = $document;
        }

        // preparing views data
        $data = [
            'case_id' => $case_id,
            'case' => $case,
            'documentTypes' => $documentTypes,
            'documents' => $documentsData,
        ];
        return view('admin.case.view.view_case_documents', $data);
    }

    public function allCaseTransferList(Request $request)
    {


        // Listing column to show
        $columns = array(
            0 => 'case_transfer_id',
            1 => 'registration_no',
            2 => 'transferDate',
            3 => 'judge_name',
            4 => 'to_court_no'
        );

        $case_id = $request->case_id;

        $totalData = DB::table('case_transfers AS ct')
            ->join('court_cases AS cc', 'ct.court_case_id', '=', 'cc.id')
            ->join('judges AS j', 'ct.from_judge_type', '=', 'j.id')
            ->join('judges AS jt', 'ct.to_judge_type', '=', 'jt.id')
            ->select(
                'ct.id AS case_transfer_id',
                'ct.transfer_date AS transferDate',
                'ct.from_court_no',
                'j.judge_name',
                'cc.registration_number',
                'ct.to_court_no',
                'jt.judge_name AS transferJudge'
            )
            ->where('ct.court_case_id', $case_id)
            ->count();

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');


        $customcollections = DB::table('case_transfers AS ct')
            ->join('court_cases AS cc', 'ct.court_case_id', '=', 'cc.id')
            ->join('judges AS j', 'ct.from_judge_type', '=', 'j.id')
            ->join('judges AS jt', 'ct.to_judge_type', '=', 'jt.id')
            ->select(
                'ct.id AS case_transfer_id',
                'ct.transfer_date AS transferDate',
                'ct.from_court_no',
                'j.judge_name',
                'cc.registration_number',
                'ct.to_court_no',
                'jt.judge_name AS transferJudge'
            )
            ->where('ct.court_case_id', $case_id)
            ->where(function ($query) use ($search) {
                $query->where('cc.registration_number', 'LIKE', "%{$search}%")
                    ->orWhere('ct.transfer_date', 'LIKE', "%{$search}%");
            });


        $totalFiltered = $customcollections->count();

        $customcollections = $customcollections->offset($start)->limit($limit)->orderBy($order, $dir)->get();

        $data = [];

        foreach ($customcollections as $key => $log) {


            $row['id'] = $log->case_transfer_id;
            $row['registration_no'] = $log->registration_number;
            $row['transfer_date'] = date(LogActivity::commonDateFromatType(), strtotime(
                LogActivity::commonDateFromat($log->transferDate)
            ));
            $row['from'] = $log->from_court_no . '-' . $log->judge_name;
            $row['to'] = $log->to_court_no . '-' . $log->transferJudge;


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

    public function destroy($id)
    {
        // delete the case
        $row = CourtCase::destroy($id);

        // return response
        return response()->json([
            'success' => true,
            'message' => 'Case Status deleted successfully.'
        ], 200);
    }

    public function downloadPdf($id, $action)
    {
        $data['setting'] = GeneralSettings::where('id', "1")->first();

        $case = DB::table('court_cases AS case')
            ->leftJoin('advocate_clients AS ac', 'ac.id', '=', 'case.advo_client_id')
            ->leftJoin('case_types AS ct', 'ct.id', '=', 'case.case_types')
            ->leftJoin('case_types AS cst', 'cst.id', '=', 'case.case_sub_type')
            ->leftJoin('case_statuses AS s', 's.id', '=', 'case.case_status')
            ->leftJoin('court_types AS t', 't.id', '=', 'case.court_type')
            ->leftJoin('courts AS c', 'c.id', '=', 'case.court')
            ->leftJoin('judges AS j', 'j.id', '=', 'case.judge_type')
            ->select(
                'case.id AS case_id',
                'case.advo_client_id AS client_id',
                'case.next_date',
                'case.decision_date',
                'case.nature_disposal',
                'case.client_position',
                'case.party_name',
                'case.party_lawyer',
                'case.case_number',
                'case.act',
                'case.priority',
                'case.court_no',
                'case.judge_name',
                'ct.case_type_name AS caseType',
                'cst.case_type_name AS caseSubType',
                's.case_status_name',
                't.court_type_name',
                'c.court_name',
                'j.judge_name AS judgeType',
                DB::raw('CONCAT(ac.first_name, " ", ac.middle_name, " " ,ac.last_name) AS full_name'),
                'case.filing_number',
                'case.filing_date',
                'case.registration_number',
                'case.registration_date',
                'case.remark',
                'case.description',
                'case.cnr_number',
                'case.first_hearing_date',
                'case.police_station',
                'case.fir_number',
                'case.fir_date',
                'case.act'
            )
            ->where('case.id', $id)
            ->first();
        $data['associatedName'] = Admin::select('associated_name')->where('id', '1')->first();
        $data['case'] = $case;
        $getRespo = $this->getRespon($case->client_id, $case->case_id, $case->client_position);
        $data['petitioner_and_advocate'] = $getRespo['petitioner_and_advocate'];
        $data['respondent_and_advocate'] = $getRespo['respondent_and_advocate'];

        //case hestroy
        $getHistory = DB::table('case_logs AS cl')
            ->join('court_cases AS cc', 'cl.court_case_id', '=', 'cc.id')
            ->join('judges AS j', 'cl.judge_type', '=', 'j.id')
            ->join('case_statuses AS s', 'cl.case_status', '=', 's.id')
            ->select(
                'cl.id AS case_log_id',
                'cl.bussiness_on_date',
                'cl.hearing_date',
                'j.judge_name',
                's.case_status_name',
                'cc.registration_number'
            )
            ->where('cl.court_case_id', $id)
            ->get();

        $data['history'] = array();
        if (count($getHistory) > 0 && !empty($getHistory)) {
            $data['history'] = $getHistory;
        }
        //for transfer
        $transfer = DB::table('case_transfers AS ct')
            ->join('court_cases AS cc', 'ct.court_case_id', '=', 'cc.id')
            ->join('judges AS j', 'ct.from_judge_type', '=', 'j.id')
            ->join('judges AS jt', 'ct.to_judge_type', '=', 'jt.id')
            ->select(
                'ct.id AS case_transfer_id',
                'ct.transfer_date AS transferDate',
                'ct.from_court_no',
                'j.judge_name',
                'cc.registration_number',
                'ct.to_court_no',
                'jt.judge_name AS transferJudge'
            )
            ->where('ct.court_case_id', $id)
            ->get();


        $data['transfer'] = array();
        if (count($transfer) > 0 && !empty($transfer)) {
            $data['transfer'] = $transfer;
        }

        if ($action == "print") {
            //pdf view
            $pdf = PDF::loadView('pdf.welcome', $data);
            return $pdf->stream();
        } else {

            //pdf download
            $pdf = PDF::loadView('pdf.welcome', $data);
            $filename = time() . ".pdf";
            return $pdf->download($filename);
        }
    }

    public function transferCaseCourt(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'judge_type' => 'required',
            'court_number' => 'required',
            'transfer_date' => 'required',
        ]);
        if ($validatedData->passes()) {

            $toCourt = $request->court_number;
            $CourtCase = CourtCase::findorfail($request->case_id);

            $fromCourt = $CourtCase->court_no;
            $case_transfer = new CaseTransfer();

            $case_transfer->advocate_id = "1";
            $case_transfer->court_case_id = $CourtCase->id;
            $case_transfer->from_judge_type = $CourtCase->judge_type;
            $case_transfer->to_judge_type = $request->judge_type;
            $case_transfer->from_court_no = $CourtCase->court_no;
            $case_transfer->to_court_no = $request->court_number;
            $case_transfer->judge_name = $request->judge_name;
            $case_transfer->transfer_date = date('Y-m-d H:i:s', strtotime(LogActivity::commonDateFromat($request->transfer_date)));

            $case_transfer->save();

            $CourtCase->court_no = $request->court_number;
            $CourtCase->judge_type = $request->judge_type;
            $CourtCase->judge_name = $request->judge_name;


            $CourtCase->save();
            echo 'success';
        }
        return back()->with('errors', $validatedData->errors());
    }
}
