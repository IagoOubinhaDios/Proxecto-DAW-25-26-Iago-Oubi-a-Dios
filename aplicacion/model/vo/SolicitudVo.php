<?php
namespace model\vo;

class SolicitudVo implements Vo
{
    private ?int $idSolicitud;
    private ?string $fechaSolicitud;
    private ?string $estado;
    private ?string $mensaje;
    private ?string $nombre;
    private ?string $apellidos;
    private ?string $email;
    private ?string $telefono;
    private ?string $direccion;
    private ?string $codigoPostal;
    private ?string $fechaCita;
    private ?int $idUsuario;
    private ?int $idAnimal;
    private ?int $idRefugio;

    public function __construct(
        ?int $idSolicitud, string $fechaSolicitud, string $estado, ?string $mensaje,
        string $nombre, string $apellidos, string $email, string $telefono,
        string $direccion, string $codigoPostal, string $fechaCita,
        int $idUsuario, int $idAnimal, int $idRefugio
    ) {
        $this->idSolicitud = $idSolicitud; $this->fechaSolicitud = $fechaSolicitud;
        $this->estado = $estado; $this->mensaje = $mensaje; $this->nombre = $nombre;
        $this->apellidos = $apellidos; $this->email = $email; $this->telefono = $telefono;
        $this->direccion = $direccion; $this->codigoPostal = $codigoPostal;
        $this->fechaCita = $fechaCita; $this->idUsuario = $idUsuario;
        $this->idAnimal = $idAnimal; $this->idRefugio = $idRefugio;
    }

    public function toArray(): array {
        return [
            'id_solicitud' => $this->idSolicitud, 'fecha_solicitud' => $this->fechaSolicitud,
            'estado' => $this->estado, 'mensaje' => $this->mensaje, 'nombre' => $this->nombre,
            'apellidos' => $this->apellidos, 'email' => $this->email, 'telefono' => $this->telefono,
            'direccion' => $this->direccion, 'codigo_postal' => $this->codigoPostal,
            'fecha_cita' => $this->fechaCita, 'id_usuario' => $this->idUsuario,
            'id_animal' => $this->idAnimal, 'id_refugio' => $this->idRefugio
        ];
    }

    public static function fromArray(array $data): SolicitudVo {
        return new SolicitudVo(
            isset($data['id_solicitud']) ? (int)$data['id_solicitud'] : null,
            $data['fecha_solicitud'], $data['estado'], $data['mensaje'] ?? null,
            $data['nombre'], $data['apellidos'], $data['email'], $data['telefono'],
            $data['direccion'], $data['codigo_postal'], $data['fecha_cita'],
            (int)$data['id_usuario'], (int)$data['id_animal'], (int)$data['id_refugio']
        );
    }

    public function updateVoParams(Vo $vo): void {
        if (!$vo instanceof SolicitudVo) return;
        $this->estado = $vo->estado; $this->fechaCita = $vo->fechaCita;
    }

    public function getIdSolicitud(): ?int { return $this->idSolicitud; }
    public function setIdSolicitud(?int $id): self { $this->idSolicitud = $id; return $this; }
    public function getFechaSolicitud(): string { return $this->fechaSolicitud; }
    public function setFechaSolicitud(string $f): self { $this->fechaSolicitud = $f; return $this; }
    public function getEstado(): string { return $this->estado; }
    public function setEstado(string $e): self { $this->estado = $e; return $this; }
    public function getMensaje(): ?string { return $this->mensaje; }
    public function setMensaje(?string $m): self { $this->mensaje = $m; return $this; }
    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $n): self { $this->nombre = $n; return $this; }
    public function getApellidos(): string { return $this->apellidos; }
    public function setApellidos(string $a): self { $this->apellidos = $a; return $this; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $e): self { $this->email = $e; return $this; }
    public function getTelefono(): string { return $this->telefono; }
    public function setTelefono(string $t): self { $this->telefono = $t; return $this; }
    public function getDireccion(): string { return $this->direccion; }
    public function setDireccion(string $d): self { $this->direccion = $d; return $this; }
    public function getCodigoPostal(): string { return $this->codigoPostal; }
    public function setCodigoPostal(string $cp): self { $this->codigoPostal = $cp; return $this; }
    public function getFechaCita(): string { return $this->fechaCita; }
    public function setFechaCita(string $f): self { $this->fechaCita = $f; return $this; }
    public function getIdUsuario(): int { return $this->idUsuario; }
    public function setIdUsuario(int $id): self { $this->idUsuario = $id; return $this; }
    public function getIdAnimal(): int { return $this->idAnimal; }
    public function setIdAnimal(int $id): self { $this->idAnimal = $id; return $this; }
    public function getIdRefugio(): int { return $this->idRefugio; }
    public function setIdRefugio(int $id): self { $this->idRefugio = $id; return $this; }
}