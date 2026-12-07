@extends('admin.layouts.app')

@section('title', $campaign->exists ? 'Modifier la campagne' : 'Nouvelle campagne')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex align-items-center justify-content-between">
        <h2 class="fs-18 fw-semibold m-0">{{ $campaign->exists ? 'Modifier la campagne' : 'Nouvelle campagne' }}</h2>
        <a href="{{ route('admin.campaigns.index') }}" class="btn btn-light btn-sm">Retour</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form action="{{ $campaign->exists ? route('admin.campaigns.update', $campaign) : route('admin.campaigns.store') }}" method="POST">
        @csrf
        @if($campaign->exists) @method('PUT') @endif

        <div class="row">
            <div class="col-lg-8">
                <div class="mb-3">
                    <label for="subject" class="form-label">Objet de l'e-mail</label>
                    <input type="text" id="subject" name="subject" class="form-control" maxlength="150" required value="{{ old('subject', $campaign->subject) }}">
                </div>
                <div class="mb-3">
                    <label for="preheader" class="form-label">Texte d'aperçu (affiché à côté de l'objet dans la messagerie)</label>
                    <input type="text" id="preheader" name="preheader" class="form-control" maxlength="200" value="{{ old('preheader', $campaign->preheader) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <x-admin.rich-editor name="content" :value="old('content', $campaign->content ?? '')" placeholder="Rédigez votre newsletter..." />
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer le brouillon</button>
            </div>

            <div class="col-lg-4">
                @if($campaign->exists)
                    <div class="card">
                        <div class="card-body">
                            <h6>Tester</h6>
                            <p class="text-muted fs-13">Enregistrez d'abord vos modifications, puis envoyez-vous un exemplaire.</p>
                            <div class="input-group input-group-sm">
                                <input type="email" name="email" form="test-form" class="form-control" placeholder="votre@email.com" value="{{ auth()->user()->email }}" aria-label="Adresse de test" required>
                                <button type="submit" form="test-form" class="btn btn-outline-primary">Envoyer le test</button>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h6>Envoyer</h6>
                            <p class="fs-13 mb-2"><strong>{{ $activeCount }}</strong> abonné(s) actif(s) recevront cette campagne. L'envoi se fait par lots de {{ config('newsletter.batch_size') }} e-mails par minute ; il ne peut plus être modifié après le lancement.</p>
                            <button type="submit" form="send-form" class="btn btn-success w-100" onclick="return confirm('Lancer l\'envoi à {{ $activeCount }} abonné(s) ? Cette action est définitive.');" @disabled($activeCount === 0)>Lancer l'envoi</button>
                        </div>
                    </div>
                @else
                    <div class="card"><div class="card-body text-muted fs-13">Enregistrez le brouillon pour pouvoir envoyer un test puis lancer l'envoi.</div></div>
                @endif
            </div>
        </div>
    </form>

    @if($campaign->exists)
        <form id="test-form" action="{{ route('admin.campaigns.test', $campaign) }}" method="POST" class="d-none">@csrf</form>
        <form id="send-form" action="{{ route('admin.campaigns.send', $campaign) }}" method="POST" class="d-none">@csrf</form>
    @endif
</div>
@endsection
