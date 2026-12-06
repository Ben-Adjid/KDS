{{-- Marque en haut de la page de connexion : logo téléversé s'il existe, sinon repère sobre au nom du site. --}}
<div class="fi-connexion-marque">
    @if ($logo = parametre_image('logo'))
        <img src="{{ $logo }}" alt="Logo de Koubra Digital Service" class="fi-connexion-logo">
    @else
        <span aria-hidden="true" class="fi-connexion-repere">KDS</span>
    @endif
    <p class="fi-connexion-nom">Koubra Digital Service</p>
</div>
