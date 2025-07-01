<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Enums\RolesEnum;
use App\Helpers\ModelHelper;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SetUpRolesAndPermission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'setup:roles-and-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate roles and permissions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $models = resolve(ModelHelper::class)->findModelClasses(app_path('Models'));
     
        $models = array_merge($models, [
            '\Spatie\Permission\Models\Permission',
            '\Spatie\Permission\Models\Role',
        ]);
        
        foreach ($models as $model) {
            $resources[] = class_basename($model);
        }

        $resourcePermission = [
            'viewAny' => $resources,
            'view' => $resources,
            'create' => $resources,
            'update' => $resources,
            'delete' => $resources,
            'restore' => $resources,
            'forceDelete' => $resources,
        ];

        foreach($resourcePermission as $action => $resources){
            foreach($resources as $resource){
                Permission::updateOrCreate([
                    'name' => $action.' '.$resource,
                    'guard_name' => 'web',
                ]);
            }
        }

        foreach(RolesEnum::cases() as $role){
            $role = Role::updateOrCreate([
                'name' => $role->getValue(),
                'guard_name' => 'web',
            ]);
        }

        $permissions[RolesEnum::ADMIN->getValue()] = Permission::all()->pluck('name');

        $permissions[RolesEnum::DISTRIBUTOR->getValue()] = [
            // 'create Album',
            // 'edit Album',
            // 'delete Album',
        ];

        $permissions[RolesEnum::ARTIST->getValue()] = [
            
        ];

        $permissions[RolesEnum::USER->getValue()] = [
            // 'view Album',
            // 'view Track',
            // 'view Artist',
            // 'view Playlist',
        ];

        \Log::info([
                'permission' => $permissions,
            ]);
        foreach ($permissions as $role => $permission) {
            $role = Role::where('name', $role)->first();
            $permissions = Permission::whereIn('name', $permission)->get();
            $role->syncPermissions($permissions);
        }
    }
}
