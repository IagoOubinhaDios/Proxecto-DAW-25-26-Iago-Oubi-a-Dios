<?php
namespace controller;

use core\Request;
use core\Response;
use model\EnfermedadModel;
use model\vo\EnfermedadVo;

class EnfermedadController
{
    private Request $request;

    public function __construct() {
        $this->request = new Request();
    }

    public function index() {
        try {
            $enfermedades = EnfermedadModel::getFilter();
            Response::json(array_map(fn($e) => $e->toArray(), $enfermedades), 200);
        } catch (\Throwable $th) {
            error_log("EnfermedadController->index() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function store() {
        try {
            $this->request->validate(['nombre' => 'required|string']);
            $enfermedad = EnfermedadModel::add(EnfermedadVo::fromArray($this->request->body()));
            Response::json($enfermedad->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("EnfermedadController->store() " . $th->getMessage());
            Response::serverError();
        }
    }
}