<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel Admin - AinReis Barber</title>
  <link rel="manifest" href="/manifest.json">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <header>
      <a class="brand" href="/admin">
        <img src="/img/logo.png" alt="AinReis Barber" onerror="this.style.display='none'">
        <h1>Painel — AinReis Barber</h1>
      </a>
      <nav>
        <span style="color:var(--muted); font-size:0.9rem;">Olá, <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></span>
        <a href="/">Ver Site</a>
        <a href="/logout">Sair</a>
      </nav>
    </header>

    <?php if (!empty($flash)): ?>
      <div class="flash <?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
        <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <div class="grid">
      <div class="card">
        <div class="stat-label">Total de Agendamentos</div>
        <div class="stat-value"><?= count($appointments) ?></div>
      </div>
      <div class="card">
        <div class="stat-label">Pendentes</div>
        <div class="stat-value"><?= (int) $pendingCount ?></div>
      </div>
      <div class="card">
        <div class="stat-label">Faturamento Concluído (Serviços)</div>
        <div class="stat-value">R$ <?= number_format((float) $totalRevenue, 2, ',', '.') ?></div>
      </div>
      <div class="card">
        <div class="stat-label">Notificações Não Lidas</div>
        <div class="stat-value"><?= (int) $unreadCount ?></div>
        <button type="button" id="enablePushBtn" class="btn-outline btn-sm" style="margin-top:8px;">Ativar Alerta no Navegador</button>
      </div>
    </div>

    <div class="card" style="margin-bottom:24px;">
      <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px;">
        <h2 style="margin:0;">Notificações Recentes</h2>
        <form action="/admin/notificacoes/ler" method="POST" style="margin:0;">
          <button type="submit" class="btn-sm">Marcar como lidas</button>
        </form>
      </div>
      <?php if (empty($notifications)): ?>
        <p class="stat-label">Sem notificações até o momento.</p>
      <?php else: ?>
        <?php foreach ($notifications as $n): ?>
          <div class="list-item <?= (int) $n['is_read'] === 0 ? 'notif-unread' : '' ?>">
            <div>
              <strong><?= htmlspecialchars($n['title'], ENT_QUOTES, 'UTF-8') ?></strong>
              <div class="stat-label"><?= htmlspecialchars($n['message'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <small class="stat-label"><?= htmlspecialchars($n['created_at'], ENT_QUOTES, 'UTF-8') ?></small>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="card" style="margin-bottom:24px;">
      <h2>Agenda</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Data/Hora</th>
              <th>Cliente</th>
              <th>Barbeiro</th>
              <th>Serviço</th>
              <th>Valor</th>
              <th>Status</th>
              <th>Ação</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($appointments)): ?>
              <tr><td colspan="7" style="color:var(--muted); text-align:center;">Nenhum agendamento encontrado.</td></tr>
            <?php else: ?>
              <?php foreach ($appointments as $a): ?>
                <tr>
                  <td><?= date('d/m/Y', strtotime($a['appointment_date'])) ?> <?= htmlspecialchars($a['appointment_time'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td>
                    <?= htmlspecialchars($a['client_name'], ENT_QUOTES, 'UTF-8') ?><br>
                    <small style="color:var(--muted);"><?= htmlspecialchars($a['client_phone'], ENT_QUOTES, 'UTF-8') ?></small>
                  </td>
                  <td><?= htmlspecialchars($a['barber_name'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td><?= htmlspecialchars($a['service_name'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td class="price">R$ <?= number_format((float) $a['service_price'], 2, ',', '.') ?></td>
                  <td><span class="badge <?= htmlspecialchars($a['status'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($a['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                  <td>
                    <form action="/admin/agendamentos/status" method="POST" class="inline-form">
                      <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                      <select name="status">
                        <option value="pendente" <?= $a['status'] === 'pendente' ? 'selected' : '' ?>>Pendente</option>
                        <option value="confirmado" <?= $a['status'] === 'confirmado' ? 'selected' : '' ?>>Confirmado</option>
                        <option value="concluido" <?= $a['status'] === 'concluido' ? 'selected' : '' ?>>Concluído</option>
                        <option value="cancelado" <?= $a['status'] === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                      </select>
                      <button type="submit" class="btn-sm">OK</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="grid">
      <div class="card">
        <h2>Novo Produto (Bar / Cervejas / Cuidados)</h2>
        <form action="/admin/produtos" method="POST">
          <label for="product_name">Nome</label>
          <input type="text" id="product_name" name="name" placeholder="Ex: Corona Long Neck" required>
          <label for="product_category">Categoria</label>
          <select id="product_category" name="category">
            <option value="Cervejas">Cervejas</option>
            <option value="Bebidas">Bebidas</option>
            <option value="Cuidados">Cuidados</option>
          </select>
          <label for="product_price">Preço (R$)</label>
          <input type="text" id="product_price" name="price" placeholder="Ex: 14,00" required>
          <label for="product_stock">Estoque</label>
          <input type="number" id="product_stock" name="stock" value="12" min="0" required>
          <button type="submit">Cadastrar Produto</button>
        </form>
      </div>

      <div class="card">
        <h2>Novo Serviço</h2>
        <form action="/admin/servicos" method="POST">
          <label for="service_name">Nome</label>
          <input type="text" id="service_name" name="name" placeholder="Ex: Pigmentação" required>
          <label for="service_price">Valor (R$)</label>
          <input type="text" id="service_price" name="price" placeholder="Ex: 50,00" required>
          <label for="duration_minutes">Duração (min)</label>
          <input type="number" id="duration_minutes" name="duration_minutes" value="30" min="10" required>
          <button type="submit">Cadastrar Serviço</button>
        </form>
      </div>

      <div class="card">
        <h2>Novo Barbeiro</h2>
        <form action="/admin/barbeiros" method="POST">
          <label for="barber_name">Nome</label>
          <input type="text" id="barber_name" name="name" placeholder="Ex: Lucas Pereira" required>
          <label for="specialty">Especialidade</label>
          <input type="text" id="specialty" name="specialty" placeholder="Ex: Navalhado & Degradê">
          <button type="submit">Cadastrar Barbeiro</button>
        </form>
      </div>
    </div>

    <div class="card">
      <h2>Estoque Atual do Bar &amp; Produtos</h2>
      <?php foreach ($products as $product): ?>
        <div class="list-item">
          <div>
            <strong><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></strong>
            <span class="pill"><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <div class="price">R$ <?= number_format((float) $product['price'], 2, ',', '.') ?> · <?= (int) $product['stock'] ?> un.</div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <script>
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('/sw.js').catch(() => {});
    }
    const pushBtn = document.getElementById('enablePushBtn');
    if (pushBtn && 'Notification' in window) {
      pushBtn.addEventListener('click', async () => {
        const perm = await Notification.requestPermission();
        if (perm === 'granted') {
          new Notification('AinReis Barber', { body: 'Alertas de agendamento ativados neste navegador.' });
        }
      });
    }
  </script>
</body>
</html>