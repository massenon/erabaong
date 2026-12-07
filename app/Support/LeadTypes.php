<?php

namespace App\Support;

use App\Models\ContactMessage;
use App\Models\GuidanceRequest;
use App\Models\Initiation;
use App\Models\NewsletterSubscriber;
use App\Models\VisitRequest;
use Illuminate\Database\Eloquent\Model;

/**
 * Registre des types de demandes gérés dans l'administration (statuts + export CSV).
 */
class LeadTypes
{
    /**
     * @return array<string, array{model: class-string<Model>, label: string, columns: array<string, \Closure>}>
     */
    public static function all(): array
    {
        $date = fn (Model $m) => $m->created_at?->format('d/m/Y H:i');
        $status = fn (Model $m) => $m->status?->label();
        $handled = fn (Model $m) => $m->handled_at?->format('d/m/Y H:i');

        return [
            'contacts' => [
                'model' => ContactMessage::class,
                'label' => 'Messages de contact',
                'columns' => [
                    'Date' => $date,
                    'Nom' => fn ($m) => $m->name,
                    'Email' => fn ($m) => $m->email,
                    'Téléphone' => fn ($m) => $m->phone,
                    'Sujet' => fn ($m) => $m->subject,
                    'Message' => fn ($m) => $m->message,
                    'Page d\'origine' => fn ($m) => $m->source_url,
                    'Statut' => $status,
                    'Traité le' => $handled,
                ],
            ],
            'initiations' => [
                'model' => Initiation::class,
                'label' => 'Demandes d\'initiation',
                'columns' => [
                    'Date' => $date,
                    'Prénom' => fn ($m) => $m->first_name,
                    'Nom' => fn ($m) => $m->last_name,
                    'Email' => fn ($m) => $m->email,
                    'Téléphone' => fn ($m) => $m->phone,
                    'Quête' => fn ($m) => $m->quest,
                    'Message' => fn ($m) => $m->message,
                    'Statut' => $status,
                    'Traité le' => $handled,
                ],
            ],
            'guidance' => [
                'model' => GuidanceRequest::class,
                'label' => 'Demandes de guidance',
                'columns' => [
                    'Date' => $date,
                    'Nom' => fn ($m) => $m->name,
                    'Email' => fn ($m) => $m->email,
                    'Téléphone' => fn ($m) => $m->phone,
                    'Service' => fn ($m) => $m->service_type,
                    'Message' => fn ($m) => $m->message,
                    'Statut' => $status,
                    'Traité le' => $handled,
                ],
            ],
            'visits' => [
                'model' => VisitRequest::class,
                'label' => 'Demandes de visite',
                'columns' => [
                    'Date' => $date,
                    'Nom' => fn ($m) => $m->name,
                    'Email' => fn ($m) => $m->email,
                    'Téléphone' => fn ($m) => $m->phone,
                    'Nombre de personnes' => fn ($m) => $m->person_count,
                    'Type de visite' => fn ($m) => $m->visit_type,
                    'Date souhaitée' => fn ($m) => $m->visit_date,
                    'Statut' => $status,
                    'Traité le' => $handled,
                ],
            ],
        ];
    }

    public static function get(string $type): array
    {
        $types = self::all();

        abort_unless(isset($types[$type]), 404);

        return $types[$type];
    }

    /**
     * Prépare une cellule CSV : neutralise les formules (injection CSV dans Excel/LibreOffice).
     */
    public static function csvCell(mixed $value): string
    {
        $value = trim((string) $value);

        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }

    /**
     * Écrit un CSV (UTF-8 avec BOM, séparateur « ; ») lisible directement dans Excel.
     *
     * @param  iterable<int, array<int, mixed>>  $rows
     * @param  array<int, string>  $headers
     */
    public static function streamCsv(string $filename, array $headers, iterable $rows)
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers, ';');

            foreach ($rows as $row) {
                fputcsv($out, array_map([self::class, 'csvCell'], $row), ';');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
