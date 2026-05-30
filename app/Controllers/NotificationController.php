<?php
class NotificationController extends Controller {
    private $dashboardModel;

    public function __construct() {
        $this->authorize([1, 2, 3]);
        // Reutilizamos el modelo del dashboard para no duplicar código SQL complejo
        $this->dashboardModel = $this->model('Dashboard');
    }

    public function index() {
        $alertasStock = $this->dashboardModel->getAlertasStock();
        $pedidosRecientes = $this->dashboardModel->getPedidosRecientes();
        
        $data = [
            'title' => 'Centro de Notificaciones',
            'alertasStock' => $alertasStock,
            'pedidosRecientes' => $pedidosRecientes
        ];
        
        $this->view('notification/index', $data);
    }
}
