<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization is handled by the 'role:Surveyor' middleware on the route.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $predefinedMaterials = [
            "Membrane Bakar",
            "Coating Cementitious",
            "Screed Mortar",
            "Epoxy Injection",
            "PU Grouting",
        ];

        return [
            // Step 1
            'project_name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'client_address' => 'required|string|max:1000',

            // Step 2
            'visit_date' => 'required|date',
            'client_pic' => 'required|string|max:255',
            'initial_notes' => 'nullable|string',
            'photos' => 'required|array|min:1',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',

            // Step 3
            'volume_items' => 'required|array|min:1',
            'volume_items.*.description' => 'required|string|max:255',
            'volume_items.*.length' => 'required|numeric|min:0',
            'volume_items.*.width' => 'required|numeric|min:0',
            'volume_items.*.material_name' => ['required', 'string', Rule::in($predefinedMaterials)],

            // Hidden field to determine action
            'action' => 'required|string|in:draft,submit',
        ];
    }
}
