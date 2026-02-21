<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GastoController extends Controller
{
    public function index()
    {
        $gastos = session()->get('gastos', []);

        $total = array_sum(array_column($gastos, 'monto'));

        $resumen = [];
        foreach ($gastos as $gasto) {
            if (!isset($resumen[$gasto['categoria']])) {
                $resumen[$gasto['categoria']] = 0;
            }
            $resumen[$gasto['categoria']] += $gasto['monto'];
        }

return view('gastos', compact('gastos', 'total', 'resumen'));    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required',
            'monto' => 'required|numeric|min:0',
            'categoria' => 'required'
        ]);

        $gastos = session()->get('gastos', []);

        $gastos[] = [
            'descripcion' => $request->descripcion,
            'monto' => $request->monto,
            'categoria' => $request->categoria,
            'fecha' => now()->format('d/m/Y H:i')
        ];

        session()->put('gastos', $gastos);

        // si la petición es AJAX (o JSON), devolvemos el último gasto con su índice
        if ($request->wantsJson() || $request->ajax()) {
            $index = count($gastos) - 1;
            $gasto = $gastos[$index];
            $gasto['id'] = $index;
            return response()->json($gasto);
        }

        return redirect()->route('gastos.index')
            ->with('success', 'Gasto agregado correctamente 🔥');
    }

    public function destroy($id)
    {
        $gastos = session()->get('gastos', []);

        if (isset($gastos[$id])) {
            unset($gastos[$id]);
            $gastos = array_values($gastos);
            session()->put('gastos', $gastos);
        }

        return redirect()->route('gastos.index');
    }

    public function clear()
    {
        session()->forget('gastos');

        return redirect()->route('gastos.index');
    }
}