<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Support\LeadTypes;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    /**
     * Change le statut de traitement d'une demande.
     */
    public function updateStatus(Request $request, string $type, int $id)
    {
        $config = LeadTypes::get($type);

        $data = $request->validate([
            'status' => ['required', Rule::enum(LeadStatus::class)],
        ]);

        $lead = $config['model']::findOrFail($id);
        $lead->changeStatus(LeadStatus::from($data['status']));

        return back()->with('success', 'Statut mis à jour : ' . $lead->status->label() . '.');
    }

    /**
     * Export CSV des demandes (filtré par statut si ?status= est fourni).
     */
    public function export(Request $request, string $type)
    {
        $config = LeadTypes::get($type);
        $columns = $config['columns'];

        $rows = (function () use ($config, $columns, $request) {
            $query = $config['model']::query()->withStatus($request->query('status'))->orderByDesc('created_at');

            foreach ($query->lazyById(500) as $lead) {
                yield array_map(fn ($resolver) => $resolver($lead), array_values($columns));
            }
        })();

        return LeadTypes::streamCsv(
            $type . '-' . now()->format('Y-m-d') . '.csv',
            array_keys($columns),
            $rows
        );
    }
}
