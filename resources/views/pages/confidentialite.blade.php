@extends('layouts.public')

@section('titre', 'Politique de confidentialité | Koubra Digital Service')
@section('description', 'Données collectées, finalité, durée de conservation et droits des personnes concernées chez Koubra Digital Service.')

@section('contenu')
    <x-page-entete titre="Politique de confidentialité" surtitre="Informations légales" />

    <article class="mx-auto max-w-3xl px-[var(--spacing-page)] py-12">
        <p class="mb-6 rounded bg-amber-100 p-3 text-sm font-semibold text-amber-900">Texte provisoire : à valider par la cliente.</p>

        <div class="mt-8 space-y-6">
            <section aria-labelledby="donnees">
                <h2 id="donnees" class="text-xl font-semibold">Données collectées</h2>
                <p class="mt-2">Nom et prénom, numéro de téléphone WhatsApp, pays, service choisi, format souhaité, description de votre besoin, adresse e-mail (facultative) et date de votre accord.</p>
            </section>

            <section aria-labelledby="finalite">
                <h2 id="finalite" class="text-xl font-semibold">Finalité</h2>
                <p class="mt-2">Vos données servent uniquement à traiter votre demande, à la facturer, à la suivre et à répondre à vos questions. Elles ne sont pas utilisées à des fins commerciales sans votre accord.</p>
            </section>

            <section aria-labelledby="base">
                <h2 id="base" class="text-xl font-semibold">Base légale</h2>
                <p class="mt-2">Votre consentement, donné au moment de l'envoi du formulaire, et l'exécution de la commande.</p>
            </section>

            <section aria-labelledby="conservation">
                <h2 id="conservation" class="text-xl font-semibold">Durée de conservation</h2>
                <p class="mt-2">Les données de commande sont anonymisées 30 jours après la clôture de la commande : le numéro de commande et le montant sont conservés. {!! a_fournir('DURÉE À CONFIRMER') !!}</p>
            </section>

            <section aria-labelledby="droits">
                <h2 id="droits" class="text-xl font-semibold">Vos droits</h2>
                <p class="mt-2">Vous pouvez demander l'accès à vos données, leur rectification, leur suppression ou vous opposer à leur traitement, en écrivant à
                    <a href="mailto:{{ \App\Models\Parametre::valeur('email_public') }}" class="break-all text-brand-700 underline">{{ \App\Models\Parametre::valeur('email_public') }}</a>.
                    Une réponse vous est donnée dans un délai de 30 jours.</p>
            </section>

            <section aria-labelledby="cookies">
                <h2 id="cookies" class="text-xl font-semibold">Cookies</h2>
                <p class="mt-2">Le site n'utilise aucun cookie publicitaire. Seuls les cookies strictement nécessaires (session, langue) sont utilisés.</p>
            </section>

            <section aria-labelledby="anonymisation">
                <h2 id="anonymisation" class="text-xl font-semibold">Anonymisation</h2>
                <p class="mt-2">Le nom, le téléphone, l'adresse e-mail et la description de la demande sont remplacés par une valeur neutre. Le numéro de commande et le montant sont conservés. L'opération est enregistrée dans le journal.</p>
            </section>

            <section aria-labelledby="securite">
                <h2 id="securite" class="text-xl font-semibold">Sécurité</h2>
                <p class="mt-2">Le site est servi en HTTPS. Les mots de passe sont stockés sous forme hachée, jamais en clair et jamais dans les journaux. Chaque administratrice dispose d'un compte nominatif. Aucune donnée personnelle ne figure dans les adresses des pages.</p>
            </section>

            <section aria-labelledby="incident">
                <h2 id="incident" class="text-xl font-semibold">Incident de sécurité</h2>
                <p class="mt-2">En cas de fuite de données, la responsable de l'entreprise est prévenue par écrit dès que possible, avec les mesures prises.</p>
            </section>
        </div>
    </article>
@endsection
