<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Réglages de type interrupteur (une case décochée n'est pas envoyée par le navigateur).
     */
    private const BOOLEAN_KEYS = [
        'payment_manual_enabled',
        'payment_kkiapay_enabled',
        'payment_fedapay_enabled',
    ];

    /**
     * Réglages secrets : une valeur vide conserve la valeur existante.
     */
    private const SECRET_KEYS = [
        'kkiapay_private_key',
        'fedapay_secret_key',
        'mail_password',
    ];

    public function index()
    {
        $settings = Setting::pluck('value', 'key')->all();

        return view('admin.pages.settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // Entreprise
            'app_name' => ['nullable', 'string', 'max:120'],
            'app_url' => ['nullable', 'url', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'opening_hours' => ['nullable', 'string', 'max:500'],
            'notification_email' => ['nullable', 'email', 'max:255'],
            'slack_webhook_url' => ['nullable', 'url', 'max:255', 'starts_with:https://hooks.slack.com/'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_twitter' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],

            // SEO
            'seo_site_title' => ['nullable', 'string', 'max:70'],
            'seo_default_description' => ['nullable', 'string', 'max:300'],
            'seo_default_image' => ['nullable', 'string', 'max:255'],

            // Outils de mesure
            'ga_measurement_id' => ['nullable', 'regex:/^G-[A-Z0-9]{4,20}$/'],
            'meta_pixel_id' => ['nullable', 'regex:/^[0-9]{5,20}$/'],
            'tawk_property_id' => ['nullable', 'regex:/^[a-f0-9]{24}$/i'],
            'tawk_widget_id' => ['nullable', 'regex:/^[a-z0-9]{1,30}$/i'],
            'search_console_verification' => ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9_\-]+$/'],

            // Paiements
            'payment_manual_instructions' => ['nullable', 'string', 'max:2000'],
            'kkiapay_public_key' => ['nullable', 'string', 'max:255'],
            'kkiapay_private_key' => ['nullable', 'string', 'max:255'],
            'fedapay_public_key' => ['nullable', 'string', 'max:255'],
            'fedapay_secret_key' => ['nullable', 'string', 'max:255'],

            // SMTP
            'mail_mailer' => ['nullable', 'in:smtp,log,sendmail'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'between:1,65535'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', 'in:tls,ssl'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:255'],
        ]);

        foreach (self::BOOLEAN_KEYS as $key) {
            $data[$key] = $request->boolean($key) ? '1' : '0';
        }

        $before = Setting::pluck('value', 'key')->all();
        $changed = [];

        foreach ($data as $key => $value) {
            if (in_array($key, self::SECRET_KEYS, true) && blank($value)) {
                continue;
            }

            if (($before[$key] ?? null) != $value) {
                $changed[] = $key;
            }

            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if ($changed) {
            activity('reglages')
                ->causedBy($request->user())
                ->withProperties(['keys' => $changed])
                ->event('updated')
                ->log('Réglages modifiés');
        }

        return redirect()->back()->with('success', 'Les réglages ont été enregistrés avec succès.');
    }
}
