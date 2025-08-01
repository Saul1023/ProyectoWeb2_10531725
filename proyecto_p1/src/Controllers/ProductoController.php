<?php
namespace App\Controllers;
use App\Controller;
use App\Models\Producto;
use App\Util\DatabaseConn;
use Nette\Database\Connection;         
class ProductoController extends Controller{
    public function index(){
        $productos = [];
        $db = DatabaseConn::getConn();
        $rs = $db->query('SELECT * FROM Productos');
        foreach($rs as $prod){
            $productos[] = new Producto($prod->nombre,$prod->cantidad ,$prod->precio,$prod->descripcion ,$prod->imagen,$prod->estado,$prod->id);
        }
        $this->render('producto/index', ['productos'=>$productos]);
    }
    public function create(){
        $this->render('producto/create');
    }
    public function save() {
        $nombre = $_POST['nombre'];
        $cantidad = $_POST['cantidad'];
        $precio = $_POST['precio'];
        $descripcion = $_POST['descripcion']; 
        $estado = $_POST['estado'];
        $imagen = $_POST['imagen_actual'] ?? 'sin_imagen.jpg';

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $uploadsDir = __DIR__ . '/../../public/uploads/';
            if (!is_dir($uploadsDir)) {
                mkdir($uploadsDir, 0777, true);
            }
            $originalName = basename($_FILES['imagen']['name']);
            $uniqueName = uniqid() . '_' . $originalName;
            $destination = $uploadsDir . $uniqueName;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destination)) {
                $imagen = $uniqueName;
            }
        }

        $db = DatabaseConn::getConn();

        if (isset($_POST['id'])) {
            $p = new Producto($nombre, $cantidad, $precio, $descripcion, $imagen, $estado, $_POST['id']);
            $db->query(
                'UPDATE Productos SET nombre = ?, cantidad = ?, precio = ?, descripcion = ?, imagen = ?, estado = ? WHERE id = ?',
                $p->getNombre(),
                $p->getCantidad(),
                $p->getPrecio(),
                $p->getDescripcion(),
                $p->getImagen(),
                $p->getEstado(),
                $p->getId()
            );
        } else {
            $p = new Producto($nombre, $cantidad, $precio, $descripcion, $imagen, $estado);
            $db->query(
                'INSERT INTO Productos (nombre, cantidad, precio, descripcion, imagen, estado) VALUES (?, ?, ?, ?, ?, ?)',
                $p->getNombre(),
                $p->getCantidad(),
                $p->getPrecio(),
                $p->getDescripcion(),
                $p->getImagen(),
                $p->getEstado()
            ); 
            $p->setId($db->getInsertId());
        }
        header('Location: /producto/');
        exit();
    }


    public function delete() {
        $id = $_POST['id'];
        $db = DatabaseConn::getConn();
        $total = $db->query('DELETE FROM Productos WHERE id = ?', $id)->getRowCount();
        
        // Mensaje flash opcional
        if ($total == 1) {
            $_SESSION['flash_message'] = 'Producto eliminado correctamente';
            $_SESSION['flash_type'] = 'success';
        } else {
            $_SESSION['flash_message'] = 'Error al eliminar el producto';
            $_SESSION['flash_type'] = 'error';
        }
        header('Location: /producto/');
        exit();
    }

    public function edit(){
        $id = $_POST['id'];
        $db = DatabaseConn::getConn();
        $rs = $db->query('SELECT * FROM Productos WHERE id = ?', $id);
        $prod = $rs->fetch();
        $p = new Producto($prod['nombre'], $prod['cantidad'],$prod['precio'],$prod['descripcion'],$prod['imagen'],$prod['estado'],$prod['id']);
        $this->render('producto/create',['producto'=>$p]);
    }
    public function search(){
        $nombre = $_GET['q'] ?? '';
        $productos = [];

        $db = DatabaseConn::getConn();
        $rs = $db->query('SELECT * FROM Productos WHERE nombre LIKE ?', "%$nombre%");

        foreach($rs as $prod){
            $productos[] = new Producto($prod->nombre,$prod->cantidad, $prod->precio,$prod->descripcion,$prod->imagen,$prod->estado ,$prod->id);
        }
        $this->render('producto/index', ['productos' => $productos]);
    }
}