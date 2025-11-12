<h1>Welkom User Pagina</h1>
<p>Alleen geauthenticeerde gebruikers kunnen deze pagina zien.</p>
<p>Je bent ingelogd als: {{ Auth::user()->name }}</p>
<p>Je rol is: {{ Auth::user()->role }}</p>
<p><a href="{{ route('dashboard') }}">Ga naar Dashboard</a></p>
<p><a href="{{ route('logout') }}">Uitloggen</a></p>
