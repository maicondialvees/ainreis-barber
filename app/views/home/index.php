<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#d4a373">
  <title>AinReis Barber - Agendamento e Bar</title>
  <link rel="manifest" href="/manifest.json">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <header>
      <a class="brand" href="/">
        <img src="/img/logo.png" alt="AinReis Barber" onerror="this.style.display='none'">
        <h1>AinReis Barber</h1>
      </a>
      <nav>
        <a href="/">Agendar</a>
        <a href="#produtos">Bar &amp; Produtos</a>
        <?php if (!empty($_SESSION['user'])): ?>
          <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
            <a href="/admin">Painel Admin</a>
          <?php endif; ?>
          <a href="/logout">Sair</a>
        <?php else: ?>
          <a href="/login">Entrar</a>
          <a href="/register">Criar conta</a>
        <?php endif; ?>
      </nav>
    </header>

    <?php if (!empty($flash)): ?>
      <div class="flash <?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
        <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <div class="grid">
      <div class="card">
        <h2>Agende seu horário</h2>
        <form action="/agendar" method="POST">
          <label for="client_name">Seu Nome</label>
          <input type="text" id="client_name" name="client_name" value="<?= htmlspecialchars($_SESSION['user']['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Ex: João Silva" required>

          <label for="client_phone">WhatsApp / Telefone</label>
          <input type="text" id="client_phone" name="client_phone" placeholder="(61) 99999-9999" required>

          <label for="barber_id">Barbeiro</label>
          <select id="barber_id" name="barber_id" required>
            <option value="">Selecione um barbeiro</option>
            <?php foreach ($barbers as $barber): ?>
              <option value="<?= (int) $barber['id'] ?>">
                <?= htmlspecialchars($barber['name'], ENT_QUOTES, 'UTF-8') ?>
                <?= !empty($barber['specialty']) ? ' - ' . htmlspecialchars($barber['specialty'], ENT_QUOTES, 'UTF-8') : '' ?>
              </option>
            <?php endforeach; ?>
          </select>

          <label for="service_id">Serviço</label>
          <select id="service_id" name="service_id" required>
            <option value="">Selecione um serviço</option>
            <?php foreach ($services as $service): ?>
              <option value="<?= (int) $service['id'] ?>">
                <?= htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8') ?> — R$ <?= number_format((float) $service['price'], 2, ',', '.') ?> (<?= (int) $service['duration_minutes'] ?> min)
              </option>
            <?php endforeach; ?>
          </select>

          <label for="appointment_date">Data</label>
          <input type="date" id="appointment_date" name="appointment_date" min="<?= date('Y-m-d') ?>" required>

          <label for="appointment_time">Horário</label>
          <select id="appointment_time" name="appointment_time" required>
            <option value="">Selecione o horário</option>
            <?php
            $times = ['09:00','09:30','10:00','10:30','11:00','11:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30','17:00','17:30','18:00','18:30','19:00'];
            foreach ($times as $t):
            ?>
              <option value="<?= $t ?>"><?= $t ?></option>
            <?php endforeach; ?>
          </select>

          <button type="submit">Confirmar Agendamento</button>
        </form>
      </div>

      <div>
        <div class="card" style="margin-bottom:20px;">
          <h2>Serviços</h2>
          <?php foreach ($services as $service): ?>
            <div class="list-item">
              <div>
                <strong><?= htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                <div class="stat-label"><?= (int) $service['duration_minutes'] ?> min</div>
              </div>
              <div class="price">R$ <?= number_format((float) $service['price'], 2, ',', '.') ?></div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="card" id="produtos">
          <h2>Bar &amp; Produtos (Cervejas, Bebidas e Cuidados)</h2>
          <?php if (empty($products)): ?>
            <p class="stat-label">Nenhum produto disponível no momento.</p>
          <?php else: ?>
            <?php foreach ($products as $product): ?>
              <div class="list-item">
                <div>
                  <strong><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                  <span class="pill"><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></span>
                  <div class="stat-label">Estoque: <?= (int) $product['stock'] ?> un.</div>
                </div>
                <div class="price">R$ <?= number_format((float) $product['price'], 2, ',', '.') ?></div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="card">
      <h2>App Mobile (PWA / Play Store &amp; App Store)</h2>
      <p class="stat-label">
        Instale o AinReis Barber na tela inicial do celular pelo navegador. Para publicar na Google Play e na App Store, basta apontar um wrapper Capacitor ou TWA para a URL pública do deploy.
      </p>
      <button type="button" id="installAppBtn" class="btn-outline" style="display:none;">Instalar Aplicativo</button>
    </div>
  </div>

  <script>
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('/sw.js').catch(() => {});
    }
    let deferredPrompt = null;
    const installBtn = document.getElementById('installAppBtn');
    window.addEventListener('beforeinstallprompt', (e) => {
      e.preventDefault();
      deferredPrompt = e;
      if (installBtn) installBtn.style.display = 'block';
    });
    if (installBtn) {
      installBtn.addEventListener('click', async () => {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        await deferredPrompt.userChoice;
        deferredPrompt = null;
        installBtn.style.display = 'none';
      });
    }
  </script>
</body>
</html>