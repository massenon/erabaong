{{-- Champ piège anti-spam : invisible pour les humains, rempli par les robots. --}}
<div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;">
    <label for="{{ \App\Http\Middleware\Honeypot::FIELD }}">Ne pas remplir ce champ</label>
    <input type="text" id="{{ \App\Http\Middleware\Honeypot::FIELD }}" name="{{ \App\Http\Middleware\Honeypot::FIELD }}" value="" tabindex="-1" autocomplete="off">
</div>
