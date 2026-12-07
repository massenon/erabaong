@extends('admin.layouts.app')
@section('title', 'Réglages du Site')

@section('content')
<div class="container-fluid">
    <div class="py-3">
        <h2 class="fs-18 fw-semibold m-0">Réglages Généraux</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">Veuillez corriger les erreurs.</div>
    @endif

    <form action="{{ route('admin.settings.store') }}" method="POST">
        @csrf
        <div class="row">
            {{-- COLONNE DE GAUCHE : INFOS GÉNÉRALES --}}
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title mb-4 fs-16">Informations Générales</h3>
                        
                        <div class="mb-3">
                            <label for="app_name" class="form-label">Nom du Site</label>
                            <input type="text" class="form-control" id="app_name" name="app_name" value="{{ $settings['app_name'] ?? config('app.name') }}">
                        </div>
                        <div class="mb-3">
                            <label for="app_url" class="form-label">URL du Site</label>
                            <input type="text" class="form-control" id="app_url" name="app_url" value="{{ $settings['app_url'] ?? config('app.url') }}" placeholder="https://erabaong.com">
                        </div>
                        <div class="mb-3">
                            <label for="contact_email" class="form-label">Email de Contact Principal</label>
                            <input type="email" class="form-control" id="contact_email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label for="contact_phone" class="form-label">Numéro de Téléphone Principal</label>
                            <input type="text" class="form-control" id="contact_phone" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label for="contact_address" class="form-label">Adresse Physique</label>
                            <textarea name="contact_address" id="contact_address" class="form-control" rows="2">{{ $settings['contact_address'] ?? '' }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="opening_hours" class="form-label">Horaires d'ouverture</label>
                            <textarea name="opening_hours" id="opening_hours" class="form-control" rows="3" placeholder="Lun - Ven : 9h - 17h">{{ $settings['opening_hours'] ?? '' }}</textarea>
                            <div class="form-text">Affichés dans le pied de page du site.</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title mb-4 fs-16">Réseaux Sociaux</h3>
                        <div class="mb-3">
                            <label for="social_facebook" class="form-label">Lien Facebook</label>
                            <input type="url" class="form-control" id="social_facebook" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}" placeholder="https://facebook.com/eraba">
                        </div>
                        <div class="mb-3">
                            <label for="social_twitter" class="form-label">Lien Twitter / X</label>
                            <input type="url" class="form-control" id="social_twitter" name="social_twitter" value="{{ $settings['social_twitter'] ?? '' }}" placeholder="https://x.com/eraba">
                        </div>
                        <div class="mb-3">
                            <label for="social_youtube" class="form-label">Lien YouTube</label>
                            <input type="url" class="form-control" id="social_youtube" name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}" placeholder="https://youtube.com/eraba">
                        </div>
                        {{-- Vous pouvez ajouter d'autres réseaux ici (Instagram, LinkedIn, etc.) --}}
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title mb-4 fs-16">Référencement (SEO)</h3>
                        <div class="mb-3">
                            <label for="seo_site_title" class="form-label">Titre du site (suffixe des balises &lt;title&gt;)</label>
                            <input type="text" class="form-control" id="seo_site_title" name="seo_site_title" maxlength="70" value="{{ $settings['seo_site_title'] ?? '' }}" placeholder="ERABA">
                        </div>
                        <div class="mb-3">
                            <label for="seo_default_description" class="form-label">Meta description par défaut</label>
                            <textarea name="seo_default_description" id="seo_default_description" class="form-control" rows="3" maxlength="300">{{ $settings['seo_default_description'] ?? '' }}</textarea>
                            <div class="form-text">Utilisée quand une page n'a pas de description propre (150 à 160 caractères recommandés).</div>
                        </div>
                        <div class="mb-3">
                            <label for="seo_default_image" class="form-label">Image de partage par défaut (Open Graph)</label>
                            <input type="text" class="form-control" id="seo_default_image" name="seo_default_image" value="{{ $settings['seo_default_image'] ?? '' }}" placeholder="assets/images/eraba-og.jpg">
                            <div class="form-text">Chemin relatif à /public. Format conseillé : 1200 × 630 px.</div>
                        </div>
                        <p class="mb-0 text-muted">Plan du site : <a href="{{ url('/sitemap.xml') }}" target="_blank" rel="noopener">{{ url('/sitemap.xml') }}</a> (généré automatiquement).</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title mb-4 fs-16">Alertes de nouveaux formulaires</h3>
                        <div class="mb-3">
                            <label for="notification_email" class="form-label">E-mail destinataire des alertes</label>
                            <input type="email" class="form-control" id="notification_email" name="notification_email" value="{{ $settings['notification_email'] ?? '' }}" placeholder="contact@erabaong.com">
                            <div class="form-text">Reçoit un e-mail à chaque contact, initiation, guidance ou demande de visite.</div>
                        </div>
                        <div class="mb-0">
                            <label for="slack_webhook_url" class="form-label">Webhook Slack (facultatif)</label>
                            <input type="url" class="form-control" id="slack_webhook_url" name="slack_webhook_url" value="{{ $settings['slack_webhook_url'] ?? '' }}" placeholder="https://hooks.slack.com/services/...">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title mb-4 fs-16">Outils de mesure</h3>
                        <div class="mb-3">
                            <label for="ga_measurement_id" class="form-label">Google Analytics 4 (ID de mesure)</label>
                            <input type="text" class="form-control" id="ga_measurement_id" name="ga_measurement_id" value="{{ $settings['ga_measurement_id'] ?? '' }}" placeholder="G-XXXXXXXXXX">
                        </div>
                        <div class="mb-3">
                            <label for="meta_pixel_id" class="form-label">Pixel Meta (ID)</label>
                            <input type="text" class="form-control" id="meta_pixel_id" name="meta_pixel_id" value="{{ $settings['meta_pixel_id'] ?? '' }}" placeholder="1234567890">
                        </div>
                        <div class="mb-3">
                            <label for="tawk_property_id" class="form-label">Chat en direct Tawk.to : identifiant de propriété</label>
                            <input type="text" class="form-control" id="tawk_property_id" name="tawk_property_id" value="{{ $settings['tawk_property_id'] ?? '' }}" placeholder="24 caractères (Tawk.to > Administration > Chat Widget)">
                            <label for="tawk_widget_id" class="form-label mt-2">Identifiant du widget</label>
                            <input type="text" class="form-control" id="tawk_widget_id" name="tawk_widget_id" value="{{ $settings['tawk_widget_id'] ?? '' }}" placeholder="default">
                            <div class="form-text">Gratuit. Le chat n'apparaît qu'après acceptation des cookies ; chaque conversation ouverte est comptée dans le tableau de bord.</div>
                        </div>
                        <div class="mb-0">
                            <label for="search_console_verification" class="form-label">Google Search Console (code de vérification)</label>
                            <input type="text" class="form-control" id="search_console_verification" name="search_console_verification" value="{{ $settings['search_console_verification'] ?? '' }}">
                            <div class="form-text">Valeur de l'attribut <code>content</code> de la balise <code>google-site-verification</code>.</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- COLONNE DE DROITE : PAIEMENTS & SMTP --}}
            <div class="col-lg-6">
                <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.settings.store') }}" method="POST">
                @csrf
                <h3 class="card-title mb-4 fs-16">Moyens de Paiement</h3>

                {{-- PAIEMENT MANUEL --}}
                <div class="row mb-3 align-items-center">
                    <div class="col-md-3">
                        <label for="payment_manual_enabled" class="form-label fw-semibold">Paiement Manuel</label>
                    </div>
                    <div class="col-md-9">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="payment_manual_enabled" name="payment_manual_enabled" value="1" 
                                {{-- On vérifie si la valeur est '1' dans les réglages pour cocher la case --}}
                                @if(isset($settings['payment_manual_enabled']) && $settings['payment_manual_enabled'] == '1') checked @endif>
                            <label class="form-check-label" for="payment_manual_enabled">Activer le paiement manuel (virement, etc.)</label>
                        </div>
                        <textarea name="payment_manual_instructions" class="form-control mt-2" rows="3" placeholder="Affichez ici les instructions pour le paiement manuel (ex: numéro de compte, contact à joindre...).">{{ $settings['payment_manual_instructions'] ?? '' }}</textarea>
                    </div>
                </div>
                <hr>

                {{-- KKIAPAY --}}
                <div class="row mb-3 align-items-center">
                    <div class="col-md-3">
                        <label for="payment_kkiapay_enabled" class="form-label fw-semibold">KkiaPay</label>
                    </div>
                    <div class="col-md-9">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="payment_kkiapay_enabled" name="payment_kkiapay_enabled" value="1"
                                @if(isset($settings['payment_kkiapay_enabled']) && $settings['payment_kkiapay_enabled'] == '1') checked @endif>
                            <label class="form-check-label" for="payment_kkiapay_enabled">Activer KkiaPay</label>
                        </div>
                        <div class="mb-2">
                            <label for="kkiapay_public_key" class="form-label">Clé Publique KkiaPay</label>
                            <input type="text" class="form-control" id="kkiapay_public_key" name="kkiapay_public_key" value="{{ $settings['kkiapay_public_key'] ?? '' }}">
                        </div>
                        <div>
                            <label for="kkiapay_private_key" class="form-label">Clé Privée KkiaPay</label>
                            <input type="text" class="form-control" id="kkiapay_private_key" name="kkiapay_private_key" value="{{ $settings['kkiapay_private_key'] ?? '' }}">
                        </div>
                    </div>
                </div>
                <hr>

                {{-- FEDAPAY --}}
                <div class="row mb-3 align-items-center">
                    <div class="col-md-3">
                        <label for="payment_fedapay_enabled" class="form-label fw-semibold">FedaPay</label>
                    </div>
                    <div class="col-md-9">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="payment_fedapay_enabled" name="payment_fedapay_enabled" value="1"
                                @if(isset($settings['payment_fedapay_enabled']) && $settings['payment_fedapay_enabled'] == '1') checked @endif>
                            <label class="form-check-label" for="payment_fedapay_enabled">Activer FedaPay</label>
                        </div>
                        <div class="mb-2">
                            <label for="fedapay_public_key" class="form-label">Clé Publique FedaPay</label>
                            <input type="text" class="form-control" id="fedapay_public_key" name="fedapay_public_key" value="{{ $settings['fedapay_public_key'] ?? '' }}">
                        </div>
                        <div>
                            <label for="fedapay_secret_key" class="form-label">Clé Secrète FedaPay</label>
                            <input type="text" class="form-control" id="fedapay_secret_key" name="fedapay_secret_key" value="{{ $settings['fedapay_secret_key'] ?? '' }}">
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
                
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title mb-4 fs-16">Configuration SMTP (Envoi d'e-mails)</h3>
                        <p class="text-muted">Ces valeurs surchargent celles du fichier `.env`. Modifiez avec précaution.</p>
                        <div class="mb-3"><label for="mail_mailer" class="form-label">Mailer</label><input type="text" class="form-control" id="mail_mailer" name="mail_mailer" value="{{ $settings['mail_mailer'] ?? config('mail.default') }}" placeholder="smtp"></div>
                        <div class="mb-3"><label for="mail_host" class="form-label">Hôte SMTP</label><input type="text" class="form-control" id="mail_host" name="mail_host" value="{{ $settings['mail_host'] ?? config('mail.mailers.smtp.host') }}"></div>
                        <div class="mb-3"><label for="mail_port" class="form-label">Port SMTP</label><input type="text" class="form-control" id="mail_port" name="mail_port" value="{{ $settings['mail_port'] ?? config('mail.mailers.smtp.port') }}"></div>
                        <div class="mb-3"><label for="mail_username" class="form-label">Nom d'utilisateur SMTP</label><input type="text" class="form-control" id="mail_username" name="mail_username" value="{{ $settings['mail_username'] ?? config('mail.mailers.smtp.username') }}"></div>
                        <div class="mb-3"><label for="mail_password" class="form-label">Mot de passe SMTP</label><input type="password" class="form-control" id="mail_password" name="mail_password" value="{{ $settings['mail_password'] ?? config('mail.mailers.smtp.password') }}"></div>
                        <div class="mb-3"><label for="mail_encryption" class="form-label">Chiffrement</label><input type="text" class="form-control" id="mail_encryption" name="mail_encryption" value="{{ $settings['mail_encryption'] ?? config('mail.mailers.smtp.encryption') }}" placeholder="tls / ssl"></div>
                        <div class="mb-3"><label for="mail_from_address" class="form-label">Adresse d'expédition</label><input type="email" class="form-control" id="mail_from_address" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? config('mail.from.address') }}"></div>
                        <div class="mb-3"><label for="mail_from_name" class="form-label">Nom de l'expéditeur</label><input type="text" class="form-control" id="mail_from_name" name="mail_from_name" value="{{ $settings['mail_from_name'] ?? config('mail.from.name') }}"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Enregistrer tous les réglages</button>
            </div>
        </div>
    </form>
</div>
@endsection