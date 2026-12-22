<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - AinReis Barber</title>
  <link rel="manifest" href="/manifest.json">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <div class="card auth-box">
      <div class="auth-logo">
        <img src="/img/logo.png" alt="AinReis Barber" onerror="this.style.display='none'">
        <h2 style="color: var(--accent); margin:0;">AinReis Barber</h2>
      </div>

      <?php if (!empty($flash)): ?>
        <div class="flash <?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
          <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <form action="/login" method="POST">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" placeholder="admin@ainreis.com" required>

        <label for="password">Senha</label>
        <input type="password" id="password" name="password" placeholder="••••••" required>

        <button type="submit">Entrar</button>
      </form>

      <div class="divider">ou entre com (em breve OAuth)</div>
      <button type="button" class="btn-outline" onclick="alert('Login com Google será ativado ao configurar o Client ID OAuth.')">Continuar com Google</button>
      <button type="button" class="btn-outline" onclick="alert('Login com Apple será ativado ao configurar o Sign in with Apple.')">Continuar com Apple</button>

      <p style="text-align:center; margin-top:16px; font-size:0.9rem;">
        <a href="/register" style="color:var(--accent); text-decoration:none;">Criar conta de cliente</a>
        &nbsp;·&nbsp;
        <a href="/" style="color:var(--muted); text-decoration:none;">Voltar ao início</a>
      </p>
    </div>
  </div>
</body>
</html>