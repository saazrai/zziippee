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

// V4.4.4: Authorize admins to observe a Content Agent's task channel.
//
// Content Agents themselves never reach this callback: they authenticate
// over HTTP via AuthenticateAgent's bearer-token scheme against the Agent
// model, not the web/session guard Broadcast::channel() resolves $user
// from, and an Agent's id lives in a distinct id space from User's. This
// channel is therefore for admin-panel monitoring only, not agent
// self-service — do not compare $user->id to $agentId here.
Broadcast::channel('agent.{agentId}', function ($user, $agentId) {
    return $user->hasRole('admin');
});
