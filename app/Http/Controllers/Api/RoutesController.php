<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoutesController extends Controller
{
    public function client(Request $request)
    {
        $uuid = $request->input('uuid');
        $email = $request->input('email');

        return DB::connection('whmcs')
            ->table('tblclients')
            ->where('uuid', $uuid)
            ->where('email', $email)
            ->first();
    }

    public function products(string $clientid)
    {
        return DB::connection('whmcs')
            ->table('tblhosting')
            ->where('userid', $clientid)
            ->get();
    }
}
