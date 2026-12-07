<p>Nouvelle demande reçue.</p>

<ul>
    <li>Numéro : {{ $commande->numero }}</li>
    <li>Service : {{ $commande->service->nom }}</li>
    <li>Format : {{ $commande->format }}</li>
    <li>Nom : {{ $commande->nom }}</li>
    <li>Téléphone : {{ $commande->telephone }}</li>
    <li>Pays : {{ $commande->pays }}</li>
    <li>E-mail : {{ $commande->email ?? 'non renseigné' }}</li>
</ul>

<p>Description du besoin :</p>
<p>{{ $commande->description }}</p>

<p>Tableau de bord : <a href="{{ $lienTableau }}">{{ $lienTableau }}</a></p>
