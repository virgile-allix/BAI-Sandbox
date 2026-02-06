@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded shadow">
    <h1 class="text-3xl font-bold mb-6">Politique de confidentialit&eacute;</h1>
    <p class="text-sm text-gray-500 mb-6">Derni&egrave;re mise &agrave; jour : 6 f&eacute;vrier 2026</p>

    <p class="mb-4">
        Cette Politique de confidentialit&eacute; d&eacute;crit nos politiques et proc&eacute;dures concernant la collecte, l'utilisation et la divulgation de vos informations lorsque vous utilisez le Service, ainsi que vos droits en mati&egrave;re de confidentialit&eacute; et la mani&egrave;re dont la loi vous prot&egrave;ge.
    </p>
    <p class="mb-8">
        Nous utilisons vos Donn&eacute;es personnelles pour fournir et am&eacute;liorer le Service. En utilisant le Service, vous acceptez la collecte et l'utilisation des informations conform&eacute;ment &agrave; cette Politique de confidentialit&eacute;.
    </p>

    {{-- Interpr&eacute;tation et d&eacute;finitions --}}
    <h2 class="text-2xl font-bold mb-4">Interpr&eacute;tation et d&eacute;finitions</h2>

    <h3 class="text-xl font-semibold mb-2">Interpr&eacute;tation</h3>
    <p class="mb-4">
        Les mots dont la premi&egrave;re lettre est en majuscule ont une signification d&eacute;finie dans les conditions suivantes. Les d&eacute;finitions suivantes ont la m&ecirc;me signification qu'elles apparaissent au singulier ou au pluriel.
    </p>

    <h3 class="text-xl font-semibold mb-2">D&eacute;finitions</h3>
    <p class="mb-2">Aux fins de cette Politique de confidentialit&eacute; :</p>
    <ul class="list-disc list-inside mb-8 space-y-1">
        <li><strong>Compte</strong> d&eacute;signe un compte unique cr&eacute;&eacute; pour vous permettre d'acc&eacute;der &agrave; notre Service ou &agrave; certaines parties de celui-ci.</li>
        <li><strong>Affili&eacute;</strong> d&eacute;signe une entit&eacute; qui contr&ocirc;le, est contr&ocirc;l&eacute;e par, ou est sous contr&ocirc;le commun avec une partie, o&ugrave; &laquo; contr&ocirc;le &raquo; signifie la propri&eacute;t&eacute; de 50 % ou plus des actions ou droits de vote.</li>
        <li><strong>Entreprise</strong> (d&eacute;sign&eacute;e par &laquo; la Soci&eacute;t&eacute; &raquo;, &laquo; Nous &raquo;, &laquo; Notre &raquo;) fait r&eacute;f&eacute;rence &agrave; BAI.</li>
        <li><strong>Cookies</strong> d&eacute;signent de petits fichiers plac&eacute;s sur votre appareil contenant des informations sur votre navigation sur le site.</li>
        <li><strong>Pays</strong> : France</li>
        <li><strong>Appareil</strong> d&eacute;signe tout appareil permettant d'acc&eacute;der au Service (ordinateur, t&eacute;l&eacute;phone, tablette, etc.).</li>
        <li><strong>Donn&eacute;es personnelles</strong> d&eacute;signe toute information relative &agrave; une personne identifi&eacute;e ou identifiable.</li>
        <li><strong>Service</strong> d&eacute;signe le site web.</li>
        <li><strong>Prestataire de services</strong> d&eacute;signe toute personne ou entreprise traitant les donn&eacute;es pour le compte de la Soci&eacute;t&eacute;.</li>
        <li><strong>Donn&eacute;es d'utilisation</strong> d&eacute;signe les donn&eacute;es collect&eacute;es automatiquement lors de l'utilisation du Service.</li>
        <li><strong>Site web</strong> d&eacute;signe BAI, accessible depuis BTSSIOBloc3.com.</li>
        <li><strong>Vous</strong> d&eacute;signe l'utilisateur du Service.</li>
    </ul>

    {{-- Collecte et utilisation --}}
    <h2 class="text-2xl font-bold mb-4">Collecte et utilisation de vos Donn&eacute;es personnelles</h2>

    <h3 class="text-xl font-semibold mb-2">Types de donn&eacute;es collect&eacute;es</h3>

    <h4 class="text-lg font-semibold mb-2">Donn&eacute;es personnelles</h4>
    <p class="mb-2">Lors de l'utilisation de notre Service, nous pouvons vous demander de fournir certaines informations permettant de vous identifier, notamment :</p>
    <ul class="list-disc list-inside mb-4 space-y-1">
        <li>Adresse e-mail</li>
        <li>Pr&eacute;nom et nom</li>
        <li>Donn&eacute;es d'utilisation</li>
    </ul>

    <h4 class="text-lg font-semibold mb-2">Donn&eacute;es d'utilisation</h4>
    <p class="mb-2">Les Donn&eacute;es d'utilisation sont collect&eacute;es automatiquement lors de l'utilisation du Service. Elles peuvent inclure :</p>
    <ul class="list-disc list-inside mb-4 space-y-1">
        <li>Adresse IP</li>
        <li>Type et version du navigateur</li>
        <li>Pages visit&eacute;es</li>
        <li>Date et dur&eacute;e de visite</li>
        <li>Identifiants d'appareil</li>
        <li>Donn&eacute;es de diagnostic</li>
    </ul>
    <p class="mb-2">Lorsque vous acc&eacute;dez au Service via un appareil mobile, nous pouvons collecter :</p>
    <ul class="list-disc list-inside mb-4 space-y-1">
        <li>Type d'appareil mobile</li>
        <li>Identifiant unique</li>
        <li>IP mobile</li>
        <li>Syst&egrave;me d'exploitation mobile</li>
        <li>Navigateur mobile</li>
    </ul>

    <h4 class="text-lg font-semibold mb-2">Technologies de suivi et cookies</h4>
    <p class="mb-2">Nous utilisons des cookies et technologies similaires pour suivre l'activit&eacute; sur notre Service. Cela inclut :</p>
    <ul class="list-disc list-inside mb-4 space-y-1">
        <li>Cookies</li>
        <li>Balises web (web beacons)</li>
        <li>Scripts et tags</li>
    </ul>
    <p class="mb-4">Vous pouvez refuser les cookies via votre navigateur, mais certaines fonctionnalit&eacute;s pourraient ne pas fonctionner.</p>
    <p class="mb-8">Lorsque la loi l'exige, les cookies non essentiels sont utilis&eacute;s uniquement avec votre consentement.</p>

    {{-- Utilisation des donn&eacute;es --}}
    <h3 class="text-xl font-semibold mb-2">Utilisation des Donn&eacute;es personnelles</h3>
    <p class="mb-2">La Soci&eacute;t&eacute; peut utiliser les Donn&eacute;es personnelles pour :</p>
    <ul class="list-disc list-inside mb-8 space-y-1">
        <li>Fournir et maintenir le Service</li>
        <li>G&eacute;rer votre compte</li>
        <li>Ex&eacute;cuter un contrat</li>
        <li>Vous contacter</li>
        <li>Envoyer des offres et informations</li>
        <li>G&eacute;rer vos demandes</li>
        <li>Effectuer des transferts d'entreprise</li>
        <li>Analyse de donn&eacute;es et am&eacute;lioration du Service</li>
    </ul>

    {{-- Partage --}}
    <h3 class="text-xl font-semibold mb-2">Partage des Donn&eacute;es personnelles</h3>
    <p class="mb-2">Nous pouvons partager vos donn&eacute;es :</p>
    <ul class="list-disc list-inside mb-8 space-y-1">
        <li>Avec des prestataires de services</li>
        <li>Lors de transferts d'entreprise</li>
        <li>Avec des affili&eacute;s</li>
        <li>Avec des partenaires commerciaux</li>
        <li>Dans des espaces publics du Service</li>
        <li>Avec votre consentement</li>
    </ul>

    {{-- Conservation --}}
    <h3 class="text-xl font-semibold mb-2">Conservation des Donn&eacute;es personnelles</h3>
    <p class="mb-2">Nous conservons les donn&eacute;es uniquement pendant la dur&eacute;e n&eacute;cessaire aux finalit&eacute;s d&eacute;crites.</p>
    <p class="mb-2 font-semibold">Dur&eacute;es maximales typiques :</p>
    <ul class="list-disc list-inside mb-4 space-y-1">
        <li>Comptes utilisateurs : dur&eacute;e du compte + 24 mois</li>
        <li>Support client : 24 mois</li>
        <li>Transcriptions de chat : 24 mois</li>
        <li>Donn&eacute;es analytiques : 24 mois</li>
        <li>Logs serveur : 24 mois</li>
    </ul>
    <p class="mb-2">Les donn&eacute;es peuvent &ecirc;tre conserv&eacute;es plus longtemps pour :</p>
    <ul class="list-disc list-inside mb-4 space-y-1">
        <li>Obligations l&eacute;gales</li>
        <li>Litiges</li>
        <li>Demandes explicites</li>
        <li>Sauvegardes techniques</li>
    </ul>
    <p class="mb-2">Apr&egrave;s expiration :</p>
    <ul class="list-disc list-inside mb-8 space-y-1">
        <li>Suppression</li>
        <li>Anonymisation</li>
        <li>Conservation limit&eacute;e dans les sauvegardes</li>
    </ul>

    {{-- Transfert --}}
    <h3 class="text-xl font-semibold mb-2">Transfert des Donn&eacute;es personnelles</h3>
    <p class="mb-8">
        Les donn&eacute;es peuvent &ecirc;tre trait&eacute;es dans d'autres pays. Nous mettons en place des garanties appropri&eacute;es pour prot&eacute;ger vos donn&eacute;es.
    </p>

    {{-- Suppression --}}
    <h3 class="text-xl font-semibold mb-2">Suppression de vos Donn&eacute;es personnelles</h3>
    <p class="mb-2">Vous pouvez :</p>
    <ul class="list-disc list-inside mb-4 space-y-1">
        <li>Modifier vos informations via votre compte</li>
        <li>Demander la suppression de vos donn&eacute;es</li>
        <li>Demander l'acc&egrave;s ou la correction de vos donn&eacute;es</li>
    </ul>
    <p class="mb-8">Certaines donn&eacute;es peuvent &ecirc;tre conserv&eacute;es pour des obligations l&eacute;gales.</p>

    {{-- Divulgation --}}
    <h2 class="text-2xl font-bold mb-4">Divulgation des Donn&eacute;es personnelles</h2>

    <h3 class="text-xl font-semibold mb-2">Transactions commerciales</h3>
    <p class="mb-4">Vos donn&eacute;es peuvent &ecirc;tre transf&eacute;r&eacute;es en cas de fusion, acquisition ou vente d'actifs.</p>

    <h3 class="text-xl font-semibold mb-2">Autorit&eacute;s publiques</h3>
    <p class="mb-4">Nous pouvons divulguer vos donn&eacute;es si la loi l'exige.</p>

    <h3 class="text-xl font-semibold mb-2">Autres obligations l&eacute;gales</h3>
    <p class="mb-2">Nous pouvons divulguer vos donn&eacute;es pour :</p>
    <ul class="list-disc list-inside mb-8 space-y-1">
        <li>Respecter la loi</li>
        <li>Prot&eacute;ger nos droits</li>
        <li>Pr&eacute;venir les abus</li>
        <li>Prot&eacute;ger la s&eacute;curit&eacute;</li>
        <li>Limiter les responsabilit&eacute;s juridiques</li>
    </ul>

    {{-- S&eacute;curit&eacute; --}}
    <h2 class="text-2xl font-bold mb-4">S&eacute;curit&eacute; des Donn&eacute;es personnelles</h2>
    <p class="mb-8">
        Nous mettons en &oelig;uvre des mesures raisonnables pour prot&eacute;ger vos donn&eacute;es, mais aucune transmission Internet n'est totalement s&eacute;curis&eacute;e.
    </p>

    {{-- Enfants --}}
    <h2 class="text-2xl font-bold mb-4">Protection des enfants</h2>
    <p class="mb-8">
        Notre Service ne s'adresse pas aux moins de 16 ans. Si nous collectons des donn&eacute;es d'un mineur sans consentement parental, elles seront supprim&eacute;es.
    </p>

    {{-- Liens externes --}}
    <h2 class="text-2xl font-bold mb-4">Liens vers d'autres sites</h2>
    <p class="mb-8">
        Nous ne sommes pas responsables des politiques de confidentialit&eacute; de sites tiers.
    </p>

    {{-- Modifications --}}
    <h2 class="text-2xl font-bold mb-4">Modifications de la Politique de confidentialit&eacute;</h2>
    <p class="mb-8">
        Nous pouvons mettre &agrave; jour cette Politique de confidentialit&eacute;. Les modifications seront publi&eacute;es sur cette page avec une nouvelle date de mise &agrave; jour.
    </p>

    {{-- Contact --}}
    <h2 class="text-2xl font-bold mb-4">Contact</h2>
    <p class="mb-2">Pour toute question concernant cette Politique de confidentialit&eacute; :</p>
    <p class="mb-4">
        Email : <a href="mailto:baisandbox@gmail.com" class="text-blue-600 hover:underline">baisandbox@gmail.com</a>
    </p>
</div>
@endsection
