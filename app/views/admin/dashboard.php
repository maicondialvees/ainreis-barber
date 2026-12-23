<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#d4a373">
  <title>Gestão &amp; DRE - AinReis Barber</title>
  <link rel="manifest" href="/manifest.json">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <header>
      <a class="brand" href="/admin">
        <img src="/img/logo-horizontal.png" alt="AinReis Barber" onerror="this.style.display='none'">
        <h1>AinReis Barber — Gestão</h1>
      </a>
      <nav>
        <span style="color:var(--muted); font-size:0.9rem;"><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></span>
        <a href="/">Portal Cliente</a>
        <a href="/logout">Sair</a>
      </nav>
    </header>

    <?php if (!empty($flash)): ?>
      <div class="flash <?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <!-- Menu por Nichos / Sessões -->
    <nav class="tabs-nav" aria-label="Sessões do painel">
      <button type="button" class="tab-btn active" data-tab-target="tab-geral">Visão Geral</button>
      <button type="button" class="tab-btn" data-tab-target="tab-agenda">Agenda (<?= (int) $pendingCount ?>)</button>
      <button type="button" class="tab-btn" data-tab-target="tab-pdv">Caixa (PDV)</button>
      <button type="button" class="tab-btn" data-tab-target="tab-dre">Financeiro &amp; DRE</button>
      <button type="button" class="tab-btn" data-tab-target="tab-equipe">Equipe &amp; Serviços</button>
      <button type="button" class="tab-btn" data-tab-target="tab-produtos">Bar &amp; Produtos</button>
    </nav>

    <!-- 1. VISÃO GERAL -->
    <section id="tab-geral" class="tab-panel active">
      <div class="kpi-grid">
        <div class="card"><div class="stat-label">Saldo de Caixa</div><div class="stat-value">R$ <?= number_format($dre['saldo_caixa'], 2, ',', '.') ?></div></div>
        <div class="card"><div class="stat-label">Receita Bruta (período)</div><div class="stat-value">R$ <?= number_format($dre['receita_bruta'], 2, ',', '.') ?></div></div>
        <div class="card"><div class="stat-label">Resultado Líquido (DRE)</div><div class="stat-value <?= $dre['resultado_liquido'] < 0 ? 'neg' : 'pos' ?>">R$ <?= number_format($dre['resultado_liquido'], 2, ',', '.') ?></div></div>
        <div class="card"><div class="stat-label">Pendentes / Alertas</div><div class="stat-value"><?= (int) $pendingCount ?> / <?= (int) $unreadCount ?></div></div>
      </div>

      <div class="grid">
        <div class="card">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:10px;">
            <h2 style="margin:0;">Notificações</h2>
            <form action="/admin/notificacoes/ler" method="POST" style="margin:0;"><button type="submit" class="btn-sm">Marcar lidas</button></form>
          </div>
          <?php if (empty($notifications)): ?>
            <p class="stat-label">Nenhuma notificação por enquanto.</p>
          <?php else: ?>
            <?php foreach ($notifications as $n): ?>
              <div class="list-item <?= (int) $n['is_read'] === 0 ? 'notif-unread' : '' ?>">
                <div><strong><?= htmlspecialchars($n['title'], ENT_QUOTES, 'UTF-8') ?></strong><div class="stat-label"><?= htmlspecialchars($n['message'], ENT_QUOTES, 'UTF-8') ?></div></div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <div class="card">
          <h2>Resumo Rápido</h2>
          <div class="list-item"><span>Funcionários ativos</span><span class="price"><?= count($barbers) ?></span></div>
          <div class="list-item"><span>Cortes &amp; serviços</span><span class="price"><?= count($services) ?></span></div>
          <div class="list-item"><span>Produtos em estoque</span><span class="price"><?= count($products) ?></span></div>
        </div>
      </div>
    </section>

    <!-- 2. AGENDA -->
    <section id="tab-agenda" class="tab-panel">
      <div class="card">
        <h2>Agenda de Clientes</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Data/Hora</th><th>Cliente</th><th>Funcionário</th><th>Serviço</th><th>Status</th><th>Ação</th></tr></thead>
            <tbody>
              <?php if (empty($appointments)): ?>
                <tr><td colspan="6" class="stat-label">Nenhum agendamento encontrado.</td></tr>
              <?php else: ?>
                <?php foreach ($appointments as $a): ?>
                  <tr>
                    <td><?= date('d/m/Y', strtotime($a['appointment_date'])) ?> <?= htmlspecialchars($a['appointment_time'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                      <?= htmlspecialchars($a['client_name'], ENT_QUOTES, 'UTF-8') ?><br>
                      <small class="stat-label"><?= htmlspecialchars($a['client_phone'], ENT_QUOTES, 'UTF-8') ?></small>
                      <a class="wa-link" target="_blank" rel="noopener" href="https://wa.me/55<?= preg_replace('/\D+/', '', $a['client_phone']) ?>?text=<?= urlencode('Olá ' . $a['client_name'] . ', confirmando seu horário na AinReis Barber dia ' . date('d/m/Y', strtotime($a['appointment_date'])) . ' às ' . $a['appointment_time'] . '.') ?>">WhatsApp</a>
                    </td>
                    <td><?= htmlspecialchars($a['barber_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($a['service_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="badge <?= htmlspecialchars($a['status'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($a['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td>
                      <form action="/admin/agendamentos/status" method="POST" class="inline-form">
                        <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                        <select name="status">
                          <?php foreach (['pendente','confirmado','concluido','cancelado'] as $st): ?>
                            <option value="<?= $st ?>" <?= $a['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                          <?php endforeach; ?>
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
    </section>

    <!-- 3. CAIXA (PDV) -->
    <section id="tab-pdv" class="tab-panel">
      <div class="grid">
        <div class="card">
          <h2>Nova Venda</h2>
          <form action="/admin/caixa/venda" method="POST">
            <label for="sale_kind">Tipo de venda</label>
            <select id="sale_kind" name="sale_kind">
              <option value="servico">Corte / Serviço (com comissão)</option>
              <option value="produto">Produto / Bar (baixa estoque)</option>
            </select>

            <div id="pdv-service-fields">
              <label for="barber_id_sale">Funcionário</label>
              <select id="barber_id_sale" name="barber_id">
                <?php foreach ($barbers as $b): ?><option value="<?= (int) $b['id'] ?>"><?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?> (<?= (float) $b['commission_rate'] ?>%)</option><?php endforeach; ?>
              </select>
              <label for="service_id_sale">Corte / Serviço</label>
              <select id="service_id_sale" name="service_id">
                <?php foreach ($services as $s): ?><option value="<?= (int) $s['id'] ?>"><?= htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8') ?> — R$ <?= number_format((float) $s['price'], 2, ',', '.') ?></option><?php endforeach; ?>
              </select>
            </div>

            <div id="pdv-product-fields" style="display:none;">
              <label for="product_id_sale">Produto</label>
              <select id="product_id_sale" name="product_id">
                <?php foreach ($products as $p): ?><option value="<?= (int) $p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?> (est. <?= (int) $p['stock'] ?>) — R$ <?= number_format((float) $p['price'], 2, ',', '.') ?></option><?php endforeach; ?>
              </select>
              <label for="qty_sale">Quantidade</label>
              <input type="number" id="qty_sale" name="quantity" value="1" min="1">
            </div>

            <label>Pagamento / Taxa (R$)</label>
            <div style="display:flex; gap:8px;">
              <select name="payment_method"><option value="pix">PIX</option><option value="cartao">Cartão</option><option value="dinheiro">Dinheiro</option></select>
              <input type="text" name="fee_amount" placeholder="Taxa 0,00" value="0">
            </div>
            <label for="entry_date_sale">Data</label>
            <input type="date" id="entry_date_sale" name="entry_date" value="<?= date('Y-m-d') ?>">
            <button type="submit">Registrar Venda</button>
          </form>
        </div>

        <div class="card">
          <h2>Lançar Despesa</h2>
          <form action="/admin/caixa/despesa" method="POST">
            <label>Descrição</label><input type="text" name="description" placeholder="Ex: Aluguel, Energia, Gelo" required>
            <label>Valor (R$)</label><input type="text" name="amount" required>
            <label>Data</label><input type="date" name="entry_date" value="<?= date('Y-m-d') ?>">
            <button type="submit" class="btn-outline">Registrar Despesa</button>
          </form>
        </div>
      </div>
    </section>

    <!-- 4. FINANCEIRO & DRE -->
    <section id="tab-dre" class="tab-panel">
      <div class="card" style="margin-bottom:16px;">
        <form method="GET" action="/admin" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
          <div style="flex:1; min-width:160px;">
            <label for="start" style="margin-top:0;">Período inicial</label>
            <input type="date" id="start" name="start" value="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>">
          </div>
          <div style="flex:1; min-width:160px;">
            <label for="end" style="margin-top:0;">Período final</label>
            <input type="date" id="end" name="end" value="<?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>">
          </div>
          <button type="submit" class="btn-sm" style="height:44px;">Filtrar</button>
          <a class="btn btn-outline btn-sm" style="height:44px; line-height:30px;" href="/admin/dre.csv?start=<?= urlencode($startDate) ?>&end=<?= urlencode($endDate) ?>">Exportar CSV</a>
        </form>
      </div>

      <div class="card">
        <h2>DRE Gerencial</h2>
        <div class="table-wrap">
          <table class="dre-table">
            <thead><tr><th>Descrição</th><th class="num">Valor (R$)</th></tr></thead>
            <tbody>
              <tr><td>(+) Receita Cortes &amp; Serviços</td><td class="num">R$ <?= number_format($dre['receita_servicos'], 2, ',', '.') ?></td></tr>
              <tr><td>(+) Receita Bar &amp; Produtos</td><td class="num">R$ <?= number_format($dre['receita_produtos'], 2, ',', '.') ?></td></tr>
              <tr class="dre-total"><td>(=) Receita Bruta Total</td><td class="num">R$ <?= number_format($dre['receita_bruta'], 2, ',', '.') ?></td></tr>
              <tr><td>(-) Taxas de Cartão / Gateway</td><td class="num neg">-R$ <?= number_format($dre['taxas_cartao'], 2, ',', '.') ?></td></tr>
              <tr><td>(=) Receita Líquida</td><td class="num">R$ <?= number_format($dre['receita_liquida'], 2, ',', '.') ?></td></tr>
              <tr><td>(-) CMV / Custo dos Produtos</td><td class="num neg">-R$ <?= number_format($dre['cmv_produtos'], 2, ',', '.') ?></td></tr>
              <tr><td>(=) Lucro Bruto</td><td class="num">R$ <?= number_format($dre['lucro_bruto'], 2, ',', '.') ?></td></tr>
              <tr><td>(-) Comissões de Funcionários</td><td class="num neg">-R$ <?= number_format($dre['comissoes_barbeiros'], 2, ',', '.') ?></td></tr>
              <tr><td>(-) Despesas Operacionais</td><td class="num neg">-R$ <?= number_format($dre['despesas_operacionais'], 2, ',', '.') ?></td></tr>
              <tr class="dre-total"><td>(=) Resultado Líquido</td><td class="num <?= $dre['resultado_liquido'] < 0 ? 'neg' : 'pos' ?>">R$ <?= number_format($dre['resultado_liquido'], 2, ',', '.') ?></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- 5. EQUIPE & SERVIÇOS -->
    <section id="tab-equipe" class="tab-panel">
      <div class="grid">
        <div class="card">
          <h2>Cadastrar Funcionário</h2>
          <form action="/admin/barbeiros" method="POST">
            <label>Nome</label><input type="text" name="name" required>
            <label>Cargo / Função</label><input type="text" name="role_title" value="Barbeiro">
            <label>Especialidade</label><input type="text" name="specialty" placeholder="Degradê, Barba, Visagismo">
            <label>Comissão (%)</label><input type="text" name="commission_rate" value="40">
            <button type="submit">Salvar Funcionário</button>
          </form>
        </div>

        <div class="card">
          <h2>Equipe Ativa</h2>
          <?php foreach ($barbers as $b): ?>
            <div class="list-item">
              <div><strong><?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?></strong><div class="stat-label"><?= htmlspecialchars($b['role_title'] ?? 'Barbeiro', ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars((string) $b['specialty'], ENT_QUOTES, 'UTF-8') ?></div></div>
              <div class="price"><?= number_format((float) $b['commission_rate'], 0) ?>%</div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="grid" style="margin-top:16px;">
        <div class="card">
          <h2>Cadastrar Corte / Serviço</h2>
          <form action="/admin/servicos" method="POST">
            <label>Nome</label><input type="text" name="name" required>
            <label>Valor (R$)</label><input type="text" name="price" required>
            <label>Duração (min)</label><input type="number" name="duration_minutes" value="30" min="10">
            <button type="submit">Salvar Serviço</button>
          </form>
        </div>

        <div class="card">
          <h2>Serviços Cadastrados</h2>
          <?php foreach ($services as $s): ?>
            <div class="list-item">
              <div><strong><?= htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8') ?></strong><div class="stat-label"><?= (int) $s['duration_minutes'] ?> min</div></div>
              <div class="price">R$ <?= number_format((float) $s['price'], 2, ',', '.') ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 6. BAR & PRODUTOS -->
    <section id="tab-produtos" class="tab-panel">
      <div class="grid">
        <div class="card">
          <h2>Cadastrar Produto</h2>
          <form action="/admin/produtos" method="POST">
            <label>Nome</label><input type="text" name="name" required>
            <label>Categoria</label>
            <select name="category"><option value="Cervejas">Cervejas</option><option value="Bebidas">Bebidas</option><option value="Cuidados">Cuidados</option></select>
            <label>Custo Unitário (R$)</label><input type="text" name="cost_price" value="0">
            <label>Preço de Venda (R$)</label><input type="text" name="price" required>
            <label>Estoque inicial</label><input type="number" name="stock" value="12" min="0" required>
            <button type="submit">Salvar Produto</button>
          </form>
        </div>

        <div class="card">
          <h2>Estoque Atual</h2>
          <?php foreach ($products as $p): ?>
            <div class="list-item">
              <div>
                <strong><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                <span class="pill"><?= htmlspecialchars($p['category'], ENT_QUOTES, 'UTF-8') ?></span>
                <div class="stat-label">Custo R$ <?= number_format((float) $p['cost_price'], 2, ',', '.') ?></div>
              </div>
              <div class="price">
                R$ <?= number_format((float) $p['price'], 2, ',', '.') ?> · <?= (int) $p['stock'] ?> un.<?php if ((int) $p['stock'] <= 5): ?><span class="stock-low">Baixo</span><?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </div>
  <script src="/js/app.js"></script>
</body>
</html>