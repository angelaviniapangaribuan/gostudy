<div style="max-width:900px;margin:80px auto;padding:32px;font-family:Arial,sans-serif;color:#14213d">
    <h1>Dashboard Admin</h1>
    <p>Halo, {{ auth()->user()->name }}. Anda masuk sebagai administrator GoStudy.</p>
    <form method="POST" action="{{ route('logout') }}">@csrf<button style="padding:10px 16px">Keluar</button></form>
</div>
