<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
     /**
     * This Function sends a sync request
     * @return Response
     */
    public function sync_send()
    {
        return 'working';
    }

    /**
     * This Function Receives and process a sync request
     * @return Response
     */
    public function sync_receive(Request $request, $data)

    {

        // if ($key == env('REMOTE_API_KEY')) {
        //     $data = $request->all();
        //     // $response = $this->sync($data);

        // } else {
        //     $response['status'] = 404;
        //     $response['details'] = 'Unauthorised Access';
        // }
        return $data;
    }

    /**
     * This Function Process sync data and insert into table
     * @return Response
     */
    private function sync($data)
    {
        //counting closed registers
        $count = 0;
        if(!array_key_exists('cash_registers',$data)){
            http_response_code(404);
            $response['status'] = 404;
            $response['details'] = 'Data is not recognized! And your IP has been recorded for malformed request!!';
            return response($response, $response['status']);
        }
        $cash_count = count($data['cash_registers']);

        foreach ($data['cash_registers'] as $cash_register) {
            if ($cash_register['status'] == 'close') {
                $count++;
            }
        }

        $local_remote_id = array();
        //go if all register is closed
        if ($cash_count) {

            $insert_array = array();
            $insert_row = array();
            $sold_qty = array();
            DB::statement("SET foreign_key_checks=0");
            foreach ($data as $table_name => $table_data) {

                $table_id_list = array();
                $pre_last_id = DB::table($table_name)->orderBy('id', 'DESC')->first();
                if ($pre_last_id) {
                    $pre_last_id = $pre_last_id->id;
                } else {
                    $pre_last_id = 0;
                }
                $set_pre_last_id = $pre_last_id + 1;

                foreach ($table_data as $row) {

                    if ($table_name == 'transaction_sell_lines' && isset($row['product_id']) && isset($row['location_id'])) {

                        if (array_key_exists($row['product_id'], $sold_qty) && array_key_exists($row['location_id'], $sold_qty[$row['product_id']])) {
                            $sld_qty = $sold_qty[$row['product_id']][$row['location_id']];
                        } else {
                            $sld_qty = 0;
                        }

                        $sold_qty[$row['product_id']][$row['location_id']] = $sld_qty + $row['quantity'];
                    }


                    $row_keys = array_keys($row);

                    foreach ($row_keys as $row_key) {
                        if (
                            $row_key != 'id' &&
                            $row_key != 'cash_register_id' &&
                            $row_key != 'contact_id' &&
                            $row_key != 'payment_for' &&
                            $row_key != 'product_id' &&
                            $row_key != 'product_variation_id' &&
                            $row_key != 'variation_id' &&
                            $row_key != 'sell_line_id' &&
                            $row_key != 'transaction_id'
                        ) {
                            $insert_row[$row_key] = $row[$row_key];
                        }

                        if ($row_key == 'cash_register_id') {
                            $csh_id = array_key_exists($row[$row_key], $local_remote_id['cash_registers']) ? $local_remote_id['cash_registers'][$row[$row_key]] : null;
                            if ($csh_id) {
                                $insert_row[$row_key] = $csh_id;
                            } else {
                                $insert_row[$row_key] = $row[$row_key];
                            }
                        }

                        if ($row_key == 'contact_id' && $table_name != 'contacts') {
                            $cnt_id = array_key_exists($row[$row_key], $local_remote_id['contacts']) ? $local_remote_id['contacts'][$row[$row_key]] : null;
                            if ($cnt_id) {
                                $insert_row[$row_key] = $cnt_id;
                            } else {
                                $insert_row[$row_key] = $row[$row_key];
                            }
                        }

                        if ($row_key == 'payment_for') {
                            $pmnt_id = array_key_exists($row[$row_key], $local_remote_id['contacts']) ? $local_remote_id['contacts'][$row[$row_key]] : null;
                            if ($pmnt_id) {
                                $insert_row[$row_key] = $pmnt_id;
                            } else {
                                $insert_row[$row_key] = $row[$row_key];
                            }
                        }

                        if ($row_key == 'transaction_id') {
                            $tr_id = array_key_exists($row[$row_key], $local_remote_id['transactions']) ? $local_remote_id['transactions'][$row[$row_key]] : null;
                            if ($tr_id) {
                                $insert_row[$row_key] = $tr_id;
                            } else {
                                $insert_row[$row_key] = $row[$row_key];
                            }
                        }

                        if ($row_key == 'product_id') {
                            $pdt_id = array_key_exists($row[$row_key], $local_remote_id['products']) ? $local_remote_id['products'][$row[$row_key]] : null;
                            if ($pdt_id) {
                                $insert_row[$row_key] = $pdt_id;
                            } else {
                                $insert_row[$row_key] = $row[$row_key];
                            }
                        }

                        if ($row_key == 'product_variation_id') {
                            $pvrt_id = array_key_exists($row[$row_key], $local_remote_id['product_variations']) ? $local_remote_id['product_variations'][$row[$row_key]] : null;
                            if ($pvrt_id) {
                                $insert_row[$row_key] = $pvrt_id;
                            } else {
                                $insert_row[$row_key] = $row[$row_key];
                            }
                        }

                        if ($row_key == 'variation_id') {
                            $vrt_id = array_key_exists($row[$row_key], $local_remote_id['variations']) ? $local_remote_id['variations'][$row[$row_key]] : null;
                            if ($vrt_id) {
                                $insert_row[$row_key] = $vrt_id;
                            } else {
                                $insert_row[$row_key] = $row[$row_key];
                            }
                        }

                        if ($row_key == 'sell_line_id') {
                            $sl_id = array_key_exists($row[$row_key], $local_remote_id['transaction_sell_lines']) ? $local_remote_id['transaction_sell_lines'][$row[$row_key]] : null;
                            if ($sl_id) {
                                $insert_row[$row_key] = $sl_id;
                            } else {
                                $insert_row[$row_key] = $row[$row_key];
                            }
                        }

                        if ($row_key == 'purchase_line_id') {
                            $insert_row[$row_key] = 0;
                        }

                        if ($row_key == 'id') {
                            $table_id_list[$row[$row_key]] = $set_pre_last_id++;
                        }
                    }
                    if (!empty($insert_row)) {
                        $insert_array[] = $insert_row;
                    }
                    $insert_row = array();
                    $row_keys = array();
                }

                $local_remote_id[$table_name] = $table_id_list;

                DB::table($table_name)->insert($insert_array);

                $insert_array = array();
            }
            
            DB::statement("SET foreign_key_checks=1");


            $response['status'] = 201;
            $response['data'] = $this->sync_data();
            $response['details'] = 'Successfully Synced! :)';
            return $response;
        } else {
            $response['status'] = 400;
            $response['details'] = 'Close All register first!';
            return $response;
        }
    }


    /**
     * This Function Process pull up data and send a response with it.
     * @return Response
     */
    private function sync_data()
    {

        $roles = DB::table('roles')->get();
        $response['roles'] = $roles;

        $users = DB::table('users')->get();
        $response['users'] = $users;

        $contacts = DB::table('contacts')->get();
        $response['contacts'] = $contacts;

        $products = DB::table('products')->get();
        $response['products'] = $products;

        $product_variations = DB::table('product_variations')->get();
        $response['product_variations'] = $product_variations;

        $tax_rates = DB::table('tax_rates')->get();
        $response['tax_rates'] = $tax_rates;

        $reference_counts = DB::table('reference_counts')->get();
        $response['reference_counts'] = $reference_counts;

        $variations = DB::table('variations')->get();
        $response['variations'] = $variations;

        $users_contact_acess = DB::table('user_contact_access')->get();
        $response['user_contact_access'] = $users_contact_acess;

        $business = DB::table('business')->get();
        $response['business'] = $business;

        $accounts = DB::table('accounts')->get();
        $response['accounts'] = $accounts;

        $locations = DB::table('business_locations')->get();
        $response['business_locations'] = $locations;

        $variation_location_details = DB::table('variation_location_details')->get();
        $response['variation_location_details'] = $variation_location_details;

        $brands = DB::table('brands')->get();
        $response['brands'] = $brands;

        $categories = DB::table('categories')->get();
        $response['categories'] = $categories;

        $discounts = DB::table('discounts')->get();
        $response['discounts'] = $discounts;

        $model_has_roles = DB::table('model_has_roles')->get();
        $response['model_has_roles'] = $model_has_roles;

        $role_has_permissions = DB::table('role_has_permissions')->get();
        $response['role_has_permissions'] = $role_has_permissions;

        $stock_adjustment_lines = DB::table('stock_adjustment_lines')->get();
        $response['stock_adjustment_lines'] = $stock_adjustment_lines;

        $units = DB::table('units')->get();
        $response['units'] = $units;

        $invoice_schemes = DB::table('invoice_schemes')->get();
        $response['invoice_schemes'] = $invoice_schemes;

        $invoice_layouts = DB::table('invoice_layouts')->get();
        $response['invoice_layouts'] = $invoice_layouts;

        return $response;
    }
}
