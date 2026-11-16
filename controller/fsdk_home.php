<?php
/**
 * This file is part of FacturaScripts
 * Copyright (C) 2016-2018 Carlos Garcia Gomez <neorazorx@gmail.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Lesser General Public License for more details.
 * 
 * You should have received a copy of the GNU Lesser General Public License
 * along with this program. If not, see <http://www.gnu.org/licenses/>.
 */
require_once __DIR__ . '/../lib/generar_datos_prueba.php';
require_once 'base/fs_plugin_manager.php';

if (!defined('FS_SERVICIOS')) {
    define('FS_SERVICIOS', 'servicios');
}

/**
 * Description of fsdk_home
 *
 * @author carlos
 */
class fsdk_home extends fs_controller
{

    public $tablas;
    public $url_recarga;
    public $plugins_desactivados;
    public $tablas_a_eliminar;
    public $total_tablas_a_eliminar;

    public function __construct()
    {
        parent::__construct(__CLASS__, 'FSDK', 'admin');
    }

    protected function private_core()
    {
        $this->url_recarga = FALSE;
        $this->plugins_desactivados = [];
        $this->tablas_a_eliminar = [];
        $this->total_tablas_a_eliminar = 0;

        // Resetear framework completo
        if (isset($_POST['resetear_framework'])) {
            $this->resetear_framework();
            return;
        }

        // Limpiar tablas de plugins desactivados
        if (isset($_GET['clean_plugin_tables']) || isset($_POST['clean_plugin_tables'])) {
            $this->limpiar_tablas_plugins_desactivados();
        }

        // Cargar información de plugins desactivados
        $this->cargar_plugins_desactivados();

        if (isset($_GET['gdp'])) {
            $gdp = new generar_datos_prueba($this->db, $this->empresa);
            switch ($_GET['gdp']) {
                case 'fabricantes':
                    if (class_exists('fabricante')) {
                        $num = $gdp->fabricantes();
                        $this->new_message('Generados ' . $num . ' fabricantes.', true);
                    } else {
                        $this->new_error_msg('Instala el plugin facturacion_base.');
                    }
                    break;

                case 'familias':
                    if (class_exists('familia')) {
                        $num = $gdp->familias();
                        $this->new_message('Generadas ' . $num . ' familias.', true);
                    } else {
                        $this->new_error_msg('Instala el plugin facturacion_base.');
                    }
                    break;

                case 'articulos':
                    if (class_exists('articulo')) {
                        $num = $gdp->articulos();
                        $this->new_message('Generados ' . $num . ' artículos.', true);
                        $this->new_message('Recargando... &nbsp; <i class="fa fa-refresh fa-spin"></i>');

                        $this->url_recarga = $this->url() . '&gdp=articulos';
                    } else {
                        $this->new_error_msg('Instala el plugin facturacion_base.');
                    }
                    break;

                case 'gruposcli':
                    if (class_exists('cliente')) {
                        $num = $gdp->grupos_clientes();
                        $this->new_message('Generados ' . $num . ' grupos de clientes.', true);
                    }
                    break;

                case 'clientes':
                    if (class_exists('cliente')) {
                        $num = $gdp->clientes();
                        $this->new_message('Generados ' . $num . ' clientes.', true);
                        $this->new_message('Recargando... &nbsp; <i class="fa fa-refresh fa-spin"></i>');

                        $this->url_recarga = $this->url() . '&gdp=clientes';
                    } else {
                        $this->new_error_msg('Instala el plugin facturacion_base.');
                    }
                    break;

                case 'agentes':
                    $num = $gdp->agentes();
                    $this->new_message('Generados ' . $num . ' empleados.', true);
                    break;

                case 'proveedores':
                    if (class_exists('proveedor')) {
                        $num = $gdp->proveedores();
                        $this->new_message('Generados ' . $num . ' proveedores.', true);
                        $this->new_message('Recargando... &nbsp; <i class="fa fa-refresh fa-spin"></i>');

                        $this->url_recarga = $this->url() . '&gdp=proveedores';
                    } else {
                        $this->new_error_msg('Instala el plugin facturacion_base.');
                    }
                    break;

                case 'presupuestoscli':
                    if (class_exists('presupuesto_cliente')) {
                        $num = $gdp->presupuestoscli();
                        $this->new_message('Generados ' . $num . ' ' . FS_PRESUPUESTOS . ' de venta.', true);
                        $this->new_message('Recargando... &nbsp; <i class="fa fa-refresh fa-spin"></i>');

                        $this->url_recarga = $this->url() . '&gdp=presupuestoscli';
                    } else {
                        $this->new_error_msg('Instala el plugin presupuestos_y_pedidos.');
                    }
                    break;

                case 'pedidosprov':
                    if (class_exists('pedido_proveedor')) {
                        $num = $gdp->pedidosprov();
                        $this->new_message('Generados ' . $num . ' ' . FS_PEDIDOS . ' de compra.', true);
                        $this->new_message('Recargando... &nbsp; <i class="fa fa-refresh fa-spin"></i>');

                        $this->url_recarga = $this->url() . '&gdp=pedidosprov';
                    } else {
                        $this->new_error_msg('Instala el plugin presupuestos_y_pedidos.');
                    }
                    break;

                case 'pedidoscli':
                    if (class_exists('pedido_cliente')) {
                        $num = $gdp->pedidoscli();
                        $this->new_message('Generados ' . $num . ' ' . FS_PEDIDOS . ' de venta.', true);
                        $this->new_message('Recargando... &nbsp; <i class="fa fa-refresh fa-spin"></i>');

                        $this->url_recarga = $this->url() . '&gdp=pedidoscli';
                    } else {
                        $this->new_error_msg('Instala el plugin presupuestos_y_pedidos.');
                    }
                    break;

                case 'albaranesprov':
                    if (class_exists('albaran_proveedor')) {
                        $num = $gdp->albaranesprov();
                        $this->new_message('Generados ' . $num . ' ' . FS_ALBARANES . ' de compra.', true);
                        $this->new_message('Recargando... &nbsp; <i class="fa fa-refresh fa-spin"></i>');

                        $this->url_recarga = $this->url() . '&gdp=albaranesprov';
                    } else {
                        $this->new_error_msg('Instala el plugin facturacion_base.');
                    }
                    break;

                case 'albaranescli':
                    if (class_exists('albaran_cliente')) {
                        $num = $gdp->albaranescli();
                        $this->new_message('Generados ' . $num . ' ' . FS_ALBARANES . ' de venta.', true);
                        $this->new_message('Recargando... &nbsp; <i class="fa fa-refresh fa-spin"></i>');

                        $this->url_recarga = $this->url() . '&gdp=albaranescli';
                    } else {
                        $this->new_error_msg('Instala el plugin facturacion_base.');
                    }
                    break;

                case 'servicioscli':
                    if (class_exists('servicio_cliente')) {
                        $num = $gdp->servicioscli();
                        $this->new_message('Generados ' . $num . ' ' . FS_SERVICIOS . ' a clientes.', true);
                        $this->new_message('Recargando... &nbsp; <i class="fa fa-refresh fa-spin"></i>');

                        $this->url_recarga = $this->url() . '&gdp=servicioscli';
                    } else {
                        $this->new_error_msg('Instala el plugin servicios.');
                    }
                    break;
            }
        } else if (isset($_POST['generarplugin'])) {
            $pluginName = $this->normalize_plugin_name((string) filter_input(INPUT_POST, 'nombre'));
            $description = trim((string) filter_input(INPUT_POST, 'descripcion'));

            if (empty($pluginName)) {
                $this->new_error_msg('Debes indicar un nombre de plugin válido. Usa letras, números y guiones bajos.');
            } else if (!is_writable('plugins')) {
                $this->new_message('No tienes permisos de escritura en la carpeta plugins.');
            } else if ($this->generar_plugin($pluginName, $description)) {
                $this->new_message("Se generó el plugin " . $pluginName . " en el directorio plugins."
                    . " Puedes activarlo desde el <a href='index.php?page=admin_home#plugins'>panel de control</a>.");
            } else {
                $this->new_error_msg("Hubo un problema al generar el plugin " . $pluginName . ": Revise los logs de su servidor web.");
            }
        }

        $this->tablas = $this->db->list_tables();
    }

    private function generar_plugin($nombre, $descripcion)
    {
        if (!$this->crea_estructura($nombre)) {
            return FALSE;
        } else if (!$this->genera_ficheros($nombre, $descripcion)) {
            return FALSE;
        }

        return TRUE;
    }

    private function crea_estructura($nombre)
    {
        $ok = FALSE;
        $pluginPath = 'plugins/' . $nombre;

        if (is_dir($pluginPath)) {
            $this->new_error_msg('Ya existe un plugin con ese nombre.');
            return FALSE;
        }

        // creamos el dir del plugin
        if (mkdir($pluginPath)) {
            $ok = TRUE;

            // creamos los directorios
            $dirs = array('controller', 'view', 'model');
            foreach ($dirs as $dir) {
                if (!mkdir($pluginPath . '/' . $dir)) {
                    $ok = FALSE;
                }
            }
        }

        return $ok;
    }

    private function genera_ficheros($nombre, $descripcion)
    {
        $descripcion .= "\n<br/>Accesible desde Admin &gt; " . $nombre;
        $pluginPath = 'plugins/' . $nombre;

        if (!file_put_contents($pluginPath . '/description', $descripcion)) {
            return FALSE;
        }

        if (!file_put_contents($pluginPath . '/facturascripts.ini', "version = 1\n")) {
            return FALSE;
        }

        if (!file_put_contents($pluginPath . '/fsframework.ini', $this->build_fsframework_ini($nombre, $descripcion))) {
            return FALSE;
        }

        $textcontroller = str_replace('holamundo', $nombre, file_get_contents(__DIR__ . '/../tmpls/controller.php'));
        $textvista = file_get_contents(__DIR__ . '/../tmpls/view.html.twig');

        if (!file_put_contents($pluginPath . '/controller/' . $nombre . '.php', $textcontroller)) {
            return FALSE;
        } else if (!file_put_contents($pluginPath . '/view/' . $nombre . '.html.twig', $textvista)) {
            return FALSE;
        }

        return TRUE;
    }

    private function normalize_plugin_name($nombre)
    {
        $normalized = preg_replace('/[^A-Za-z0-9_]/', '', (string) $nombre);
        return trim((string) $normalized);
    }

    private function build_fsframework_ini($nombre, $descripcion)
    {
        $safeDescription = str_replace(["\r", "\n", '"'], [' ', ' ', '\\"'], strip_tags($descripcion));

        return "version = 1\n"
            . "description = \"" . trim($safeDescription) . "\"\n"
            . "min_version = \"0.7\"\n"
            . "author = \"FSFramework Team\"\n"
            . "author_url = \"\"\n"
            . "require = \"\"\n";
    }

    /**
     * Carga la lista de plugins desactivados y sus tablas asociadas
     */
    private function cargar_plugins_desactivados()
    {
        $plugin_manager = new fs_plugin_manager();
        $plugins_enabled = $plugin_manager->enabled();

        // Obtener todos los plugins instalados (carpetas en plugins/)
        $plugins_instalados = [];
        $plugins_dir = 'plugins/';
        if (is_dir($plugins_dir)) {
            $iterator = new DirectoryIterator($plugins_dir);
            foreach ($iterator as $fileinfo) {
                if ($fileinfo->isDir() && !$fileinfo->isDot()) {
                    $plugin_name = $fileinfo->getFilename();
                    // Excluir carpetas _back y plugins habilitados
                    if (substr($plugin_name, -5) !== '_back' && !in_array($plugin_name, $plugins_enabled)) {
                        $plugins_instalados[] = $plugin_name;
                    }
                }
            }
        }

        foreach ($plugins_instalados as $plugin_name) {
            $plugin_path = 'plugins/' . $plugin_name;
            if (!is_dir($plugin_path)) {
                continue;
            }

            $tablas_plugin = [];
            $xml_path = $plugin_path . '/model/table/';

            if (is_dir($xml_path)) {
                $xml_files = glob($xml_path . '*.xml');
                foreach ($xml_files as $xml_file) {
                    $tabla = basename($xml_file, '.xml');
                    if ($this->db->table_exists($tabla)) {
                        $tablas_plugin[] = $tabla;
                    }
                }
            }

            if (!empty($tablas_plugin)) {
                $this->plugins_desactivados[] = [
                    'nombre' => $plugin_name,
                    'tablas' => $tablas_plugin,
                    'tablas_texto' => implode(', ', $tablas_plugin),
                    'num_tablas' => count($tablas_plugin)
                ];
                $this->tablas_a_eliminar = array_merge($this->tablas_a_eliminar, $tablas_plugin);
            }
        }

        $this->total_tablas_a_eliminar = count($this->tablas_a_eliminar);
    }

    /**
     * Resetea el framework: elimina todas las tablas de la base de datos y el archivo config.php
     */
    private function resetear_framework()
    {
        // Verificar confirmación
        if (!isset($_POST['confirmar_reset']) || $_POST['confirmar_reset'] !== 'RESETEAR') {
            $this->new_error_msg('Debes escribir RESETEAR para confirmar la acción.');
            return;
        }

        $tablas = $this->db->list_tables();
        $tablas_eliminadas = 0;
        $errores = [];

        // Desactivar comprobación de claves foráneas
        if (FS_DB_TYPE === 'MYSQL') {
            $this->db->exec('SET FOREIGN_KEY_CHECKS = 0;');
        }

        // Eliminar todas las tablas
        foreach ($tablas as $tabla) {
            $nombre = $tabla['name'];
            if (FS_DB_TYPE === 'MYSQL') {
                $sql = 'DROP TABLE IF EXISTS `' . $nombre . '`';
            } else {
                $sql = 'DROP TABLE IF EXISTS "' . $nombre . '" CASCADE';
            }

            if ($this->db->exec($sql)) {
                $tablas_eliminadas++;
            } else {
                $errores[] = $nombre;
            }
        }

        // Reactivar comprobación de claves foráneas
        if (FS_DB_TYPE === 'MYSQL') {
            $this->db->exec('SET FOREIGN_KEY_CHECKS = 1;');
        }

        // Eliminar config.php
        $config_path = FS_FOLDER . '/config.php';
        $config_eliminado = false;
        if (file_exists($config_path)) {
            $config_eliminado = unlink($config_path);
        }

        // Redirigir al inicio (el instalador se mostrará al no existir config.php)
        if (empty($errores) && $config_eliminado !== false) {
            header('Location: index.php');
            exit();
        }

        // Si hubo errores, mostrarlos
        if (!empty($errores)) {
            $this->new_error_msg('Error al eliminar las tablas: ' . implode(', ', $errores));
        }
        if (!$config_eliminado) {
            $this->new_error_msg('No se pudo eliminar el archivo config.php');
        }
        $this->new_message('Se eliminaron ' . $tablas_eliminadas . ' tablas de la base de datos.');
    }

    /**
     * Elimina las tablas de la base de datos de plugins desactivados seleccionados
     */
    private function limpiar_tablas_plugins_desactivados()
    {
        $this->cargar_plugins_desactivados();
        $tablas_eliminadas = [];
        $tablas_error = [];
        $plugins_procesados = [];

        // Verificar si se seleccionaron plugins específicos
        if (isset($_POST['plugins_seleccionados']) && is_array($_POST['plugins_seleccionados'])) {
            $plugins_a_limpiar = $_POST['plugins_seleccionados'];
        } else if (isset($_POST['plugins'])) {
            // Compatibilidad por parámetro plugins (POST)
            $plugins_a_limpiar = is_array($_POST['plugins'])
                ? $_POST['plugins']
                : array_filter(array_map('trim', explode(',', (string) $_POST['plugins'])));
        } else if (isset($_GET['plugins'])) {
            // Compatibilidad por parámetro plugins (GET)
            $plugins_a_limpiar = is_array($_GET['plugins'])
                ? $_GET['plugins']
                : array_filter(array_map('trim', explode(',', (string) $_GET['plugins'])));
        } else if (isset($_GET['plugin'])) {
            // Compatibilidad con eliminación individual por URL
            $plugins_a_limpiar = [$_GET['plugin']];
        } else {
            // Si no hay selección, no hacer nada (requiere selección explícita)
            $this->new_message('No se seleccionó ningún plugin para limpiar.', true);
            return;
        }

        $plugins_a_limpiar = array_values(array_unique(array_filter(array_map('strval', $plugins_a_limpiar))));

        $lote = [];
        foreach ($this->plugins_desactivados as $plugin) {
            if (in_array($plugin['nombre'], $plugins_a_limpiar)) {
                $plugins_procesados[] = $plugin['nombre'];
                $lote = array_merge($lote, $plugin['tablas']);
            }
        }
        // Two plugins can declare the same table; it is dropped once.
        $lote = array_values(array_unique($lote));

        $mysql = FS_DB_TYPE === 'MYSQL';
        $fks_eliminadas = [];
        if ($mysql && !empty($lote)) {
            // Las FK de tablas ajenas al lote se eliminan (equivalente al CASCADE de PostgreSQL):
            // dejarlas colgando rompería los INSERT en la tabla hija.
            $in = implode(',', array_map([$this->db, 'var2str'], $lote));
            $fks = $this->db->select("SELECT DISTINCT TABLE_NAME AS tabla, CONSTRAINT_NAME AS fk"
                . " FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE()"
                . " AND REFERENCED_TABLE_NAME IN (" . $in . ") AND TABLE_NAME NOT IN (" . $in . ")");
            foreach ($fks ?: [] as $fk) {
                if ($this->db->exec('ALTER TABLE `' . $fk['tabla'] . '` DROP FOREIGN KEY `' . $fk['fk'] . '`')) {
                    $fks_eliminadas[] = $fk['tabla'] . '.' . $fk['fk'];
                }
            }
            // Las FK entre tablas del propio lote solo dependen del orden de borrado.
            $this->db->exec('SET FOREIGN_KEY_CHECKS = 0;');
        }

        foreach ($lote as $tabla) {
            $sql = $mysql ? 'DROP TABLE IF EXISTS `' . $tabla . '`' : 'DROP TABLE IF EXISTS "' . $tabla . '" CASCADE';
            if ($this->db->exec($sql)) {
                $tablas_eliminadas[] = $tabla;
            } else {
                $tablas_error[] = $tabla;
            }
        }

        if ($mysql && !empty($lote)) {
            $this->db->exec('SET FOREIGN_KEY_CHECKS = 1;');
        }

        if (!empty($fks_eliminadas)) {
            $this->new_advice('Se eliminaron claves foráneas de otras tablas que apuntaban a las eliminadas: ' . implode(', ', $fks_eliminadas));
        }

        if (!empty($tablas_eliminadas)) {
            $this->new_message('Se eliminaron ' . count($tablas_eliminadas) . ' tabla(s) de los plugin(s) ' . implode(', ', $plugins_procesados) . ': ' . implode(', ', $tablas_eliminadas), true);
        }

        if (!empty($tablas_error)) {
            $this->new_error_msg('Error al eliminar tabla(s): ' . implode(', ', $tablas_error));
        }

        if (empty($tablas_eliminadas) && empty($tablas_error)) {
            $this->new_message('No se encontraron tablas para eliminar.', true);
        }
    }
}
