<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    private function loadDb(): array
    {
        return require database_path('db.php');
    }

    public function index()
    {
        return view('dashboard');
    }

    public function admin()
    {
        return view('admin');
    }

    public function loan()
    {
        $db = $this->loadDb();

        return view('loan', [
            'adherents' => $db['adherents'],
            'documents' => $db['documents'],
        ]);
    }

    public function return()
    {
        $db = $this->loadDb();
        $pretsActifs = array_filter($db['prets'], fn ($p) => $p['return_date'] === null);

        return view('return', [
            'prets' => $pretsActifs,
            'adherents' => $db['adherents'],
        ]);
    }

    public function loss()
    {
        $db = $this->loadDb();
        $pretsActifs = array_filter($db['prets'], fn ($p) => $p['return_date'] === null);

        return view('loss', [
            'prets' => $pretsActifs,
            'adherents' => $db['adherents'],
        ]);
    }
}


