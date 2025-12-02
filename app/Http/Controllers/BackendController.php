<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackendController extends Controller {
    //

    public function index() {
        $post_data = DB::table( 'blogs' )->orderBy( 'id', 'desc' )->where( 'deleted_at', 0 )->get();
        $trash_post_collections = DB::table( 'blogs' )->where( 'deleted_at', 1 )->get()->count();
        // dd( $post_data );
        return view( 'backend.table', compact( 'post_data', "trash_post_collections" ) );
    }

    public function create() {
        return view( 'backend.form' );
    }

    public function store( Request $request ) {
        $title = $request->title;
        $content = $request->post_content;

        if ( $request->hasFile( 'image' ) ) {
            // unique name generate
            $image_name = time(). rand(). '.' . $request->image->extension();
            // store into our public/uploads/posts.
            $request->image->move( public_path( 'uploads/posts/' ), $image_name );
        }
        //elqouent query
        DB::table( 'blogs' )->insert( [
            'title' =>  $title,
            'content' => $content,
            'images' => $image_name,
            'created_at'=> now()
        ] );

        return redirect()->route('backend.index')->with( 'msg', 'Post Added Success' );

    }

    public function single( $id ) {
        //elqouent query
        $single_post = DB::table( 'blogs' )->where( 'id', $id )->first();
        return view( 'backend.singlePost', compact( 'single_post' ) );

    }

    public function trash( $id ) {
        $single_post = DB::table( 'blogs' )->where( 'id', $id )->first();
        //elqouent query
        DB::table( 'blogs' )->where( 'id', $id )->update( [
            'deleted_at' => 1
        ] );

        return redirect( 'admin/' )->with( 'msg', 'Data Trash Success' );
    }

    public function restore($id){
        $single_post = DB::table( 'blogs' )->where( 'id', $id )->first();
        //elqouent query
        DB::table( 'blogs' )->where( 'id', $id )->update( [
            'deleted_at' => 0
        ] );

        return redirect( 'admin/' )->with( 'msg', 'Data Restore Success' );
    }

    public function trashPage() {
        //elqouent query
        $trash_data = DB::table( 'blogs' )->orderBy( 'id', 'desc' )->where( 'deleted_at', 1 )->get();
        return view( 'backend.trash', compact( 'trash_data' ) );

    }

    public function destroy( $id ) {
        $single_post = DB::table( 'blogs' )->where( 'id', $id )->first();

        if ( $single_post->images
        && file_exists( public_path( 'uploads/posts/'. $single_post->images ) ) ) {
            unlink( public_path( 'uploads/posts/'. $single_post->images ) );
        }
        //elqouent query
        DB::table( 'blogs' )->where( 'id', $id )->delete();

        return back()->with( 'msg', 'Data Deleted Success' );

    }

    public function edit( $id ) {
        //elqouent query
        $edit_data = DB::table( 'blogs' )->where( 'id', $id )->get()[ 0 ];
        // dd( $edit_data );
        return view( 'backend.edit', compact( 'edit_data' ) );

    }

    public function update( Request $request, $id ) {
        $title = $request->title;
        $content = $request->post_content;
        $image_name = '';
        $old_image = $request->old_image;

        if ( $request->hasFile( 'new_image' ) ) {
            // unique name generate
            $image_name = time(). rand(). '.' . $request->new_image->extension();
            // store into our public/uploads/posts.
            $request->new_image->move( public_path( 'uploads/posts/' ), $image_name );
            unlink( public_path( 'uploads/posts/' . $old_image ) );
        }
        $update_image = $image_name ? $image_name:$old_image;
        //elqouent query
        DB::table( 'blogs' )->where( 'id', $id )->update( [
            'title' =>  $title,
            'content' => $content,
            'images' => $update_image,
            'updated_at'=> now()
        ] );

        return redirect()->route("backend.index")->with( 'msg', 'Post Updated Success' );

    }

    /**
     * search method
     */
    public function search(Request $data){
        $search_data = $data->search;
        $result_data = Blog::latest()->where("title", "LIKE", "%".$search_data."%")->orWhere("content", "LIKE", "%". $search_data."%")->get();
        // dd($result_data);
        return view('backend.search', compact("result_data"));

    }

}
