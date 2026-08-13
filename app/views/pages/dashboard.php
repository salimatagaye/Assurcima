<section class="hero">
    <h2>Pilotage Assurance</h2>
    <p>Suivi temps reel des contrats, cotisations, sinistres et indemnisations.</p>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <h3>Contrats actifs</h3>
        <strong><?= (int) $stats['contracts'] ?></strong>
    </article>
    <article class="stat-card">
        <h3>Cotisations projetees</h3>
        <strong><?= e(money((float) $stats['premiums'])) ?></strong>
    </article>
    <article class="stat-card">
        <h3>Sinistres declares</h3>
        <strong><?= (int) $stats['claims'] ?></strong>
    </article>
    <article class="stat-card">
        <h3>Indemnisations</h3>
        <strong><?= e(money((float) $stats['indemnities'])) ?></strong>
    </article>
</section>

<section class="panel">
    <h3>Vue metier</h3>
    <p>Le ratio S/P est calcule dans la rubrique Statistiques pour suivre la sinistralite par produit.</p>
</section>

<section class="panel">
    <h3>A propos</h3>
    <p>Cette section aide tous les utilisateurs a comprendre les termes d'assurance les plus utiles et le parcours general d'un dossier dans la plateforme.</p>

    <div class="info-grid">
        <article class="info-card">
            <h4>Franchise</h4>
            <p>La franchise est la part du dommage qui reste a la charge du client. Elle est deduite du montant du sinistre avant calcul de l'indemnisation.</p>
        </article>

        <article class="info-card">
            <h4>Vetuste</h4>
            <p>La vetuste represente la depreciation d'un bien avec le temps. Plus elle est elevee, plus le montant indemnisable peut diminuer.</p>
        </article>

        <article class="info-card">
            <h4>Plafond</h4>
            <p>Le plafond est la limite maximale de prise en charge prevue par le contrat ou la regle sinistre du produit.</p>
        </article>

        <article class="info-card">
            <h4>Indemnisation</h4>
            <p>L'indemnisation est le montant retenu apres application des regles du contrat, de la franchise, de la vetuste et du plafond.</p>
        </article>
    </div>

    <div class="journey-grid">
        <article class="journey-step">
            <span>1</span>
            <h4>Devis</h4>
            <p>Le client ou le gestionnaire renseigne le profil de risque, le produit et le montant de couverture. La plateforme calcule ensuite une cotisation estimee.</p>
        </article>

        <article class="journey-step">
            <span>2</span>
            <h4>Souscription du contrat</h4>
            <p>Un gestionnaire ou un admin valide le devis, fixe les dates, controle le KYC et genere le contrat avec police et echeancier de cotisations.</p>
        </article>

        <article class="journey-step">
            <span>3</span>
            <h4>Declaration de sinistre</h4>
            <p>Lorsqu'un incident survient, le client ou le gestionnaire declare le sinistre, joint les informations utiles et le dossier passe en analyse.</p>
        </article>

        <article class="journey-step">
            <span>4</span>
            <h4>Decision</h4>
            <p>Le gestionnaire applique les regles du produit pour accepter, refuser ou traiter partiellement le dossier, avec message explicatif si necessaire.</p>
        </article>
    </div>
</section>
