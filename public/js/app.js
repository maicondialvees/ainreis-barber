document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-toggle-password');
      const input = document.getElementById(targetId);
      if (!input) return;
      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      btn.setAttribute('aria-label', isPassword ? 'Ocultar senha' : 'Mostrar senha');
      btn.textContent = isPassword ? 'Ocultar' : 'Mostrar';
    });
  });

  const cpfInput = document.getElementById('cpf');
  if (cpfInput) {
    cpfInput.addEventListener('input', (e) => {
      let v = e.target.value.replace(/\D/g, '').slice(0, 11);
      v = v.replace(/(\d{3})(\d)/, '$1.$2');
      v = v.replace(/(\d{3})(\d)/, '$1.$2');
      v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
      e.target.value = v;
    });
  }

  document.querySelectorAll('input[name="client_phone"]').forEach((phoneInput) => {
    phoneInput.addEventListener('input', (e) => {
      let v = e.target.value.replace(/\D/g, '').slice(0, 11);
      if (v.length > 6) {
        v = v.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, '($1) $2-$3');
      } else if (v.length > 2) {
        v = v.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
      } else if (v.length > 0) {
        v = v.replace(/^(\d*)/, '($1');
      }
      e.target.value = v;
    });
  });
});
document.addEventListener('DOMContentLoaded', () => {
  const tabButtons = document.querySelectorAll('[data-tab-target]');
  const tabPanels = document.querySelectorAll('.tab-panel');
  if (tabButtons.length > 0) {
    const activateTab = (id) => {
      tabButtons.forEach((b) => b.classList.toggle('active', b.getAttribute('data-tab-target') === id));
      tabPanels.forEach((p) => p.classList.toggle('active', p.id === id));
      try { localStorage.setItem('ainreis_admin_tab', id); } catch (_) {}
    };
    tabButtons.forEach((btn) => {
      btn.addEventListener('click', () => activateTab(btn.getAttribute('data-tab-target')));
    });
    const saved = (() => { try { return localStorage.getItem('ainreis_admin_tab'); } catch (_) { return null; } })();
    const initial = saved && document.getElementById(saved) ? saved : tabButtons[0].getAttribute('data-tab-target');
    activateTab(initial);
  }

  const saleKind = document.getElementById('sale_kind');
  const serviceFields = document.getElementById('pdv-service-fields');
  const productFields = document.getElementById('pdv-product-fields');
  if (saleKind && serviceFields && productFields) {
    const syncPdv = () => {
      const isProd = saleKind.value === 'produto';
      serviceFields.style.display = isProd ? 'none' : 'block';
      productFields.style.display = isProd ? 'block' : 'none';
    };
    saleKind.addEventListener('change', syncPdv);
    syncPdv();
  }
});