<!DOCTYPE html>
<html>
<head>
    <title>Métricas de Producción</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>

<h1>Métricas de Producción</h1>

<table>
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Piezas Producidas</th>
            <th>Piezas Defectuosas</th>
            <th>Tiempo Operación (hrs)</th>
            <th>Scrap</th>
            <th>Eficiencia (%)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($datos as $fila)
        <tr>
            <td>{{ $fila->fecha }}</td>
            <td>{{ $fila->piezas_producidas }}</td>
            <td>{{ $fila->piezas_defectuosas }}</td>
            <td>{{ $fila->tiempo_operacion }}</td>
            <td>{{ $fila->scrap }}</td>
            <td>{{ $fila->eficiencia }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
