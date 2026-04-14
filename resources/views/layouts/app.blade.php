<!DOCTYPE html>
<html>
<head>
<title>@yield('title') - PT Magang Keren</title>

<style>

.hero-home{
text-align:center;
padding:120px 20px;
background-image:url("{{ asset('images/background.png') }}");
background-size:cover;
background-position:center;
background-repeat:no-repeat;
color:white;
}

form{
display:flex;
flex-direction:column;
gap:10px;
}

input, textarea{
padding:10px;
border-radius:6px;
border:1px solid #ddd;
font-size:14px;
}

textarea{
min-height:100px;
}

.map{
margin-top:20px;
border-radius:10px;
overflow:hidden;
}

body{
font-family: 'Segoe UI', sans-serif;
margin:0;
background:#f5f7fb;
color:#333;
}

/* NAVBAR */

nav{
background:#0f2a44; /* biru tua */
height:65px;
display:flex;
align-items:center;
padding:0 60px;
}

.logo-img{
height:120px;
position:absolute;
left:50px;
top:-30px;
}

.menu{
margin-left:auto;
}

.menu a{
color:white;
text-decoration:none;
margin-left:25px;
font-weight:500;
font-size:16px;
transition:0.2s;
}

.menu a:hover{
color:#ff7a00; /* orange */
}
/* HERO */

.hero-home{
text-align:center;
padding:120px 20px;
background:white;
}

.hero-home h1{
font-size:44px;
color:#0f2a44;
margin-bottom:20px;
}

.hero-home p{
color:#666;
font-size:18px;
max-width:600px;
margin:auto;
margin-bottom:30px;
}

.hero-home h1{
font-size:42px;
margin-bottom:20px;
color:#0f172a;
}

.hero-home p{
font-size:18px;
max-width:600px;
margin:auto;
margin-bottom:30px;
color:#ffffff;
}

.btn{
background:#ff7a00;
color:white;
padding:12px 25px;
border-radius:8px;
text-decoration:none;
font-weight:600;
}

.btn:hover{
background:#e56700;
}

/* CONTAINER */

.container{
width:90%;
max-width:1100px;
margin:auto;
padding:40px 0;
}

/* GRID */

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
margin-top:40px;
}


/* CARD */

.card{
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 6px 18px rgba(0,0,0,0.08);
text-align:center;
transition:0.3s;
}

.card:hover{
transform:translateY(-6px);
}


.icon{
font-size:40px;
margin-bottom:10px;
}

/* FOOTER */

footer{
background:#0f2a44;
color:white;
text-align:center;
padding:25px;
margin-top:50px;
}

</style>

</head>

<body>

<nav>

<img src="/images/logo1.png" class="logo-img">

<div class="menu">
<a href="/">Home</a>
<a href="/tentang">Tentang</a>
<a href="/layanan">Layanan</a>
<a href="/kontak">Kontak</a>
</div>

</nav>

@yield('hero')

<div class="container">
@yield('content')
</div>

<footer>
© 2026 PT Magang Keren
</footer>

</body>
</html>