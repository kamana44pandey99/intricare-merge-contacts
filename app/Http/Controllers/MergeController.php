<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\ContactRepositoryInterface;
use Illuminate\Support\Facades\DB;

class MergeController extends Controller
{
    protected $contactRepo;

    public function __construct(ContactRepositoryInterface $contactRepo)
    {
        $this->contactRepo = $contactRepo;
    }

    public function selectMaster(Request $request)
    {
        $ids = $request->ids;
        if (count($ids) != 2) {
            return response()->json(['message' => 'Select exactly 2 contacts'], 400);
        }

        $contacts = $this->contactRepo->getByIds($ids);
        
        if ($contacts->count() != 2) {
            return response()->json(['message' => 'Contacts not found'], 404);
        }

        return view('contacts.merge_modal', compact('contacts'));
    }

    public function merge(Request $request) 
    {
        $masterId = $request->master_id;
        $duplicateId = $request->duplicate_id;

        DB::beginTransaction();
        try {
            $this->contactRepo->merge($masterId, $duplicateId);
            
            DB::commit();
            return response()->json(['message' => 'Contacts merged successfully!']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Merge failed: ' . $e->getMessage()], 500);
        }
    }
}
