<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Gestão de Contatos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- Barra Superior -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Gestão de Contatos</a>
    <form class="d-flex ms-auto" role="search">
      <input class="form-control me-2" id="search" type="search" placeholder="Buscar por nome ou email">
      <select id="order" class="form-select">
        <option value="name">Ordenar por Nome</option>
        <option value="created_at">Ordenar por Data</option>
      </select>
    </form>
  </div>
</nav>

<div class="container">

  <!-- Formulário de Cadastro / Edição -->
  <div class="card shadow mb-4 p-4">
    <h5 class="card-title">Cadastrar / Editar Contato</h5>
    <form id="contactForm" enctype="multipart/form-data">
      <input type="hidden" id="id" name="id">

      <div class="row mb-3">
        <div class="col-md-6">
          <input type="text" name="name" class="form-control" placeholder="Nome" required>
        </div>
        <div class="col-md-6">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <input type="text" name="phone" class="form-control" placeholder="Telefone" required>
        </div>
        <div class="col-md-6">
          <input type="date" name="birth_date" class="form-control">
        </div>
      </div>

      <div class="mb-3">
        <input type="file" name="photo" class="form-control">
      </div>

      <button class="btn btn-success w-100">Salvar</button>
    </form>
  </div>

  <!-- Lista de Contatos -->
  <div id="contactList" class="table-responsive"></div>

  <!-- Rodapé -->
  <footer class="text-center mt-4 mb-3 text-muted">
    <small><i class="bi bi-person-circle"></i> Criado por Andressa Muniz - 2026 - Versão 1.0</small>
  </footer>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/app.js"></script>

</body>
</html>