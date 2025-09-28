<?php

namespace App\Http\Controllers\Api;

use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
    {
        $tags = Tag::all();

        return response()->json([
            'status' => true,
              'message'=>'Tags retrieved successfully',
            'data'=>[
                'tags'=>$tags
            ]
          
        ], 200);
        // return response()->json(Tag::all());
    }

    public function store(Request $request)
    {
        $valideData = Validator::make($request->all(), [
            'name' => 'required|string|max:50|unique:tags'
        ]);

        if($valideData->fails()){
            return response()->json(['error'=>$valideData->errors()], 422);
        }

        $tags = Tag::create(['name'=>$request->name]);

        if($tags){
            return response()->json([
                'status' => true,
                'message'=>'Tag created successfully',
                'data'=>[
                    'tag'=>$tags
                ]
    
            ], 201);
        }else{
            return response()->json([
                'status' => false,
                'message'=>'Tag not created',
                'data'=>null
    
            ], 500);
        }


        // $request->validate(['name'=>'required|string|max:50|unique:tags']);
        // $tag = Tag::create(['name'=>$request->name]);
        // return response()->json($tag, 201);
    }

   

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //single record fetch
        $tag = Tag::findOrFail($id);
        
        return response()->json([
            'status' => true,
            'message'=>'Tag retrieved successfully',
            'data'=>[
                'tag'=>$tag
            ]

        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //validation
        $valideData = Validator::make($request->all(), [
            'name' => 'required|string|max:50|unique:tags'
        ]);

        if($valideData->fails()){
            return response()->json(['error'=>$valideData->errors()], 422);
        }

        //update
        $tag = Tag::findOrFail($id);
        $tag->update(['name'=>$request->name]);

        //
        if($tag){
            return response()->json([
                'status' => true,
                'message'=>'Tag updated successfully',
                'data'=>[
                    'tag'=>$tag
                ]

            ], 200);
        }else{
            return response()->json([
                'status' => false,
                'message'=>'Tag not updated',
                'data'=>null

            ], 500);
        }


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->notes()->detach();
        $tag->delete();
        return response()->json([
            'status' => true,
            'message'=>'Tag deleted successfully',
            'data'=>null

        ], 200);


        // $tag = Tag::findOrFail($id);
        // $tag->notes()->detach();
        // $tag->delete();
        // return response()->json(['message'=>'Tag deleted']);
    }
}
