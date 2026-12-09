<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard administrativo</h1>
        <p>Sesión: {{ auth()->user()->name }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>

    <h2>Totales</h2>
    <ul>
        <li>Total de usuarios: {{ $totalUsuarios }}</li>
        <li>Total de vendedores: {{ $totalVendedores }}</li>
        <li>Total de compradores: {{ $totalCompradores }}</li>
    </ul>

    <h2>Productos por categoría</h2>
    <table border="1">
        <tr><th>Categoría</th><th>Productos</th></tr>
        @foreach ($productosPorCategoria as $categoria)
            <tr>
                <td>{{ $categoria->name }}</td>
                <td>{{ $categoria->products_count }}</td>
            </tr>
        @endforeach
    </table>

    <h2>Producto más vendido</h2>
    @if ($productoMasVendido)
        <p>
            {{ $productoMasVendido->name }}
            (vendedor: {{ $productoMasVendido->seller->name }}),
            {{ $productoMasVendido->sales_sum_quantity ?? 0 }} unidades
        </p>
    @else
        <p>Sin ventas.</p>
    @endif

    <h2>Ventas recibidas por vendedor (top 5)</h2>
    <table border="1">
        <tr><th>Vendedor</th><th>Ventas</th></tr>
        @foreach ($ventasPorVendedor as $vendedor)
            <tr>
                <td>{{ $vendedor->name }}</td>
                <td>{{ $vendedor->sales_of_my_products_count }}</td>
            </tr>
        @endforeach
    </table>

    <h2>Comprador más frecuente por categoría</h2>
    <table border="1">
        <tr><th>Categoría</th><th>Comprador</th><th>Compras</th></tr>
        @foreach ($compradorPorCategoria as $fila)
            <tr>
                <td>{{ $fila['categoria'] }}</td>
                <td>{{ $fila['comprador'] }}</td>
                <td>{{ $fila['compras'] }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
