<?php

namespace App\Http\Controllers;

use App\Repositories\ContactRepositoryInterface;
use App\Models\CustomField; 
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    protected $contactRepo;

    public function __construct(ContactRepositoryInterface $contactRepo)
    {
        $this->contactRepo = $contactRepo;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $contacts = $this->contactRepo->search(
                $request->search,
                $request->gender
            );
            $customFields = CustomField::all();
            return view('contacts.list', compact('contacts', 'customFields'))->render();
        }

        $customFields = CustomField::all();
        return view('contacts.index', compact('customFields'));
    }

    public function store(StoreContactRequest $request)
    {
        $data = $request->validated();
        $data = $request->all();

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profiles', 'public');
            $data['profile_image'] = $path;
        }

        if ($request->hasFile('additional_file')) {
            $path = $request->file('additional_file')->store('extras', 'public');
            $data['additional_file'] = $path;
        }
        
        $this->contactRepo->create($data);

        return response()->json(['message' => 'Contact added successfully!']);
    }

    public function edit($id)
    {
        $contact = $this->contactRepo->find($id);
        return response()->json($contact);
    }

    public function update(UpdateContactRequest $request, $id)
    {
        $data = $request->all();
        
        $contact = $this->contactRepo->find($id);

        if ($request->hasFile('profile_image')) {
            if ($contact->profile_image) {
                Storage::disk('public')->delete($contact->profile_image);
            }
            $path = $request->file('profile_image')->store('profiles', 'public');
            $data['profile_image'] = $path;
        }
        
        $this->contactRepo->update($id, $data);

        return response()->json(['message' => 'Contact updated successfully!']);
    }

    public function destroy($id)
    {
        $this->contactRepo->delete($id);
        return response()->json(['message' => 'Contact deleted successfully!']);
    }

    public function history($id)
    {
        $history = $this->contactRepo->getMergedHistory($id);
        
        $history->transform(function($item) {
            $item->data = json_decode($item->merged_data, true);
            return $item;
        });

        return view('contacts.history_modal_content', compact('history'))->render();
    }
}