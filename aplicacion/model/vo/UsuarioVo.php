<?php
namespace model\vo;

class UsuarioVo implements Vo
{
    private ?int $idUsuario;
    private ?string $nombre;
    private ?string $apellidos;
    private ?string $email;
    private ?string $contrasena;
    private ?string $telefono;
    private ?string $localizacion;
    private ?int $idTipo;
    private ?string $estado;
    private ?string $fechaRegistro;

    public function __construct(
        ?int $idUsuario,
        string $nombre,
        string $apellidos,
        string $email,
        string $contrasena,
        ?string $telefono,
        ?string $localizacion,
        int $idTipo,
        string $estado,
        string $fechaRegistro
    ) {
        $this->idUsuario = $idUsuario;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->contrasena = $contrasena;
        $this->telefono = $telefono;
        $this->localizacion = $localizacion;
        $this->idTipo = $idTipo;
        $this->estado = $estado;
        $this->fechaRegistro = $fechaRegistro;
    }

    public function toArray(): array
    {
        return [
            'id_usuario' => $this->idUsuario,
            'nombre' => $this->nombre,
            'apellidos' => $this->apellidos,
            'email' => $this->email,
            'contrasena' => $this->contrasena,
            'telefono' => $this->telefono,
            'localizacion' => $this->localizacion,
            'id_tipo' => $this->idTipo,
            'estado' => $this->estado,
            'fecha_registro' => $this->fechaRegistro
        ];
    }

    public static function fromArray(array $data): UsuarioVo
    {
        return new UsuarioVo(
            isset($data['id_usuario']) ? (int)$data['id_usuario'] : null,
            $data['nombre'],
            $data['apellidos'],
            $data['email'],
            $data['contrasena'],
            $data['telefono'] ?? null,
            $data['localizacion'] ?? null,
            (int)$data['id_tipo'] ?? null,
            $data['estado'],
            $data['fecha_registro']
        );
    }

    public function updateVoParams(Vo $vo): void
    {
        if (!$vo instanceof UsuarioVo) return;
        $this->nombre = $vo->nombre;
        $this->apellidos = $vo->apellidos;
        $this->email = $vo->email;
        $this->telefono = $vo->telefono;
        $this->localizacion = $vo->localizacion;
        $this->idTipo = $vo->idTipo;
        $this->estado = $vo->estado;
    }

    // GETTERS Y SETTERS
    public function getIdUsuario(): ?int { return $this->idUsuario; }
    public function setIdUsuario(?int $idUsuario): self { $this->idUsuario = $idUsuario; return $this; }

    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $nombre): self { $this->nombre = $nombre; return $this; }

    public function getApellidos(): string { return $this->apellidos; }
    public function setApellidos(string $apellidos): self { $this->apellidos = $apellidos; return $this; }

    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): self { $this->email = $email; return $this; }

    public function getContrasena(): string { return $this->contrasena; }
    public function setContrasena(string $contrasena): self { $this->contrasena = $contrasena; return $this; }

    public function getTelefono(): ?string { return $this->telefono; }
    public function setTelefono(?string $telefono): self { $this->telefono = $telefono; return $this; }

    public function getLocalizacion(): ?string { return $this->localizacion; }
    public function setLocalizacion(?string $localizacion): self { $this->localizacion = $localizacion; return $this; }

    public function getIdTipo(): ?int { return $this->idTipo; }
    public function setIdTipo(?int $idTipo): self { $this->idTipo = $idTipo; return $this; }

    public function getEstado(): string { return $this->estado; }
    public function setEstado(string $estado): self { $this->estado = $estado; return $this; }

    public function getFechaRegistro(): string { return $this->fechaRegistro; }
    public function setFechaRegistro(string $fechaRegistro): self { $this->fechaRegistro = $fechaRegistro; return $this; }
}