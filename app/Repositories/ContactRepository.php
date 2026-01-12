<?php

namespace App\Repositories;

use App\Models\Contact;
use App\Models\ContactCustomFieldValue;
use App\Models\MergedContact;
use Illuminate\Support\Facades\DB;

class ContactRepository implements ContactRepositoryInterface
{
    public function all()
    {
        return Contact::with('customValues')->orderBy('created_at', 'desc')->get();
    }

    public function find($id)
    {
        return Contact::with('customValues')->findOrFail($id);
    }

    public function create(array $data)
    {
        $contact = Contact::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'gender' => $data['gender'] ?? null,
            'profile_image' => $data['profile_image'] ?? null,
            'additional_file' => $data['additional_file'] ?? null,
        ]);

        if (isset($data['custom_fields'])) {
            foreach ($data['custom_fields'] as $fieldId => $value) {
                if ($value) {
                    ContactCustomFieldValue::create([
                        'contact_id' => $contact->id,
                        'custom_field_id' => $fieldId,
                        'value' => $value
                    ]);
                }
            }
        }

        return $contact;
    }

    public function update($id, array $data)
    {
        $contact = Contact::findOrFail($id);
        
        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'gender' => $data['gender'] ?? null,
        ];
        
        if (isset($data['profile_image'])) {
            $updateData['profile_image'] = $data['profile_image'];
        }

        $contact->update($updateData);

        if (isset($data['custom_fields'])) {
            foreach ($data['custom_fields'] as $fieldId => $value) {
                ContactCustomFieldValue::updateOrCreate(
                    ['contact_id' => $contact->id, 'custom_field_id' => $fieldId],
                    ['value' => $value]
                );
            }
        }

        return $contact;
    }

    public function delete($id)
    {
        $contact = Contact::findOrFail($id);
        return $contact->delete();
    }

    public function restore($id)
    {
        return Contact::withTrashed()->findOrFail($id)->restore();
    }

    public function search($query = null, $gender = null)
    {
        $contacts = Contact::with('customValues');

        if ($query) {
            $contacts->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('email', 'LIKE', "%{$query}%")
                  ->orWhereHas('customValues', function($subQ) use ($query) {
                      $subQ->where('value', 'LIKE', "%{$query}%");
                  });
            });
        }

        if ($gender) {
            $contacts->where('gender', $gender);
        }

        return $contacts->withCount('mergedHistory')->orderBy('created_at', 'desc')->get();
    }
    
    public function forceDelete($id)
    {
        return Contact::withTrashed()->findOrFail($id)->forceDelete();
    }

    public function getByIds(array $ids)
    {
        return Contact::with('customValues.customField')->whereIn('id', $ids)->get();
    }

    public function merge($masterId, $duplicateId)
    {
        $master = $this->find($masterId);
        $duplicate = $this->find($duplicateId);

        MergedContact::create([
            'master_id' => $masterId,
            'merged_id' => $duplicateId,
            'merged_data' => json_encode($duplicate->toArray())
        ]);

        foreach ($duplicate->customValues as $dupVal) {
            $masterHasVal = $master->customValues->where('custom_field_id', $dupVal->custom_field_id)->first();
            
            if (!$masterHasVal) {
                ContactCustomFieldValue::create([
                    'contact_id' => $master->id,
                    'custom_field_id' => $dupVal->custom_field_id,
                    'value' => $dupVal->value
                ]);
            }
        }

        MergedContact::where('master_id', $duplicateId)->update(['master_id' => $masterId]);

        $this->delete($duplicateId);

        return true;
    }

    public function getMergedHistory($id)
    {
        return MergedContact::where('master_id', $id)->orderBy('created_at', 'desc')->get();
    }
}
