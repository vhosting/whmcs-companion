<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoutesController extends Controller
{
    public function client(Request $request)
    {
        $request->validate([
            'uuid' => 'required|string',
            'email' => 'required|string',
        ]);

        $uuid = $request->input('uuid');
        $email = $request->input('email');

        $user = DB::connection('whmcs')
            ->table('tblclients')
            ->where('uuid', $uuid)
            ->where('email', $email)
            ->first();

        if ($user === null) {
            return response()->json(['error' => 'Client not found'], 404);
        }

        return $user;
    }

    public function clientById(string $id)
    {
        $user = DB::connection('whmcs')
            ->table('tblclients')
            ->where('id', $id)
            ->first();

        if ($user === null) {
            return response()->json(['error' => 'Client not found'], 404);
        }

        return $user;
    }

    public function products(string $clientid)
    {
        return DB::connection('whmcs')
            ->table('tblhosting')
            ->where('userid', $clientid)
            ->get();
    }

    public function product(string $serviceId)
    {
        $product = DB::connection('whmcs')
            ->table('tblhosting')
            ->where('id', $serviceId)
            ->first();

        if ($product === null) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        return $product;
    }
}
