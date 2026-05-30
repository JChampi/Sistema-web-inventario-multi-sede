<?php
class DashboardController extends Controller {
    private $dashboardModel;

    public function __construct() {
        // Proteger ruta
        $this->authorize([1, 2, 3]);
        $this->dashboardModel = $this->model('Dashboard');
    }

    public function index() {
        $data = [
            'pedidos_hoy' => $this->dashboardModel->getPedidosHoyCount(),
            'valor_inventario' => $this->dashboardModel->getValorInventarioGlobal(),
            'insumos_criticos' => $this->dashboardModel->getInsumosCriticosCount(),
            'sedes_activas' => $this->dashboardModel->getSedesActivasCount(),
            'pedidos_recientes' => $this->dashboardModel->getPedidosRecientes(),
            'alertas_stock' => $this->dashboardModel->getAlertasStock()
        ];

        $this->view('dashboard/index', $data);
    }
}
