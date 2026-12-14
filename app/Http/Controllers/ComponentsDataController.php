<?php

namespace App\Http\Controllers;

use App\Models\ComponentsData;
use Illuminate\Http\Request;

class ComponentsDataController extends Controller
{
    public function aauth_users_email_value_exist(Request $request)
    {
        return (new ComponentsData())->aauth_users_email_value_exist($request);
    }

    public function aauth_users_username_value_exist(Request $request)
    {
        return (new ComponentsData())->aauth_users_username_value_exist($request);
    }

    public function user_role_id_option_list(Request $request)
    {
        return (new ComponentsData())->user_role_id_option_list($request);
    }

    public function id_wilayah_option_list(Request $request)
    {
        return (new ComponentsData())->id_wilayah_option_list($request);
    }

    public function status_option_list(Request $request)
    {
        return (new ComponentsData())->status_option_list($request);
    }

    public function category_option_list(Request $request)
    {
        return (new ComponentsData())->category_option_list($request);
    }

    public function indikator_master_id_option_list(Request $request)
    {
        return (new ComponentsData())->indikator_master_id_option_list($request);
    }

    public function id_jenis_ikan_option_list(Request $request)
    {
        return (new ComponentsData())->id_jenis_ikan_option_list($request);
    }

    public function id_jenis_option_list(Request $request)
    {
        return (new ComponentsData())->id_jenis_option_list($request);
    }

    public function id_jenis_hewan_option_list(Request $request)
    {
        return (new ComponentsData())->id_jenis_hewan_option_list($request);
    }

    public function profil_id_jenis_option_list(Request $request)
    {
        return (new ComponentsData())->profil_id_jenis_option_list($request);
    }

    public function bidang_option_list(Request $request)
    {
        return (new ComponentsData())->bidang_option_list($request);
    }

    public function getcount_kiosdaging(Request $request)
    {
        return (new ComponentsData())->getcount_kiosdaging($request);
    }

    public function id_wilayah_option_list_2(Request $request)
    {
        return (new ComponentsData())->id_wilayah_option_list_2($request);
    }

    public function barchart_newchart3(Request $request)
    {
        return (new ComponentsData())->barchart_newchart3($request);
    }

    public function getcount_peternak(Request $request)
    {
        return (new ComponentsData())->getcount_peternak($request);
    }

    public function getcount_totalproduksi(Request $request)
    {
        return (new ComponentsData())->getcount_totalproduksi($request);
    }

    public function barchart_jumlahpeternakberdasarjenis(Request $request)
    {
        return (new ComponentsData())->barchart_jumlahpeternakberdasarjenis($request);
    }

    public function barchart_jumlahpeternakberdasarkelurahan(Request $request)
    {
        return (new ComponentsData())->barchart_jumlahpeternakberdasarkelurahan($request);
    }

    public function getcount_jumlahdatapoultry(Request $request)
    {
        return (new ComponentsData())->getcount_jumlahdatapoultry($request);
    }

    public function barchart_jumlahperkelurahan(Request $request)
    {
        return (new ComponentsData())->barchart_jumlahperkelurahan($request);
    }
}
