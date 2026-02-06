<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">🛒 Ma Boutique</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav" aria-controls="navbarNav" 
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('ravitaillements.index') }}">Approvisionnement</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('ventes.index') }}">Liste Ventes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('inventaire.periodeDate.form') }}">Inventaire G</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('formPeriode') }}">Inventaire Par periode</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('inventaire.index') }}">Inventaire</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('liste_produits') }}">Produits</a>
                    </li>
    

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Administration
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('ravitaillements.create') }}">Ravitailler</a></li>

                            <li><a class="dropdown-item" href="{{ route('ventes.create') }}">Vendre</a></li>

                            <li><a class="dropdown-item" href="#">Produits</a></li>
                            <li><a class="dropdown-item" href="#">Catégories</a></li>
                            <li><a class="dropdown-item" href="#">Ajout Produit</a></li>

                        </ul>
                    </li>

                   
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
            
                    
                </ul>
            </div>
        </div>
    </nav>