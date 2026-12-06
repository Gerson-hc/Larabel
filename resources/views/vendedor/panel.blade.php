<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>FeriApp - Panel del Vendedor</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
    body { background-color: #163a2b; color: #1f2933; min-height: 100vh; }

    header {
      background-color: #123124;
      color: #ffffff;
      padding: 12px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      border-bottom: 2px solid #23533e;
    }
    .header-left { display: flex; align-items: center; gap: 16px; }
    .logo-img { height: 50px; width: auto; object-fit: contain; }
    .header-title h1 { font-size: 20px; font-weight: bold; }
    .header-title p { font-size: 13px; color: #b7e4c7; margin-top: 2px; }

    .header-right { display: flex; align-items: center; gap: 12px; }
    .user-badge { text-align: right; }
    .user-badge strong { display: block; font-size: 14px; }
    .status-pill {
      display: inline-block;
      margin-top: 3px;
      background-color: #2d6a4f;
      color: #d8f3dc;
      font-size: 11px;
      padding: 2px 8px;
      border-radius: 999px;
    }

    .app-container {
      display: grid;
      grid-template-columns: 95px 1fr 290px;
      gap: 14px;
      padding: 14px;
      min-height: calc(100vh - 76px);
    }

    aside.sidebar {
      background-color: #1b4332;
      border-radius: 16px;
      padding: 12px 6px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      color: #ffffff;
    }
    .nav-btn {
      width: 100%;
      background: transparent;
      border: none;
      color: #d8f3dc;
      padding: 10px 4px;
      border-radius: 12px;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 4px;
      font-size: 12px;
    }
    .nav-btn:hover, .nav-btn.active {
      background-color: #2d6a4f;
      color: #ffffff;
      font-weight: bold;
    }
    .nav-icon { font-size: 20px; }

    .main-content { display: flex; flex-direction: column; gap: 14px; }

    .card {
      background-color: #f4f6f5;
      border-radius: 16px;
      padding: 16px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.18);
    }
    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
      gap: 10px;
      flex-wrap: wrap;
    }
    .card-title { font-size: 18px; font-weight: bold; color: #163a2b; }

    .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
    .stat-box {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 14px;
      display: flex;
      align-items: center;
      gap: 12px;
      border: 1px solid #e2e8f0;
    }
    .stat-icon {
      width: 44px; height: 44px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 20px; background-color: #e8f5e9;
    }
    .stat-label { font-size: 12px; color: #52606d; }
    .stat-value { font-size: 20px; font-weight: bold; margin-top: 2px; }
    .val-green { color: #1b4332; }
    .val-orange { color: #e65100; }
    .val-red { color: #c62828; }

    .btn {
      border: none; border-radius: 8px; padding: 8px 12px;
      font-size: 13px; font-weight: bold; cursor: pointer; color: #ffffff;
    }
    .btn-orange { background-color: #ef6c00; }
    .btn-orange:hover { background-color: #d85b00; }
    .btn-green { background-color: #2e7d32; }
    .btn-green:hover { background-color: #1b5e20; }
    .btn-dark-green { background-color: #1b4332; }

    table { width: 100%; border-collapse: collapse; background-color: #ffffff; border-radius: 12px; overflow: hidden; }
    th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #edf2f7; font-size: 13px; }
    th { background-color: #eef2f0; color: #323f4b; font-weight: bold; }

    .badge { display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: bold; color: #ffffff; }
    .badge-registrada { background-color: #4b5563; }
    .badge-lista { background-color: #ef6c00; }
    .badge-entregada { background-color: #2e7d32; }
    .badge-bajo { background-color: #c62828; }

    .pos-panel {
      background-color: #f4f6f5;
      border-radius: 16px;
      padding: 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.18);
    }
    .search-input { width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid #cbd2d9; margin-top: 8px; margin-bottom: 10px; font-size: 13px; }
    .pos-product-list { max-height: 150px; overflow-y: auto; display: flex; flex-direction: column; gap: 6px; margin-bottom: 10px; }
    .pos-item-row { background: #ffffff; padding: 7px 10px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; border: 1px solid #e2e8f0; }
    .cart-box { background: #ffffff; border-radius: 10px; padding: 10px; min-height: 110px; border: 1px solid #e2e8f0; font-size: 12px; }
    .cart-line { display: flex; justify-content: space-between; margin-bottom: 6px; padding-bottom: 4px; border-bottom: 1px dashed #e2e8f0; }
    .cart-total { margin-top: 8px; font-weight: bold; font-size: 14px; color: #163a2b; display: flex; justify-content: space-between; }
    .pos-actions { display: flex; flex-direction: column; gap: 8px; }
    .pay-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .pay-btn { padding: 9px; border: 2px solid transparent; border-radius: 8px; color: #ffffff; font-weight: bold; font-size: 12px; cursor: pointer; }
    .pay-btn.selected { border-color: #102a43; outline: 2px solid #ffffff; }
    .btn-efectivo { background-color: #2e7d32; }
    .btn-nequi { background-color: #c62828; }
    .btn-confirmar { background-color: #2e7d32; padding: 11px; font-size: 14px; }

    .toast {
      position: fixed; bottom: 18px; right: 18px;
      background-color: #123124; color: #ffffff;
      border-left: 5px solid #ef6c00; padding: 12px 16px;
      border-radius: 10px; box-shadow: 0 6px 18px rgba(0,0,0,0.35);
      font-size: 13px; display: none; z-index: 999;
    }
  </style>
</head>
<body>

  <header>
    <div class="header-left">
      <img src="{{ asset('images/feriapp-logo.png') }}" alt="Logo FeriApp" class="logo-img" onerror="this.style.display='none'" />
      <div class="header-title">
        <h1>Panel de Vendedor - {{ $local->codigo ?? 'Local A-01' }}: {{ $local->nombre ?? 'Frutas Don Carlos' }}</h1>
        <p>📍 {{ $local->nombre_plaza ?? 'Plaza de Mercado La Perseverancia' }}{{ !empty($local->localidad) ? ', ' . $local->localidad : ', Bogotá' }}</p>
      </div>
    </div>
    <div class="header-right">
      <div class="user-badge">
        <strong>Vendedor Local</strong>
        <span class="status-pill">● {{ strtoupper($local->estado ?? 'ACTIVO') }}</span>
      </div>
    </div>
  </header>

  <div class="app-container">
    <aside class="sidebar">
      <button class="nav-btn active" onclick="cambiarSeccion('inicio', this)">
        <span class="nav-icon">🏠</span>
        <span>Inicio</span>
      </button>
      <button class="nav-btn" onclick="cambiarSeccion('pedidos', this)">
        <span class="nav-icon">📋</span>
        <span>Pedidos</span>
      </button>
      <button class="nav-btn" onclick="cambiarSeccion('inventario', this)">
        <span class="nav-icon">📦</span>
        <span>Inventario</span>
      </button>
    </aside>

    <main class="main-content">
      <section class="card" id="sec-resumen">
        <div class="card-header">
          <h2 class="card-title">Resumen de hoy</h2>
        </div>
        <div class="stats-grid">
          <div class="stat-box">
            <div class="stat-icon">💵</div>
            <div>
              <div class="stat-label">Ventas del Día</div>
              <div class="stat-value val-green" id="stat-ventas">$0 COP</div>
            </div>
          </div>
          <div class="stat-box">
            <div class="stat-icon">📋</div>
            <div>
              <div class="stat-label">Pedidos por Alistar</div>
              <div class="stat-value val-orange" id="stat-pedidos">0</div>
            </div>
          </div>
          <div class="stat-box">
            <div class="stat-icon">⚠️</div>
            <div>
              <div class="stat-label">Productos con bajo stock</div>
              <div class="stat-value val-red" id="stat-bajo-stock">0</div>
            </div>
          </div>
        </div>
      </section>

      <section class="card" id="sec-pedidos">
        <div class="card-header">
          <h2 class="card-title">Alistamiento de Pedidos</h2>
        </div>
        <table>
          <thead>
            <tr>
              <th>Pedido / Cliente</th>
              <th>Fecha</th>
              <th>Total</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody id="tabla-pedidos"></tbody>
        </table>
      </section>

      <section class="card" id="sec-inventario">
        <div class="card-header">
          <h2 class="card-title">Gestión de Inventario</h2>
        </div>
        <table>
          <thead>
            <tr>
              <th>Nombre</th>
              <th>Categoría</th>
              <th>Cantidad</th>
              <th>Precio</th>
              <th>Ajustar</th>
            </tr>
          </thead>
          <tbody id="tabla-inventario"></tbody>
        </table>
      </section>
    </main>

    <section class="pos-panel">
      <div>
        <h2 class="card-title">Caja Rápida (POS)</h2>
        <input type="text" id="buscador-pos" class="search-input" placeholder="🔍 Buscador de producto" oninput="renderPosProductos()" />
        <div class="pos-product-list" id="lista-pos-productos"></div>
        <strong style="font-size:13px; color:#323f4b;">Lista de Compra</strong>
        <div class="cart-box" id="carrito-pos"></div>
      </div>

      <div class="pos-actions">
        <div class="pay-row">
          <button type="button" class="pay-btn btn-efectivo selected" onclick="seleccionarPago('Efectivo', this)">Efectivo</button>
          <button type="button" class="pay-btn btn-nequi" onclick="seleccionarPago('Nequi/Daviplata', this)">Nequi/Daviplata</button>
        </div>
        <button type="button" class="btn btn-confirmar" onclick="confirmarVentaPos()">Confirmar Venta</button>
      </div>
    </section>
  </div>

  <div class="toast" id="toast-alerta"></div>

  <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let ventasHoy = Number(@json($ventasHoy ?? 0));
    let medioPagoSeleccionado = 'Efectivo';
    let carrito = [];

    let inventario = @json($productos).map(p => ({
      id: Number(p.id_producto),
      nombre: p.nombre,
      categoria: p.categoria,
      cantidad: Number(p.cantidad),
      stockMinimo: Number(p.stock_minimo),
      unidad: p.unidad_medida,
      precio: Number(p.precio)
    }));

    let pedidos = @json($pedidos).map(p => ({
      id: Number(p.id_venta),
      cliente: `${p.nombres} ${p.apellidos}`,
      fecha: p.fecha,
      estado: p.estado,
      total: Number(p.total)
    }));

    function formatoCOP(v) { return '$' + Number(v).toLocaleString('es-CO') + ' COP'; }

    function mostrarToast(msg) {
      const t = document.getElementById('toast-alerta');
      t.textContent = msg; t.style.display = 'block';
      clearTimeout(window.tTimer);
      window.tTimer = setTimeout(() => { t.style.display = 'none'; }, 3500);
    }

    async function parseJsonSafe(res) {
      const text = await res.text();
      try {
        return JSON.parse(text);
      } catch (_) {
        return { ok: false, message: 'Respuesta inesperada del servidor.' };
      }
    }

    function actualizarResumen() {
      document.getElementById('stat-ventas').textContent = formatoCOP(ventasHoy);
      document.getElementById('stat-pedidos').textContent = pedidos.filter(p => p.estado !== 'entregada' && p.estado !== 'cancelada').length;
      document.getElementById('stat-bajo-stock').textContent = inventario.filter(i => i.cantidad <= i.stockMinimo).length;
    }

    function renderPedidos() {
      const tbody = document.getElementById('tabla-pedidos');
      tbody.innerHTML = '';
      if (!pedidos.length) {
        tbody.innerHTML = '<tr><td colspan="4" style="color:#7b8794;">Sin pedidos registrados para este local.</td></tr>';
        return;
      }
      pedidos.forEach(p => {
        let tag = '', btn = '';
        if (p.estado === 'registrada') {
          tag = '<span class="badge badge-registrada">Registrado</span>';
          btn = `<button class="btn btn-orange" onclick="cambiarEstado(${p.id}, 'lista')">Marcar como Listo</button>`;
        } else if (p.estado === 'lista') {
          tag = '<span class="badge badge-lista">Listo para Entrega</span>';
          btn = `<button class="btn btn-green" onclick="cambiarEstado(${p.id}, 'entregada')">Entregar</button>`;
        } else {
          tag = `<span class="badge badge-entregada">${p.estado}</span>`;
          btn = '<span style="color:#2e7d32; font-weight:bold;">✓ Completado</span>';
        }
        tbody.innerHTML += `
          <tr>
            <td>${tag}<br><strong>#${p.id} - ${p.cliente}</strong></td>
            <td>${p.fecha}</td>
            <td><strong>$${p.total.toLocaleString('es-CO')}</strong></td>
            <td>${btn}</td>
          </tr>`;
      });
    }

    async function cambiarEstado(id, nuevoEstado) {
      try {
        const res = await fetch(`/vendedor/pedidos/${id}/estado`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ estado: nuevoEstado })
        });
        const data = await parseJsonSafe(res);
        if (!res.ok || !data.ok) return mostrarToast(data.message || 'No se pudo actualizar el pedido.');
        const p = pedidos.find(item => item.id === id);
        if (p) p.estado = nuevoEstado;
        mostrarToast(`Pedido #${id} actualizado a ${nuevoEstado}.`);
        renderAll();
      } catch (_) {
        mostrarToast('Error de conexión con el servidor.');
      }
    }

    function renderInventario() {
      const tbody = document.getElementById('tabla-inventario');
      tbody.innerHTML = '';
      if (!inventario.length) {
        tbody.innerHTML = '<tr><td colspan="5" style="color:#7b8794;">Sin productos activos en el inventario.</td></tr>';
        return;
      }
      inventario.forEach(i => {
        const alerta = i.cantidad <= i.stockMinimo ? ' <span class="badge badge-bajo">Stock Bajo</span>' : '';
        tbody.innerHTML += `
          <tr>
            <td><strong>${i.nombre}</strong></td>
            <td>${i.categoria}</td>
            <td>${i.cantidad} ${i.unidad}${alerta}</td>
            <td>$${i.precio.toLocaleString('es-CO')}/${i.unidad}</td>
            <td>
              <button type="button" class="btn btn-green" style="padding:4px 9px;" onclick="ajustarStockBackend(${i.id}, 1)">+</button>
              <button type="button" class="btn btn-orange" style="padding:4px 9px;" onclick="ajustarStockBackend(${i.id}, -1)">-</button>
            </td>
          </tr>`;
      });
    }

    async function ajustarStockBackend(idProducto, delta) {
      try {
        const res = await fetch(`/vendedor/inventario/${idProducto}/stock`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ delta })
        });
        const data = await parseJsonSafe(res);
        if (!res.ok || !data.ok) {
          return mostrarToast(data.message || 'No se pudo actualizar el stock.');
        }
        const pr = inventario.find(x => x.id === idProducto);
        if (pr) pr.cantidad = Number(data.cantidad);
        mostrarToast('Inventario actualizado.');
        actualizarResumen();
        renderInventario();
      } catch (_) {
        mostrarToast('Error de conexión con el servidor.');
      }
    }

    function renderPosProductos() {
      const txt = document.getElementById('buscador-pos').value.toLowerCase();
      const cont = document.getElementById('lista-pos-productos');
      cont.innerHTML = '';
      inventario.filter(p => p.nombre.toLowerCase().includes(txt)).forEach(p => {
        cont.innerHTML += `
          <div class="pos-item-row">
            <span><strong>${p.nombre}</strong> ($${p.precio.toLocaleString('es-CO')})</span>
            <button class="btn btn-dark-green" style="padding:4px 8px; font-size:11px;" onclick="agregarAlCarrito(${p.id})">+ Agregar</button>
          </div>`;
      });
    }

    function agregarAlCarrito(id) {
      const pr = inventario.find(x => x.id === id);
      if (!pr || pr.cantidad <= 0) return mostrarToast('Sin stock disponible.');
      const ex = carrito.find(c => c.id === id);
      if (ex) {
        if (ex.cant + 1 > pr.cantidad) return mostrarToast('No hay suficiente stock.');
        ex.cant = Number((ex.cant + 1).toFixed(2));
      } else {
        carrito.push({ id: pr.id, nombre: pr.nombre, unidad: pr.unidad, precio: pr.precio, cant: 1 });
      }
      renderCarrito();
    }

    function cambiarCantidadCarrito(id, delta) {
      const idx = carrito.findIndex(c => c.id === id);
      if (idx === -1) return;
      const pr = inventario.find(x => x.id === id);
      const nuevaCant = Number((carrito[idx].cant + delta).toFixed(2));

      if (nuevaCant <= 0) {
        carrito.splice(idx, 1);
      } else if (pr && nuevaCant > pr.cantidad) {
        return mostrarToast('Supera el stock disponible.');
      } else {
        carrito[idx].cant = nuevaCant;
      }
      renderCarrito();
    }

    function limpiarCarrito() {
      carrito = [];
      renderCarrito();
    }

    function renderCarrito() {
      const box = document.getElementById('carrito-pos');
      if (!carrito.length) return box.innerHTML = '<span style="color:#7b8794;">Agrega productos...</span>';
      let tot = 0, html = '';
      carrito.forEach(i => {
        const sub = i.cant * i.precio;
        tot += sub;
        html += `
          <div class="cart-line">
            <span>${i.nombre} <strong>x${i.cant}</strong> ${i.unidad}</span>
            <span>
              <strong>$${sub.toLocaleString('es-CO')}</strong>
              <button type="button" onclick="cambiarCantidadCarrito(${i.id}, 1)" style="margin-left:4px; padding:1px 5px; cursor:pointer;">+</button>
              <button type="button" onclick="cambiarCantidadCarrito(${i.id}, -1)" style="padding:1px 5px; cursor:pointer;">-</button>
            </span>
          </div>`;
      });
      html += `
        <div class="cart-total">
          <span>Total (${medioPagoSeleccionado}):</span>
          <span>$${tot.toLocaleString('es-CO')}</span>
        </div>
        <div style="margin-top:6px; text-align:right;">
          <button type="button" onclick="limpiarCarrito()" style="background:none; border:none; color:#c62828; font-size:11px; font-weight:bold; cursor:pointer;">Limpiar carrito</button>
        </div>`;
      box.innerHTML = html;
    }

    function seleccionarPago(m, btn) {
      medioPagoSeleccionado = m;
      document.querySelectorAll('.pay-btn').forEach(b => b.classList.remove('selected'));
      btn.classList.add('selected');
      renderCarrito();
    }

    async function confirmarVentaPos() {
      if (!carrito.length) return mostrarToast('Agrega productos primero.');
      const payload = {
        metodo_pago: medioPagoSeleccionado,
        items: carrito.map(i => ({ id_producto: i.id, cantidad: i.cant }))
      };

      try {
        const res = await fetch('/vendedor/ventas/pos', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          body: JSON.stringify(payload)
        });
        const data = await parseJsonSafe(res);
        if (!res.ok || !data.ok) {
          return mostrarToast(data.message || 'No se pudo registrar la venta.');
        }

        carrito.forEach(i => {
          const pr = inventario.find(x => x.id === i.id);
          if (pr) pr.cantidad = Math.max(0, pr.cantidad - i.cant);
        });
        ventasHoy += Number(data.total);
        carrito = [];
        mostrarToast(`✅ Venta #${data.id_venta} guardada (${formatoCOP(data.total)}).`);
        renderAll();
      } catch (_) {
        mostrarToast('Error de conexión con el servidor.');
      }
    }

    function cambiarSeccion(s, b) {
      document.querySelectorAll('.nav-btn').forEach(x => x.classList.remove('active'));
      b.classList.add('active');
      document.getElementById('sec-resumen').style.display = (s === 'inicio') ? 'block' : 'none';
      document.getElementById('sec-pedidos').style.display = (s === 'inicio' || s === 'pedidos') ? 'block' : 'none';
      document.getElementById('sec-inventario').style.display = (s === 'inicio' || s === 'inventario') ? 'block' : 'none';
    }

    function renderAll() {
      actualizarResumen(); renderPedidos(); renderInventario(); renderPosProductos(); renderCarrito();
    }
    renderAll();
  </script>
</body>
</html>