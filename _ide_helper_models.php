<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $division_id
 * @property string $nombre
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $destroyer
 * @property-read \App\Models\Division $division
 * @property-read \App\Models\User|null $editor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Macolla> $macollas
 * @property-read int|null $macollas_count
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito query()
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito whereDivisionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Distrito whereUpdatedBy($value)
 */
	class Distrito extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $nombre
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $destroyer
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Distrito> $distritos
 * @property-read int|null $distritos_count
 * @property-read \App\Models\User|null $editor
 * @method static \Illuminate\Database\Eloquent\Builder|Division newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Division newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Division query()
 * @method static \Illuminate\Database\Eloquent\Builder|Division search(string $searchString = '')
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereUpdatedBy($value)
 */
	class Division extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder|Gerencia newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Gerencia newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Gerencia query()
 */
	class Gerencia extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $distrito_id
 * @property string $nombre
 * @property string|null $alias
 * @property int|null $cant_pozos
 * @property string|null $longitud
 * @property string|null $latitud
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $destroyer
 * @property-read \App\Models\Distrito $distrito
 * @property-read \App\Models\User|null $editor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pozo> $pozos
 * @property-read int|null $pozos_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RegistroTaladro> $registroTaladros
 * @property-read int|null $registro_taladros_count
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla query()
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereAlias($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereCantPozos($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereDistritoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereLatitud($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereLongitud($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Macolla whereUpdatedBy($value)
 */
	class Macolla extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $pozo_id
 * @property string|null $tipo_pieza
 * @property string|null $marca
 * @property string|null $modelo
 * @property string|null $serial
 * @property string|null $potencia
 * @property string|null $caudal
 * @property string|null $condicion
 * @property string|null $proveedor
 * @property \Illuminate\Support\Carbon|null $fecha_instalacion
 * @property \Illuminate\Support\Carbon|null $fecha_averia
 * @property string|null $observacion
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\Pozo $pozo
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo query()
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereCaudal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereCondicion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereFechaAveria($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereFechaInstalacion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereMarca($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereModelo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereObservacion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo wherePotencia($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo wherePozoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereProveedor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereSerial($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereTipoPieza($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PiezasPozo whereUpdatedBy($value)
 */
	class PiezasPozo extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $nombre
 * @property int|null $cant_pozos
 * @property bool $esta_completado
 * @property string|null $observacion
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $destroyer
 * @property-read \App\Models\User|null $editor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pozo> $pozos
 * @property-read int|null $pozos_count
 * @method static \Illuminate\Database\Eloquent\Builder|Plan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Plan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Plan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereCantPozos($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereEstaCompletado($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereObservacion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Plan whereUpdatedBy($value)
 */
	class Plan extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $macolla_id
 * @property int|null $plan_id
 * @property string $nombre
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $destroyer
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Macolla $macolla
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PiezasPozo> $piezasPozos
 * @property-read int|null $piezas_pozos_count
 * @property-read \App\Models\Plan|null $plan
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RegistroPozo> $registroPozos
 * @property-read int|null $registro_pozos_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RegistroServicio> $registroServicios
 * @property-read int|null $registro_servicios_count
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo query()
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo whereMacollaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo wherePlanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pozo whereUpdatedBy($value)
 */
	class Pozo extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property float $valor
 * @property int $esta_enlinea
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioBrent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioBrent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioBrent query()
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioBrent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioBrent whereEstaEnlinea($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioBrent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioBrent whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioBrent whereValor($value)
 */
	class PrecioBrent extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Registro newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Registro newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Registro query()
 * @method static \Illuminate\Database\Eloquent\Builder|Registro search(string $searchString = '')
 */
	class Registro extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $pozo_id
 * @property int $potencial_diario
 * @property int $potencial_acumulado
 * @property bool $is_active
 * @property string|null $observacion
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $destroyer
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Pozo $pozo
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo query()
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo whereObservacion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo wherePotencialAcumulado($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo wherePotencialDiario($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo wherePozoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroPozo whereUpdatedBy($value)
 */
	class RegistroPozo extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $pozo_id
 * @property int $servicio_id
 * @property \Illuminate\Support\Carbon $fecha_inicio
 * @property \Illuminate\Support\Carbon|null $fecha_fin
 * @property string|null $observacion
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $destroyer
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Pozo $pozo
 * @property-read \App\Models\Servicio $servicio
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio query()
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereFechaFin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereFechaInicio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereObservacion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio wherePozoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereServicioId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroServicio whereUpdatedBy($value)
 */
	class RegistroServicio extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $taladro_id
 * @property int $macolla_id
 * @property int $is_active
 * @property string|null $observacion
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $destroyer
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Macolla $macolla
 * @property-read \App\Models\Taladro $taladro
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro query()
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereMacollaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereObservacion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereTaladroId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RegistroTaladro whereUpdatedBy($value)
 */
	class RegistroTaladro extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $fecha_creacion
 * @property string $nombre
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RegistroServicio> $registroServicios
 * @property-read int|null $registro_servicios_count
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio query()
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio whereFechaCreacion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Servicio whereUpdatedBy($value)
 */
	class Servicio extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $nombre
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $destroyer
 * @property-read \App\Models\User|null $editor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RegistroTaladro> $registroTaladros
 * @property-read int|null $registro_taladros_count
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro query()
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Taladro whereUpdatedBy($value)
 */
	class Taladro extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $nombre1
 * @property string|null $nombre2
 * @property string|null $apellido1
 * @property string|null $apellido2
 * @property-read string $usuario
 * @property mixed $password
 * @property string|null $foto
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read User|null $creator
 * @property-read User|null $destroyer
 * @property-read User|null $editor
 * @property-read \App\Models\Gerencia|null $gerencia
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Registro> $registros
 * @property-read int|null $registros_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User search(string $searchString = '')
 * @method static \Illuminate\Database\Eloquent\Builder|User whereApellido1($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereApellido2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereNombre1($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereNombre2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUsuario($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutRole($roles, $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutTrashed()
 */
	class User extends \Eloquent {}
}

