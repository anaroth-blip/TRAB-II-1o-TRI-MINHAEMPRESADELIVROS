<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<title> Panem Libri </title>

<style>

body{
font-family: Arial;
margin:0;
background-color:#0e0e0e;
color:white;
}

header{
background-color:#000000;
padding:20px;
text-align:center;
}

nav ul{
list-style:none;
display:flex;
justify-content:center;
gap:40px;
padding:0;
}

nav a{
text-decoration:none;
color:#f5c542;
font-weight:bold;
}

nav a:hover{
color:#ab2c16;
}

section{
padding:40px;
text-align:center;
}

#inicio{
background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url("img1.jpg");
background-size: cover;
background-position: center;
background-repeat: no-repeat;
padding:120px;
}

.cards{
display:flex;
justify-content:center;
gap:20px;
flex-wrap:wrap;
}

.card{
background:#1b1b1b;
padding:20px;
border-radius:10px;
width:200px;
border:2px solid #f5c542;
}

.card:hover{
transform:scale(1.05);
}

form{
display:flex;
flex-direction:column;
width:300px;
margin:auto;
gap:10px;
}

input, textarea{
padding:10px;
border:none;
border-radius:5px;
}

button{
background:#f5c542;
color:black;
border:none;
padding:10px;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#f5c542;
color:black;
}

footer{
background:#111;
text-align:center;
padding:20px;
margin-top:40px;
}

</style>

</head>

<body>

<header>

<h1>PANEM LIBRI</h1>

<nav>
<ul>
<li><a href="#inicio">Início</a></li>
<li><a href="#produtos">Livros</a></li>
<li><a href="#cadastro">Contato</a></li>
<li><a href="login.html">Login</a></li>
<li><a href="cadastro.html">Cadastro</a></li>
</ul>
</nav>

</header>

<section id="inicio">

<h2>Bem-vindo à Panem Libri, Tributo </h2>

<p>
Uma livraria online inspirada no universo de Jogos Vorazes,
especializada em histórias distópicas, fantasias e aventuras.
</p>

</section>

<section id="produtos">

<h2>Livros Distópicos em Destaque</h2>

<div class="cards">

<div class="card">
<h3>Jogos Vorazes</h3>

  <img src="img2.jpg" alt="Capa do livro Jogos Vorazes" width="150" height="200">
  
<p>Uma sociedade dividida em distritos onde jovens lutam pela sobrevivência.</p>
</div>

<div class="card">
<h3>Divergente</h3>

  <img src="img3.jpg" alt="Capa do livro Divergente" width="150" height="200">
  
<p>Uma sociedade dividida em facções onde uma garota descobre não pertencer a nenhuma.</p>
</div>

<div class="card">
<h3>Maze Runner</h3>

  <img src="img4.jpg" alt="Capa do livro Maze Runner" width="150" height="200">
  
<p>Adolescentes presos em um labirinto gigante precisam descobrir como escapar.</p>
</div>

<div class="card">
<h3>1984</h3>

  <img src="img5.jpg" alt="Capa do livro 1984" width="150" height="200">
<p>Clássico distópico sobre vigilância extrema e controle total do governo.</p>
</div>

<div class="card">
<h3>Admirável Mundo Novo</h3>

   <img src="img6.jpg" alt="Capa do livro Admirável Mundo Novo" width="150" height="200">
<p>Uma sociedade aparentemente perfeita, mas completamente controlada.</p>
</div>

</div>

</section>

<section id="cadastro">

<h2>Cadastro</h2>

<form>

<label>Nome</label>
<input type="text">

<label>Email</label>
<input type="email">

<label>Senha</label>
<textarea></textarea>

<button type="submit">Enviar</button>

</form>

</section>

<footer>

<p>Panem Libri © 2026</p>
<p>Que a sorte esteja sempre ao seu favor.</p>

</footer>

</body>
</html>