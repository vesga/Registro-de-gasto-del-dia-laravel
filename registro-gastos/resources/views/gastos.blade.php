<!DOCTYPE html>
<html>
<head>
    <title>Registro de Gastos Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1f1c2c, #928dab);
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 30px;
            color: white;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .table {
            color: white;
        }

        .table thead {
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
        }

        .btn-primary {
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            border: none;
        }

        .btn-danger {
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
            border: none;
        }

        .btn-warning {
            background: linear-gradient(90deg, #f7971e, #ffd200);
            border: none;
            color: black;
        }

        .total-box {
            font-size: 28px;
            font-weight: bold;
            color: #00ffcc;
        }

        .resumen-box {
            background: rgba(0,0,0,0.3);
            padding: 15px;
            border-radius: 15px;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center">

<div class="container">
    <div class="glass-card">

        <h1 class="text-center mb-4">💎 Registro de Gastos Pro</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="gasto-form" method="POST" action="{{ route('gastos.store') }}" class="row g-3 mb-4">
            @csrf

            <div class="col-md-4">
                <input id="descripcion" type="text" name="descripcion" class="form-control" placeholder="Descripción">
            </div>

            <div class="col-md-3">
                <input id="monto" type="number" step="0.01" name="monto" class="form-control" placeholder="Monto">
            </div>

            <div class="col-md-3">
                <select id="categoria" name="categoria" class="form-control">
                    <option value="">Categoría</option>
                    <option value="Alimentación">🍔 Alimentación</option>
                    <option value="Transporte">🚗 Transporte</option>
                    <option value="Servicios">💡 Servicios</option>
                    <option value="Otros">📦 Otros</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">Agregar</button>
            </div>
        </form>

        <table class="table table-hover text-center align-middle">
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Monto</th>
                    <th>Categoría</th>
                    <th>Fecha</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gastos as $index => $gasto)
                <tr>
                    <td>{{ $gasto['descripcion'] }}</td>
                    <td>$ {{ number_format($gasto['monto'], 2) }}</td>
                    <td>{{ $gasto['categoria'] }}</td>
                    <td>{{ $gasto['fecha'] }}</td>
                    <td>
                        <form method="POST" action="{{ route('gastos.destroy', $index) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">No hay gastos registrados</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="total-box">
                Total: ${{ number_format($total, 2) }}
            </div>

            <form method="POST" action="{{ route('gastos.clear') }}">
                @csrf
                <button class="btn btn-warning">Limpiar todo</button>
            </form>
        </div>

        <div class="resumen-box mt-4">
            <h5>📊 Resumen por categoría</h5>
            <ul>
                @foreach($resumen as $cat => $valor)
                    <li>{{ $cat }}: ${{ number_format($valor, 2) }}</li>
                @endforeach
            </ul>
        </div>

    </div>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('gasto-form');
            const tabla = document.querySelector('table tbody');
            const totalBox = document.querySelector('.total-box');
            const resumenBox = document.querySelector('.resumen-box ul');

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const data = new FormData(form);

                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
                        'Accept': 'application/json'
                    },
                    body: data
                });

                if (!response.ok) {
                    const errors = await response.json();
                    alert(Object.values(errors.errors || {}).flat().join('\n'));
                    return;
                }

                const gasto = await response.json();

                // limpiar campos
                form.reset();

                // agregar fila a tabla
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${gasto.descripcion}</td>
                    <td>$ ${parseFloat(gasto.monto).toFixed(2)}</td>
                    <td>${gasto.categoria}</td>
                    <td>${gasto.fecha}</td>
                    <td>
                        <form method="POST" action="/gastos/${gasto.id}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                `;
                tabla.appendChild(row);

                // actualizar total y resumen
                const currentTotal = parseFloat(totalBox.textContent.replace(/[^0-9.-]+/g, '')) || 0;
                totalBox.textContent = 'Total: $' + (currentTotal + parseFloat(gasto.monto)).toFixed(2);

                if (resumenBox) {
                    let found = false;
                    resumenBox.querySelectorAll('li').forEach(li => {
                        if (li.textContent.startsWith(gasto.categoria + ':')) {
                            const parts = li.textContent.split('$');
                            const val = parseFloat(parts[1]) + parseFloat(gasto.monto);
                            li.textContent = `${gasto.categoria}: $${val.toFixed(2)}`;
                            found = true;
                        }
                    });
                    if (!found) {
                        const li = document.createElement('li');
                        li.textContent = `${gasto.categoria}: $${parseFloat(gasto.monto).toFixed(2)}`;
                        resumenBox.appendChild(li);
                    }
                }

                // mostrar mensaje de éxito temporal
                const alert = document.createElement('div');
                alert.className = 'alert alert-success';
                alert.textContent = 'Gasto agregado correctamente 🔥';
                form.parentNode.insertBefore(alert, form);
                setTimeout(() => alert.remove(), 3000);
            });
        });
    </script>
</body>
</html>