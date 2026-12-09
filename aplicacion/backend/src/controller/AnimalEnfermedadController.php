<?php

namespace controller;

use core\Response;
use model\AnimalEnfermedadModel;
use model\EnfermedadModel;
use model\AnimalModel;
use model\RefugioModel;
use model\EstadosAnimalModel;
use model\vo\AnimalEnfermedadVo;

class AnimalEnfermedadController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index(int $idAnimal)
    {
        $animal = null;

        try {
            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'enfermedades_animal',
                        'enfermedades' => [],
                        'errores' => ['Animal no encontrado']
                    ]
                );

                return;
            }

            if (!$this->puedeGestionarEnfermedades($animal)) {
                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'animal',
                        'animal' => $animal,
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'enfermedades' => EnfermedadModel::getFilter(),
                        'enfermedades_animal' =>
                            AnimalEnfermedadModel::getEnfermedadesByAnimal(
                                $animal->getIdAnimal()
                            ),
                        'errores' => [
                            'No tienes permitido ver las enfermedades de este animal'
                        ]
                    ]
                );

                return;
            }

            $registros = AnimalEnfermedadModel::getEnfermedadesByAnimal(
                $idAnimal
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => $registros,
                    'animal' => $animal
                ]
            );

        } catch (\Throwable $th) {
            error_log(
                'AnimalEnfermedadController->index(): '
                . $th->getMessage()
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => [],
                    'animal' => $animal,
                    'errores' => [
                        'Error al cargar las enfermedades del animal'
                    ]
                ]
            );
        }
    }

    public function store(int $idAnimal)
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {
            $errores = [];
            $animal = AnimalModel::getById($idAnimal);
            $enfermedadesDisponibles = [];

            if (!$animal) {
                $errores[] = 'Animal no encontrado';
            } elseif (!$this->puedeGestionarEnfermedades($animal)) {
                $errores[] = 'No tienes permiso para gestionar las enfermedades de este animal';
            } else {
                $enfermedadesDisponibles =
                    $this->obtenerEnfermedadesDisponibles($idAnimal);
            }

            $idEnfermedad = filter_var(
                trim($_POST['id_enfermedad'] ?? ''),
                FILTER_VALIDATE_INT
            );

            $estado = trim($_POST['estado'] ?? '');
            $observaciones = trim($_POST['observaciones'] ?? '');

            if ($idEnfermedad === false || $idEnfermedad <= 0) {
                $errores[] = 'Enfermedad inválida';
            } elseif ($animal && $this->puedeGestionarEnfermedades($animal)) {
                $idsDisponibles = array_map(
                    fn($enfermedad) =>
                        (int) $enfermedad->getIdEnfermedad(),
                    $enfermedadesDisponibles
                );

                if (!in_array($idEnfermedad, $idsDisponibles, true)) {
                    $errores[] = 'La enfermedad no existe o ya está asociada a este animal';
                }
            }

            if ($estado === '') {
                $errores[] = 'Estado obligatorio';
            }

            if (!empty($errores)) {
                if ($esAjax) {
                    Response::json(
                        [
                            'success' => false,
                            'errors' => $errores
                        ],
                        422
                    );
                }

                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => $errores,
                        'enfermedades' => $enfermedadesDisponibles,
                        'id_animal' => $idAnimal
                    ]
                );

                return;
            }

            $vo = new AnimalEnfermedadVo(
                $idAnimal,
                $idEnfermedad,
                date('Y-m-d'),
                $estado,
                $observaciones
            );

            if (!AnimalEnfermedadModel::add($vo)) {
                if ($esAjax) {
                    Response::json(
                        [
                            'success' => false,
                            'error' => 'No se pudo añadir la enfermedad'
                        ],
                        500
                    );
                }

                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => [
                            'No se pudo añadir la enfermedad'
                        ],
                        'enfermedades' =>
                            $this->obtenerEnfermedadesDisponibles($idAnimal),
                        'id_animal' => $idAnimal
                    ]
                );

                return;
            }

            $mensaje = 'Enfermedad añadida correctamente';

            $_SESSION['flash_success'] = $mensaje;

            if ($esAjax) {
                Response::json([
                    'success' => true,
                    'message' => $mensaje,
                    'redirect' => '/animales/' . $idAnimal . '/enfermedades'
                ]);
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal(
                            $idAnimal
                        ),
                    'animal' => $animal
                ]
            );

        } catch (\Throwable $th) {
            error_log(
                'AnimalEnfermedadController->store(): '
                . $th->getMessage()
            );

            if ($esAjax) {
                Response::json(
                    [
                        'success' => false,
                        'error' => 'Error al añadir la enfermedad'
                    ],
                    500
                );
            }

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => [],
                    'id_animal' => $idAnimal,
                    'errores' => [
                        'Error al añadir la enfermedad'
                    ]
                ]
            );
        }
    }

    public function add(int $id_animal)
    {
        try {
            if ($id_animal <= 0) {
                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => ['Animal inválido'],
                        'enfermedades' => []
                    ]
                );

                return;
            }

            $animal = AnimalModel::getById($id_animal);

            if (!$animal) {
                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => ['Animal no encontrado'],
                        'enfermedades' => [],
                        'id_animal' => $id_animal
                    ]
                );

                return;
            }

            if (!$this->puedeGestionarEnfermedades($animal)) {
                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => [
                            'No tienes permiso para gestionar las enfermedades de este animal'
                        ],
                        'enfermedades' => [],
                        'id_animal' => $id_animal
                    ]
                );

                return;
            }

            $enfermedadesDisponibles =
                $this->obtenerEnfermedadesDisponibles($id_animal);

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => $enfermedadesDisponibles,
                    'id_animal' => $id_animal
                ]
            );

        } catch (\Throwable $th) {
            error_log(
                'AnimalEnfermedadController->add(): '
                . $th->getMessage()
            );

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => [],
                    'id_animal' => $id_animal,
                    'errores' => [
                        'Error al intentar acceder al formulario'
                    ]
                ]
            );
        }
    }

    public function destroy(int $idAnimal, int $idEnfermedad)
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {
            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {
                if ($esAjax) {
                    Response::json(
                        [
                            'success' => false,
                            'error' => 'Animal no encontrado'
                        ],
                        404
                    );
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'enfermedades_animal',
                        'enfermedades' => [],
                        'errores' => ['Animal no encontrado']
                    ]
                );

                return;
            }

            if (!$this->puedeGestionarEnfermedades($animal)) {
                if ($esAjax) {
                    Response::json(
                        [
                            'success' => false,
                            'error' => 'No tienes permiso para gestionar las enfermedades de este animal'
                        ],
                        403
                    );
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'enfermedades_animal',
                        'enfermedades' =>
                            AnimalEnfermedadModel::getEnfermedadesByAnimal(
                                $idAnimal
                            ),
                        'animal' => $animal,
                        'errores' => [
                            'No tienes permiso para gestionar las enfermedades de este animal'
                        ]
                    ]
                );

                return;
            }

            if (
                AnimalEnfermedadModel::delete(
                    $idAnimal,
                    $idEnfermedad
                )
            ) {
                if ($esAjax) {
                    Response::json([
                        'success' => true,
                        'message' => 'Enfermedad eliminada correctamente'
                    ]);
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'enfermedades_animal',
                        'enfermedades' =>
                            AnimalEnfermedadModel::getEnfermedadesByAnimal(
                                $idAnimal
                            ),
                        'animal' => $animal
                    ]
                );

                return;
            }

            if ($esAjax) {
                Response::json(
                    [
                        'success' => false,
                        'error' => 'No se pudo eliminar la enfermedad'
                    ],
                    500
                );
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal(
                            $idAnimal
                        ),
                    'animal' => $animal,
                    'errores' => [
                        'No se pudo eliminar la enfermedad'
                    ]
                ]
            );

        } catch (\Throwable $th) {
            error_log(
                'AnimalEnfermedadController->destroy(): '
                . $th->getMessage()
            );

            if ($esAjax) {
                Response::json(
                    [
                        'success' => false,
                        'error' => 'Error al eliminar enfermedad de animal'
                    ],
                    500
                );
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal(
                            $idAnimal
                        ),
                    'animal' => $animal ?? null,
                    'errores' => [
                        'Error al eliminar enfermedad de animal'
                    ]
                ]
            );
        }
    }

    private function puedeGestionarEnfermedades($animal): bool
    {
        $tipo = (int) ($_SESSION['usuario']['tipo'] ?? 0);
        $idRefugioSesion = (int) ($_SESSION['usuario']['id_refugio'] ?? 0);

        return (
            $tipo === 1 ||
            (
                $tipo === 3 &&
                $idRefugioSesion === (int) $animal->getIdRefugio()
            )
        );
    }

    private function obtenerEnfermedadesDisponibles(int $idAnimal): array
    {
        $enfermedadesAnimal =
            AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal);

        $idsEnfermedadesAnimal = array_map(
            fn($enfermedad) =>
                (int) $enfermedad->getIdEnfermedad(),
            $enfermedadesAnimal
        );

        $todasLasEnfermedades = EnfermedadModel::getFilter();

        return array_values(
            array_filter(
                $todasLasEnfermedades,
                fn($enfermedad) =>
                    !in_array(
                        (int) $enfermedad->getIdEnfermedad(),
                        $idsEnfermedadesAnimal,
                        true
                    )
            )
        );
    }
}