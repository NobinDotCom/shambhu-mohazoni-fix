<?php

namespace App\Http\Controllers;

use Log;
use App\Unit;
use App\User;
use Exception;
use App\Transport;
use App\PurchaseLine;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TransportController extends Controller
{
    public function index(Request $request){
        if (!auth()->user()->can('transport.view') && !auth()->user()->can('transport.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {

            $unit = Transport::select(['name', 'address', 'mobile', 'id']);

            return Datatables::of($unit)
                ->addColumn(
                    'action',
                    '@can("unit.update")
                    <button data-href="{{action(\'TransportController@edit\', [$id])}}" class="btn btn-xs btn-primary transport_unit_button"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                    @endcan
                    @can("unit.delete")
                        <button data-href="{{action(\'TransportController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_trans_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                    @endcan'
                )
                ->removeColumn('id')
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('transport.index');
    }

    public function create()
    {
        if (!auth()->user()->can('transport.create')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        $quick_add = false;
        if (!empty(request()->input('quick_add'))) {
            $quick_add = true;
        }

        return view('transport.create')->with(compact('quick_add'));
    }

    public function store(Request $request)
    {
        try {
            $input = $request->only(['name', 'address', 'mobile']);
            $unit = Transport::create($input);
            $output = ['success' => true,
                        'data' => $unit,
                        'msg' => __("Transport Added Successfully.")
                    ];
        } catch (Exception $e) {
            Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                        'msg' => __("messages.something_went_wrong")
                    ];
        }

        return $output;
    }

    public function edit($id)
    {
        if (!auth()->user()->can('transport.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $unit = Transport::find($id);
            return view('transport.edit')
                ->with(compact('unit'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('transport.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $input = $request->only(['name', 'address', 'mobile']);
                $unit = Transport::where('id', $id)->findOrFail($id);
                $unit->name = $input['name'];
                $unit->address = $input['address'];
                $unit->mobile = $input['mobile'];
                $unit->save();

                $output = ['success' => true,
                            'msg' => __("unit.updated_success")
                            ];
            } catch (\Exception $e) {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
                $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
            }

            return $output;
        }
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('transport.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $unit = Transport::where('id', $id)->findOrFail($id);
                //check if any product associated with the unit
                $exists = PurchaseLine::where('transport_id', $unit->id)->exists();
                if (!$exists) {
                    $unit->delete();
                    $output = ['success' => true,
                            'msg' => __("unit.deleted_success")
                            ];
                } else {
                    $output = ['success' => false,
                            'msg' => __("lang_v1.unit_cannot_be_deleted")
                            ];
                }
            } catch (\Exception $e) {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
                $output = ['success' => false,
                            'msg' => '__("messages.something_went_wrong")'
                        ];
            }

            return $output;
        }
    }
}
