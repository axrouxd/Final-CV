<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// Canal privado para usuarios (candidatos)
Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Canal privado para empresas (reclutadores)
Broadcast::channel('empresa.{id}.notificaciones', function ($user, $id) {
    // Verificar que el usuario sea reclutador y pertenezca a la empresa
    if ($user->isReclutador() && $user->empresa_id == $id) {
        return ['id' => $user->id, 'name' => $user->name];
    }
    return false;
});

// Canal público para ofertas (todos pueden escuchar)
Broadcast::channel('ofertas', function ($user) {
    return true; // Público, todos pueden escuchar
});

