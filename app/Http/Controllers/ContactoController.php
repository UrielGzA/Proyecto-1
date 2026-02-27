<?php
namespace App\Http\controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function contacto()
    {
        return view("contacto");
    }
    public function recibecontacto()
    {
       return "formulario Recibido";
    }
}