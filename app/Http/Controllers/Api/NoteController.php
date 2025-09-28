<?php

namespace App\Http\Controllers\Api;

use App\Models\Tag;
use App\Models\Note;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\NoteResource;
use Illuminate\Support\Facades\Validator;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Get all notes of the logged in user
    // public function index(Request $request)
    // {
    //     $notes = Note::with(['tags', 'attachments'])->where('user_id', $request->user()->id)->latest()->get();

    //     return response()->json([
    //         'status' => 200,
    //         'user' => $request->user(),
    //         'message' => "fetch all notes ",
    //         'notes' => $notes
    //     ]);

    //     // return response()->json($notes);
    // }


    // react side fetch 
    public function index()
    {

        $notes = Note::with(['tags', 'attachments'])->get();

        // if error are occur
        if (!$notes) {
            return response()->json([
                'status' => 404,
                'message' => "No notes found"
            ]);
        }

        // if success
        return response()->json([
            'status' => 200,
            'message' => "fetch all notes",
            'notes' => $notes
        ]);
    }


    // Create a new note
    // public function store(Request $request)
    // {

    //     $valdateData = Validator::make($request->all(), [
    //         'title' => 'required|string|max:255',
    //         'content' => 'nullable|string',
    //     ]);

    //     if($valdateData->fails()){
    //         return response()->json(['message' => $valdateData->errors()], 422);
    //     }

    //     $note = Note::create([
    //         'user_id' => $request->user()->id,
    //         'title' => $request->title,
    //         'content' => $request->content,
    //     ]);

    //     if($note){
    //         return response()->json(['message' => 'Note created successfully'], 201);
    //     }else{
    //         return response()->json(['message' => 'Note not created'], 422);
    //     }


    //     // return response()->json($note, 201);
    // }


    // 
    public function store(Request $request)
    {
        $valdateData = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'tags' => 'nullable|array', // <-- tags validation
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,xlsx|max:8000',
        ]);

        if ($valdateData->fails()) {
            return response()->json(['message' => $valdateData->errors()], 422);
        }

        $note = Note::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'content' => $request->content,
        ]);

        // handle tags (string or array)
        if ($request->has('tags')) {
            $tags = $request->tags;

            // convert string → array
            if (!is_array($tags)) {
                $tags = [$tags];
            }

            $tagIds = [];
            foreach ($tags as $t) {
                $tag = is_numeric($t)
                    ? Tag::find($t)
                    : Tag::firstOrCreate(['name' => trim($t)]);
                if ($tag) $tagIds[] = $tag->id;
            }
            $note->tags()->sync($tagIds);
        }




        // handle attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                // custom folder in /public/files/
                $filename = time() . '_' . $file->getClientOriginalName();
                $destination = public_path('files');

                // move file manually
                $file->move($destination, $filename);

                // save path in DB (relative for URL)
                $note->attachments()->create([
                    'file_path' => 'files/' . $filename,
                    'file_type' => $file->getClientMimeType(),
                ]);
            }
        }

        if (!$note) {
            return response()->json(['message' => 'Note not created'], 422);
        }

        return response()->json([
            'user' => $request->user(),
            'message' => 'Note created successfully',
            // 'note' => $note->load('tags') // <-- return tags with note
            // 'note' => new NoteResource($note->load('tags'))
            'note'    => new NoteResource($note->load(['tags', 'attachments']))
        ], 201);
    }


    // Show single note
    // public function show(Request $request, $id)
    // {
    //     $note = Note::where('user_id', $request->user()->id)->findOrFail($id);

    //     return response()->json([
    //         'note' => $note,
    //     ]);
    // }


    public function show(Request $request, $id)
    {
        $note = Note::where('user_id', $request->user()->id)
            ->with(['tags', 'attachments']) // load tags
            ->findOrFail($id);

        return response()->json([
            'message' => "single note fetch successfully",
            'note' => $note,
        ]);
    }


    // Update note
    // public function update(Request $request, $id)
    // {
    //     // $request->validate([
    //     //     'title' => 'sometimes|string|max:255',
    //     //     'content' => 'nullable|string',
    //     // ]);

    //     $validateData = Validator::make($request->all(), [
    //         'title' => 'sometimes|string|max:255',
    //         'content' => 'nullable|string',
    //     ]);

    //     if($validateData->fails()){
    //         return response()->json(['message' => $validateData->errors()], 422);
    //     }

    //     $note = Note::where('user_id', $request->user()->id)->findOrFail($id);

    //     // 


    //     $note->update($request->only('title', 'content'));

    //     return response()->json($note);
    // }

    public function update(Request $request, $id)
    {
        $validateData = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'content' => 'nullable|string',
            'tags' => 'nullable|array',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,xlsx|max:8000',
        ]);

        if ($validateData->fails()) {
            return response()->json(['message' => $validateData->errors()], 422);
        }

        $note = Note::where('user_id', $request->user()->id)->findOrFail($id);
        $note->update($request->only('title', 'content'));

        // yahan tags ka code
        // handle tags (string or array)
        if ($request->has('tags')) {
            $tags = $request->tags;

            if (!is_array($tags)) {
                $tags = [$tags];
            }

            $tagIds = [];
            foreach ($tags as $t) {
                $tag = is_numeric($t)
                    ? Tag::find($t)
                    : Tag::firstOrCreate(['name' => trim($t)]);
                if ($tag) $tagIds[] = $tag->id;
            }
            $note->tags()->sync($tagIds);
        }

        // attachment table data
        // handle attachments (replace old files)
        if ($request->hasFile('attachments')) {
            // 1. Delete old files from folder + DB
            foreach ($note->attachments as $attachment) {
                $filePath = public_path($attachment->file_path);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $attachment->delete();
            }

            // 2. Save new files
            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $destination = public_path('files');
                $file->move($destination, $filename);

                $note->attachments()->create([
                    'file_path' => 'files/' . $filename,
                    'file_type' => $file->getClientMimeType(),
                ]);
            }
        }

        return response()->json([
            'message' => 'Note updated successfully',
            // 'note' => $note->load('tags')
            'note'    => new NoteResource($note->load(['tags', 'attachments']))
        ]);
    }


    // Delete note
    // public function destroy(Request $request, $id)
    // {
    //     $note = Note::where('user_id', $request->user()->id)
    //         ->with('attachments')
    //         ->findOrFail($id);

    //     // // Delete attachments from folder + DB
    //     // foreach ($note->attachments as $attachment) {
    //     //     $filePath = public_path($attachment->file_path);
    //     //     if (file_exists($filePath)) {
    //     //         unlink($filePath);
    //     //     }
    //     //     $attachment->delete();
    //     // }

    //     // Delete the note
    //     $note->delete();

    //     return response()->json(['message' => 'Note deleted successfully']);
    // }


    function destroy($id)
    {
        $note = Note::findOrFail($id);
        $note->delete(); // 👈 ye ab soft delete karega

        return response()->json([
            'status' => 200,
            'message' => 'Note moved to trash'
        ]);
    }

    // Restore a deleted note
    public function restore($id)
    {
        $note = Note::withTrashed()->findOrFail($id);
        $note->restore();

        return response()->json([
            'status' => 200,
            'message' => 'Note restored successfully',
            'note' => $note
        ]);
    }

    // Permanently delete a note
    public function forceDelete($id)
    {
        $note = Note::withTrashed()->findOrFail($id);

        // Purani file delete karo
        foreach ($note->attachments as $attachment) {
            if (file_exists(public_path($attachment->file_path))) {
                unlink(public_path($attachment->file_path));
            }
        }

        $note->forceDelete();

        return response()->json([
            'status' => 200,
            'message' => 'Note permanently deleted'
        ]);
    }
}
