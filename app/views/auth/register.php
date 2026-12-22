<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Criar Conta - AinReis Barber</title>
  <link rel="manifest" href="/manifest.json">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <div class="card auth-box">
      <div class="auth-logo">
        <img src="/img/logo.png" alt="AinReis Barber" onerror="this.style.display='none'">
        <h2 style="color: var(--accent); margin:0;">Criar Conta</h2>
      </div>

      <?php if (!empty($flash)): ?>
        <div class="flash <?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
          <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <form action="/register" method="POST">
        <label for="name">Nome completo</label>
        <input type="text" id="name" name="name" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Senha (mín. 6 caracteres)</label>
        <input type="password" id="password" name="password" minlength="6" required>

        <button type="submit">Cadastrar</button>
      </form>

      <p style="text-align:center; margin-top:16px; font-size:0.9rem;">
        <a href="/login" style="color:var(--accent); text-decoration:none;">Já tenho conta</a>
      </p>
    </div>
  </div>
</body>
</html>