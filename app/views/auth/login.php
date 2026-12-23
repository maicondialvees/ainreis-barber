<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#d4a373">
  <title>Login - AinReis Barber</title>
  <link rel="manifest" href="/manifest.json">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <div class="card auth-box">
      <div class="auth-logo">
        <img src="/img/logo-horizontal.png" alt="AinReis Barber" onerror="this.style.display='none'">
        <h2 style="color: var(--accent); margin:0;">AinReis Barber</h2>
      </div>

      <?php if (!empty($flash)): ?>
        <div class="flash <?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
          <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <form action="/login" method="POST">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" autocomplete="email" required>

        <label for="password">Senha</label>
        <div class="password-field">
          <input type="password" id="password" name="password" autocomplete="current-password" required>
          <button type="button" class="password-toggle" data-toggle-password="password">Mostrar</button>
        </div>

        <button type="submit">Entrar</button>
      </form>

      <div class="divider">ou acesse como cliente com</div>
      <a href="/auth/google" class="social-btn">
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5c-.3 1.5-1.1 2.8-2.4 3.6v3h3.9c2.3-2.1 3.5-5.2 3.5-8.8z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-3l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.2 0-5.9-2.1-6.9-5H1v3.1C3 21.3 7.2 24 12 24z"/><path fill="#FBBC05" d="M5.1 14.2c-.2-.7-.4-1.4-.4-2.2s.2-1.5.4-2.2V6.7H1C.4 8.3 0 10.1 0 12s.4 3.7 1 5.3l4.1-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4C18 1.2 15.2 0 12 0 7.2 0 3 2.7 1 6.7l4.1 3.1c1-2.9 3.7-5 6.9-5z"/></svg>
        Continuar com Google
      </a>
      <a href="/auth/icloud" class="social-btn">
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M19.4 13.7a4.9 4.9 0 0 0-4.7-4.8 5.8 5.8 0 0 0-10.9-1.6A4.2 4.2 0 0 0 4.5 15.7h14.6a3.4 3.4 0 0 0 .3-2z"/></svg>
        Continuar com iCloud
      </a>

      <p style="text-align:center; margin-top:16px; font-size:0.9rem;">
        <a href="/register" style="color:var(--accent); text-decoration:none;">Criar conta</a> · <a href="/" style="color:var(--muted); text-decoration:none;">Início</a>
      </p>
    </div>
  </div>
  <script src="/js/app.js"></script>
</body>
</html>