<div class="sidebar" id="sidebar">
  <div class="sidebar-inner slimscroll">
    <div id="sidebar-menu" class="sidebar-menu">
      <ul>
        <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
          <a href="{{ route('dashboard') }}">
            <i class="fas fa-tachometer-alt"></i>
            <span>Accueil EUNITAL</span>
          </a>
        </li>

        <li class="list-divider"></li>

        <li class="submenu">
          <a href="#">
            <i class="fas fa-layer-group"></i>
            <span>Chambres</span><span class="menu-arrow"></span>
          </a>
          <ul class="submenu_class" style="display: none">
            <li><a href="{{ route('chambers.index') }}" class="{{ request()->routeIs('chambers.index') ? 'active' : '' }}">Toutes les chambres</a></li>
            @foreach ($sidebarChambers as $sidebarChamber)
              <li>
                <a href="{{ route('chambers.show', $sidebarChamber) }}" class="{{ (request()->routeIs('dg.*') && $sidebarChamber->slug === 'strategie') || (request()->routeIs('engineering.*') && $sidebarChamber->slug === 'ingenierie') || (request()->routeIs('development.*') && $sidebarChamber->slug === 'developpement') || (request()->routeIs('formations.*') && $sidebarChamber->slug === 'formation') || (request()->routeIs('secretariat.*') && $sidebarChamber->slug === 'secretariat') || (request()->routeIs('marketing.*') && $sidebarChamber->slug === 'marketing') || (request()->routeIs('studio.*') && $sidebarChamber->slug === 'studio') || (request()->routeIs('graphisme.*') && $sidebarChamber->slug === 'graphisme') || (request()->routeIs('juridique.*') && $sidebarChamber->slug === 'juridique') || (request()->routeIs('rh.*') && $sidebarChamber->slug === 'rh') || (request()->routeIs('commercial.*') && $sidebarChamber->slug === 'commerciale') || request()->is('chambres/'.$sidebarChamber->slug) ? 'active' : '' }}">
                  {{ $sidebarChamber->slug === 'strategie' ? 'DG et Partenariats' : $sidebarChamber->name }} <small>{{ $sidebarChamber->is_open ? '· Ouverte' : '· Fermée' }}</small>
                </a>
              </li>
            @endforeach
          </ul>
        </li>

        <li class="submenu">
          <a href="#">
            <i class="fas fa-activity"></i>
            <span>Activité</span>
            <span class="menu-arrow"></span>
          </a>
          <ul class="submenu_class" style="display: none">
                  <li><a href="{{ route('activite.index') }}"> Tous les activités </a></li>
                  <li><a href="{{ route('activite.create') }}"> Ajouter une activité </a></li>
                </ul>
        </li>

        






        @can('admin-access')
        

 <li class="submenu">
          <a href="#">
            <i class="fas fa-list"></i>
            <span>Catégorie</span>
            <span class="menu-arrow"></span>
          </a>
          <ul class="submenu_class" style="display: none">
                  <li>
                    <a href="{{route('categories.index')}}"> Tous les catégories </a>
                  </li>

                  <li>
                    <a href="{{route('categories.create')}}"> Ajouter une catégorie </a>
                  </li>
                </ul>
        </li>

  <!-- Renommé en Responsables -->
        <li class="submenu">
          <a href="#">
            <i class="fas fa-user-tie"></i>
            <span>Responsables</span>
            <span class="menu-arrow"></span>
          </a>
          <ul class="submenu_class" style="display: none">
                  <li><a href="{{ route('author.index') }}">Tous les responsables</a></li>
                  <li>
                    <a href="{{ route('author.create') }}"> Ajouter un responsable </a>
                  </li>
                </ul>
        </li>

        <!-- Nouveau menu pour Bénéficiaires -->
        <li class="submenu">
          <a href="#">
            <i class="fas fa-users"></i>
            <span>Bénéficiaires</span>
            <span class="menu-arrow"></span>
          </a>
         <ul class="submenu_class" style="display: none">
              <li><a href="{{ route('beneficiaires.index') }}">Tous les bénéficiaires</a></li>
              <li><a href="{{ route('beneficiaires.create') }}">Ajouter un bénéficiaire</a></li>
        </ul>

        </li>



        <li class="submenu">
          <a href="#">
            <i class="fas fa-share-alt"></i>
            <span>Partenaires & Réseaux</span>
            <span class="menu-arrow"></span>
          </a>
          <ul class="submenu_class" style="display: none">
                  <li><a href="{{ route('socialMedia.index') }}">Tous les medias</a></li>
                  <li><a href="{{ route('socialMedia.create') }}">Ajouter un media </a></li>
                  <li><a href="{{ route('partenaires.index') }}">Tous les partenaires</a></li>
                  <li><a href="{{ route('partenaires.create') }}">Ajouter un partenaire</a></li>
            </ul>
            
        </li>

        <li>
          <a href="{{ route('signage-videos.index') }}" class="{{ request()->routeIs('signage-videos.*') ? 'active' : '' }}">
            <i class="fas fa-tv"></i>
            <span>Affichage digital</span>
          </a>
        </li>

        <li>
          <a href="{{ route('public-services.index') }}" class="{{ request()->routeIs('public-services.*') ? 'active' : '' }}">
            <i class="fas fa-concierge-bell"></i>
            <span>Demandes de services</span>
          </a>
        </li>
        <li>
          <a href="{{ route('prospecting-forms.index') }}" class="{{ request()->routeIs('prospecting-forms.*') ? 'active' : '' }}">
            <i class="fas fa-clipboard-list"></i>
            <span>Formulaires</span>
          </a>
        </li>

        <li>
          <a href="{{ route('contact.index') }}">
            <i class="fas fa-envelope"></i>
            <span>Contacts EUNITAL</span>
          </a>
        </li>

        <li>
            <a href="{{ route('newsletter.index') }}">
              <i class="fas fa-envelope"></i>
              <span>Newsletters</span>
            </a>
          </li>




         <!-- Nouveau menu pour Demandes -->
<li class="submenu">
  <a href="#">
    <i class="fas fa-file-alt"></i>
    <span>Demandes</span>
    <span class="menu-arrow"></span>
  </a>
  <ul class="submenu_class" style="display: none">
    @can('admin-access')
      <li>
        <a href="{{ route('demandes.index') }}">
          <i class="fas fa-plus-circle mr-2 text-primary"></i>
          mes demandes
        </a>
      </li>
      <li>
        <a href="{{ route('demandes.admin.index') }}">
          <i class="fas fa-eye mr-2 text-info"></i>
          Voir les demandes
        </a>
      </li>
      <li>
        <a href="{{ route('aides.index') }}">
          <i class="fas fa-hand-holding-heart mr-2 text-success"></i>
          Aides effectuées
        </a>
      </li>
    @endcan
  </ul>
</li>




<li class="submenu">
    <a href="#">
        <i class="fas fa-hands-helping"></i>
        <span>Soutenir EUNITAL</span>
        <span class="menu-arrow"></span>
    </a>
    <ul class="submenu_class" style="display: none">
        <li><a href="{{ route('soutien.create') }}">parametre soutien</a></li>
        <li><a href="{{ route('donation-settings.create') }}">Informations de don</a></li>
        <li><a href="{{ route('volunteers.index') }}">Liste de benevole</a></li>
        <li><a href="#">Informations de partage</a></li>
    </ul>
</li>



        <li>
          <a href="{{ route('setting.index') }}">
            <i class="fas fa-cog"></i>
            <span>Paramètres généraux</span>
          </a>
        </li>

        
        
        @endcan
       

        <li>
          <a href="{{ route('comment.index') }}">
            <i class="fas fa-comments"></i>
            <span>Messages & Retours</span>
          </a>
        </li>

        

        @can('admin-access')
          <li class="submenu">
            <a href="#">
              <i class="fas fa-link"></i>
              <span>Quick Link</span>
              <span class="menu-arrow"></span>
            </a>
            <ul class="submenu_class" style="display: none">
              <li>
                <a href="{{ route('admin.quick-links.index') }}"
                   class="{{ request()->routeIs('admin.quick-links.index') ? 'active' : '' }}">
                  Tous les Quick Links
                </a>
              </li>
              @foreach ($sidebarQuickLinkPages as $sidebarQuickLinkPage)
                <li>
                  <a href="{{ route('admin.quick-links.edit', $sidebarQuickLinkPage) }}"
                     class="{{ request()->routeIs('admin.quick-links.edit') && request()->route('quickLinkPage')?->slug === $sidebarQuickLinkPage->slug ? 'active' : '' }}">
                    {{ $sidebarQuickLinkPage->title }}
                  </a>
                </li>
              @endforeach
            </ul>
          </li>
        @endcan
        <br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>
      </ul>
    </div>
  </div>
</div>
  