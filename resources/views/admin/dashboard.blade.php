<!DOCTYPE html>
<html>
<head><title>Dashboard Admin</title></head>
<body>
    <h1>Selamat Datang, Admin!</h1>
    <p>Login berhasil sebagai: {{ auth()->user()->name }}</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>