<?php

class DashboardController
{
    public function index(): void
    {
        $productModel = new Product();
        $trxModel = new Transaction();
        $fineModel = new Fine();
        $maintModel = new Maintenance();

        renderView('dashboard/index', [
            'pageTitle'          => 'Dashboard Ringkasan',
            'productStats'       => $productModel->countStats(),
            'trxStats'           => $trxModel->getDashboardStats(),
            'fineSummary'        => $fineModel->getSummary(),
            'activeMaintenances' => $maintModel->countActive(),
            'recentTransactions' => $trxModel->getRecent(6),
        ]);
    }
}
