<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#d4a373">
  <title>Criar Conta - AinReis Barber</title>
  <link rel="manifest" href="/manifest.json">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <div class="card auth-box">
      <div class="auth-logo">
        <img src="/img/logo-horizontal2.jpeg" alt="AinReis Barber" onerror="this.style.display='none'">
        <h2 style="color: var(--accent); margin:0;">Criar Conta</h2>
      </div>

      <?php if (!empty($flash)): ?>
        <div class="flash <?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
          <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <form action="/register" method="POST">
        <label for="name">Nome completo</label>
        <input type="text" id="name" name="name" placeholder="Ex: João Silva" autocomplete="name" required>

        <label for="cpf">CPF</label>
        <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" maxlength="14" inputmode="numeric" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" placeholder="cliente@email.com" autocomplete="email" required>

        <label for="password">Senha (mín. 6 caracteres)</label>
        <div class="password-field">
          <input type="password" id="password" name="password" minlength="6" autocomplete="new-password" required>
          <button type="button" class="password-toggle" data-toggle-password="password" aria-label="Mostrar senha">Mostrar</button>
        </div>

        <label for="password_confirmation">Confirmar senha</label>
        <div class="password-field">
          <input type="password" id="password_confirmation" name="password_confirmation" minlength="6" autocomplete="new-password" required>
          <button type="button" class="password-toggle" data-toggle-password="password_confirmation" aria-label="Mostrar confirmação de senha">Mostrar</button>
        </div>

        <button type="submit">Cadastrar</button>
      </form>

      <div class="divider">ou cadastre-se como cliente com</div>
      <a href="/auth/google" class="btn btn-outline">Cadastrar com Google</a>
      <a href="/auth/icloud" class="btn btn-outline">Cadastrar com iCloud (Apple)</a>

      <p style="text-align:center; margin-top:16px; font-size:0.9rem;">
        <a href="/login" style="color:var(--accent); text-decoration:none;">Já tenho conta</a>
      </p>
    </div>
  </div>
  <script src="/js/app.js"></script>
</body>
</html>