<h1>Welkom Moderator of Admin Pagina</h1>
<p>Alleen geauthenticeerde moderators en admins kunnen deze pagina zien.</p>
<p>Je bent ingelogd als: {{ Auth::user()->name }}</p>
<p>Je rol is: {{ Auth::user()->role }}</p>
<p><a href="{{ route('dashboard') }}">Ga naar Dashboard</a></p>
<p><a href="{{ route('logout') }}">Uitloggen</a></p>
