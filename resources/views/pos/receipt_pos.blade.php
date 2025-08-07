<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de venta</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f4f4f4;
    }

    .boleta {
        max-width: 600px;
        margin: 20px auto;
        padding: 20px;
        background: #fff;
        border: 1px solid #ddd;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .header {
        margin-bottom: 15px;
    }

    .header .column .column {
        text-align: center;
        margin-bottom: 10px;
    }

    .header .column h1 {
        font-size: 14px;
        margin-bottom: 5px;
    }

    .header .column div {
        font-size: 12px;
        margin-bottom: 5px;
    }

    .header .bordered {
        border: 1px solid #000;
        padding: 10px;
        font-size: 12px;
    }

    .datos {
        margin-bottom: 20px;
    }

    .datos div {
        font-size: 12px;
        margin-bottom: 5px;
    }

    .tabla {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .tabla th,
    .tabla td {
        border: 1px solid #ddd;
        text-align: left;
        padding: 8px;
        font-size: 14px;
    }

    .tabla th {
        background-color: #f4f4f4;
        font-weight: bold;
    }

    .footer {
        text-align: center;
        font-size: 12px;
        margin-top: 20px;
    }

    .footer .stamp {
        display: inline-block;
        margin-top: 10px;
        font-size: 14px;
        font-weight: bold;
        color: red;
    }
</style>

<body>
    <div class="boleta">
        <div class="header">
            <div class="column">
                <div class="column bordered">
                    <div><strong>{{strtoupper($venta->nombre_comprobante)}} DE VENTA ELECTRÓNICA</strong></div>
                    <div><strong>{{$venta->serie}} - {{$venta->numero_comprobante}}</strong></div>
                </div>

                {{-- <h1>{{$empresa->nombre}}</h1>
                <div>RUC N°: {{$empresa->ruc}}</div>
                <div>{{strtoupper($empresa->direccion)}} - {{strtoupper($empresa->ubicacion)}}</div>
                <div>CEL: {{$empresa->telefono ?? ''}}</div>
                <div>Correo: {{$empresa->correo ?? ''}}</div> --}}
            </div>

        </div>

        <div class="datos">
            <div><strong>Nombre/Razón Social:</strong> {{strtoupper($venta->nombre_visible)}}</div>
            <div><strong>Dirección:</strong> {{strtoupper($venta->detalle_via)}} {{strtoupper($venta->numero)}}</div>
            <div><strong>{{strtoupper($venta->nombre_documento)}}:</strong> {{$venta->numero_documento}}</div>
            <div><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y H:i') }}</div>
            {{-- <div><strong>Hora:</strong> {{date("H:i", strtotime($venta->fecha_hora))}}</div> --}}
        </div>

        <table class="tabla">
            <thead>
                <tr>
                    <th>Cant.</th>
                    <th>Unidad</th>
                    <th>Descripción</th>
                    <th>Neto</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $p)
                <tr>
                    <td>{{ $p->cantidad }}</td>
                    <td>{{$p->unidad_medida}}</td>
                    <td>{{ $p->nombre_producto }}</td>
                    <td>{{$p->precio}}</td>
                    <td>{{$p->subtotal}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="datos">
            <div><strong>Subtotal(S/.):</strong> {{$total_venta}}</div>
            <div><strong>Importe de IGV:</strong> {{$venta->monto_igv}} </div>
            <div><strong>Total(S/):</strong> {{$venta->monto_total}}</div>
            <div><strong>Modalidad de Pago:</strong> {{$venta->nombre_medio}}</div>
            {{-- <div><strong>Cajero:</strong> {{$venta->user->empleado->razon_social ?? $venta->user->name}}</div> --}}
        </div>

        <div class="footer">
            NO SE ACEPTAN CAMBIOS NI DEVOLUCIONES
        </div>
    </div>
</body>

</html>