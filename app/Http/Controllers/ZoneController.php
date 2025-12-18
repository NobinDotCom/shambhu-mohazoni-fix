<?php

namespace App\Http\Controllers;

use App\Zone;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ZoneController extends Controller
{
    public function index(Request $request){
        if (!auth()->user()->can('zone.view') && !auth()->user()->can('zone.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {

            $unit = Zone::select(['name', 'id']);

            return Datatables::of($unit)
                ->addColumn(
                    'action',
                    '@can("unit.update")
                    <button data-href="{{action(\'ZoneController@edit\', [$id])}}" class="btn btn-xs btn-primary zone_unit_button"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                    @endcan
                    @can("unit.delete")
                        <button data-href="{{action(\'ZoneController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_zone_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                    @endcan'
                )
                ->removeColumn('id')
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('zones.index');
    }

    public function create()
    {
        if (!auth()->user()->can('zone.create')) {
            abort(403, 'Unauthorized action.');
        }

        $quick_add = false;
        if (!empty(request()->input('quick_add'))) {
            $quick_add = true;
        }

        return view('zones.create')->with(compact('quick_add'));
    }

    public function store(Request $request)
    {
        try {
            $input = $request->only(['name']);
            $unit = Zone::create($input);
            $output = ['success' => true,
                        'data' => $unit,
                        'msg' => __("Zone Added Successfully.")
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
        if (!auth()->user()->can('zone.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $unit = Zone::find($id);
            return view('zones.edit')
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
                $input = $request->only(['name']);
                $unit = Zone::where('id', $id)->findOrFail($id);
                $unit->name = $input['name'];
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
        if (!auth()->user()->can('zone.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $unit = Zone::where('id', $id)->findOrFail($id);
                $unit->delete();
                $output = ['success' => true,
                            'msg' => __("unit.deleted_success")
                            ];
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
