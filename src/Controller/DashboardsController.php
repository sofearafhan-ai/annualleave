<?php  
declare(strict_types=1);

namespace App\Controller;

class DashboardsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
    }

    public function index()
    {
        $this->set('title', 'Dashboards');

        // Ambil user ID yang login (safe)
        $identity = $this->request->getAttribute('identity');
        $userId = $identity ? $identity->id : null;

        $this->set(compact('userId'));
    }
}