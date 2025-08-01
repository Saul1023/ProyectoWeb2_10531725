from flask import Flask, jsonify, request
from flask_mysqldb import MySQL
from flask_cors import CORS
from config import config
from flask import render_template
from flask import redirect


app = Flask(__name__)
app.config["MYSQL_USER"] = "root"
app.config["MYSQL_PASSWORD"] = ""
app.config["MYSQL_DB"] = "bd_proyecto_10531725"
app.config["MYSQL_HOST"] = "localhost"

CORS(app, resources={r"/libros/*":{"origins":"http://localhost"}})
conexion = MySQL(app)

@app.route('/')
def inicio():
    return redirect('/reportes')

@app.route('/reportes/productos', methods=['GET'])
def reporte_productos():
    try:
        cursor = conexion.connection.cursor()
        sql = """SELECT id, nombre, cantidad, precio, descripcion, imagen, estado FROM productos"""
        cursor.execute(sql)
        productos = cursor.fetchall()
        lista = []
        for fila in productos:
            lista.append({
                'id': fila[0],
                'nombre': fila[1],
                'cantidad': fila[2],
                'precio': float(fila[3]),
                'descripcion': fila[4],
                'imagen': fila[5],
                'estado': fila[6],
            })
        return jsonify({'productos': lista, 'mensaje': 'Reporte de productos generado.', 'exito': True})
    except Exception as e:
        return jsonify({'mensaje': 'Error en reporte productos: ' + str(e), 'exito': False})



@app.route('/reportes/ventas', methods=['GET'])
def reporte_ventas():
    try:
        cursor = conexion.connection.cursor()
        sql = """
            SELECT v.id, v.nombre_cliente, v.monto_total, v.created_at, u.nombre 
            FROM ventas v 
            JOIN users u ON v.user_id = u.id
            ORDER BY v.created_at DESC
        """
        cursor.execute(sql)
        ventas = cursor.fetchall()
        lista = []
        for fila in ventas:
            lista.append({
                'id': fila[0],
                'nombre_cliente': fila[1],
                'monto_total': float(fila[2]),
                'fecha': fila[3].strftime('%Y-%m-%d %H:%M:%S'),
                'usuario': fila[4]
            })
        return jsonify({'ventas': lista, 'mensaje': 'Reporte de ventas generado.', 'exito': True})
    except Exception as e:
        return jsonify({'mensaje': 'Error en reporte ventas: ' + str(e), 'exito': False})

@app.route('/reportes/clientes', methods=['GET'])
def reporte_clientes():
    try:
        cursor = conexion.connection.cursor()
        sql = """
            SELECT nombre_cliente, COUNT(*) AS total_compras, SUM(monto_total) AS total_gastado
            FROM ventas
            GROUP BY nombre_cliente
            ORDER BY total_compras DESC
        """
        cursor.execute(sql)
        clientes = cursor.fetchall()
        lista = []
        for fila in clientes:
            lista.append({
                'nombre_cliente': fila[0],
                'total_compras': fila[1],
                'total_gastado': float(fila[2]) if fila[2] else 0
            })
        return jsonify({'clientes': lista, 'mensaje': 'Reporte de clientes generado.', 'exito': True})
    except Exception as e:
        return jsonify({'mensaje': 'Error en reporte clientes: ' + str(e), 'exito': False})


@app.route('/reportes')
def ver_reportes():
    try:
        cursor = conexion.connection.cursor()

        cursor.execute("SELECT id, nombre, cantidad, precio, descripcion, imagen, estado FROM productos")
        productos = cursor.fetchall()
        lista_productos = [{
            'id': f[0], 'nombre': f[1], 'cantidad': f[2], 'precio': float(f[3]),
            'descripcion': f[4], 'imagen': f[5], 'estado': f[6]
        } for f in productos]

        cursor.execute("""
            SELECT v.id, v.nombre_cliente, v.monto_total, v.created_at, u.nombre 
            FROM ventas v 
            JOIN users u ON v.user_id = u.id
            ORDER BY v.created_at DESC
        """)
        ventas = cursor.fetchall()
        lista_ventas = [{
            'id': f[0], 'nombre_cliente': f[1], 'monto_total': float(f[2]),
            'fecha': f[3].strftime('%Y-%m-%d %H:%M:%S'), 'usuario': f[4]
        } for f in ventas]

        cursor.execute("""
            SELECT nombre_cliente, COUNT(*) AS total_compras, SUM(monto_total) AS total_gastado
            FROM ventas
            GROUP BY nombre_cliente
            ORDER BY total_compras DESC
        """)
        clientes = cursor.fetchall()
        lista_clientes = [{
            'nombre_cliente': f[0], 'total_compras': f[1],
            'total_gastado': float(f[2]) if f[2] else 0
        } for f in clientes]

        return render_template("reportes.html",
                               productos=lista_productos,
                               ventas=lista_ventas,
                               clientes=lista_clientes)
    except Exception as e:
        return f"<h1>Error al generar reportes: {str(e)}</h1>"


def pagina_no_encontrada(error):
    return "<h1>Pagina no encontrada</h1>", 404

app.register_error_handler(404, pagina_no_encontrada)

if __name__ == "__main__":
    app.run(debug=True)
