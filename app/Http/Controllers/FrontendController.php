<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontendController extends Controller {
    public function index() {
        return view( 'frontend.index' );
    }

    public function blog() {
        $blogs = DB::table( 'blogs' )->orderBy( 'id', 'desc' )->where("deleted_at", 0)->get();
        // dd( $blogs );
        return view( 'frontend.blog', compact( 'blogs' ) );
    }
}
