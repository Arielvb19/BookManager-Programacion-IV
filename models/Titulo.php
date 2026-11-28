<?php
declare(strict_types=1);

class Titulo
{
    private PDO $db;
    private ?string $id_titulo = null;
    private ?string $titulo = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM titulos WHERE id_titulo = :id"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare(
            "SELECT id_pub, nombre_pub
             FROM publicadores
             ORDER BY nombre_pub"
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    private function campo(
        array $datos,
        string $nombre,
        int $maximo,
        bool $obligatorio = true
    ): string {
        $valor = trim((string)($datos[$nombre] ?? ''));

        if ($obligatorio && $valor === '') {
            throw new InvalidArgumentException(
                "El campo $nombre es obligatorio."
            );
        }

        if (strlen($valor) > $maximo) {
            throw new InvalidArgumentException(
                "El campo $nombre supera $maximo caracteres."
            );
        }

        return $valor;
    }

    private function decimalOpcional(
        array $datos,
        string $nombre
    ): ?float {
        $valor = trim((string)($datos[$nombre] ?? ''));

        if ($valor === '') {
            return null;
        }

        if (!is_numeric($valor) || (float)$valor < 0) {
            throw new InvalidArgumentException(
                "El campo $nombre debe ser un numero no negativo."
            );
        }

        return (float)$valor;
    }

    private function validar(array $datos, bool $nuevo): array
    {
        $resultado = [];

        if ($nuevo) {
            $resultado['id_titulo'] = $this->campo(
                $datos, 'id_titulo', 6
            );
        }

        $resultado['titulo'] = $this->campo(
            $datos, 'titulo', 60
        );

        $resultado['tipo'] = $this->campo(
            $datos, 'tipo', 15
        );

        $resultado['id_pub'] = $this->campo(
            $datos, 'id_pub', 4
        );

        $resultado['precio'] = $this->decimalOpcional(
            $datos, 'precio'
        );

        $resultado['avance'] = $this->decimalOpcional(
            $datos, 'avance'
        );

        $ventas = trim((string)($datos['total_ventas'] ?? ''));

        if ($ventas !== '' && !ctype_digit($ventas)) {
            throw new InvalidArgumentException(
                'Las ventas deben ser un entero no negativo.'
            );
        }

        $resultado['total_ventas'] = $ventas === ''
            ? null
            : (int)$ventas;

        $resultado['notas'] = $this->campo(
            $datos, 'notas', 255, false
        );

        $fecha = trim((string)($datos['fecha_pub'] ?? ''));
        $fecha = str_replace('T', ' ', $fecha);

        if (strlen($fecha) === 16) {
            $fecha .= ':00';
        }

        $objetoFecha = DateTimeImmutable::createFromFormat(
            '!Y-m-d H:i:s', $fecha
        );

        if (
            !$objetoFecha ||
            $objetoFecha->format('Y-m-d H:i:s') !== $fecha
        ) {
            throw new InvalidArgumentException(
                'La fecha de publicacion no es valida.'
            );
        }

        $resultado['fecha_pub'] = $fecha;

        $contrato = (string)($datos['contrato'] ?? '0');

        if (!in_array($contrato, ['0', '1'], true)) {
            throw new InvalidArgumentException(
                'El valor del contrato no es valido.'
            );
        }

        $resultado['contrato'] = $contrato;

        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM publicadores WHERE id_pub = :id'
        );

        $stmt->execute(['id' => $resultado['id_pub']]);

        if ((int)$stmt->fetchColumn() === 0) {
            throw new InvalidArgumentException(
                'Debes seleccionar una editorial existente.'
            );
        }

        return $resultado;
    }

    public function create(array $datos): bool
    {
        $datos = $this->validar($datos, true);

        $stmt = $this->db->prepare(
            "INSERT INTO titulos (
                id_titulo, titulo, tipo, id_pub, precio,
                avance, total_ventas, notas, fecha_pub, contrato
            ) VALUES (
                :id_titulo, :titulo, :tipo, :id_pub, :precio,
                :avance, :total_ventas, :notas, :fecha_pub, :contrato
            )"
        );

        return $stmt->execute($datos);
    }

    public function update(string $id, array $datos): bool
    {
        $datos = $this->validar($datos, false);
        $datos['id_titulo'] = $id;

        $stmt = $this->db->prepare(
            "UPDATE titulos SET
                titulo = :titulo,
                tipo = :tipo,
                id_pub = :id_pub,
                precio = :precio,
                avance = :avance,
                total_ventas = :total_ventas,
                notas = :notas,
                fecha_pub = :fecha_pub,
                contrato = :contrato
             WHERE id_titulo = :id_titulo"
        );

        return $stmt->execute($datos);
    }

    public function delete(string $id): bool
    {
        // Proteger libros con ventas, autores o derechos asociados.
        foreach (['detalle_venta', 'titulo_autor', 'derechos'] as $tabla) {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM $tabla WHERE id_titulo = :id"
            );

            $stmt->execute(['id' => $id]);

            if ((int)$stmt->fetchColumn() > 0) {
                throw new DomainException(
                    'El libro tiene registros relacionados y no puede eliminarse.'
                );
            }
        }

        $stmt = $this->db->prepare(
            'DELETE FROM titulos WHERE id_titulo = :id'
        );

        return $stmt->execute(['id' => $id]);
    }
}