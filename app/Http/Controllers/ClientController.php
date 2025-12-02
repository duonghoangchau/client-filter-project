<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
public function index(Request $request)
{
    $fieldTypes = [
        'ticket_type' => 'select',
        'events'      => 'multichoice', // JSON array
        'gender'      => 'radio',
    ];

    // 1) Build filters
    $filters = [];
    foreach ($fieldTypes as $field => $type) {
        if (!in_array($type, ['select','multichoice','radio'])) continue;

        if ($type === 'multichoice') {
            $values = Client::whereNotNull($field)
                ->pluck($field)             // JSON strings
                ->flatMap(fn ($json) => (array) json_decode($json, true))
                ->filter()
                ->unique()
                ->values();
        } else {
            $values = Client::whereNotNull($field)
                ->distinct()
                ->orderBy($field)
                ->pluck($field);
        }

        $filters[$field] = [
            'type'   => $type,
            'values' => $values,
        ];
    }

    // 2) Build query
    $query = Client::query();

    foreach ($fieldTypes as $field => $type) {
        $selected = $request->input($field, []);

        if (!is_array($selected) || empty($selected)) continue;

        // sanitize: chỉ giữ giá trị có trong filters
        if (isset($filters[$field])) {
            $allowed = collect($filters[$field]['values'])->all();
            $selected = array_values(array_intersect($selected, $allowed));
        }
        if (empty($selected)) continue;

        if ($type === 'multichoice') {
            // Cách 1 (phổ thông): OR nhiều whereJsonContains
            $query->where(function ($q) use ($field, $selected) {
                foreach ($selected as $v) {
                    $q->orWhereJsonContains($field, $v);
                }
            });

            // Cách 2 (nếu MySQL >= 8.0.17): JSON_OVERLAPS
            // $query->whereRaw('JSON_OVERLAPS(`'.$field.'`, CAST(? AS JSON))', [json_encode($selected)]);
        } else {
            $query->whereIn($field, $selected);
        }
    }

    $clients = $query->paginate(20)->appends($request->query());

    return view('clients.index', compact('clients','filters'));
}

}