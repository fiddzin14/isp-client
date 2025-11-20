<?php

namespace App\Http\Middleware;

/*
 * TODO
 * change it necessary
 */

class TeamsPermission{
    
    public function handle($request, \Closure $next){
                    // setPermissionsTeamId(session('team_id'));
                    setPermissionsTeamId(1);


        // if(!empty(auth()->user())){
        //     // session value set on login
        //     setPermissionsTeamId(session('team_id'));
        // }
        // other custom ways to get team_id
        /*if(!empty(auth('api')->user())){
            // `getTeamIdFromToken()` example of custom method for getting the set team_id 
            setPermissionsTeamId(auth('api')->user()->getTeamIdFromToken());
        }*/
        
        return $next($request);
    }
}