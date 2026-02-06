<nav class="navbar navbar-expand-lg bg-success text-white">
  <div class="container-fluid">
    <a class="navbar-brand text-white" href="#">LARAVEL</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarText">
      <!-- Liens à gauche -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      
        <li class="nav-item">
          <a class="nav-link text-white" href="#">
            <i class="bi bi-house-door"></i> Dashbord
          </a>
        </li>
        
      </ul>

      <!-- Boutons à droite -->
      <div class="d-flex ms-auto">

        
        @guest
          <a href="{{ route('register') }}" class="btn btn-light me-2">Inscrire</a>
          <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Se connecter</a>
        @endguest

        @auth
          <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                
            </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">profil</a>
                    </li>
                    
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            
                            <button type="submit" class="dropdown-item">Déconnecter</button>
                        </form>
                    </li>
                </ul>
            </div>
        @endauth
      </div>
    </div>
  </div>
</nav>
